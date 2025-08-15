<?php
// Displays the logged-in user's profile information and allows them to update it.

require_once 'php/db_connect.php';
require_once 'php/auth_session.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    redirectTo("login.php"); // Redirect to login page if not logged in
}

$user_id = getUserId();
$user_data = null;

// Fetch user data from the database
$stmt = $conn->prepare("SELECT username, email, registration_date FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user_data = $result->fetch_assoc();
}
$stmt->close();

// If user data somehow not found (shouldn't happen if isLoggedIn() works), redirect
if (!$user_data) {
    // This is a fallback, ideally, isLoggedIn() would prevent this.
    // log this as a critical error.
    redirectTo("login.php");
    console.log("Critical Error; User not found even though a user is logged in");
}

// Format registration date for display
$display_reg_date = date("F d, Y", strtotime($user_data['registration_date']));

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Eventify</title>
    <!-- Inter Font from Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Link to custom CSS -->
    <link rel="stylesheet" href="css/profile.css">
    <link rel="stylesheet" href="css/menu.css" />
    <link rel="stylesheet" href="css/footer.css" />
</head>
<body>
    <!-- Header Section -->
   <?php include 'includes/menu.php'; ?>

    <!-- Main Content -->
    <main class="main-content container">
        <h1 class="page-title">My Profile</h1>

         <h1 id="display-username"><?php echo ('User Profile Coming Soon'); ?></h1>
        <div class="profile-layout">
            <!-- User Information Display -->
            <section class="profile-info-card">
                <h2 class="section-heading">Personal Information</h2>
                <div class="info-item">
                    <strong class="info-label">Username:</strong>
                    <span id="display-username"><?php echo htmlspecialchars($user_data['username']); ?></span>
                </div>
                <div class="info-item">
                    <strong class="info-label">Email:</strong>
                    <span id="display-email"><?php echo htmlspecialchars($user_data['email']); ?></span>
                </div>
                <div class="info-item">
                    <strong class="info-label">Registration Date:</strong>
                    <span id="display-reg-date"><?php echo $display_reg_date; ?></span>
                </div>
            </section>

            <!-- Edit Profile Form -->
            <section class="edit-profile-card">
                <h2 class="section-heading">Edit Profile</h2>
                <?php
                // Display error/success messages from session
                if (isset($_SESSION['profile_errors']) && !empty($_SESSION['profile_errors'])) {
                    echo "<div class='message-box message-error'>";
                    foreach ($_SESSION['profile_errors'] as $error) {
                        echo "<p>" . htmlspecialchars($error) . "</p>";
                    }
                    echo "</div>";
                    unset($_SESSION['profile_errors']);
                }
                if (isset($_SESSION['profile_success'])) {
                    echo "<div class='message-box message-success'>" . htmlspecialchars($_SESSION['profile_success']) . "</div>";
                    unset($_SESSION['profile_success']);
                }
                ?>
                <form id="edit-profile-form" action="php/update_profile.php" method="POST">
                    <div class="form-group">
                        <label for="edit-username" class="form-label">Username</label>
                        <input type="text" id="edit-username" name="username" value="<?php echo htmlspecialchars($user_data['username']); ?>" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label for="edit-email" class="form-label">Email</label>
                        <input type="email" id="edit-email" name="email" value="<?php echo htmlspecialchars($user_data['email']); ?>" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label for="current-password" class="form-label">Current Password (for changes)</label>
                        <input type="password" id="current-password" name="current_password" placeholder="Enter current password" class="form-input">
                    </div>

                    <div class="form-group">
                        <label for="new-password" class="form-label">New Password (optional)</label>
                        <input type="password" id="new-password" name="new_password" placeholder="Leave blank to keep current" class="form-input">
                    </div>

                    <div class="form-group">
                        <label for="confirm-new-password" class="form-label">Confirm New Password</label>
                        <input type="password" id="confirm-new-password" name="confirm_new_password" placeholder="Confirm new password" class="form-input">
                    </div>

                    <button type="submit" class="btn-primary full-width py-3">Save Changes</button>
                </form>
            </section>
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
<?php
// Close the database connection
$conn->close();
?>
