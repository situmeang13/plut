<?php
include '../koneksi/koneksi.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Ambil keyword pencarian
$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($koneksi, $_GET['keyword']) : '';

// Ambil filter status kadaluarsa
$status_expired = isset($_GET['status_expired']) ? $_GET['status_expired'] : '';

// Pagination setup
$per_page = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $per_page;

// Bangun kondisi WHERE
$where = [];
if($keyword != ""){
    $where[] = "(b.nama_barang LIKE '%$keyword%' OR k.nama_kategori LIKE '%$keyword%')";
}

if($status_expired == 'kadaluarsa'){
    $where[] = "b.tanggal_expired < CURDATE()";
} elseif($status_expired == 'hampir'){
    $where[] = "b.tanggal_expired BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
}

$where_sql = "";
if(count($where) > 0){
    $where_sql = "WHERE " . implode(" AND ", $where);
}

// Hitung total data sesuai filter
$total_data_query = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang b LEFT JOIN kategori k ON b.id_kategori = k.id_kategori $where_sql");
$total_data_row = mysqli_fetch_assoc($total_data_query);
$total_data = $total_data_row['total'];
$total_pages = ceil($total_data / $per_page);

// Ambil data sesuai halaman dan filter
$data = mysqli_query($koneksi, "SELECT b.*, k.nama_kategori 
    FROM barang b 
    LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
    $where_sql
    ORDER BY b.created_at DESC 
    LIMIT $start, $per_page");
?>

<div class="main-content">
    <div class="topbar mb-4">
        <h4 class="mb-0">Data Barang</h4>
        <small class="text-muted">Ringkasan barang masuk gudang</small>
    </div>

    <div class="card">
        <div class="card-body">

            <!-- Form Pencarian & Filter -->
            <form method="GET" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-6">
                        <input type="text" name="keyword" class="form-control" placeholder="Cari nama barang atau kategori..." value="<?= htmlspecialchars($keyword) ?>">
                    </div>
                    <div class="col-md-4">
                        <select name="status_expired" class="form-select">
                            <option value="">Semua</option>
                            <option value="kadaluarsa" <?= $status_expired=='kadaluarsa' ? 'selected' : '' ?>>Kadaluarsa</option>
                            <option value="hampir" <?= $status_expired=='hampir' ? 'selected' : '' ?>>Hampir Kadaluarsa</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100" type="submit">Cari</button>
                    </div>
                </div>
            </form>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Expired</th>
                        <th>Keterangan</th>
                        <th>Created At</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = $start + 1;
                while($row = mysqli_fetch_assoc($data)){
                    $tanggal_expired = $row['tanggal_expired'];
                    $hari_ini = date('Y-m-d');
                    $warna = '';
                    $tanda = '';

                    if(!empty($tanggal_expired)){
                        $diff = (strtotime($tanggal_expired) - strtotime($hari_ini)) / (60*60*24);
                        if($diff < 0){
                            $warna = '#f8d7da'; // merah kadaluarsa
                            $tanda = '❌';
                        } elseif($diff <= 7){
                            $warna = '#fff3cd'; // kuning 7 hari
                            $tanda = '⚠️';
                        } else {
                            $warna = '#d4edda'; // hijau aman
                        }
                    } else {
                        $warna = '#d4edda';
                    }

                    echo "<tr style='background-color:$warna;'>
                            <td>".$no++."</td>
                            <td>".$row['nama_barang']." $tanda</td>
                            <td>".$row['nama_kategori']."</td>
                            <td>".$row['harga']."</td>
                            <td>".$row['stok']."</td>
                            <td>".$row['tanggal_expired']."</td>
                            <td>".$row['keterangan']."</td>
                            <td>".$row['created_at']."</td>
                            <td>
                                <a href='edit_barang.php?id=".$row['id_barang']."' class='btn btn-sm btn-warning'>Edit</a>
                                <a href='hapus_barang.php?id=".$row['id_barang']."' class='btn btn-sm btn-danger' onclick='return confirm(\"Yakin ingin hapus barang ini?\");'>Hapus</a>
                            </td>
                          </tr>";
                }
                ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <nav>
                <ul class="pagination">
                    <?php
                    for($i=1; $i<=$total_pages; $i++){
                        $active = ($i==$page) ? 'active' : '';
                        echo "<li class='page-item $active'><a class='page-link' href='data_barang.php?page=$i&keyword=".urlencode($keyword)."&status_expired=$status_expired'>$i</a></li>";
                    }
                    ?>
                </ul>
            </nav>

        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
