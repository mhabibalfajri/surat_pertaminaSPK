<?php
// index.php
require_once __DIR__ . '/auth.php';
requireLogin();

$pageTitle = 'Form Berita Acara Inspeksi';
$pageIcon = 'fas fa-plus-circle text-primary';
$pageSubtitle = 'Buat surat inspeksi perangkat komputer baru';
$pageActions = '
  <a href="history.php" class="btn btn-outline-primary">
    <i class="fas fa-history me-1"></i>Riwayat Surat
  </a>
';

include 'includes/header.php';
?>

<!-- Tambahkan link Google Fonts untuk font yang lebih elegan -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
  /* ======== HEADER STYLE ======== */
  .pertamina-logo {
    height: 55px;
    width: auto;
    object-fit: contain;
  }

  .brand-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 5px 0;
  }

  .header-gradient {
    height: 5px;
    width: 100%;
    background: linear-gradient(to right, #0066ff, #ff4b4b);
  }

  /* ======== STYLE HALAMAN ======== */
  body {
    font-family: 'Inter', sans-serif; /* Font modern dan profesional */
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); /* Background gradien smooth */
    color: #334155;
    line-height: 1.6;
    margin: 0;
    padding: 0;
  }

  .container {
    max-width: 1200px; /* Diperbesar untuk lebih luas */
    margin: 80px auto 120px auto; /* Margin atas dikurangi untuk menaikkan tampilan */
    background: #ffffff;
    padding: 60px 70px;
    border-radius: 20px; /* Border radius lebih besar untuk kesan modern */
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1); /* Shadow lebih halus dan dalam */
    transition: all 0.3s ease; /* Transisi smooth */
  }

  .page-title {
    text-align: center;
    margin-bottom: 50px;
  }

  .page-title h1 {
    font-size: 2.5rem; /* Ukuran font diperbesar */
    color: #1e293b;
    margin-bottom: 15px;
    font-weight: 700;
    letter-spacing: -0.5px; /* Spacing untuk kesan elegan */
  }

  .page-title p {
    color: #64748b;
    font-size: 1.1rem;
    font-weight: 400;
  }

  /* ======== FORM ======== */
  form {
    margin-top: 20px;
  }

  form label {
    font-weight: 600;
    color: #374151; /* Warna label lebih gelap untuk kontras */
    margin-bottom: 8px;
    display: block;
    font-size: 1rem;
  }

  form input,
  form select,
  form textarea {
    width: 100%;
    padding: 14px 18px; /* Padding diperbesar */
    border: 2px solid #e5e7eb; /* Border lebih tebal dan smooth */
    border-radius: 12px; /* Border radius lebih besar */
    font-size: 1rem;
    transition: all 0.3s ease; /* Transisi smooth */
    background-color: #f9fafb;
    box-sizing: border-box;
  }

  form input:focus,
  form select:focus,
  form textarea:focus {
    border-color: #3b82f6; /* Warna fokus biru smooth */
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); /* Shadow fokus halus */
    background-color: #fff;
    outline: none;
  }

  .grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); /* Kolom diperbesar */
    gap: 30px 40px; /* Gap diperbesar */
  }

  .full {
    grid-column: 1 / -1;
  }

  fieldset {
    border: 2px solid #e5e7eb; /* Border lebih tebal */
    border-radius: 16px; /* Border radius lebih besar */
    padding: 30px 25px;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); /* Background gradien halus */
    margin: 0;
  }

  legend {
    font-weight: 700;
    color: #3b82f6; /* Warna biru smooth */
    font-size: 1.2rem;
    padding: 0 15px;
    background: #ffffff; /* Background putih untuk kontras */
    border-radius: 8px;
    margin-bottom: 20px;
  }

  .actions {
    display: flex;
    justify-content: center;
    gap: 30px; /* Gap diperbesar */
    margin-top: 50px;
  }

  .actions button {
    border: none;
    padding: 16px 40px; /* Padding diperbesar */
    border-radius: 12px; /* Border radius lebih besar */
    font-weight: 600;
    cursor: pointer;
    font-size: 1.1rem;
    transition: all 0.3s ease; /* Transisi smooth */
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .actions .pdf {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8); /* Gradien biru smooth */
    color: #fff;
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
  }

  .actions .word {
    background: linear-gradient(135deg, #10b981, #059669); /* Gradien hijau smooth */
    color: #fff;
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
  }

  .actions .pdf:hover {
    transform: translateY(-2px); /* Efek hover naik */
    box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
  }

  .actions .word:hover {
    transform: translateY(-2px); /* Efek hover naik */
    box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
  }

  /* Tambahkan efek untuk input file */
  input[type="file"] {
    padding: 10px;
    border: 2px dashed #cbd5e1;
    background: #f9fafb;
  }

  input[type="file"]:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
  }

  /* Responsif */
  @media (max-width: 768px) {
    .container {
      padding: 40px 30px;
      margin: 60px auto 80px auto; /* Margin atas dikurangi untuk mobile */
    }

    .page-title h1 {
      font-size: 2rem;
    }

    .grid {
      grid-template-columns: 1fr;
      gap: 20px;
    }

    .actions {
      flex-direction: column;
      gap: 15px;
    }

    .actions button {
      width: 100%;
      max-width: 300px;
    }
  }

  /* Animasi fade-in untuk container */
  .container {
    animation: fadeIn 0.8s ease-in-out;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
</style>

<!-- ======== ISI HALAMAN ======== -->
<div class="container">
  <div class="page-title">
    <h1><i class="<?= $pageIcon ?>"></i> <?= $pageTitle ?></h1>
    <p><?= $pageSubtitle ?></p>
  </div>

  <form action="generate_document.php" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
    <div class="grid">
      <!-- Informasi Umum -->
      <div>
        <label for="nomor_inspeksi">Nomor Inspeksi</label>
        <input type="text" id="nomor_inspeksi" name="nomor_inspeksi" required>
      </div>

      <div>
        <label for="tanggal_inspeksi">Tanggal Inspeksi</label>
        <input type="date" id="tanggal_inspeksi" name="tanggal_inspeksi" required>
      </div>

      <div>
        <label for="nama_perangkat">Nama Perangkat</label>
        <input type="text" id="nama_perangkat" name="nama_perangkat" required>
      </div>

      <div>
        <label for="identifier">Identifier (Serial Number, dll.)</label>
        <input type="text" id="identifier" name="identifier" required>
      </div>

      <div>
        <label for="pemilik">Pemilik / Penanggung Jawab</label>
        <input type="text" id="pemilik" name="pemilik" required>
      </div>

      <div>
        <label for="area_kerja">Area Kerja</label>
        <input type="text" id="area_kerja" name="area_kerja" required>
      </div>

      <!-- Upload File -->
      <div class="full">
        <label for="file_surat_pihak_lain">File Surat Pihak Lain (opsional)</label>
        <input type="file" id="file_surat_pihak_lain" name="file_surat_pihak_lain" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
      </div>

      <!-- Hasil Inspeksi -->
      <div class="full">
        <fieldset>
          <legend>Hasil Inspeksi Per Parameter</legend>
          <div class="grid">
            <div>
              <label>Body Perangkat - Hasil</label>
              <select name="body_perangkat_hasil" required>
                <option value="">-- Pilih --</option>
                <option value="OK">OK</option>
                <option value="NOK">NOK</option>
              </select>
            </div>
            <div>
              <label>Body Perangkat - Keterangan</label>
              <input type="text" name="body_perangkat_keterangan" placeholder="Opsional">
            </div>

            <div>
              <label>Charger & Baterai - Hasil</label>
              <select name="charger_baterai_hasil" required>
                <option value="">-- Pilih --</option>
                <option value="OK">OK</option>
                <option value="NOK">NOK</option>
              </select>
            </div>
            <div>
              <label>Charger & Baterai - Keterangan</label>
              <input type="text" name="charger_baterai_keterangan" placeholder="Opsional">
            </div>

            <div>
              <label>Software - Hasil</label>
              <select name="software_hasil" required>
                <option value="">-- Pilih --</option>
                <option value="OK">OK</option>
                <option value="NOK">NOK</option>
              </select>
            </div>
            <div>
              <label>Software - Keterangan</label>
              <input type="text" name="software_keterangan" placeholder="Opsional">
            </div>
          </div>
        </fieldset>
      </div>

      <!-- Hasil Akhir -->
      <div>
        <label for="hasil_final">Hasil Inspeksi Final</label>
        <select id="hasil_final" name="hasil_final" required>
          <option value="">-- Pilih --</option>
          <option value="LAYAK">LAYAK</option>
          <option value="TIDAK LAYAK">TIDAK LAYAK</option>
        </select>
      </div>

      <div>
        <label for="catatan">Catatan (opsional)</label>
        <textarea id="catatan" name="catatan" rows="3" placeholder="Tambahkan catatan tambahan..."></textarea>
      </div>

      <div>
        <label for="berlaku_mulai">Masa Berlaku - Mulai</label>
        <input type="date" id="berlaku_mulai" name="berlaku_mulai" required>
      </div>

      <div>
        <label for="berlaku_selesai">Masa Berlaku - Selesai</label>
        <input type="date" id="berlaku_selesai" name="berlaku_selesai" required>
      </div>

      <!-- Petugas -->
      <div>
        <label for="nama_teknisi">Nama Teknisi Komputer</label>
        <input type="text" id="nama_teknisi" name="nama_teknisi" required>
      </div>

      <div>
        <label for="nama_hse">Nama Petugas Safety - HSE</label>
        <input type="text" id="nama_hse" name="nama_hse" required>
      </div>

      <div>
        <label for="nopek_hse">Nopek Petugas Safety</label>
        <input type="text" id="nopek_hse" name="nopek_hse" required>
      </div>

      <!-- Tombol -->
      <div class="full">
        <div class="actions">
          <button class="pdf" type="submit" name="output" value="pdf" formaction="generate_document.php?paper=A4">PDF A4</button>
          <button class="pdf" type="submit" name="output" value="pdf" formaction="generate_document.php?paper=F4">PDF F4</button>
          <button class="word" type="submit" name="output" value="word" formaction="generate_document.php?paper=A4">Word A4</button>
          <button class="word" type="submit" name="output" value="word" formaction="generate_document.php?paper=F4">Word F4</button>
        </div>
      </div>
    </div>
  </form>
</div>

<?php include 'includes/footer.php'; ?>
