<?php
$current_page = basename($_SERVER['PHP_SELF']);
if (!isset($page_title)) {
    $page_title = 'Kigali Hearth — Contemporary East African Kitchen';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo h($page_title); ?></title>
  <meta name="description" content="Kigali Hearth — Contemporary East African Kitchen &amp; Bistro in Kimihurura, Kigali. Seasonal dining, table reservations, and warm hospitality.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=IBM+Plex+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php" class="brand-link">
        <img src="images/logo.svg" alt="Kigali Hearth Logo" class="brand-logo" width="32" height="32">
        <span class="brand-name">Kigali Hearth</span>
      </a>

      <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle navigation menu" aria-expanded="false">
        <span class="menu-line"></span>
        <span class="menu-line"></span>
        <span class="menu-line"></span>
      </button>

      <nav class="site-nav" id="siteNav" aria-label="Primary Navigation">
        <a href="index.php" class="nav-link <?php echo $current_page === 'index.php' ? 'active' : ''; ?>">Home</a>
        <a href="menu.php" class="nav-link <?php echo $current_page === 'menu.php' ? 'active' : ''; ?>">Our Menu</a>
        <a href="about.php" class="nav-link <?php echo $current_page === 'about.php' ? 'active' : ''; ?>">About Us</a>
        <a href="reservation.php" class="nav-link <?php echo $current_page === 'reservation.php' ? 'active' : ''; ?>">Reservation</a>
        <a href="contact.php" class="nav-link <?php echo $current_page === 'contact.php' ? 'active' : ''; ?>">Contact Us</a>
      </nav>

      <div class="header-cta">
        <a href="reservation.php" class="btn btn-primary btn-sm">Reserve a Table</a>
      </div>
    </div>
  </header>
