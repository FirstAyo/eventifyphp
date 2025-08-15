<?php
// It includes PHP to handle session messages and dynamically fetch categories.

require_once '../php/db_connect.php'; // Needed to fetch categories
require_once '../php/auth_session.php'; // Needed for session messages and auth checks

// Optional: Redirect if not authorized to even view this form
// This is a good practice for admin-only pages
if (!isLoggedIn() || (getUserRole() != 'organizer' && getUserRole() != 'admin')) {
    $_SESSION['error_message'] = "You do not have permission to access the event creation form.";
    redirectTo("login.php");
}

// Fetch categories for the checkboxes
$categories = [];
$categories_result = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
if ($categories_result && $categories_result->num_rows > 0) {
    while ($cat = $categories_result->fetch_assoc()) {
        $categories[] = $cat;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Event</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
    <link rel="stylesheet" href="../css/profile.css"> 
     <link rel="stylesheet" href="../css/menu.css" />
     <link rel="stylesheet" href="../css/footer.css" />
</head>
<body>
    <!-- Header Section -->
   <?php include '../includes/menu.php'; ?>

    <main class="main-content container flex-center">
        <div class="form-card">
            <h1 class="form-title">Add New Event</h1>
            <?php
            // Display error/success messages from session
            if (isset($_SESSION['add_event_errors']) && !empty($_SESSION['add_event_errors'])) {
                echo "<div class='message-box message-error'>";
                foreach ($_SESSION['add_event_errors'] as $error) {
                    echo "<p>" . htmlspecialchars($error) . "</p>";
                }
                echo "</div>";
                unset($_SESSION['add_event_errors']);
            }
            if (isset($_SESSION['success_message'])) {
                echo "<div class='message-box message-success'>" . htmlspecialchars($_SESSION['success_message']) . "</div>";
                unset($_SESSION['success_message']);
            }
            if (isset($_SESSION['error_message'])) { // For general errors like auth failure
                echo "<div class='message-box message-error'>" . htmlspecialchars($_SESSION['error_message']) . "</div>";
                unset($_SESSION['error_message']);
            }
            ?>
            <form action="../php/add_event.php" method="POST" class="auth-form">
                <div class="form-group">
                    <label for="title" class="form-label">Event Title</label>
                    <input type="text" id="title" name="title" required class="form-input">
                </div>
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="5" required class="form-input"></textarea>
                </div>
                <div class="form-group">
                    <label for="event_date" class="form-label">Event Date</label>
                    <input type="text" id="event_date" name="event_date" required class="form-input datepicker">
                </div>
                <div class="form-group">
                    <label for="start_time" class="form-label">Start Time (HH:MM)</label>
                    <input type="text" id="start_time" name="start_time" placeholder="e.g., 19:00" required class="form-input">
                </div>
                <div class="form-group">
                    <label for="end_time" class="form-label">End Time (HH:MM - Optional)</label>
                    <input type="text" id="end_time" name="end_time" placeholder="e.g., 23:00" class="form-input">
                </div>
                <div class="form-group">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" id="location" name="location" required class="form-input">
                </div>
                <div class="form-group">
                    <label for="price" class="form-label">Price ($)</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" value="0.00" required class="form-input">
                </div>
                <div class="form-group">
                    <label for="capacity" class="form-label">Capacity</label>
                    <input type="number" id="capacity" name="capacity" min="1" required class="form-input">
                </div>
                <div class="form-group">
                    <label for="image_url" class="form-label">Image URL (Optional)</label>
                    <input type="url" id="image_url" name="image_url" placeholder="http://example.com/image.jpg" class="form-input">
                </div>

                <div class="form-group">
                    <label class="form-label">Categories</label>
                    <div>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <input type="checkbox" id="cat_<?php echo htmlspecialchars($cat['id']); ?>" name="categories[]" value="<?php echo htmlspecialchars($cat['id']); ?>">
                                <label for="cat_<?php echo htmlspecialchars($cat['id']); ?>"><?php echo htmlspecialchars($cat['name']); ?></label><br>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>No categories found. Please add some in the database.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <button type="submit" class="btn-primary full-width py-3">Add Event</button>
            </form>
        </div>
    </main>

    <!-- Include your footer here -->
    <?php include '../includes/footer.php'; ?>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="../js/script.js"></script>
    <script>
        $(document).ready(function() {
            $(".datepicker").datepicker({
                dateFormat: "yy-mm-dd", // Matches YYYY-MM-DD for database
                showAnim: "fadeIn"
            });
        });
    </script>
</body>
</html>
<?php
$conn->close(); // Close database connection after all operations
?>