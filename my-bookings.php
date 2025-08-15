<?php
// Displays a list of bookings for the logged-in user.

require_once 'php/db_connect.php';
require_once 'php/auth_session.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    redirectTo("login.php"); // Corrected redirect to login.php
}

$user_id = getUserId();
$bookings = [];

// Prepare and execute SQL query to fetch user's bookings
$stmt = $conn->prepare("SELECT b.id AS booking_id, b.num_tickets, b.total_price, b.status, b.booking_date,
                               e.id AS event_id, e.title, e.event_date, e.start_time, e.location
                        FROM bookings b
                        JOIN events e ON b.event_id = e.id
                        WHERE b.user_id = ?
                        ORDER BY b.booking_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
}
$stmt->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Eventify</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/my-bookings.css">
    <link rel="stylesheet" href="css/menu.css" />
    <link rel="stylesheet" href="css/footer.css" />
</head>
<body>
    <!-- Header Section -->
    <?php include 'includes/menu.php'; ?>

    <!-- Main Content -->
    <main class="main-content container">
        <h1 class="page-title">My Event Bookings</h1>

        <section class="bookings-section">
            <?php
            // Display messages from session
            if (isset($_SESSION['booking_success'])) {
                echo "<div class='message-box message-success'>" . htmlspecialchars($_SESSION['booking_success']) . "</div>";
                unset($_SESSION['booking_success']);
            }
            if (isset($_SESSION['booking_error'])) {
                echo "<div class='message-box message-error'>" . htmlspecialchars($_SESSION['booking_error']) . "</div>";
                unset($_SESSION['booking_error']);
            }
            if (isset($_SESSION['cancel_success'])) {
                echo "<div class='message-box message-success'>" . htmlspecialchars($_SESSION['cancel_success']) . "</div>";
                unset($_SESSION['cancel_success']);
            }
            if (isset($_SESSION['cancel_error'])) {
                echo "<div class='message-box message-error'>" . htmlspecialchars($_SESSION['cancel_error']) . "</div>";
                unset($_SESSION['cancel_error']);
            }
            ?>

            <div class="bookings-list-container">
                <?php if (empty($bookings)): ?>
                    <div class="message-box message-info">
                        <p>You currently have no bookings. <a href="events.php" class="link-text">Browse events</a> to get started!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($bookings as $booking): ?>
                        <div class="booking-item">
                            <div class="booking-details">
                                <h3 class="booking-event-title"><a href="event_details.php?id=<?php echo htmlspecialchars($booking['event_id']); ?>"><?php echo htmlspecialchars($booking['title']); ?></a></h3>
                                <p class="booking-detail"><strong>Date:</strong> <?php echo date("M d, Y", strtotime($booking['event_date'])); ?></p>
                                <p class="booking-detail"><strong>Time:</strong> <?php echo date("h:i A", strtotime($booking['start_time'])); ?></p>
                                <p class="booking-detail"><strong>Tickets:</strong> <?php echo htmlspecialchars($booking['num_tickets']); ?></p>
                                <p class="booking-detail"><strong>Total Price:</strong> <?php echo ($booking['total_price'] == 0.00) ? 'Free' : '$' . number_format($booking['total_price'], 2); ?></p>
                                <p class="booking-detail">
                                    <strong>Status:</strong>
                                    <?php
                                        $status_class = '';
                                        if ($booking['status'] == 'confirmed') {
                                            $status_class = 'status-confirmed';
                                        } elseif ($booking['status'] == 'pending') {
                                            $status_class = 'status-pending';
                                        } elseif ($booking['status'] == 'cancelled') {
                                            $status_class = 'status-cancelled';
                                        }
                                    ?>
                                    <span class="<?php echo $status_class; ?>"><?php echo htmlspecialchars(ucfirst($booking['status'])); ?></span>
                                </p>
                            </div>
                            <div class="booking-actions">
                                <?php if ($booking['status'] == 'confirmed' && strtotime($booking['event_date']) > time()): // Only allow cancellation for confirmed future events ?>
                                    <button class="btn-secondary cancel-button" data-booking-id="<?php echo htmlspecialchars($booking['booking_id']); ?>">Cancel Booking</button>
                                <?php endif; ?>
                                <button class="btn-primary view-ticket-button" onclick="alert('This Feature is coming soon')">View Ticket</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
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
