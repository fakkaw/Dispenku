<?php
// --- PENGATURAN DATABASE ---
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'DispenKu';

// --- KONEKSI KE DATABASE ---
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// --- CEK KONEKSI ---
if ($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
}
?>