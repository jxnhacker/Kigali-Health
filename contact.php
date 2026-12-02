<?php
require_once __DIR__ . '/includes/db_connect.php';
$page_title = 'Contact Us — Kigali Hearth';

$errors = [];
$success_message = null;

$form_data = [
    'customer_name' => '',
    'email' => '',
    'subject' => '',
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_data['customer_name'] = trim($_POST['customer_name'] ?? '');
    $form_data['email'] = trim($_POST['email'] ?? '');
    $form_data['subject'] = trim($_POST['subject'] ?? '');
    $form_data['message'] = trim($_POST['message'] ?? '');

    if (strlen($form_data['customer_name']) < 2) {
        $errors['customer_name'] = 'Please enter your name.';
    }

    if (!filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (strlen($form_data['subject']) < 3) {
        $errors['subject'] = 'Please provide a brief subject for your inquiry.';
    }

    if (strlen($form_data['message']) < 10) {
        $errors['message'] = 'Please enter a message of at least 10 characters.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare(
            "INSERT INTO messages (customer_name, email, subject, message) VALUES (?, ?, ?, ?)"
        );

        if ($stmt) {
            $stmt->bind_param(
                'ssss',
                $form_data['customer_name'],
                $form_data['email'],
                $form_data['subject'],
                $form_data['message']
            );

            if ($stmt->execute()) {
                $success_message = [
                    'id' => $stmt->insert_id,
                    'customer_name' => $form_data['customer_name'],
                    'subject' => $form_data['subject'],
                ];
                $form_data = [
                    'customer_name' => '',
                    'email' => '',
                    'subject' => '',
                    'message' => '',
                ];
            } else {
                $errors['general'] = 'Unable to send your message right now. Please try again.';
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
      <p class="section-eyebrow">Get in Touch</p>
      <h1 class="page-title">Contact Us</h1>
      <p class="page-lead">
        Questions about private events, dietary accommodations, or catering across Kigali? Write to us directly.
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container form-layout">
      <!-- Contact Form -->
      <div class="form-card">
        <?php if ($success_message): ?>
          <div class="alert alert-success" role="status">
            <h3>Message Received</h3>
            <p>
              Thank you, <strong><?php echo h($success_message['customer_name']); ?></strong>. Your inquiry regarding
              &ldquo;<?php echo h($success_message['subject']); ?>&rdquo; has been saved and our hospitality team will reply shortly.
            </p>
          </div>
        <?php endif; ?>

        <?php if (!empty($errors['general'])): ?>
          <div class="alert alert-error" role="alert">
            <?php echo h($errors['general']); ?>
          </div>
        <?php endif; ?>

        <form id="contactForm" action="contact.php" method="POST" novalidate>
          <div class="form-grid">
            <div class="form-group">
              <label for="contact_name" class="form-label">Your Name</label>
              <input
                type="text"
                id="contact_name"
                name="customer_name"
                class="form-input <?php echo isset($errors['customer_name']) ? 'input-error' : ''; ?>"
                placeholder="Full name"
                value="<?php echo h($form_data['customer_name']); ?>"
                required
              >
              <span class="field-error"><?php echo h($errors['customer_name'] ?? ''); ?></span>
            </div>

            <div class="form-group">
              <label for="contact_email" class="form-label">Email Address</label>
              <input
                type="email"
                id="contact_email"
                name="email"
                class="form-input <?php echo isset($errors['email']) ? 'input-error' : ''; ?>"
                placeholder="you@example.com"
                value="<?php echo h($form_data['email']); ?>"
                required
              >
              <span class="field-error"><?php echo h($errors['email'] ?? ''); ?></span>
            </div>

            <div class="form-group form-group-full">
              <label for="subject" class="form-label">Subject</label>
              <input
                type="text"
                id="subject"
                name="subject"
                class="form-input <?php echo isset($errors['subject']) ? 'input-error' : ''; ?>"
                placeholder="e.g. Private Dining Inquiry or Catering Request"
                value="<?php echo h($form_data['subject']); ?>"
                required
              >
              <span class="field-error"><?php echo h($errors['subject'] ?? ''); ?></span>
            </div>

            <div class="form-group form-group-full">
              <label for="message" class="form-label">Message</label>
              <textarea
                id="message"
                name="message"
                rows="5"
                class="form-input form-textarea <?php echo isset($errors['message']) ? 'input-error' : ''; ?>"
                placeholder="Share details of your inquiry..."
                required
              ><?php echo h($form_data['message']); ?></textarea>
              <span class="field-error"><?php echo h($errors['message'] ?? ''); ?></span>
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary">Send Message</button>
          </div>
        </form>
      </div>

      <!-- Direct Contact Details -->
      <aside class="info-sidebar">
        <div class="editorial-card">
          <p class="section-eyebrow">Restaurant Address &amp; Desk</p>
          <h2 class="card-heading">Kigali Hearth</h2>
          <ul class="info-list">
            <li>
              <strong>Street Address</strong>
              <span>KG 7 Ave, Kimihurura<br>Kigali, Rwanda</span>
            </li>
            <li>
              <strong>Telephone</strong>
              <span><a href="tel:+250791891191" class="tabular-nums">+250791891191</a></span>
            </li>
            <li>
              <strong>Email</strong>
              <span><a href="mailto:manzijackson77@gmail.com">manzijackson77@gmail.com</a></span>
            </li>
            <li>
              <strong>Service Hours</strong>
              <span>Monday – Saturday: 12:00 – 23:00<br>Sunday: 11:30 – 21:30</span>
            </li>
          </ul>
        </div>
      </aside>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
