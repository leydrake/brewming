<?php
/**
 * Authentication Middleware
 * Simple function to protect admin pages
 */

/**
 * Require authentication for admin pages
 * Redirects to login page if user is not logged in
 */
function require_auth() {
    if (!is_logged_in()) {
        set_flash('error', 'Please login to access this page.');
        redirect('/public/login.php');
    }
}

