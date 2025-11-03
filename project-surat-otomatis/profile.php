<?php
// profile.php
require_once __DIR__ . '/auth.php';
requireLogin();

$user = getCurrentUser($pdo);
if (!$user) {
    $_SESSION['message'] = 'User tidak ditemukan.';
    $_SESSION['message_type'] = 'danger';
    header('Location: index.php');
    exit;
}

$pageTitle = 'Profil Saya';
$pageIcon = 'fas fa-user text-primary';
$pageSubtitle = 'Lihat dan kelola informasi profil Anda';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $no_pegawai = trim($_POST['no_pegawai'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    
    if (empty($nama_lengkap)) {
        $_SESSION['message'] = 'Nama lengkap harus diisi.';
        $_SESSION['message_type'] = 'danger';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE users SET nama_lengkap = ?, jabatan = ?, no_pegawai = ?, telepon = ? WHERE id = ?");
            $stmt->execute([$nama_lengkap, $jabatan, $no_pegawai, $telepon, $user['id']]);
            $_SESSION['message'] = 'Profil berhasil diperbarui.';
            $_SESSION['message_type'] = 'success';
            $_SESSION['user_name'] = $nama_lengkap;
            header('Location: profile.php');
            exit;
        } catch (Exception $e) {
            $_SESSION['message'] = 'Gagal memperbarui profil: ' . $e->getMessage();
            $_SESSION['message_type'] = 'danger';
        }
    }
}

// Get updated user data
$user = getCurrentUser($pdo);

include 'includes/header.php';
?>

<style>
    .profile-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        padding: 30px;
        margin-bottom: 20px;
    }
    .profile-header {
        text-align: center;
        padding-bottom: 30px;
        border-bottom: 2px solid #f0f0f0;
        margin-bottom: 30px;
    }
    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 3rem;
        color: white;
    }
    .profile-info-item {
        margin-bottom: 25px;
    }
    .profile-info-label {
        font-weight: 600;
        color: #666;
        margin-bottom: 8px;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .profile-info-value {
        font-size: 1.1rem;
        color: #333;
        padding: 10px 15px;
        background: #f8f9fa;
        border-radius: 8px;
        border-left: 4px solid #0066ff;
    }
    .btn-edit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 10px;
        font-weight: 600;
        transition: transform 0.2s;
    }
    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
    .form-control {
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        padding: 12px 15px;
    }
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
</style>

<div class="profile-card">
    <div class="profile-header">
        <div class="profile-avatar">
            <i class="fas fa-user"></i>
        </div>
        <h3><?= htmlspecialchars($user['nama_lengkap']) ?></h3>
        <p class="text-muted mb-0"><?= htmlspecialchars($user['jabatan'] ?: '-') ?></p>
    </div>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit'): ?>
        <!-- Edit Mode -->
        <form method="POST" action="">
            <input type="hidden" name="action" value="update_profile">
            
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                <small class="text-muted">Email tidak dapat diubah</small>
            </div>
            
            <div class="mb-3">
                <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" 
                       value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="jabatan" class="form-label">Jabatan</label>
                <input type="text" class="form-control" id="jabatan" name="jabatan" 
                       value="<?= htmlspecialchars($user['jabatan'] ?: '') ?>">
            </div>
            
            <div class="mb-3">
                <label for="no_pegawai" class="form-label">No. Pegawai</label>
                <input type="text" class="form-control" id="no_pegawai" name="no_pegawai" 
                       value="<?= htmlspecialchars($user['no_pegawai'] ?: '') ?>">
            </div>
            
            <div class="mb-3">
                <label for="telepon" class="form-label">Telepon</label>
                <input type="text" class="form-control" id="telepon" name="telepon" 
                       value="<?= htmlspecialchars($user['telepon'] ?: '') ?>">
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-edit">
                    <i class="fas fa-save me-2"></i>Simpan Perubahan
                </button>
                <a href="profile.php" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>Batal
                </a>
            </div>
        </form>
    <?php else: ?>
        <!-- View Mode -->
        <div class="profile-info-item">
            <div class="profile-info-label">
                <i class="fas fa-envelope me-2"></i>Email
            </div>
            <div class="profile-info-value">
                <?= htmlspecialchars($user['email']) ?>
            </div>
        </div>
        
        <div class="profile-info-item">
            <div class="profile-info-label">
                <i class="fas fa-user me-2"></i>Nama Lengkap
            </div>
            <div class="profile-info-value">
                <?= htmlspecialchars($user['nama_lengkap']) ?>
            </div>
        </div>
        
        <div class="profile-info-item">
            <div class="profile-info-label">
                <i class="fas fa-briefcase me-2"></i>Jabatan
            </div>
            <div class="profile-info-value">
                <?= htmlspecialchars($user['jabatan'] ?: '-') ?>
            </div>
        </div>
        
        <div class="profile-info-item">
            <div class="profile-info-label">
                <i class="fas fa-id-card me-2"></i>No. Pegawai
            </div>
            <div class="profile-info-value">
                <?= htmlspecialchars($user['no_pegawai'] ?: '-') ?>
            </div>
        </div>
        
        <div class="profile-info-item">
            <div class="profile-info-label">
                <i class="fas fa-phone me-2"></i>Telepon
            </div>
            <div class="profile-info-value">
                <?= htmlspecialchars($user['telepon'] ?: '-') ?>
            </div>
        </div>
        
        <div class="mt-4">
            <form method="POST" action="" class="d-inline">
                <input type="hidden" name="action" value="edit">
                <button type="submit" class="btn btn-edit">
                    <i class="fas fa-edit me-2"></i>Edit Profil
                </button>
            </form>
            <a href="settings.php" class="btn btn-outline-primary ms-2">
                <i class="fas fa-cog me-2"></i>Pengaturan
            </a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>

