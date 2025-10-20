<?php

namespace App\Jobs;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SendBookingConfirmationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 60;
    public $backoff = [30, 60, 120];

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

        // Send confirmation email
        $confirmationUrl = route('appointments.confirm', [
            'token' => $confirmationToken,
            'id' => $appointment->id
        ]);

        try {
            Mail::send('emails.booking-confirmation', [
                'appointment' => $appointment,
                'confirmationUrl' => $confirmationUrl,
                'expiresAt' => $expiresAt,
            ], function ($message) use ($appointment) {
                $message->to($appointment->client_email, $appointment->client_name)
                        ->subject('Confirm Your Appointment Booking');
            });

            Log::info('Booking confirmation email sent', [
                'appointment_id' => $appointment->id,
                'email' => $appointment->client_email
            ]);

            // Schedule the confirmed email to be sent after confirmation
            // This will be triggered when the user confirms the appointment

        } catch (\Exception $e) {
            Log::error('Failed to send booking confirmation email', [
                'appointment_id' => $appointment->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        $appointment = Appointment::find($this->appointmentId);
        if ($appointment) {
            $appointment->update(['status' => 'cancelled']);
        }
        
        Log::error('SendBookingConfirmationJob failed', [
            'appointment_id' => $this->appointmentId,
            'error' => $exception->getMessage()
        ]);
    }
}
