<?php
session_start();
include 'config/koneksi.php';

// Pastikan hanya admin yang bisa mengakses file ini
if ($_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM users WHERE id='$id'");

header("Location: index.php");
?>