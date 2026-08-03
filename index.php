<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php'; // Hubungkan ke database
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyPHPku - Study Only</title>
    
    <!-- Memanggil Font Awesome untuk ikon jika perlu -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body>

    <!-- === Elemen Pure CSS Black Hole Background === -->
    <div class="css-blackhole-container">
        <div class="css-blackhole"></div>
        <div class="accretion-disk"></div>
    </div>
    
    <!-- Overlay transparan agar teks lebih mudah dibaca -->
    <div class="video-overlay"></div>

    <div class="container">
        <!-- === Bagian Navigasi (Menu Atas) === -->
        <header class="glass-nav">
            <div class="logo">My<span>PHP</span>ku</div>
            <nav>
                <a href="#home">Home</a>
                <a href="#projects">Tech</a>
                <!-- Link Logout -->
                <a href="logout.php" style="color: #ef4444; font-weight: bold;">Logout</a>
            </nav>
        </header>

        <!-- === Bagian Hero / Welcome === -->
        <main class="hero" id="home">
            <div class="hero-text">
                <h1>Halo, <br><span class="gradient-text">Welcome to PHP</span></h1>
                <p>Website ini dibangun oleh PHP Native dengan bantuan AI.</p>
                <a href="#projects" class="btn-glow">Jelajahi Sekarang</a>
            </div>
        </main>

       <section id="projects" class="skills-section">
    <div class="container">
        <h2>Teknologi Utama</h2>
        <p style="margin-bottom: 40px; text-align: center; color: #a3a3a3;">Web ini dibangun dengan Pure CSS dan di-hosting menggunakan layanan:</p>
        
        <!-- Bungkus ketiganya dalam satu container agar sejajar -->
        <div class="tech-container">
            
            <!-- 1. Kotak InfinityFree -->
            <div class="tech-box">
                <svg width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="#a855f7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8 8a4 4 0 1 0 0 8 4 4 0 0 0 3.5-2l5-8A4 4 0 1 1 20 12a4 4 0 0 1-3.5 2l-5-8A4 4 0 0 0 8 8z"></path>
                </svg>
                <span>InfinityFree</span>
            </div>

            <!-- 2. Kotak PHP -->
            <a href="https://php.net" target="_blank" class="tech-box" style="text-decoration: none;">
                <img src="https://upload.wikimedia.org/wikipedia/commons/2/27/PHP-logo.svg" alt="PHP Logo" style="width: 55px; height: 50px; object-fit: contain;">
                <span>PHP</span>
            </a>
            
            <!-- 3. Kotak GitHub -->
            <a href="https://github.com" target="_blank" class="tech-box" style="text-decoration: none;">
                <img src="https://upload.wikimedia.org/wikipedia/commons/9/91/Octicons-mark-github.svg" alt="GitHub Logo" style="width: 50px; height: 50px; filter: invert(1); object-fit: contain;">
                <span>GitHub</span>
            </a>

        </div>
    </div>
</section>

        <!-- === === === BAGIAN ADMIN PANEL (Kondisional) === === === -->
        <?php if ($_SESSION['role'] == 'admin') : ?>
            <section class="skills-section">
                <div class="container">
                    <h2 style="color: #a855f7; margin-bottom: 30px;">Panel Admin: Kelola Pengguna</h2>
                    <p style="margin-bottom: 40px; text-align: center; color: #a3a3a3;">Halo Admin <strong><?php echo $_SESSION['username']; ?></strong>, di bawah ini adalah daftar semua pengguna terdaftar.</p>

                    <!-- Tabel Manajemen User -->
                    <table border="1" style="margin: 0 auto; color: white; border-collapse: collapse; width: 80%; text-align: center; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.1);">
                        <tr style="background: rgba(168, 85, 247, 0.5);">
                            <th style="padding: 15px;">ID</th>
                            <th style="padding: 15px;">Username</th>
                            <th style="padding: 15px;">Role</th>
                            <th style="padding: 15px;">Aksi</th>
                        </tr>
                        <?php
                        // Ambil semua data user dari database
                        $ambil_data = mysqli_query($koneksi, "SELECT * FROM users");
                        while ($row = mysqli_fetch_array($ambil_data)) {
                        ?>
                        <tr>
                            <td style="padding: 15px;"><?php echo $row['id']; ?></td>
                            <td style="padding: 15px;"><?php echo $row['username']; ?></td>
                            <td style="padding: 15px;"><?php echo $row['role']; ?></td>
                            <td style="padding: 15px;">
                                <!-- Fitur Hapus: Tombol Hapus hanya muncul untuk user biasa (bukan Admin lainnya) -->
                                <?php if ($row['role'] != 'admin' && $row['id'] != 1) : ?>
                                    <a href="hapus.php?id=<?php echo $row['id']; ?>" style="color: #ef4444; font-weight: bold; text-decoration: none;" onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>
                                <?php elseif ($row['id'] == 1): ?>
                                    <span style="color: #6b7280; font-style: italic;">Super Admin</span>
                                <?php else : ?>
                                    <span style="color: #6b7280;">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </table>
                </div>
            </section>
        <?php endif; ?>
        <!-- === === === AKHIR BAGIAN ADMIN PANEL === === === -->

    </div>
</body>
</html>