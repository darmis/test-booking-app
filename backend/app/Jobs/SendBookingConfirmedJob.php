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

class SendBookingConfirmedJob implements ShouldQueue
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
        
        try {
            Mail::send('emails.booking-confirmed', [
                'appointment' => $appointment,
            ], function ($message) use ($appointment) {
                $message->to($appointment->client_email, $appointment->client_name)
                        ->subject('Appointment Confirmed - We\'re Waiting for You!');
            });

            Log::info('Booking confirmed email sent', [
                'appointment_id' => $appointment->id,
                'email' => $appointment->client_email
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send booking confirmed email', [
                'appointment_id' => $appointment->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
}
