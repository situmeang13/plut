<?php
include '../koneksi/koneksi.php';

$id_keluar  = $_POST['id_keluar'] ?? '';
$id_barang  = $_POST['id_barang'] ?? '';
$jumlah     = $_POST['jumlah'] ?? '';
$tanggal    = $_POST['tanggal'] ?? '';
$tujuan     = $_POST['tujuan'] ?? '';
$keterangan = $_POST['keterangan'] ?? '';
$stok_lama  = $_POST['stok_lama'] ?? 0;

if(!$id_keluar || !$id_barang || !$jumlah || !$tanggal){
    echo "Data tidak lengkap."; exit;
}

// Ambil stok saat ini
$stok_query = mysqli_query($koneksi, "SELECT stok FROM barang WHERE id_barang='$id_barang'");
$barang = mysqli_fetch_assoc($stok_query);

// Hitung stok baru
$stok_baru = $barang['stok'] + $stok_lama - $jumlah;

if($stok_baru < 0){
    echo "Jumlah keluar melebihi stok barang."; exit;
}

// Update data barang keluar
$query = "UPDATE barang_keluar 
          SET id_barang='$id_barang', jumlah='$jumlah', tanggal='$tanggal',
              tujuan='$tujuan', keterangan='$keterangan'
          WHERE id_keluar='$id_keluar'";

if(mysqli_query($koneksi, $query)){
    // Update stok barang
    mysqli_query($koneksi, "UPDATE barang SET stok='$stok_baru' WHERE id_barang='$id_barang'");
    header("Location: barang_keluar.php");
    exit;
}else{
    echo "Gagal update: ".mysqli_error($koneksi);
}
