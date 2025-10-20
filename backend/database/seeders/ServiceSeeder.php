<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Haircut',
                'description' => 'Professional haircut and styling',
                'duration_minutes' => 30,
                'price' => 25.00,
                'is_active' => true,
            ],
            [
                'name' => 'Hair Color',
                'description' => 'Full hair coloring service',
                'duration_minutes' => 120,
                'price' => 80.00,
                'is_active' => true,
            ],
            [
                'name' => 'Haircut + Beard Trim',
                'description' => 'Complete grooming service for men',
                'duration_minutes' => 45,
                'price' => 35.00,
                'is_active' => true,
            ],
            [
                'name' => 'Hair Wash & Style',
                'description' => 'Professional hair wash and styling',
                'duration_minutes' => 45,
                'price' => 30.00,
                'is_active' => true,
            ],
            [
                'name' => 'Highlights',
                'description' => 'Partial hair highlighting service',
                'duration_minutes' => 90,
                'price' => 65.00,
                'is_active' => true,
            ],
            [
                'name' => 'Blow Dry',
                'description' => 'Professional blow dry and styling',
                'duration_minutes' => 30,
                'price' => 20.00,
                'is_active' => true,
            ],
            [
                'name' => 'Hair Treatment',
                'description' => 'Deep conditioning and hair treatment',
                'duration_minutes' => 60,
                'price' => 40.00,
                'is_active' => true,
            ],
            [
                'name' => 'Updo Styling',
                'description' => 'Elegant updo and special occasion styling',
                'duration_minutes' => 75,
                'price' => 55.00,
                'is_active' => true,
            ],
            [
                'name' => 'Bridal Hair',
                'description' => 'Complete bridal hair styling and consultation',
                'duration_minutes' => 120,
                'price' => 120.00,
                'is_active' => true,
            ],
            [
                'name' => 'Hair Extensions',
                'description' => 'Professional hair extension application',
                'duration_minutes' => 180,
                'price' => 150.00,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
