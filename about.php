
<?php
// about.php
require_once 'includes/config.php';

$pageTitle  = 'About BloodConnect';
$activePage = 'about';

include 'includes/header.php';
?>

<!-- HERO SECTION -->
<section class="hero hero-inner hero-about">
  <div class="overlay"></div>
  <div class="container hero-content">
    <h1>About BloodConnect</h1>
    <p>Connecting Blood Donors with Patients. Every Drop Counts, Every Life Matters.</p>
  </div>
</section>

<!-- PROJECT OVERVIEW -->
<section class="section">
  <div class="container grid-2">
    <div>
      <h2>Project Overview</h2>

      <p>
        BloodConnect – Emergency Blood Network is a web-based
        Blood Donation Management System developed as an MCA
        Final Year Project.
      </p>

      <p>
        The project aims to simplify blood donation management
        by connecting voluntary blood donors with patients who
        require blood during medical emergencies.
      </p>

      <p>
        The platform provides donor registration, patient
        registration, blood group searching, blood request
        management, inventory tracking, notifications and
        report generation.
      </p>

      <p>
        BloodConnect is developed using Core PHP, MySQL,
        HTML, CSS and JavaScript, with XAMPP as the local
        development environment.
      </p>
    </div>

    <div>
      <img
        src="https://images.stockcake.com/public/6/7/a/67a6793b-9dda-48af-8338-f7bc2f0f9d90_large/sterile-hospital-hallway-stockcake.jpg"
        alt="Hospital corridor"
        class="responsive-img rounded"
      />
    </div>
  </div>
</section>

<!-- IMPORTANCE OF BLOOD DONATION -->
<section class="section section-muted">
  <div class="container grid-2">

    <div>
      <img
        src="https://images.unsplash.com/photo-1615461066841-6116e61058f4?auto=format&fit=crop&w=900&q=80"
        alt="Blood donation"
        class="responsive-img rounded"
      />
    </div>

    <div>
      <h2>Importance of Blood Donation</h2>

      <p>
        Blood donation is an important part of healthcare.
        Donated blood is required for patients undergoing
        surgeries, accident treatment, cancer treatment
        and other medical procedures.
      </p>

      <p>
        Voluntary blood donation helps maintain blood
        availability and supports patients during emergencies.
      </p>

      <ul>
        <li>Helps patients during medical emergencies.</li>
        <li>Supports surgeries and critical medical treatments.</li>
        <li>Promotes voluntary blood donation.</li>
        <li>Creates awareness about the importance of donating blood.</li>
      </ul>
    </div>

  </div>
</section>

<!-- MISSION AND VISION -->
<section class="section">
  <div class="container grid-3">

    <div class="card">
      <i class="fa-solid fa-bullseye card-icon"></i>
      <h2>Our Mission</h2>
      <p>
        To make blood donation information accessible and
        simplify the process of connecting eligible donors
        with patients who need blood.
      </p>
    </div>

    <div class="card">
      <i class="fa-solid fa-eye card-icon"></i>
      <h2>Our Vision</h2>
      <p>
        To build a connected community that encourages
        voluntary blood donation and improves coordination
        between donors and patients.
      </p>
    </div>

    <div class="card">
      <i class="fa-solid fa-heart-pulse card-icon"></i>
      <h2>Our Commitment</h2>
      <p>
        To provide a simple and organized digital platform
        for managing blood donors, requests and inventory
        information.
      </p>
    </div>

  </div>
</section>

<!-- HOW IT WORKS -->
<section class="section section-muted">
  <div class="container">

    <h2 class="section-title">How BloodConnect Works</h2>

    <div class="grid-4">

      <div class="card">
        <i class="fa-solid fa-user-plus card-icon"></i>
        <h3>1. Register</h3>
        <p>
          Donors and patients can create their accounts
          on the BloodConnect platform.
        </p>
      </div>

      <div class="card">
        <i class="fa-solid fa-magnifying-glass card-icon"></i>
        <h3>2. Search Blood</h3>
        <p>
          Search for donors using blood group and
          available search filters.
        </p>
      </div>

      <div class="card">
        <i class="fa-solid fa-file-medical card-icon"></i>
        <h3>3. Submit Request</h3>
        <p>
          Patients can submit blood requests with
          required details and urgency information.
        </p>
      </div>

      <div class="card">
        <i class="fa-solid fa-bell card-icon"></i>
        <h3>4. Manage Requests</h3>
        <p>
          Relevant users and administrators can
          monitor requests and notifications.
        </p>
      </div>

    </div>
  </div>
</section>

<!-- KEY FEATURES -->
<section class="section">
  <div class="container">

    <h2 class="section-title">Key Features</h2>

    <div class="grid-3">

      <div class="card">
        <i class="fa-solid fa-users card-icon"></i>
        <h3>Donor Management</h3>
        <p>
          Donor registration, profile management,
          availability and donation history.
        </p>
      </div>

      <div class="card">
        <i class="fa-solid fa-hospital-user card-icon"></i>
        <h3>Patient Management</h3>
        <p>
          Patient registration, account management
          and blood request submission.
        </p>
      </div>

      <div class="card">
        <i class="fa-solid fa-droplet card-icon"></i>
        <h3>Blood Group Search</h3>
        <p>
          Search for donors according to blood group
          and city.
        </p>
      </div>

      <div class="card">
        <i class="fa-solid fa-clipboard-list card-icon"></i>
        <h3>Blood Request Management</h3>
        <p>
          Manage patient requests, urgency levels
          and request status.
        </p>
      </div>

      <div class="card">
        <i class="fa-solid fa-warehouse card-icon"></i>
        <h3>Blood Inventory</h3>
        <p>
          Monitor available and reserved blood units
          and identify low-stock groups.
        </p>
      </div>

      <div class="card">
        <i class="fa-solid fa-bell card-icon"></i>
        <h3>Notification System</h3>
        <p>
          Display notifications and unread notification
          counts for logged-in users.
        </p>
      </div>

      <div class="card">
        <i class="fa-solid fa-chart-line card-icon"></i>
        <h3>Analytics Dashboard</h3>
        <p>
          Display donation, inventory and request
          information through dashboard analytics.
        </p>
      </div>

      <div class="card">
        <i class="fa-solid fa-file-pdf card-icon"></i>
        <h3>PDF Reports</h3>
        <p>
          Generate PDF reports for donations,
          blood inventory and blood requests.
        </p>
      </div>

      <div class="card">
        <i class="fa-solid fa-shield-halved card-icon"></i>
        <h3>Role-Based Access</h3>
        <p>
          Separate access and dashboards for
          administrators, donors and patients.
        </p>
      </div>

    </div>
  </div>
</section>

<!-- BLOOD GROUP INFORMATION -->
<section class="section section-muted">
  <div class="container">

    <h2 class="section-title">Blood Groups Information</h2>

    <p style="text-align:center;max-width:750px;margin:0 auto 2rem;">
      Human blood is commonly classified into eight major
      ABO and Rh blood groups.
    </p>

    <div class="grid-4 blood-groups-grid">

      <?php
      $bloodGroups = [
        'A+', 'A-', 'B+', 'B-',
        'AB+', 'AB-', 'O+', 'O-'
      ];

      foreach ($bloodGroups as $group):
      ?>

        <div class="card" style="text-align:center;">
          <i class="fa-solid fa-droplet"
             style="font-size:2rem;color:#dc2626;"></i>

          <h2 style="color:#b91c1c;">
            <?= htmlspecialchars($group) ?>
          </h2>

          <p>Blood Group</p>
        </div>

      <?php endforeach; ?>

    </div>

    <p style="text-align:center;margin-top:1.5rem;">
      <strong>Note:</strong> Blood compatibility must always
      be confirmed by qualified medical professionals
      and appropriate testing before transfusion.
    </p>

  </div>
</section>

<!-- DONOR ELIGIBILITY AND SAFETY -->
<section class="section">
  <div class="container grid-2">

    <div>
      <h2>Donor Eligibility and Safety</h2>

      <p>
        Blood donation should always be performed under
        appropriate medical supervision.
      </p>

      <ul>
        <li>Donors should meet the applicable medical eligibility criteria.</li>
        <li>Health screening should be completed before donation.</li>
        <li>Blood donation should be conducted at an authorized facility.</li>
        <li>Donation frequency should follow medical guidelines.</li>
        <li>Donors should follow the advice of healthcare professionals.</li>
      </ul>

      <p>
        BloodConnect provides information management
        functionality. Final donor eligibility and blood
        compatibility decisions must be made by qualified
        medical professionals.
      </p>
    </div>

    <div>
      <img
        src="https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=900&q=80"
        alt="Medical blood donation"
        class="responsive-img rounded"
      />
    </div>

  </div>
</section>



<!-- JOIN OUR COMMUNITY -->
<section class="section cta-section">
  <div class="container cta-container">

    <div>
      <h2>Be a Part of BloodConnect</h2>

      <p>
        Join our platform and support the mission
        of promoting voluntary blood donation.
        Every contribution can make a difference.
      </p>
    </div>

    <div class="cta-actions">
      <a href="<?= SITE_URL ?>/register.php"
         class="btn btn-primary">
        <i class="fa-solid fa-user-plus"></i>
        Register as Donor
      </a>

      <a href="<?= SITE_URL ?>/patient_register.php"
         class="btn btn-outline">
        <i class="fa-solid fa-hospital-user"></i>
        Register as Patient
      </a>
    </div>

  </div>
</section>

<!-- CUSTOM CSS -->
<style>
.arch-diagram {
  display:flex;
  flex-direction:column;
  gap:0.5rem;
  align-items:center;
}

.arch-layer {
  width:100%;
  max-width:680px;
  border-radius:0.9rem;
  padding:1rem 1.5rem;
  background:#fee2e2;
  border:2px solid #fecaca;
}

.arch-layer-mid {
  background:#dbeafe;
  border-color:#bfdbfe;
}

.arch-layer-db {
  background:#dcfce7;
  border-color:#bbf7d0;
}

.arch-label {
  font-weight:700;
  font-size:0.95rem;
  margin-bottom:0.5rem;
  color:#1f2933;
}

.arch-items {
  display:flex;
  flex-wrap:wrap;
  gap:0.4rem;
}

.arch-item {
  background:#fff;
  border-radius:999px;
  padding:0.2rem 0.7rem;
  font-size:0.8rem;
  font-weight:600;
  border:1px solid rgba(0,0,0,0.08);
}

.arch-arrow {
  font-size:1.25rem;
  color:#9ca3af;
  font-weight:600;
  text-align:center;
}

.blood-groups-grid .card {
  transition:transform 0.2s ease;
}

.blood-groups-grid .card:hover {
  transform:translateY(-5px);
}

@media(max-width:768px) {
  .arch-layer {
    padding:1rem;
  }

  .cta-actions {
    display:flex;
    flex-direction:column;
    gap:0.75rem;
  }
}
</style>

<?php include 'includes/footer.php'; ?>
