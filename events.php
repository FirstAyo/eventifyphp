<?php
// events.php
// This file fetches and displays events from the database,
// handling filtering and sorting based on GET parameters.

// Include database connection and session management
require_once 'php/db_connect.php';
require_once 'php/auth_session.php'; // To check login status if needed for future features


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Events - Eventify</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
    <link rel="stylesheet" href="css/events.css">
    <link rel="stylesheet" href="css/menu.css" />
    <link rel="stylesheet" href="css/footer.css" />
</head>
<body>
    <!-- Header Section -->

    <?php include 'includes/menu.php'; ?>

    <!-- Main Content -->
    <main class="main-content container">
        <h1 class="page-title">All Events</h1>

        <div class="main-layout">
            <!-- Sidebar/Filter Options -->
            <aside class="sidebar">
                <h2 class="sidebar-title">Filter Events</h2>
                <form id="filter-form" action="events.php" method="GET">
                    <!-- Category Filter -->
                    <div class="form-group">
                        <label for="category" class="form-label">Category</label>
                        <select id="category" name="category" class="form-select">
                            <option value="">All Categories</option>
                            <?php
                            // Fetch categories dynamically
                            $categories_result = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
                            if ($categories_result && $categories_result->num_rows > 0) {
                                while ($cat = $categories_result->fetch_assoc()) {
                                    $selected = (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'selected' : '';
                                    echo "<option value='" . htmlspecialchars($cat['id']) . "' " . $selected . ">" . htmlspecialchars($cat['name']) . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Date Filter -->
                    <div class="form-group">
                        <label for="date-range" class="form-label">Date Range</label>
                        <input type="text" id="start-date" name="start_date" placeholder="Start Date" class="form-input datepicker mb-2" value="<?php echo htmlspecialchars($_GET['start_date'] ?? ''); ?>">
                        <input type="text" id="end-date" name="end_date" placeholder="End Date" class="form-input datepicker" value="<?php echo htmlspecialchars($_GET['end_date'] ?? ''); ?>">
                    </div>

                    <!-- Price Range -->
                    <div class="form-group">
                        <label for="price-min" class="form-label">Price Range</label>
                        <div class="input-group">
                            <input type="number" id="price-min" name="price_min" placeholder="Min Price" class="form-input half-width" value="<?php echo htmlspecialchars($_GET['price_min'] ?? ''); ?>">
                            <input type="number" id="price-max" name="price_max" placeholder="Max Price" class="form-input half-width" value="<?php echo htmlspecialchars($_GET['price_max'] ?? ''); ?>">
                        </div>
                    </div>

                    <!-- Location Filter -->
                    <div class="form-group">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" id="location" name="location" placeholder="e.g., Cityville" class="form-input" value="<?php echo htmlspecialchars($_GET['location'] ?? ''); ?>">
                    </div>

                    <!-- Sort By -->
                    <div class="form-group">
                        <label for="sort-by" class="form-label">Sort By</label>
                        <select id="sort-by" name="sort_by" class="form-select">
                            <option value="date_asc" <?php echo (isset($_GET['sort_by']) && $_GET['sort_by'] == 'date_asc') ? 'selected' : ''; ?>>Date (Oldest First)</option>
                            <option value="date_desc" <?php echo (isset($_GET['sort_by']) && $_GET['sort_by'] == 'date_desc') ? 'selected' : ''; ?>>Date (Newest First)</option>
                            <option value="price_asc" <?php echo (isset($_GET['sort_by']) && $_GET['sort_by'] == 'price_asc') ? 'selected' : ''; ?>>Price (Low to High)</option>
                            <option value="price_desc" <?php echo (isset($_GET['sort_by']) && $_GET['sort_by'] == 'price_desc') ? 'selected' : ''; ?>>Price (High to Low)</option>
                            <!-- Add more sorting options like popularity if you track it -->
                        </select>
                    </div>

                    <div id="event_filter_buttons">
                        <button type="submit" class="btn-primary">Apply Filters</button>
                        <button type="reset" class="btn-secondary" onclick="window.location.href='events.php'">Clear Filters</button>
                    </div>
                </form>
            </aside>

            <!-- Event List/Grid -->
            <section class="event-list-section">
                <div id="event-list" class="event-grid">
                    <?php
                    // --- PHP Logic for Fetching Events ---

                    $sql = "SELECT e.*, GROUP_CONCAT(c.name) AS categories_names
                            FROM events e
                            LEFT JOIN event_categories ec ON e.id = ec.event_id
                            LEFT JOIN categories c ON ec.category_id = c.id
                            WHERE 1=1 "; // Start with a true condition for easy appending

                    $params = [];
                    $types = "";

                    // Search Query
                    if (isset($_GET['search_query']) && !empty($_GET['search_query'])) {
                        $search_query = '%' . $_GET['search_query'] . '%';
                        $sql .= " AND (e.title LIKE ? OR e.description LIKE ? OR e.location LIKE ?) ";
                        $params[] = $search_query;
                        $params[] = $search_query;
                        $params[] = $search_query;
                        $types .= "sss";
                    }

                    // Category Filter
                    if (isset($_GET['category']) && !empty($_GET['category'])) {
                        $category_id = $_GET['category'];
                        $sql .= " AND ec.category_id = ? ";
                        $params[] = $category_id;
                        $types .= "i";
                    }

                    // Date Filter
                    if (isset($_GET['start_date']) && !empty($_GET['start_date'])) {
                        $start_date = date('Y-m-d', strtotime($_GET['start_date']));
                        $sql .= " AND e.event_date >= ? ";
                        $params[] = $start_date;
                        $types .= "s";
                    }
                    if (isset($_GET['end_date']) && !empty($_GET['end_date'])) {
                        $end_date = date('Y-m-d', strtotime($_GET['end_date']));
                        $sql .= " AND e.event_date <= ? ";
                        $params[] = $end_date;
                        $types .= "s";
                    } else {
                        // By default, only show future events if no end date is specified
                        $sql .= " AND e.event_date >= CURDATE() ";
                    }

                    // Price Range
                    if (isset($_GET['price_min']) && is_numeric($_GET['price_min'])) {
                        $price_min = $_GET['price_min'];
                        $sql .= " AND e.price >= ? ";
                        $params[] = $price_min;
                        $types .= "d"; // 'd' for double/decimal
                    }
                    if (isset($_GET['price_max']) && is_numeric($_GET['price_max'])) {
                        $price_max = $_GET['price_max'];
                        $sql .= " AND e.price <= ? ";
                        $params[] = $price_max;
                        $types .= "d";
                    }

                    // Location Filter
                    if (isset($_GET['location']) && !empty($_GET['location'])) {
                        $location_query = '%' . $_GET['location'] . '%';
                        $sql .= " AND e.location LIKE ? ";
                        $params[] = $location_query;
                        $types .= "s";
                    }

                    // Group by event to get all categories for each event
                    $sql .= " GROUP BY e.id ";

                    // Sorting
                    $sort_by = $_GET['sort_by'] ?? 'date_asc';
                    switch ($sort_by) {
                        case 'date_asc':
                            $sql .= " ORDER BY e.event_date ASC, e.start_time ASC ";
                            break;
                        case 'date_desc':
                            $sql .= " ORDER BY e.event_date DESC, e.start_time DESC ";
                            break;
                        case 'price_asc':
                            $sql .= " ORDER BY e.price ASC ";
                            break;
                        case 'price_desc':
                            $sql .= " ORDER BY e.price DESC ";
                            break;
                        // Add more sorting cases as needed
                        default:
                            $sql .= " ORDER BY e.event_date ASC, e.start_time ASC ";
                            break;
                    }

                    // Prepare the statement
                    $stmt = $conn->prepare($sql);

                    if ($stmt === false) {
                        echo "<p class='message-box message-error'>Error preparing statement: " . $conn->error . "</p>";
                    } else {
                        // Bind parameters if any
                        if (!empty($params)) {
                            $stmt->bind_param($types, ...$params);
                        }

                        // Execute the statement
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            // Output data of each event
                            while ($event = $result->fetch_assoc()) {
                                // Format date and time for display
                                $display_date = date("M d, Y", strtotime($event['event_date']));
                                $display_time = date("h:i A", strtotime($event['start_time']));
                                if ($event['end_time']) {
                                    $display_time .= " - " . date("h:i A", strtotime($event['end_time']));
                                }
                                $display_price = ($event['price'] == 0.00) ? 'Free' : '$' . number_format($event['price'], 2);
                                $event_categories = !empty($event['categories_names']) ? "Category: " . htmlspecialchars($event['categories_names']) : "";
                                // --- MODIFIED LINE HERE ---
                                $encoded_event_title = urlencode($event['title']);
                                $image_src = !empty($event['image_url']) ? htmlspecialchars($event['image_url']) : "https://placehold.co/400x250/A3A0F6/FFFFFF?text=" . $encoded_event_title;
                    ?>
                                <div class="event-card">
                                    <img src="<?php echo $image_src; ?>" alt="<?php echo htmlspecialchars($event['title']); ?>" class="event-card-image">
                                    <div class="event-card-content">
                                        <h3 class="event-card-title"><a href="event-details.php?id=<?php echo $event['id']; ?>"><?php echo htmlspecialchars($event['title']); ?></a></h3>
                                        <p class="event-card-detail"><strong>Date:</strong> <?php echo $display_date; ?></p>
                                        <p class="event-card-detail"><strong>Time:</strong> <?php echo $display_time; ?></p>
                                        <p class="event-card-detail"><strong>Location:</strong> <?php echo htmlspecialchars($event['location']); ?></p>
                                        <?php if (!empty($event_categories)): ?>
                                            <p class="event-card-detail"><?php echo $event_categories; ?></p>
                                        <?php endif; ?>
                                        <p class="event-card-price">Price: <?php echo $display_price; ?></p>
                                        <a href="event-details.php?id=<?php echo $event['id']; ?>" class="btn-primary full-width">View Details</a>
                                    </div>
                                </div>
                    <?php
                            }
                        } else {
                            echo "<p class='message-box message-info'>No events found matching your criteria.</p>";
                        }
                        $stmt->close();
                    }
                    ?>
                </div>
                
                <!-- Pagination (Placeholder - for a real app, you'd calculate total pages and generate links here) -->
                <div class="pagination">
                    <!-- <button class="pagination-button">Previous</button>
                    <button class="pagination-button active">1</button>
                    <button class="pagination-button">2</button>
                    <button class="pagination-button">3</button>
                    <button class="pagination-button">Next</button> -->
                </div>
            </section>
        </div>

    </main>

    <!-- Footer Section -->
    <footer class="main-footer">
        <div class="container footer-container">
            <p>&copy; 2025 Eventify. All rights reserved.</p>
            <div class="footer-links">
                <a href="#" class="footer-link">Privacy Policy</a>
                <a href="#" class="footer-link">Terms of Service</a>
            </div>
        </div>
    </footer>

    <!-- jQuery CDN -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- jQuery UI CDN for Datepicker -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <!-- Link to custom JavaScript -->
    <script src="js/script.js"></script>
</body>
</html>
<?php
// Close the database connection
$conn->close();
?>
