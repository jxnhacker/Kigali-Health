<?php
require_once __DIR__ . '/includes/db_connect.php';
$page_title = 'About Us — Kigali Hearth';
require_once __DIR__ . '/includes/header.php';
?>

<main>
  <!-- Page Banner -->
  <section class="page-banner">
    <div class="container">
      <p class="section-eyebrow">Our Heritage</p>
      <h1 class="page-title">About Kigali Hearth</h1>
      <p class="page-lead">
        Born from a respect for Rwandan soil, Lake Kivu waters, and the timeless ritual of sharing food around an open flame.
      </p>
    </div>
  </section>

  <!-- History Section -->
  <section class="section">
    <div class="container split-grid">
      <div class="split-copy">
        <p class="section-eyebrow">Our History</p>
        <h2 class="section-title">From a neighborhood supper club to Kimihurura&rsquo;s flagship hearth.</h2>
        <p class="prose">
          Kigali Hearth began in 2019 as an intimate twelve-seat weekend table celebrating East African botanicals and slow wood-fired cooking. Inspired by the rich agricultural terraces of Rwanda&rsquo;s highlands, our founders set out to build a kitchen that honors traditional flavors with contemporary precision.
        </p>
        <p class="prose">
          Today, our dining room on KG 7 Avenue welcomes guests from across Kigali and around the world—offering a warm, architectural space where local artisans, winemakers, and farmers converge on every plate.
        </p>
      </div>

      <div class="split-media">
        <img src="images/hero_kigali_hearth.jpg" alt="Kigali Hearth evening dining room with walnut tables and warm lighting" class="framed-photo">
      </div>
    </div>
  </section>

  <!-- Mission & Vision -->
  <section class="section surface-alt">
    <div class="container two-col-cards">
      <article class="editorial-card">
        <p class="section-eyebrow">01. Our Mission</p>
        <h2 class="card-heading">Elevate local ingredients through honest craftsmanship.</h2>
        <p class="prose">
          We partner directly with over twenty smallholder cooperatives across Rwanda—sourcing organic avocados, Nyungwe wild mushrooms, Lake Kivu tilapia, and high-altitude Virunga coffee—ensuring fair harvests and unmatched freshness on every table.
        </p>
      </article>

      <article class="editorial-card">
        <p class="section-eyebrow">02. Our Vision</p>
        <h2 class="card-heading">Set the benchmark for modern East African hospitality.</h2>
        <p class="prose">
          Our vision is to nurture the next generation of Rwandan culinary talent while creating a welcoming gathering place known for thoughtful service, zero-waste kitchen stewardship, and unforgettable evenings.
        </p>
      </article>
    </div>
  </section>

  <!-- Kitchen Photo & Services -->
  <section class="section">
    <div class="container split-grid">
      <div class="split-media">
        <img src="images/about_open_kitchen.jpg" alt="Chef plating dishes at the Kigali Hearth open copper pass" class="framed-photo">
      </div>

      <div class="split-copy">
        <p class="section-eyebrow">What We Offer</p>
        <h2 class="section-title">Tailored Dining &amp; Hospitality Services</h2>

        <div class="service-list">
          <div class="service-item">
            <h3>01. À La Carte &amp; Hearth Tasting</h3>
            <p class="prose">Daily lunch and dinner service featuring freshly caught Lake Kivu seafood, wood-roasted meats, and plant-forward stews.</p>
          </div>
          <div class="service-item">
            <h3>02. Private Dining Room</h3>
            <p class="prose">An acoustically secluded salon for up to 18 guests—ideal for executive dinners, anniversaries, and diplomatic hosting.</p>
          </div>
          <div class="service-item">
            <h3>03. Bespoke Event Catering</h3>
            <p class="prose">Full-service off-site culinary curation and staffing for weddings, summits, and cultural receptions across Kigali.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Opening Hours Table -->
  <section class="section surface-alt">
    <div class="container hours-wrapper">
      <div class="hours-header">
        <p class="section-eyebrow">Plan Your Visit</p>
        <h2 class="section-title">Opening Hours</h2>
        <p class="prose">Walk-ins are always welcome at the bar; advance table reservations are recommended for dinner service.</p>
      </div>

      <div class="table-container">
        <table class="hours-table">
          <thead>
            <tr>
              <th>Day of Week</th>
              <th>Lunch Service</th>
              <th>Dinner Service</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Monday – Thursday</td>
              <td class="tabular-nums">12:00 – 15:30</td>
              <td class="tabular-nums">17:30 – 22:30</td>
              <td>Open</td>
            </tr>
            <tr>
              <td>Friday – Saturday</td>
              <td class="tabular-nums">12:00 – 16:00</td>
              <td class="tabular-nums">17:30 – 23:30</td>
              <td>Open (Live Acoustic 19:30)</td>
            </tr>
            <tr>
              <td>Sunday</td>
              <td class="tabular-nums">11:30 – 16:00</td>
              <td class="tabular-nums">17:00 – 21:30</td>
              <td>Sunday Hearth Brunch &amp; Dinner</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
