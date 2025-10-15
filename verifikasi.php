<?php
// Ambil data dari form pertama (index.php)
$nis = htmlspecialchars($_POST['nis']);
$nama = htmlspecialchars($_POST['nama']);
$tanggal_keluar = htmlspecialchars($_POST['tanggal_keluar']);
$jam_keluar = htmlspecialchars($_POST['jam_keluar']);
$jurusan = htmlspecialchars($_POST['jurusan']);
$tahun_ajaran = htmlspecialchars($_POST['tahun_ajaran']);
$alasan = htmlspecialchars($_POST['alasan']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pengajuan - SMKN 1 Bawang</title>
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

        .form-group input {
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

        .form-group input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-glow);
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
        <div class="form-header">
            <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                <path d="m9 12 2 2 4-4"></path>
            </svg>
            <h2>Verifikasi Dispensasi</h2>
            <p>Langkah 2 dari 2</p>
        </div>

        <form action="proses_pengajuan.php" method="POST">
            <!-- Data tersembunyi dari form pertama -->
            <input type="hidden" name="nis" value="<?php echo $nis; ?>">
            <input type="hidden" name="nama" value="<?php echo $nama; ?>">
            <input type="hidden" name="tanggal_keluar" value="<?php echo $tanggal_keluar; ?>">
            <input type="hidden" name="jam_keluar" value="<?php echo $jam_keluar; ?>">
            <input type="hidden" name="jurusan" value="<?php echo $jurusan; ?>">
            <input type="hidden" name="tahun_ajaran" value="<?php echo $tahun_ajaran; ?>">
            <input type="hidden" name="alasan" value="<?php echo $alasan; ?>">

            <!-- Form untuk data baru -->
            <div class="form-group">
                <label for="kode_dispensasi">Kode Dispensasi</label>
                <input type="text" id="kode_dispensasi" name="kode_dispensasi" placeholder="Masukkan kode dari guru" required>
            </div>
            <div class="form-group">
                <label for="nama_guru">Nama Guru Jaga</label>
                <input type="text" id="nama_guru" name="nama_guru" placeholder="Masukkan nama guru yang memberi izin" required>
            </div>
            
            <button type="submit" class="btn">Kirim Pengajuan</button>
        </form>
    </div>

</body>
</html>

