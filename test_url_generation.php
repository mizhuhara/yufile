<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Test URL generation
echo "APP_URL: " . config('app.url') . "\n";
echo "Storage disk 'public' configured: " . (config('filesystems.disks.public') ? 'Yes' : 'No') . "\n";

// Simulate generating a download URL
$testFileName = 'compressed_test.jpg';
$url = Storage::disk('public')->url($testFileName);

echo "\nGenerated URL for '$testFileName':\n";
echo $url . "\n\n";

// Check if it's the correct format
if (str_starts_with($url, 'http://127.0.0.1:8000')) {
    echo "✅ URL generation is CORRECT! Download should work.\n";
} else {
    echo "❌ URL generation is WRONG! Expected to start with 'http://127.0.0.1:8000'\n";
}
