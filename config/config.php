<?php
/**
 * Global application configuration
 */

// Change this to match where you deploy the /public folder
define('BASE_URL', '/blood-donation-system/public');

// Start the session for the whole app (used for authentication state)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Dhaka');

require_once __DIR__ . '/database.php';
