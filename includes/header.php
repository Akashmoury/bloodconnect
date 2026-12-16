
<?php
// includes/header.php
if (!defined('INCLUDED')) {
    define('INCLUDED', true);
}

$flash = getFlash();
$isLoggedIn = isLoggedIn();
$userRole   = $_SESSION['role'] ?? '';
$userName   = $_SESSION['full_name'] ?? '';

$notificationCount = 0;

if ($isLoggedIn) {
    $db = getDB();
    $userId = (int)($_SESSION['user_id'] ?? 0);

    $stmt = $db->prepare(
        "SELECT COUNT(*) AS total
         FROM notifications
         WHERE user_id = ? AND is_read = 0"
    );

    if ($stmt) {
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $notificationCount = (int)$result->fetch_assoc()['total'];
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?= htmlspecialchars($pageTitle ?? 'BloodConnect') ?> – BloodConnect</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css" />
  <link rel="stylesheet" href="<?= SITE_URL ?>/css/app.css" />

  <?php if(isset($extraCSS)) echo $extraCSS; ?>
</head>

<body>

<header class="site-header">
  <nav class="navbar container">

    <a href="<?= SITE_URL ?>/index.php" class="logo">
      <i class="fa-solid fa-droplet"></i>
      <span>BloodConnect</span>
    </a>

    <button class="nav-toggle" aria-label="Toggle navigation">
      <i class="fa-solid fa-bars"></i>
    </button>

    <ul class="nav-links">

      <li>
        <a href="<?= SITE_URL ?>/index.php"
        <?= ($activePage??'')==='home'?'class="active"':'' ?>>
          Home
        </a>
      </li>

      <li>
        <a href="<?= SITE_URL ?>/about.php"
        <?= ($activePage??'')==='about'?'class="active"':'' ?>>
          About
        </a>
      </li>

      <li>
        <a href="<?= SITE_URL ?>/search.php"
        <?= ($activePage??'')==='search'?'class="active"':'' ?>>
          Find Blood
        </a>
      </li>

      <?php if ($isLoggedIn): ?>

        <?php if ($userRole === 'donor'): ?>

          <li>
            <a href="<?= SITE_URL ?>/modules/donor/dashboard.php">
              My Dashboard
            </a>
          </li>

        <?php elseif ($userRole === 'admin'): ?>

          <li>
            <a href="<?= SITE_URL ?>/modules/admin/dashboard.php">
              Admin Panel
            </a>
          </li>

        <?php else: ?>

          <li>
            <a href="<?= SITE_URL ?>/modules/patient/dashboard.php">
              My Requests
            </a>
          </li>

        <?php endif; ?>

        <!-- Notification Bell -->
        <li>
          <a href="<?= SITE_URL ?>/notifications.php"
             style="position:relative;display:inline-flex;align-items:center;gap:6px;"
             aria-label="Notifications">

            <i class="fa-solid fa-bell" style="font-size:19px;"></i>
            <span>Notifications</span>

            <?php if ($notificationCount > 0): ?>
              <span style="
                position:absolute;
                top:-8px;
                right:-10px;
                background:#dc2626;
                color:white;
                border-radius:50%;
                min-width:19px;
                height:19px;
                display:flex;
                align-items:center;
                justify-content:center;
                font-size:11px;
                font-weight:600;
                padding:2px;
              ">
                <?= $notificationCount ?>
              </span>
            <?php endif; ?>

          </a>
        </li>

        <li>
          <a href="<?= SITE_URL ?>/logout.php" class="btn btn-outline-sm">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout (<?= htmlspecialchars($userName) ?>)
          </a>
        </li>

      <?php else: ?>

        <li>
          <a href="<?= SITE_URL ?>/register.php">
            Register Donor
          </a>
        </li>

        <!-- NEW: Patient Registration -->
        <li>
          <a href="<?= SITE_URL ?>/patient_register.php">
            Register Patient
          </a>
        </li>

        <li>
          <a href="<?= SITE_URL ?>/contact.php">
            Contact
          </a>
        </li>

        <li>
          <a href="<?= SITE_URL ?>/login.php" class="btn btn-primary-sm">
            Login
          </a>
        </li>

      <?php endif; ?>

    </ul>
  </nav>
</header>

<?php if ($flash): ?>

<div class="flash-message flash-<?= htmlspecialchars($flash['type']) ?>" id="flashMsg">
  <div class="container">

    <i class="fa-solid <?= $flash['type']==='success' ? 'fa-circle-check' : ($flash['type']==='danger'?'fa-circle-xmark':'fa-circle-info') ?>"></i>

    <?= htmlspecialchars($flash['message']) ?>

    <button onclick="document.getElementById('flashMsg').remove()" class="flash-close">
      <i class="fa-solid fa-xmark"></i>
    </button>

  </div>
</div>

<?php endif; ?>
</body>
</html>
