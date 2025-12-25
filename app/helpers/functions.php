<?php
/**
 * Helper Functions
 * Simple utility functions for common tasks
 */

/**
 * Escape output for safe HTML display
 * Prevents XSS attacks by converting special characters
 * 
 * @param string $str The string to escape
 * @return string Escaped string safe for HTML output
 */
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to a URL
 * If URL starts with /, it's treated as absolute and BASE_URL is prepended if needed
 * Otherwise, it's treated as relative to BASE_URL
 * 
 * @param string $url The URL to redirect to (can be relative path like 'index.php' or absolute like '/public/index.php')
 */
function redirect($url) {
    // If URL starts with /public/, replace with BASE_URL
    if (strpos($url, '/public/') === 0) {
        $url = str_replace('/public', BASE_URL, $url);
    } elseif (strpos($url, '/') === 0 && strpos($url, BASE_URL) !== 0) {
        // If it's an absolute path but doesn't include BASE_URL, prepend BASE_URL
        $url = BASE_URL . $url;
    } elseif (strpos($url, 'http') !== 0 && strpos($url, BASE_URL) !== 0) {
        // If it's a relative path and doesn't start with BASE_URL, prepend BASE_URL
        $url = BASE_URL . '/' . ltrim($url, '/');
    }
    header("Location: " . $url);
    exit();
}

/**
 * Set a flash message in session
 * Flash messages are displayed once and then cleared
 * 
 * @param string $type Message type: 'success', 'error', 'info', 'warning'
 * @param string $msg The message to display
 */
function set_flash($type, $msg) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $msg;
}

/**
 * Get and clear flash message
 * Returns array with 'type' and 'message', or null if no flash message
 * 
 * @return array|null Array with 'type' and 'message' keys, or null
 */
function get_flash() {
    if (isset($_SESSION['flash_message'])) {
        $flash = [
            'type' => $_SESSION['flash_type'] ?? 'info',
            'message' => $_SESSION['flash_message']
        ];
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
        return $flash;
    }
    return null;
}

/**
 * Check if user is logged in
 * 
 * @return bool True if user is logged in, false otherwise
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_email']);
}

/**
 * Get current logged in user ID
 * 
 * @return int|null User ID if logged in, null otherwise
 */
function get_user_id() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Validate email format
 * 
 * @param string $email Email address to validate
 * @return bool True if valid, false otherwise
 */
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Sanitize input string
 * Removes whitespace and prepares for database
 * 
 * @param string $data The string to sanitize
 * @return string Sanitized string
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

/**
 * Get asset URL
 * Returns the full path to an asset file (CSS, JS, images)
 * 
 * @param string $path The asset path relative to public/assets (e.g., 'css/style.css')
 * @return string Full URL path to the asset
 */
function asset_url($path) {
    return BASE_URL . '/assets/' . ltrim($path, '/');
}

/**
 * Get page URL
 * Returns the full path to a page
 * 
 * @param string $path The page path relative to public (e.g., 'index.php' or 'admin/index.php')
 * @param array $params Optional query parameters as associative array
 * @return string Full URL path to the page
 */
function url($path, $params = []) {
    $url = BASE_URL . '/' . ltrim($path, '/');
    if (!empty($params)) {
        $url .= '?' . http_build_query($params);
    }
    return $url;
}

