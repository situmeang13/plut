<?php
include '../koneksi/koneksi.php';

// Ambil ID barang
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Hapus barang
$hapus = mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang='$id'");

if($hapus){
    header("Location: ../data_barang/data_barang.php?pesan=hapus");
    exit();
}else{
    echo "Gagal hapus: ".mysqli_error($koneksi);
}
?>
