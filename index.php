<?php
// index.php
// This file displays the homepage with dynamically fetched featured events.

require_once 'php/db_connect.php';
require_once 'php/auth_session.php'; // For conditional navigation links

// Fetch the first 3 upcoming events from the database
$featured_events = [];
$sql = "SELECT e.*, GROUP_CONCAT(c.name) AS categories_names
        FROM events e
        LEFT JOIN event_categories ec ON e.id = ec.event_id
        LEFT JOIN categories c ON ec.category_id = c.id
        WHERE e.event_date >= CURDATE()
        GROUP BY e.id
        ORDER BY e.event_date ASC, e.start_time ASC
        LIMIT 3";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($event = $result->fetch_assoc()) {
        $featured_events[] = $event;
    }
}
// Close the result set
if (isset($result)) {
    $result->free();
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Eventify - Your Go-To Event Booking System</title>
    <!-- Inter Font from Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <!-- Link to custom CSS -->
    <link rel="stylesheet" href="css/index.css" />
    <link rel="stylesheet" href="css/menu.css" />
    <link rel="stylesheet" href="css/footer.css" />
  </head>
  <body>
    <!-- Header Section -->
    <?php include 'includes/menu.php'; ?>

    <!-- Main Content -->
    <main class="main-content container">
      <!-- Hero Section -->
      <section class="hero-section">
        <h1 class="hero-title">Discover & Book Amazing Events</h1>
        <p class="hero-description">
          Your ultimate platform to find, explore, and book tickets for the best
          events happening around you.
        </p>
        <a href="events.php" class="hero-button"> Browse Events Now </a>
      </section>

      <!-- Featured Events Section -->
      <section class="featured-events-section">
        <h2 class="section-title">Featured Events</h2>
        <div class="event-grid">
          <?php if (!empty($featured_events)): ?>
              <?php foreach ($featured_events as $event):
                  // Format date and time for display
                  $display_date = date("M d, Y", strtotime($event['event_date']));
                  $display_time = date("h:i A", strtotime($event['start_time']));
                  if ($event['end_time']) {
                      $display_time .= " - " . date("h:i A", strtotime($event['end_time']));
                  }
                  $display_price = ($event['price'] == 0.00) ? 'Free' : '$' . number_format($event['price'], 2);
                  $encoded_event_title = urlencode($event['title']);
                  $image_src = !empty($event['image_url']) ? htmlspecialchars($event['image_url']) : "https://placehold.co/400x250/A3A0F6/FFFFFF?text=" . $encoded_event_title;
              ?>
              <div class="event-card">
                <img
                  src="<?php echo $image_src; ?>"
                  alt="<?php echo htmlspecialchars($event['title']); ?>"
                  class="event-card-image" style="max-width:100%; height:auto;"
                />
                <div class="event-card-content">
                  <h3 class="event-card-title"><a href="event-details.php?id=<?php echo $event['id']; ?>"><?php echo htmlspecialchars($event['title']); ?></a></h3>
                  <p class="event-card-detail">
                    <strong>Date:</strong> <?php echo $display_date; ?>
                  </p>
                  <p class="event-card-detail"><strong>Time:</strong> <?php echo $display_time; ?></p>
                  <p class="event-card-detail">
                    <strong>Location:</strong> <?php echo htmlspecialchars($event['location']); ?>
                  </p>
                  <p class="event-card-price">Price: <?php echo $display_price; ?></p>
                  <a href="event-details.php?id=<?php echo $event['id']; ?>" class="btn-primary full-width"
                    >View Details</a
                  >
                </div>
              </div>
              <?php endforeach; ?>
          <?php else: ?>
              <p class="message-box message-info full-width-message">No upcoming featured events found. Add some events to see them here!</p>
          <?php endif; ?>
        </div>
        <div class="text-center mt-30">
          <a href="events.php" class="btn-secondary"> View All Events </a>
        </div>
      </section>
    </main>

   <?php include 'includes/footer.php'; ?>

   <!-- JQuery CDN and JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/script.js"></script>
  </body>
</html>
<?php
// Close the database connection
$conn->close();
?>
