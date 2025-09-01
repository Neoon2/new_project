<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create test customer users
        $customers = [
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'user_type' => 'customer',
                'email' => 'john.doe@example.com',
                'password' => Hash::make('password'),
                'gender' => 'male',
                'phone' => '+1234567892',
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'user_type' => 'customer',
                'email' => 'jane.smith@example.com',
                'password' => Hash::make('password'),
                'gender' => 'female',
                'phone' => '+1234567893',
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Mike',
                'last_name' => 'Johnson',
                'user_type' => 'customer',
                'email' => 'mike.johnson@example.com',
                'password' => Hash::make('password'),
                'gender' => 'male',
                'phone' => '+1234567894',
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Sarah',
                'last_name' => 'Wilson',
                'user_type' => 'customer',
                'email' => 'sarah.wilson@example.com',
                'password' => Hash::make('password'),
                'gender' => 'female',
                'phone' => '+1234567895',
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'David',
                'last_name' => 'Brown',
                'user_type' => 'customer',
                'email' => 'david.brown@example.com',
                'password' => Hash::make('password'),
                'gender' => 'male',
                'phone' => '+1234567896',
                'email_verified_at' => now(),
            ],
        ];

        foreach ($customers as $customer) {
            User::create($customer);
        }
    }
}
