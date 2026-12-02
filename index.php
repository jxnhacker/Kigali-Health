<?php
require_once __DIR__ . '/includes/db_connect.php';
$page_title = 'Kigali Hearth — Home | Contemporary East African Kitchen';

// Fetch 3 featured dishes dynamically from MySQL
$featured_items = [];
$sql = "SELECT id, item_name, category, description, price, image
        FROM menu_items
        WHERE category IN ('Main Courses', 'Desserts')
        ORDER BY id ASC
        LIMIT 3";
if ($result = $conn->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $featured_items[] = $row;
    }
    $result->free();
}

require_once __DIR__ . '/includes/header.php';
?>

<main>
  <!-- Hero Section -->
  <section class="hero-section">
    <img src="images/hero_kigali_hearth.jpg" alt="Kigali Hearth dining room interior with warm brass pendant lighting" class="hero-bg">
    <div class="hero-scrim" aria-hidden="true"></div>
    <div class="container hero-content">
      <p class="hero-kicker">Kimihurura, Kigali &middot; Open Daily</p>
      <h1 class="hero-title">Wood-fired East African dining, crafted from today&rsquo;s harvest.</h1>
      <p class="hero-subtitle">
        Welcome to Kigali Hearth. Gather around our open stone hearth for Lake Kivu seafood, dry-aged highland cuts, and seasonal plates rooted in Rwandan hospitality.
      </p>
      <div class="hero-actions">
        <a href="reservation.php" class="btn btn-gold">Reserve a Table</a>
        <a href="menu.php" class="btn btn-outline-light">Explore Our Menu</a>
      </div>
    </div>
  </section>

  <!-- Brief Introduction Section -->
  <section class="section intro-section">
    <div class="container split-grid">
      <div class="split-copy">
        <p class="section-eyebrow">Our Kitchen Philosophy</p>
        <h2 class="section-title">Seasonal harvests, quiet smoke, and unhurried evenings.</h2>
        <p class="prose">
          Founded in the leafy hills of Kimihurura, Kigali Hearth brings together smallholder farmers from the Northern Province, line-caught fishermen from Lake Kivu, and traditional wood-fire techniques.
        </p>
        <p class="prose">
          Every evening, our culinary team cooks over seasoned acacia embers, letting pure ingredients—sweet plantains, wild Nyungwe mushrooms, and single-origin Virunga cacao—speak for themselves.
        </p>
        <div class="meta-strip">
          <div>
            <span class="meta-label">Location</span>
            <span class="meta-value">KG 7 Ave, Kimihurura</span>
          </div>
          <div>
            <span class="meta-label">Reservations</span>
            <span class="meta-value tabular-nums">+250791891191</span>
          </div>
          <div>
            <span class="meta-label">Inquiries</span>
            <span class="meta-value">manzijackson77@gmail.com</span>
          </div>
        </div>
        <a href="about.php" class="text-link">Read our full story &amp; opening hours &rarr;</a>
      </div>

      <div class="split-media">
        <img src="images/about_open_kitchen.jpg" alt="Head chef plating a signature dish at Kigali Hearth open kitchen" class="framed-photo">
      </div>
    </div>
  </section>

  <!-- Featured Meals Section (Dynamically Loaded from MySQL) -->
  <section class="section surface-alt">
    <div class="container">
      <div class="section-header-row">
        <div>
          <p class="section-eyebrow">From the Hearth</p>
          <h2 class="section-title">Featured Signature Meals</h2>
        </div>
        <a href="menu.php" class="text-link">View full menu &rarr;</a>
      </div>

      <div class="menu-grid">
        <?php if (count($featured_items) > 0): ?>
          <?php foreach ($featured_items as $item): ?>
            <article class="menu-card">
              <div class="menu-card-media">
                <img src="<?php echo h($item['image']); ?>" alt="<?php echo h($item['item_name']); ?>" loading="lazy">
              </div>
              <div class="menu-card-body">
                <p class="menu-card-meta">
                  <span><?php echo h($item['category']); ?></span>
                  <span aria-hidden="true">&middot;</span>
                  <span>Chef&rsquo;s Selection</span>
                </p>
                <div class="menu-card-head">
                  <h3 class="menu-card-title"><?php echo h($item['item_name']); ?></h3>
                  <span class="menu-card-price tabular-nums">$<?php echo number_format((float)$item['price'], 2); ?></span>
                </div>
                <p class="menu-card-desc"><?php echo h($item['description']); ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="prose">No featured meals found. Please import <code>database/restaurant_db.sql</code>.</p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Reservation Invitation Band -->
  <section class="section cta-band">
    <div class="container cta-band-inner">
      <div>
        <p class="section-eyebrow">Join Us Tonight</p>
        <h2 class="section-title">Book your table in seconds.</h2>
        <p class="prose">
          Whether you are planning an intimate dinner for two or a celebratory gathering of twelve, reserve your preferred date and time online.
        </p>
      </div>
      <div class="cta-band-actions">
        <a href="reservation.php" class="btn btn-primary">Make a Reservation</a>
        <a href="contact.php" class="btn btn-secondary">Contact the Team</a>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
