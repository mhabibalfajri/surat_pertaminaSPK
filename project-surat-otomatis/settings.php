<?php
// settings.php
require_once __DIR__ . '/auth.php';
requireLogin();

$user = getCurrentUser($pdo);
if (!$user) {
    $_SESSION['message'] = 'User tidak ditemukan.';
    $_SESSION['message_type'] = 'danger';
    header('Location: index.php');
    exit;
}

$pageTitle = 'Pengaturan';
$pageIcon = 'fas fa-cog text-primary';
$pageSubtitle = 'Kelola pengaturan akun Anda';

$error = '';
$success = '';

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'change_password') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'Semua field harus diisi.';
    } elseif ($new_password !== $confirm_password) {
        $error = 'Password baru dan konfirmasi password tidak cocok.';
    } elseif (strlen($new_password) < 6) {
        $error = 'Password baru minimal 6 karakter.';
    } else {
        // Verify current password
        $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
        $stmt->execute([$user['id']]);
        $dbUser = $stmt->fetch();
        
        if (!password_verify($current_password, $dbUser['password_hash'])) {
            $error = 'Password saat ini salah.';
        } else {
            // Update password
            $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $updateStmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            $updateStmt->execute([$new_password_hash, $user['id']]);
            $success = 'Password berhasil diubah.';
        }
    }
}

include 'includes/header.php';
?>

<style>
    .settings-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        padding: 30px;
        margin-bottom: 20px;
    }
    .settings-section {
        margin-bottom: 40px;
        padding-bottom: 30px;
        border-bottom: 2px solid #f0f0f0;
    }
    .settings-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }
    .settings-section-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }
    .settings-section-title i {
        margin-right: 10px;
        color: #667eea;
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
    .btn-save {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 10px;
        font-weight: 600;
        transition: transform 0.2s;
    }
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
    .info-box {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        border-left: 4px solid #667eea;
        margin-bottom: 20px;
    }
</style>

<div class="settings-card">
    <div class="settings-section">
        <h3 class="settings-section-title">
            <i class="fas fa-key"></i>
            Ubah Password
        </h3>
        
        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <input type="hidden" name="action" value="change_password">
            
            <div class="mb-3">
                <label for="current_password" class="form-label">Password Saat Ini <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="current_password" name="current_password" required>
            </div>
            
            <div class="mb-3">
                <label for="new_password" class="form-label">Password Baru <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="new_password" name="new_password" 
                       minlength="6" required>
                <small class="text-muted">Minimal 6 karakter</small>
            </div>
            
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                       minlength="6" required>
            </div>
            
            <button type="submit" class="btn btn-save">
                <i class="fas fa-save me-2"></i>Ubah Password
            </button>
        </form>
    </div>
    
    <div class="settings-section">
        <h3 class="settings-section-title">
            <i class="fas fa-info-circle"></i>
            Informasi Akun
        </h3>
        
        <div class="info-box">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <strong>Email:</strong><br>
                    <?= htmlspecialchars($user['email']) ?>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Nama Lengkap:</strong><br>
                    <?= htmlspecialchars($user['nama_lengkap']) ?>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Jabatan:</strong><br>
                    <?= htmlspecialchars($user['jabatan'] ?: '-') ?>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>No. Pegawai:</strong><br>
                    <?= htmlspecialchars($user['no_pegawai'] ?: '-') ?>
                </div>
            </div>
        </div>
        
        <a href="profile.php" class="btn btn-outline-primary">
            <i class="fas fa-user-edit me-2"></i>Edit Profil
        </a>
    </div>
    
    <div class="settings-section">
        <h3 class="settings-section-title">
            <i class="fas fa-shield-alt"></i>
            Keamanan
        </h3>
        
        <div class="info-box">
            <p class="mb-2">
                <i class="fas fa-check-circle text-success me-2"></i>
                Pastikan password Anda kuat dan tidak mudah ditebak
            </p>
            <p class="mb-2">
                <i class="fas fa-check-circle text-success me-2"></i>
                Jangan bagikan kredensial login Anda kepada siapapun
            </p>
            <p class="mb-0">
                <i class="fas fa-check-circle text-success me-2"></i>
                Keluar dari akun setelah menggunakan komputer bersama
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

