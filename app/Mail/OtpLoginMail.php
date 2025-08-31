<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpLoginMail extends Mailable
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
            ->subject(config('app.name') . ' Login Code')
            ->view('mails.otp')
            ->with([
                'otp' => $this->otp,
                'name' => $this->user->name ?? ($this->user->first_name ?? 'there'),
                'validMinutes' => $this->validMinutes,
                'appName' => config('app.name'),
                'title' => 'Your One-Time Login Code',
                'intro' => 'Use the following code to finish signing in.',
                'supportEmail' => config('mail.from.address'),
            ]);
    }
}
