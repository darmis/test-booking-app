<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WorkingHour;

class WorkingHourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if working hours already exist to prevent duplicates
        if (WorkingHour::count() > 0) {
            return;
        }

        // Monday to Friday: 9:00 AM - 6:00 PM
        for ($day = 1; $day <= 5; $day++) {
            WorkingHour::create([
                'day_of_week' => $day,
                'start_time' => '09:00:00',
                'end_time' => '18:00:00',
                'is_active' => true,
            ]);
        }

        // Saturday: 9:00 AM - 4:00 PM
        WorkingHour::create([
            'day_of_week' => 6, // Saturday
            'start_time' => '09:00:00',
            'end_time' => '16:00:00',
            'is_active' => true,
        ]);

        // Sunday: Closed (no working hours created)
        // This demonstrates how to handle closed days
    }
}



