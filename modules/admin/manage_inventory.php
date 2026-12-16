<?php
// modules/admin/manage_inventory.php
require_once '../../includes/config.php';
requireRole('admin');

$db = getDB();

// Update inventory
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_inventory'])) {
    foreach ($_POST['units'] as $bg => $units) {
        $bg    = $db->real_escape_string($bg);
        $units = max(0, (int)$units);
        $res   = max(0, (int)($_POST['reserved'][$bg] ?? 0));
        $db->query("UPDATE blood_inventory SET units_available=$units, units_reserved=$res WHERE blood_group='$bg'");
    }
    setFlash('success', 'Blood inventory updated successfully.');
    header('Location: manage_inventory.php'); exit;
}

$inventory = $db->query("SELECT * FROM blood_inventory ORDER BY blood_group")->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Manage Inventory';
$activePage = 'admin';
include '../../includes/header.php';
?>
<section class="section" style="padding-top:2rem;">
  <div class="container">
    <div class="dashboard-header">
      <div>
        <h1 class="dash-title"><i class="fa-solid fa-warehouse"></i> Blood Inventory Management</h1>
        <p class="dash-subtitle">Update available and reserved units for each blood group.</p>
      </div>
      <a href="dashboard.php" class="btn btn-outline-dark"><i class="fa-solid fa-arrow-left"></i> Dashboard</a>
    </div>

    <form method="POST">
      <div class="card" style="overflow-x:auto;padding:1.5rem;margin-bottom:2rem;">
        <table class="data-table">
          <thead>
            <tr>
              <th>Blood Group</th>
              <th>Units Available</th>
              <th>Units Reserved</th>
              <th>Net Available</th>
              <th>Stock Level</th>
              <th>Last Updated</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($inventory as $inv):
              $net   = $inv['units_available'] - $inv['units_reserved'];
              $level = $inv['units_available'] >= 30 ? 'high' : ($inv['units_available'] >= 15 ? 'medium' : 'low');
            ?>
            <tr>
              <td><span class="result-blood"><?= $inv['blood_group'] ?></span></td>
              <td>
                <input type="number" name="units[<?= $inv['blood_group'] ?>]"
                  value="<?= $inv['units_available'] ?>" min="0"
                  style="width:80px;padding:0.35rem 0.5rem;border-radius:0.5rem;border:1px solid #d1d5db;font-size:0.9rem;" />
              </td>
              <td>
                <input type="number" name="reserved[<?= $inv['blood_group'] ?>]"
                  value="<?= $inv['units_reserved'] ?>" min="0"
                  style="width:80px;padding:0.35rem 0.5rem;border-radius:0.5rem;border:1px solid #d1d5db;font-size:0.9rem;" />
              </td>
              <td><strong><?= $net ?></strong></td>
              <td>
                <span class="status-badge status-<?= $level==='high'?'fulfilled':($level==='medium'?'pending':'cancelled') ?>">
                  <?= $level==='high' ? 'Sufficient' : ($level==='medium' ? 'Moderate' : '⚠ Low') ?>
                </span>
              </td>
              <td><?= date('d M Y H:i', strtotime($inv['last_updated'])) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <button type="submit" name="update_inventory" class="btn btn-primary">
        <i class="fa-solid fa-floppy-disk"></i> Save Inventory Changes
      </button>
    </form>

    <!-- Chart -->
    <div class="card" style="padding:1.5rem;margin-top:2rem;">
      <h3 style="margin-bottom:1rem;"><i class="fa-solid fa-chart-bar" style="color:#ef4444"></i> Inventory Chart</h3>
      <canvas id="invChart" style="max-height:300px;"></canvas>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('invChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_column($inventory,'blood_group')) ?>,
    datasets: [
      { label:'Available', data: <?= json_encode(array_column($inventory,'units_available')) ?>,
        backgroundColor:'rgba(239,68,68,0.7)', borderColor:'#b91c1c', borderWidth:2, borderRadius:6 },
      { label:'Reserved', data: <?= json_encode(array_column($inventory,'units_reserved')) ?>,
        backgroundColor:'rgba(251,146,60,0.6)', borderColor:'#ea580c', borderWidth:2, borderRadius:6 }
    ]
  },
  options:{ responsive:true, scales:{y:{beginAtZero:true}}, plugins:{legend:{position:'top'}} }
});
</script>

<?php include '../../includes/footer.php'; ?>
