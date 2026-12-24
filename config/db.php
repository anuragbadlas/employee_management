<?php
// Database credentials (XAMPP defaults)
$host = '127.0.0.1';
$dbname = 'employee_management';
$username = 'root';
$password = ''; // Default XAMPP MySQL password is empty
$charset = 'utf8mb4';

// Data Source Name (DSN)
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

// PDO options for security and clean error handling
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Return rows as associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Use real prepared statements
];

try {
    // Create the PDO connection
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    // Show a generic message so internal database details (host, table names, credentials) are never leaked
    die('Database connection failed. Please try again later.');
}