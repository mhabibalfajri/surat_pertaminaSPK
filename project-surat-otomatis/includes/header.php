<?php
// includes/header.php - Header Component
require_once __DIR__ . '/../auth.php';

// Get current user info if logged in
$currentUser = null;
$userName = 'Guest';
if (isLoggedIn()) {
    $currentUser = getCurrentUser($pdo);
    $userName = $_SESSION['user_name'] ?? ($currentUser ? $currentUser['nama_lengkap'] : 'User');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' - ' : '' ?>Sistem Surat Inspeksi Pertamina</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/style.css" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">

    <style>
        /* === Header === */
        .pertamina-logo {
            height: 90px;
            width: 170px;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .pertamina-logo:hover {
            transform: scale(1.05);
        }

        .bumn-logo {
            height: 55px; /* ✅ disesuaikan agar seimbang */
            width: auto;
            margin-left: 20px;
            margin-top: 5px;
            object-fit: contain;
            opacity: 0.95;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        .bumn-logo:hover {
            transform: scale(1.05);
            opacity: 1;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px 0;
        }

        .navbar {
            min-height: 100px;
            background: linear-gradient(to right, #004aad, #ffffff, #ff0000);
            border-bottom: 3px solid rgba(0,0,0,0.1);
        }

        .navbar-center-text {
            flex: 1;
            text-align: center;
            color: #fff;
            font-weight: 600;
            font-size: 1.3rem;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.25);
        }

        .center-title {
            white-space: nowrap;
        }

        .user-avatar i {
            font-size: 1.8rem;
        }

        /* === Sidebar === */
        .sidebar {
            background: linear-gradient(to bottom, #3a8bff, #99c9ff, #ffffff, #ff3b3b);
            min-height: 100vh;
            padding-top: 25px;
            color: #fff;
            border-right: 2px solid rgba(255, 255, 255, 0.2);
        }

        .sidebar .nav-link {
            font-size: 1.25rem;
            font-weight: 600;
            color: #f8f9fa !important;
            padding: 12px 20px;
            border-radius: 10px;
            margin: 8px 12px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .sidebar .nav-link i {
            font-size: 1.4rem;
            margin-right: 10px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.25);
            color: #ffffff !important;
            transform: translateX(6px);
        }

        .sidebar-footer {
            margin-top: 2rem;
            color: #fff;
        }

        /* === Main Content === */
        .main-content {
            margin-top: 110px;
        }

        .page-header {
            margin-top: 25px;
        }
    </style>
</head>
<body>
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm border-bottom">
        <div class="container-fluid">
            <!-- Brand/Logo -->
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <div class="brand-logo me-3">
                    <img src="assets/Pertamina.png" alt="Pertamina Logo" class="pertamina-logo">
                    <img src="assets/bumn.png" alt="BUMN Logo" class="bumn-logo">
                </div>
            </a>

            <!-- Center Text -->
            <div class="navbar-center-text">
                <div class="center-title">Sistem Surat Inspeksi Pertamina RU II Production Sei Pakning</div>
            </div>

            <!-- User Info -->
            <ul class="navbar-nav">
                <?php if (isLoggedIn()): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar me-2">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <span class="user-name"><?= htmlspecialchars($userName) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i>Profil</a></li>
                        <li><a class="dropdown-item" href="settings.php"><i class="fas fa-cog me-2"></i>Pengaturan</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Keluar</a></li>
                    </ul>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="login.php">
                        <i class="fas fa-sign-in-alt me-2"></i>Masuk
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse" id="sidebarMenu">
                <div class="position-sticky pt-3">

                    <!-- Sidebar Navigation -->
                    <ul class="nav flex-column mt-3">
                        <li class="nav-item">
                            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>" href="index.php">
                                <i class="fas fa-plus-circle"></i> Buat Surat Baru
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'history.php' ? 'active' : '' ?>" href="history.php">
                                <i class="fas fa-history"></i> Riwayat Surat
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'reports.php' ? 'active' : '' ?>" href="reports.php">
                                <i class="fas fa-chart-bar"></i> Laporan & Statistik
                            </a>
                        </li>
                    </ul>

                    <!-- Sidebar Footer -->
                    <div class="sidebar-footer mt-auto pt-3 text-center">
                        <small>
                            <i class="fas fa-clock me-1"></i>
                            <span id="current-time"></span>
                        </small>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <!-- Page Header -->
                <div class="page-header d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-4 pb-3 mb-3 border-bottom">
                    <div class="page-title">
                        <h1 class="h2">
                            <?php if (isset($pageIcon)): ?>
                                <i class="<?= $pageIcon ?> me-2"></i>
                            <?php endif; ?>
                            <?= isset($pageTitle) ? $pageTitle : 'Dashboard' ?>
                        </h1>
                        <?php if (isset($pageSubtitle)): ?>
                            <p class="text-muted mb-0"><?= $pageSubtitle ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="page-actions">
                        <?php if (isset($pageActions)): ?>
                            <?= $pageActions ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Alert Messages -->
                <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show" role="alert">
                        <i class="fas fa-<?= $_SESSION['message_type'] === 'success' ? 'check-circle' : ($_SESSION['message_type'] === 'error' ? 'exclamation-triangle' : 'info-circle') ?> me-2"></i>
                        <?= htmlspecialchars($_SESSION['message']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
                <?php endif; ?>

                <!-- Page Content -->
                <div class="page-content">
