<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpRegistrationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $otp;
    public User $user;
    public int $validMinutes;

    public function __construct(string $otp, User $user, int $validMinutes = 5)
    {
        $this->otp = $otp;
        $this->user = $user;
        $this->validMinutes = $validMinutes;
    }

    public function build()
    {
        return $this
            ->subject(config('app.name') . ' Registration Verification Code')
            ->view('mails.otp')
            ->with([
                'otp' => $this->otp,
                'name' => $this->user->first_name ?? 'there',
                'validMinutes' => $this->validMinutes,
                'appName' => config('app.name'),
                'title' => 'Your Registration Verification Code',
                'intro' => 'Use the following code to complete your registration.',
                'supportEmail' => config('mail.from.address'),
            ]);
    }
}
