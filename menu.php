<?php
require_once __DIR__ . '/includes/db_connect.php';
$page_title = 'Our Menu — Kigali Hearth';

// Optional server-side category filter fallback
$selected_category = isset($_GET['category']) ? trim($_GET['category']) : 'All';

// Retrieve all categories dynamically from MySQL
$categories = ['All'];
$cat_sql = "SELECT DISTINCT category FROM menu_items ORDER BY FIELD(category, 'Starters', 'Main Courses', 'Desserts', 'Beverages'), category ASC";
if ($cat_res = $conn->query($cat_sql)) {
    while ($row = $cat_res->fetch_assoc()) {
        $categories[] = $row['category'];
    }
    $cat_res->free();
}

// Retrieve menu items dynamically from MySQL using prepared statement when filtered
$menu_items = [];
if ($selected_category !== 'All' && in_array($selected_category, $categories, true)) {
    $stmt = $conn->prepare("SELECT id, item_name, category, description, price, image FROM menu_items WHERE category = ? ORDER BY id ASC");
    $stmt->bind_param('s', $selected_category);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $menu_items[] = $row;
    }
    $stmt->close();
} else {
    $selected_category = 'All';
    $sql = "SELECT id, item_name, category, description, price, image
            FROM menu_items
            ORDER BY FIELD(category, 'Starters', 'Main Courses', 'Desserts', 'Beverages'), id ASC";
    if ($res = $conn->query($sql)) {
        while ($row = $res->fetch_assoc()) {
            $menu_items[] = $row;
        }
        $res->free();
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main>
  <!-- Page Header -->
  <section class="page-banner">
    <div class="container">
      <p class="section-eyebrow">Seasonal Kitchen</p>
      <h1 class="page-title">Our Menu</h1>
      <p class="page-lead">
        Every dish is prepared fresh to order from our MySQL culinary catalog. Filter by course or search ingredients below.
      </p>
    </div>
  </section>

  <!-- Interactive Menu Filter & Grid -->
  <section class="section">
    <div class="container">
      <!-- JavaScript Search & Category Filter Controls -->
      <div class="menu-controls">
        <div class="category-tabs" role="tablist" aria-label="Menu Categories">
          <?php foreach ($categories as $cat): ?>
            <button
              type="button"
              class="filter-tab <?php echo $selected_category === $cat ? 'active' : ''; ?>"
              data-category="<?php echo h($cat); ?>"
            >
              <?php echo h($cat); ?>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="search-box">
          <label for="menuSearchInput" class="sr-only">Search menu items</label>
          <input
            type="search"
            id="menuSearchInput"
            class="form-input"
            placeholder="Search dishes, ingredients, or courses..."
            autocomplete="off"
          >
        </div>
      </div>

      <p class="results-count" id="menuResultsCount">
        Showing <span class="tabular-nums"><?php echo count($menu_items); ?></span> dishes
      </p>

      <!-- Menu Cards Grid -->
      <div class="menu-grid" id="menuGrid">
        <?php foreach ($menu_items as $item): ?>
          <article
            class="menu-card"
            data-category="<?php echo h($item['category']); ?>"
            data-search="<?php echo h(strtolower($item['item_name'] . ' ' . $item['category'] . ' ' . $item['description'])); ?>"
          >
            <div class="menu-card-media">
              <img src="<?php echo h($item['image']); ?>" alt="<?php echo h($item['item_name']); ?>" loading="lazy">
            </div>
            <div class="menu-card-body">
              <p class="menu-card-meta">
                <span><?php echo h($item['category']); ?></span>
                <span aria-hidden="true">&middot;</span>
                <span>Freshly Prepared</span>
              </p>
              <div class="menu-card-head">
                <h2 class="menu-card-title"><?php echo h($item['item_name']); ?></h2>
                <span class="menu-card-price tabular-nums">$<?php echo number_format((float)$item['price'], 2); ?></span>
              </div>
              <p class="menu-card-desc"><?php echo h($item['description']); ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <!-- Empty Search State -->
      <div class="empty-state hidden" id="menuEmptyState">
        <h3>No matching dishes found</h3>
        <p>Try clearing your search filter or choosing a different course category.</p>
        <button type="button" class="btn btn-secondary" id="resetMenuFilterBtn">Show All Dishes</button>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
