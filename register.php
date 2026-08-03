<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    include 'config/koneksi.php';

    if (isset($_POST['daftar'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Cek apakah username sudah ada
        $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
        if (mysqli_num_rows($cek) > 0) {
            echo "<script>alert('Username sudah dipakai! Pilih yang lain.');</script>";
        } else {
            // Masukkan data ke database (otomatis menjadi 'user')
            $simpan = mysqli_query($koneksi, "INSERT INTO users (username, password) VALUES ('$username', '$password')");
            if ($simpan) {
                echo "<script>alert('Akun berhasil dibuat! Silakan login.'); window.location='login.php';</script>";
            } else {
                echo "<script>alert('Gagal membuat akun!');</script>";
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - MyPHPku</title>
    
    <!-- Memanggil CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="display: flex; justify-content: center; align-items: center; height: 100vh;">

    <!-- === Elemen Pure CSS Black Hole Background === -->
    <div class="css-blackhole-container">
        <div class="css-blackhole"></div>
        <div class="accretion-disk"></div>
    </div>
    <div class="video-overlay"></div>

    <!-- === Kotak Form Login Glassmorphism === -->
    <!-- Tambahan position:relative dan z-index agar form tidak tertutup background -->
    <div class="tech-box" style="width: 350px; position: relative; z-index: 10; text-align: center;">
        <h2 style="color: white; margin-bottom: 25px;">Buat Akun Baru</h2>
        
        <form method="POST" action="">
            <!-- Kolom Input dengan gaya semi-transparan -->
            <input type="text" name="username" placeholder="Username" required 
                   style="width: 100%; padding: 12px; margin-bottom: 15px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.05); color: #ffffff; outline: none;">
            
            <input type="password" name="password" placeholder="Password" required 
                   style="width: 100%; padding: 12px; margin-bottom: 25px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.05); color: #ffffff; outline: none;">
            
            <button type="submit" name="daftar" class="btn-glow" style="width: 100%; border: none; cursor: pointer; padding: 12px; font-size: 16px;">Daftar Sekarang</button>
        </form>

        <p style="margin-top: 25px; font-size: 14px;">
            <a href="login.php" style="color: #a855f7; text-decoration: none; font-weight: 500;">Sudah punya akun? Login di sini</a>
        </p>
    </div>

</body>
</html>