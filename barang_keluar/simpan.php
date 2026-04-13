<?php
include '../koneksi/koneksi.php';

// Ambil data dari form
$id_barang  = $_POST['id_barang'] ?? '';
$jumlah     = $_POST['jumlah'] ?? '';
$tanggal    = $_POST['tanggal'] ?? '';
$tujuan     = $_POST['tujuan'] ?? '';
$keterangan = $_POST['keterangan'] ?? '';

// Validasi input wajib
if(!$id_barang || !$jumlah || !$tanggal){
    echo "Data tidak lengkap."; exit;
}

// Cek stok barang
$stok_query = mysqli_query($koneksi, "SELECT stok, nama_barang FROM barang WHERE id_barang='$id_barang'");
if(mysqli_num_rows($stok_query) == 0){
    echo "Barang tidak ditemukan."; exit;
}

$barang = mysqli_fetch_assoc($stok_query);

if($jumlah > $barang['stok']){
    echo "Jumlah keluar melebihi stok barang ({$barang['stok']}) untuk {$barang['nama_barang']}."; exit;
}

// Simpan ke database barang_keluar
$query = "INSERT INTO barang_keluar (id_barang, jumlah, tanggal, tujuan, keterangan)
          VALUES ('$id_barang', '$jumlah', '$tanggal', '$tujuan', '$keterangan')";

if(mysqli_query($koneksi, $query)){
    // Kurangi stok barang
    $update_stok = $barang['stok'] - $jumlah;
    mysqli_query($koneksi, "UPDATE barang SET stok='$update_stok' WHERE id_barang='$id_barang'");

    // Redirect ke halaman barang_keluar
    header("Location: barang_keluar.php");
    exit;
}else{
    echo "Gagal menyimpan data: ".mysqli_error($koneksi);
}
