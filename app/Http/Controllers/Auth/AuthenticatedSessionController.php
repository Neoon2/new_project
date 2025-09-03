<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Mail\OtpLoginMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use App\Models\User;
use App\Models\OtpCode;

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
     * Handle an incoming authentication request (step 1: credentials -> send OTP).
     */
    public function store(LoginRequest $request)
    {
        // Respect rate limiting from Breeze's LoginRequest
        $request->ensureIsNotRateLimited();

        $credentials = $request->only('email', 'password');

        // Find user and validate password without creating a login session yet
        /** @var User|null $user */
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            // Count towards throttle on bad credentials
            RateLimiter::hit($request->throttleKey());
            return back()->withInput()->with('error', 'Login failed. Please check your credentials and try again.');
        }

        // Rate limiting already checked; proceed to OTP
        $otp = (string) random_int(100000, 999999);
        $ttlMinutes = 5;

        // Invalidate previous unconsumed login OTPs for this user
        OtpCode::where('user_id', $user->id)
            ->where('purpose', 'login')
            ->whereNull('consumed_at')
            ->delete();

        // Create a new OTP record
        OtpCode::create([
            'user_id' => $user->id,
            'code' => $otp,
            'purpose' => 'login',
            'expires_at' => now()->addMinutes($ttlMinutes),
            'attempts' => 0,
        ]);

        // Send OTP email
        try {
            Mail::to($user->email)->send(new OtpLoginMail(
                otp: $otp,
                user: $user,
                validMinutes: $ttlMinutes
            ));
        } catch (\Throwable $e) {
            Log::error('OTP mail send failed', ['error' => $e->getMessage()]);
            if (app()->environment('local')) {
                // In local, proceed and expose OTP via session for testing
                $request->session()->put('debug_otp', $otp);
            } else {
                // In non-local, clean up and show error
                OtpCode::where('user_id', $user->id)
                    ->where('purpose', 'login')
                    ->whereNull('consumed_at')
                    ->delete();
                return back()->withInput()->with('error', 'We could not send the OTP email. Please try again later.');
            }
        }

        // Store session flag for OTP step
        $request->session()->put('otp_login_user', $user->id);
        $request->session()->put('otp_pending', true);
        $request->session()->put('otp_remember', $request->boolean('remember'));

        $status = 'We sent a 6-digit code to your email. Enter it to continue.';
        if (app()->environment('local') && $request->session()->has('debug_otp')) {
            $status .= ' (DEV: code ' . $request->session()->get('debug_otp') . ')';
        }
        return back()->with('status', $status);
    }

    /**
     * Verify OTP and complete login (step 2).
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $userId = $request->session()->get('otp_login_user');
        if (! $userId) {
            return back()->with('error', 'Your session expired. Please login again.');
        }

        // Fetch latest pending OTP for login purpose
        $otpRecord = OtpCode::where('user_id', $userId)
            ->where('purpose', 'login')
            ->whereNull('consumed_at')
            ->latest('id')
            ->first();

        if (! $otpRecord) {
            return back()->with('error', 'The code expired. Please request a new code.');
        }

        if ($otpRecord->isExpired()) {
            $otpRecord->delete();
            return back()->with('error', 'The code expired. Please request a new code.');
        }

        if ($otpRecord->code !== (string) $request->string('otp')) {
            $otpRecord->increment('attempts');
            return back()->with('error', 'Invalid code. Please try again.');
        }

        // Success: mark consumed and log in user
        $otpRecord->update(['consumed_at' => now()]);

        $remember = (bool) $request->session()->pull('otp_remember', false);
        Auth::loginUsingId($userId, $remember);

        // Clear OTP session state
        $request->session()->forget('otp_pending');
        $request->session()->forget('otp_login_user');
        $request->session()->regenerate();

        // Check if the authenticated user is an admin and redirect accordingly
        $user = Auth::user();
        if ($user && $user->user_type === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Admin login successful! Welcome to the dashboard.');
        }

        return redirect()->route('user.homepage')->with('success', 'Login successful! Welcome back.');
    }

    /**
     * Resend a new OTP code.
     */
    public function resendOtp(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('otp_login_user');
        if (! $userId) {
            return back()->with('error', 'Your session expired. Please login again.');
        }

        $user = User::find($userId);
        if (! $user) {
            return back()->with('error', 'User not found. Please login again.');
        }

        $otp = (string) random_int(100000, 999999);
        $ttlMinutes = 5;
        // Invalidate previous pending login OTPs
        OtpCode::where('user_id', $user->id)
            ->where('purpose', 'login')
            ->whereNull('consumed_at')
            ->delete();

        // Create a new OTP record
        OtpCode::create([
            'user_id' => $user->id,
            'code' => $otp,
            'purpose' => 'login',
            'expires_at' => now()->addMinutes($ttlMinutes),
            'attempts' => 0,
        ]);

        try {
            Mail::to($user->email)->send(new OtpLoginMail(
                otp: $otp,
                user: $user,
                validMinutes: $ttlMinutes
            ));
        } catch (\Throwable $e) {
            Log::error('OTP mail resend failed', ['error' => $e->getMessage()]);
            if (app()->environment('local')) {
                $request->session()->put('debug_otp', $otp);
            } else {
                return back()->with('error', 'We could not resend the OTP. Please try again later.');
            }
        }

        $status = 'A new code has been sent.';
        if (app()->environment('local') && $request->session()->has('debug_otp')) {
            $status .= ' (DEV: code ' . $request->session()->get('debug_otp') . ')';
        }
        return back()->with('status', $status);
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
