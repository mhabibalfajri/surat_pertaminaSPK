<?php
// generate_document.php

require_once __DIR__ . '/auth.php';
requireLogin();
require __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Shared\Converter;

// Fungsi untuk mencatat riwayat
function logRiwayat($pdo, $surat_id, $aksi, $deskripsi = '') {
    $stmt = $pdo->prepare("INSERT INTO riwayat_surat (surat_id, aksi, deskripsi, user_ip, user_agent) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $surat_id,
        $aksi,
        $deskripsi,
        $_SERVER['REMOTE_ADDR'] ?? '',
        $_SERVER['HTTP_USER_AGENT'] ?? ''
    ]);
}

function post($key, $default = '')
{
    return isset($_POST[$key]) ? trim((string)$_POST[$key]) : $default;
}

// Handle edit mode (load existing data)
$editMode = isset($_GET['id']);
$suratData = null;

if ($editMode) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM inspeksi WHERE id = ?");
    $stmt->execute([$id]);
    $suratData = $stmt->fetch();
    
    if (!$suratData) {
        http_response_code(404);
        echo 'Surat tidak ditemukan.';
        exit;
    }
    
    // Log download/view
    $output = $_GET['output'] ?? 'pdf';
    $paper = strtoupper($_GET['paper'] ?? 'A4');
    logRiwayat($pdo, $id, 'DOWNLOAD', "Surat {$suratData['nomor_inspeksi']} didownload sebagai {$output}");
}

// Get data from form or existing record
if ($editMode) {
    $nomor_inspeksi = $suratData['nomor_inspeksi'];
    $tanggal_inspeksi = $suratData['tanggal_inspeksi'];
    $nama_perangkat = $suratData['nama_perangkat'];
    $identifier = $suratData['identifier'];
    $pemilik = $suratData['pemilik'];
    $area_kerja = $suratData['area_kerja'];
    $file_surat_pihak_lain = $suratData['file_surat_pihak_lain'] ?? '';

    $body_perangkat_hasil = $suratData['body_perangkat_hasil'];
    $body_perangkat_keterangan = $suratData['body_perangkat_keterangan'];
    $charger_baterai_hasil = $suratData['charger_baterai_hasil'];
    $charger_baterai_keterangan = $suratData['charger_baterai_keterangan'];
    $software_hasil = $suratData['software_hasil'];
    $software_keterangan = $suratData['software_keterangan'];

    $hasil_final = $suratData['hasil_final'];
    $catatan = $suratData['catatan'];

    $berlaku_mulai = $suratData['berlaku_mulai'];
    $berlaku_selesai = $suratData['berlaku_selesai'];

    $nama_teknisi = $suratData['nama_teknisi'];
    $nama_hse = $suratData['nama_hse'];
    $nopek_hse = $suratData['nopek_hse'];

    $output = $_GET['output'] ?? 'pdf';
    $paper = strtoupper($_GET['paper'] ?? 'A4');
} else {
    $nomor_inspeksi = post('nomor_inspeksi');
    $tanggal_inspeksi = post('tanggal_inspeksi');
    $nama_perangkat = post('nama_perangkat');
    $identifier = post('identifier');
    $pemilik = post('pemilik');
    $area_kerja = post('area_kerja');

    // Handle upload file surat pihak lain
    $file_surat_pihak_lain = '';
    if (!empty($_FILES['file_surat_pihak_lain']['name'])) {
        $uploadDir = __DIR__ . '/uploads';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }
        $original = basename($_FILES['file_surat_pihak_lain']['name']);
        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $allowed = ['pdf','doc','docx','jpg','jpeg','png'];
        if (in_array($ext, $allowed)) {
            $safeName = 'surat_pihak_lain_' . time() . '_' . preg_replace('/[^A-Za-z0-9_\.-]/', '_', $original);
            $targetPath = $uploadDir . '/' . $safeName;
            if (move_uploaded_file($_FILES['file_surat_pihak_lain']['tmp_name'], $targetPath)) {
                $file_surat_pihak_lain = 'uploads/' . $safeName;
            }
        }
    }

    $body_perangkat_hasil = post('body_perangkat_hasil');
    $body_perangkat_keterangan = post('body_perangkat_keterangan');
    $charger_baterai_hasil = post('charger_baterai_hasil');
    $charger_baterai_keterangan = post('charger_baterai_keterangan');
    $software_hasil = post('software_hasil');
    $software_keterangan = post('software_keterangan');

    $hasil_final = post('hasil_final');
    $catatan = post('catatan');

    $berlaku_mulai = post('berlaku_mulai');
    $berlaku_selesai = post('berlaku_selesai');

    $nama_teknisi = post('nama_teknisi');
    $nama_hse = post('nama_hse');
    $nopek_hse = post('nopek_hse');

    $output = post('output', 'pdf');
    $paper = strtoupper(post('paper', 'A4'));
}

// Validasi sederhana
$required = [
    $nomor_inspeksi, $tanggal_inspeksi, $nama_perangkat, $identifier,
    $pemilik, $area_kerja, $body_perangkat_hasil, $charger_baterai_hasil,
    $software_hasil, $hasil_final, $berlaku_mulai, $berlaku_selesai,
    $nama_teknisi, $nama_hse, $nopek_hse
];

foreach ($required as $val) {
    if ($val === '') {
        http_response_code(422);
        echo 'Form tidak lengkap. Silakan kembali dan lengkapi semua field wajib.';
        exit;
    }
}

// Only save to database if not in edit mode
if (!$editMode) {
    try {
        $stmt = $pdo->prepare("
        INSERT INTO inspeksi (
            nomor_inspeksi, tanggal_inspeksi, nama_perangkat, identifier,
            pemilik, area_kerja, file_surat_pihak_lain,
            body_perangkat_hasil, body_perangkat_keterangan,
            charger_baterai_hasil, charger_baterai_keterangan,
            software_hasil, software_keterangan,
            hasil_final, catatan,
            berlaku_mulai, berlaku_selesai,
            nama_teknisi, nama_hse, nopek_hse
        ) VALUES (
            :nomor_inspeksi, :tanggal_inspeksi, :nama_perangkat, :identifier,
            :pemilik, :area_kerja, :file_surat_pihak_lain,
            :body_perangkat_hasil, :body_perangkat_keterangan,
            :charger_baterai_hasil, :charger_baterai_keterangan,
            :software_hasil, :software_keterangan,
            :hasil_final, :catatan,
            :berlaku_mulai, :berlaku_selesai,
            :nama_teknisi, :nama_hse, :nopek_hse
        )
    ");
        $stmt->execute([
            ':nomor_inspeksi' => $nomor_inspeksi,
            ':tanggal_inspeksi' => $tanggal_inspeksi,
            ':nama_perangkat' => $nama_perangkat,
            ':identifier' => $identifier,
            ':pemilik' => $pemilik,
            ':area_kerja' => $area_kerja,
            ':file_surat_pihak_lain' => $file_surat_pihak_lain ?: null,
            ':body_perangkat_hasil' => $body_perangkat_hasil,
            ':body_perangkat_keterangan' => $body_perangkat_keterangan,
            ':charger_baterai_hasil' => $charger_baterai_hasil,
            ':charger_baterai_keterangan' => $charger_baterai_keterangan,
            ':software_hasil' => $software_hasil,
            ':software_keterangan' => $software_keterangan,
            ':hasil_final' => $hasil_final,
            ':catatan' => $catatan,
            ':berlaku_mulai' => $berlaku_mulai,
            ':berlaku_selesai' => $berlaku_selesai,
            ':nama_teknisi' => $nama_teknisi,
            ':nama_hse' => $nama_hse,
            ':nopek_hse' => $nopek_hse,
        ]);
        
        $suratId = $pdo->lastInsertId();
        logRiwayat($pdo, $suratId, 'CREATE', "Surat {$nomor_inspeksi} dibuat");
        
    } catch (Exception $e) {
        http_response_code(500);
        echo 'Gagal menyimpan ke database: ' . htmlspecialchars($e->getMessage());
        exit;
    }
}

// Format tanggal ke Indonesia
function indo_date($date)
{
    if (!$date) return '';
    $months = [
        '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
        '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
    ];
    $parts = explode('-', $date);
    if (count($parts) !== 3) return $date;
    return ltrim($parts[2], '0') . ' ' . ($months[$parts[1]] ?? $parts[1]) . ' ' . $parts[0];
}

$judul = 'BERITA ACARA INSPEKSI KONDISI PERANGKAT MASUK KILANG';
$subjudul = 'PERTAMINA RU II PRODUCTION SEI PAKNING';

if ($output === 'word') {
    // DOCX via PHPWord
    $phpWord = new PhpWord();
    $phpWord->setDefaultFontName('Arial');
    $phpWord->setDefaultFontSize(11);

    if ($paper === 'F4' || $paper === 'FOLIO') {
        $section = $phpWord->addSection([
            'pageSizeW' => Converter::cmToTwip(21.5),
            'pageSizeH' => Converter::cmToTwip(33.0),
            'marginTop' => Converter::cmToTwip(2.0),
            'marginBottom' => Converter::cmToTwip(2.0),
            'marginLeft' => Converter::cmToTwip(2.0),
            'marginRight' => Converter::cmToTwip(2.0)
        ]);
    } else {
        $section = $phpWord->addSection([
            'marginTop' => Converter::cmToTwip(2.0),
            'marginBottom' => Converter::cmToTwip(2.0),
            'marginLeft' => Converter::cmToTwip(2.0),
            'marginRight' => Converter::cmToTwip(2.0)
        ]);
    }

    // Header - Nomor Inspeksi dan Logo
    $headerTable = $section->addTable(['borderSize' => 0]);
    $headerTable->addRow();
    $cellLeft = $headerTable->addCell(5000);
    $cellLeft->addText('NOMOR INSPEKSI', ['bold' => true, 'size' => 11]);
    $cellLeft->addText($nomor_inspeksi, ['bold' => true, 'size' => 11]);
    
    $cellRight = $headerTable->addCell(5000);
    $cellRight->addText('PERTAMINA', ['bold' => true, 'size' => 20, 'color' => '0066cc'], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::END]);
    
    $section->addTextBreak(1);

    // Judul
    $section->addText($judul, ['bold' => true, 'size' => 14], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    $section->addText($subjudul, ['bold' => true, 'size' => 14], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    $section->addTextBreak(1);

    // Paragraf pembuka
    $pembuka = "Sesuai dengan rekomendasi Perihal Permohonan Penggunaan Perangkat Laptop untuk Mahasiswati Poltek Bengkalis, berikut disampaikan hasil pengecekan yang dimaksud.";
    $section->addText($pembuka, ['size' => 11], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH]);
    $section->addTextBreak(1);

    // Tanggal Inspeksi
    $section->addText('Tanggal Inspeksi: ' . indo_date($tanggal_inspeksi), ['bold' => true, 'size' => 11]);
    $section->addTextBreak(1);

    // Tabel Perangkat (5 kolom sesuai HTML)
    $tablePerangkat = $section->addTable(['borderSize' => 6, 'borderColor' => '000000', 'cellMargin' => 80]);
    
    $tablePerangkat->addRow();
    $tablePerangkat->addCell(800)->addText('NO', ['bold' => true, 'size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    $tablePerangkat->addCell(2300)->addText('NAMA' . "\n" . 'PERANGKAT', ['bold' => true, 'size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    $tablePerangkat->addCell(2700)->addText('IDENTIFIER', ['bold' => true, 'size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    $tablePerangkat->addCell(3000)->addText('PEMILIK', ['bold' => true, 'size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    $tablePerangkat->addCell(1500)->addText('AREA' . "\n" . 'MAGANG', ['bold' => true, 'size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    
    $tablePerangkat->addRow();
    $tablePerangkat->addCell(800)->addText('1', ['size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    $tablePerangkat->addCell(2300)->addText($nama_perangkat, ['size' => 10]);
    
    $cellIdentifier = $tablePerangkat->addCell(2700);
    $cellIdentifier->addText($identifier, ['size' => 10]);
    $cellIdentifier->addText('Lisensi Non Pertamina', ['size' => 10, 'italic' => true]);
    
    $tablePerangkat->addCell(3000)->addText($pemilik, ['size' => 10]);
    $tablePerangkat->addCell(1500)->addText($area_kerja, ['size' => 10]);
    
    $section->addTextBreak(1);

    // Tabel Parameter Inspeksi (5 kolom sesuai HTML)
    $tableHasil = $section->addTable(['borderSize' => 6, 'borderColor' => '000000', 'cellMargin' => 80]);
    
    $tableHasil->addRow();
    $tableHasil->addCell(500)->addText('No', ['bold' => true, 'size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    $tableHasil->addCell(1800)->addText('Parameter', ['bold' => true, 'size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    $tableHasil->addCell(1200)->addText('Perangkat', ['bold' => true, 'size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    $tableHasil->addCell(1000)->addText('Hasil', ['bold' => true, 'size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    $tableHasil->addCell(5500)->addText('Keterangan', ['bold' => true, 'size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    
    // Baris A - Body Perangkat
    $tableHasil->addRow();
    $tableHasil->addCell(500)->addText('A', ['size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    $tableHasil->addCell(1800)->addText('Body Perangkat', ['size' => 10]);
    $tableHasil->addCell(1200)->addText('P1/P2/P3', ['size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    $tableHasil->addCell(1000)->addText($body_perangkat_hasil === 'OK' ? 'OK / NOK' : 'OK / NOK', ['size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    
    $cellKetA = $tableHasil->addCell(5500);
    $cellKetA->addText('Non Intrinsically Safe', ['bold' => true, 'size' => 10]);
    $cellKetA->addText($body_perangkat_keterangan ?: 'OS dan Software tidak ada jaminan genuine', ['size' => 10]);
    
    // Baris B - Charger dan Baterai
    $tableHasil->addRow();
    $tableHasil->addCell(500)->addText('B', ['size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    $tableHasil->addCell(1800)->addText('Charger dan Baterai', ['size' => 10]);
    $tableHasil->addCell(1200)->addText('P1/P2/P3', ['size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    $tableHasil->addCell(1000)->addText($charger_baterai_hasil === 'OK' ? 'OK / NOK' : 'OK / NOK', ['size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    
    $cellKetB = $tableHasil->addCell(5500);
    $cellKetB->addText('Non Intrinsically Safe', ['bold' => true, 'size' => 10]);
    $cellKetB->addText($charger_baterai_keterangan ?: 'Tidak diperkenankan dipergunakan di luar ruangan khususnya di area kilang.', ['size' => 10]);
    
    // Baris C - Software
    $tableHasil->addRow();
    $tableHasil->addCell(500)->addText('C', ['size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    $tableHasil->addCell(1800)->addText('Software', ['size' => 10]);
    $tableHasil->addCell(1200)->addText('P1/P2/P3', ['size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    $tableHasil->addCell(1000)->addText($software_hasil === 'OK' ? 'OK / NOK' : 'OK / NOK', ['size' => 10], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
    $tableHasil->addCell(5500)->addText($software_keterangan ?: 'Tidak diperkenankan menggunakan software bajakan jika terkoneksi ke jaringan Pertamina.', ['size' => 10]);
    
    $section->addTextBreak(1);

    // Hasil Inspeksi
    $hasilText = $hasil_final === 'LAYAK' ? 
        'Hasil Inspeksi: LAYAK / TIDAK LAYAK untuk dipakai di Area Indoor/Outdoor' :
        'Hasil Inspeksi: LAYAK / TIDAK LAYAK untuk dipakai di Area Indoor/Outdoor';
    $section->addText($hasilText, ['bold' => true, 'size' => 11]);
    $section->addTextBreak(1);

    // Catatan
    $section->addText('Catatan:', ['bold' => true, 'size' => 11]);
    $section->addText('1. Harus ditempelkan stiker pengecekan oleh Bagian Safety - HSE', ['size' => 11]);
    $section->addText('2. Perpanjangan izin dan pengecekan setiap 3 (tiga) bulan', ['size' => 11]);
    $section->addText('3. Pertamina berhak secara sepihak menyabut izin penggunaan perangkat jika ditemui hal-hal yang bertentangan dengan aturan, atau dapat berpotensi mengakibatkan insiden.', ['size' => 11]);
    
    if ($catatan) {
        $section->addText('4. ' . $catatan, ['size' => 11]);
    }
    $section->addTextBreak(1);

    // Masa Berlaku
    $section->addText('Masa Berlaku Hasil Inspeksi: ' . strtoupper(indo_date($berlaku_mulai)) . ' s.d ' . strtoupper(indo_date($berlaku_selesai)), ['bold' => true, 'size' => 11]);
    $section->addText('(Masa berlaku mengikuti waktu kerja lapangan atau maksimal 3 bulan setelah inspeksi dilakukan)', ['size' => 10, 'italic' => true]);
    $section->addTextBreak(1);

    // Penutup
    $penutup = "Demikian berita acara ini dibuat sebagai bukti telah dilakukan inspeksi pengecekan perangkat yang akan dipergunakan di dalam kilang.";
    $section->addText($penutup, ['size' => 11], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH]);
    $section->addTextBreak(2);

    // Tanda Tangan
    $signTable = $section->addTable(['borderSize' => 0]);
    $signTable->addRow();
    $signTable->addCell(5000)->addText('Teknisi Komputer,', ['size' => 11]);
    $signTable->addCell(5000)->addText('Safety – HSE RU II SPK,', ['size' => 11]);
    
    $signTable->addRow(1500);
    $signTable->addCell(5000)->addText('');
    $signTable->addCell(5000)->addText('');
    
    $signTable->addRow();
    $signTable->addCell(5000)->addText($nama_teknisi, ['bold' => true, 'size' => 11, 'underline' => 'single']);
    $signTable->addCell(5000)->addText($nama_hse, ['bold' => true, 'size' => 11, 'underline' => 'single']);
    
    $signTable->addRow();
    $signTable->addCell(5000)->addText('');
    $signTable->addCell(5000)->addText('Nopek: ' . $nopek_hse, ['size' => 11]);

    $filename = 'Berita_Acara_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $nomor_inspeksi) . '.docx';

    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer = IOFactory::createWriter($phpWord, 'Word2007');
    $writer->save('php://output');
    exit;
} else {
    // PDF via FPDF
    require_once __DIR__ . '/vendor/setasign/fpdf/fpdf.php';

    $pageSize = 'A4';
    $mTop = 20; $mLeft = 20; $mRight = 20; $mBottom = 20;
    if ($paper === 'F4' || $paper === 'FOLIO') {
        $pageSize = [215, 330];
        $mTop = 20; $mLeft = 20; $mRight = 20; $mBottom = 20;
    }

    $pdf = new FPDF('P', 'mm', $pageSize);
    $pdf->SetMargins($mLeft, $mTop, $mRight);
    $pdf->SetAutoPageBreak(true, $mBottom);
    $pdf->AddPage();
    $pdf->SetFont('Arial', '', 11);

    // Header - Nomor Inspeksi dan Logo
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(100, 5, utf8_decode('NOMOR INSPEKSI'), 0, 0, 'L');
    $pdf->SetFont('Arial', 'B', 20);
    $pdf->SetTextColor(0, 102, 204);
    
    // Hitung lebar halaman efektif dan posisi teks
    $pageWidth = $pdf->GetPageWidth();
    $effectiveWidth = $pageWidth - $mLeft - $mRight;
    $pertaminaWidth = $pdf->GetStringWidth('PERTAMINA');
    
    // Posisikan PERTAMINA dengan margin kanan 5mm dari edge
    $xPos = $pageWidth - $mRight - $pertaminaWidth;
    $pdf->SetX($xPos);
    $pdf->Cell($pertaminaWidth, 5, 'PERTAMINA', 0, 1, 'R');
    $pdf->SetTextColor(0, 0, 0);
    
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(0, 5, utf8_decode($nomor_inspeksi), 0, 1, 'L');
    $pdf->Ln(5);

    // Judul
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->MultiCell(0, 7, utf8_decode($judul), 0, 'C');
    $pdf->MultiCell(0, 7, utf8_decode($subjudul), 0, 'C');
    $pdf->Ln(5);

    // Paragraf pembuka
    $pdf->SetFont('Arial', '', 11);
    $pembuka = "Sesuai dengan rekomendasi Perihal Permohonan Penggunaan Perangkat Laptop untuk Mahasiswati Poltek Bengkalis, berikut disampaikan hasil pengecekan yang dimaksud.";
    $pdf->MultiCell(0, 6, utf8_decode($pembuka), 0, 'J');
    $pdf->Ln(3);

    // Tanggal Inspeksi
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(0, 6, utf8_decode('Tanggal Inspeksi: ' . indo_date($tanggal_inspeksi)), 0, 1, 'L');
    $pdf->Ln(3);

    // Tabel Perangkat (5 kolom) - DIPERBAIKI
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetFillColor(232, 232, 232);

    $colWidths = [10, 30, 45, 50, 25];
    $headers = ['NO', "NAMA\nPERANGKAT", 'IDENTIFIER', 'PEMILIK', "AREA\nMAGANG"];

    // Header dengan tinggi tetap dan background abu-abu
    $headerHeight = 10;
    $startX = $mLeft;
    $startY = $pdf->GetY();
    
    // Gambar background abu-abu untuk semua header
    $pdf->Rect($startX, $startY, array_sum($colWidths), $headerHeight, 'F');
    
    // Gambar border dan teks untuk setiap header
    for ($i = 0; $i < count($headers); $i++) {
        $x = $startX + array_sum(array_slice($colWidths, 0, $i));
        $y = $startY;
        
        // Gambar border
        $pdf->Rect($x, $y, $colWidths[$i], $headerHeight);
        
        // Tulis teks
        $pdf->SetXY($x, $y + 2);
        $pdf->MultiCell($colWidths[$i], 3, utf8_decode($headers[$i]), 0, 'C');
    }
    
    $pdf->SetXY($startX, $startY + $headerHeight);

    // Data row dengan MultiCell untuk semua kolom
    $pdf->SetFont('Arial', '', 9);
    $startY = $pdf->GetY();
    $xStart = $mLeft;

    // Hitung tinggi maksimal yang dibutuhkan untuk row ini
    $maxHeight = 0;
    $cellContents = [
        '1',
        $nama_perangkat,
        $identifier . "\nLisensi Non Pertamina",
        $pemilik,
        $area_kerja
    ];

    // Hitung tinggi setiap cell
    $cellHeights = [];
    foreach ($cellContents as $idx => $content) {
        $pdf->SetXY($xStart, $startY);
        $lines = $pdf->GetStringWidth(utf8_decode($content)) / ($colWidths[$idx] - 2);
        $estimatedHeight = ceil($lines) * 4 + 2;
        $cellHeights[] = $estimatedHeight;
        $maxHeight = max($maxHeight, $estimatedHeight);
    }

    // Minimal height 16mm
    $maxHeight = max($maxHeight, 16);

    // Gambar semua cell dengan tinggi yang sama
    $currentX = $xStart;

    // Cell 1: No (centered)
    $pdf->SetXY($currentX, $startY);
    $pdf->Cell($colWidths[0], $maxHeight, '1', 1, 0, 'C');
    $currentX += $colWidths[0];

    // Cell 2: Nama Perangkat
    $pdf->SetXY($currentX, $startY + 2);
    $pdf->MultiCell($colWidths[1], 4, utf8_decode($nama_perangkat), 0, 'L');
    $pdf->Rect($currentX, $startY, $colWidths[1], $maxHeight);
    $currentX += $colWidths[1];

    // Cell 3: Identifier
    $pdf->SetXY($currentX, $startY + 2);
    $pdf->SetFont('Arial', '', 8);
    $pdf->MultiCell($colWidths[2], 4, utf8_decode($identifier), 0, 'L');
    $pdf->SetXY($currentX, $pdf->GetY());
    $pdf->SetFont('Arial', 'I', 8);
    $pdf->MultiCell($colWidths[2], 3, utf8_decode('Lisensi Non Pertamina'), 0, 'L');
    $pdf->Rect($currentX, $startY, $colWidths[2], $maxHeight);
    $currentX += $colWidths[2];

    // Cell 4: Pemilik
    $pdf->SetFont('Arial', '', 8);
    $pdf->SetXY($currentX, $startY + 2);
    $pdf->MultiCell($colWidths[3], 4, utf8_decode($pemilik), 0, 'L');
    $pdf->Rect($currentX, $startY, $colWidths[3], $maxHeight);
    $currentX += $colWidths[3];

    // Cell 5: Area
    $pdf->SetFont('Arial', '', 9);
    $pdf->SetXY($currentX, $startY);
    $pdf->Cell($colWidths[4], $maxHeight, utf8_decode($area_kerja), 1, 0, 'C');

    // Pindah ke baris berikutnya
    $pdf->SetXY($mLeft, $startY + $maxHeight);
    $pdf->Ln(5);

    // Helper function untuk menggambar row parameter
    function drawParameterRow($pdf, $mLeft, $colWidths, $no, $param, $perangkat, $hasil, $keteranganBold, $keteranganNormal) {
        $startY = $pdf->GetY();
        $xStart = $mLeft;
        
        // Hitung tinggi yang dibutuhkan untuk keterangan
        $pdf->SetFont('Arial', 'B', 8);
        $boldHeight = $pdf->GetStringWidth(utf8_decode($keteranganBold)) / ($colWidths[4] - 4);
        $pdf->SetFont('Arial', '', 8);
        $normalHeight = $pdf->GetStringWidth(utf8_decode($keteranganNormal)) / ($colWidths[4] - 4);
        
        $estimatedHeight = (ceil($boldHeight) + ceil($normalHeight)) * 4 + 4;
        $rowHeight = max(12, $estimatedHeight); // Minimal 12mm
        
        // Kolom No, Parameter, Perangkat, Hasil (fixed width)
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetXY($xStart, $startY);
        $pdf->Cell($colWidths[0], $rowHeight, $no, 1, 0, 'C');
        $pdf->Cell($colWidths[1], $rowHeight, utf8_decode($param), 1, 0, 'L');
        $pdf->Cell($colWidths[2], $rowHeight, utf8_decode($perangkat), 1, 0, 'C');
        $pdf->Cell($colWidths[3], $rowHeight, utf8_decode($hasil), 1, 0, 'C');
        
        // Kolom Keterangan dengan MultiCell
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        
        $pdf->SetXY($x + 1, $y + 2); // Padding
        if ($keteranganBold) {
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->MultiCell($colWidths[4] - 2, 3.5, utf8_decode($keteranganBold), 0, 'L');
        }
        
        if ($keteranganNormal) {
            $pdf->SetXY($x + 1, $pdf->GetY());
            $pdf->SetFont('Arial', '', 8);
            $pdf->MultiCell($colWidths[4] - 2, 3.5, utf8_decode($keteranganNormal), 0, 'L');
        }
        
        // Draw border untuk keterangan
        $pdf->Rect($x, $y, $colWidths[4], $rowHeight);
        
        // Set posisi ke row berikutnya
        $pdf->SetXY($xStart, $startY + $rowHeight);
    }

    // Tabel Parameter Inspeksi (5 kolom) - DIPERBAIKI
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetFillColor(232, 232, 232);

    $colWidthsParam = [10, 30, 20, 18, 82];
    $headersParam = ['No', 'Parameter', 'Perangkat', 'Hasil', 'Keterangan'];

    // Header dengan background abu-abu yang rata
    $headerHeight = 8;
    $startX = $mLeft;
    $startY = $pdf->GetY();
    
    // Gambar background abu-abu untuk semua header
    $pdf->Rect($startX, $startY, array_sum($colWidthsParam), $headerHeight, 'F');
    
    // Gambar border dan teks untuk setiap header
    for ($i = 0; $i < count($headersParam); $i++) {
        $x = $startX + array_sum(array_slice($colWidthsParam, 0, $i));
        $y = $startY;
        
        // Gambar border
        $pdf->Rect($x, $y, $colWidthsParam[$i], $headerHeight);
        
        // Tulis teks (centered vertically)
        $pdf->SetXY($x, $y + 2);
        $pdf->Cell($colWidthsParam[$i], 4, utf8_decode($headersParam[$i]), 0, 0, 'C');
    }
    
    $pdf->SetXY($startX, $startY + $headerHeight);

    // Data Parameter A - Body Perangkat
    drawParameterRow(
        $pdf, $mLeft, $colWidthsParam,
        'A',
        'Body Perangkat',
        'P1/P2/P3',
        'OK / NOK',
        'Non Intrinsically Safe',
        $body_perangkat_keterangan ?: 'OS dan Software tidak ada jaminan genuine'
    );

    // Data Parameter B - Charger dan Baterai
    drawParameterRow(
        $pdf, $mLeft, $colWidthsParam,
        'B',
        'Charger dan Baterai',
        'P1/P2/P3',
        'OK / NOK',
        'Non Intrinsically Safe',
        $charger_baterai_keterangan ?: 'Tidak diperkenankan dipergunakan di luar ruangan khususnya di area kilang.'
    );

    // Data Parameter C - Software
    drawParameterRow(
        $pdf, $mLeft, $colWidthsParam,
        'C',
        'Software',
        'P1/P2/P3',
        'OK / NOK',
        '',
        $software_keterangan ?: 'Tidak diperkenankan menggunakan software bajakan jika terkoneksi ke jaringan Pertamina.'
    );

    $pdf->Ln(5);

    // Hasil Inspeksi
    $pdf->SetFont('Arial', 'B', 11);
    $hasilText = $hasil_final === 'LAYAK' ? 
        'Hasil Inspeksi: LAYAK / TIDAK LAYAK untuk dipakai di Area Indoor/Outdoor' :
        'Hasil Inspeksi: LAYAK / TIDAK LAYAK untuk dipakai di Area Indoor/Outdoor';
    $pdf->Cell(0, 6, utf8_decode($hasilText), 0, 1, 'L');
    $pdf->Ln(3);

    // Catatan
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(0, 6, utf8_decode('Catatan:'), 0, 1, 'L');
    $pdf->SetFont('Arial', '', 11);
    
    $catatanList = [
        "1. Harus ditempelkan stiker pengecekan oleh Bagian Safety - HSE",
        "2. Perpanjangan izin dan pengecekan setiap 3 (tiga) bulan",
        "3. Pertamina berhak secara sepihak menyabut izin penggunaan perangkat jika ditemui hal-hal yang bertentangan dengan aturan, atau dapat berpotensi mengakibatkan insiden."
    ];
    
    foreach ($catatanList as $item) {
        $pdf->MultiCell(0, 5, utf8_decode($item), 0, 'L');
    }
    
    if ($catatan) {
        $pdf->MultiCell(0, 5, utf8_decode('4. ' . $catatan), 0, 'L');
    }
    $pdf->Ln(3);

    // Masa Berlaku
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(0, 6, utf8_decode('Masa Berlaku Hasil Inspeksi: ' . strtoupper(indo_date($berlaku_mulai)) . ' s.d ' . strtoupper(indo_date($berlaku_selesai))), 0, 1, 'L');
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->Cell(0, 5, utf8_decode('(Masa berlaku mengikuti waktu kerja lapangan atau maksimal 3 bulan setelah inspeksi dilakukan)'), 0, 1, 'L');
    $pdf->Ln(3);

    // Penutup
    $pdf->SetFont('Arial', '', 11);
    $penutup = "Demikian berita acara ini dibuat sebagai bukti telah dilakukan inspeksi pengecekan perangkat yang akan dipergunakan di dalam kilang.";
    $pdf->MultiCell(0, 6, utf8_decode($penutup), 0, 'J');
    $pdf->Ln(10);

    // Tanda Tangan
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(95, 6, utf8_decode('Teknisi Komputer,'), 0, 0, 'C');
    $pdf->Cell(95, 6, utf8_decode('Safety HSE RU II SPK,'), 0, 1, 'C');
    $pdf->Ln(20);
    
    $pdf->SetFont('Arial', 'BU', 11);
    $pdf->Cell(95, 6, utf8_decode($nama_teknisi), 0, 0, 'C');
    $pdf->SetFont('Arial', 'BU', 11);
    $pdf->Cell(95, 6, utf8_decode($nama_hse), 0, 1, 'C');
    
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(95, 6, '', 0, 0, 'C');
    $pdf->Cell(95, 6, utf8_decode('Nopek: ' . $nopek_hse), 0, 1, 'C');

    $filename = 'Berita_Acara_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $nomor_inspeksi) . '.pdf';

    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $pdf->Output('I', $filename);
    exit;
}