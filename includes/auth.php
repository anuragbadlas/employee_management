<?php
// Start the session only if a session is not already active
// PHP needs an active session to read $_SESSION['admin_id']
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if an admin is logged in before allowing access to a page.
 * Call this at the top of every internal page.
 */
function require_login()
{
    // If admin_id is missing from the session, the user is not logged in
    if (empty($_SESSION['admin_id'])) {
        // Redirect to login.php (use ../login.php when called from a subfolder like employees/)
        $login_url = file_exists('login.php') ? 'login.php' : '../login.php';
        header('Location: ' . $login_url);
        // Stop running the script immediately so protected HTML/data is never sent
        exit;
    }
}
