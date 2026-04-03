<?php
/**
 * Database Configuration
 * Pre-configured for XAMPP local development
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'student_results_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Create PDO connection with global variable
$conn = null;

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $conn = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}
?>
