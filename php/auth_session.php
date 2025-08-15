<?php
// auth_session.php
// Manages user sessions and login status

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if a user is logged in
 * @return bool True if logged in, false if not
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Get current user's ID
 * @return int|null User ID if logged in, else null
 */
function getUserId() {
    return isLoggedIn() ? $_SESSION['user_id'] : null;
}

/**
 * Get current user's username
 * @return string|null Username if logged in, else null
 */
function getUsername() {
    return isLoggedIn() ? $_SESSION['username'] : null;
}

/**
 * Get current user's role (e.g., admin, organizer)
 * @return string|null Role if logged in, else null
 */
function getUserRole() {
    return isLoggedIn() ? $_SESSION['role'] : null;
}

/**
 * Redirect user to another page
 * @param string $url Page URL
 */
function redirectTo($url) {
    header("Location: " . $url);
    exit; // Always stop execution after redirect
}
?>