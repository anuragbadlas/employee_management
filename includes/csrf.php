<?php
// Start the session only if a session is not already active
// PHP sessions store temporary data (like CSRF tokens) across page requests
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Create (or return) a secret CSRF token stored in the user's session.
 * CSRF tokens protect forms from fake requests sent from other websites.
 */
function generate_csrf_token()
{
    // Generate a new token only if one does not already exist in the session
    if (empty($_SESSION['csrf_token'])) {
        // random_bytes(32) creates 32 secure random bytes; bin2hex() makes it a safe text string
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Print a hidden HTML <input> field containing the CSRF token for POST forms.
 */
function csrf_field()
{
    $token = htmlspecialchars(generate_csrf_token(), ENT_QUOTES, 'UTF-8');
    echo '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

/**
 * Check if the CSRF token submitted by a form matches the session token.
 */
function verify_csrf_token($token)
{
    // Fail early if the session token is missing or the submitted token is not a string
    if (empty($_SESSION['csrf_token']) || !is_string($token)) {
        return false;
    }

    // Compare tokens using hash_equals() to prevent timing attacks
    return hash_equals($_SESSION['csrf_token'], $token);
}
