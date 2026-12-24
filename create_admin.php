<?php
// One-time setup script to create the first admin account.
// IMPORTANT: Delete this file after running it once so nobody can create extra admins.

// Load the database connection ($pdo)
require_once 'config/db.php';

// Set the admin email and plain-text password (only used here to create the hash)
$email = 'anurag90@gmail.com';
$plain_password = 'anurag@9027';

// Hash the password using PHP's default strong algorithm (currently bcrypt)
// Never save plain-text passwords in the database
$password_hash = password_hash($plain_password, PASSWORD_DEFAULT);

try {
    // Prepare the INSERT query with ? placeholders to prevent SQL injection
    $stmt = $pdo->prepare('INSERT INTO admins (email, password_hash) VALUES (?, ?)');

    // Execute the query safely by passing the email and hashed password
    $stmt->execute([$email, $password_hash]);

    echo 'Admin created successfully!';
} catch (PDOException $e) {
    // Show an error if the insert fails (for example, if the email already exists)
    echo 'Error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
