<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pengajuan Dispensasi - SMKN 1 Bawang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #007CFE; /* Biru Elektrik */
            --primary-glow: rgba(0, 124, 254, 0.4);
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
            max-width: 550px;
            animation: fadeInSlideUp 0.7s ease-out forwards;
            position: relative; /* Agar di atas partikel */
            z-index: 1;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header .icon {
            width: 60px;
            height: 60px;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .form-header h2 {
            color: var(--text-light);
            font-weight: 700;
            font-size: 24px;
            margin: 0;
        }
        
        .form-header p {
            color: var(--text-muted);
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-muted);
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            background-color: var(--bg-dark);
            border: 1px solid var(--border-color);
            color: var(--text-light);
            border-radius: 8px;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-glow);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            background-color: var(--primary-color);
            color: var(--white-color);
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s, box-shadow 0.3s, transform 0.2s;
        }

        .btn:hover {
            background-color: #0062CC;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px var(--primary-glow);
        }

        .admin-login-link {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: var(--bg-card);
            color: var(--primary-color);
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            border: 1px solid var(--border-color);
            transition: background-color 0.3s, color 0.3s, border-color 0.3s;
            z-index: 10;
        }

        .admin-login-link:hover {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .alert-danger {
            background-color: rgba(220, 53, 69, 0.2);
            color: var(--danger-color);
            border: 1px solid var(--danger-color);
        }
    </style>
</head>
<body>
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger" style="max-width: 550px; width: 100%; margin-top: 20px; z-index: 2;">
            <?php echo $_SESSION['error_message']; ?>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>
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
        <div class="form-header">
            <!-- Grafik Baru: Paper Plane -->
            <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 2L11 13" />
                <path d="M22 2L15 22L11 13L2 9L22 2Z" />
            </svg>
            <h2>Formulir Dispensasi</h2>
            <p>SMKN 1 Bawang</p>
        </div>

        <form action="verifikasi.php" method="POST">
            <div class="form-group">
                <label for="nis">NIS (Nomor Induk Siswa)</label>
                <input type="text" id="nis" name="nis" required>
            </div>
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" required>
            </div>
            <div class="form-group">
                <label for="tanggal_keluar">Tanggal Keluar</label>
                <input type="date" id="tanggal_keluar" name="tanggal_keluar" required style="color-scheme: dark;">
            </div>
            <div class="form-group">
                <label for="jam_keluar">Jam Keluar</label>
                <input type="time" id="jam_keluar" name="jam_keluar" required style="color-scheme: dark;">
            </div>
            <div class="form-group">
                <label for="jurusan">Nama Jurusan</label>
                <input type="text" id="jurusan" name="jurusan" placeholder="Contoh: Teknik Komputer dan Jaringan" required>
            </div>
            <div class="form-group">
                <label for="tahun_ajaran">Tahun Ajaran</label>
                <input type="text" id="tahun_ajaran" name="tahun_ajaran" placeholder="Contoh: 2024/2025" required>
            </div>
            <div class="form-group">
                <label for="alasan">Alasan Dispensasi</label>
                <textarea id="alasan" name="alasan" placeholder="Jelaskan alasan Anda secara rinci..." required></textarea>
            </div>
            <button type="submit" class="btn">Lanjut</button>
        </form>
    </div>

        <a href="login.php" class="admin-login-link">Login Admin</a>

</body>
</html>

