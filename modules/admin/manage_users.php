<?php
// modules/admin/manage_users.php
require_once '../../includes/config.php';
requireRole('admin');

$db = getDB();

// Toggle active
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $uid = (int)$_GET['toggle'];
    $db->query("UPDATE users SET is_active = NOT is_active WHERE id=$uid AND id != {$_SESSION['user_id']}");
    setFlash('success', 'User status updated.');
    header('Location: manage_users.php'); exit;
}

// Delete user
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $uid = (int)$_GET['delete'];
    if ($uid !== (int)$_SESSION['user_id']) {
        $db->query("DELETE FROM users WHERE id=$uid");
        setFlash('success', 'User deleted.');
    }
    header('Location: manage_users.php'); exit;
}

$search  = sanitize($_GET['q'] ?? '');
$roleFilter = sanitize($_GET['role'] ?? '');
$where = "WHERE 1=1";
if ($search)     $where .= " AND (u.full_name LIKE '%".  $db->real_escape_string($search)."%' OR u.email LIKE '%".$db->real_escape_string($search)."%')";
if ($roleFilter) $where .= " AND u.role = '".$db->real_escape_string($roleFilter)."'";

$users = $db->query("SELECT u.*, CASE WHEN u.role='donor' THEN d.blood_group ELSE NULL END as blood_group
    FROM users u LEFT JOIN donors d ON d.user_id=u.id $where ORDER BY u.created_at DESC")->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Manage Users';
$activePage = 'admin';
include '../../includes/header.php';
?>
<section class="section" style="padding-top:2rem;">
  <div class="container">
    <div class="dashboard-header">
      <div>
        <h1 class="dash-title"><i class="fa-solid fa-users"></i> Manage Users</h1>
        <p class="dash-subtitle"><?= count($users) ?> users found</p>
      </div>
      <a href="dashboard.php" class="btn btn-outline-dark"><i class="fa-solid fa-arrow-left"></i> Dashboard</a>
    </div>

    <!-- Filters -->
    <form method="GET" class="search-form-inline card" style="padding:1rem;margin-bottom:1.5rem;">
      <div class="form-group" style="flex:2">
        <label>Search</label>
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Name or email..." />
      </div>
      <div class="form-group">
        <label>Role</label>
        <select name="role">
          <option value="">All Roles</option>
          <?php foreach(['admin','donor','patient','hospital'] as $r): ?>
            <option value="<?= $r ?>" <?= $roleFilter===$r?'selected':'' ?>><?= ucfirst($r) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filter</button>
    </form>

    <div class="card" style="overflow-x:auto;padding:1.5rem;">
      <table class="data-table">
        <thead>
          <tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Blood</th><th>City</th><th>Status</th><th>Joined</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
          <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['full_name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><span class="status-badge status-<?= $u['role']==='admin'?'fulfilled':($u['role']==='donor'?'pending':'cancelled') ?>"><?= ucfirst($u['role']) ?></span></td>
            <td><?= $u['blood_group'] ? '<span class="result-blood">'.$u['blood_group'].'</span>' : '—' ?></td>
            <td><?= htmlspecialchars($u['city'] ?? '—') ?></td>
            <td><span class="status-badge status-<?= $u['is_active']?'fulfilled':'cancelled' ?>"><?= $u['is_active']?'Active':'Inactive' ?></span></td>
            <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
            <td style="white-space:nowrap;">
              <?php if ($u['id'] != $_SESSION['user_id']): ?>
                <a href="?toggle=<?= $u['id'] ?>" class="btn-sm-link"><?= $u['is_active']?'Deactivate':'Activate' ?></a> |
                <a href="?delete=<?= $u['id'] ?>" class="btn-sm-link" style="color:#dc2626" onclick="return confirm('Delete this user?')">Delete</a>
              <?php else: ?>
                <em style="font-size:0.78rem;color:#9ca3af">You</em>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
<?php include '../../includes/footer.php'; ?>
