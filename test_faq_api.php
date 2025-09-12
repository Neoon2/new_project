<?php
// Simple test script to verify FAQ API
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Faq;

echo "=== FAQ API Test ===\n";
echo "Total FAQs in database: " . Faq::count() . "\n";
echo "Active FAQs: " . Faq::active()->count() . "\n\n";

echo "FAQ Data:\n";
$faqs = Faq::active()->ordered()->get(['id', 'question', 'answer']);
foreach ($faqs as $faq) {
    echo "ID: {$faq->id}\n";
    echo "Q: " . substr($faq->question, 0, 50) . "...\n";
    echo "A: " . substr($faq->answer, 0, 50) . "...\n";
    echo "---\n";
}
