<?php
/**
 * Database Configuration
 * Simple database connection file using mysqli
 */

// Database connection settings
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'catcafe');

/**
 * Get database connection
 * Returns mysqli connection object
 */
function get_db_connection() {
    // Create connection
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        // Don't show raw errors to users in production
        die("Connection failed. Please contact the administrator.");
    }
    
    // Set charset to utf8mb4 for proper character encoding
    $conn->set_charset("utf8mb4");
    
    return $conn;
}

