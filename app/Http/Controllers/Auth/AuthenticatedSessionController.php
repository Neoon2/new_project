<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use App\Models\User;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        $request->ensureIsNotRateLimited();
        $credentials = $request->only('email', 'password');
        $user = User::where('email', $credentials['email'])->first();
        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($request->throttleKey());
            return back()->withInput()->with('error', 'Login failed. Please check your credentials and try again.');
        }
        
        // Enable remember me by default for better session persistence
        $remember = $request->boolean('remember', true);
        Auth::login($user, $remember);
        $request->session()->regenerate();
        
        // Clear any lingering OTP session data to prevent verification forms from appearing
        $request->session()->forget(['otp_registration_user', 'otp_pending', 'debug_otp']);
        
        ActivityLogger::logLogin("User logged in: {$user->name} ({$user->email})");
        if ($user->user_type === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Admin login successful! Welcome to the dashboard.');
        }
        return redirect()->route('user.homepage')->with('success', 'Login successful! Welcome back.');
    }


    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Log the logout activity before logging out
        if (Auth::check()) {
            ActivityLogger::logLogout("User logged out: " . Auth::user()->name . " (" . Auth::user()->email . ")");
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
