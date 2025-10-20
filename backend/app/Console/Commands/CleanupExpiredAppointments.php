<?php

namespace App\Console\Commands;

use App\Jobs\CleanupExpiredBookingsJob;
use Illuminate\Console\Command;

class CleanupExpiredAppointments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'appointments:cleanup-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up expired appointment confirmations';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting cleanup of expired appointments...');
        
        // Dispatch the cleanup job
        CleanupExpiredBookingsJob::dispatch();
        
        $this->info('Cleanup job dispatched successfully.');
        
        return 0;
    }
}
