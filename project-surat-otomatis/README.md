# Sistem Surat Inspeksi Otomatis Pertamina

Sistem web untuk membuat, mengelola, dan melacak berita acara inspeksi perangkat komputer di Pertamina RU II Production Sei Pakning.

## 🚀 Fitur Utama

### ✅ **CRUD Lengkap**
- **Create**: Buat surat inspeksi baru
- **Read**: Lihat detail dan riwayat surat
- **Update**: Edit surat yang sudah ada
- **Delete**: Hapus surat dengan konfirmasi

### 📄 **Generator Dokumen**
- Export ke format **PDF** dan **Word (.docx)**
- Format sesuai template resmi Pertamina
- Download langsung dari riwayat surat

### 📊 **Riwayat & Pelacakan**
- Halaman riwayat dengan pencarian dan pagination
- Log aktivitas lengkap (CREATE, UPDATE, DELETE, VIEW, DOWNLOAD)
- Status surat (Aktif/Kadaluarsa)
- Statistik real-time

### 📈 **Laporan & Dashboard**
- Dashboard dengan statistik lengkap
- Grafik per bulan dan area kerja
- Persentase kelayakan perangkat
- Data visual dengan progress bars

### 🎨 **UI/UX Modern**
- **Layout Responsif** dengan sidebar, navbar, dan header yang konsisten
- **Design System** dengan warna dan komponen yang seragam
- **Mobile-First** approach untuk semua device
- **Interactive Elements** dengan animasi dan transisi halus

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP 7.4+
- **Database**: MySQL 8.0
- **Frontend**: Bootstrap 5, Font Awesome
- **PDF Generation**: FPDF
- **Word Generation**: PhpOffice/PhpWord
- **Dependency Management**: Composer

## 📁 Struktur File

```
project-surat-otomatis/
├── includes/
│   ├── header.php              # Komponen header dengan navbar & sidebar
│   └── footer.php              # Komponen footer dengan scripts
├── assets/
│   ├── style.css               # Custom CSS dengan design system
│   └── favicon.ico             # Favicon aplikasi
├── vendor/                     # Composer dependencies
├── config.php                  # Database configuration
├── schema.sql                  # Database schema
├── index.php                   # Form buat surat baru
├── generate_document.php       # Generator PDF/Word
├── history.php                 # Halaman riwayat surat
├── detail.php                  # Detail surat
├── edit.php                    # Edit surat
├── reports.php                 # Laporan & statistik
├── composer.json               # Dependencies
└── README.md                   # Dokumentasi
```

## 🎨 Design System

### **Layout Components**
- **Navbar**: Fixed top navigation dengan brand dan user menu
- **Sidebar**: Collapsible sidebar dengan navigation utama
- **Page Header**: Dynamic header dengan title, subtitle, dan actions
- **Main Content**: Responsive content area dengan proper spacing
- **Footer**: Fixed footer dengan informasi sistem

### **Color Palette**
- **Primary**: #0d6efd (Bootstrap Blue)
- **Success**: #198754 (Green)
- **Warning**: #ffc107 (Yellow)
- **Danger**: #dc2626 (Red)
- **Info**: #0dcaf0 (Cyan)
- **Muted**: #6b7280 (Gray)

### **Typography**
- **Font Family**: Inter (Google Fonts)
- **Font Weights**: 400 (Regular), 500 (Medium), 600 (Semi Bold), 700 (Bold)
- **Font Sizes**: Responsive scale dari 0.875rem hingga 1.75rem

### **Components**
- **Cards**: Rounded corners dengan subtle shadows
- **Buttons**: Hover effects dengan transform dan shadow
- **Tables**: Hover states dengan alternating row colors
- **Forms**: Focus states dengan color transitions
- **Alerts**: Left border indicators dengan background tints

## 🗄️ Database Schema

### Tabel `inspeksi`
Menyimpan data surat inspeksi dengan field lengkap sesuai template.

### Tabel `riwayat_surat`
Mencatat semua aktivitas pada surat (CREATE, UPDATE, DELETE, VIEW, DOWNLOAD).

## 🚀 Instalasi & Setup

### 1. Prerequisites
- XAMPP (PHP 7.4+, MySQL 8.0)
- Composer
- Web browser

### 2. Setup Database
```sql
-- Jalankan file schema.sql di phpMyAdmin atau MySQL CLI
source schema.sql
```

### 3. Install Dependencies
```bash
composer install
```

### 4. Konfigurasi
Edit `config.php` jika diperlukan:
```php
$DB_HOST = '127.0.0.1';
$DB_NAME = 'db_surat';
$DB_USER = 'root';
$DB_PASS = '';
```

### 5. Akses Aplikasi
Buka browser dan akses: `http://localhost/surat_pertaminaSPK/project-surat-otomatis/`

## 📋 Cara Penggunaan

### 1. Buat Surat Baru
- Buka `index.php`
- Isi form dengan data lengkap
- Pilih format output (PDF/Word)
- Klik "Generate Document"

### 2. Kelola Riwayat
- Akses `history.php`
- Lihat daftar surat dengan pagination
- Gunakan fitur pencarian
- Download ulang dokumen
- Edit atau hapus surat

### 3. Lihat Detail
- Klik tombol "Lihat Detail" di riwayat
- Lihat informasi lengkap surat
- Akses riwayat aktivitas
- Download dokumen

### 4. Edit Surat
- Klik tombol "Edit" di riwayat atau detail
- Ubah data yang diperlukan
- Simpan perubahan
- Riwayat akan tercatat otomatis

### 5. Lihat Laporan
- Akses `reports.php`
- Lihat statistik dan grafik
- Monitor performa sistem

## 🔧 Fitur Teknis

### **Layout System**
- **Component-Based**: Header dan footer sebagai komponen reusable
- **Responsive Grid**: Bootstrap grid system untuk layout yang fleksibel
- **CSS Variables**: Konsistensi warna dan spacing dengan CSS custom properties
- **Mobile Optimization**: Sidebar collapse dan responsive navigation

### **Logging System**
- Semua aktivitas tercatat dengan timestamp
- IP address dan user agent tracking
- Deskripsi aktivitas yang detail

### **Security Features**
- Input validation dan sanitization
- SQL injection prevention dengan PDO
- XSS protection dengan htmlspecialchars

### **Performance**
- Database indexing untuk query cepat
- Pagination untuk data besar
- Optimized queries
- CSS dan JS minification ready

## 📱 Responsive Design
- **Mobile-First**: Design dimulai dari mobile dan scale up
- **Breakpoints**: 
  - Mobile: < 768px (sidebar collapsed)
  - Tablet: 768px - 1024px
  - Desktop: > 1024px (sidebar expanded)
- **Touch-Friendly**: Button sizes dan spacing yang optimal untuk touch

## 🎨 UI/UX Features
- **Modern Dashboard**: Clean design dengan card-based layout
- **Intuitive Navigation**: Sidebar dengan active states dan icons
- **Color-Coded Status**: Badge system untuk status yang mudah dibaca
- **Progress Visualization**: Progress bars untuk data visualisasi
- **Modal Confirmations**: Confirmation dialogs untuk aksi berbahaya
- **Real-time Clock**: Live clock di sidebar footer
- **Back to Top**: Floating button untuk navigasi cepat

## 🔄 Workflow
1. **Input** → Form buat surat baru dengan validasi real-time
2. **Process** → Validasi dan simpan ke database dengan logging
3. **Generate** → Buat dokumen PDF/Word dengan template yang konsisten
4. **Track** → Log aktivitas ke riwayat dengan detail lengkap
5. **Manage** → Edit, hapus, atau download ulang dengan konfirmasi
6. **Report** → Lihat statistik dan analisis dengan visualisasi yang menarik

## 📞 Support
Untuk pertanyaan atau bantuan teknis, silakan hubungi tim IT Pertamina RU II Production Sei Pakning.

---
**© 2025 Pertamina RU II Production Sei Pakning - Sistem Surat Inspeksi Otomatis**