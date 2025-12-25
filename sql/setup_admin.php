<?php
/**
 * Setup Script
 * Run this once to generate the correct password hash for the admin user
 * 
 * Usage: php sql/setup_admin.php
 * 
 * This script will:
 * 1. Generate the password hash for 'Admin123!'
 * 2. Update the database with the correct hash
 * 3. Output the SQL INSERT statement with the correct hash for schema.sql
 */

require_once __DIR__ . '/../app/config/db.php';

$password = 'Admin123!';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "========================================\n";
echo "Cat Cafe Admin Password Setup\n";
echo "========================================\n\n";
echo "Password: Admin123!\n";
echo "Generated hash: " . $hash . "\n\n";

echo "SQL INSERT statement (copy this to schema.sql if needed):\n";
echo "INSERT INTO users (name, email, password_hash, role) VALUES\n";
echo "('Admin', 'admin@catcafe.com', '" . $hash . "', 'admin');\n\n";

echo "Updating admin user in database...\n";

$conn = get_db_connection();
$stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE email = 'admin@catcafe.com'");
$stmt->bind_param("s", $hash);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "✓ Admin password hash updated successfully!\n";
    } else {
        echo "⚠ No rows updated. Admin user may not exist yet.\n";
        echo "  Make sure you've imported sql/schema.sql first.\n";
    }
} else {
    echo "✗ Error updating password hash: " . $conn->error . "\n";
}

$stmt->close();
$conn->close();

echo "\nSetup complete!\n";

