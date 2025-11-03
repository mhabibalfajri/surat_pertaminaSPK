<?php
// add_users_table.php
// Script untuk menambahkan tabel users ke database yang sudah ada
// Jalankan script ini melalui browser atau command line

require_once __DIR__ . '/config.php';

try {
    echo "<h2>Migration: Menambahkan Tabel Users</h2>\n";
    echo "<pre>\n";
    
    // Create users table
    $createTableSQL = "
    CREATE TABLE IF NOT EXISTS users (
      id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      email VARCHAR(255) NOT NULL UNIQUE,
      password_hash VARCHAR(255) NOT NULL,
      nama_lengkap VARCHAR(200) NOT NULL,
      jabatan VARCHAR(100),
      no_pegawai VARCHAR(50),
      telepon VARCHAR(20),
      foto_profil VARCHAR(255),
      aktif ENUM('Y','N') DEFAULT 'Y',
      dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      diupdate_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      terakhir_login TIMESTAMP NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    
    $pdo->exec($createTableSQL);
    echo "✓ Tabel users berhasil dibuat\n";
    
    // Create index (check if exists first)
    try {
        $checkIndex = $pdo->query("SHOW INDEX FROM users WHERE Key_name = 'idx_users_email'");
        if ($checkIndex->rowCount() == 0) {
            $pdo->exec("CREATE INDEX idx_users_email ON users(email)");
            echo "✓ Index idx_users_email berhasil dibuat\n";
        } else {
            echo "⚠ Index idx_users_email sudah ada (dilewati)\n";
        }
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate key name') !== false || strpos($e->getMessage(), 'already exists') !== false) {
            echo "⚠ Index idx_users_email sudah ada (dilewati)\n";
        } else {
            // Try to create anyway if check failed
            try {
                $pdo->exec("CREATE INDEX idx_users_email ON users(email)");
                echo "✓ Index idx_users_email berhasil dibuat\n";
            } catch (PDOException $e2) {
                echo "⚠ Index idx_users_email gagal dibuat: " . $e2->getMessage() . " (dilewati)\n";
            }
        }
    }
    
    // Check if admin user exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = 'admin@pertamina.com'");
    $stmt->execute();
    $existing = $stmt->fetch();
    
    if (!$existing) {
        // Insert default admin user
        $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (email, password_hash, nama_lengkap, jabatan) VALUES (?, ?, ?, ?)");
        $stmt->execute(['admin@pertamina.com', $password_hash, 'Administrator', 'Admin Sistem']);
        echo "✓ User admin default berhasil dibuat\n";
    } else {
        // Update password for existing admin user
        $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
        $updateStmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE email = 'admin@pertamina.com'");
        $updateStmt->execute([$password_hash]);
        echo "✓ Password user admin berhasil diupdate\n";
    }
    
    echo "\n✅ Migration berhasil!\n\n";
    echo "Kredensial login:\n";
    echo "Email: admin@pertamina.com\n";
    echo "Password: admin123\n";
    echo "\n";
    echo "<a href='login.php'>Klik di sini untuk login</a>\n";
    
    echo "</pre>\n";
    
} catch (PDOException $e) {
    echo "<pre>\n";
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "</pre>\n";
}

