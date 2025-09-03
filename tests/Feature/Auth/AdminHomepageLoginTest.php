<?php

use App\Models\User;
use App\Models\OtpCode;
use Illuminate\Support\Facades\Hash;

test('admin user can login through homepage modal and redirects to admin dashboard', function () {
    // Create an admin user
    $admin = User::factory()->create([
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
        'user_type' => 'admin',
    ]);

    // Step 1: Submit credentials through homepage login modal
    $response = $this->post('/login', [
        'email' => 'admin@example.com',
        'password' => 'password',
    ]);

    // Should redirect back with OTP pending
    $response->assertRedirect();
    $this->assertSessionHas('otp_pending', true);
    $this->assertSessionHas('otp_login_user', $admin->id);

    // Verify OTP was created
    $otpRecord = OtpCode::where('user_id', $admin->id)
        ->where('purpose', 'login')
        ->whereNull('consumed_at')
        ->first();

    expect($otpRecord)->not->toBeNull();

    // Step 2: Verify OTP and complete login
    $response = $this->post('/login/otp/verify', [
        'otp' => $otpRecord->code,
    ]);

    // Admin should be redirected to admin dashboard, not user homepage
    $response->assertRedirect(route('admin.dashboard'));
    $response->assertSessionHas('success', 'Admin login successful! Welcome to the dashboard.');

    // Verify user is authenticated and is admin
    $this->assertAuthenticated();
    expect(auth()->user()->user_type)->toBe('admin');

    // Verify OTP session state is cleared
    $this->assertSessionMissing('otp_pending');
    $this->assertSessionMissing('otp_login_user');
});

test('regular user still redirects to user homepage', function () {
    // Create a regular user
    $user = User::factory()->create([
        'email' => 'user@example.com',
        'password' => Hash::make('password'),
        'user_type' => 'customer', // or whatever the default user type is
    ]);

    // Step 1: Submit credentials
    $response = $this->post('/login', [
        'email' => 'user@example.com',
        'password' => 'password',
    ]);

    // Should redirect back with OTP pending
    $response->assertRedirect();
    $this->assertSessionHas('otp_pending', true);

    // Get the OTP
    $otpRecord = OtpCode::where('user_id', $user->id)
        ->where('purpose', 'login')
        ->whereNull('consumed_at')
        ->first();

    // Step 2: Verify OTP
    $response = $this->post('/login/otp/verify', [
        'otp' => $otpRecord->code,
    ]);

    // Regular user should be redirected to user homepage
    $response->assertRedirect(route('user.homepage'));
    $response->assertSessionHas('success', 'Login successful! Welcome back.');

    // Verify user is authenticated and is not admin
    $this->assertAuthenticated();
    expect(auth()->user()->user_type)->not->toBe('admin');
});

test('admin login page still works independently', function () {
    // Create an admin user
    $admin = User::factory()->create([
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
        'user_type' => 'admin',
    ]);

    // Test direct admin login (no OTP required)
    $response = $this->post('/admin/login', [
        'email' => 'admin@example.com',
        'password' => 'password',
    ]);

    // Should redirect directly to admin dashboard
    $response->assertRedirect(route('admin.dashboard'));

    // Verify user is authenticated and is admin
    $this->assertAuthenticated();
    expect(auth()->user()->user_type)->toBe('admin');
});

test('non admin cannot login through admin login page', function () {
    // Create a regular user
    $user = User::factory()->create([
        'email' => 'user@example.com',
        'password' => Hash::make('password'),
        'user_type' => 'customer',
    ]);

    // Try to login through admin login page
    $response = $this->post('/admin/login', [
        'email' => 'user@example.com',
        'password' => 'password',
    ]);

    // Should fail with validation error
    $response->assertSessionHasErrors(['email']);
    $this->assertGuest();
});
