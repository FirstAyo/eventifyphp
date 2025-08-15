<?php
// register.php
// Handles new user registration

require_once 'db_connect.php';
require_once 'auth_session.php';

// Process only POST requests
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get user input
    $username         = trim($_POST['username'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Basic validation
    $errors = [];

    if ($username === '' || !preg_match("/^[a-zA-Z0-9_]{3,20}$/", $username)) {
        $errors[] = "Username must be 3–20 characters, letters/numbers/underscores only.";
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid or missing email address.";
    }
    if ($password === '' || strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    if (!empty($errors)) {
        $_SESSION['registration_errors'] = $errors;
        redirectTo("../register.php");
        exit;
    }

    // Check if username/email already exists
    $stmt_check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt_check->bind_param("ss", $username, $email);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        $_SESSION['registration_errors'] = ["Username or Email already exists."];
        $stmt_check->close();
        redirectTo("../register.php");
        exit;
    }
    $stmt_check->close();

    // Hash the password securely
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user into the database
    $stmt_insert = $conn->prepare("
        INSERT INTO users (username, email, password_hash, registration_date, role) 
        VALUES (?, ?, ?, NOW(), 'user')
    ");
    $stmt_insert->bind_param("sss", $username, $email, $hashed_password);

    if ($stmt_insert->execute()) {
        $_SESSION['registration_success'] = "Registration successful! Please log in.";
        redirectTo("../login.php");
        exit;
    } else {
        $_SESSION['registration_errors'] = ["Registration failed. Please try again later."];
        redirectTo("../register.php");
        exit;
    }

    $stmt_insert->close();
} else {
    // Redirect if accessed directly
    redirectTo("../register.php");
    exit;
}

$conn->close();
?>
