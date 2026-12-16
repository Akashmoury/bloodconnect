<?php
// index.php – BloodConnect Homepage
require_once 'includes/config.php';

$pageTitle  = 'BloodConnect – Emergency Blood Network';
$activePage = 'home';

// Fetch live stats from DB
$db = getDB();
$donorCount    = $db->query("SELECT COUNT(*) FROM donors WHERE is_available=1")->fetch_row()[0];
$requestCount  = $db->query("SELECT COUNT(*) FROM blood_requests WHERE status='Fulfilled'")->fetch_row()[0];
$inventoryRows = $db->query("SELECT blood_group, units_available FROM blood_inventory ORDER BY blood_group");
$inventory     = [];
while ($row = $inventoryRows->fetch_assoc()) {
    $inventory[] = $row;
}

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero hero-home">
  <div class="overlay"></div>
  <div class="container hero-content">
    <h1>Save Lives with BloodConnect</h1>
    <p>A fast and reliable emergency blood network that connects donors, hospitals, and patients in critical need.</p>
    <div class="hero-actions">
      <a href="register.php" class="btn btn-primary"><i class="fa-solid fa-user-plus"></i> Register as Donor</a>
      <a href="patient_register.php" class="btn btn-primary"><i class="fa-solid fa-user-plus"></i> Register as Patient</a>
      <a href="search.php" class="btn btn-outline"><i class="fa-solid fa-magnifying-glass"></i> Find Blood</a>
    </div>
  </div>
</section>

<!-- Live Blood Inventory Banner -->
<section class="inventory-bar">
  <div class="container">
    <span class="inv-label"><i class="fa-solid fa-droplet"></i> Live Inventory:</span>
    <?php foreach($inventory as $inv): ?>
      <div class="inv-item <?= $inv['units_available'] < 10 ? 'inv-low' : '' ?>">
        <span class="inv-group"><?= $inv['blood_group'] ?></span>
        <span class="inv-units"><?= $inv['units_available'] ?> units</span>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- About Section -->
<section class="section" id="about">
  <div class="container grid-2">
    <div>
      <h2>About BloodConnect</h2>
      <p>BloodConnect is a community-driven emergency blood network that bridges the gap between voluntary donors and patients during life-threatening situations. Built with PHP, MySQL, and a modern frontend, it offers real-time donor search, eligibility tracking, and role-based dashboards.</p>
      <p>This platform serves donors, patients, hospital staff, and administrators — each with a tailored, secure workflow.</p>
      
    </div>
    <div class="image-stack">
      <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=80" alt="Doctor with patient" />
      <img src="https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=900&q=80" alt="Blood donation" class="image-stack-small" />
    </div>
  </div>
</section>

<!-- Why Donate -->
<section class="section section-muted">
  <div class="container">
    <h2 class="section-title">Why Blood Donation is Important</h2>
    <div class="grid-3">
      <div class="card">
        <i class="fa-solid fa-heart-pulse card-icon"></i>
        <h3>Saves Lives Every Day</h3>
        <p>One unit of blood can save up to three lives. Regular donations ensure hospitals never run out in emergencies.</p>
      </div>
      <div class="card">
        <i class="fa-solid fa-hospital card-icon"></i>
        <h3>Supports Critical Care</h3>
        <p>Blood is vital for surgeries, cancer treatments, childbirth, and trauma care after major accidents.</p>
      </div>
      <div class="card">
        <i class="fa-solid fa-people-group card-icon"></i>
        <h3>Builds a Strong Community</h3>
        <p>A network of voluntary donors makes the healthcare system more resilient and community-focused.</p>
      </div>
    </div>
  </div>
</section>

<!-- Stats (Live from DB) -->
<section class="section">
  <div class="container">
    <h2 class="section-title">Live Impact & Statistics</h2>
    <div class="grid-4 stats-grid">
      <div class="card stat-card">
        <h3><?= $donorCount ?>+</h3>
        <p>Active Donors</p>
      </div>
      <div class="card stat-card">
        <h3><?= $requestCount ?></h3>
        <p>Requests Fulfilled</p>
      </div>
      <div class="card stat-card">
        <h3>8</h3>
        <p>Blood Groups Tracked</p>
      </div>
      <div class="card stat-card">
        <h3>24×7</h3>
        <p>Emergency Availability</p>
      </div>
    </div>
  </div>
</section>

<!-- Modules Overview -->
<section class="section section-muted">
  <div class="container">
    <h2 class="section-title">System Modules</h2>
    <div class="grid-3">
      <div class="card">
        <i class="fa-solid fa-user-nurse card-icon"></i>
        <h3>Module 1 – Donor Management</h3>
        <p>Donor registration, eligibility (90-day rule), profile management, and donation history tracking.</p>
        <a href="register.php" class="btn btn-primary" style="margin-top:1rem">Register Now</a>
      </div>
      <div class="card">
        <i class="fa-solid fa-magnifying-glass-location card-icon"></i>
        <h3>Module 2 – Blood Search</h3>
        <p>Filter donors by blood group and city. View compatible donors with real-time eligibility status.</p>
        <a href="search.php" class="btn btn-primary" style="margin-top:1rem">Search Donors</a>
      </div>
      <div class="card">
        <i class="fa-solid fa-clipboard-list card-icon"></i>
        <h3>Module 3 – Blood Requests</h3>
        <p>Patients and hospitals can submit blood requests with urgency levels and track their status.</p>
        <a href="<?= isLoggedIn() ? 'modules/patient/request.php' : 'login.php' ?>" class="btn btn-primary" style="margin-top:1rem">Request Blood</a>
      </div>
      <div class="card">
        <i class="fa-solid fa-warehouse card-icon"></i>
        <h3>Module 4 – Blood Inventory</h3>
        <p>Admin-managed blood bank inventory with live unit counts, low-stock alerts, and analytics.</p>
        <a href="inventory.php" class="btn btn-primary" style="margin-top:1rem">View Inventory</a>
      </div>
      <div class="card">
        <i class="fa-solid fa-chart-bar card-icon"></i>
        <h3>Module 5 – Reports & Analytics</h3>
        <p>Dashboard with Chart.js visualizations. Export PDF reports using FPDF for donations and requests.</p>
        <a href="<?= isLoggedIn() && $_SESSION['role']==='admin' ? 'modules/admin/reports.php' : 'login.php' ?>" class="btn btn-primary" style="margin-top:1rem">View Reports</a>
      </div>
      <div class="card">
        <i class="fa-solid fa-shield-halved card-icon"></i>
        <h3>Module 6 – Admin Control Panel</h3>
        <p>Role-based admin panel for managing users, donors, requests, inventory, and notifications.</p>
        <a href="<?= isLoggedIn() && $_SESSION['role']==='admin' ? 'modules/admin/dashboard.php' : 'login.php' ?>" class="btn btn-primary" style="margin-top:1rem">Admin Panel</a>
      </div>
    </div>
  </div>
</section>

<!-- Gallery -->
<section class="section">
  <div class="container">
    <h2 class="section-title">Gallery</h2>
    <div class="gallery-grid">
      <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=900&q=80" alt="Blood donation camp" />
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQf24P-Mu6fydk8DtAx_lH7sMPeSEmAPUtyFQ&s" alt="Donor giving blood" />
      <img src="https://images.stockcake.com/public/6/7/a/67a6793b-9dda-48af-8338-f7bc2f0f9d90_large/sterile-hospital-hallway-stockcake.jpg" alt="Hospital corridor"/>
      <img src="https://images.unsplash.com/photo-1631815588090-d4bfec5b1ccb?auto=format&fit=crop&w=900&q=80" alt="Medical team" />
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section cta-section">
  <div class="container cta-container">
    <div>
      <h2>Ready to be a Lifesaver?</h2>
      <p>Join BloodConnect as a voluntary donor or use our platform to find compatible blood in seconds.</p>
    </div>
    <div class="cta-actions">
      <a href="register.php" class="btn btn-primary">Register Donor</a>
      <a href="patient_register.php" class="btn btn-primary">Register Patient</a>
      <a href="search.php" class="btn btn-outline">Find Blood</a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
