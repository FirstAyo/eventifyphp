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
    <title>Login - Eventify</title>
    <!-- Inter Font from Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Link to custom CSS -->
    <link rel="stylesheet" href="css/login.css">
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
            <h1 class="form-title">Login to Your Account</h1>
            <?php
            // Display login error/success messages from session
            if (isset($_SESSION['login_error'])) {
                echo "<div class='message-box message-error'><p>" . htmlspecialchars($_SESSION['login_error']) . "</p></div>";
                unset($_SESSION['login_error']);
            }
            if (isset($_SESSION['registration_success'])) {
                echo "<div class='message-box message-success'><p>" . htmlspecialchars($_SESSION['registration_success']) . "</p></div>";
                unset($_SESSION['registration_success']);
            }
            ?>
            <form action="php/login.php" method="POST" class="auth-form">
                <div class="form-group">
                    <label for="username_email" class="form-label">Username or Email</label>
                    <input type="text" id="username_email" name="username_email" placeholder="Enter your username or email" required
                           class="form-input">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required
                           class="form-input">
                </div>

                <div class="form-group checkbox-group">
                    <input type="checkbox" id="remember_me" name="remember_me" class="form-checkbox">
                    <label for="remember_me" class="form-label-inline">Remember Me</label>
                </div>

                <button type="submit" class="btn-primary full-width py-3">Login</button>
            </form>

            <div class="form-footer">
                <a href="#" class="forgot-password-link">Forgot Password?</a>
                <p>Don't have an account? <a href="register.php" class="register-link">Register Here</a></p>
            </div>
        </div>
    </main>

    <!-- Include Footer Section -->
    <?php include 'includes/footer.php'; ?>

    <!-- jQuery CDN -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- Link to custom JavaScript -->
    <script src="js/script.js"></script>
</body>
</html>
