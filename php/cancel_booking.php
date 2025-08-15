<?php
// cancel_booking.php
// Handles booking cancellation (AJAX request)

require_once 'db_connect.php';
require_once 'auth_session.php';

header('Content-Type: application/json'); // Respond with JSON

$response = ['success' => false, 'message' => ''];

// Ensure user is logged in
if (!isLoggedIn()) {
    $response['message'] = "You must be logged in to cancel a booking.";
    echo json_encode($response);
    exit;
}

// Process only POST requests with a booking_id
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['booking_id'])) {
    $user_id = getUserId();
    $booking_id = (int) $_POST['booking_id']; // cast to int for safety

    $conn->begin_transaction(); // Begin DB transaction

    try {
        // 1. Fetch booking details (lock row to prevent race conditions)
        $stmt_get_booking = $conn->prepare("
            SELECT b.num_tickets, b.event_id, b.status, e.event_date
            FROM bookings b 
            JOIN events e ON b.event_id = e.id
            WHERE b.id = ? AND b.user_id = ? 
            FOR UPDATE
        ");
        $stmt_get_booking->bind_param("ii", $booking_id, $user_id);
        $stmt_get_booking->execute();
        $result = $stmt_get_booking->get_result();

        if ($result->num_rows === 0) {
            throw new Exception("Booking not found or you do not own this booking.");
        }

        $booking_data = $result->fetch_assoc();
        $stmt_get_booking->close();

        // Prevent cancelling already cancelled bookings
        if ($booking_data['status'] === 'cancelled') {
            throw new Exception("This booking has already been cancelled.");
        }

        // Prevent cancelling events that already occurred
        if (strtotime($booking_data['event_date']) < time()) {
            throw new Exception("You cannot cancel a booking for a past event.");
        }

        $num_tickets = (int) $booking_data['num_tickets'];
        $event_id = (int) $booking_data['event_id'];

        // 2. Update booking status to "cancelled"
        $stmt_cancel = $conn->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ? AND user_id = ?");
        $stmt_cancel->bind_param("ii", $booking_id, $user_id);
        if (!$stmt_cancel->execute()) {
            throw new Exception("Failed to cancel booking: " . $stmt_cancel->error);
        }
        $stmt_cancel->close();

        // 3. Return tickets to the event
        $stmt_update_event = $conn->prepare("UPDATE events SET available_tickets = available_tickets + ? WHERE id = ?");
        $stmt_update_event->bind_param("ii", $num_tickets, $event_id);
        if (!$stmt_update_event->execute()) {
            throw new Exception("Failed to return tickets: " . $stmt_update_event->error);
        }
        $stmt_update_event->close();

        // Success and then Commit changes
        $conn->commit();
        $response['success'] = true;
        $response['message'] = "Booking cancelled successfully!";
        $_SESSION['cancel_success'] = $response['message'];

    } catch (Exception $e) {
        // Rollback on failure
        $conn->rollback();
        $response['message'] = "Cancellation failed: " . $e->getMessage();
        $_SESSION['cancel_error'] = $response['message'];
    }

} else {
    $response['message'] = "Invalid request.";
}

echo json_encode($response);
$conn->close();
exit;
?>
