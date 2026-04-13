<?php
include '../koneksi/koneksi.php';

$id_supplier = $_POST['id_supplier'];
$nama_supplier = $_POST['nama_supplier'];
$nama_barang = $_POST['nama_barang'];
$telepon = $_POST['telepon'];
$alamat = $_POST['alamat'];

$query = "UPDATE supplier SET 
          nama_supplier='$nama_supplier',
          nama_barang='$nama_barang',
          telepon='$telepon',
          alamat='$alamat'
          WHERE id_supplier='$id_supplier'";

if(mysqli_query($koneksi, $query)){
    header('Location: supplier.php');
    exit;
}else{
    echo "Gagal update: " . mysqli_error($koneksi);
}
?>
