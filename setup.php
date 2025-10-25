<?php

// Generate APP_KEY
$appKey = 'base64:' . base64_encode(random_bytes(32));

// Read .env.example
$envExample = file_get_contents(__DIR__ . '/.env.example');

// Replace GENERATE_THIS with actual key
$envContent = str_replace('APP_KEY=base64:GENERATE_THIS', 'APP_KEY=' . $appKey, $envExample);

// Write to .env
file_put_contents(__DIR__ . '/.env', $envContent);

echo "✅ APP_KEY generated and .env created!\n";
echo "APP_KEY: " . $appKey . "\n\n";

echo "📝 Next steps:\n";
echo "1. Update .env with your database credentials\n";
echo "2. Create database: CREATE DATABASE eggfarm;\n";
echo "3. Run: php artisan migrate\n";
echo "4. Run: npm run dev\n";
echo "5. Run: php artisan serve\n";
