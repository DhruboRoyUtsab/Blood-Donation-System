<?php
/**
 * Utility: generate a password_hash() value for manual DB seeding.
 * Usage: visit hash_generator.php?password=YourPassword
 * (Delete this file before deploying to production!)
 */
$password = $_GET['password'] ?? 'Admin@123';
echo "Password: " . htmlspecialchars($password) . "<br>";
echo "Hash: " . password_hash($password, PASSWORD_DEFAULT);
