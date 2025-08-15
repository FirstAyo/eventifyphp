<?php
// db_connect.php
// Handles database connection for Eventify

// Database credentials
$servername = "localhost"; // Change if not using local server
$username   = "root";      // My XAMPP Username (it is the default => Use your username if it is not root)
$password   = "";          // password for my XAMPP (it is default => Use your password if you have one)
$dbname     = "eventify_db"; // My database name

// Create new database connection
$conn = @new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // Stop execution if connection fails
    die("Database connection failed. Please try again later.");
}

// Set character set to UTF-8 for multi-language support
$conn->set_charset("utf8mb4");

// Optional (debug only):
// echo "Database connected successfully!";
?>
