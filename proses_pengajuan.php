<?php
// Mulai session di baris paling atas
session_start();

date_default_timezone_set('Asia/Jakarta');

error_log("--- Full POST Data ---");
error_log(print_r($_POST, true));
error_log("----------------------");

require_once 'koneksi.php';

// --- AMBIL SEMUA DATA DARI FORM ---
$nis = $_POST['nis'];
$nama = $_POST['nama'];
$tanggal_keluar = $_POST['tanggal_keluar'];
$jam_keluar = $_POST['jam_keluar'];
$jurusan = $_POST['jurusan'];
$tahun_ajaran = $_POST['tahun_ajaran'];
$alasan = $_POST['alasan'];
$kode_dispensasi = trim($_POST['kode_dispensasi']);
$nama_guru_form = trim($_POST['nama_guru']); // Rename to avoid conflict with $nama_guru from JSON

// --- VALIDASI KODE DISPENSASI DENGAN GURU PIKET ---
error_log("--- Debugging proses_pengajuan.php ---");
error_log("Submitted NIS: " . $nis);
error_log("Submitted Nama: " . $nama);
error_log("Submitted Kode Dispensasi: " . $kode_dispensasi);
error_log("Submitted Nama Guru (form): " . $nama_guru_form);

$piket_file = __DIR__ . '/admin/piket_guru.json';
$piket_data = [];

if (file_exists($piket_file)) {
    $piket_data = json_decode(file_get_contents($piket_file), true);
    error_log("Piket Data from JSON: " . print_r($piket_data, true));
} else {
    error_log("Piket file not found: " . $piket_file);
}

$day_of_week = strtolower(date('l')); // 'monday', 'tuesday', etc.
$day_map = [
    'monday' => 'senin',
    'tuesday' => 'selasa',
    'wednesday' => 'rabu',
    'thursday' => 'kamis',
    'friday' => 'jumat',
    'sunday' => 'minggu' // Although we only handle up to Friday
];
$current_day_key = $day_map[$day_of_week] ?? '';
error_log("Current Day Key: " . $current_day_key);

$is_valid = false;
$nama_guru_piket = '';
$error_message = 'Kode dispensasi tidak valid atau guru piket belum diatur untuk hari ini.'; // Default error message

if (isset($piket_data[$current_day_key]) && is_array($piket_data[$current_day_key])) {
    $stored_kode_guru = $piket_data[$current_day_key]['kode_guru'] ?? '';
    $stored_nama_guru = $piket_data[$current_day_key]['nama_guru'] ?? '';

    error_log("Stored Kode Guru for " . $current_day_key . ": " . $stored_kode_guru);
    error_log("Stored Nama Guru for " . $current_day_key . ": " . $stored_nama_guru);

    // Check if both code and name match (case-insensitive for name)
    if (!empty($stored_kode_guru) && $kode_dispensasi === $stored_kode_guru && strtolower($nama_guru_form) === strtolower($stored_nama_guru)) {
        $is_valid = true;
        $nama_guru_piket = $stored_nama_guru; // Use the stored name if valid
        error_log("Validation successful: Code and Name match.");
    } else {
        $error_message = 'Anda berbohong untuk ijin keluar sekolah';
        error_log("Validation failed: Code or Name mismatch. Submitted Code: " . $kode_dispensasi . ", Stored Code: " . $stored_kode_guru . ". Submitted Name: " . $nama_guru_form . ", Stored Name: " . $stored_nama_guru);
    }
} else {
    $error_message = 'Guru piket belum diatur untuk hari ini.';
    error_log("Validation failed: No piket data for current day (" . $current_day_key . ").");
}


if (!$is_valid) {
    $_SESSION['error_message'] = $error_message;
    header("Location: index.php");
    exit();
}

// Use the name from the piket data if available, otherwise fallback to form submission
$nama_guru = !empty($nama_guru_piket) ? $nama_guru_piket : $nama_guru_form;

// --- SIMPAN DATA KE DATABASE ---
$stmt = $conn->prepare("INSERT INTO pengajuan (nis, nama, tanggal_keluar, jam_keluar, jurusan, tahun_ajaran, alasan, kode_dispensasi, nama_guru) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

// s = string. Total 9.
$stmt->bind_param("sssssssss", $nis, $nama, $tanggal_keluar, $jam_keluar, $jurusan, $tahun_ajaran, $alasan, $kode_dispensasi, $nama_guru);

if ($stmt->execute()) {
    // Jika berhasil, simpan data ke session
    $_SESSION['pengajuan_sukses'] = $_POST;
    
    // Alihkan ke halaman sukses
    header("Location: sukses.php");
    exit(); // Pastikan tidak ada kode lain yang dieksekusi setelah redirect
} else {
    // Jika gagal
    echo "<script>
            alert('Terjadi kesalahan: " . htmlspecialchars($stmt->error) . "');
            window.location.href = 'index.php';
          </script>";
}



?>
