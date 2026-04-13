<?php
include '../koneksi/koneksi.php';

// Ambil data dari form dan escape
$nama_barang     = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
$id_kategori     = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
$harga           = mysqli_real_escape_string($koneksi, $_POST['harga']);
$stok            = mysqli_real_escape_string($koneksi, $_POST['stok']);
$tanggal_expired = mysqli_real_escape_string($koneksi, $_POST['tanggal_expired']);
$keterangan      = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

// Cek kategori valid
$cek_kategori = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori='$id_kategori'");
if(mysqli_num_rows($cek_kategori) == 0){
    die("Kategori tidak valid!");
}

// Insert ke tabel barang
$insert = mysqli_query($koneksi, "INSERT INTO barang 
    (nama_barang, id_kategori, harga, stok, tanggal_expired, keterangan) 
    VALUES 
    ('$nama_barang','$id_kategori','$harga','$stok','$tanggal_expired','$keterangan')");

if($insert){
    header("Location: ../data_barang/data_barang.php?pesan=berhasil");
    exit();
}else{
    echo "Gagal menyimpan: " . mysqli_error($koneksi);
}
?>
