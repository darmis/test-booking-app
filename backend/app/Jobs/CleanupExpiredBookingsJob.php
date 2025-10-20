<?php

namespace App\Jobs;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CleanupExpiredBookingsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 1;
    public $timeout = 300; // 5 minutes

    public function handle(): void
    {
        $expiredAppointments = Appointment::where('status', 'pending_confirmation')
            ->where('confirmation_expires_at', '<', now())
            ->get();

        $deletedCount = 0;

        foreach ($expiredAppointments as $appointment) {
            try {
                // Log the cleanup
                Log::info('Cleaning up expired appointment', [
                    'appointment_id' => $appointment->id,
                    'client_email' => $appointment->client_email,
                    'expired_at' => $appointment->confirmation_expires_at
                ]);

                // Delete the expired appointment
                $appointment->delete();
                $deletedCount++;

            } catch (\Exception $e) {
                Log::error('Failed to cleanup expired appointment', [
                    'appointment_id' => $appointment->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        Log::info('CleanupExpiredBookingsJob completed', [
            'deleted_count' => $deletedCount,
            'total_expired' => $expiredAppointments->count()
        ]);
    }
}
