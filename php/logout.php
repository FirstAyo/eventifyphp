<?php
// logout.php
// Destroys the user session and redirects to the homepage.

// Include the session management file to ensure session_start() is called
require_once 'auth_session.php';

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to the homepage
redirectTo("../index.php");

exit; // Always stop execution after redirect
?>
