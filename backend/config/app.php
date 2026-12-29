<?php
declare(strict_types=1);

function pvct_env(string $key, string $fallback = ''): string
{
    static $loaded = false;
    if (!$loaded) {
        $file = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
        if (is_file($file)) {
            foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
                [$name, $value] = explode('=', $line, 2);
                if (getenv(trim($name)) === false) putenv(trim($name) . '=' . trim($value, " \t\"") );
            }
        }
        $loaded = true;
    }
    $value = getenv($key);
    return $value === false ? $fallback : $value;
}

$configuredOrigins = array_filter(array_map('trim', explode(',', pvct_env('PVCT_ALLOWED_ORIGINS', 'http://localhost:3000,http://localhost'))));
$trustedFrontendOrigins = ['https://pvct.vercel.app', 'https://pvct.srtechcreators.in'];

return [
    'name' => 'PVCT API',
    'environment' => pvct_env('PVCT_ENV', 'local'),
    'timezone' => pvct_env('PVCT_TIMEZONE', 'Asia/Kolkata'),
    'db' => [
        'host' => pvct_env('PVCT_DB_HOST', '127.0.0.1'),
        'port' => pvct_env('PVCT_DB_PORT', '3306'),
        'name' => pvct_env('PVCT_DB_NAME', 'pvct'),
        'user' => pvct_env('PVCT_DB_USER', 'root'),
        'password' => pvct_env('PVCT_DB_PASSWORD', ''),
    ],
    'cors_origins' => array_values(array_unique(array_merge($configuredOrigins, $trustedFrontendOrigins))),
    'session_minutes' => (int) pvct_env('PVCT_SESSION_MINUTES', '120'),
    'refresh_days' => (int) pvct_env('PVCT_REFRESH_DAYS', '30'),
];
