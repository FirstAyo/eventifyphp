<?php
// It ensures session variables can be used for messages.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'php/auth_session.php';

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Eventify</title>
    <!-- Inter Font from Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Link to custom CSS -->
    <link rel="stylesheet" href="css/register.css">
    <link rel="stylesheet" href="css/menu.css" />
    <link rel="stylesheet" href="css/footer.css" />
</head>
<body>
    <!-- Header Section -->
    <?php include 'includes/menu.php'; ?>

    <!-- Main Content -->
    <main class="main-content container flex-center">
        
    <?php
        // Display messages from session
        if (isset($_SESSION['registration_errors']) && !empty($_SESSION['registration_errors'])) {
            echo "<div class='message-box message-error'>";
            foreach ($_SESSION['registration_errors'] as $error) {
                echo "<p>" . htmlspecialchars($error) . "</p>";
            }
            echo "</div>";
            unset($_SESSION['registration_errors']); // Clear the message after displaying
        }
        
        ?>


        <div class="form-card">
            <h1 class="form-title">Create Your Account</h1>
            <form action="php/register.php" method="POST" class="auth-form">

                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" placeholder="Choose a username" required
                           class="form-input">
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email address" required
                           class="form-input">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a password" required
                           class="form-input">
                </div>

                <div class="form-group">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required
                           class="form-input">
                </div>

                <!-- select to select user roles -->

                <!-- <div class="form-group">
                    <label for="user_role" class="form-label">User Role</label>
                           <select name="user_role" id="user_role" class="form-input">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                            <option value="organizer">Organizer</option>
                           </select>
                </div> -->

                <button type="submit" class="btn-primary full-width py-3">Register</button>
            </form>

            <div class="form-footer">
                <p>Already have an account? <a href="login.php" class="login-link">Login Here</a></p>
            </div>
        </div>
    </main>

    <!-- Footer Section -->
    <?php include 'includes/footer.php'; ?>

    <!-- jQuery CDN -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- Link to custom JavaScript -->
    <script src="js/script.js"></script>
</body>
</html>
