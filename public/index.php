<?php
/**
 * Main Index Page
 * Router that displays different pages based on ?page= parameter
 */

require_once __DIR__ . '/../app/config/config.php';

// Get page parameter, default to 'home'
$page = $_GET['page'] ?? 'home';

// Allowed pages (for security - prevent directory traversal)
$allowed_pages = ['home', 'menu', 'cats', 'contact'];

// If page is not in allowed list, default to home
if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}

// Include the page file
$page_file = __DIR__ . '/pages/' . $page . '.php';

if (file_exists($page_file)) {
    include $page_file;
} else {
    // Fallback to home if page file doesn't exist
    include __DIR__ . '/pages/home.php';
}

