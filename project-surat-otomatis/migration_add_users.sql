-- migration_add_users.sql
-- Script untuk menambahkan tabel users ke database yang sudah ada
-- Jalankan script ini jika tabel inspeksi sudah ada

USE surat;

-- Tabel untuk pengguna dengan autentikasi email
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

-- Index untuk performa
-- Catatan: Jika index sudah ada, baris ini akan error. Hapus baris ini jika sudah pernah dijalankan
CREATE INDEX idx_users_email ON users(email);

-- Insert user default untuk testing (password: admin123)
-- Email: admin@pertamina.com
-- Password: admin123
-- Catatan: Hash password ini adalah placeholder. Jalankan setup_user.php untuk generate hash yang benar
-- atau update password_hash setelah membuat user dengan password_hash yang dihasilkan dari PHP password_hash()
-- 
-- Hapus baris INSERT di bawah jika user sudah ada dan gunakan setup_user.php untuk update password
INSERT IGNORE INTO users (email, password_hash, nama_lengkap, jabatan) 
VALUES ('admin@pertamina.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'Admin Sistem');

