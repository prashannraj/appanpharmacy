<?php
/**
 * Appan Pharmacy Management System - Bootstrap Configuration
 *
 * Core application bootstrap that loads environment configuration,
 * validates mandatory settings, and initializes the application foundation.
 *
 * @package AppanPharmacy
 * @version 1.0.0-alpha.1
 */

declare(strict_types=1);

// Load environment configuration first
require __DIR__ . '/environment.php';

// Validate mandatory environment variables
$mandatory_env = ['APP_NAME', 'APP_ENV', 'DB_CONNECTION', 'DB_HOST', 'DB_NAME', 'DB_USER'];
$missing = [];

foreach ($mandatory_env as $var) {
    if (!defined($var) && !isset($_ENV[$var] ?? null)) {
        $missing[] = $var;
    }
}

if (!empty($missing)) {
    $message = 'Missing mandatory environment variables: ' . implode(', ', $missing);
    error_log($message);
    // Display generic error - never reveal specific config details
    header('HTTP/1.1 500 Internal Server Error');
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Configuration error']);
    exit(0);
}

// Set default timezone if not already configured
if (!defined('APP_TIMEZONE')) {
    date_default_timezone_set('Asia/Kathmandu');
}

// Set default locale if not configured
if (!defined('APP_LOCALE')) {
    define('APP_LOCALE', 'en_NP');
}

// Initialize application constants
define('APP_NAME', $_ENV['APP_NAME'] ?? 'Appan Pharmacy Management System');
define('APP_ENV', $_ENV['APP_ENV'] ?? 'development');
define('APP_DEBUG', filter_var($_ENV['APP_DEBUG'] ?? '0', FILTER_VALIDATE_BOOLEAN));
define('APP_TIMEZONE', $_ENV['APP_TIMEZONE'] ?? 'Asia/Kathmandu');
define('APP_LOCALE', $_ENV['APP_LOCALE'] ?? 'en_NP');
define('APP_BASE_URL', $_ENV['APP_BASE_URL'] ?? 'http://localhost');

/**
 * Log a secure startup message (no credentials revealed)
 * @string $message The startup message to log
 * @return void
 */
function log_startup(string $message): void {
    $timestamp = date('Y-m-d H:i:s');
    error_log("[{$timestamp}] APP BOOT: {$message}");
}

log_startup('Appan Pharmacy Bootstrap initialized');
log_startup('Environment: ' . APP_ENV);
log_startup('Timezone: ' . APP_TIMEZONE);
log_startup('Locale: ' . APP_LOCALE);
