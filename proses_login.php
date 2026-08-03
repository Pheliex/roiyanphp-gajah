<?php
session_start();
include 'config/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

// Cek data di tabel users
$data = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
$cek = mysqli_num_rows($data);

if ($cek > 0) {
    $akun = mysqli_fetch_assoc($data);
    
    $_SESSION['username'] = $username;
    $_SESSION['role'] = $akun['role']; // Simpan status apakah dia admin atau user
    $_SESSION['status'] = "login";
    
    header("Location: index.php");
} else {
    header("Location: login.php?pesan=gagal");
}
?>