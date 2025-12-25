<?php
/**
 * Logout Page
 * Destroys session and redirects to login
 */

require_once __DIR__ . '/../app/config/config.php';

// Destroy session
$_SESSION = array();

// Delete session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Redirect to login
set_flash('success', 'You have been logged out successfully.');
redirect(url('login.php'));

