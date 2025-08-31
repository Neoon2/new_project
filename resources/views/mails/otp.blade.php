<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>{{ $subject ?? (config('app.name') . ' OTP') }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
  </head>
  <body style="margin: 0; font-family: 'Poppins', sans-serif; background: #ffffff; font-size: 14px;">
    <div
      style="
        max-width: 680px;
        margin: 0 auto;
        padding: 45px 30px 60px;
        background: #f4f7ff;
        {{ isset($backgroundUrl) && $backgroundUrl ? 'background-image: url(' . $backgroundUrl . ');' : '' }}
        background-repeat: no-repeat;
        background-size: 800px 452px;
        background-position: top center;
        font-size: 14px;
        color: #434343;
      "
    >
      <header>
        <table style="width: 100%;">
          <tbody>
            <tr style="height: 0;">
              <td>
                @if(!empty($logoUrl))
                  <img alt="{{ $appName ?? config('app.name') }}" src="{{ $logoUrl }}" height="30" style="display: inline-block; border: 0; outline: 0; text-decoration: none;" />
                @else
                  <span style="font-size: 18px; font-weight: 600; color: #1f1f1f;">{{ $appName ?? config('app.name') }}</span>
                @endif
              </td>
              <td style="text-align: right;">
                <span style="font-size: 16px; line-height: 30px; color: #ffffff;">
                  {{ $date ?? (\Carbon\Carbon::now()->format('d M, Y')) }}
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </header>

      <main>
        <div
          style="
            margin: 0;
            margin-top: 70px;
            padding: 92px 30px 115px;
            background: #ffffff;
            border-radius: 30px;
            text-align: center;
          "
        >
          <div style="width: 100%; max-width: 489px; margin: 0 auto;">
            <h1 style="margin: 0; font-size: 24px; font-weight: 500; color: #1f1f1f;">
              {{ $title ?? 'Your One-Time Password (OTP)' }}
            </h1>
            <p style="margin: 0; margin-top: 17px; font-size: 16px; font-weight: 500;">
              {{ __('Hey') }} {{ $name ?? $userName ?? 'there' }},
            </p>
            <p style="margin: 0; margin-top: 17px; font-weight: 500; letter-spacing: 0.56px; color: #434343;">
              {{ $intro ?? 'Use the following OTP to continue your request.' }}
              {{ __('This code is valid for') }}
              <span style="font-weight: 600; color: #1f1f1f;">{{ $validMinutes ?? 5 }} {{ (($validMinutes ?? 5) == 1) ? 'minute' : 'minutes' }}</span>.
              {{ __('Do not share this code with anyone.') }}
            </p>
            <p style="margin: 0; margin-top: 60px; font-size: 40px; font-weight: 600; letter-spacing: 25px; color: #ba3d4f;">
              {{ $otp ?? '123456' }}
            </p>
            @if(!empty($ctaUrl) && !empty($ctaText))
              <div style="margin-top: 40px;">
                <a href="{{ $ctaUrl }}" target="_blank" style="display: inline-block; background: #1f7aec; color: #ffffff; text-decoration: none; padding: 12px 22px; border-radius: 10px; font-weight: 600;">
                  {{ $ctaText }}
                </a>
              </div>
            @endif
          </div>
        </div>

        <p style="max-width: 460px; margin: 0 auto; margin-top: 90px; text-align: center; font-weight: 500; color: #8c8c8c;">
          {{ __('Need help?') }}
          @if(!empty($supportEmail))
            {{ __('Email us at') }}
            <a href="mailto:{{ $supportEmail }}" style="color: #499fb6; text-decoration: none;">{{ $supportEmail }}</a>
          @endif
          @if(!empty($helpCenterUrl))
            {{ __('or visit our') }}
            <a href="{{ $helpCenterUrl }}" target="_blank" style="color: #499fb6; text-decoration: none;">{{ __('Help Center') }}</a>
          @endif
        </p>
      </main>

      <footer style="width: 100%; max-width: 490px; margin: 20px auto 0; text-align: center; border-top: 1px solid #e6ebf1;">
        <p style="margin: 0; margin-top: 40px; font-size: 16px; font-weight: 600; color: #434343;">
          {{ $companyName ?? ($appName ?? config('app.name')) }}
        </p>
        @if(!empty($companyAddress))
          <p style="margin: 0; margin-top: 8px; color: #434343;">{{ $companyAddress }}</p>
        @endif
        @if(!empty($socials) && is_array($socials))
          <div style="margin: 0; margin-top: 16px;">
            @foreach($socials as $social)
              <a href="{{ $social['url'] ?? '#' }}" target="_blank" style="display: inline-block; {{ !$loop->first ? 'margin-left: 8px;' : '' }}">
                @if(!empty($social['icon']))
                  <img width="36" alt="{{ $social['label'] ?? 'Social' }}" src="{{ $social['icon'] }}" style="display: inline-block; border: 0; outline: 0; text-decoration: none;" />
                @else
                  <span style="font-size: 12px; color: #499fb6;">{{ $social['label'] ?? 'Link' }}</span>
                @endif
              </a>
            @endforeach
          </div>
        @endif
        <p style="margin: 0; margin-top: 16px; color: #434343;">
          {{ $copyright ?? ('Copyright © ' . (now()->year) . ' ' . ($companyName ?? ($appName ?? config('app.name'))) . '. ' . __('All rights reserved.')) }}
        </p>
      </footer>
    </div>
  </body>
</html>
