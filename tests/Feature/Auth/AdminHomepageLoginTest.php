<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('admin user can login through main login modal and redirects to admin dashboard', function () {
    // Create an admin user
    $admin = User::factory()->create([
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
        'user_type' => 'admin',
    ]);

    // Submit credentials through main login modal
    $response = $this->post('/login', [
        'email' => 'admin@example.com',
        'password' => 'password',
    ]);

    // Admin should be redirected to admin dashboard
    $response->assertRedirect(route('admin.dashboard'));
    $response->assertSessionHas('success', 'Admin login successful! Welcome to the dashboard.');

    // Verify user is authenticated and is admin
    $this->assertAuthenticated();
    expect(auth()->user()->user_type)->toBe('admin');
});

test('regular user redirects to user homepage', function () {
    // Create a regular user
    $user = User::factory()->create([
        'email' => 'user@example.com',
        'password' => Hash::make('password'),
        'user_type' => 'user',
    ]);

    // Submit credentials
    $response = $this->post('/login', [
        'email' => 'user@example.com',
        'password' => 'password',
    ]);

    // Regular user should be redirected to user homepage
    $response->assertRedirect(route('user.homepage'));
    $response->assertSessionHas('success', 'Login successful! Welcome back.');

    // Verify user is authenticated and is not admin
    $this->assertAuthenticated();
    expect(auth()->user()->user_type)->toBe('user');
});

test('admin logout redirects to homepage', function () {
    // Create and login as admin user
    $admin = User::factory()->create([
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
        'user_type' => 'admin',
    ]);

    $this->actingAs($admin);

    // Test admin logout
    $response = $this->post('/admin/logout');

    // Should redirect to homepage
    $response->assertRedirect(route('homepage'));
    $response->assertSessionHas('status', 'You have been logged out successfully.');

    // Verify user is no longer authenticated
    $this->assertGuest();
});
