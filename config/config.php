<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Main Configuration File
 *
 * This file contains the default configuration settings.
 * For local development, create a config.local.php file with your own settings.
 */

// Prevent direct access
if (!defined('SMARTIOT_ROOT')) {
    define('SMARTIOT_ROOT', dirname(__DIR__));
}

// Load local configuration if exists (for development)
$localConfig = __DIR__ . '/config.local.php';
if (file_exists($localConfig)) {
    require_once $localConfig;
}

// Database Configuration
if (!defined('DB_HOST')) {
    define('DB_HOST', 'localhost');
}
if (!defined('DB_USERNAME')) {
    define('DB_USERNAME', 'root');
}
if (!defined('DB_PASSWORD')) {
    define('DB_PASSWORD', '');
}
if (!defined('DB_NAME')) {
    define('DB_NAME', 'ev');
}

// Application Settings
if (!defined('APP_NAME')) {
    define('APP_NAME', 'SmartIOT EV Charging');
}
if (!defined('APP_URL')) {
    define('APP_URL', 'http://localhost/SmartIOT');
}
if (!defined('APP_DEBUG')) {
    define('APP_DEBUG', false);
}

// Session Configuration
if (!defined('SESSION_LIFETIME')) {
    define('SESSION_LIFETIME', 3600); // 1 hour
}

// Charging Configuration
if (!defined('CHARGING_START_HOUR')) {
    define('CHARGING_START_HOUR', 6); // 6 AM
}
if (!defined('CHARGING_END_HOUR')) {
    define('CHARGING_END_HOUR', 22); // 10 PM
}
if (!defined('SLOT_DURATION_MINUTES')) {
    define('SLOT_DURATION_MINUTES', 45);
}
if (!defined('CHARGING_RATE_PER_MINUTE')) {
    define('CHARGING_RATE_PER_MINUTE', 0.50); // $0.50 per minute
}

// Timezone
if (!defined('APP_TIMEZONE')) {
    define('APP_TIMEZONE', 'UTC');
}
date_default_timezone_set(APP_TIMEZONE);

// Error Reporting (based on debug mode)
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
