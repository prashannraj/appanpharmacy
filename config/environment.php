<?php
declare(strict_types=1);
/**
 * Appan Pharmacy Management System - Environment Configuration
 *
 * Defines application environment settings loaded from .env file or system environment variables.
 * This file is never committed to version control.
 *
 * For local XAMPP development: copy to .env and configure locally.
 * For production: set environment variables in the web server/FPM configuration.
 *
 * Critical Security: Never expose real production credentials in source control.
 * The .env file must be added to .gitignore and never committed.
 *
 * @package AppanPharmacy
 * @version 1.0.0-alpha.1
 */

// Application Environment
/**
 * Application environment: development, staging, production
 * Determines which configuration settings to load and the security level enforced.
 */
define('APP_ENV', $_ENV['APP_ENV'] ?? 'development');

/**
 * Application debug mode.
 * Must be false in production. Never true on public-facing systems.
 */
define('APP_DEBUG', filter_var($_ENV['APP_DEBUG'] ?? '0', FILTER_VALIDATE_BOOLEAN));

/**
 * Application timezone.
 * Used for all date/time operations. Should be Asia/Kathmandu for Nepal.
 */
define('APP_TIMEZONE', $_ENV['APP_TIMEZONE'] ?? 'Asia/Kathmandu');

/**
 * Application locale.
 * Used for UI localization and date formatting.
 */
define('APP_LOCALE', $_ENV['APP_LOCALE'] ?? 'en_NP');

/**
 * Base URL for the application.
 * Used for generating absolute URLs in emails, redirects, etc.
 */
define('APP_BASE_URL', $_ENV['APP_BASE_URL'] ?? 'http://localhost');

/**
 * Application version.
 * Used for cache busting, API versioning, and reporting.
 */
define('APP_VERSION', $_ENV['APP_VERSION'] ?? '1.0.0-alpha.1');

/**
 * Application timezone override.
 * Allows overriding the default timezone for specific operations.
 * Should only be used with explicit justification.
 */
define('APP_TIMEZONE_OVERRIDE', $_ENV['APP_TIMEZONE_OVERRIDE'] ?? null);

/**
 * SMTP configuration keys (loaded but never logged or exposed).
 * These are read from environment at runtime and never stored in source.
 */
// SMTP settings are intentionally not defined as constants here.
// They are loaded dynamically from environment and used only for mail sending.
// Access via config/smtp.php or environment variables directly.

log_startup('Environment configuration loaded');
log_startup('APP_ENV: ' . APP_ENV);
log_startup('APP_DEBUG: ' . (APP_DEBUG ? 'true' : 'false'));
log_startup('APP_TIMEZONE: ' . APP_TIMEZONE);
