<?php

namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Appointment;
use App\Models\Service;
use App\Services\BookingService;
use App\Jobs\SendBookingConfirmationJob;
use App\Jobs\SendBookingConfirmedJob;
use App\Jobs\CleanupExpiredBookingsJob;
use App\Http\Resources\AppointmentResource;
use App\Http\Resources\TimeSlotResource;
use App\Http\Resources\ApiResponseResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Get available time slots for a specific date
     */
    public function getAvailableSlots(Request $request): JsonResponse
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'service_id' => 'nullable|exists:services,id'
        ]);

        try {
            $slots = $this->bookingService->getAvailableTimeSlots(
                $request->date,
                $request->service_id
            );

            return (new ApiResponseResource([
                'date' => $request->date,
                'service_id' => $request->service_id,
                'available_slots' => TimeSlotResource::collection($slots),
                'message' => $request->service_id 
                    ? 'Available slots for selected service' 
                    : 'General available slots (service selection required for booking)'
            ], 'Available slots retrieved successfully'))->response();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => null
            ], 400);
        }
    }

    /**
     * Create a new appointment
     */
    public function store(StoreBookingRequest $request): JsonResponse
    {
        try {
            $appointment = Appointment::create([
                'date' => $request->date,
                'time' => $request->time,
                'service_id' => $request->service_id,
                'client_email' => $request->client_email,
                'client_name' => $request->client_name,
                'status' => 'pending_confirmation',
                'notes' => $request->notes
            ]);

            // Queue the confirmation email job (using test version for development)
            \App\Jobs\TestSendBookingConfirmationJob::dispatch($appointment->id)
                ->delay(now()->addSeconds(2)); // Send email after 2 seconds

            // Schedule cleanup job for 20 minutes from now (15 min expiry + 5 min buffer)
            CleanupExpiredBookingsJob::dispatch()
                ->delay(now()->addMinutes(20));

            return (new ApiResponseResource([
                'appointment' => new AppointmentResource($appointment),
                'appointment_id' => $appointment->id,
                'status' => 'pending_confirmation',
                'confirmation_required' => true,
                'expires_in_minutes' => 15,
                'note' => 'Your appointment is NOT confirmed yet. You must click the confirmation link in your email to complete the booking.'
            ], 'Booking request submitted! Please check your email and confirm your appointment within 15 minutes to complete your booking.', 202))->response();

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process booking request: ' . $e->getMessage(),
                'data' => null
            ], 400);
        }
    }

    /**
     * Get appointments for a date range
     */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        $startDate = $request->start_date ?? Carbon::today();
        $endDate = $request->end_date ?? Carbon::today()->addDays(30);

        $appointments = $this->bookingService->getAppointmentsForDateRange($startDate, $endDate);

        return (new ApiResponseResource(
            AppointmentResource::collection($appointments),
            'Appointments retrieved successfully'
        ))->response();
    }

    /**
     * Check appointment status
     */
    public function checkStatus($id): JsonResponse
    {
        $appointment = Appointment::findOrFail($id);
        
        return (new ApiResponseResource([
            'id' => $appointment->id,
            'status' => $appointment->status,
            'confirmation_sent_at' => $appointment->confirmation_sent_at,
            'confirmation_expires_at' => $appointment->confirmation_expires_at,
            'confirmed_at' => $appointment->confirmed_at,
            'is_expired' => $appointment->confirmation_expires_at && \Carbon\Carbon::parse($appointment->confirmation_expires_at)->isPast(),
            'appointment' => new AppointmentResource($appointment->load('service'))
        ], 'Appointment status retrieved successfully'))->response();
    }

    /**
     * Get confirmation token for testing
     */
    public function getConfirmationToken($id): JsonResponse
    {
        try {
            $appointment = Appointment::findOrFail($id);
            
            if (!$appointment->confirmation_token) {
                return response()->json([
                    'success' => false,
                    'message' => 'No confirmation token found. The email job may not have run yet.',
                    'data' => [
                        'appointment_id' => $appointment->id,
                        'status' => $appointment->status,
                        'confirmation_sent_at' => $appointment->confirmation_sent_at
                    ]
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'data' => [
                    'appointment_id' => $appointment->id,
                    'confirmation_token' => $appointment->confirmation_token,
                    'confirmation_url' => route('appointments.confirm', [
                        'token' => $appointment->confirmation_token,
                        'id' => $appointment->id
                    ]),
                    'expires_at' => $appointment->confirmation_expires_at,
                    'is_expired' => $appointment->confirmation_expires_at && \Carbon\Carbon::parse($appointment->confirmation_expires_at)->isPast()
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get confirmation token: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Confirm appointment via email link
     */
    public function confirmAppointment($token, $id): JsonResponse
    {
        try {
            $appointment = Appointment::where('id', $id)
                ->where('confirmation_token', $token)
                ->where('status', 'pending_confirmation')
                ->first();

            if (!$appointment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid or expired confirmation link.'
                ], 404);
            }

            // Check if confirmation has expired
            if ($appointment->confirmation_expires_at && \Carbon\Carbon::parse($appointment->confirmation_expires_at)->isPast()) {
                $appointment->update(['status' => 'expired']);
                return response()->json([
                    'success' => false,
                    'message' => 'Confirmation link has expired. Please book a new appointment.'
                ], 410);
            }

            $appointment->update([
                'status' => 'confirmed',
                'confirmed_at' => now(),
                'confirmation_ip' => request()->ip()
            ]);

            // Send confirmation email
            SendBookingConfirmedJob::dispatch($appointment->id)
                ->delay(now()->addSeconds(2)); // Send after 2 seconds

            return response()->json([
                'success' => true,
                'message' => 'Appointment confirmed! Your booking is now complete. You will receive a confirmation email shortly.',
                'data' => [
                    'appointment' => $appointment->load('service'),
                    'confirmed_at' => $appointment->confirmed_at,
                    'status' => 'confirmed'
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to confirm appointment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel an appointment
     */
    public function cancel(Request $request, $id): JsonResponse
    {
        $request->validate([
            'reason' => 'nullable|string|max:500'
        ]);

        try {
            $appointment = $this->bookingService->cancelAppointment($id, $request->reason);

            return response()->json([
                'success' => true,
                'message' => 'Appointment cancelled successfully!',
                'data' => $appointment
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
