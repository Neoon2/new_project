<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserManagementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user if not exists
        if (!User::where('email', 'admin@example.com')->exists()) {
            User::create([
                'first_name' => 'Admin',
                'last_name' => 'User',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'user_type' => 'admin',
                'phone' => '+1234567890',
                'gender' => 'male',
                'is_active' => true,
                'is_blocked' => false,
            ]);
        }

        // Create sample customer users
        $customers = [
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john.doe@example.com',
                'phone' => '+1234567891',
                'gender' => 'male',
                'is_active' => true,
                'is_blocked' => false,
            ],
            [
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'email' => 'jane.smith@example.com',
                'phone' => '+1234567892',
                'gender' => 'female',
                'is_active' => true,
                'is_blocked' => false,
            ],
            [
                'first_name' => 'Mike',
                'last_name' => 'Johnson',
                'email' => 'mike.johnson@example.com',
                'phone' => '+1234567893',
                'gender' => 'male',
                'is_active' => false,
                'is_blocked' => false,
            ],
            [
                'first_name' => 'Sarah',
                'last_name' => 'Williams',
                'email' => 'sarah.williams@example.com',
                'phone' => '+1234567894',
                'gender' => 'female',
                'is_active' => true,
                'is_blocked' => true,
                'blocked_reason' => 'Violated terms of service',
                'blocked_at' => now(),
            ],
            [
                'first_name' => 'David',
                'last_name' => 'Brown',
                'email' => 'david.brown@example.com',
                'phone' => '+1234567895',
                'gender' => 'male',
                'is_active' => true,
                'is_blocked' => false,
            ],
            [
                'first_name' => 'Emily',
                'last_name' => 'Davis',
                'email' => 'emily.davis@example.com',
                'phone' => '+1234567896',
                'gender' => 'female',
                'is_active' => true,
                'is_blocked' => false,
            ],
            [
                'first_name' => 'Robert',
                'last_name' => 'Miller',
                'email' => 'robert.miller@example.com',
                'phone' => '+1234567897',
                'gender' => 'male',
                'is_active' => false,
                'is_blocked' => false,
            ],
            [
                'first_name' => 'Lisa',
                'last_name' => 'Wilson',
                'email' => 'lisa.wilson@example.com',
                'phone' => '+1234567898',
                'gender' => 'female',
                'is_active' => true,
                'is_blocked' => false,
            ],
        ];

        foreach ($customers as $customer) {
            if (!User::where('email', $customer['email'])->exists()) {
                User::create([
                    'first_name' => $customer['first_name'],
                    'last_name' => $customer['last_name'],
                    'email' => $customer['email'],
                    'password' => Hash::make('password123'),
                    'user_type' => 'customer',
                    'phone' => $customer['phone'],
                    'gender' => $customer['gender'],
                    'is_active' => $customer['is_active'],
                    'is_blocked' => $customer['is_blocked'],
                    'blocked_reason' => $customer['blocked_reason'] ?? null,
                    'blocked_at' => $customer['blocked_at'] ?? null,
                ]);
            }
        }

        // Create a soft-deleted user for testing restore functionality
        $deletedUser = User::where('email', 'deleted.user@example.com')->withTrashed()->first();
        if (!$deletedUser) {
            $user = User::create([
                'first_name' => 'Deleted',
                'last_name' => 'User',
                'email' => 'deleted.user@example.com',
                'password' => Hash::make('password123'),
                'user_type' => 'customer',
                'phone' => '+1234567899',
                'gender' => 'male',
                'is_active' => true,
                'is_blocked' => false,
            ]);
            $user->delete(); // Soft delete
        }
    }
}
