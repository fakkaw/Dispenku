<?php
session_start();

// Cek apakah ada data di session
if (!isset($_SESSION['pengajuan_sukses'])) {
    // Jika tidak ada, alihkan kembali ke halaman utama
    header("Location: index.php");
    exit();
}

// Ambil data dari session
$data = $_SESSION['pengajuan_sukses'];

// Hapus session agar tidak bisa di-refresh
unset($_SESSION['pengajuan_sukses']);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Berhasil - SMKN 1 Bawang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --success-color: #28A745;
            --success-glow: rgba(40, 167, 69, 0.4);
            --bg-dark: #121828;
            --bg-card: #1B2335;
            --text-light: #E2E8F0;
            --text-muted: #8D9BB0;
            --border-color: #334155;
        }

        @keyframes fadeInSlideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes moveGradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes drift {
            from { transform: translateY(0) translateX(0); }
            to { transform: translateY(-1200px) translateX(20px); }
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(-45deg, #0d1220, #1B2335, #003d7a, #121828);
            background-size: 400% 400%;
            animation: moveGradient 15s ease infinite;
            color: var(--text-light);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        .particles-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
        }

        .particle {
            position: absolute;
            bottom: -200px; /* Mulai dari bawah layar */
            background-color: var(--border-color);
            border-radius: 50%;
            opacity: 0.3;
            animation: drift 20s linear infinite;
        }

        .particle.box {
            border-radius: 10%;
        }

        .particle:nth-child(1) { width: 20px; height: 20px; left: 10%; animation-duration: 15s; animation-delay: 0s; }
        .particle:nth-child(2) { width: 80px; height: 80px; left: 20%; animation-duration: 18s; animation-delay: 2s; }
        .particle:nth-child(3) { width: 30px; height: 30px; left: 35%; animation-duration: 25s; animation-delay: 4s; }
        .particle:nth-child(4) { width: 50px; height: 50px; left: 50%; animation-duration: 12s; animation-delay: 1s; }
        .particle:nth-child(5) { width: 25px; height: 25px; left: 65%; animation-duration: 22s; animation-delay: 5s; }
        .particle:nth-child(6) { width: 100px; height: 100px; left: 80%; animation-duration: 30s; animation-delay: 3s; }
        .particle:nth-child(7) { width: 40px; height: 40px; left: 90%; animation-duration: 17s; animation-delay: 6s; }

        .container {
            background-color: var(--bg-card);
            padding: 40px;
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 600px;
            text-align: center;
            animation: fadeInSlideUp 0.7s ease-out forwards;
            position: relative; /* Agar di atas partikel */
            z-index: 1;
        }

        .icon-sukses {
            width: 80px;
            height: 80px;
            margin-bottom: 20px;
            color: var(--success-color);
        }

        h2 {
            color: var(--text-light);
            font-weight: 700;
            font-size: 28px;
            margin: 0 0 10px 0;
        }

        .container > p {
            color: var(--text-muted);
            font-size: 16px;
            margin-bottom: 30px;
        }

        .rincian-data {
            text-align: left;
            border-top: 1px solid var(--border-color);
            margin-top: 20px;
            padding-top: 20px;
        }

        .rincian-data .item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 15px;
            padding: 10px;
            border-radius: 6px;
        }

        .rincian-data .item:nth-child(odd) {
            background-color: rgba(0,0,0,0.1);
        }

        .rincian-data .item .label {
            font-weight: 600;
            color: var(--text-muted);
        }

        .rincian-data .item .value {
            color: var(--text-light);
            font-weight: 500;
        }

        .btn {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            background-color: var(--success-color);
            color: var(--white-color);
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s, box-shadow 0.3s, transform 0.2s;
        }

        .btn:hover {
            background-color: #218838;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px var(--success-glow);
        }
    </style>
</head>
<body>
    <div class="particles-container">
        <div class="particle"></div>
        <div class="particle box"></div>
        <div class="particle"></div>
        <div class="particle box"></div>
        <div class="particle"></div>
        <div class="particle box"></div>
        <div class="particle"></div>
    </div>

    <div class="container">
        <svg class="icon-sukses" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
            <polyline points="22 4 12 14.01 9 11.01"></polyline>
        </svg>
        <h2>Pengajuan Sukses!</h2>
        <p>Bukti pengajuan Anda telah berhasil direkam. Berikut adalah rinciannya:</p>

        <div class="rincian-data">
            <div class="item">
                <span class="label">NIS</span>
                <span class="value"><?php echo htmlspecialchars($data['nis']); ?></span>
            </div>
            <div class="item">
                <span class="label">Nama Lengkap</span>
                <span class="value"><?php echo htmlspecialchars($data['nama']); ?></span>
            </div>
            <div class="item">
                <span class="label">Tanggal Keluar</span>
                <span class="value"><?php echo htmlspecialchars($data['tanggal_keluar']); ?></span>
            </div>
            <div class="item">
                <span class="label">Jam Keluar</span>
                <span class="value"><?php echo htmlspecialchars($data['jam_keluar']); ?></span>
            </div>
            <div class="item">
                <span class="label">Jurusan</span>
                <span class="value"><?php echo htmlspecialchars($data['jurusan']); ?></span>
            </div>
            <div class="item">
                <span class="label">Tahun Ajaran</span>
                <span class="value"><?php echo htmlspecialchars($data['tahun_ajaran']); ?></span>
            </div>
            <div class="item">
                <span class="label">Alasan</span>
                <span class="value"><?php echo htmlspecialchars($data['alasan']); ?></span>
            </div>
            <div class="item">
                <span class="label">Kode Dispensasi</span>
                <span class="value"><?php echo htmlspecialchars($data['kode_dispensasi']); ?></span>
            </div>
            <div class="item">
                <span class="label">Nama Guru Jaga</span>
                <span class="value"><?php echo htmlspecialchars($data['nama_guru']); ?></span>
            </div>
        </div>

        <a href="index.php" class="btn">Buat Pengajuan Baru</a>
    </div>
</body>
</html>
