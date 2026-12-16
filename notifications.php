
<?php
require_once 'includes/config.php';

if (!isLoggedIn()) {
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

$pageTitle = 'Notifications';
$activePage = '';

$db = getDB();
$userId = (int)($_SESSION['user_id'] ?? 0);

// Mark notification as read
if (isset($_GET['read'])) {
    $notificationId = (int)$_GET['read'];

    $stmt = $db->prepare(
        "UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?"
    );
    $stmt->bind_param('ii', $notificationId, $userId);
    $stmt->execute();
    $stmt->close();
}

// Fetch notifications
$stmt = $db->prepare(
    "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC"
);
$stmt->bind_param('i', $userId);
$stmt->execute();
$notifications = $stmt->get_result();

require_once 'includes/header.php';
?>

<main class="container" style="padding:40px 0;">
    <h2><i class="fa-solid fa-bell"></i> My Notifications</h2>

    <?php if ($notifications->num_rows > 0): ?>
        <?php while ($notification = $notifications->fetch_assoc()): ?>
            <div style="padding:15px;margin:15px 0;border:1px solid #ddd;border-radius:8px;">
                <h3><?= htmlspecialchars($notification['title']) ?></h3>

                <p><?= htmlspecialchars($notification['message']) ?></p>

                <small>
                    <?= htmlspecialchars($notification['created_at'] ?? '') ?>
                </small>

                <?php if (!(int)$notification['is_read']): ?>
                    <p>
                        <a href="?read=<?= (int)$notification['id'] ?>">
                            Mark as Read
                        </a>
                    </p>
                <?php else: ?>
                    <small>Already Read</small>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No notifications available.</p>
    <?php endif; ?>
</main>

<?php
require_once 'includes/footer.php';
?>
