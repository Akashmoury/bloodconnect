
<?php
require_once 'includes/config.php';

// Already logged-in user redirect
if (isLoggedIn()) {
    header('Location: ' . SITE_URL . '/modules/' . $_SESSION['role'] . '/dashboard.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullName = sanitize($_POST['full_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $city = sanitize($_POST['city'] ?? '');
    $state = sanitize($_POST['state'] ?? '');
    $address = sanitize($_POST['address'] ?? '');

    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Validation
    if (empty($fullName)) {
        $errors[] = 'Full name is required.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    if (!preg_match('/^[0-9+\s\-]{8,15}$/', $phone)) {
        $errors[] = 'Enter a valid phone number.';
    }

    if (empty($city)) {
        $errors[] = 'City is required.';
    }

    if (empty($errors)) {

        $db = getDB();

        // Check duplicate email
        $stmt = $db->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $stmt->bind_param('s', $email);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {

            $errors[] = 'This email is already registered.';

        } else {

            // Secure password
            $hashedPassword = password_hash(
                $password,
                PASSWORD_BCRYPT
            );

            // Create patient account
            $stmt = $db->prepare(
                "INSERT INTO users
                (full_name, email, password, role, phone, city, state, address)
                VALUES (?, ?, ?, 'patient', ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                'sssssss',
                $fullName,
                $email,
                $hashedPassword,
                $phone,
                $city,
                $state,
                $address
            );

            if ($stmt->execute()) {

                setFlash(
                    'success',
                    'Patient registration successful! Please login.'
                );

                header('Location: ' . SITE_URL . '/login.php');
                exit;

            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}

$pageTitle = 'Patient Registration';
$activePage = 'patient_register';

include 'includes/header.php';
?>

<section class="section">
<div class="container" style="max-width:650px;">

    <div class="card" style="padding:2rem;">

        <h2 style="text-align:center;color:#b91c1c;">
            Patient Registration
        </h2>

        <p style="text-align:center;">
            Create your BloodConnect patient account.
        </p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="form">

            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="full_name"
                value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>"
                required>
            </div>

            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                required>
            </div>

            <div class="form-group">
                <label>Mobile Number *</label>
                <input type="tel" name="phone"
                value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                required>
            </div>

            <div class="form-group">
                <label>City *</label>
                <input type="text" name="city"
                value="<?= htmlspecialchars($_POST['city'] ?? '') ?>"
                required>
            </div>

            <div class="form-group">
                <label>State</label>
                <input type="text" name="state"
                value="<?= htmlspecialchars($_POST['state'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address" rows="3"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label>Password *</label>
                <input type="password" name="password"
                minlength="8" required>
            </div>

            <div class="form-group">
                <label>Confirm Password *</label>
                <input type="password" name="confirm_password"
                minlength="8" required>
            </div>

            <button type="submit" class="btn btn-primary"
            style="width:100%;">
                Register as Patient
            </button>

        </form>

        <p style="text-align:center;margin-top:20px;">
            Already registered?
            <a href="login.php">Login Here</a>
        </p>

    </div>
</div>
</section>

<?php include 'includes/footer.php'; ?>
