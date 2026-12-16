<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');           // XAMPP default
define('DB_PASS', '');               // XAMPP default (empty)
define('DB_NAME', 'bloodconnect');
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME', 'BloodConnect');
define('SITE_URL', 'http://localhost/bloodconnect');
define('SITE_VERSION', '1.0.0');

// Session lifetime (seconds)
define('SESSION_LIFETIME', 3600);

// Upload directory
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');

// Donation eligibility gap (days)
define('DONATION_GAP_DAYS', 90);

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection using mysqli
function getDB(): mysqli {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            die('<div style="font-family:sans-serif;padding:2rem;background:#fee2e2;color:#991b1b;border-radius:8px;margin:2rem;">
                <h2>Database Connection Error</h2>
                <p>Could not connect to MySQL. Please ensure XAMPP is running and the database <strong>' . DB_NAME . '</strong> exists.</p>
                <p><em>' . $conn->connect_error . '</em></p>
                <p>Run <code>database.sql</code> in phpMyAdmin to set up the database.</p>
            </div>');
        }
        $conn->set_charset(DB_CHARSET);
    }
    return $conn;
}

// ============================================================
// Helper: Sanitize input
// ============================================================
function sanitize(string $input): string {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// ============================================================
// Helper: Check if user is logged in
// ============================================================
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// ============================================================
// Helper: Require login
// ============================================================
function requireLogin(string $redirect = 'login.php'): void {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/' . $redirect);
        exit;
    }
}

// ============================================================
// Helper: Require specific role
// ============================================================
function requireRole(string|array $roles, string $redirect = 'index.php'): void {
    requireLogin();
    $roles = (array) $roles;
    if (!in_array($_SESSION['role'] ?? '', $roles, true)) {
        header('Location: ' . SITE_URL . '/' . $redirect . '?error=unauthorized');
        exit;
    }
}

// ============================================================
// Helper: Flash messages
// ============================================================
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// ============================================================
// Helper: Is donor eligible? (90-day rule)
// ============================================================
function isDonorEligible(?string $lastDonationDate): bool {
    if (!$lastDonationDate) return true;
    $last = new DateTime($lastDonationDate);
    $now  = new DateTime();
    return $now->diff($last)->days >= DONATION_GAP_DAYS;
}

// ============================================================
// Helper: Blood group compatibility (who can receive from whom)
// ============================================================
function getCompatibleDonors(string $bloodGroup): array {
    $compatibility = [
        'A+'  => ['A+', 'A-', 'O+', 'O-'],
        'A-'  => ['A-', 'O-'],
        'B+'  => ['B+', 'B-', 'O+', 'O-'],
        'B-'  => ['B-', 'O-'],
        'O+'  => ['O+', 'O-'],
        'O-'  => ['O-'],
        'AB+' => ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'],
        'AB-' => ['A-', 'B-', 'O-', 'AB-'],
    ];
    return $compatibility[$bloodGroup] ?? [];
}
