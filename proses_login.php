<?php
session_start();

// --- PENGATURAN KREDENSIAL ADMIN ---
$admin_username = 'fakka';
$admin_password = '1234';

// --- AMBIL DATA DARI FORM LOGIN ---
$username = $_POST['username'];
$password = $_POST['password'];

// --- VERIFIKASI KREDENSIAL ---
if ($username === $admin_username && $password === $admin_password) {
    // Kredensial cocok, login berhasil
    $_SESSION['user_logged_in'] = true;
    $_SESSION['user_email'] = $admin_username; // Simpan username ke session
    $_SESSION['user_role'] = 'admin'; // Atur peran sebagai admin

    header("Location: admin/dashboard.php"); // Arahkan admin ke dashboard admin
    exit();
} else {
    // Kredensial salah
    header("Location: login.php?error=1");
    exit();
}
?>