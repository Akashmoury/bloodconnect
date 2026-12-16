<?php
// modules/patient/dashboard.php – Module 3: Blood Requests (Patient)
require_once '../../includes/config.php';
requireRole(['patient','hospital']);

$db     = getDB();
$userId = $_SESSION['user_id'];

// Submit new request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_request'])) {
    $patientName  = sanitize($_POST['patient_name'] ?? '');
    $bloodGroup   = sanitize($_POST['blood_group'] ?? '');
    $units        = max(1, (int)($_POST['units_required'] ?? 1));
    $hospitalName = sanitize($_POST['hospital_name'] ?? '');
    $city         = sanitize($_POST['city'] ?? '');
    $urgency      = sanitize($_POST['urgency'] ?? 'Normal');
    $phone        = sanitize($_POST['contact_phone'] ?? '');
    $reason       = sanitize($_POST['reason'] ?? '');

    $errors = [];
    if (empty($patientName)) $errors[] = 'Patient name required.';
    if (empty($bloodGroup))  $errors[] = 'Blood group required.';
    if (empty($city))        $errors[] = 'City required.';
    if (empty($phone))       $errors[] = 'Contact phone required.';

    if (empty($errors)) {
        $stmt = $db->prepare("INSERT INTO blood_requests (requester_id, patient_name, blood_group, units_required, hospital_name, city, urgency, contact_phone, reason) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('ississsss', $userId, $patientName, $bloodGroup, $units, $hospitalName, $city, $urgency, $phone, $reason);
        $stmt->execute();
        setFlash('success', 'Blood request submitted! Reference ID: #' . $db->insert_id);
        header('Location: dashboard.php'); exit;
    }
}

// Get user's requests
$myRequests = $db->query("
    SELECT * FROM blood_requests WHERE requester_id=$userId ORDER BY requested_at DESC
")->fetch_all(MYSQLI_ASSOC);

$pageTitle  = 'My Blood Requests';
$activePage = 'patient';
include '../../includes/header.php';
?>

<section class="hero hero-inner hero-search">
  <div class="overlay"></div>
  <div class="container hero-content">
    <h1>Blood Request Portal</h1>
    <p>Submit and track emergency blood requests. Compatible donors will be notified.</p>
  </div>
</section>

<section class="section">
  <div class="container grid-2">
    <!-- Request Form -->
    <div>
      <h2><i class="fa-solid fa-clipboard-plus" style="color:#ef4444"></i> Submit Blood Request</h2>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="form">
        <div class="form-group">
          <label>Patient Name <span class="req">*</span></label>
          <input type="text" name="patient_name" required value="<?= htmlspecialchars($_POST['patient_name'] ?? '') ?>" />
        </div>
        <div class="grid-2-sm">
          <div class="form-group">
            <label>Blood Group Required <span class="req">*</span></label>
            <select name="blood_group" required>
              <option value="">Select</option>
              <?php foreach(['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg): ?>
                <option value="<?= $bg ?>" <?= ($_POST['blood_group']??'')===$bg?'selected':'' ?>><?= $bg ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Units Required <span class="req">*</span></label>
            <input type="number" name="units_required" min="1" max="20" value="<?= htmlspecialchars($_POST['units_required'] ?? '1') ?>" required />
          </div>
        </div>
        <div class="form-group">
          <label>Hospital Name</label>
          <input type="text" name="hospital_name" value="<?= htmlspecialchars($_POST['hospital_name'] ?? '') ?>" />
        </div>
        <div class="grid-2-sm">
          <div class="form-group">
            <label>City <span class="req">*</span></label>
            <input type="text" name="city" required value="<?= htmlspecialchars($_POST['city'] ?? '') ?>" />
          </div>
          <div class="form-group">
            <label>Urgency Level <span class="req">*</span></label>
            <select name="urgency" required>
              <option value="Normal">Normal</option>
              <option value="Urgent">Urgent</option>
              <option value="Critical">Critical – Life Threatening</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label>Contact Phone <span class="req">*</span></label>
          <input type="tel" name="contact_phone" required value="<?= htmlspecialchars($_POST['contact_phone'] ?? '') ?>" />
        </div>
        <div class="form-group">
          <label>Reason / Medical Condition</label>
          <textarea name="reason" rows="3"><?= htmlspecialchars($_POST['reason'] ?? '') ?></textarea>
        </div>
        <button type="submit" name="submit_request" class="btn btn-primary">
          <i class="fa-solid fa-paper-plane"></i> Submit Blood Request
        </button>
      </form>
    </div>

    <!-- Emergency Info -->
    <div>
      <div class="card" style="padding:1.5rem;margin-bottom:1.5rem;border-left:4px solid #dc2626;">
        <h3><i class="fa-solid fa-phone" style="color:#dc2626"></i> Emergency Hotline</h3>
        <p style="font-size:1.5rem;font-weight:700;color:#dc2626;">108 / 1920</p>
        <p>National Emergency Blood Helpline (India)</p>
      </div>
      <img src="https://images.unsplash.com/photo-1603398938378-e54eab446dde?auto=format&fit=crop&w=900&q=80" alt="Emergency care" class="responsive-img rounded" />
    </div>
  </div>

  <!-- My Requests -->
  <div class="container" style="margin-top:3rem;">
    <h2><i class="fa-solid fa-list" style="color:#ef4444"></i> My Blood Requests</h2>
    <?php if (empty($myRequests)): ?>
      <div class="empty-state card" style="padding:2rem;text-align:center;">
        <p>You haven't submitted any blood requests yet.</p>
      </div>
    <?php else: ?>
      <div style="overflow-x:auto;">
        <table class="data-table">
          <thead>
            <tr>
              <th>#</th><th>Patient</th><th>Blood</th><th>Units</th>
              <th>Hospital</th><th>City</th><th>Urgency</th><th>Status</th><th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($myRequests as $req): ?>
            <tr>
              <td><?= $req['id'] ?></td>
              <td><?= htmlspecialchars($req['patient_name']) ?></td>
              <td><span class="result-blood"><?= $req['blood_group'] ?></span></td>
              <td><?= $req['units_required'] ?></td>
              <td><?= htmlspecialchars($req['hospital_name'] ?? '-') ?></td>
              <td><?= htmlspecialchars($req['city']) ?></td>
              <td><span class="urgency-badge urgency-<?= strtolower($req['urgency']) ?>"><?= $req['urgency'] ?></span></td>
              <td><span class="status-badge status-<?= strtolower($req['status']) ?>"><?= $req['status'] ?></span></td>
              <td><?= date('d M Y', strtotime($req['requested_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include '../../includes/footer.php'; ?>
