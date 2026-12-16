<?php
// modules/admin/reports.php – Module 5: Reports & PDF Export (FPDF)
require_once '../../includes/config.php';
requireRole('admin');

$db = getDB();

// PDF Export trigger
if (isset($_GET['export']) && $_GET['export'] === 'pdf') {
    // Check if FPDF is installed
    $fpdfPath = __DIR__ . '/../../vendor/fpdf/fpdf.php';
    if (!file_exists($fpdfPath)) {
        setFlash('danger', 'FPDF library not found. Run: composer require setasign/fpdf in the project root, or download fpdf.php from fpdf.org into vendor/fpdf/.');
        header('Location: reports.php');
        exit;
    }
    require($fpdfPath);

    $type = $_GET['type'] ?? 'donations';

    class BloodConnectPDF extends FPDF {
        function Header() {
            $this->SetFillColor(185, 28, 28);
            $this->SetTextColor(255,255,255);
            $this->SetFont('Arial','B',16);
            $this->Cell(0, 14, 'BloodConnect - Emergency Blood Network', 0, 1, 'C', true);
            $this->SetFont('Arial','',10);
            $this->Cell(0, 8, 'MCA Final Year Capstone Project  |  Generated: ' . date('d M Y H:i'), 0, 1, 'C', true);
            $this->SetTextColor(0,0,0);
            $this->Ln(4);
        }
        function Footer() {
            $this->SetY(-15);
            $this->SetFont('Arial','I',8);
            $this->SetTextColor(128,128,128);
            $this->Cell(0, 10, 'Page '.$this->PageNo().' | BloodConnect © '.date('Y'), 0, 0, 'C');
        }
        function TableHeader(array $headers, array $widths) {
            $this->SetFillColor(239, 68, 68);
            $this->SetTextColor(255,255,255);
            $this->SetFont('Arial','B',9);
            foreach ($headers as $i => $h) {
                $this->Cell($widths[$i], 9, $h, 1, 0, 'C', true);
            }
            $this->Ln();
            $this->SetTextColor(0,0,0);
            $this->SetFillColor(254, 226, 226);
        }
        function TableRow(array $data, array $widths, bool $fill) {
            $this->SetFont('Arial','',8);
            $this->SetFillColor($fill ? 254 : 255, $fill ? 226 : 255, $fill ? 226 : 255);
            foreach ($data as $i => $d) {
                $this->Cell($widths[$i], 8, $d, 1, 0, 'L', $fill);
            }
            $this->Ln();
        }
    }

    $pdf = new BloodConnectPDF('L','mm','A4');
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(true, 20);

    if ($type === 'donations') {
        $rows = $db->query("
            SELECT d.id, u.full_name, d.blood_group, d.units_donated,
                   d.donation_date, d.donation_center, d.city, d.certificate_no
            FROM donations d JOIN donors dn ON d.donor_id=dn.id JOIN users u ON dn.user_id=u.id
            ORDER BY d.donation_date DESC
        ")->fetch_all(MYSQLI_ASSOC);

        $pdf->SetFont('Arial','B',13);
        $pdf->SetTextColor(185,28,28);
        $pdf->Cell(0, 10, 'Donation History Report', 0, 1, 'C');
        $pdf->SetTextColor(0,0,0);
        $pdf->Ln(2);

        $headers = ['ID','Donor Name','Blood','Units','Date','Center','City','Certificate'];
        $widths  = [12, 45, 14, 14, 28, 50, 35, 38];
        $pdf->TableHeader($headers, $widths);
        foreach ($rows as $i => $row) {
            $pdf->TableRow([
                $row['id'], $row['full_name'], $row['blood_group'],
                $row['units_donated'], $row['donation_date'],
                $row['donation_center'] ?? '-', $row['city'] ?? '-',
                $row['certificate_no'] ?? 'N/A'
            ], $widths, $i % 2 === 0);
        }

    } elseif ($type === 'requests') {
        $rows = $db->query("
            SELECT br.id, br.patient_name, br.blood_group, br.units_required,
                   br.hospital_name, br.city, br.urgency, br.status, br.contact_phone,
                   DATE_FORMAT(br.requested_at,'%d %b %Y') as req_date
            FROM blood_requests br ORDER BY br.requested_at DESC
        ")->fetch_all(MYSQLI_ASSOC);

        $pdf->SetFont('Arial','B',13);
        $pdf->SetTextColor(185,28,28);
        $pdf->Cell(0, 10, 'Blood Requests Report', 0, 1, 'C');
        $pdf->SetTextColor(0,0,0);
        $pdf->Ln(2);

        $headers = ['ID','Patient','Blood','Units','Hospital','City','Urgency','Status','Phone','Date'];
        $widths  = [10,38,14,12,50,30,18,18,30,22];
        $pdf->TableHeader($headers, $widths);
        foreach ($rows as $i => $row) {
            $pdf->TableRow([
                $row['id'], $row['patient_name'], $row['blood_group'],
                $row['units_required'], $row['hospital_name'] ?? '-',
                $row['city'], $row['urgency'], $row['status'],
                $row['contact_phone'], $row['req_date']
            ], $widths, $i % 2 === 0);
        }

    } elseif ($type === 'inventory') {
        $rows = $db->query("SELECT * FROM blood_inventory ORDER BY blood_group")->fetch_all(MYSQLI_ASSOC);

        $pdf->SetFont('Arial','B',13);
        $pdf->SetTextColor(185,28,28);
        $pdf->Cell(0, 10, 'Blood Inventory Report', 0, 1, 'C');
        $pdf->SetTextColor(0,0,0);
        $pdf->Ln(2);

        $headers = ['Blood Group','Units Available','Units Reserved','Net Available','Stock Level','Last Updated'];
        $widths  = [35, 40, 40, 40, 40, 55];
        $pdf->TableHeader($headers, $widths);
        foreach ($rows as $i => $row) {
            $net   = $row['units_available'] - $row['units_reserved'];
            $level = $row['units_available'] >= 30 ? 'Sufficient' : ($row['units_available'] >= 15 ? 'Moderate' : 'LOW - Reorder');
            $pdf->TableRow([
                $row['blood_group'], $row['units_available'],
                $row['units_reserved'], $net, $level,
                date('d M Y H:i', strtotime($row['last_updated']))
            ], $widths, $i % 2 === 0);
        }
    }

    $filename = 'BloodConnect_' . ucfirst($type) . '_Report_' . date('Ymd') . '.pdf';
    $pdf->Output('D', $filename);
    exit;
}

// ---- HTML View ----
// Stats for charts
$donationsByMonth = $db->query("
    SELECT DATE_FORMAT(donation_date,'%b %Y') as month, COUNT(*) as cnt
    FROM donations GROUP BY YEAR(donation_date), MONTH(donation_date)
    ORDER BY donation_date DESC LIMIT 6
")->fetch_all(MYSQLI_ASSOC);

$bloodGroupDist = $db->query("
    SELECT blood_group, COUNT(*) as cnt FROM donors GROUP BY blood_group
")->fetch_all(MYSQLI_ASSOC);

$requestStatus = $db->query("
    SELECT status, COUNT(*) as cnt FROM blood_requests GROUP BY status
")->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Reports & Analytics';
$activePage = 'admin';
include '../../includes/header.php';
?>

<section class="section" style="padding-top:2rem;">
  <div class="container">
    <div class="dashboard-header">
      <div>
        <h1 class="dash-title"><i class="fa-solid fa-chart-bar"></i> Reports & Analytics</h1>
        <p class="dash-subtitle">Visual analytics powered by Chart.js. Export full reports as PDF via FPDF.</p>
      </div>
      <div class="dash-actions">
        <a href="?export=pdf&type=requests" class="btn btn-primary"><i class="fa-solid fa-file-pdf"></i> Export Requests PDF</a>
        <a href="?export=pdf&type=inventory" class="btn btn-primary" style="background:linear-gradient(135deg,#f59e0b,#d97706)"><i class="fa-solid fa-file-pdf"></i> Export Inventory PDF</a>
        <a href="?export=pdf&type=donations" class="btn btn-primary" style="background:linear-gradient(135deg,#16a34a,#15803d)"><i class="fa-solid fa-file-pdf"></i> Export Donations PDF</a>
      </div>
    </div>

    <div class="grid-3" style="gap:1.5rem;margin-bottom:2rem;">
      <div class="card" style="padding:1.5rem;">
        <h3><i class="fa-solid fa-chart-line" style="color:#ef4444"></i> Donations Over Time</h3>
        <canvas id="donationTrend" style="max-height:240px;margin-top:1rem;"></canvas>
      </div>
      <div class="card" style="padding:1.5rem;">
        <h3><i class="fa-solid fa-chart-pie" style="color:#ef4444"></i> Donors by Blood Group</h3>
        <canvas id="bloodDist" style="max-height:240px;margin-top:1rem;"></canvas>
      </div>
      <div class="card" style="padding:1.5rem;">
        <h3><i class="fa-solid fa-chart-donut" style="color:#ef4444"></i> Request Status</h3>
        <canvas id="requestStatus" style="max-height:240px;margin-top:1rem;"></canvas>
      </div>
    </div>

    <!-- PDF Export Info -->
    <div class="card" style="padding:2rem;">
      <h3 style="margin-bottom:1rem;"><i class="fa-solid fa-file-pdf" style="color:#dc2626"></i> PDF Report Export (FPDF)</h3>
      <p>Click any export button above to download a formatted PDF report. PDFs are generated server-side using the <strong>FPDF</strong> library.</p>
      <div class="grid-3" style="gap:1rem;margin-top:1.5rem;">
        <div class="card" style="text-align:center;padding:1.25rem;">
          <i class="fa-solid fa-file-medical" style="font-size:2rem;color:#dc2626;margin-bottom:0.5rem;"></i>
          <h4>Requests Report</h4>
          <p style="font-size:0.85rem;">All blood requests with urgency, status, patient info, and hospital details.</p>
          <a href="?export=pdf&type=requests" class="btn btn-primary" style="margin-top:0.5rem;width:100%">Download PDF</a>
        </div>
        <div class="card" style="text-align:center;padding:1.25rem;">
          <i class="fa-solid fa-warehouse" style="font-size:2rem;color:#d97706;margin-bottom:0.5rem;"></i>
          <h4>Inventory Report</h4>
          <p style="font-size:0.85rem;">Complete blood bank inventory with stock levels and reorder recommendations.</p>
          <a href="?export=pdf&type=inventory" class="btn btn-primary" style="margin-top:0.5rem;width:100%;background:linear-gradient(135deg,#f59e0b,#d97706)">Download PDF</a>
        </div>
        <div class="card" style="text-align:center;padding:1.25rem;">
          <i class="fa-solid fa-droplet" style="font-size:2rem;color:#16a34a;margin-bottom:0.5rem;"></i>
          <h4>Donations Report</h4>
          <p style="font-size:0.85rem;">All recorded donations with donor info, dates, centers, and certificates.</p>
          <a href="?export=pdf&type=donations" class="btn btn-primary" style="margin-top:0.5rem;width:100%;background:linear-gradient(135deg,#16a34a,#15803d)">Download PDF</a>
        </div>
      </div>
      <div class="alert-inline alert-info" style="margin-top:1.5rem;">
        <i class="fa-solid fa-circle-info"></i>
        <strong>Setup Required:</strong> Install FPDF by running <code>composer require setasign/fpdf</code> in the project root, or manually download <code>fpdf.php</code> from <a href="http://www.fpdf.org" target="_blank">fpdf.org</a> and place it at <code>vendor/fpdf/fpdf.php</code>.
      </div>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('donationTrend'), {
  type: 'line',
  data: {
    labels: <?= json_encode(array_reverse(array_column($donationsByMonth, 'month'))) ?>,
    datasets:[{ label:'Donations', data: <?= json_encode(array_reverse(array_column($donationsByMonth, 'cnt'))) ?>,
      borderColor:'#ef4444', backgroundColor:'rgba(239,68,68,0.1)', fill:true, tension:0.4, pointRadius:5 }]
  },
  options:{ responsive:true, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}} }
});

new Chart(document.getElementById('bloodDist'), {
  type:'pie',
  data:{
    labels: <?= json_encode(array_column($bloodGroupDist,'blood_group')) ?>,
    datasets:[{ data: <?= json_encode(array_column($bloodGroupDist,'cnt')) ?>,
      backgroundColor:['#ef4444','#f87171','#dc2626','#fca5a5','#b91c1c','#fecaca','#991b1b','#7f1d1d'] }]
  },
  options:{ responsive:true, plugins:{legend:{position:'right'}} }
});

new Chart(document.getElementById('requestStatus'), {
  type:'doughnut',
  data:{
    labels: <?= json_encode(array_column($requestStatus,'status')) ?>,
    datasets:[{ data: <?= json_encode(array_column($requestStatus,'cnt')) ?>,
      backgroundColor:['#f59e0b','#16a34a','#6b7280'] }]
  },
  options:{ responsive:true, plugins:{legend:{position:'bottom'}} }
});
</script>

<?php include '../../includes/footer.php'; ?>
