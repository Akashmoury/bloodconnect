<?php
// register.php – Module 1: Donor Registration
require_once 'includes/config.php';

if (isLoggedIn()) {
    header('Location: ' . SITE_URL . '/modules/' . $_SESSION['role'] . '/dashboard.php');
    exit;
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName       = sanitize($_POST['full_name'] ?? '');
    $email          = sanitize($_POST['email'] ?? '');
    $password       = $_POST['password'] ?? '';
    $confirmPass    = $_POST['confirm_password'] ?? '';
    $phone          = sanitize($_POST['phone'] ?? '');
    $bloodGroup     = sanitize($_POST['blood_group'] ?? '');
    $age            = (int)($_POST['age'] ?? 0);
    $weight         = (float)($_POST['weight'] ?? 0);
    $gender         = sanitize($_POST['gender'] ?? '');
    $city           = sanitize($_POST['city'] ?? '');
    $state          = sanitize($_POST['state'] ?? '');
    $lastDonation   = sanitize($_POST['last_donation_date'] ?? '');
    $medicalCond    = sanitize($_POST['medical_conditions'] ?? '');
    $emergContact   = sanitize($_POST['emergency_contact'] ?? '');

    // Validation
    if (empty($fullName)) $errors[] = 'Full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirmPass) $errors[] = 'Passwords do not match.';
    if (!preg_match('/^[0-9+\s\-]{8,15}$/', $phone)) $errors[] = 'Invalid phone number.';
    if (empty($bloodGroup)) $errors[] = 'Blood group is required.';
    if ($age < 18 || $age > 65) $errors[] = 'Donor age must be between 18 and 65.';
    if ($weight < 50) $errors[] = 'Donor weight must be at least 50 kg.';
    if (empty($gender)) $errors[] = 'Gender is required.';
    if (empty($city)) $errors[] = 'City is required.';

    if (empty($errors)) {
        $db = getDB();
        // Check email uniqueness
        $stmt = $db->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = 'An account with this email already exists.';
        } else {
            $hashedPw = password_hash($password, PASSWORD_BCRYPT);

            // Insert user
            $stmt = $db->prepare("INSERT INTO users (full_name, email, password, role, phone, city, state) VALUES (?,?,?,'donor',?,?,?)");
            $stmt->bind_param('ssssss', $fullName, $email, $hashedPw, $phone, $city, $state);
            $stmt->execute();
            $userId = $db->insert_id;

            // Insert donor profile
            $lastDonDate = !empty($lastDonation) ? $lastDonation : null;
            $stmt = $db->prepare("INSERT INTO donors (user_id, blood_group, age, weight, gender, last_donation_date, medical_conditions, emergency_contact) VALUES (?,?,?,?,?,?,?,?)");
            $stmt->bind_param('isiissss', $userId, $bloodGroup, $age, $weight, $gender, $lastDonDate, $medicalCond, $emergContact);
            $stmt->execute();

            setFlash('success', 'Donor registration successful! Please log in.');
            header('Location: ' . SITE_URL . '/login.php');
            exit;
        }
    }
}

$pageTitle  = 'Register as Donor';
$activePage = 'register';
include 'includes/header.php';
?>

<section class="hero hero-inner hero-donor">
  <div class="overlay"></div>
  <div class="container hero-content">
    <h1>Register as a Donor</h1>
    <p>Join thousands of life-savers in the BloodConnect network.</p>
  </div>
</section>

<section class="section">
  <div class="container grid-2">
    <div>
      <h2>Donor Registration Form</h2>
      <p>All fields marked <span style="color:#dc2626">*</span> are required. You must be 18–65 years old and weigh at least 50 kg.</p>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="form" id="donorRegForm">
        <div class="grid-2-sm">
          <div class="form-group">
            <label for="full_name">Full Name <span class="req">*</span></label>
            <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required />
          </div>
          <div class="form-group">
            <label for="email">Email Address <span class="req">*</span></label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required />
          </div>
        </div>
        <div class="grid-2-sm">
          <div class="form-group">
            <label for="password">Password <span class="req">*</span></label>
            <input type="password" id="password" name="password" required minlength="8" />
          </div>
          <div class="form-group">
            <label for="confirm_password">Confirm Password <span class="req">*</span></label>
            <input type="password" id="confirm_password" name="confirm_password" required />
          </div>
        </div>
        <div class="grid-2-sm">
          <div class="form-group">
            <label for="phone">Phone Number <span class="req">*</span></label>
            <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required />
          </div>
          <div class="form-group">
            <label for="blood_group">Blood Group <span class="req">*</span></label>
            <select id="blood_group" name="blood_group" required>
              <option value="">Select</option>
              <?php foreach(['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg): ?>
                <option value="<?= $bg ?>" <?= ($_POST['blood_group']??'')===$bg?'selected':'' ?>><?= $bg ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="grid-3-sm">
          <div class="form-group">
            <label for="age">Age <span class="req">*</span></label>
            <input type="number" id="age" name="age" min="18" max="65" value="<?= htmlspecialchars($_POST['age'] ?? '') ?>" required />
          </div>
          <div class="form-group">
            <label for="weight">Weight (kg) <span class="req">*</span></label>
            <input type="number" id="weight" name="weight" min="50" step="0.1" value="<?= htmlspecialchars($_POST['weight'] ?? '') ?>" required />
          </div>
          <div class="form-group">
            <label for="gender">Gender <span class="req">*</span></label>
            <select id="gender" name="gender" required>
              <option value="">Select</option>
              <option value="Male" <?= ($_POST['gender']??'')==='Male'?'selected':'' ?>>Male</option>
              <option value="Female" <?= ($_POST['gender']??'')==='Female'?'selected':'' ?>>Female</option>
              <option value="Other" <?= ($_POST['gender']??'')==='Other'?'selected':'' ?>>Other</option>
            </select>
          </div>
        </div>
        <div class="grid-2-sm">
          <div class="form-group">
            <label for="city">City <span class="req">*</span></label>
            <input type="text" id="city" name="city" value="<?= htmlspecialchars($_POST['city'] ?? '') ?>" required />
          </div>
          <div class="form-group">
            <label for="state">State</label>
            <input type="text" id="state" name="state" value="<?= htmlspecialchars($_POST['state'] ?? '') ?>" />
          </div>
        </div>
        <div class="form-group">
          <label for="last_donation_date">Last Donation Date (leave blank if never donated)</label>
          <input type="date" id="last_donation_date" name="last_donation_date" value="<?= htmlspecialchars($_POST['last_donation_date'] ?? '') ?>" max="<?= date('Y-m-d') ?>" />
        </div>
        <div class="form-group">
          <label for="emergency_contact">Emergency Contact Number</label>
          <input type="tel" id="emergency_contact" name="emergency_contact" value="<?= htmlspecialchars($_POST['emergency_contact'] ?? '') ?>" />
        </div>
        <div class="form-group">
          <label for="medical_conditions">Any Medical Conditions / Medications (Optional)</label>
          <textarea id="medical_conditions" name="medical_conditions" rows="2"><?= htmlspecialchars($_POST['medical_conditions'] ?? '') ?></textarea>
        </div>
        <div id="eligibilityNote" class="eligibility-note" style="display:none"></div>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-user-plus"></i> Register as Donor</button>
      </form>
    </div>

    <div>
      <div class="eligibility-box card">
        <i class="fa-solid fa-clipboard-check card-icon"></i>
        <h3>Eligibility Criteria</h3>
        <ul class="eligibility-list">
          <li><i class="fa-solid fa-check"></i> Age: 18–65 years</li>
          <li><i class="fa-solid fa-check"></i> Weight: At least 50 kg</li>
          <li><i class="fa-solid fa-check"></i> Last donation ≥ 90 days ago</li>
          <li><i class="fa-solid fa-check"></i> No active infections or illness</li>
          <li><i class="fa-solid fa-check"></i> No recent surgery (past 6 months)</li>
          <li><i class="fa-solid fa-check"></i> Not pregnant or breastfeeding</li>
        </ul>
      </div>
      <img src="https://images.unsplash.com/photo-1584466977773-e625c37cdd50?auto=format&fit=crop&w=900&q=80" alt="Donor registration" class="responsive-img rounded" style="margin-top:1.5rem;" />
    </div>
  </div>
</section>

<script>
// Live 90-day eligibility check
document.getElementById('last_donation_date').addEventListener('change', function() {
  const note = document.getElementById('eligibilityNote');
  if (!this.value) { note.style.display='none'; return; }
  const last  = new Date(this.value);
  const today = new Date();
  const days  = Math.floor((today - last) / 86400000);
  note.style.display = 'block';
  if (days >= 90) {
    note.className = 'eligibility-note eligible';
    note.innerHTML = '<i class="fa-solid fa-circle-check"></i> You are eligible to donate ('+days+' days since last donation).';
  } else {
    note.className = 'eligibility-note not-eligible';
    note.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> Not yet eligible – '+days+' days since last donation. Need '+( 90-days)+' more days.';
  }
});
</script>

<?php include 'includes/footer.php'; ?>
