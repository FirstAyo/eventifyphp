<?php
// login.php
// Handles user login and session creation

require_once 'db_connect.php';   // Database connection
require_once 'auth_session.php'; // Session & authentication helpers

// Process only POST requests
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Get form inputs
    $username_email = trim($_POST['username_email'] ?? '');
    $password       = $_POST['password'] ?? '';

    // 2. Basic validation
    if (empty($username_email) || empty($password)) {
        $_SESSION['login_error'] = "Please enter both username/email and password.";
        redirectTo("../login.php");
        exit;
    }

    // 3. Look up user by username or email
    $stmt = $conn->prepare("
        SELECT id, username, email, password_hash, role 
        FROM users 
        WHERE username = ? OR email = ?
    ");
    $stmt->bind_param("ss", $username_email, $username_email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        // User found
        $user = $result->fetch_assoc();

        // 4. Verify password
        if (password_verify($password, $user['password_hash'])) {
            // Correct password → set session variables
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['email']     = $user['email'];
            $_SESSION['role']      = $user['role'];

            // Optional: update last login
            $stmt_update = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
            $stmt_update->bind_param("i", $user['id']);
            $stmt_update->execute();
            $stmt_update->close();

            // Redirect to events page (or dashboard)
            redirectTo("../events.php");
            exit;
        } else {
            // Wrong password
            $_SESSION['login_error'] = "Invalid username/email or password.";
            redirectTo("../login.php");
            exit;
        }
    } else {
        // User not found
        $_SESSION['login_error'] = "Invalid username/email or password.";
        redirectTo("../login.php");
        exit;
    }

    $stmt->close();
} else {
    // Redirect if accessed without POST
    redirectTo("../login.php");
    exit;
}

// Close DB connection
$conn->close();
?>
