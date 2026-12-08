<?php
declare(strict_types=1);

/**
 * Application bootstrap — load env, config, helpers, start session.
 */

if (defined('JAGMOHAN_BOOTSTRAPPED')) {
    return;
}
define('JAGMOHAN_BOOTSTRAPPED', true);

define('ROOT_PATH', dirname(__DIR__));
define('STORAGE_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'storage');
define('CONFIG_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'config');

// Load .env if present
$envFile = ROOT_PATH . DIRECTORY_SEPARATOR . '.env';
if (is_readable($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines !== false) {
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#') {
                continue;
            }
            if (strpos($line, '=') === false) {
                continue;
            }
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            if (
                (str_starts_with($value, '"') && str_ends_with($value, '"')) ||
                (str_starts_with($value, "'") && str_ends_with($value, "'"))
            ) {
                $value = substr($value, 1, -1);
            }
            if ($key !== '' && getenv($key) === false) {
                putenv("{$key}={$value}");
                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;
            }
        }
    }
}

// Polyfill for PHP < 8.0 / 8.1
if (!function_exists('str_starts_with')) {
    function str_starts_with(string $haystack, string $needle): bool
    {
        return $needle === '' || strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}
if (!function_exists('str_ends_with')) {
    function str_ends_with(string $haystack, string $needle): bool
    {
        return $needle === '' || substr($haystack, -strlen($needle)) === $needle;
    }
}
if (!function_exists('str_contains')) {
    function str_contains(string $haystack, string $needle): bool
    {
        return $needle === '' || strpos($haystack, $needle) !== false;
    }
}

date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'Asia/Kolkata');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once ROOT_PATH . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'functions.php';

$GLOBALS['site'] = require CONFIG_PATH . DIRECTORY_SEPARATOR . 'site.php';
$GLOBALS['pricing'] = require CONFIG_PATH . DIRECTORY_SEPARATOR . 'pricing.php';
$GLOBALS['services'] = require CONFIG_PATH . DIRECTORY_SEPARATOR . 'services.php';
$GLOBALS['razorpay'] = require CONFIG_PATH . DIRECTORY_SEPARATOR . 'razorpay.php';
$GLOBALS['mail_config'] = require CONFIG_PATH . DIRECTORY_SEPARATOR . 'mail.php';

// Allow env override for business email / base URL
if (getenv('BUSINESS_EMAIL')) {
    $GLOBALS['site']['email'] = getenv('BUSINESS_EMAIL');
}
if (getenv('APP_BASE_URL')) {
    $GLOBALS['site']['base_url'] = rtrim((string) getenv('APP_BASE_URL'), '/');
}

// If APP_BASE_URL is empty OR points to a different host (e.g. leftover localhost
// after uploading .env to live hosting), auto-detect from the current request.
$configuredBase = (string) ($GLOBALS['site']['base_url'] ?? '');
$currentHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
$configuredHost = '';
if ($configuredBase !== '') {
    $configuredHost = strtolower((string) (parse_url($configuredBase, PHP_URL_HOST) ?: ''));
}
$baseLooksWrong = $configuredBase === ''
    || ($currentHost !== '' && $configuredHost !== '' && $configuredHost !== $currentHost);

if ($baseLooksWrong) {
    $GLOBALS['site']['base_url'] = detect_base_url();
}
