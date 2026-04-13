<?php
include '../koneksi/koneksi.php';

$nama_supplier = $_POST['nama_supplier'] ?? '';
$nama_barang = $_POST['nama_barang'] ?? '';
$telepon = $_POST['telepon'] ?? '';
$alamat = $_POST['alamat'] ?? '';

$query = "INSERT INTO supplier (nama_supplier, nama_barang, telepon, alamat) 
          VALUES ('$nama_supplier', '$nama_barang', '$telepon', '$alamat')";

if(mysqli_query($koneksi, $query)){
    header('Location: supplier.php');
    exit;
}else{
    echo "Gagal menyimpan: " . mysqli_error($koneksi);
}
?>
