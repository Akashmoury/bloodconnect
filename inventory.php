<?php
// inventory.php – Module 4: Blood Inventory (Public View)
require_once 'includes/config.php';

$db = getDB();
$inventory = $db->query("SELECT * FROM blood_inventory ORDER BY blood_group")->fetch_all(MYSQLI_ASSOC);

$pageTitle  = 'Blood Inventory';
$activePage = 'inventory';

// Chart data
$labels = array_column($inventory, 'blood_group');
$units  = array_column($inventory, 'units_available');
$reserved = array_column($inventory, 'units_reserved');

include 'includes/header.php';
?>

<section class="hero hero-inner hero-about">
  <div class="overlay"></div>
  <div class="container hero-content">
    <h1>Blood Inventory</h1>
    <p>Live blood stock levels across all groups. Updated in real-time.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2 class="section-title">Current Blood Stock</h2>

    <!-- Inventory Cards -->
    <div class="grid-4" style="margin-bottom:3rem;">
      <?php foreach ($inventory as $inv):
        $total = $inv['units_available'];
        $level = $total >= 30 ? 'high' : ($total >= 15 ? 'medium' : 'low');
      ?>
      <div class="card inv-card inv-<?= $level ?>">
        <div class="inv-blood-group"><?= $inv['blood_group'] ?></div>
        <div class="inv-units"><?= $inv['units_available'] ?></div>
        <div class="inv-label-text">Units Available</div>
        <div class="inv-reserved">
          <span><?= $inv['units_reserved'] ?> Reserved</span>
        </div>
        <div class="inv-level-bar">
          <div class="inv-level-fill" style="width:<?= min(100, ($total/80)*100) ?>%"></div>
        </div>
        <span class="inv-status-badge">
          <?= $level === 'high' ? '✅ Sufficient' : ($level === 'medium' ? '⚠️ Moderate' : '🔴 Low Stock') ?>
        </span>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Chart.js Visualization -->
    <div class="card" style="padding:2rem;">
      <h3 style="margin-bottom:1.5rem;text-align:center;">Blood Inventory Chart (Chart.js)</h3>
      <canvas id="inventoryChart" style="max-height:380px;"></canvas>
    </div>
  </div>
</section>

<section class="section section-muted">
  <div class="container">
    <h2 class="section-title">Blood Compatibility Guide</h2>
    <div class="card" style="overflow-x:auto;">
      <table class="compat-table">
        <thead>
          <tr>
            <th>Blood Group</th>
            <th>Can Donate To</th>
            <th>Can Receive From</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $donatesTo = [
            'A+'  => 'A+, AB+',
            'A-'  => 'A+, A-, AB+, AB-',
            'B+'  => 'B+, AB+',
            'B-'  => 'B+, B-, AB+, AB-',
            'O+'  => 'A+, B+, O+, AB+',
            'O-'  => 'All Blood Types',
            'AB+' => 'AB+ Only',
            'AB-' => 'AB+, AB-',
          ];
          $receivesFrom = [
            'A+'  => 'A+, A-, O+, O-',
            'A-'  => 'A-, O-',
            'B+'  => 'B+, B-, O+, O-',
            'B-'  => 'B-, O-',
            'O+'  => 'O+, O-',
            'O-'  => 'O- Only',
            'AB+' => 'All Blood Types',
            'AB-' => 'A-, B-, O-, AB-',
          ];
          foreach ($donatesTo as $bg => $to):
          ?>
          <tr>
            <td><span class="result-blood"><?= $bg ?></span></td>
            <td><?= $to ?></td>
            <td><?= $receivesFrom[$bg] ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('inventoryChart').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: <?= json_encode($labels) ?>,
    datasets: [
      {
        label: 'Available Units',
        data: <?= json_encode($units) ?>,
        backgroundColor: 'rgba(239, 68, 68, 0.7)',
        borderColor: '#b91c1c',
        borderWidth: 2,
        borderRadius: 6,
      },
      {
        label: 'Reserved Units',
        data: <?= json_encode($reserved) ?>,
        backgroundColor: 'rgba(251, 146, 60, 0.6)',
        borderColor: '#ea580c',
        borderWidth: 2,
        borderRadius: 6,
      }
    ]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { position: 'top' },
      title: { display: true, text: 'Blood Bank Inventory by Group' }
    },
    scales: {
      y: { beginAtZero: true, title: { display: true, text: 'Units' } },
      x: { title: { display: true, text: 'Blood Group' } }
    }
  }
});
</script>

<?php include 'includes/footer.php'; ?>
