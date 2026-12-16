<?php
// modules/admin/messages.php
require_once '../../includes/config.php';
requireRole('admin');

$db = getDB();

// Mark as read
if (isset($_GET['read']) && is_numeric($_GET['read'])) {
    $db->query("UPDATE contact_messages SET is_read=1 WHERE id=".(int)$_GET['read']);
    header('Location: messages.php'); exit;
}
// Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $db->query("DELETE FROM contact_messages WHERE id=".(int)$_GET['delete']);
    setFlash('success','Message deleted.');
    header('Location: messages.php'); exit;
}

$messages = $db->query("SELECT * FROM contact_messages ORDER BY submitted_at DESC")->fetch_all(MYSQLI_ASSOC);
$unread   = array_filter($messages, fn($m) => !$m['is_read']);

$pageTitle = 'Contact Messages';
$activePage = 'admin';
include '../../includes/header.php';
?>
<section class="section" style="padding-top:2rem;">
  <div class="container">
    <div class="dashboard-header">
      <div>
        <h1 class="dash-title"><i class="fa-solid fa-envelope"></i> Contact Messages</h1>
        <p class="dash-subtitle"><?= count($unread) ?> unread of <?= count($messages) ?> total messages.</p>
      </div>
      <a href="dashboard.php" class="btn btn-outline-dark"><i class="fa-solid fa-arrow-left"></i> Dashboard</a>
    </div>

    <div class="card" style="overflow-x:auto;padding:1.5rem;">
      <?php if (empty($messages)): ?>
        <p class="hint">No messages yet.</p>
      <?php else: ?>
        <table class="data-table">
          <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
          <tbody>
            <?php foreach ($messages as $msg): ?>
            <tr <?= !$msg['is_read'] ? 'style="font-weight:600;"' : '' ?>>
              <td><?= $msg['id'] ?></td>
              <td><?= htmlspecialchars($msg['name']) ?></td>
              <td><a href="mailto:<?= htmlspecialchars($msg['email']) ?>" style="color:#2563eb"><?= htmlspecialchars($msg['email']) ?></a></td>
              <td><?= htmlspecialchars($msg['subject'] ?: '—') ?></td>
              <td style="max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="<?= htmlspecialchars($msg['message']) ?>">
                <?= htmlspecialchars(substr($msg['message'],0,80)) ?>...
              </td>
              <td><?= date('d M Y H:i', strtotime($msg['submitted_at'])) ?></td>
              <td>
                <span class="status-badge status-<?= $msg['is_read']?'fulfilled':'pending' ?>">
                  <?= $msg['is_read'] ? 'Read' : 'Unread' ?>
                </span>
              </td>
              <td style="white-space:nowrap;">
                <?php if (!$msg['is_read']): ?>
                  <a href="?read=<?= $msg['id'] ?>" class="btn-sm-link">Mark Read</a> |
                <?php endif; ?>
                <a href="?delete=<?= $msg['id'] ?>" class="btn-sm-link" style="color:#dc2626" onclick="return confirm('Delete this message?')">Delete</a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php include '../../includes/footer.php'; ?>
