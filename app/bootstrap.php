<?php
declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));
ini_set('display_errors', '0');
error_reporting(E_ALL);

spl_autoload_register(static function (string $class): void {
    $prefixes = [
        'App\\Core\\' => ROOT_PATH . '/app/core/',
        'App\\Models\\' => ROOT_PATH . '/app/models/',
        'App\\Controllers\\' => ROOT_PATH . '/app/controllers/',
    ];
    foreach ($prefixes as $prefix => $directory) {
        if (str_starts_with($class, $prefix)) {
            $file = $directory . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (is_file($file)) {
                require $file;
            }
            return;
        }
    }
});

require ROOT_PATH . '/app/core/helpers.php';

$envFile = ROOT_PATH . '/.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $_ENV[trim($key)] = trim(trim($value), "\"'");
    }
}

date_default_timezone_set((string) env('APP_TIMEZONE', 'Asia/Singapore'));
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('stockease_session');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

$router = new App\Core\Router();
require ROOT_PATH . '/app/routes.php';
