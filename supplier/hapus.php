<?php
include '../koneksi/koneksi.php';

$id = $_GET['id'] ?? '';
if(!$id) { echo "ID supplier tidak ditemukan."; exit; }

$query = "DELETE FROM supplier WHERE id_supplier='$id'";

if(mysqli_query($koneksi, $query)){
    header('Location: supplier.php');
    exit;
}else{
    echo "Gagal hapus: " . mysqli_error($koneksi);
}
?>
