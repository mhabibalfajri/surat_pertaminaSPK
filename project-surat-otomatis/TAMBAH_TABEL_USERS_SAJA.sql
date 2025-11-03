-- =====================================================
-- TAMBAH TABEL USERS KE DATABASE YANG SUDAH ADA
-- =====================================================
-- File ini HANYA menambahkan tabel users
-- Untuk database "surat" yang sudah punya tabel inspeksi dan riwayat_surat
-- =====================================================
-- CARA PAKAI:
-- 1. Buka phpMyAdmin (http://localhost/phpmyadmin)
-- 2. Pilih database "surat" di sidebar kiri
-- 3. Klik tab "SQL" di bagian atas
-- 4. Copy paste SEMUA isi file ini (Ctrl+A lalu Ctrl+V)
-- 5. Klik tombol "Go" atau tekan F5
-- 6. Selesai! Tabel users akan ditambahkan
-- =====================================================

USE surat;

-- =====================================================
-- HAPUS TABEL USERS LAMA (Jika ada tablespace error)
-- =====================================================
-- Hapus tabel users jika sudah ada tapi bermasalah
DROP TABLE IF EXISTS users;

-- =====================================================
-- BUAT TABEL USERS BARU
-- =====================================================
CREATE TABLE users (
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

-- =====================================================
-- BUAT INDEX UNTUK PERFORMA
-- =====================================================
CREATE INDEX idx_users_email ON users(email);

-- =====================================================
-- TAMBAH USER ADMIN DEFAULT
-- =====================================================
-- User admin default untuk login
-- Email: admin@pertamina.com
-- Password: admin123
-- 
-- PENTING: Password hash ini adalah placeholder
-- Setelah menjalankan script ini, WAJIB jalankan setup_user.php
-- untuk mengupdate password dengan hash yang benar
INSERT INTO users (email, password_hash, nama_lengkap, jabatan) 
VALUES (
  'admin@pertamina.com', 
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
  'Administrator', 
  'Admin Sistem'
);

-- =====================================================
-- SELESAI!
-- =====================================================
-- Tabel users sudah berhasil ditambahkan ke database surat
-- 
-- Langkah selanjutnya:
-- 
-- 1. Setup Password Admin (WAJIB!)
--    Akses: http://localhost/surat_pertaminaSPK/project-surat-otomatis/setup_user.php
--    (Untuk memastikan password admin di-hash dengan benar agar bisa login)
--
-- 2. Login ke Sistem
--    URL: http://localhost/surat_pertaminaSPK/project-surat-otomatis/login.php
--    Email: admin@pertamina.com
--    Password: admin123
--
-- 3. Setelah login, semua fitur autentikasi siap digunakan:
--    - Lihat/edit profil (profile.php)
--    - Ubah password (settings.php)
--    - Logout (logout.php)
-- =====================================================

