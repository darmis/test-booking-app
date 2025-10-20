<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class WorkingHour extends Model
{
    use HasFactory;

    protected $fillable = [
        'day_of_week',
        'start_time',
        'end_time',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    /**
     * Scope to get active working hours
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get working hours for a specific day
     */
    public function scopeForDay($query, $dayOfWeek)
    {
        return $query->where('day_of_week', $dayOfWeek);
    }

    /**
     * Get formatted time range
     */
    public function getFormattedTimeRangeAttribute()
    {
        return $this->start_time->format('H:i') . ' - ' . $this->end_time->format('H:i');
    }

    /**
     * Get day name
     */
    public function getDayNameAttribute()
    {
        $days = [
            0 => 'Sunday',
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday'
        ];

        return $days[$this->day_of_week] ?? 'Unknown';
    }

    /**
     * Check if a time falls within working hours
     */
    public function isTimeWithinWorkingHours($time)
    {
        try {
            $time = Carbon::parse($time)->format('H:i:s');
            $startTime = $this->start_time->format('H:i:s');
            $endTime = $this->end_time->format('H:i:s');

            // Handle case where working hours span midnight (e.g., 22:00 - 06:00)
            if ($startTime > $endTime) {
                return $time >= $startTime || $time <= $endTime;
            }

            return $time >= $startTime && $time <= $endTime;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check if a service duration fits within working hours
     */
    public function canAccommodateService($startTime, $durationMinutes)
    {
        try {
            $start = Carbon::parse($startTime);
            $end = $start->copy()->addMinutes($durationMinutes);
            
            $startTimeFormatted = $start->format('H:i:s');
            $endTimeFormatted = $end->format('H:i:s');
            
            // Check if start time is within working hours
            if (!$this->isTimeWithinWorkingHours($startTimeFormatted)) {
                return false;
            }
            
            // Check if end time is within working hours
            if (!$this->isTimeWithinWorkingHours($endTimeFormatted)) {
                return false;
            }
            
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Generate time slots for this working hour
     */
    public function generateTimeSlots($intervalMinutes = 30)
    {
        $slots = [];
        $start = Carbon::parse($this->start_time->format('H:i'));
        $end = Carbon::parse($this->end_time->format('H:i'));

        while ($start->lt($end)) {
            $slots[] = $start->format('H:i');
            $start->addMinutes($intervalMinutes);
        }

        return $slots;
    }
}
