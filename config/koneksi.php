<?php
$host     = "localhost";
$user     = "root";     
$password = "";         
$db_name  = "roiyanphpgajah"; 

$koneksi = mysqli_connect($host, $user, $password, $db_name);

if (!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}
?>