<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Local Configuration Example
 *
 * Copy this file to config.local.php and update with your local settings.
 * The config.local.php file is ignored by git for security.
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'your_username');
define('DB_PASSWORD', 'your_password');
define('DB_NAME', 'ev');

// Application Settings
define('APP_NAME', 'SmartIOT EV Charging');
define('APP_URL', 'http://localhost/SmartIOT');
define('APP_DEBUG', true); // Set to false in production

// Timezone
define('APP_TIMEZONE', 'UTC');
