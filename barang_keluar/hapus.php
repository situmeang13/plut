<?php
include '../koneksi/koneksi.php';

$id = $_GET['id'] ?? '';
if(!$id){ echo "ID tidak ditemukan."; exit; }

// Ambil data barang keluar
$result = mysqli_query($koneksi, "SELECT * FROM barang_keluar WHERE id_keluar='$id'");
$row = mysqli_fetch_assoc($result);
if(!$row){ echo "Data tidak ditemukan."; exit; }

// Kembalikan stok barang
$barang = mysqli_query($koneksi, "SELECT stok FROM barang WHERE id_barang='{$row['id_barang']}'");
$b = mysqli_fetch_assoc($barang);
$stok_baru = $b['stok'] + $row['jumlah'];
mysqli_query($koneksi, "UPDATE barang SET stok='$stok_baru' WHERE id_barang='{$row['id_barang']}'");

// Hapus data barang keluar
mysqli_query($koneksi, "DELETE FROM barang_keluar WHERE id_keluar='$id'");
header("Location: barang_keluar.php");
exit;
