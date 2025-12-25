<?php
/**
 * Application Configuration
 * Basic settings for the Cat Cafe application
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database configuration
require_once __DIR__ . '/db.php';

// Include helper functions
require_once __DIR__ . '/../helpers/functions.php';

// Include authentication middleware
require_once __DIR__ . '/../middleware/auth.php';

// Application settings
define('APP_NAME', 'Cat Cafe');
define('BASE_URL', '/brewming/public'); // Adjust based on your setup
define('ADMIN_EMAIL', 'admin@catcafe.com');

