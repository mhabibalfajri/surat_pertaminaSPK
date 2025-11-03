<?php
// edit.php - Halaman Edit Surat
require_once __DIR__ . '/auth.php';
requireLogin();

$pageTitle = 'Edit Surat Inspeksi';
$pageIcon = 'fas fa-edit text-warning';
$pageSubtitle = 'Ubah data surat inspeksi yang sudah ada';

// Fungsi untuk mencatat riwayat
function logRiwayat($pdo, $surat_id, $aksi, $deskripsi = '') {
    $stmt = $pdo->prepare("INSERT INTO riwayat_surat (surat_id, aksi, deskripsi, user_ip, user_agent) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $surat_id,
        $aksi,
        $deskripsi,
        $_SERVER['REMOTE_ADDR'] ?? '',
        $_SERVER['HTTP_USER_AGENT'] ?? ''
    ]);
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    header('Location: history.php');
    exit;
}

// Ambil data surat
$stmt = $pdo->prepare("SELECT * FROM inspeksi WHERE id = ?");
$stmt->execute([$id]);
$surat = $stmt->fetch();

if (!$surat) {
    $_SESSION['message'] = 'Surat tidak ditemukan!';
    $_SESSION['message_type'] = 'error';
    header('Location: history.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_inspeksi = trim($_POST['nomor_inspeksi']);
    $tanggal_inspeksi = $_POST['tanggal_inspeksi'];
    $nama_perangkat = trim($_POST['nama_perangkat']);
    $identifier = trim($_POST['identifier']);
    $pemilik = trim($_POST['pemilik']);
    $area_kerja = trim($_POST['area_kerja']);

    $body_perangkat_hasil = $_POST['body_perangkat_hasil'];
    $body_perangkat_keterangan = trim($_POST['body_perangkat_keterangan']);
    $charger_baterai_hasil = $_POST['charger_baterai_hasil'];
    $charger_baterai_keterangan = trim($_POST['charger_baterai_keterangan']);
    $software_hasil = $_POST['software_hasil'];
    $software_keterangan = trim($_POST['software_keterangan']);

    $hasil_final = $_POST['hasil_final'];
    $catatan = trim($_POST['catatan']);

    $berlaku_mulai = $_POST['berlaku_mulai'];
    $berlaku_selesai = $_POST['berlaku_selesai'];

    $nama_teknisi = trim($_POST['nama_teknisi']);
    $nama_hse = trim($_POST['nama_hse']);
    $nopek_hse = trim($_POST['nopek_hse']);

    // Upload file (opsional)
    $new_file_path = $surat['file_surat_pihak_lain'];
    if (!empty($_FILES['file_surat_pihak_lain']['name'])) {
        $uploadDir = __DIR__ . '/uploads';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }
        $original = basename($_FILES['file_surat_pihak_lain']['name']);
        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $allowed = ['pdf','doc','docx','jpg','jpeg','png'];
        if (in_array($ext, $allowed)) {
            $safeName = 'surat_pihak_lain_' . time() . '_' . preg_replace('/[^A-Za-z0-9_\.-]/', '_', $original);
            $targetPath = $uploadDir . '/' . $safeName;
            if (move_uploaded_file($_FILES['file_surat_pihak_lain']['tmp_name'], $targetPath)) {
                $new_file_path = 'uploads/' . $safeName;
            }
        }
    }

    // Validasi
    $errors = [];
    if (empty($nomor_inspeksi)) $errors[] = 'Nomor inspeksi harus diisi';
    if (empty($tanggal_inspeksi)) $errors[] = 'Tanggal inspeksi harus diisi';
    if (empty($nama_perangkat)) $errors[] = 'Nama perangkat harus diisi';
    if (empty($identifier)) $errors[] = 'Identifier harus diisi';
    if (empty($pemilik)) $errors[] = 'Pemilik harus diisi';
    if (empty($area_kerja)) $errors[] = 'Area kerja harus diisi';
    if (empty($berlaku_mulai)) $errors[] = 'Tanggal berlaku mulai harus diisi';
    if (empty($berlaku_selesai)) $errors[] = 'Tanggal berlaku selesai harus diisi';
    if (empty($nama_teknisi)) $errors[] = 'Nama teknisi harus diisi';
    if (empty($nama_hse)) $errors[] = 'Nama HSE harus diisi';
    if (empty($nopek_hse)) $errors[] = 'Nopek HSE harus diisi';

    if (empty($errors)) {
        try {
            // Update data
            $stmt = $pdo->prepare("
                UPDATE inspeksi SET 
                    nomor_inspeksi = ?, tanggal_inspeksi = ?, nama_perangkat = ?, identifier = ?,
                    pemilik = ?, area_kerja = ?, file_surat_pihak_lain = ?,
                    body_perangkat_hasil = ?, body_perangkat_keterangan = ?,
                    charger_baterai_hasil = ?, charger_baterai_keterangan = ?,
                    software_hasil = ?, software_keterangan = ?,
                    hasil_final = ?, catatan = ?,
                    berlaku_mulai = ?, berlaku_selesai = ?,
                    nama_teknisi = ?, nama_hse = ?, nopek_hse = ?
                WHERE id = ?
            ");
            
            $stmt->execute([
                $nomor_inspeksi, $tanggal_inspeksi, $nama_perangkat, $identifier,
                $pemilik, $area_kerja, $new_file_path,
                $body_perangkat_hasil, $body_perangkat_keterangan,
                $charger_baterai_hasil, $charger_baterai_keterangan,
                $software_hasil, $software_keterangan,
                $hasil_final, $catatan,
                $berlaku_mulai, $berlaku_selesai,
                $nama_teknisi, $nama_hse, $nopek_hse,
                $id
            ]);

            // Log riwayat
            logRiwayat($pdo, $id, 'UPDATE', "Surat {$nomor_inspeksi} diperbarui");

            $_SESSION['message'] = 'Surat berhasil diperbarui!';
            $_SESSION['message_type'] = 'success';
            header('Location: detail.php?id=' . $id);
            exit;
        } catch (Exception $e) {
            $errors[] = 'Gagal memperbarui surat: ' . $e->getMessage();
        }
    }
}

// Set page actions after data is loaded
$pageActions = '
  <a href="detail.php?id=' . $surat['id'] . '" class="btn btn-outline-secondary me-2">
    <i class="fas fa-eye me-1"></i>Lihat Detail
  </a>
  <a href="history.php" class="btn btn-outline-secondary">
    <i class="fas fa-arrow-left me-1"></i>Kembali
  </a>
';

include 'includes/header.php';
?>

                <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <!-- Informasi Dasar -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Dasar</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nomor_inspeksi" class="form-label">Nomor Inspeksi <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nomor_inspeksi" name="nomor_inspeksi" 
                                           value="<?= htmlspecialchars($surat['nomor_inspeksi']) ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="tanggal_inspeksi" class="form-label">Tanggal Inspeksi <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="tanggal_inspeksi" name="tanggal_inspeksi" 
                                           value="<?= $surat['tanggal_inspeksi'] ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="nama_perangkat" class="form-label">Nama Perangkat <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nama_perangkat" name="nama_perangkat" 
                                           value="<?= htmlspecialchars($surat['nama_perangkat']) ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="identifier" class="form-label">Identifier <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="identifier" name="identifier" 
                                           value="<?= htmlspecialchars($surat['identifier']) ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="pemilik" class="form-label">Pemilik / Penanggung Jawab <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="pemilik" name="pemilik" 
                                           value="<?= htmlspecialchars($surat['pemilik']) ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="area_kerja" class="form-label">Area Kerja <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="area_kerja" name="area_kerja" 
                                           value="<?= htmlspecialchars($surat['area_kerja']) ?>" required>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="file_surat_pihak_lain" class="form-label">File Surat Pihak Lain (opsional)</label>
                                    <input type="file" class="form-control" id="file_surat_pihak_lain" name="file_surat_pihak_lain" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                    <?php if (!empty($surat['file_surat_pihak_lain'])): ?>
                                        <small class="text-muted">File saat ini: <a href="<?= htmlspecialchars($surat['file_surat_pihak_lain']) ?>" target="_blank">Lihat</a></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hasil Inspeksi -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-clipboard-check"></i> Hasil Inspeksi</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Body Perangkat</label>
                                    <div class="mb-2">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="body_perangkat_hasil" id="body_ok" value="OK" 
                                                   <?= $surat['body_perangkat_hasil'] === 'OK' ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="body_ok">OK</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="body_perangkat_hasil" id="body_nok" value="NOK" 
                                                   <?= $surat['body_perangkat_hasil'] === 'NOK' ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="body_nok">Not OK</label>
                                        </div>
                                    </div>
                                    <textarea class="form-control" name="body_perangkat_keterangan" rows="2" 
                                              placeholder="Keterangan (opsional)"><?= htmlspecialchars($surat['body_perangkat_keterangan']) ?></textarea>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Charger & Baterai</label>
                                    <div class="mb-2">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="charger_baterai_hasil" id="charger_ok" value="OK" 
                                                   <?= $surat['charger_baterai_hasil'] === 'OK' ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="charger_ok">Not OK</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="charger_baterai_hasil" id="charger_nok" value="NOK" 
                                                   <?= $surat['charger_baterai_hasil'] === 'NOK' ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="charger_nok">Not OK</label>
                                        </div>
                                    </div>
                                    <textarea class="form-control" name="charger_baterai_keterangan" rows="2" 
                                              placeholder="Keterangan (opsional)"><?= htmlspecialchars($surat['charger_baterai_keterangan']) ?></textarea>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Software</label>
                                    <div class="mb-2">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="software_hasil" id="software_ok" value="OK" 
                                                   <?= $surat['software_hasil'] === 'OK' ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="software_ok">OK</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="software_hasil" id="software_nok" value="NOK" 
                                                   <?= $surat['software_hasil'] === 'NOK' ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="software_nok">Not OK</label>
                                        </div>
                                    </div>
                                    <textarea class="form-control" name="software_keterangan" rows="2" 
                                              placeholder="Keterangan (opsional)"><?= htmlspecialchars($surat['software_keterangan']) ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hasil Final & Catatan -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-check-circle"></i> Hasil Final & Catatan</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Hasil Inspeksi Final <span class="text-danger">*</span></label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="hasil_final" id="layak" value="LAYAK" 
                                               <?= $surat['hasil_final'] === 'LAYAK' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="layak">LAYAK</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="hasil_final" id="tidak_layak" value="TIDAK LAYAK" 
                                               <?= $surat['hasil_final'] === 'TIDAK LAYAK' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="tidak_layak">TIDAK LAYAK</label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="catatan" class="form-label">Catatan</label>
                                    <textarea class="form-control" id="catatan" name="catatan" rows="3" 
                                              placeholder="Catatan tambahan (opsional)"><?= htmlspecialchars($surat['catatan']) ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Masa Berlaku -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Masa Berlaku</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="berlaku_mulai" class="form-label">Berlaku Mulai <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="berlaku_mulai" name="berlaku_mulai" 
                                           value="<?= $surat['berlaku_mulai'] ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="berlaku_selesai" class="form-label">Berlaku Selesai <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="berlaku_selesai" name="berlaku_selesai" 
                                           value="<?= $surat['berlaku_selesai'] ?>" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Petugas -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-users"></i> Petugas</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="nama_teknisi" class="form-label">Nama Teknisi <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nama_teknisi" name="nama_teknisi" 
                                           value="<?= htmlspecialchars($surat['nama_teknisi']) ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="nama_hse" class="form-label">Nama HSE <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nama_hse" name="nama_hse" 
                                           value="<?= htmlspecialchars($surat['nama_hse']) ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="nopek_hse" class="form-label">Nopek HSE <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nopek_hse" name="nopek_hse" 
                                           value="<?= htmlspecialchars($surat['nopek_hse']) ?>" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <a href="detail.php?id=<?= $surat['id'] ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();
    </script>

<?php include 'includes/footer.php'; ?>
