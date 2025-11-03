<?php
// auth.php - Authentication helper functions
require_once __DIR__ . '/config.php';

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Require login - redirect to login if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php');
        exit;
    }
}

/**
 * Get current user data
 */
function getCurrentUser($pdo) {
    if (!isLoggedIn()) {
        return null;
    }
    
    $stmt = $pdo->prepare("SELECT id, email, nama_lengkap, jabatan, no_pegawai, telepon, foto_profil FROM users WHERE id = ? AND aktif = 'Y'");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

/**
 * Login user with email and password
 */
function loginUser($pdo, $email, $password) {
    $stmt = $pdo->prepare("SELECT id, email, password_hash, nama_lengkap, aktif FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if (!$user) {
        return ['success' => false, 'message' => 'Email tidak ditemukan.'];
    }
    
    if ($user['aktif'] !== 'Y') {
        return ['success' => false, 'message' => 'Akun Anda tidak aktif. Hubungi administrator.'];
    }
    
    if (!password_verify($password, $user['password_hash'])) {
        return ['success' => false, 'message' => 'Password salah.'];
    }
    
    // Update last login
    $updateStmt = $pdo->prepare("UPDATE users SET terakhir_login = CURRENT_TIMESTAMP WHERE id = ?");
    $updateStmt->execute([$user['id']]);
    
    // Set session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_name'] = $user['nama_lengkap'];
    
    return ['success' => true, 'message' => 'Login berhasil.'];
}

/**
 * Logout user
 */
function logoutUser() {
    session_unset();
    session_destroy();
    session_start();
}

/**
 * Register new user (optional, for admin use)
 */
function registerUser($pdo, $email, $password, $nama_lengkap, $jabatan = '', $no_pegawai = '') {
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'Email sudah terdaftar.'];
    }
    
    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user
    $stmt = $pdo->prepare("INSERT INTO users (email, password_hash, nama_lengkap, jabatan, no_pegawai) VALUES (?, ?, ?, ?, ?)");
    try {
        $stmt->execute([$email, $password_hash, $nama_lengkap, $jabatan, $no_pegawai]);
        return ['success' => true, 'message' => 'Registrasi berhasil.', 'user_id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Gagal mendaftarkan user: ' . $e->getMessage()];
    }
}

