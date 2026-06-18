<?php
/**
 * Database Configuration File
 * Secure connection using PDO Prepared Statements
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'hacker');
define('DB_PASS', 'password123'); // Replace 'password' with the actual password
define('DB_NAME', 'magerwa_vehicle_tracking');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        )
    );
} catch (PDOException $e) {
    die('Database Connection Error: ' . $e->getMessage());
}

// Helper function to escape output
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Helper function for SQL LIKE queries with wildcards
function likeEscape($string) {
    return str_replace(array('\\', '%', '_'), array('\\\\', '\\%', '\\_'), $string);
}
