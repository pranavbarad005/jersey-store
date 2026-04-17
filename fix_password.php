<?php
/**
 * Admin Password Reset Utility
 * Run this ONCE to reset the admin password, then DELETE this file.
 * Usage: http://yourdomain/jerseystore/fix_password.php?key=RESET_KEY
 */

// Simple security key — change this before using
define('RESET_KEY', 'jerseystore_reset_2024');

if (($_GET['key'] ?? '') !== RESET_KEY) {
    http_response_code(403);
    die('Access denied. Provide the correct reset key.');
}

require_once 'includes/db.php';

$newPassword = 'admin123'; // Change this to your desired password
$hash = password_hash($newPassword, PASSWORD_BCRYPT);

// Ensure admin user exists
$check = $pdo->prepare("SELECT id FROM admin_users WHERE username = 'admin'");
$check->execute();
if ($check->fetch()) {
    $pdo->prepare("UPDATE admin_users SET password = ? WHERE username = 'admin'")->execute([$hash]);
    echo "<p>Admin password updated to: <strong>{$newPassword}</strong></p>";
} else {
    $pdo->prepare("INSERT INTO admin_users (username, password) VALUES ('admin', ?)")->execute([$hash]);
    echo "<p>Admin user created with password: <strong>{$newPassword}</strong></p>";
}

echo "<p><strong>IMPORTANT:</strong> Delete this file immediately after use.</p>";
echo "<p><a href='login.php'>Go to Admin Login</a></p>";
