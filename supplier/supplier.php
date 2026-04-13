<?php
include '../koneksi/koneksi.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// ===============================
// PENCARIAN
// ===============================
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';

// ===============================
// PAGINATION
// ===============================
$limit = 5; // jumlah data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Hitung total data
$count_query = "SELECT COUNT(*) AS total FROM supplier";
if(!empty($search)){
    $count_query .= " WHERE nama_supplier LIKE '%$search%' OR nama_barang LIKE '%$search%'";
}
$count_result = mysqli_query($koneksi, $count_query);
$total_row = mysqli_fetch_assoc($count_result)['total'];
$total_page = ceil($total_row / $limit);

// ===============================
// AMBIL DATA SUPPLIER DENGAN LIMIT
// ===============================
$query = "SELECT * FROM supplier";
if(!empty($search)){
    $query .= " WHERE nama_supplier LIKE '%$search%' OR nama_barang LIKE '%$search%'";
}
$query .= " ORDER BY id_supplier DESC LIMIT $start, $limit";

$data_supplier = mysqli_query($koneksi, $query);
?>

<div class="main-content">
    <div class="topbar mb-4">
        <div>
            <h4 class="mb-0">Supplier</h4>
            <small class="text-muted">Data supplier toko/gudang</small>
        </div>
    </div>

    <!-- FORM TAMBAH SUPPLIER -->
    <div class="card mb-4">
        <div class="card-header fw-semibold">
            <i class="bi bi-person-plus me-2"></i> Tambah Supplier
        </div>
        <div class="card-body">
            <form action="simpan.php" method="POST">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Nama Supplier</label>
                        <input type="text" name="nama_supplier" class="form-control" placeholder="Nama supplier" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" placeholder="Nama barang">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Telepon</label>
                        <input type="text" name="telepon" class="form-control" placeholder="08123456789">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control" placeholder="Alamat supplier">
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i> Simpan</button>
                    <button type="reset" class="btn btn-secondary"><i class="bi bi-x-circle me-1"></i> Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL SUPPLIER -->
    <div class="table-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Daftar Supplier</h5>
            <form method="GET" class="d-flex">
                <input type="text" name="search" class="form-control form-control-sm me-2" placeholder="Cari supplier atau barang..." value="<?= htmlspecialchars($search); ?>">
                <button class="btn btn-sm btn-primary">Cari</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Supplier</th>
                        <th>Nama Barang</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th>Created At</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(mysqli_num_rows($data_supplier) > 0): ?>
                    <?php $no = $start + 1; while($row = mysqli_fetch_assoc($data_supplier)): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['nama_supplier']); ?></td>
                        <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                        <td><?= htmlspecialchars($row['telepon']); ?></td>
                        <td><?= htmlspecialchars($row['alamat']); ?></td>
                        <td><?= date('d-m-Y H:i', strtotime($row['created_at'])); ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id_supplier']; ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="hapus.php?id=<?= $row['id_supplier']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus supplier ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">Data supplier tidak ditemukan</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <?php if($total_page > 1): ?>
            <nav>
                <ul class="pagination">
                    <?php for($i=1; $i<=$total_page; $i++): ?>
                        <li class="page-item <?= ($i==$page) ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i; ?>&search=<?= htmlspecialchars($search); ?>"><?= $i; ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
