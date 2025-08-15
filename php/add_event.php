<?php
// add_event.php
// Handles adding new events to the database

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'db_connect.php';   // Database connection
require_once 'auth_session.php'; // Authentication & session helpers

// Allow only organizers/admins to add events
if (!isLoggedIn() || (getUserRole() !== 'organizer' && getUserRole() !== 'admin')) {
    $_SESSION['error_message'] = "You do not have permission to add events.";
    redirectTo("../login.php");
    exit;
}

// Only process POST form submissions
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get form inputs (with fallback values)
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $event_date  = trim($_POST['event_date'] ?? '');
    $start_time  = trim($_POST['start_time'] ?? '');
    $end_time    = trim($_POST['end_time'] ?? '');
    $location    = trim($_POST['location'] ?? '');
    $price       = trim($_POST['price'] ?? '0.00');
    $capacity    = trim($_POST['capacity'] ?? '');
    $image_url   = trim($_POST['image_url'] ?? '');
    $category_ids = $_POST['categories'] ?? [];

    $created_by_user_id = getUserId();

    // --- Basic validation ---
    $errors = [];

    if ($title === '') $errors[] = "Event title is required.";
    if ($description === '') $errors[] = "Event description is required.";
    if (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $event_date) || !strtotime($event_date)) {
        $errors[] = "Invalid or missing event date. Use YYYY-MM-DD.";
    }
    if (!preg_match("/^\d{2}:\d{2}$/", $start_time) || !strtotime($start_time)) {
        $errors[] = "Invalid or missing start time. Use HH:MM.";
    }
    if ($end_time !== '' && (!preg_match("/^\d{2}:\d{2}$/", $end_time) || !strtotime($end_time))) {
        $errors[] = "Invalid end time format. Use HH:MM.";
    }
    if ($location === '') $errors[] = "Event location is required.";
    if (!is_numeric($price) || $price < 0) $errors[] = "Price must be a positive number.";
    if (!is_numeric($capacity) || $capacity < 1) $errors[] = "Capacity must be a positive number.";
    if ($image_url !== '' && !filter_var($image_url, FILTER_VALIDATE_URL)) {
        $errors[] = "Invalid image URL format.";
    }
    if (!is_array($category_ids)) $category_ids = [];

    // If errors found, return user back to form
    if (!empty($errors)) {
        $_SESSION['add_event_errors'] = $errors;
        redirectTo("../admin/add_events.php");
        exit;
    }

    // Convert types
    $price = (float)$price;
    $capacity = (int)$capacity;
    $available_tickets = $capacity;

    // Start transaction
    $conn->begin_transaction();

    try {
        // Insert event into `events`
        $stmt_event = $conn->prepare("
            INSERT INTO events 
            (title, description, event_date, start_time, end_time, location, price, capacity, available_tickets, image_url, created_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt_event->bind_param(
            "ssssssdiisi",
            $title, $description, $event_date, $start_time, $end_time,
            $location, $price, $capacity, $available_tickets, $image_url, $created_by_user_id
        );

        if (!$stmt_event->execute()) {
            throw new Exception("Failed to add event: " . $stmt_event->error);
        }

        $event_id = $conn->insert_id;
        $stmt_event->close();

        // Link categories (if any)
        if (!empty($category_ids)) {
            $stmt_category = $conn->prepare("INSERT INTO event_categories (event_id, category_id) VALUES (?, ?)");
            foreach ($category_ids as $cat_id) {
                if (!is_numeric($cat_id)) continue;
                $stmt_category->bind_param("ii", $event_id, $cat_id);
                if (!$stmt_category->execute()) {
                    error_log("Failed to link event {$event_id} with category {$cat_id}: " . $stmt_category->error);
                }
            }
            $stmt_category->close();
        }

        // Commit changes
        $conn->commit();
        $_SESSION['success_message'] = "Event '" . htmlspecialchars($title) . "' added successfully!";
        redirectTo("../events.php");

    } catch (Exception $e) {
        // Rollback if something fails
        $conn->rollback();
        $_SESSION['error_message'] = "Failed to add event: " . $e->getMessage();
        redirectTo("../admin/add_events.php");
    }

} else {
    // Redirect if accessed directly
    redirectTo("../admin/add_events.php");
}

$conn->close();
?>
