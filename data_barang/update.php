<?php
include '../koneksi/koneksi.php';

// Ambil data dari form
$id_barang       = mysqli_real_escape_string($koneksi, $_POST['id_barang']);
$nama_barang     = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
$id_kategori     = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
$harga           = mysqli_real_escape_string($koneksi, $_POST['harga']);
$stok            = mysqli_real_escape_string($koneksi, $_POST['stok']);
$tanggal_expired = mysqli_real_escape_string($koneksi, $_POST['tanggal_expired']);
$keterangan      = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

// Update data
$update = mysqli_query($koneksi, "UPDATE barang SET 
    nama_barang='$nama_barang',
    id_kategori='$id_kategori',
    harga='$harga',
    stok='$stok',
    tanggal_expired='$tanggal_expired',
    keterangan='$keterangan'
    WHERE id_barang='$id_barang'");

if($update){
    header("Location: ../data_barang/data_barang.php?pesan=update");
    exit();
}else{
    echo "Gagal update: ".mysqli_error($koneksi);
}
?>
