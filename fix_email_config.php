<?php

/**
 * Fix Email Configuration for J4win Massage
 * This script fixes the .env file and sets up working email configuration
 */

echo "Fixing email configuration...\n";

$envFile = __DIR__ . '/.env';

// Check if .env exists, if not copy from .env.example
if (!file_exists($envFile)) {
    if (file_exists(__DIR__ . '/.env.example')) {
        copy(__DIR__ . '/.env.example', $envFile);
        echo "Created .env file from .env.example\n";
    } else {
        echo "Error: Neither .env nor .env.example found!\n";
        exit(1);
    }
}

// Read current .env content
$envContent = file_get_contents($envFile);

// Clean up any malformed lines and set proper email configuration
$lines = explode("\n", $envContent);
$cleanLines = [];
$mailConfigSet = false;

foreach ($lines as $line) {
    $line = trim($line);
    
    // Skip empty lines and comments
    if (empty($line) || strpos($line, '#') === 0) {
        $cleanLines[] = $line;
        continue;
    }
    
    // Skip existing MAIL_ configurations to replace them
    if (strpos($line, 'MAIL_') === 0) {
        continue;
    }
    
    // Keep other configurations
    $cleanLines[] = $line;
}

// Add proper email configuration at the end
$cleanLines[] = '';
$cleanLines[] = '# Email Configuration';
$cleanLines[] = 'MAIL_MAILER=log';
$cleanLines[] = 'MAIL_HOST=127.0.0.1';
$cleanLines[] = 'MAIL_PORT=2525';
$cleanLines[] = 'MAIL_USERNAME=null';
$cleanLines[] = 'MAIL_PASSWORD=null';
$cleanLines[] = 'MAIL_ENCRYPTION=null';
$cleanLines[] = 'MAIL_FROM_ADDRESS=noreply@j4winmassage.com';
$cleanLines[] = 'MAIL_FROM_NAME="J4win Massage"';

// Write the cleaned content back to .env
$cleanContent = implode("\n", $cleanLines);
file_put_contents($envFile, $cleanContent);

echo "Email configuration fixed!\n";
echo "Using 'log' driver - emails will be logged to storage/logs/laravel.log\n";
echo "This avoids SMTP authentication issues during development.\n\n";

echo "To enable real email sending later:\n";
echo "1. Update MAIL_MAILER=smtp\n";
echo "2. Set proper MAIL_HOST, MAIL_USERNAME, MAIL_PASSWORD\n";
echo "3. Run: php artisan config:clear\n\n";

echo "Current email settings:\n";
$newLines = explode("\n", $cleanContent);
foreach ($newLines as $line) {
    if (strpos($line, 'MAIL_') === 0) {
        echo "  $line\n";
    }
}

?>
