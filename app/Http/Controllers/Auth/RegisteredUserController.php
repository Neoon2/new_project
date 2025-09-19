<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpRegistrationMail;
use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request (Step 1: Create user and send OTP).
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Create user but don't log them in yet
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'user_type' => 'user', // Default user type, can be changed as needed
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Generate OTP for registration verification
        $otp = (string) random_int(100000, 999999);
        $ttlMinutes = 5;

        // Invalidate previous unconsumed registration OTPs for this user
        OtpCode::where('user_id', $user->id)
            ->where('purpose', 'registration')
            ->whereNull('consumed_at')
            ->delete();

        // Create a new OTP record
        OtpCode::create([
            'user_id' => $user->id,
            'code' => $otp,
            'purpose' => 'registration',
            'expires_at' => now()->addMinutes($ttlMinutes),
            'attempts' => 0,
        ]);

        // Send OTP email
        try {
            Mail::to($user->email)->send(new OtpRegistrationMail(
                otp: $otp,
                user: $user,
                validMinutes: $ttlMinutes
            ));
            
            $status = 'We sent a 6-digit verification code to your email. Enter it to complete registration.';
        } catch (\Throwable $e) {
            Log::error('Registration OTP mail failed', ['error' => $e->getMessage()]);
            
            // In local environment, show the OTP for debugging
            if (app()->environment('local')) {
                $request->session()->put('debug_otp', $otp);
                $status = 'Email sending failed, but here is your verification code for testing: ' . $otp;
            } else {
                // In production, don't delete the user, just inform them about the issue
                $status = 'There was an issue sending the verification email. Please contact support or try registering again.';
            }
        }

        $request->session()->put('otp_registration_user', $user->id);
        $request->session()->put('otp_pending', true);

        return back()->with('status', $status);
    }

    /**
     * Verify OTP and complete registration (Step 2).
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $userId = $request->session()->get('otp_registration_user');
        if (! $userId) {
            return back()->with('error', 'Your session expired. Please register again.');
        }

        // Fetch latest pending OTP for registration purpose
        $otpRecord = OtpCode::where('user_id', $userId)
            ->where('purpose', 'registration')
            ->whereNull('consumed_at')
            ->latest('id')
            ->first();

        if (! $otpRecord) {
            return back()->with('error', 'The code expired. Please register again.');
        }

        if ($otpRecord->isExpired()) {
            $otpRecord->delete();
            return back()->with('error', 'The code expired. Please register again.');
        }

        if ($otpRecord->code !== (string) $request->string('otp')) {
            $otpRecord->increment('attempts');
            return back()->with('error', 'Invalid code. Please try again.');
        }

        // Success: mark consumed and complete registration
        $otpRecord->update(['consumed_at' => now()]);

        $user = User::find($userId);
        if (!$user) {
            return back()->with('error', 'User not found. Please register again.');
        }

        // Clear all OTP-related session data to prevent verification form from appearing again
        $request->session()->forget(['otp_registration_user', 'otp_pending', 'debug_otp']);

        event(new Registered($user));

        // Log in the user
        Auth::login($user);

<<<<<<<<< Temporary merge branch 1
<<<<<<<<< Temporary merge branch 1
=========
>>>>>>>>> Temporary merge branch 2
        // Clear OTP session state
        $request->session()->forget('otp_pending');
        $request->session()->forget('otp_registration_user');
        $request->session()->regenerate();

        return redirect(route('user.homepage', absolute: false))->with('success', 'Registration successful! Welcome to our platform.');
    }

    /**
     * Resend a new OTP code for registration.
     */
    public function resendOtp(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('otp_registration_user');
        if (! $userId) {
            return back()->with('error', 'Your session expired. Please register again.');
        }

        $user = User::find($userId);
        if (! $user) {
            return back()->with('error', 'User not found. Please register again.');
        }

        $otp = (string) random_int(100000, 999999);
        $ttlMinutes = 5;
        
        // Invalidate previous pending registration OTPs
        OtpCode::where('user_id', $user->id)
            ->where('purpose', 'registration')
            ->whereNull('consumed_at')
            ->delete();

        // Create a new OTP record
        OtpCode::create([
            'user_id' => $user->id,
            'code' => $otp,
            'purpose' => 'registration',
            'expires_at' => now()->addMinutes($ttlMinutes),
            'attempts' => 0,
        ]);

        try {
            Mail::to($user->email)->send(new OtpRegistrationMail(
                otp: $otp,
                user: $user,
                validMinutes: $ttlMinutes
            ));
        } catch (\Throwable $e) {
            Log::error('Registration OTP resend failed', ['error' => $e->getMessage()]);
            if (app()->environment('local')) {
                $request->session()->put('debug_otp', $otp);
            } else {
                return back()->with('error', 'We could not resend the verification code. Please try again later.');
            }
        }

        $status = 'A new verification code has been sent.';
        if (app()->environment('local') && $request->session()->has('debug_otp')) {
            $status .= ' (DEV: code ' . $request->session()->get('debug_otp') . ')';
        }
        return back()->with('status', $status);
<<<<<<<<< Temporary merge branch 1
=========
        return redirect(route('user.homepage', absolute: false))->with('registration_success', true);
>>>>>>>>> Temporary merge branch 2
=========
>>>>>>>>> Temporary merge branch 2
    }
}
