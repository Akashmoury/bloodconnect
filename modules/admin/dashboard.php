<?php
// modules/admin/dashboard.php – Module 6: Admin Control Panel
require_once '../../includes/config.php';
requireRole('admin');

$db = getDB();

// Dashboard stats
$totalDonors    = $db->query("SELECT COUNT(*) FROM donors")->fetch_row()[0];
$activeDonors   = $db->query("SELECT COUNT(*) FROM donors WHERE is_available=1")->fetch_row()[0];
$totalRequests  = $db->query("SELECT COUNT(*) FROM blood_requests")->fetch_row()[0];
$pendingReq     = $db->query("SELECT COUNT(*) FROM blood_requests WHERE status='Pending'")->fetch_row()[0];
$fulfilledReq   = $db->query("SELECT COUNT(*) FROM blood_requests WHERE status='Fulfilled'")->fetch_row()[0];
$totalUsers     = $db->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$unreadMessages = $db->query("SELECT COUNT(*) FROM contact_messages WHERE is_read=0")->fetch_row()[0];
$lowStock       = $db->query("SELECT COUNT(*) FROM blood_inventory WHERE units_available < 10")->fetch_row()[0];

// Recent requests
$recentRequests = $db->query("
    SELECT br.*, u.full_name as requester_name
    FROM blood_requests br
    JOIN users u ON br.requester_id = u.id
    ORDER BY br.requested_at DESC LIMIT 8
")->fetch_all(MYSQLI_ASSOC);

// Recent donors
$recentDonors = $db->query("
    SELECT u.full_name, u.email, u.city, d.blood_group, d.is_available, d.registered_at
    FROM donors d JOIN users u ON d.user_id=u.id
    ORDER BY d.registered_at DESC LIMIT 6
")->fetch_all(MYSQLI_ASSOC);

// Inventory data for chart
$inventory = $db->query("SELECT blood_group, units_available FROM blood_inventory ORDER BY blood_group")->fetch_all(MYSQLI_ASSOC);

// Requests by urgency for pie chart
$urgencyData = $db->query("SELECT urgency, COUNT(*) as cnt FROM blood_requests GROUP BY urgency")->fetch_all(MYSQLI_ASSOC);

$pageTitle  = 'Admin Dashboard';
$activePage = 'admin';
include '../../includes/header.php';
?>

<section class="section" style="padding-top:2rem;">
  <div class="container">
    <div class="dashboard-header">
      <div>
        <h1 class="dash-title"><i class="fa-solid fa-shield-halved"></i> Admin Dashboard</h1>
        <p class="dash-subtitle">Welcome back, <?= htmlspecialchars($_SESSION['full_name']) ?>. Here's your BloodConnect overview.</p>
      </div>
      <div class="dash-actions">
        <a href="reports.php" class="btn btn-primary"><i class="fa-solid fa-file-pdf"></i> Export PDF Report</a>
        <a href="manage_inventory.php" class="btn btn-outline-dark"><i class="fa-solid fa-warehouse"></i> Manage Inventory</a>
      </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid-4 stats-grid" style="margin-bottom:2rem;">
      <div class="card stat-card stat-blue">
        <i class="fa-solid fa-users stat-icon"></i>
        <h3><?= $totalUsers ?></h3>
        <p>Total Users</p>
      </div>
      <div class="card stat-card stat-red">
        <i class="fa-solid fa-droplet stat-icon"></i>
        <h3><?= $activeDonors ?>/<?= $totalDonors ?></h3>
        <p>Active / Total Donors</p>
      </div>
      <div class="card stat-card stat-orange">
        <i class="fa-solid fa-clipboard-list stat-icon"></i>
        <h3><?= $pendingReq ?></h3>
        <p>Pending Requests</p>
        <?php if($pendingReq > 0): ?><span class="stat-badge badge-warn">Action Needed</span><?php endif; ?>
      </div>
      <div class="card stat-card stat-green">
        <i class="fa-solid fa-circle-check stat-icon"></i>
        <h3><?= $fulfilledReq ?></h3>
        <p>Requests Fulfilled</p>
      </div>
    </div>

    <div class="grid-2" style="gap:2rem;margin-bottom:2rem;">
      <!-- Inventory Chart -->
      <div class="card" style="padding:1.5rem;">
        <h3 style="margin-bottom:1rem;"><i class="fa-solid fa-chart-bar" style="color:#ef4444"></i> Blood Inventory Levels</h3>
        <canvas id="inventoryChart" style="max-height:260px;"></canvas>
      </div>

      <!-- Urgency Pie Chart -->
      <div class="card" style="padding:1.5rem;">
        <h3 style="margin-bottom:1rem;"><i class="fa-solid fa-chart-pie" style="color:#ef4444"></i> Requests by Urgency</h3>
        <canvas id="urgencyChart" style="max-height:260px;"></canvas>
        <?php if($lowStock > 0): ?>
          <div class="alert-inline alert-danger" style="margin-top:1rem;">
            <i class="fa-solid fa-triangle-exclamation"></i> <?= $lowStock ?> blood group(s) have low stock (under 10 units)!
          </div>
        <?php endif; ?>
        <?php if($unreadMessages > 0): ?>
          <div class="alert-inline alert-info" style="margin-top:0.5rem;">
            <i class="fa-solid fa-envelope"></i> <?= $unreadMessages ?> unread contact message(s). <a href="messages.php">View</a>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Quick Nav -->
    <div class="grid-3" style="margin-bottom:2rem;gap:1rem;">
      <a href="manage_users.php" class="admin-nav-card card">
        <i class="fa-solid fa-users"></i> Manage Users
      </a>
      <a href="manage_donors.php" class="admin-nav-card card">
        <i class="fa-solid fa-user-nurse"></i> Manage Donors
      </a>
      <a href="manage_requests.php" class="admin-nav-card card">
        <i class="fa-solid fa-clipboard-list"></i> Blood Requests
        <?php if($pendingReq): ?><span class="nav-badge"><?= $pendingReq ?></span><?php endif; ?>
      </a>
      <a href="manage_inventory.php" class="admin-nav-card card">
        <i class="fa-solid fa-warehouse"></i> Blood Inventory
        <?php if($lowStock): ?><span class="nav-badge nav-badge-danger"><?= $lowStock ?> Low</span><?php endif; ?>
      </a>
      <a href="messages.php" class="admin-nav-card card">
        <i class="fa-solid fa-envelope"></i> Contact Messages
        <?php if($unreadMessages): ?><span class="nav-badge"><?= $unreadMessages ?></span><?php endif; ?>
      </a>
      <a href="reports.php" class="admin-nav-card card">
        <i class="fa-solid fa-file-pdf"></i> Reports & PDF
      </a>
    </div>

    <!-- Recent Requests Table -->
    <div class="card" style="padding:1.5rem;margin-bottom:2rem;overflow-x:auto;">
      <h3 style="margin-bottom:1rem;"><i class="fa-solid fa-clock" style="color:#ef4444"></i> Recent Blood Requests</h3>
      <table class="data-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Patient</th>
            <th>Blood</th>
            <th>Units</th>
            <th>City</th>
            <th>Urgency</th>
            <th>Status</th>
            <th>Requested</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recentRequests as $i => $req): ?>
          <tr>
            <td><?= $req['id'] ?></td>
            <td><?= htmlspecialchars($req['patient_name']) ?></td>
            <td><span class="result-blood"><?= $req['blood_group'] ?></span></td>
            <td><?= $req['units_required'] ?></td>
            <td><?= htmlspecialchars($req['city']) ?></td>
            <td><span class="urgency-badge urgency-<?= strtolower($req['urgency']) ?>"><?= $req['urgency'] ?></span></td>
            <td><span class="status-badge status-<?= strtolower($req['status']) ?>"><?= $req['status'] ?></span></td>
            <td><?= date('d M Y', strtotime($req['requested_at'])) ?></td>
            <td>
              <a href="manage_requests.php?action=update&id=<?= $req['id'] ?>" class="btn-sm-link">Update</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <a href="manage_requests.php" style="display:inline-block;margin-top:0.75rem;font-size:0.9rem;color:#b91c1c;">View all requests →</a>
    </div>

    <!-- Recent Donors -->
    <div class="card" style="padding:1.5rem;overflow-x:auto;">
      <h3 style="margin-bottom:1rem;"><i class="fa-solid fa-user-plus" style="color:#ef4444"></i> Recently Registered Donors</h3>
      <table class="data-table">
        <thead>
          <tr><th>Name</th><th>Email</th><th>Blood</th><th>City</th><th>Status</th><th>Registered</th></tr>
        </thead>
        <tbody>
          <?php foreach ($recentDonors as $donor): ?>
          <tr>
            <td><?= htmlspecialchars($donor['full_name']) ?></td>
            <td><?= htmlspecialchars($donor['email']) ?></td>
            <td><span class="result-blood"><?= $donor['blood_group'] ?></span></td>
            <td><?= htmlspecialchars($donor['city']) ?></td>
            <td><span class="status-badge status-<?= $donor['is_available'] ? 'fulfilled' : 'cancelled' ?>"><?= $donor['is_available'] ? 'Available' : 'Unavailable' ?></span></td>
            <td><?= date('d M Y', strtotime($donor['registered_at'])) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Inventory Bar Chart
new Chart(document.getElementById('inventoryChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_column($inventory, 'blood_group')) ?>,
    datasets: [{
      label: 'Available Units',
      data: <?= json_encode(array_column($inventory, 'units_available')) ?>,
      backgroundColor: ['#ef4444','#f87171','#dc2626','#fca5a5','#b91c1c','#fecaca','#991b1b','#fee2e2'],
      borderRadius: 6,
    }]
  },
  options: { responsive:true, plugins:{legend:{display:false}}, scales:{ y:{beginAtZero:true} } }
});

// Urgency Pie Chart
new Chart(document.getElementById('urgencyChart'), {
  type: 'doughnut',
  data: {
    labels: <?= json_encode(array_column($urgencyData, 'urgency')) ?>,
    datasets: [{
      data: <?= json_encode(array_column($urgencyData, 'cnt')) ?>,
      backgroundColor: ['#16a34a','#f59e0b','#dc2626'],
      borderWidth: 2,
    }]
  },
  options: { responsive:true, plugins:{ legend:{ position:'bottom' } } }
});
</script>

<?php include '../../includes/footer.php'; ?>
