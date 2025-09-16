<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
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
        // Respect rate limiting from Breeze's LoginRequest
        $request->ensureIsNotRateLimited();

        $credentials = $request->only('email', 'password');

        // Find user and validate password
        /** @var User|null $user */
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            // Count towards throttle on bad credentials
            RateLimiter::hit($request->throttleKey());
            return back()->withInput()->with('error', 'Login failed. Please check your credentials and try again.');
        }

        // Direct login without OTP
        $remember = $request->boolean('remember');
        Auth::login($user, $remember);

        $request->session()->regenerate();

        // Check if the authenticated user is an admin and redirect accordingly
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
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
