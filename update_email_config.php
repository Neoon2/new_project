<?php

/**
 * Update Email Configuration for Instant Email Sending
 */

$envFile = __DIR__ . '/.env';

if (!file_exists($envFile)) {
    echo "Error: .env file not found.\n";
    exit(1);
}

// Read current .env content
$envContent = file_get_contents($envFile);

// Define the email configuration updates
$emailUpdates = [
    'MAIL_MAILER' => 'smtp',
    'MAIL_HOST' => 'smtp.gmail.com',
    'MAIL_PORT' => '587',
    'MAIL_ENCRYPTION' => 'tls',
    'MAIL_FROM_ADDRESS' => '"noreply@j4winmassage.com"',
    'MAIL_FROM_NAME' => '"J4win Massage"'
];

// Update each configuration
foreach ($emailUpdates as $key => $value) {
    $pattern = '/^' . preg_quote($key, '/') . '=.*$/m';
    $replacement = $key . '=' . $value;
    
    if (preg_match($pattern, $envContent)) {
        $envContent = preg_replace($pattern, $replacement, $envContent);
    } else {
        // Add the configuration if it doesn't exist
        $envContent .= "\n" . $replacement;
    }
}

// Write back to .env file
file_put_contents($envFile, $envContent);

echo "Email configuration updated successfully!\n";
echo "Configuration applied:\n";
foreach ($emailUpdates as $key => $value) {
    echo "- $key=$value\n";
}

echo "\nNote: For Gmail SMTP, you'll need to:\n";
echo "1. Set MAIL_USERNAME to your Gmail address\n";
echo "2. Set MAIL_PASSWORD to your Gmail App Password\n";
echo "3. Run: php artisan config:clear\n";
echo "4. Run: php artisan cache:clear\n";

?>
