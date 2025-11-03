<?php
// detail.php - Halaman Detail Surat
require_once __DIR__ . '/auth.php';
requireLogin();

$pageTitle = 'Detail Surat Inspeksi';
$pageIcon = 'fas fa-file-alt text-primary';
$pageSubtitle = 'Informasi lengkap surat inspeksi';

// Fungsi catat riwayat
function logRiwayat($pdo, $surat_id, $aksi, $deskripsi = '') {
    $stmt = $pdo->prepare("INSERT INTO riwayat_surat (surat_id, aksi, deskripsi, user_ip, user_agent) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$surat_id, $aksi, $deskripsi, $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '']);
}

// Ambil data surat
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: history.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM inspeksi WHERE id = ?");
$stmt->execute([$id]);
$surat = $stmt->fetch();

if (!$surat) {
    $_SESSION['message'] = 'Surat tidak ditemukan!';
    $_SESSION['message_type'] = 'error';
    header('Location: history.php');
    exit;
}

logRiwayat($pdo, $id, 'VIEW', "Surat {$surat['nomor_inspeksi']} dilihat");

// Format tanggal
function indo_date($date) {
    if (!$date) return '';
    $bulan = [
        '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
        '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
    ];
    $p = explode('-', $date);
    return ltrim($p[2], '0') . ' ' . $bulan[$p[1]] . ' ' . $p[0];
}

// Ambil riwayat
$stmt = $pdo->prepare("SELECT * FROM riwayat_surat WHERE surat_id = ? ORDER BY dibuat_pada DESC LIMIT 10");
$stmt->execute([$id]);
$riwayat = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container-fluid px-4 py-3">
  <div class="row g-4">

    <!-- Kolom Kiri -->
    <div class="col-lg-8">

      <!-- Informasi Surat -->
      <div class="card shadow-sm border-0 mb-4">
        <div class="card-header text-white fw-semibold" style="background: linear-gradient(to right, #1e63d3, #ffffff, #c40000);">
          <i class="fas fa-info-circle me-2"></i> Informasi Surat
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <table class="table table-borderless mb-0 small">
                <tr><td class="fw-bold text-secondary">Nomor Inspeksi</td><td><?= htmlspecialchars($surat['nomor_inspeksi']) ?></td></tr>
                <tr><td class="fw-bold text-secondary">Tanggal Inspeksi</td><td><?= indo_date($surat['tanggal_inspeksi']) ?></td></tr>
                <tr><td class="fw-bold text-secondary">Nama Perangkat</td><td><?= htmlspecialchars($surat['nama_perangkat']) ?></td></tr>
                <tr><td class="fw-bold text-secondary">Identifier</td><td><?= htmlspecialchars($surat['identifier']) ?></td></tr>
                <tr><td class="fw-bold text-secondary">Pemilik</td><td><?= htmlspecialchars($surat['pemilik']) ?></td></tr>
                <tr><td class="fw-bold text-secondary">Area Kerja</td><td><?= htmlspecialchars($surat['area_kerja']) ?></td></tr>
              </table>
            </div>
            <div class="col-md-6">
              <table class="table table-borderless mb-0 small">
                <tr><td class="fw-bold text-secondary">Berlaku Mulai</td><td><?= indo_date($surat['berlaku_mulai']) ?></td></tr>
                <tr><td class="fw-bold text-secondary">Berlaku Selesai</td><td><?= indo_date($surat['berlaku_selesai']) ?></td></tr>
                <tr><td class="fw-bold text-secondary">Teknisi</td><td><?= htmlspecialchars($surat['nama_teknisi']) ?></td></tr>
                <tr><td class="fw-bold text-secondary">HSE</td><td><?= htmlspecialchars($surat['nama_hse']) ?></td></tr>
                <tr><td class="fw-bold text-secondary">Nopek HSE</td><td><?= htmlspecialchars($surat['nopek_hse']) ?></td></tr>
                <tr><td class="fw-bold text-secondary">Dibuat</td><td><?= date('d/m/Y H:i', strtotime($surat['dibuat_pada'])) ?></td></tr>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Hasil Inspeksi -->
      <div class="card shadow-sm border-0 mb-4">
        <div class="card-header text-white fw-semibold" style="background: linear-gradient(to right, #1e63d3, #ffffff, #c40000);">
          <i class="fas fa-clipboard-check me-2"></i> Hasil Inspeksi
        </div>
        <div class="card-body">
          <table class="table table-sm align-middle table-bordered">
            <thead class="table-light">
              <tr class="text-center">
                <th>Parameter</th>
                <th>Perangkat</th>
                <th>Hasil</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Body Perangkat</td>
                <td class="text-center">P1/P2</td>
                <td class="text-center"><span class="badge bg-<?= $surat['body_perangkat_hasil'] === 'OK' ? 'success' : 'danger' ?>"><?= $surat['body_perangkat_hasil'] ?></span></td>
                <td><?= htmlspecialchars($surat['body_perangkat_keterangan'] ?: '-') ?></td>
              </tr>
              <tr>
                <td>Charger & Baterai</td>
                <td class="text-center">P1/P2</td>
                <td class="text-center"><span class="badge bg-<?= $surat['charger_baterai_hasil'] === 'OK' ? 'success' : 'danger' ?>"><?= $surat['charger_baterai_hasil'] ?></span></td>
                <td><?= htmlspecialchars($surat['charger_baterai_keterangan'] ?: '-') ?></td>
              </tr>
              <tr>
                <td>Software</td>
                <td class="text-center">P1/P2</td>
                <td class="text-center"><span class="badge bg-<?= $surat['software_hasil'] === 'OK' ? 'success' : 'danger' ?>"><?= $surat['software_hasil'] ?></span></td>
                <td><?= htmlspecialchars($surat['software_keterangan'] ?: '-') ?></td>
              </tr>
            </tbody>
          </table>

          <div class="row mt-4 g-3">
            <div class="col-md-6">
              <div class="p-3 border rounded text-center bg-light">
                <h6 class="fw-bold text-secondary mb-2">Hasil Akhir</h6>
                <span class="badge bg-<?= $surat['hasil_final'] === 'LAYAK' ? 'success' : 'danger' ?> fs-6"><?= $surat['hasil_final'] ?></span>
              </div>
            </div>
            <div class="col-md-6">
              <?php
              $exp = new DateTime($surat['berlaku_selesai']);
              $today = new DateTime();
              $isExpired = $exp < $today;
              ?>
              <div class="p-3 border rounded text-center bg-light">
                <h6 class="fw-bold text-secondary mb-2">Status Surat</h6>
                <span class="badge bg-<?= $isExpired ? 'warning' : 'info' ?> fs-6"><?= $isExpired ? 'Kadaluarsa' : 'Aktif' ?></span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Catatan -->
      <?php if ($surat['catatan']): ?>
      <div class="card shadow-sm border-0 mb-4">
        <div class="card-header text-white fw-semibold" style="background: linear-gradient(to right, #1e63d3, #ffffff, #c40000);">
          <i class="fas fa-sticky-note me-2"></i> Catatan
        </div>
        <div class="card-body">
          <p class="mb-0 text-muted"><?= nl2br(htmlspecialchars($surat['catatan'])) ?></p>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <!-- Kolom Kanan -->
    <div class="col-lg-4">

      <!-- Aksi Cepat -->
      <div class="card shadow-sm border-0 mb-4">
        <div class="card-header text-white fw-semibold" style="background: linear-gradient(to right, #1e63d3, #ffffff, #c40000);">
          <i class="fas fa-bolt me-2"></i> Aksi Cepat
        </div>
        <div class="card-body d-grid gap-2">
          <a href="edit.php?id=<?= $surat['id'] ?>" class="btn btn-outline-primary"><i class="fas fa-edit me-1"></i> Edit Surat</a>
          <a href="generate_document.php?id=<?= $surat['id'] ?>&output=pdf&paper=A4" class="btn btn-success"><i class="fas fa-file-pdf me-1"></i> PDF A4</a>
          <a href="generate_document.php?id=<?= $surat['id'] ?>&output=pdf&paper=F4" class="btn btn-success"><i class="fas fa-file-pdf me-1"></i> PDF F4</a>
          <a href="generate_document.php?id=<?= $surat['id'] ?>&output=word&paper=A4" class="btn btn-primary"><i class="fas fa-file-word me-1"></i> Word A4</a>
          <a href="generate_document.php?id=<?= $surat['id'] ?>&output=word&paper=F4" class="btn btn-primary"><i class="fas fa-file-word me-1"></i> Word F4</a>
          <a href="history.php" class="btn btn-outline-secondary"><i class="fas fa-list me-1"></i> Daftar Surat</a>
        </div>
      </div>

      <!-- Riwayat Aktivitas -->
      <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-semibold" style="background: linear-gradient(to right, #1e63d3, #ffffff, #c40000);">
          <i class="fas fa-history me-2"></i> Riwayat Aktivitas
        </div>
        <div class="card-body small">
          <?php if (empty($riwayat)): ?>
            <p class="text-muted text-center mb-0">Belum ada aktivitas</p>
          <?php else: ?>
            <ul class="list-unstyled mb-0">
              <?php foreach ($riwayat as $item): ?>
              <li class="mb-3">
                <div class="fw-bold text-<?= $item['aksi'] === 'CREATE' ? 'success' : ($item['aksi'] === 'UPDATE' ? 'warning' : ($item['aksi'] === 'DELETE' ? 'danger' : 'info')) ?>">
                  <?= $item['aksi'] ?>
                </div>
                <div class="text-muted"><?= htmlspecialchars($item['deskripsi']) ?></div>
                <div class="text-secondary small"><?= date('d/m/Y H:i', strtotime($item['dibuat_pada'])) ?></div>
              </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>
      </div>
    </div>

  </div>
</div>

<style>
body { background-color: #f7f8fa; }
.card { border-radius: 12px; }
.card-header { font-size: 15px; letter-spacing: 0.3px; }
.table th { font-size: 14px; color: #004aad; }
.table td { font-size: 14px; }
.badge { padding: 6px 10px; }
</style>

<?php include 'includes/footer.php'; ?>
