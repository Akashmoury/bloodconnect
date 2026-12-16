
<?php
// modules/admin/manage_requests.php

require_once '../../includes/config.php';
requireRole('admin');

$db = getDB();

// ==========================================
// Update Request Status and Blood Inventory
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {

    $id = (int)($_POST['request_id'] ?? 0);
    $status = sanitize($_POST['status'] ?? '');

    $validStatuses = ['Pending', 'Fulfilled', 'Cancelled'];

    if ($id <= 0 || !in_array($status, $validStatuses, true)) {

        setFlash('error', 'Invalid request or status.');
        header('Location: manage_requests.php');
        exit;
    }

    try {

        // Start database transaction
        $db->begin_transaction();

        // Get blood request details
        $stmt = $db->prepare("
            SELECT blood_group, units_required, status
            FROM blood_requests
            WHERE id = ?
            FOR UPDATE
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $request = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if (!$request) {
            throw new Exception('Blood request not found.');
        }

        $oldStatus = $request['status'];
        $bloodGroup = $request['blood_group'];
        $units = (int)$request['units_required'];

        // Prevent reversing an already fulfilled request
        if ($oldStatus === 'Fulfilled' && $status !== 'Fulfilled') {

            throw new Exception(
                'This request is already fulfilled. Please verify before changing its status.'
            );
        }

        // ==========================================
        // Deduct inventory when request is fulfilled
        // ==========================================

        if ($oldStatus !== 'Fulfilled' && $status === 'Fulfilled') {

            // Get available blood units
            $stmt = $db->prepare("
                SELECT units_available
                FROM blood_inventory
                WHERE blood_group = ?
                FOR UPDATE
            ");

            $stmt->bind_param("s", $bloodGroup);
            $stmt->execute();

            $inventory = $stmt->get_result()->fetch_assoc();

            $stmt->close();

            if (!$inventory) {

                throw new Exception(
                    "Inventory record not found for blood group $bloodGroup."
                );
            }

            $availableUnits = (int)$inventory['units_available'];

            // Check available stock
            if ($availableUnits < $units) {

                throw new Exception(
                    "Insufficient blood stock! $bloodGroup available: "
                    . $availableUnits
                    . " units, required: "
                    . $units
                    . " units."
                );
            }

            // Deduct blood units
            $stmt = $db->prepare("
                UPDATE blood_inventory
                SET units_available = units_available - ?
                WHERE blood_group = ?
                AND units_available >= ?
            ");

            $stmt->bind_param(
                "isi",
                $units,
                $bloodGroup,
                $units
            );

            $stmt->execute();

            if ($stmt->affected_rows !== 1) {

                $stmt->close();

                throw new Exception(
                    'Failed to update blood inventory.'
                );
            }

            $stmt->close();
        }

        // ==========================================
        // Update Blood Request Status
        // ==========================================

        $stmt = $db->prepare("
            UPDATE blood_requests
            SET status = ?,
                fulfilled_at = CASE
                    WHEN ? = 'Fulfilled'
                    THEN COALESCE(fulfilled_at, NOW())
                    ELSE fulfilled_at
                END
            WHERE id = ?
        ");

        $stmt->bind_param(
            "ssi",
            $status,
            $status,
            $id
        );

        $stmt->execute();
        $stmt->close();

        // Save both updates together
        $db->commit();

        setFlash(
            'success',
            "Request #$id updated to $status successfully."
        );

    } catch (Throwable $e) {

        // Rollback if anything fails
        $db->rollback();

        setFlash('error', $e->getMessage());
    }

    header('Location: manage_requests.php');
    exit;
}

// ==========================================
// Request Filters
// ==========================================

$urgencyFilter = sanitize($_GET['urgency'] ?? '');
$statusFilter  = sanitize($_GET['status'] ?? '');

$where = "WHERE 1=1";

if ($urgencyFilter) {
    $where .= " AND br.urgency = '" .
        $db->real_escape_string($urgencyFilter) . "'";
}

if ($statusFilter) {
    $where .= " AND br.status = '" .
        $db->real_escape_string($statusFilter) . "'";
}

// ==========================================
// Fetch Blood Requests
// ==========================================

$requests = $db->query("
    SELECT
        br.*,
        u.full_name AS requester_name,
        u.email AS requester_email
    FROM blood_requests br
    JOIN users u ON br.requester_id = u.id
    $where
    ORDER BY
        FIELD(br.urgency, 'Critical', 'Urgent', 'Normal'),
        br.requested_at DESC
")->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Manage Blood Requests';
$activePage = 'admin';

include '../../includes/header.php';
?>

<section class="section" style="padding-top:2rem;">

    <div class="container">

        <!-- Dashboard Header -->

        <div class="dashboard-header">

            <div>
                <h1 class="dash-title">
                    <i class="fa-solid fa-clipboard-list"></i>
                    Blood Requests
                </h1>

                <p class="dash-subtitle">
                    <?= count($requests) ?> request(s). Sorted by urgency.
                </p>
            </div>

            <a href="dashboard.php" class="btn btn-outline-dark">
                <i class="fa-solid fa-arrow-left"></i>
                Dashboard
            </a>

        </div>

        <!-- Filters -->

        <form method="GET"
              class="search-form-inline card"
              style="padding:1rem;margin-bottom:1.5rem;">

            <div class="form-group">

                <label>Urgency</label>

                <select name="urgency">

                    <option value="">All</option>

                    <?php foreach (['Normal', 'Urgent', 'Critical'] as $u): ?>

                        <option value="<?= $u ?>"
                            <?= $urgencyFilter === $u ? 'selected' : '' ?>>

                            <?= $u ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="form-group">

                <label>Status</label>

                <select name="status">

                    <option value="">All</option>

                    <?php foreach (['Pending', 'Fulfilled', 'Cancelled'] as $s): ?>

                        <option value="<?= $s ?>"
                            <?= $statusFilter === $s ? 'selected' : '' ?>>

                            <?= $s ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <button type="submit" class="btn btn-primary">

                <i class="fa-solid fa-filter"></i>
                Filter

            </button>

            <a href="manage_requests.php" class="btn btn-outline-dark">
                Clear
            </a>

        </form>

        <!-- Blood Requests Table -->

        <div class="card" style="overflow-x:auto;padding:1.5rem;">

            <table class="data-table">

                <thead>

                    <tr>
                        <th>#</th>
                        <th>Patient</th>
                        <th>Blood</th>
                        <th>Units</th>
                        <th>Hospital</th>
                        <th>City</th>
                        <th>Phone</th>
                        <th>Urgency</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Update</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (empty($requests)): ?>

                        <tr>
                            <td colspan="11" style="text-align:center;">
                                No blood requests found.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($requests as $req): ?>

                            <tr>

                                <td>
                                    <?= (int)$req['id'] ?>
                                </td>

                                <td>

                                    <strong>
                                        <?= htmlspecialchars($req['patient_name']) ?>
                                    </strong>

                                    <br/>

                                    <small style="color:#9ca3af">

                                        <?= htmlspecialchars($req['requester_name']) ?>

                                    </small>

                                </td>

                                <td>

                                    <span class="result-blood">
                                        <?= htmlspecialchars($req['blood_group']) ?>
                                    </span>

                                </td>

                                <td>
                                    <?= (int)$req['units_required'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($req['hospital_name'] ?? '—') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($req['city']) ?>
                                </td>

                                <td>

                                    <a href="tel:<?= htmlspecialchars($req['contact_phone']) ?>">

                                        <?= htmlspecialchars($req['contact_phone']) ?>

                                    </a>

                                </td>

                                <td>

                                    <span class="urgency-badge urgency-<?= strtolower($req['urgency']) ?>">

                                        <?= htmlspecialchars($req['urgency']) ?>

                                    </span>

                                </td>

                                <td>

                                    <span class="status-badge status-<?= strtolower($req['status']) ?>">

                                        <?= htmlspecialchars($req['status']) ?>

                                    </span>

                                </td>

                                <td>

                                    <?= date('d M Y', strtotime($req['requested_at'])) ?>

                                </td>

                                <td>

                                    <form method="POST"
                                          style="display:flex;gap:0.4rem;align-items:center;">

                                        <input
                                            type="hidden"
                                            name="request_id"
                                            value="<?= (int)$req['id'] ?>"
                                        />

                                        <select
                                            name="status"
                                            style="padding:0.25rem 0.4rem;border-radius:0.4rem;border:1px solid #d1d5db;font-size:0.8rem;"
                                        >

                                            <?php foreach (['Pending', 'Fulfilled', 'Cancelled'] as $s): ?>

                                                <option
                                                    value="<?= $s ?>"
                                                    <?= $req['status'] === $s ? 'selected' : '' ?>
                                                >

                                                    <?= $s ?>

                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                        <button
                                            type="submit"
                                            name="update_status"
                                            class="btn-primary-sm"
                                        >

                                            Save

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>

<?php include '../../includes/footer.php'; ?>
