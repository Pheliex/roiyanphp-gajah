<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MyPHPku</title>
    
    <!-- Memanggil CSS Utama agar gayanya terhubung -->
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
    <div class="tech-box" style="width: 350px; position: relative; z-index: 10; text-align: center;">
        <h2 style="color: white; margin-bottom: 25px;">Login Akun</h2>
        
        <!-- Logika PHP untuk menangkap pesan error dari proses_login.php -->
        <?php 
        if(isset($_GET['pesan'])){
            if($_GET['pesan'] == "gagal"){
                // Desain notifikasi error yang disesuaikan dengan tema
                echo "<div style='color: #ef4444; background: rgba(239, 68, 68, 0.1); padding: 10px; border-radius: 5px; margin-bottom: 20px; font-size: 14px;'>Username atau Password salah!</div>";
            }
        }
        ?>

        <!-- Form mengarah ke proses_login.php -->
        <form action="proses_login.php" method="POST">
            <input type="text" name="username" placeholder="Username" required autocomplete="off"
                   style="width: 100%; padding: 12px; margin-bottom: 15px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.05); color: #ffffff; outline: none;">
            
            <input type="password" name="password" placeholder="Password" required 
                   style="width: 100%; padding: 12px; margin-bottom: 25px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.05); color: #ffffff; outline: none;">
            
            <button type="submit" class="btn-glow" style="width: 100%; border: none; cursor: pointer; padding: 12px; font-size: 16px;">Masuk</button>
        </form>

        <!-- Teks pendaftaran -->
        <p style="margin-top: 25px; font-size: 14px;">
            <span style="color: #a3a3a3;">Belum punya akun?</span> 
            <a href="register.php" style="color: #a855f7; text-decoration: none; font-weight: 500;">Daftar di sini</a>
        </p>
    </div>

</body>
</html>