<?php
function loadEnv($path) {
    if (!file_exists($path)) {
        die("❌ .env file NOT found at: " . $path);
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos(trim($line), '#') !== 0) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            putenv(sprintf('%s=%s', $key, $value));
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}

loadEnv(__DIR__ . '/.env');

$token = getenv('TELEGRAM_BOT_TOKEN') ?: $_ENV['TELEGRAM_BOT_TOKEN'] ?? 'NOT SET';
$chatId = getenv('TELEGRAM_CHAT_ID') ?: $_ENV['TELEGRAM_CHAT_ID'] ?? 'NOT SET';

echo "Token: " . $token . "<br>";
echo "Chat ID: " . $chatId;
?>