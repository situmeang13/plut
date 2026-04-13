<?php
include '../koneksi/koneksi.php';

// ==============================
// Ambil data barang keluar
// ==============================
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
$where = '';
if(!empty($search)){
    $where = "WHERE b.nama_barang LIKE '%$search%' OR bk.tujuan LIKE '%$search%'";
}

$query = "SELECT bk.id_keluar, b.nama_barang, bk.jumlah, bk.tanggal, bk.tujuan, bk.keterangan 
          FROM barang_keluar bk
          LEFT JOIN barang b ON bk.id_barang = b.id_barang
          $where
          ORDER BY bk.tanggal DESC";

$result = mysqli_query($koneksi, $query);

// ==============================
// Set Header CSV untuk Excel
// ==============================
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_barang_keluar.xls");
header("Cache-Control: max-age=0");

// ==============================
// Output CSV
// ==============================
echo "No\tNama Barang\tJumlah\tTanggal\tTujuan\tKeterangan\n";

$no = 1;
while($row = mysqli_fetch_assoc($result)){
    echo $no . "\t" .
         $row['nama_barang'] . "\t" .
         $row['jumlah'] . "\t" .
         date('d-m-Y', strtotime($row['tanggal'])) . "\t" .
         ($row['tujuan'] ?? '-') . "\t" .
         ($row['keterangan'] ?? '-') . "\n";
    $no++;
}

exit;
?>
