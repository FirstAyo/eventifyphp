<?php
// process_booking.php
// Handles event ticket booking

require_once 'db_connect.php';
require_once 'auth_session.php';

// Ensure user is logged in
if (!isLoggedIn()) {
    $_SESSION['booking_error'] = "You must be logged in to book tickets.";
    redirectTo("../login.php");
    exit;
}

// Process only POST requests
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id     = getUserId();
    $event_id    = (int) ($_POST['event_id'] ?? 0);
    $num_tickets = (int) ($_POST['num_tickets'] ?? 0);

    // Basic validation
    if ($event_id <= 0 || $num_tickets < 1) {
        $_SESSION['booking_error'] = "Invalid event or number of tickets.";
        redirectTo("../event-details.php?id=" . $event_id);
        exit;
    }

    // Start DB transaction
    $conn->begin_transaction();

    try {
        // 1. Fetch event details (lock row to avoid race conditions)
        $stmt_event = $conn->prepare("
            SELECT price, available_tickets 
            FROM events 
            WHERE id = ? 
            FOR UPDATE
        ");
        $stmt_event->bind_param("i", $event_id);
        $stmt_event->execute();
        $result_event = $stmt_event->get_result();

        if ($result_event->num_rows === 0) {
            throw new Exception("Event not found.");
        }

        $event = $result_event->fetch_assoc();
        $stmt_event->close();

        $event_price       = $event['price'];
        $available_tickets = $event['available_tickets'];

        if ($num_tickets > $available_tickets) {
            throw new Exception("Not enough tickets available. Only " . $available_tickets . " left.");
        }

        $total_price = $event_price * $num_tickets;

        // 2. Insert booking
        $stmt_booking = $conn->prepare("
            INSERT INTO bookings (user_id, event_id, num_tickets, total_price) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt_booking->bind_param("iiid", $user_id, $event_id, $num_tickets, $total_price);
        if (!$stmt_booking->execute()) {
            throw new Exception("Failed to create booking: " . $stmt_booking->error);
        }
        $stmt_booking->close();

        // 3. Update available tickets
        $stmt_update = $conn->prepare("
            UPDATE events 
            SET available_tickets = available_tickets - ? 
            WHERE id = ?
        ");
        $stmt_update->bind_param("ii", $num_tickets, $event_id);
        if (!$stmt_update->execute()) {
            throw new Exception("Failed to update tickets: " . $stmt_update->error);
        }
        $stmt_update->close();

        // Commit transaction
        $conn->commit();
        $_SESSION['booking_success'] = "Your booking was successful!";
        redirectTo("../my-bookings.php");
        exit;

    } catch (Exception $e) {
        // Rollback if anything fails
        $conn->rollback();
        $_SESSION['booking_error'] = "Booking failed: " . $e->getMessage();
        redirectTo("../event-details.php?id=" . $event_id);
        exit;
    }

} else {
    // Redirect if accessed directly
    redirectTo("../events.php");
    exit;
}

// Close DB connection
$conn->close();
?>
