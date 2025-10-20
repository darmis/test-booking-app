<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\WorkingHour;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class BookingService
{
    /**
     * Get available time slots for a specific date and service
     */
    public function getAvailableTimeSlots($date, $serviceId = null, $intervalMinutes = 30)
    {
        $date = Carbon::parse($date);
        $dayOfWeek = $date->dayOfWeek;
        
        if ($date->isPast() && !$date->isToday()) {
            return [];
        }
        $workingHours = WorkingHour::active()
            ->forDay($dayOfWeek)
            ->get();

        if ($workingHours->isEmpty()) {
            return [];
        }

        $allTimeSlots = collect();
        foreach ($workingHours as $workingHour) {
            $slots = $workingHour->generateTimeSlots($intervalMinutes);
            foreach ($slots as $slot) {
                $allTimeSlots->push([
                    'time' => $slot,
                    'datetime' => $date->format('Y-m-d') . ' ' . $slot
                ]);
            }
        }
        $existingAppointments = Appointment::active()
            ->forDate($date->format('Y-m-d'))
            ->get()
            ->pluck('formatted_time')
            ->toArray();

        $serviceDuration = 30; // default 30 minutes for general availability
        $service = null;
        if ($serviceId) {
            $service = Service::find($serviceId);
            if ($service) {
                $serviceDuration = $service->duration_minutes;
            }
        }

        // Filter out unavailable slots
        $availableSlots = $allTimeSlots->filter(function ($slot) use ($existingAppointments, $serviceDuration, $date, $serviceId) {
            $slotTime = Carbon::parse($slot['datetime']);
            
            // Check if slot is in the past (allow at least 1 hour advance booking)
            if ($slotTime->isPast() || $slotTime->lt(Carbon::now()->addHour())) {
                return false;
            }

            // Check if slot is already booked
            if (in_array($slot['time'], $existingAppointments)) {
                return false;
            }

            $serviceEndTime = $slotTime->copy()->addMinutes($serviceDuration);
            $dayEnd = $date->copy()->endOfDay();
            
            if ($serviceEndTime->gt($dayEnd)) {
                return false;
            }

            if (!$serviceId) {
                // For general availability, just check if the slot time itself is free
                // and if there's at least 30 minutes available after it
                $nextSlotTime = $slotTime->copy()->addMinutes(30);
                $hasConflict = Appointment::active()
                    ->forDate($date->format('Y-m-d'))
                    ->whereTime('time', '>=', $slotTime->format('H:i:s'))
                    ->whereTime('time', '<', $nextSlotTime->format('H:i:s'))
                    ->exists();
                
                return !$hasConflict;
            }

            $conflictingAppointments = Appointment::active()
                ->forDate($date->format('Y-m-d'))
                ->with('service')
                ->get()
                ->filter(function ($appointment) use ($slotTime, $serviceEndTime, $date) {
                    $appointmentStart = Carbon::parse($date->format('Y-m-d') . ' ' . $appointment->time->format('H:i:s'));
                    
                    $appointmentDuration = 30; // default duration
                    if ($appointment->service && $appointment->service->duration_minutes) {
                        $appointmentDuration = $appointment->service->duration_minutes;
                    }
                    
                    $appointmentEnd = $appointmentStart->copy()->addMinutes($appointmentDuration);
                    
                    return ($slotTime->lt($appointmentEnd) && $serviceEndTime->gt($appointmentStart));
                })
                ->isNotEmpty();

            return !$conflictingAppointments;
        });


        return $availableSlots->values()->map(function ($slot) use ($serviceId, $serviceDuration) {
            return [
                'time' => $slot['time'],
                'formatted_time' => Carbon::parse($slot['time'])->format('g:i A'),
                'duration_minutes' => $serviceDuration,
                'is_general_availability' => !$serviceId
            ];
        });
    }

    /**
     * Get available time slots for any service (general availability)
     */
    public function getGeneralAvailableTimeSlots($date, $intervalMinutes = 30)
    {
        return $this->getAvailableTimeSlots($date, null, $intervalMinutes);
    }

    /**
     * Create a new appointment
     */
    public function createAppointment($data)
    {
        // Validate the booking
        $this->validateBooking($data);

        $appointment = Appointment::create([
            'date' => $data['date'],
            'time' => $data['time'],
            'service_id' => $data['service_id'],
            'client_email' => $data['client_email'],
            'client_name' => $data['client_name'] ?? null,
            'status' => 'confirmed',
            'notes' => $data['notes'] ?? null
        ]);

        return $appointment;
    }

    /**
     * Validate booking data
     */
    private function validateBooking($data)
    {
        $date = Carbon::parse($data['date']);
        $time = Carbon::parse($data['time']);

        // Check if date is in the past
        if ($date->isPast()) {
            throw new \Exception('Cannot book appointments in the past.');
        }

        // Check if date is too far in the future (optional limit)
        if ($date->gt(Carbon::now()->addMonths(3))) {
            throw new \Exception('Cannot book appointments more than 3 months in advance.');
        }
        
        // Check if date is a valid business day (optional - can be configured)
        if ($date->isWeekend()) {
            // Allow weekend bookings but could be restricted based on business rules
            // This is just for demonstration - you might want to allow weekends
        }

        // Check if service exists and is active
        $service = Service::active()->find($data['service_id']);
        if (!$service) {
            throw new \Exception('Service not available.');
        }

        // Check if time slot is available
        $availableSlots = $this->getAvailableTimeSlots($data['date'], $data['service_id']);
        $requestedTime = $time->format('H:i');
        
        $isTimeAvailable = $availableSlots->contains(function ($slot) use ($requestedTime) {
            return $slot['time'] === $requestedTime;
        });

        if (!$isTimeAvailable) {
            throw new \Exception('Selected time slot is not available.');
        }

        $existingAppointment = Appointment::active()
            ->forDate($data['date'])
            ->forTime($time->format('H:i:s'))
            ->where('client_email', $data['client_email'])
            ->first();

        if ($existingAppointment) {
            throw new \Exception('You already have an appointment at this time.');
        }

        // Check if working hours allow this time
        $dayOfWeek = $date->dayOfWeek;
        $workingHours = WorkingHour::active()->forDay($dayOfWeek)->get();
        
        if ($workingHours->isEmpty()) {
            throw new \Exception('No working hours available for this day.');
        }
        
        $isWithinWorkingHours = false;
        $requestedTime = $time->format('H:i:s');
        
        foreach ($workingHours as $workingHour) {
            if ($workingHour->isTimeWithinWorkingHours($requestedTime)) {
                $isWithinWorkingHours = true;
                break;
            }
        }

        if (!$isWithinWorkingHours) {
            $workingHoursText = $workingHours->map(function ($wh) {
                return $wh->start_time->format('H:i') . ' - ' . $wh->end_time->format('H:i');
            })->join(', ');
            throw new \Exception("Selected time is outside working hours. Available hours: {$workingHoursText}");
        }
        
        $serviceFitsInWorkingHours = false;
        foreach ($workingHours as $workingHour) {
            if ($workingHour->canAccommodateService($requestedTime, $service->duration_minutes)) {
                $serviceFitsInWorkingHours = true;
                break;
            }
        }
        
        if (!$serviceFitsInWorkingHours) {
            throw new \Exception('Service duration exceeds available working hours for this time slot.');
        }
    }

    /**
     * Get appointments for a date range
     */
    public function getAppointmentsForDateRange($startDate, $endDate)
    {
        return Appointment::active()
            ->whereBetween('date', [$startDate, $endDate])
            ->with('service')
            ->orderBy('date')
            ->orderBy('time')
            ->get();
    }

    /**
     * Cancel an appointment
     */
    public function cancelAppointment($appointmentId, $reason = null)
    {
        $appointment = Appointment::findOrFail($appointmentId);
        
        if ($appointment->isPast()) {
            throw new \Exception('Cannot cancel past appointments.');
        }

        $appointment->update([
            'status' => 'cancelled',
            'notes' => $reason ? $appointment->notes . "\nCancelled: " . $reason : $appointment->notes
        ]);

        return $appointment;
    }
}
