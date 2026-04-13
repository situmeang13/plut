<?php
// ==========================================
// FILE KONEKSI DATABASE
// DATABASE : plut
// ==========================================

$host     = "localhost";
$user     = "root";
$password = "";          // default XAMPP
$database = "plut";

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
