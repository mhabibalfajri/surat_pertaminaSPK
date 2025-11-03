<?php
// history.php - Halaman Riwayat Surat
require_once __DIR__ . '/auth.php';
requireLogin();

$pageTitle = 'Riwayat Surat Inspeksi';
$pageIcon = 'fas fa-history text-primary';
$pageSubtitle = 'Kelola dan pantau seluruh surat inspeksi Anda dengan mudah';
$pageActions = '
  <a href="index.php" class="btn btn-primary shadow-sm rounded-pill px-3 py-2">
    <i class="fas fa-plus me-1"></i> Buat Surat Baru
  </a>
';

function logRiwayat($pdo, $surat_id, $aksi, $deskripsi = '') {
  $stmt = $pdo->prepare("INSERT INTO riwayat_surat (surat_id, aksi, deskripsi, user_ip, user_agent) VALUES (?, ?, ?, ?, ?)");
  $stmt->execute([$surat_id, $aksi, $deskripsi, $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '']);
}

// Hapus data
if (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['id'])) {
  $id = (int)$_POST['id'];
  try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("SELECT nomor_inspeksi FROM inspeksi WHERE id = ?");
    $stmt->execute([$id]);
    $surat = $stmt->fetch();
    if ($surat) {
      logRiwayat($pdo, $id, 'DELETE', "Surat {$surat['nomor_inspeksi']} dihapus");
      $pdo->prepare("DELETE FROM inspeksi WHERE id = ?")->execute([$id]);
      $pdo->commit();
      $_SESSION['message'] = 'Surat berhasil dihapus!';
      $_SESSION['message_type'] = 'success';
    } else {
      $_SESSION['message'] = 'Data surat tidak ditemukan.';
      $_SESSION['message_type'] = 'danger';
    }
  } catch (Exception $e) {
    $pdo->rollback();
    $_SESSION['message'] = 'Terjadi kesalahan saat menghapus surat.';
    $_SESSION['message_type'] = 'danger';
  }
  header('Location: history.php');
  exit;
}

// Pagination & Search
// Sanitize page param
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$page = $page < 1 ? 1 : $page;
$limit = 10;
$offset = ($page - 1) * $limit;
$search = trim($_GET['search'] ?? '');
$where = '';
$params = [];

if ($search) {
  $where = "WHERE nomor_inspeksi LIKE ? OR nama_perangkat LIKE ? OR pemilik LIKE ? OR nama_teknisi LIKE ?";
  $term = "%$search%";
  $params = [$term, $term, $term, $term];
}

$totalRecords = $pdo->prepare("SELECT COUNT(*) FROM inspeksi $where");
$totalRecords->execute($params);
$totalRecords = $totalRecords->fetchColumn();
$totalPages = ceil($totalRecords / $limit);

$sql = "SELECT * FROM inspeksi $where ORDER BY dibuat_pada DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$suratList = $stmt->fetchAll();

function indo_date($date) {
  if (!$date) return '';
  $bulan = [
    '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
    '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
  ];
  [$y,$m,$d] = explode('-', $date);
  return ltrim($d,'0').' '.($bulan[$m] ?? $m).' '.$y;
}

include 'includes/header.php';
?>

<style>
body {
  background-color: #f8fafc;
  font-family: 'Inter', 'Segoe UI', sans-serif;
  color: #1e293b;
}

/* CARD STYLE */
.card {
  border: none;
  border-radius: 16px;
  background: #ffffff;
  box-shadow: 0 3px 12px rgba(0,0,0,0.04);
  transition: transform 0.2s ease;
}
.card:hover {
  transform: translateY(-2px);
}
.card-header {
  background: #ffffff;
  border-bottom: 2px solid #e5e7eb;
  font-weight: 600;
  font-size: 1.05rem;
  color: #1e3a8a;
}

/* SEARCH BOX */
.input-group-text {
  background: #2563eb;
  color: white;
  border: none;
}
.form-control {
  border-left: none;
  box-shadow: none !important;
}

/* BUTTON */
.btn {
  border-radius: 8px;
  font-weight: 500;
  transition: 0.3s;
}
.btn-primary {
  background-color: #2563eb;
  border-color: #2563eb;
}
.btn-primary:hover {
  background-color: #1d4ed8;
}

/* TABLE STYLE */
.table {
  background: transparent;
}
.table thead {
  background-color: #f3f4f6;
  color: #1f2937;
  font-weight: 600;
}
.table tbody tr:nth-child(even) {
  background-color: #f9fafb;
}
.table tbody tr:hover {
  background-color: #eef2ff;
}

/* BADGES */
.badge {
  border-radius: 6px;
  padding: 0.45em 0.7em;
  font-size: 0.85rem;
  font-weight: 500;
}

/* STATISTICS CARDS */
.stat-card {
  border-radius: 16px;
  background: linear-gradient(145deg, #ffffff, #f8fafc);
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
  transition: all 0.3s ease;
}
.stat-card:hover {
  transform: translateY(-3px);
}
.stat-icon {
  font-size: 2rem;
  opacity: 0.8;
}
</style>

<!-- SEARCH -->
<div class="card mb-4 p-3">
  <form method="GET" class="row g-2 align-items-center">
    <div class="col-md-9">
      <div class="input-group">
        <span class="input-group-text"><i class="fas fa-search"></i></span>
        <input type="text" name="search" class="form-control" placeholder="Cari nomor inspeksi, perangkat, pemilik, atau teknisi..." value="<?= htmlspecialchars($search) ?>">
      </div>
    </div>
    <div class="col-md-3 text-end">
      <button class="btn btn-primary"><i class="fas fa-search me-1"></i> Cari</button>
      <a href="history.php" class="btn btn-outline-secondary"><i class="fas fa-sync"></i> Reset</a>
    </div>
  </form>
</div>

<!-- ALERT NOTIF -->
<?php if (isset($_SESSION['message'])): ?>
  <div class="alert alert-<?= $_SESSION['message_type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($_SESSION['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
<?php endif; ?>

<!-- STATISTICS -->
<div class="row mb-4 g-3">
  <div class="col-md-3">
    <div class="stat-card p-4 d-flex justify-content-between align-items-center">
      <div>
        <h4 class="fw-bold mb-1"><?= $totalRecords ?></h4>
        <small>Total Surat</small>
      </div>
      <i class="fas fa-file-alt text-primary stat-icon"></i>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card p-4 d-flex justify-content-between align-items-center">
      <div>
        <h4 class="fw-bold mb-1"><?= $pdo->query("SELECT COUNT(*) FROM inspeksi WHERE hasil_final = 'LAYAK'")->fetchColumn() ?></h4>
        <small>Layak</small>
      </div>
      <i class="fas fa-check-circle text-success stat-icon"></i>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card p-4 d-flex justify-content-between align-items-center">
      <div>
        <h4 class="fw-bold mb-1"><?= $pdo->query("SELECT COUNT(*) FROM inspeksi WHERE hasil_final = 'TIDAK LAYAK'")->fetchColumn() ?></h4>
        <small>Tidak Layak</small>
      </div>
      <i class="fas fa-times-circle text-danger stat-icon"></i>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card p-4 d-flex justify-content-between align-items-center">
      <div>
        <h4 class="fw-bold mb-1"><?= $pdo->query("SELECT COUNT(*) FROM inspeksi WHERE DATE(dibuat_pada)=CURDATE()")->fetchColumn() ?></h4>
        <small>Hari Ini</small>
      </div>
      <i class="fas fa-calendar-day text-info stat-icon"></i>
    </div>
  </div>
</div>

<?php if (!empty($suratList) && $totalPages > 1): ?>
  <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
    <div class="text-muted small">
      Menampilkan <?= $offset + 1 ?> - <?= min($offset + $limit, (int)$totalRecords) ?> dari <?= (int)$totalRecords ?> data
    </div>
    <nav aria-label="Pagination">
      <ul class="pagination mb-0">
        <?php
          $queryBase = [];
          if ($search !== '') { $queryBase['search'] = $search; }
          $makeUrl = function($p) use ($queryBase) {
            $q = $queryBase;
            $q['page'] = $p;
            return 'history.php?' . http_build_query($q);
          };
          $prevDisabled = $page <= 1 ? ' disabled' : '';
          $nextDisabled = $page >= $totalPages ? ' disabled' : '';
          $start = max(1, $page - 2);
          $end = min($totalPages, $page + 2);
          if ($end - $start < 4) {
            $start = max(1, $end - 4);
            $end = min($totalPages, $start + 4);
          }
        ?>
        <li class="page-item<?= $prevDisabled ?>">
          <a class="page-link" href="<?= $prevDisabled ? '#' : $makeUrl(1)?>" tabindex="-1">«</a>
        </li>
        <li class="page-item<?= $prevDisabled ?>">
          <a class="page-link" href="<?= $prevDisabled ? '#' : $makeUrl($page - 1)?>" tabindex="-1">‹</a>
        </li>
        <?php for ($p = $start; $p <= $end; $p++): ?>
          <li class="page-item<?= $p === (int)$page ? ' active' : '' ?>">
            <a class="page-link" href="<?= $makeUrl($p) ?>"><?= $p ?></a>
          </li>
        <?php endfor; ?>
        <li class="page-item<?= $nextDisabled ?>">
          <a class="page-link" href="<?= $nextDisabled ? '#' : $makeUrl($page + 1)?>">›</a>
        </li>
        <li class="page-item<?= $nextDisabled ?>">
          <a class="page-link" href="<?= $nextDisabled ? '#' : $makeUrl($totalPages)?>">»</a>
        </li>
      </ul>
    </nav>
  </div>
<?php endif; ?>

<!-- TABLE -->
<div class="card">
  <div class="card-header"><i class="fas fa-table me-2"></i> Daftar Surat Inspeksi</div>
  <div class="card-body p-0">
    <?php if (empty($suratList)): ?>
      <div class="text-center py-5">
        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
        <h5 class="text-muted">Tidak ada data surat</h5>
        <p class="text-muted"><?= $search ? 'Tidak ditemukan surat yang sesuai.' : 'Belum ada surat yang dibuat.' ?></p>
        <a href="index.php" class="btn btn-primary"><i class="fas fa-plus"></i> Buat Surat Pertama</a>
      </div>
    <?php else: ?>
      <div class="table-responsive p-3">
        <table class="table table-hover align-middle text-center mb-0">
          <thead>
            <tr>
              <th>No</th>
              <th>Nomor Inspeksi</th>
              <th>Tanggal</th>
              <th>Perangkat</th>
              <th>Pemilik</th>
              <th>File</th>
              <th>Hasil</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($suratList as $i => $s): ?>
              <tr>
                <td><?= $offset + $i + 1 ?></td>
                <td class="fw-semibold text-primary"><?= htmlspecialchars($s['nomor_inspeksi']) ?></td>
                <td><?= indo_date($s['tanggal_inspeksi']) ?></td>
                <td><?= htmlspecialchars($s['nama_perangkat']) ?></td>
                <td><?= htmlspecialchars($s['pemilik']) ?></td>
                <td>
                  <?php if ($s['file_surat_pihak_lain']): ?>
                    <a href="<?= htmlspecialchars($s['file_surat_pihak_lain']) ?>" target="_blank" class="text-decoration-none fw-semibold text-blue-600">Lihat</a>
                  <?php else: ?><span class="text-muted">-</span><?php endif; ?>
                </td>
                <td><span class="badge bg-<?= $s['hasil_final']==='LAYAK'?'success':'danger' ?>"><?= $s['hasil_final'] ?></span></td>
                <td>
                  <?php $exp = new DateTime($s['berlaku_selesai']); $today = new DateTime(); ?>
                  <span class="badge bg-<?= $exp < $today ? 'warning text-dark' : 'info' ?>">
                    <?= $exp < $today ? 'Kadaluarsa' : 'Aktif' ?>
                  </span>
                </td>
                <td>
                  <div class="btn-group btn-group-sm">
                    <a href="detail.php?id=<?= $s['id'] ?>" class="btn btn-outline-info" title="Lihat"><i class="fas fa-eye"></i></a>
                    <a href="edit.php?id=<?= $s['id'] ?>" class="btn btn-outline-warning" title="Edit"><i class="fas fa-edit"></i></a>
                    <a href="generate_document.php?id=<?= $s['id'] ?>&output=pdf" class="btn btn-outline-success" title="PDF"><i class="fas fa-file-pdf"></i></a>
                    <button type="button" class="btn btn-outline-danger" onclick="confirmDelete(<?= $s['id'] ?>, '<?= htmlspecialchars($s['nomor_inspeksi']) ?>')"><i class="fas fa-trash"></i></button>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- SCRIPT KONFIRMASI HAPUS -->
<script>
function confirmDelete(id, nomor) {
  if (confirm(`Apakah Anda yakin ingin menghapus surat dengan nomor inspeksi "${nomor}"?`)) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'history.php';

    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = 'delete';
    form.appendChild(actionInput);

    const idInput = document.createElement('input');
    idInput.type = 'hidden';
    idInput.name = 'id';
    idInput.value = id;
    form.appendChild(idInput);

    document.body.appendChild(form);
    form.submit();
  }
}
</script>

<?php include 'includes/footer.php'; ?>
