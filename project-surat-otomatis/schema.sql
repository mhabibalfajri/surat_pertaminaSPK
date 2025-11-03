CREATE DATABASE IF NOT EXISTS surat
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE surat;

CREATE TABLE IF NOT EXISTS inspeksi (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nomor_inspeksi VARCHAR(100) NOT NULL,
  tanggal_inspeksi DATE NOT NULL,
  nama_perangkat VARCHAR(200) NOT NULL,
  identifier VARCHAR(200) NOT NULL,
  pemilik VARCHAR(200) NOT NULL,
  area_kerja VARCHAR(200) NOT NULL,

  -- File surat dari pihak lain yang akan dibalas (path/filename)
  file_surat_pihak_lain VARCHAR(255),

  body_perangkat_hasil ENUM('OK','NOK') NOT NULL,
  body_perangkat_keterangan TEXT,
  charger_baterai_hasil ENUM('OK','NOK') NOT NULL,
  charger_baterai_keterangan TEXT,
  software_hasil ENUM('OK','NOK') NOT NULL,
  software_keterangan TEXT,

  hasil_final ENUM('LAYAK','TIDAK LAYAK') NOT NULL,
  catatan TEXT,

  berlaku_mulai DATE NOT NULL,
  berlaku_selesai DATE NOT NULL,

  nama_teknisi VARCHAR(150) NOT NULL,
  nama_hse VARCHAR(150) NOT NULL,
  nopek_hse VARCHAR(50) NOT NULL,

  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  diupdate_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel untuk riwayat perubahan surat
CREATE TABLE IF NOT EXISTS riwayat_surat (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  surat_id INT UNSIGNED NOT NULL,
  aksi ENUM('CREATE','UPDATE','DELETE','VIEW','DOWNLOAD') NOT NULL,
  deskripsi TEXT,
  user_ip VARCHAR(45),
  user_agent TEXT,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  file_surat_pihak_lain VARCHAR(255),
  FOREIGN KEY (surat_id) REFERENCES inspeksi(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
CREATE INDEX idx_inspeksi_nomor ON inspeksi(nomor_inspeksi);
CREATE INDEX idx_inspeksi_tanggal ON inspeksi(tanggal_inspeksi);
CREATE INDEX idx_inspeksi_pemilik ON inspeksi(pemilik);
CREATE INDEX idx_riwayat_surat_id ON riwayat_surat(surat_id);
CREATE INDEX idx_riwayat_aksi ON riwayat_surat(aksi);
CREATE INDEX idx_users_email ON users(email);

-- Insert user default untuk testing (password: admin123)
-- Email: admin@pertamina.com
-- Password: admin123
-- Catatan: Hash password ini adalah placeholder. Jalankan setup_user.php untuk generate hash yang benar
-- atau update password_hash setelah membuat user dengan password_hash yang dihasilkan dari PHP password_hash()
INSERT INTO users (email, password_hash, nama_lengkap, jabatan) 
VALUES ('admin@pertamina.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'Admin Sistem');


