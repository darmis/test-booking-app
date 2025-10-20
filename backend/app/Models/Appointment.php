<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'time',
        'service_id',
        'client_email',
        'client_name',
        'status',
        'notes'
    ];

    protected $casts = [
        'date' => 'date',
        'time' => 'datetime:H:i',
    ];

    /**
     * Get the service associated with the appointment
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Scope to get appointments for a specific date
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    /**
     * Scope to get appointments for a specific time
     */
    public function scopeForTime($query, $time)
    {
        return $query->whereTime('time', $time);
    }

    /**
     * Scope to get active appointments (not cancelled)
     */
    public function scopeActive($query)
    {
        return $query->where('status', '!=', 'cancelled');
    }

    /**
     * Check if appointment is in the past
     */
    public function isPast()
    {
        $appointmentDateTime = Carbon::parse($this->date->format('Y-m-d') . ' ' . $this->time->format('H:i:s'));
        return $appointmentDateTime->isPast();
    }

    /**
     * Get formatted appointment time
     */
    public function getFormattedTimeAttribute()
    {
        return $this->time->format('H:i');
    }

    /**
     * Get formatted appointment date
     */
    public function getFormattedDateAttribute()
    {
        return $this->date->format('Y-m-d');
    }
}

