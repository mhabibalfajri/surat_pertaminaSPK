<?php
// setup_user.php - Script untuk setup user default
// Jalankan script ini sekali setelah menjalankan schema.sql

require_once __DIR__ . '/config.php';

try {
    // Check if admin user already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = 'admin@pertamina.com'");
    $stmt->execute();
    $existing = $stmt->fetch();
    
    if ($existing) {
        echo "User admin@pertamina.com sudah ada. Mengupdate password...\n";
        $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
        $updateStmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE email = 'admin@pertamina.com'");
        $updateStmt->execute([$password_hash]);
        echo "Password berhasil diupdate!\n";
    } else {
        echo "Membuat user admin default...\n";
        $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (email, password_hash, nama_lengkap, jabatan) VALUES (?, ?, ?, ?)");
        $stmt->execute(['admin@pertamina.com', $password_hash, 'Administrator', 'Admin Sistem']);
        echo "User admin berhasil dibuat!\n";
    }
    
    echo "\nKredensial login:\n";
    echo "Email: admin@pertamina.com\n";
    echo "Password: admin123\n";
    echo "\nJangan lupa untuk mengganti password setelah login pertama kali!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

