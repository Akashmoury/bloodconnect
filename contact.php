<?php
// contact.php – Contact Form with DB storage
require_once 'includes/config.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['name'] ?? '');
    $email   = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (empty($name))                                  $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))    $errors[] = 'Valid email required.';
    if (empty($message))                               $errors[] = 'Message is required.';

    if (empty($errors)) {
        $db   = getDB();
        $stmt = $db->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?,?,?,?)");
        $stmt->bind_param('ssss', $name, $email, $subject, $message);
        $stmt->execute();
        setFlash('success', 'Thank you for your message! We will respond shortly.');
        header('Location: contact.php'); exit;
    }
}

$pageTitle  = 'Contact Us';
$activePage = 'contact';
include 'includes/header.php';
?>

<section class="hero hero-inner hero-contact">
  <div class="overlay"></div>
  <div class="container hero-content">
    <h1>Contact Us</h1>
    <p>Reach out for support, collaboration, emergencies, or feedback.</p>
  </div>
</section>

<section class="section">
  <div class="container grid-2">
    <div>
      <h2>Send Us a Message</h2>
      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
        </div>
      <?php endif; ?>
      <form method="POST" class="form">
        <div class="form-group"><label>Name <span class="req">*</span></label>
          <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required /></div>
        <div class="form-group"><label>Email <span class="req">*</span></label>
          <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required /></div>
        <div class="form-group"><label>Subject</label>
          <input type="text" name="subject" value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>" /></div>
        <div class="form-group"><label>Message <span class="req">*</span></label>
          <textarea name="message" rows="5" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea></div>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Send Message</button>
      </form>
    </div>
    <div>
      <h2>Contact Details</h2>
      <p><strong>BloodConnect (Prototype)</strong><br/>Emergency Blood Network Project – MCA Capstone</p>
      <p><i class="fa-solid fa-location-dot"></i> 123 Lifeline Avenue, Health City, India</p>
      <p><i class="fa-solid fa-phone"></i> 9219229254</p>
      <p><i class="fa-solid fa-envelope"></i> akash@gmail.com</p>
      <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=80" alt="Healthcare" class="responsive-img rounded" style="margin-top:1rem;" />
    </div>
  </div>
</section>

<section class="section section-muted">
  <div class="container">
    <h2 class="section-title">Locate Us</h2>
    <div class="map-wrapper">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3770.992812938453!2d72.83246531537599!3d19.076090887089092!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c6306f3d9cbb%3A0xdeb6a5e5e2c5a73e!2sMumbai%20Hospital!5e0!3m2!1sen!2sin!4v1700000000000"
        width="100%" height="320" style="border:0" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
