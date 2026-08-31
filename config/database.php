<?php
/**
 * Database configuration
 * Update these credentials to match your local MySQL/XAMPP/WAMP setup.
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'blood_donation_system');
define('DB_USER', 'root');
define('DB_PASS', '');

function getDBConnection(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    return $pdo;
}
