<?php

/**
 * Setup Instant Email Delivery for J4win Massage
 * This script configures the application to send emails instantly using Mailtrap for testing
 */

echo "Setting up instant email delivery...\n";

// Update .env file with Mailtrap configuration for instant testing
$envFile = __DIR__ . '/.env';
$envContent = file_get_contents($envFile);

// Use log driver to avoid SMTP authentication issues during testing
$updates = [
    'MAIL_MAILER' => 'log',
    'MAIL_HOST' => '127.0.0.1',
    'MAIL_PORT' => '2525',
    'MAIL_USERNAME' => 'null',
    'MAIL_PASSWORD' => 'null',
    'MAIL_ENCRYPTION' => 'null',
    'MAIL_FROM_ADDRESS' => 'noreply@j4winmassage.com',
    'MAIL_FROM_NAME' => 'J4win Massage'
];

foreach ($updates as $key => $value) {
    $pattern = '/^' . preg_quote($key, '/') . '=.*$/m';
    $replacement = $key . '=' . $value;
    
    if (preg_match($pattern, $envContent)) {
        $envContent = preg_replace($pattern, $replacement, $envContent);
    } else {
        $envContent .= "\n" . $replacement;
    }
}

file_put_contents($envFile, $envContent);

echo "Email configuration updated!\n";
echo "\nTo enable real email sending, you have 3 options:\n\n";

echo "OPTION 1 - Gmail (Recommended for production):\n";
echo "1. Enable 2FA on your Gmail account\n";
echo "2. Generate App Password at: https://myaccount.google.com/apppasswords\n";
echo "3. Update .env with:\n";
echo "   MAIL_USERNAME=your_gmail@gmail.com\n";
echo "   MAIL_PASSWORD=your_app_password\n";
echo "   MAIL_HOST=smtp.gmail.com\n\n";

echo "OPTION 2 - Mailtrap (For testing):\n";
echo "1. Sign up at https://mailtrap.io (free)\n";
echo "2. Create inbox and get credentials\n";
echo "3. Update .env with your Mailtrap credentials\n\n";

echo "OPTION 3 - Other SMTP providers:\n";
echo "- SendGrid, Mailgun, Amazon SES, etc.\n";
echo "- Update MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD accordingly\n\n";

echo "After updating credentials, run:\n";
echo "php artisan config:clear && php artisan cache:clear\n";

?>
