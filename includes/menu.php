<header class="main-header">
  <div class="container header-container">
    <!-- Logo/Site Title -->
    <a href="/eventify/index.php" class="site-logo">Eventify</a>

    <!-- Hamburger Menu Icon -->
    <button class="hamburger-menu" id="hamburger" aria-label="Toggle navigation menu">
      <span class="hamburger-line"></span>
      <span class="hamburger-line"></span>
      <span class="hamburger-line"></span>
    </button>

    <!-- Desktop Navigation -->
    <nav class="main-nav">
      <a href="/eventify/index.php" class="nav-link">Home</a>
      <a href="/eventify/events.php" class="nav-link">Browse Events</a>
      <a href="#" class="nav-link" onclick="alert('We do not have this Page Yet')">About Us</a>
      <a href="#" class="nav-link" onclick="alert('We do not have this Page Yet')">Contact Us</a>

      <div class="dropdown">
        <button class="nav-link dropdown-toggle">Accounts</button>
        <div class="dropdown-menu">
          <?php if (!isLoggedIn()): ?>
              <a href="/eventify/login.php" class="dropdown-item">Login</a>
              <a href="/eventify/register.php" class="dropdown-item">Register</a>
          <?php else: ?>
              <span class="dropdown-header">Hello, <?php echo htmlspecialchars(getUsername()); ?>!</span>
              <a href="/eventify/my-bookings.php" class="dropdown-item">My Bookings</a>
              <a href="/eventify/profile.php" class="dropdown-item">Profile</a>
              <?php if (getUserRole() == 'organizer' || getUserRole() == 'admin'): ?>
                  <a href="admin/add_events.php" class="dropdown-item admin-link">Add Event</a>
              <?php endif; ?>
              <a href="/eventify/php/logout.php" class="dropdown-item logout-link">Logout</a>
          <?php endif; ?>
        </div>
      </div>
    </nav>

    <!-- Search Bar -->
    <div class="search-bar-wrapper">
      <form class="search-form" action="events.php" method="GET">
        <input
          type="text"
          name="search_query"
          placeholder="Search events..."
          class="search-input"
        />
        <button type="submit" class="search-button">Search</button>
      </form>
    </div>
  </div>

  <!-- Mobile Navigation -->
  <nav class="mobile-nav" id="mobileNav">
    <a href="/eventify/index.php" class="mobile-nav-link">Home</a>
    <a href="/eventify/events.php" class="mobile-nav-link">Browse Events</a>
    <a href="#" class="mobile-nav-link">About Us</a>
    <a href="#" class="mobile-nav-link">Contact Us</a>
    <?php if (!isLoggedIn()): ?>
        <a href="/eventify/login.php" class="mobile-nav-link">Login</a>
        <a href="/eventify/register.php" class="mobile-nav-link">Register</a>
    <?php else: ?>
        <span class="mobile-nav-header">Hello, <?php echo htmlspecialchars(getUsername()); ?>!</span>
        <a href="/eventify/my-bookings.php" class="mobile-nav-link">My Bookings</a>
        <a href="/eventify/profile.php" class="mobile-nav-link">Profile</a>
        <?php if (getUserRole() == 'organizer' || getUserRole() == 'admin'): ?>
            <a href="admin/add_events.php" class="mobile-nav-link admin-link">Add Event</a>
        <?php endif; ?>
        <a href="/eventify/php/logout.php" class="mobile-nav-link logout-link">Logout</a>
    <?php endif; ?>
  </nav>
</header>
