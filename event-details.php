<?php
// event_details.php
// Fetches and displays details for a single event based on its ID.

require_once 'php/db_connect.php';
require_once 'php/auth_session.php';

// Get event ID from URL parameter
$event_id = $_GET['id'] ?? null; // Null coalescing operator for PHP 7+

// Validate event ID
if (!$event_id || !is_numeric($event_id)) {
    // Redirect to events page or show an error if ID is missing/invalid
    redirectTo("events.php");
}

$event = null;
$event_categories_names = '';

// Prepare and execute SQL query to fetch event details
$stmt = $conn->prepare("SELECT e.*, GROUP_CONCAT(c.name) AS categories_names
                        FROM events e
                        LEFT JOIN event_categories ec ON e.id = ec.event_id
                        LEFT JOIN categories c ON ec.category_id = c.id
                        WHERE e.id = ?
                        GROUP BY e.id");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $event = $result->fetch_assoc();
    $event_categories_names = $event['categories_names']; // Get comma-separated category names
}
$stmt->close();

// If event not found, redirect
if (!$event) {
    redirectTo("events.php"); // Redirect to events list if event doesn't exist
}

// Format data for display
$display_date = date("F d, Y", strtotime($event['event_date']));
$display_time = date("h:i A", strtotime($event['start_time']));
if ($event['end_time']) {
    $display_time .= " - " . date("h:i A", strtotime($event['end_time']));
}
$display_price = ($event['price'] == 0.00) ? 'Free' : '$' . number_format($event['price'], 2);
$image_src = !empty($event['image_url']) ? htmlspecialchars($event['image_url']) : "https://placehold.co/800x500/A3A0F6/FFFFFF?text=" . urlencode($event['title']);

// Check if user is logged in to conditionally show booking button
$is_logged_in = isLoggedIn();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($event['title']); ?> - Eventify</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/event-details.css">
    <link rel="stylesheet" href="css/menu.css" />
    <link rel="stylesheet" href="css/footer.css" />
</head>
<body>
    <!-- Header Section -->
    <?php include 'includes/menu.php'; ?>

    <!-- Main Content -->
    <main class="main-content container">
        <div class="event-detail-card">
            <div class="event-detail-layout">
                <!-- Event Image and Details -->
                <div class="event-main-info">
                    <img src="<?php echo $image_src; ?>" alt="<?php echo htmlspecialchars($event['title']); ?>" class="event-banner-image">
                    
                    <h1 class="event-title"><?php echo htmlspecialchars($event['title']); ?></h1>
                    <p class="event-description"><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>

                    <div class="event-meta-grid">
                        <p class="detail-item"><strong class="detail-label">Date:</strong> <?php echo $display_date; ?></p>
                        <p class="detail-item"><strong class="detail-label">Time:</strong> <?php echo $display_time; ?></p>
                        <p class="detail-item"><strong class="detail-label">Location:</strong> <?php echo htmlspecialchars($event['location']); ?></p>
                        <p class="detail-item"><strong class="detail-label">Price:</strong> <span id="event-price"><?php echo $display_price; ?></span></p>
                        <p class="detail-item"><strong class="detail-label">Available Tickets:</strong> <span id="available-tickets"><?php echo htmlspecialchars($event['available_tickets']); ?></span></p>
                        <?php if (!empty($event_categories_names)): ?>
                            <p class="detail-item"><strong class="detail-label">Category:</strong> <?php echo htmlspecialchars($event_categories_names); ?></p>
                        <?php endif; ?>
                    </div>

                    <h2 class="section-heading">What to Expect:</h2>
                    <ul class="features-list">
                        <li>Multiple stages with diverse music genres.</li>
                        <li>Delicious food trucks and beverage stands.</li>
                        <li>Interactive art installations and photo booths.</li>
                        <li>Merchandise stalls from your favorite artists.</li>
                        <li>Designated chill-out zones and VIP areas.</li>
                    </ul>

                </div>

                <!-- Booking Form -->
                <div class="booking-sidebar">
                    <h2 class="booking-title">Book Your Tickets</h2>
                    <?php
                    // Display booking error/success messages from session
                    if (isset($_SESSION['booking_error'])) {
                        echo "<div class='message-box message-error'><p class='message-text'>" . htmlspecialchars($_SESSION['booking_error']) . "</p></div>";
                        unset($_SESSION['booking_error']);
                    }
                    if (isset($_SESSION['booking_success'])) {
                        echo "<div class='message-box message-success'><p class='message-text'>" . htmlspecialchars($_SESSION['booking_success']) . "</p></div>";
                        unset($_SESSION['booking_success']);
                    }
                    ?>
                    <form id="booking-form" action="php/process_booking.php" method="POST">
                        <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($event['id']); ?>">
                        
                        <div class="form-group">
                            <label for="num-tickets" class="form-label">Number of Tickets</label>
                            <input type="number" id="num-tickets" name="num_tickets" min="1" max="<?php echo htmlspecialchars($event['available_tickets']); ?>" value="1"
                                   class="form-input large-input" <?php echo ($event['available_tickets'] <= 0) ? 'disabled' : ''; ?>>
                            <p class="form-hint">Max available: <span id="max-tickets-display"><?php echo htmlspecialchars($event['available_tickets']); ?></span></p>
                        </div>

                        <div class="total-price-display">
                            <p class="total-price-label">Total Price:</p>
                            <p class="total-price-value">$<span id="total-price"><?php echo number_format($event['price'], 2); ?></span></p>
                        </div>

                        <?php if (!$is_logged_in): ?>
                            <div id="login-to-book-message" class="message-box message-error">
                                <p class="message-text">You must be logged in to book tickets.</p>
                                <a href="login.php" class="btn-primary full-width py-3">Login to Book</a>
                            </div>
                        <?php elseif ($event['available_tickets'] <= 0): ?>
                            <div class="message-box message-info">
                                <p class="message-text">Sorry, this event is sold out!</p>
                            </div>
                        <?php else: ?>
                            <button type="submit" id="book-now-button" class="btn-primary full-width large-button">Book Now</button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- Related Events Section (Optional, you could fetch these dynamically) -->
        <section class="related-events-section">
            <h2 class="section-title">Related Events You Might Like</h2>
            <div class="event-grid">
                <!-- Example Related Event Cards (you could fetch these from DB) -->
                <div class="event-card">
                    <img src="https://placehold.co/400x250/C0A0F6/FFFFFF?text=Festival+Night" alt="Festival Night" class="event-card-image">
                    <div class="event-card-content">
                        <h3 class="event-card-title"><a href="#">City Summer Festival</a></h3>
                        <p class="event-card-detail"><strong>Date:</strong> Aug 01, 2025</p>
                        <p class="event-card-detail"><strong>Time:</strong> 6:00 PM</p>
                        <p class="event-card-detail"><strong>Location:</strong> City Park</p>
                        <p class="event-card-price">Price: $30.00</p>
                        <a href="#" class="btn-primary full-width">View Details</a>
                    </div>
                </div>
                <div class="event-card">
                    <img src="https://placehold.co/400x250/F6C0A0/FFFFFF?text=Jazz+Concert" alt="Jazz Concert" class="event-card-image">
                    <div class="event-card-content">
                        <h3 class="event-card-title"><a href="#">Evening Jazz Series</a></h3>
                        <p class="event-card-detail"><strong>Date:</strong> Jul 20, 2025</p>
                        <p class="event-card-detail"><strong>Time:</strong> 8:00 PM</p>
                        <p class="event-card-detail"><strong>Location:</strong> The Jazz Club</p>
                        <p class="event-card-price">Price: $60.00</p>
                        <a href="#" class="btn-primary full-width">View Details</a>
                    </div>
                </div>
                <div class="event-card">
                    <img src="https://placehold.co/400x250/A0C0F6/FFFFFF?text=Pop+Night" alt="Pop Night" class="event-card-image">
                    <div class="event-card-content">
                        <h3 class="event-card-title"><a href="#">Pop Sensation Live</a></h3>
                        <p class="event-card-detail"><strong>Date:</strong> Sep 05, 2025</p>
                        <p class="event-card-detail"><strong>Time:</strong> 7:30 PM</p>
                        <p class="event-card-detail"><strong>Location:</strong> Metro Hall</p>
                        <p class="event-card-price">Price: $55.00</p>
                        <a href="#" class="btn-primary full-width">View Details</a>
                    </div>
                </div>
            </div>
        </section>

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
