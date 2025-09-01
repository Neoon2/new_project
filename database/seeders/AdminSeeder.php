<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'user_type' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'gender' => 'male',
            'phone' => '+1234567890',
            'email_verified_at' => now(),
        ]);

        // Create super admin user
        User::create([
            'first_name' => 'Super',
            'last_name' => 'Admin',
            'user_type' => 'admin',
            'email' => 'superadmin@example.com',
            'password' => Hash::make('password'),
            'gender' => 'female',
            'phone' => '+1234567891',
            'email_verified_at' => now(),
        ]);
    }
}
