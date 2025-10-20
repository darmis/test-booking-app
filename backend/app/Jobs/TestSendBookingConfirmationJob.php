<?php

namespace App\Jobs;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TestSendBookingConfirmationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 60;

    public function __construct(
        public int $appointmentId
    ) {}

    public function handle(): void
    {
        $appointment = Appointment::with('service')->findOrFail($this->appointmentId);
        
        // Generate confirmation token
        $confirmationToken = Str::random(64);
        $expiresAt = now()->addMinutes(15); // 15 minutes to confirm
        
        // Update appointment with confirmation details
        $appointment->update([
            'confirmation_token' => $confirmationToken,
            'confirmation_sent_at' => now(),
            'confirmation_expires_at' => $expiresAt,
        ]);

        // Simulate email sending (for testing)
        Log::info('TEST: Booking confirmation email would be sent', [
            'appointment_id' => $appointment->id,
            'email' => $appointment->client_email,
            'confirmation_token' => $confirmationToken,
            'confirmation_url' => route('appointments.confirm', [
                'token' => $confirmationToken,
                'id' => $appointment->id
            ])
        ]);
    }
}
