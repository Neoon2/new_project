# Email Configuration Setup

## Current Issue
The application is currently configured to use the `log` mail driver, which only logs emails instead of sending them. This is why verification codes are not being sent to users.

## Quick Fix for Local Development

### Option 1: Use Mailtrap (Recommended for Testing)
1. Sign up for a free account at [Mailtrap.io](https://mailtrap.io)
2. Create a new inbox
3. Update your `.env` file with these settings:

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Option 2: Use Gmail SMTP (For Real Email Sending)
1. Enable 2-factor authentication on your Gmail account
2. Generate an App Password for your application
3. Update your `.env` file:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_gmail@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="your_gmail@gmail.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Option 3: Continue with Log Driver (Development Only)
Keep the current settings but the app will show OTP codes in the browser for testing:

```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"
```

## After Updating .env
1. Clear the configuration cache: `php artisan config:clear`
2. Clear the application cache: `php artisan cache:clear`
3. Restart your web server

## Testing Email Functionality
After configuration, test the registration process:
1. Register a new user
2. Check your email inbox (or Mailtrap inbox)
3. Verify the OTP code works correctly
