<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;

class TestAppointmentSeeder extends Seeder
{
    public function run()
    {
        // Get existing services and users
        $services = Service::where('is_active', true)->get();
        $users = User::where('role', 'customer')->get();
        
        if ($services->isEmpty() || $users->isEmpty()) {
            $this->command->info('No services or users found. Please seed services and users first.');
            return;
        }

        // Create test appointments with different statuses and dates
        $appointments = [
            // Recent confirmed appointments (last 7 days)
            [
                'service_id' => $services->random()->id,
                'status' => 'confirmed',
                'created_at' => Carbon::now()->subDays(2),
            ],
            [
                'service_id' => $services->random()->id,
                'status' => 'confirmed',
                'created_at' => Carbon::now()->subDays(3),
            ],
            [
                'service_id' => $services->random()->id,
                'status' => 'accepted',
                'created_at' => Carbon::now()->subDays(1),
            ],
            
            // Appointments from last 30 days
            [
                'service_id' => $services->random()->id,
                'status' => 'completed',
                'created_at' => Carbon::now()->subDays(15),
            ],
            [
                'service_id' => $services->random()->id,
                'status' => 'confirmed',
                'created_at' => Carbon::now()->subDays(20),
            ],
            [
                'service_id' => $services->random()->id,
                'status' => 'accepted',
                'created_at' => Carbon::now()->subDays(25),
            ],
            
            // Older appointments (should not appear in recent filters)
            [
                'service_id' => $services->random()->id,
                'status' => 'confirmed',
                'created_at' => Carbon::now()->subDays(40),
            ],
            
            // Pending appointments (should not be counted)
            [
                'service_id' => $services->random()->id,
                'status' => 'pending',
                'created_at' => Carbon::now()->subDays(1),
            ],
        ];

        foreach ($appointments as $appointmentData) {
            $user = $users->random();
            
            Appointment::create([
                'date' => $appointmentData['created_at']->format('Y-m-d'),
                'name' => $user->first_name . ' ' . $user->last_name,
                'user_id' => $user->id,
                'time' => '14:00',
                'contact_number' => '09123456789',
                'home_address' => '123 Test Street',
                'type' => 'home',
                'landmark' => 'Near Test Mall',
                'pax' => 2,
                'hours' => 2,
                'service' => $appointmentData['service_id'],
                'branch' => 'Makati',
                'therapist' => 'Test Therapist',
                'status' => $appointmentData['status'],
                'created_at' => $appointmentData['created_at'],
                'updated_at' => $appointmentData['created_at'],
            ]);
        }

        $this->command->info('Test appointments created successfully!');
    }
}
