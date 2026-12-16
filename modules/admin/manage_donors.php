<?php
// modules/admin/manage_donors.php
require_once '../../includes/config.php';
requireRole('admin');

$db = getDB();

// Toggle availability
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $did = (int)$_GET['toggle'];
    $db->query("UPDATE donors SET is_available = NOT is_available WHERE id=$did");
    setFlash('success', 'Donor availability updated.');
    header('Location: manage_donors.php'); exit;
}

$bgFilter = sanitize($_GET['blood'] ?? '');
$search   = sanitize($_GET['q'] ?? '');
$where    = "WHERE 1=1";
if ($bgFilter) $where .= " AND d.blood_group='".$db->real_escape_string($bgFilter)."'";
if ($search)   $where .= " AND (u.full_name LIKE '%".$db->real_escape_string($search)."%' OR u.city LIKE '%".$db->real_escape_string($search)."%')";

$donors = $db->query("
    SELECT d.*, u.full_name, u.email, u.phone, u.city, u.state, u.is_active,
           DATEDIFF(CURDATE(), d.last_donation_date) AS days_since
    FROM donors d JOIN users u ON d.user_id=u.id
    $where ORDER BY d.registered_at DESC
")->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Manage Donors';
$activePage = 'admin';
include '../../includes/header.php';
?>
<section class="section" style="padding-top:2rem;">
  <div class="container">
    <div class="dashboard-header">
      <div>
        <h1 class="dash-title"><i class="fa-solid fa-user-nurse"></i> Manage Donors</h1>
        <p class="dash-subtitle"><?= count($donors) ?> donor(s) found.</p>
      </div>
      <a href="dashboard.php" class="btn btn-outline-dark"><i class="fa-solid fa-arrow-left"></i> Dashboard</a>
    </div>

    <form method="GET" class="search-form-inline card" style="padding:1rem;margin-bottom:1.5rem;">
      <div class="form-group" style="flex:2">
        <label>Search Name / City</label>
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search..." />
      </div>
      <div class="form-group">
        <label>Blood Group</label>
        <select name="blood">
          <option value="">All Groups</option>
          <?php foreach(['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg): ?>
            <option value="<?= $bg ?>" <?= $bgFilter===$bg?'selected':'' ?>><?= $bg ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filter</button>
    </form>

    <div class="card" style="overflow-x:auto;padding:1.5rem;">
      <table class="data-table">
        <thead>
          <tr><th>#</th><th>Name</th><th>Blood</th><th>Age</th><th>City</th><th>Phone</th><th>Last Donation</th><th>Eligible</th><th>Available</th><th>Donations</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($donors as $d):
            $eligible = ($d['days_since'] === null || $d['days_since'] >= 90);
          ?>
          <tr>
            <td><?= $d['id'] ?></td>
            <td>
              <strong><?= htmlspecialchars($d['full_name']) ?></strong><br/>
              <small style="color:#9ca3af"><?= htmlspecialchars($d['email']) ?></small>
            </td>
            <td><span class="result-blood"><?= $d['blood_group'] ?></span></td>
            <td><?= $d['age'] ?></td>
            <td><?= htmlspecialchars($d['city']) ?></td>
            <td><?= htmlspecialchars($d['phone']) ?></td>
            <td><?= $d['last_donation_date'] ?? 'Never' ?></td>
            <td>
              <span class="badge-eligible <?= $eligible?'':'badge-not-eligible' ?>">
                <?= $eligible ? '✅ Yes' : '❌ No ('.($d['days_since']?90-$d['days_since'].'d left':'').  ')' ?>
              </span>
            </td>
            <td>
              <span class="status-badge status-<?= $d['is_available']?'fulfilled':'cancelled' ?>">
                <?= $d['is_available']?'Yes':'No' ?>
              </span>
            </td>
            <td><?= $d['total_donations'] ?></td>
            <td>
              <a href="?toggle=<?= $d['id'] ?>" class="btn-sm-link">Toggle Avail.</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
<?php include '../../includes/footer.php'; ?>
