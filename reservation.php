<?php
require_once __DIR__ . '/includes/db_connect.php';
$page_title = 'Table Reservation — Kigali Hearth';

$errors = [];
$success_booking = null;

$form_data = [
    'customer_name' => '',
    'email' => '',
    'phone' => '',
    'reservation_date' => '',
    'reservation_time' => '',
    'guests' => '2',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_data['customer_name'] = trim($_POST['customer_name'] ?? '');
    $form_data['email'] = trim($_POST['email'] ?? '');
    $form_data['phone'] = trim($_POST['phone'] ?? '');
    $form_data['reservation_date'] = trim($_POST['reservation_date'] ?? '');
    $form_data['reservation_time'] = trim($_POST['reservation_time'] ?? '');
    $form_data['guests'] = trim($_POST['guests'] ?? '');

    if (strlen($form_data['customer_name']) < 2) {
        $errors['customer_name'] = 'Please enter your full name (at least 2 characters).';
    }

    if (!filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (!preg_match('/^\+?[0-9\s\-]{8,20}$/', $form_data['phone'])) {
        $errors['phone'] = 'Please enter a valid telephone number (e.g. +250791891191).';
    }

    $today = date('Y-m-d');
    if (empty($form_data['reservation_date']) || $form_data['reservation_date'] < $today) {
        $errors['reservation_date'] = 'Please choose today or a future reservation date.';
    }

    if (empty($form_data['reservation_time'])) {
        $errors['reservation_time'] = 'Please select your preferred dining time.';
    }

    $guests_int = filter_var($form_data['guests'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 20]
    ]);
    if ($guests_int === false) {
        $errors['guests'] = 'Number of guests must be between 1 and 20.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare(
            "INSERT INTO reservations (customer_name, email, phone, reservation_date, reservation_time, guests)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        if ($stmt) {
            $stmt->bind_param(
                'sssssi',
                $form_data['customer_name'],
                $form_data['email'],
                $form_data['phone'],
                $form_data['reservation_date'],
                $form_data['reservation_time'],
                $guests_int
            );

            if ($stmt->execute()) {
                $success_booking = [
                    'id' => $stmt->insert_id,
                    'customer_name' => $form_data['customer_name'],
                    'email' => $form_data['email'],
                    'phone' => $form_data['phone'],
                    'reservation_date' => $form_data['reservation_date'],
                    'reservation_time' => $form_data['reservation_time'],
                    'guests' => $guests_int,
                ];
                // Reset form after successful booking
                $form_data = [
                    'customer_name' => '',
                    'email' => '',
                    'phone' => '',
                    'reservation_date' => '',
                    'reservation_time' => '',
                    'guests' => '2',
                ];
            } else {
                $errors['general'] = 'Unable to save reservation right now. Please try again.';
            }
            $stmt->close();
        } else {
            $errors['general'] = 'Database statement preparation failed.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main>
  <section class="page-banner">
    <div class="container">
      <p class="section-eyebrow">Reservations</p>
      <h1 class="page-title">Reserve a Table</h1>
      <p class="page-lead">
        Secure your seat in our dining room or garden terrace. Instant confirmation saved directly to our reservation ledger.
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container form-layout">
      <div class="form-card">
        <?php if ($success_booking): ?>
          <div class="alert alert-success" role="status">
            <h3>Table Reservation Confirmed</h3>
            <p>
              Thank you, <strong><?php echo h($success_booking['customer_name']); ?></strong>. Your table for
              <strong class="tabular-nums"><?php echo h((string)$success_booking['guests']); ?></strong>
              <?php echo $success_booking['guests'] === 1 ? 'guest' : 'guests'; ?> is confirmed for
              <strong class="tabular-nums"><?php echo h($success_booking['reservation_date']); ?></strong> at
              <strong class="tabular-nums"><?php echo h($success_booking['reservation_time']); ?></strong>.
            </p>
            <p class="receipt-code">
              Reference: <span class="mono tabular-nums">KH-<?php echo str_pad((string)$success_booking['id'], 4, '0', STR_PAD_LEFT); ?></span>
              &middot; Confirmation sent to <?php echo h($success_booking['email']); ?>
            </p>
          </div>
        <?php endif; ?>

        <?php if (!empty($errors['general'])): ?>
          <div class="alert alert-error" role="alert">
            <?php echo h($errors['general']); ?>
          </div>
        <?php endif; ?>

        <form id="reservationForm" action="reservation.php" method="POST" novalidate>
          <div class="form-grid">
            <div class="form-group">
              <label for="customer_name" class="form-label">Full Name</label>
              <input
                type="text"
                id="customer_name"
                name="customer_name"
                class="form-input <?php echo isset($errors['customer_name']) ? 'input-error' : ''; ?>"
                placeholder="e.g. Aline Mukamana"
                value="<?php echo h($form_data['customer_name']); ?>"
                required
              >
              <span class="field-error"><?php echo h($errors['customer_name'] ?? ''); ?></span>
            </div>

            <div class="form-group">
              <label for="email" class="form-label">Email Address</label>
              <input
                type="email"
                id="email"
                name="email"
                class="form-input <?php echo isset($errors['email']) ? 'input-error' : ''; ?>"
                placeholder="you@example.com"
                value="<?php echo h($form_data['email']); ?>"
                required
              >
              <span class="field-error"><?php echo h($errors['email'] ?? ''); ?></span>
            </div>

            <div class="form-group">
              <label for="phone" class="form-label">Telephone Number</label>
              <input
                type="tel"
                id="phone"
                name="phone"
                class="form-input <?php echo isset($errors['phone']) ? 'input-error' : ''; ?>"
                placeholder="+250 7XX XXX XXX"
                value="<?php echo h($form_data['phone']); ?>"
                required
              >
              <span class="field-error"><?php echo h($errors['phone'] ?? ''); ?></span>
            </div>

            <div class="form-group">
              <label for="guests" class="form-label">Number of Guests</label>
              <input
                type="number"
                id="guests"
                name="guests"
                min="1"
                max="20"
                class="form-input tabular-nums <?php echo isset($errors['guests']) ? 'input-error' : ''; ?>"
                value="<?php echo h($form_data['guests']); ?>"
                required
              >
              <span class="field-error"><?php echo h($errors['guests'] ?? ''); ?></span>
            </div>

            <div class="form-group">
              <label for="reservation_date" class="form-label">Reservation Date</label>
              <input
                type="date"
                id="reservation_date"
                name="reservation_date"
                min="<?php echo date('Y-m-d'); ?>"
                class="form-input tabular-nums <?php echo isset($errors['reservation_date']) ? 'input-error' : ''; ?>"
                value="<?php echo h($form_data['reservation_date']); ?>"
                required
              >
              <span class="field-error"><?php echo h($errors['reservation_date'] ?? ''); ?></span>
            </div>

            <div class="form-group">
              <label for="reservation_time" class="form-label">Reservation Time</label>
              <input
                type="time"
                id="reservation_time"
                name="reservation_time"
                class="form-input tabular-nums <?php echo isset($errors['reservation_time']) ? 'input-error' : ''; ?>"
                value="<?php echo h($form_data['reservation_time']); ?>"
                required
              >
              <span class="field-error"><?php echo h($errors['reservation_time'] ?? ''); ?></span>
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary">Confirm Table Reservation</button>
          </div>
        </form>
      </div>

      <!-- Dining Guidelines Sidebar -->
      <aside class="info-sidebar">
        <div class="editorial-card">
          <p class="section-eyebrow">Dining Notes</p>
          <h2 class="card-heading">Before You Arrive</h2>
          <ul class="info-list">
            <li>
              <strong>Group Bookings</strong>
              <span>For parties larger than 12 guests, call us directly so we can prepare our private dining salon.</span>
            </li>
            <li>
              <strong>Table Hold Policy</strong>
              <span>We hold reserved tables for 20 minutes past your selected time before releasing them to walk-in guests.</span>
            </li>
            <li>
              <strong>Direct Assistance</strong>
              <span>Phone: <a href="tel:+250791891191">+250791891191</a><br>Email: <a href="mailto:manzijackson77@gmail.com">manzijackson77@gmail.com</a></span>
            </li>
          </ul>
        </div>
      </aside>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
