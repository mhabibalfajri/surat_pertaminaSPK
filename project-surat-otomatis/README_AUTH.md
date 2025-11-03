# Panduan Autentikasi Sistem

Sistem ini menggunakan autentikasi berbasis email dan password.

## Setup Awal

### Untuk Database Baru (Belum Ada Tabel)
Jika database masih kosong, jalankan `schema.sql` lengkap:
```sql
source schema.sql
```

### Untuk Database yang Sudah Ada (Tabel Inspeksi Sudah Ada)
Jika tabel `inspeksi` sudah ada dan Anda hanya perlu menambahkan tabel `users`:

**Opsi 1: Menggunakan PHP Script (Direkomendasikan)**
Akses di browser:
```
http://localhost/surat_pertaminaSPK/project-surat-otomatis/add_users_table.php
```

Script ini akan:
- Membuat tabel `users` jika belum ada
- Membuat index yang diperlukan
- Membuat/mengupdate user admin default dengan password yang benar

**Opsi 2: Menggunakan SQL Migration**
Jalankan file `migration_add_users.sql` di phpMyAdmin:
```sql
source migration_add_users.sql
```

Kemudian jalankan `setup_user.php` untuk memastikan password hash benar.

### Setup User Default (Jika Belum)
Jika tabel `users` sudah ada tetapi belum ada user, atau perlu update password:
```
http://localhost/surat_pertaminaSPK/project-surat-otomatis/setup_user.php
```

Atau melalui command line:
```bash
php setup_user.php
```

### 3. Login
Akses halaman login:
```
http://localhost/surat_pertaminaSPK/project-surat-otomatis/login.php
```

**Kredensial Default:**
- Email: `admin@pertamina.com`
- Password: `admin123`

⚠️ **PENTING:** Ganti password default setelah login pertama kali melalui halaman Pengaturan!

## Fitur Autentikasi

### Halaman yang Tersedia
1. **Login** (`login.php`) - Halaman masuk ke sistem
2. **Profil** (`profile.php`) - Lihat dan edit profil pengguna
3. **Pengaturan** (`settings.php`) - Ubah password dan pengaturan akun
4. **Logout** (`logout.php`) - Keluar dari sistem

### Proteksi Halaman
Semua halaman utama dilindungi dengan autentikasi:
- `index.php` - Form buat surat
- `history.php` - Riwayat surat
- `detail.php` - Detail surat
- `edit.php` - Edit surat
- `reports.php` - Laporan dan statistik
- `generate_document.php` - Generate dokumen

Jika user belum login, akan otomatis diarahkan ke halaman login.

## Menambah User Baru

Untuk menambah user baru, gunakan fungsi `registerUser()` di file `auth.php` atau langsung insert ke database dengan password yang di-hash:

```php
<?php
require_once 'config.php';

$email = 'user@pertamina.com';
$password = 'password123';
$password_hash = password_hash($password, PASSWORD_DEFAULT);
$nama_lengkap = 'Nama Lengkap';

$stmt = $pdo->prepare("INSERT INTO users (email, password_hash, nama_lengkap, jabatan) VALUES (?, ?, ?, ?)");
$stmt->execute([$email, $password_hash, $nama_lengkap, 'Jabatan']);
?>
```

## Struktur Tabel Users

```sql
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
);
```

