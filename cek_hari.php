<?php
header('Content-Type: text/plain');

echo "--- DIAGNOSIS SISTEM PIKET GURU ---

";

// 1. Cek Hari Menurut Server
// Mengatur zona waktu ke Asia/Jakarta untuk konsistensi
date_default_timezone_set('Asia/Jakarta');
$day_of_week_english = strtolower(date('l'));
$day_map = [
    'monday'    => 'senin',
    'tuesday'   => 'selasa',
    'wednesday' => 'rabu',
    'thursday'  => 'kamis',
    'friday'    => 'jumat',
    'saturday'  => 'sabtu',
    'sunday'    => 'minggu',
];
$current_day_key = $day_map[$day_of_week_english] ?? 'tidak diketahui';

echo "1. HARI YANG TERDETEKSI OLEH SERVER:\n";
echo "   - Nama Hari (Inggris): " . $day_of_week_english . "\n";
echo "   - Kunci Hari (Indonesia): " . $current_day_key . "\n";
echo "   - Tanggal & Waktu Server (WIB): " . date('Y-m-d H:i:s') . "\n\n";

// 2. Baca dan Tampilkan data dari piket_guru.json
$piket_file = __DIR__ . '/admin/piket_guru.json';
echo "2. DATA GURU PIKET YANG TERSIMPAN SAAT INI:\n";
echo "   - Lokasi File: " . $piket_file . "\n\n";

if (file_exists($piket_file)) {
    $piket_data = file_get_contents($piket_file);
    // Coba decode untuk memeriksa apakah JSON valid
    $decoded_data = json_decode($piket_data, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "   Isi file piket_guru.json:\n";
        // Tampilkan dengan format yang lebih rapi
        print_r($decoded_data);
    } else {
        echo "   ERROR: File piket_guru.json tidak dalam format JSON yang valid.\n";
        echo "   Isi mentah:\n" . $piket_data;
    }
} else {
    echo "   ERROR: File piket_guru.json tidak ditemukan!\n";
}

echo "\n--- AKHIR DIAGNOSIS ---\n";

?>