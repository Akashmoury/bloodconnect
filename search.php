<?php
// search.php – Module 2: Blood Search
require_once 'includes/config.php';

$pageTitle  = 'Find Blood';
$activePage = 'search';

$results      = [];
$searched     = false;
$searchBlood  = sanitize($_GET['blood_group'] ?? '');
$searchCity   = sanitize($_GET['city'] ?? '');

if (!empty($searchBlood) || !empty($searchCity)) {
    $searched = true;
    $db = getDB();

    $sql = "SELECT u.full_name, u.phone, u.city, u.state,
                   d.blood_group, d.age, d.gender, d.last_donation_date,
                   d.total_donations, d.is_available, d.emergency_contact,
                   DATEDIFF(CURDATE(), d.last_donation_date) AS days_since_donation
            FROM donors d
            JOIN users u ON d.user_id = u.id
            WHERE u.is_active = 1";

    $params = [];
    $types  = '';

    if (!empty($searchBlood)) {
        // Also include compatible donors
        $compatible = getCompatibleDonors($searchBlood);
        $compatible[] = $searchBlood;
        $compatible = array_unique($compatible);
        $placeholders = implode(',', array_fill(0, count($compatible), '?'));
        $sql .= " AND d.blood_group IN ($placeholders)";
        foreach ($compatible as $bg) {
            $params[] = $bg;
            $types   .= 's';
        }
    }

    if (!empty($searchCity)) {
        $sql   .= " AND (u.city LIKE ? OR u.state LIKE ?)";
        $cityParam = '%' . $searchCity . '%';
        $params[] = $cityParam;
        $params[] = $cityParam;
        $types   .= 'ss';
    }

    $sql .= " ORDER BY d.is_available DESC, days_since_donation DESC";

    $stmt = $db->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

include 'includes/header.php';
?>

<section class="hero hero-inner hero-search">
  <div class="overlay"></div>
  <div class="container hero-content">
    <h1>Find Blood</h1>
    <p>Search compatible donors by blood group and city. Results show 90-day eligibility.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <!-- Search Form -->
    <div class="search-panel card" style="margin-bottom:2.5rem;">
      <form method="GET" class="form search-form-inline">
        <div class="form-group">
          <label for="blood_group">Blood Group Required</label>
          <select id="blood_group" name="blood_group">
            <option value="">Any Group</option>
            <?php foreach(['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg): ?>
              <option value="<?= $bg ?>" <?= $searchBlood===$bg?'selected':'' ?>><?= $bg ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="city">City / State</label>
          <input type="text" id="city" name="city" value="<?= htmlspecialchars($searchCity) ?>" placeholder="e.g., Mumbai" />
        </div>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Search Donors</button>
      </form>
      <?php if (!empty($searchBlood)): ?>
        <p class="hint" style="margin-top:0.75rem;margin-bottom:0;">
          <i class="fa-solid fa-info-circle"></i>
          Also showing compatible blood groups for <strong><?= htmlspecialchars($searchBlood) ?></strong>:
          <?= implode(', ', getCompatibleDonors($searchBlood)) ?>
        </p>
      <?php endif; ?>
    </div>

    <!-- Results -->
    <?php if ($searched): ?>
      <h2><?= count($results) ?> Donor(s) Found</h2>
      <?php if (empty($results)): ?>
        <div class="empty-state card">
          <i class="fa-solid fa-droplet-slash" style="font-size:3rem;color:#d1d5db;margin-bottom:1rem;"></i>
          <p>No donors found matching your criteria. Try expanding your search.</p>
          <a href="contact.php" class="btn btn-primary" style="margin-top:0.75rem;">Contact Us for Emergency Help</a>
        </div>
      <?php else: ?>
        <div class="results-grid">
          <?php foreach ($results as $donor):
            $daysAgo  = $donor['days_since_donation'] ?? null;
            $eligible = ($daysAgo === null) ? true : ($daysAgo >= 90);
            $available = $donor['is_available'];
          ?>
          <article class="card result-card <?= !$available ? 'result-unavailable' : '' ?>">
            <div class="result-header">
              <span class="result-name"><?= htmlspecialchars($donor['full_name']) ?></span>
              <span class="result-blood"><?= htmlspecialchars($donor['blood_group']) ?></span>
            </div>
            <div class="result-meta">
              <div><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($donor['city']) ?><?= $donor['state'] ? ', ' . htmlspecialchars($donor['state']) : '' ?></div>
              <div><i class="fa-solid fa-phone"></i> <?= htmlspecialchars($donor['phone']) ?></div>
              <div><i class="fa-solid fa-person"></i> <?= htmlspecialchars($donor['gender']) ?>, Age <?= $donor['age'] ?></div>
              <?php if ($daysAgo !== null): ?>
                <div><i class="fa-solid fa-calendar"></i> Last donated: <?= $daysAgo ?> days ago</div>
              <?php else: ?>
                <div><i class="fa-solid fa-calendar"></i> Never donated</div>
              <?php endif; ?>
              <div><i class="fa-solid fa-award"></i> Total donations: <?= $donor['total_donations'] ?></div>
              <span class="badge-eligible <?= $eligible ? '' : 'badge-not-eligible' ?>">
                <?= $eligible ? '<i class="fa-solid fa-circle-check"></i> Eligible (90-day rule)' : '<i class="fa-solid fa-circle-xmark"></i> Not yet eligible' ?>
              </span>
              <?php if (!$available): ?>
                <span class="badge-eligible badge-not-eligible" style="margin-left:0.25rem"><i class="fa-solid fa-pause"></i> Unavailable</span>
              <?php endif; ?>
            </div>
            <?php if ($eligible && $available): ?>
              <a href="tel:<?= htmlspecialchars($donor['phone']) ?>" class="btn btn-primary" style="margin-top:0.75rem;width:100%;">
                <i class="fa-solid fa-phone"></i> Contact Donor
              </a>
            <?php endif; ?>
          </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php else: ?>
      <div class="empty-state card" style="text-align:center;padding:3rem;">
        <i class="fa-solid fa-magnifying-glass" style="font-size:3rem;color:#d1d5db;margin-bottom:1rem;"></i>
        <h3>Search for a Blood Donor</h3>
        <p>Enter a blood group and/or city above to find compatible donors near you.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
