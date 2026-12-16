<?php
// login.php – Module: Authentication
require_once 'includes/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    $role = $_SESSION['role'];
    header('Location: ' . SITE_URL . '/modules/' . $role . '/dashboard.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (empty($password)) {
        $errors[] = 'Password is required.';
    }

    if (empty($errors)) {
        $db   = getDB();
        $stmt = $db->prepare("SELECT id, full_name, email, password, role, is_active FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            if (!$user['is_active']) {
                $errors[] = 'Your account has been deactivated. Please contact support.';
            } else {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['email']     = $user['email'];
                $_SESSION['role']      = $user['role'];

                setFlash('success', 'Welcome back, ' . $user['full_name'] . '!');
                $redirect = $_GET['redirect'] ?? 'modules/' . $user['role'] . '/dashboard.php';
                header('Location: ' . SITE_URL . '/' . $redirect);
                exit;
            }
        } else {
            $errors[] = 'Invalid email or password.';
        }
    }
}

$pageTitle  = 'Login';
$activePage = 'login';
include 'includes/header.php';
?>

<section class="hero hero-inner hero-contact">
  <div class="overlay"></div>
  <div class="container hero-content">
    <h1>Welcome Back</h1>
    <p>Log in to access your BloodConnect dashboard.</p>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:480px;">
    <div class="card" style="padding:2rem;">
      <h2 style="margin-bottom:1.5rem;text-align:center;color:#b91c1c;"><i class="fa-solid fa-droplet"></i> Sign In</h2>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="form">
        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autocomplete="email" />
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <div class="input-group">
            <input type="password" id="password" name="password" required autocomplete="current-password" />
            <button type="button" class="toggle-pw" onclick="togglePassword('password', this)"><i class="fa-solid fa-eye"></i></button>
          </div>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;margin-top:0.5rem;">
          <i class="fa-solid fa-right-to-bracket"></i> Login
        </button>
      </form>

      
<p style="text-align:center;margin-top:1.25rem;font-size:0.9rem;">
    Don't have an account?

    <br><br>

    <a href="register.php"
       style="color:#b91c1c;font-weight:600;">
       Register as Donor
    </a>

    <br><br>

    <a href="patient_register.php"
       style="color:#b91c1c;font-weight:600;">
       Register as Patient
    </a>
</p>

      
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
