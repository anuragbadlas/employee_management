<?php
// Start (resume) the current session so PHP can access and clear it
session_start();

// Clear all session variables from memory (such as admin_id and admin_email)
$_SESSION = [];

// Destroy the session completely on the server
session_destroy();

// Redirect the user back to the login page
header('Location: login.php');
// Stop running the script immediately after redirecting
exit;
