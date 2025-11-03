<?php
// reports.php - Halaman Laporan
require_once __DIR__ . '/auth.php';
requireLogin();

$pageTitle = 'Laporan & Statistik';
$pageIcon = 'fas fa-chart-bar text-primary';
$pageSubtitle = 'Analisis dan statistik sistem surat inspeksi';
$pageActions = '
  <a href="index.php" class="btn btn-primary shadow-sm rounded-pill px-3 py-2">
    <i class="fas fa-plus me-1"></i> Buat Surat Baru
  </a>
';

// Ambil statistik
$stats = [];

// Total surat
$stmt = $pdo->query("SELECT COUNT(*) as total FROM inspeksi");
$stats['total'] = $stmt->fetchColumn();

// Surat layak
$stmt = $pdo->query("SELECT COUNT(*) as layak FROM inspeksi WHERE hasil_final = 'LAYAK'");
$stats['layak'] = $stmt->fetchColumn();

// Surat tidak layak
$stmt = $pdo->query("SELECT COUNT(*) as tidak_layak FROM inspeksi WHERE hasil_final = 'TIDAK LAYAK'");
$stats['tidak_layak'] = $stmt->fetchColumn();

// Surat hari ini
$stmt = $pdo->query("SELECT COUNT(*) as hari_ini FROM inspeksi WHERE DATE(dibuat_pada) = CURDATE()");
$stats['hari_ini'] = $stmt->fetchColumn();

// Surat bulan ini
$stmt = $pdo->query("SELECT COUNT(*) as bulan_ini FROM inspeksi WHERE MONTH(dibuat_pada) = MONTH(CURDATE()) AND YEAR(dibuat_pada) = YEAR(CURDATE())");
$stats['bulan_ini'] = $stmt->fetchColumn();

// Surat kadaluarsa
$stmt = $pdo->query("SELECT COUNT(*) as kadaluarsa FROM inspeksi WHERE berlaku_selesai < CURDATE()");
$stats['kadaluarsa'] = $stmt->fetchColumn();

// Data per bulan (6 bulan terakhir)
$stmt = $pdo->query("
    SELECT 
        DATE_FORMAT(dibuat_pada, '%Y-%m') as bulan,
        COUNT(*) as jumlah
    FROM inspeksi 
    WHERE dibuat_pada >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(dibuat_pada, '%Y-%m')
    ORDER BY bulan DESC
");
$dataPerBulan = $stmt->fetchAll();

// Data per area kerja
$stmt = $pdo->query("
    SELECT 
        area_kerja,
        COUNT(*) as jumlah
    FROM inspeksi 
    GROUP BY area_kerja
    ORDER BY jumlah DESC
    LIMIT 10
");
$dataPerArea = $stmt->fetchAll();

include 'includes/header.php';
?>

<style>
/* === TEMA PROFESSIONAL MODERN === */
body {
  background: #f8fafc;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  color: #1e293b;
}

/* Card umum */
.card {
  border: none;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.85);
  backdrop-filter: blur(12px);
  box-shadow: 0 4px 25px rgba(0, 0, 0, 0.06);
  position: relative;
  overflow: hidden;
  transition: all 0.35s ease;
}

.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
}

/* Header tiap card */
.card-header {
  background: linear-gradient(90deg, #e0f2fe, #e2e8f0);
  border-bottom: 1px solid #e5e7eb;
  border-top-left-radius: 18px;
  border-top-right-radius: 18px;
  padding: 1rem 1.5rem;
  font-weight: 600;
  color: #1e3a8a;
  position: relative;
  z-index: 1;
}

/* Ikon dekoratif background */
.card::before {
  content: "";
  position: absolute;
  top: -40px;
  right: -40px;
  width: 120px;
  height: 120px;
  background: radial-gradient(circle at center, rgba(59,130,246,0.15) 0%, transparent 70%);
  border-radius: 50%;
  z-index: 0;
  transition: 0.3s ease;
}

.card:hover::before {
  transform: scale(1.15);
  opacity: 0.9;
}

/* Tabel */
.table {
  border-radius: 10px;
  overflow: hidden;
  background: #ffffff;
}

.table thead {
  background: #f1f5f9;
  font-weight: 600;
  color: #1e293b;
}

.table tbody tr:nth-child(even) {
  background-color: #f9fafb;
}

.table tbody tr:hover {
  background-color: #f1f5f9;
}

/* Progress bar */
.progress {
  height: 10px;
  background-color: #e2e8f0;
  border-radius: 50px;
}

.progress-bar {
  border-radius: 50px;
  transition: width 0.6s ease;
}

/* Statistik card */
.stat-card {
  color: #fff;
  border-radius: 18px;
  border: none;
  box-shadow: 0 5px 20px rgba(0,0,0,0.08);
  background-size: 200% 200%;
  transition: all 0.3s ease;
}

.stat-card:hover {
  background-position: left;
  transform: translateY(-3px);
}

/* Gradient warna */
.gradient-blue { background: linear-gradient(135deg, #2563eb, #3b82f6, #93c5fd); }
.gradient-green { background: linear-gradient(135deg, #059669, #10b981, #6ee7b7); }
.gradient-red { background: linear-gradient(135deg, #b91c1c, #ef4444, #fca5a5); }
.gradient-yellow { background: linear-gradient(135deg, #f59e0b, #fbbf24, #fde68a); }
.gradient-gray { background: linear-gradient(135deg, #4b5563, #9ca3af, #d1d5db); }

/* List ringkasan */
.list-unstyled li {
  font-size: 15px;
  padding: 5px 0;
  color: #334155;
}

.section-title {
  font-weight: 600;
  color: #1f2937;
  margin-bottom: 1rem;
}

/* Efek hover ringan di tabel */
.table-hover tbody tr:hover td {
  background-color: #e8f0fe !important;
}
</style>

<!-- Statistik Utama -->
<div class="row mb-5 mt-4">
  <?php
  $cards = [
    ['Total Surat', $stats['total'], 'fa-file-alt', 'gradient-blue'],
    ['Layak', $stats['layak'], 'fa-check-circle', 'gradient-green'],
    ['Tidak Layak', $stats['tidak_layak'], 'fa-times-circle', 'gradient-red'],
    ['Hari Ini', $stats['hari_ini'], 'fa-calendar-day', 'gradient-blue'],
    ['Bulan Ini', $stats['bulan_ini'], 'fa-calendar-alt', 'gradient-yellow'],
    ['Kadaluarsa', $stats['kadaluarsa'], 'fa-exclamation-triangle', 'gradient-gray']
  ];
  foreach ($cards as $c): ?>
    <div class="col-md-4 col-lg-2 mb-4">
      <div class="card stat-card <?= $c[3] ?>">
        <div class="card-body py-4 px-3">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h3 class="fw-bold mb-1"><?= $c[1] ?></h3>
              <p class="mb-0 small"><?= $c[0] ?></p>
            </div>
            <i class="fas <?= $c[2] ?> fa-2x opacity-75"></i>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<!-- Grafik dan Tabel -->
<div class="row">
  <!-- Grafik Per Bulan -->
  <div class="col-lg-6 mb-4">
    <div class="card shadow-sm border-0">
      <div class="card-header bg-light">
        <h5 class="mb-0 fw-semibold text-primary">
          <i class="fas fa-chart-line me-2"></i>Surat per Bulan (6 Bulan Terakhir)
        </h5>
      </div>
      <div class="card-body">
        <?php if (empty($dataPerBulan)): ?>
          <div class="text-center py-4 text-muted">
            <i class="fas fa-chart-line fa-3x mb-3"></i><br>Belum ada data
          </div>
        <?php else: ?>
          <table class="table align-middle table-hover mb-0">
            <thead>
              <tr>
                <th>Bulan</th>
                <th>Jumlah</th>
                <th>Progress</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $maxJumlah = max(array_column($dataPerBulan, 'jumlah'));
              foreach ($dataPerBulan as $data): 
                $percentage = $maxJumlah > 0 ? ($data['jumlah'] / $maxJumlah) * 100 : 0;
              ?>
                <tr>
                  <td><?= date('M Y', strtotime($data['bulan'].'-01')) ?></td>
                  <td><strong><?= $data['jumlah'] ?></strong></td>
                  <td>
                    <div class="progress">
                      <div class="progress-bar bg-primary" style="width: <?= $percentage ?>%;"></div>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Data Per Area Kerja -->
  <div class="col-lg-6 mb-4">
    <div class="card shadow-sm border-0">
      <div class="card-header bg-light">
        <h5 class="mb-0 fw-semibold text-success">
          <i class="fas fa-map-marker-alt me-2"></i>Surat per Area Kerja
        </h5>
      </div>
      <div class="card-body">
        <?php if (empty($dataPerArea)): ?>
          <div class="text-center py-4 text-muted">
            <i class="fas fa-map-marker-alt fa-3x mb-3"></i><br>Belum ada data
          </div>
        <?php else: ?>
          <table class="table align-middle table-hover mb-0">
            <thead>
              <tr>
                <th>Area Kerja</th>
                <th>Jumlah</th>
                <th>Progress</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $maxArea = max(array_column($dataPerArea, 'jumlah'));
              foreach ($dataPerArea as $data): 
                $percentage = $maxArea > 0 ? ($data['jumlah'] / $maxArea) * 100 : 0;
              ?>
                <tr>
                  <td><?= htmlspecialchars($data['area_kerja']) ?></td>
                  <td><strong><?= $data['jumlah'] ?></strong></td>
                  <td>
                    <div class="progress">
                      <div class="progress-bar bg-success" style="width: <?= $percentage ?>%;"></div>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Ringkasan -->
<div class="row">
  <div class="col-12">
    <div class="card shadow-sm border-0">
      <div class="card-header bg-light">
        <h5 class="mb-0 fw-semibold text-secondary">
          <i class="fas fa-info-circle me-2"></i>Ringkasan
        </h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6 mb-4">
            <h6 class="fw-bold mb-3">Persentase Kelayakan</h6>
            <?php 
            $persentaseLayak = $stats['total'] > 0 ? ($stats['layak'] / $stats['total']) * 100 : 0;
            $persentaseTidakLayak = $stats['total'] > 0 ? ($stats['tidak_layak'] / $stats['total']) * 100 : 0;
            ?>
            <div class="progress mb-2" style="height: 20px;">
              <div class="progress-bar bg-success fw-semibold" style="width: <?= $persentaseLayak ?>%">
                Layak <?= number_format($persentaseLayak, 1) ?>%
              </div>
            </div>
            <div class="progress" style="height: 20px;">
              <div class="progress-bar bg-danger fw-semibold" style="width: <?= $persentaseTidakLayak ?>%">
                Tidak Layak <?= number_format($persentaseTidakLayak, 1) ?>%
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <h6 class="fw-bold mb-3">Status Surat</h6>
            <ul class="list-unstyled">
              <li><i class="fas fa-check text-success me-2"></i>Total Surat: <strong><?= $stats['total'] ?></strong></li>
              <li><i class="fas fa-calendar-day text-info me-2"></i>Dibuat Hari Ini: <strong><?= $stats['hari_ini'] ?></strong></li>
              <li><i class="fas fa-calendar-alt text-warning me-2"></i>Dibuat Bulan Ini: <strong><?= $stats['bulan_ini'] ?></strong></li>
              <li><i class="fas fa-exclamation-triangle text-secondary me-2"></i>Kadaluarsa: <strong><?= $stats['kadaluarsa'] ?></strong></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
