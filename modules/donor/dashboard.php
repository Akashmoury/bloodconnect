<?php
// modules/donor/dashboard.php – Donor Dashboard
require_once '../../includes/config.php';
requireRole('donor');

$db     = getDB();
$userId = $_SESSION['user_id'];

// Get donor profile
$stmt = $db->prepare("SELECT d.*, u.full_name, u.email, u.phone, u.city, u.state FROM donors d JOIN users u ON d.user_id=u.id WHERE d.user_id=?");
$stmt->bind_param('i', $userId);
$stmt->execute();
$donor = $stmt->get_result()->fetch_assoc();

// Handle availability toggle
if (isset($_POST['toggle_availability'])) {
    $newStatus = $donor['is_available'] ? 0 : 1;
    $db->prepare("UPDATE donors SET is_available=? WHERE user_id=?")->bind_param('ii', $newStatus, $userId) && $db->query("UPDATE donors SET is_available=$newStatus WHERE user_id=$userId");
    setFlash('success', $newStatus ? 'You are now marked as Available for donation.' : 'You are now marked as Unavailable.');
    header('Location: dashboard.php'); exit;
}

// Handle log new donation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['log_donation'])) {
    $donDate  = sanitize($_POST['donation_date'] ?? '');
    $center   = sanitize($_POST['donation_center'] ?? '');
    $city     = sanitize($_POST['donation_city'] ?? '');
    $units    = max(1, (int)($_POST['units_donated'] ?? 1));
    $certNo   = 'BC-' . strtoupper(substr(md5(uniqid()), 0, 8));

    $stmt = $db->prepare("INSERT INTO donations (donor_id, blood_group, units_donated, donation_date, donation_center, city, certificate_no) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param('isiisss', $donor['id'], $donor['blood_group'], $units, $donDate, $center, $city, $certNo);
    $stmt->execute();

    // Update donor's last donation date & count
    $db->query("UPDATE donors SET last_donation_date='$donDate', total_donations=total_donations+1 WHERE id={$donor['id']}");
    setFlash('success', "Donation logged! Certificate #: $certNo");
    header('Location: dashboard.php'); exit;
}

// Donation history
$donations = $db->query("SELECT * FROM donations WHERE donor_id={$donor['id']} ORDER BY donation_date DESC LIMIT 10")->fetch_all(MYSQLI_ASSOC);

$eligible  = isDonorEligible($donor['last_donation_date']);
$daysAgo   = $donor['last_donation_date'] ? (new DateTime())->diff(new DateTime($donor['last_donation_date']))->days : null;

$pageTitle  = 'Donor Dashboard';
$activePage = 'donor';
include '../../includes/header.php';
?>

<section class="section" style="padding-top:2rem;">
  <div class="container">
    <div class="dashboard-header">
      <div>
        <h1 class="dash-title"><i class="fa-solid fa-user-nurse"></i> Donor Dashboard</h1>
        <p class="dash-subtitle">Welcome, <?= htmlspecialchars($donor['full_name']) ?>! Manage your donor profile and track donations.</p>
      </div>
      <form method="POST">
        <button type="submit" name="toggle_availability" class="btn <?= $donor['is_available'] ? 'btn-outline-danger' : 'btn-primary' ?>">
          <i class="fa-solid <?= $donor['is_available'] ? 'fa-pause' : 'fa-play' ?>"></i>
          <?= $donor['is_available'] ? 'Mark Unavailable' : 'Mark Available' ?>
        </button>
      </form>
    </div>

    <div class="grid-4 stats-grid" style="margin-bottom:2rem;">
      <div class="card stat-card">
        <h3><?= htmlspecialchars($donor['blood_group']) ?></h3>
        <p>Blood Group</p>
      </div>
      <div class="card stat-card">
        <h3><?= $donor['total_donations'] ?></h3>
        <p>Total Donations</p>
      </div>
      <div class="card stat-card">
        <h3><?= $daysAgo !== null ? $daysAgo . 'd' : 'Never' ?></h3>
        <p>Since Last Donation</p>
      </div>
      <div class="card stat-card <?= $eligible ? 'stat-green' : 'stat-red' ?>">
        <h3><?= $eligible ? '✅' : '⏳' ?></h3>
        <p><?= $eligible ? 'Eligible to Donate' : 'Not Yet Eligible' ?></p>
        <?php if (!$eligible && $daysAgo !== null): ?>
          <small style="color:#6b7280"><?= 90 - $daysAgo ?> days remaining</small>
        <?php endif; ?>
      </div>
    </div>

    <div class="grid-2" style="gap:2rem;">
      <!-- Profile Card -->
      <div class="card" style="padding:1.75rem;">
        <h3 style="margin-bottom:1.25rem;"><i class="fa-solid fa-id-card" style="color:#ef4444"></i> Your Profile</h3>
        <table class="profile-table">
          <tr><th>Name</th><td><?= htmlspecialchars($donor['full_name']) ?></td></tr>
          <tr><th>Email</th><td><?= htmlspecialchars($donor['email']) ?></td></tr>
          <tr><th>Phone</th><td><?= htmlspecialchars($donor['phone']) ?></td></tr>
          <tr><th>Blood Group</th><td><span class="result-blood"><?= $donor['blood_group'] ?></span></td></tr>
          <tr><th>Age / Gender</th><td><?= $donor['age'] ?> / <?= $donor['gender'] ?></td></tr>
          <tr><th>Weight</th><td><?= $donor['weight'] ?> kg</td></tr>
          <tr><th>City / State</th><td><?= htmlspecialchars($donor['city'] . ', ' . $donor['state']) ?></td></tr>
          <tr><th>Last Donation</th><td><?= $donor['last_donation_date'] ?? 'Never' ?></td></tr>
          <tr><th>Status</th><td><span class="status-badge status-<?= $donor['is_available'] ? 'fulfilled' : 'cancelled' ?>"><?= $donor['is_available'] ? 'Available' : 'Unavailable' ?></span></td></tr>
        </table>
      </div>

      <!-- Log Donation -->
      <div class="card" style="padding:1.75rem;">
        <h3 style="margin-bottom:1.25rem;"><i class="fa-solid fa-plus-circle" style="color:#ef4444"></i> Log a New Donation</h3>
        <?php if (!$eligible): ?>
          <div class="alert-inline alert-warning" style="margin-bottom:1rem;">
            <i class="fa-solid fa-triangle-exclamation"></i>
            You are not yet eligible (<?= 90 - $daysAgo ?> days remaining under the 90-day rule). You can still log if it was a different type of donation.
          </div>
        <?php endif; ?>
        <form method="POST" class="form">
          <div class="form-group">
            <label>Donation Date <span class="req">*</span></label>
            <input type="date" name="donation_date" max="<?= date('Y-m-d') ?>" required />
          </div>
          <div class="form-group">
            <label>Donation Center / Hospital</label>
            <input type="text" name="donation_center" placeholder="e.g., Apollo Hospital Blood Bank" />
          </div>
          <div class="form-group">
            <label>City</label>
            <input type="text" name="donation_city" value="<?= htmlspecialchars($donor['city']) ?>" />
          </div>
          <div class="form-group">
            <label>Units Donated</label>
            <input type="number" name="units_donated" value="1" min="1" max="5" />
          </div>
          <button type="submit" name="log_donation" class="btn btn-primary">
            <i class="fa-solid fa-droplet"></i> Log Donation
          </button>
        </form>
      </div>
    </div>

    <!-- Donation History -->
    <div class="card" style="padding:1.75rem;margin-top:2rem;overflow-x:auto;">
      <h3 style="margin-bottom:1rem;"><i class="fa-solid fa-history" style="color:#ef4444"></i> Donation History</h3>
      <?php if (empty($donations)): ?>
        <p class="hint">No donations recorded yet. Log your first donation above!</p>
      <?php else: ?>
        <table class="data-table">
          <thead>
            <tr><th>#</th><th>Date</th><th>Units</th><th>Center</th><th>City</th><th>Certificate</th></tr>
          </thead>
          <tbody>
            <?php foreach ($donations as $i => $don): ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td><?= date('d M Y', strtotime($don['donation_date'])) ?></td>
              <td><?= $don['units_donated'] ?></td>
              <td><?= htmlspecialchars($don['donation_center'] ?? '-') ?></td>
              <td><?= htmlspecialchars($don['city'] ?? '-') ?></td>
              <td><code style="font-size:0.78rem;color:#b91c1c;"><?= htmlspecialchars($don['certificate_no']) ?></code></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include '../../includes/footer.php'; ?>
