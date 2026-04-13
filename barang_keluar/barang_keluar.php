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
$start = ($page > 1) ? ($page - 1) * $limit : 0;

// ===============================
// AMBIL DATA BARANG UNTUK SELECT
// ===============================
$barang_query = mysqli_query($koneksi, "SELECT id_barang, nama_barang FROM barang ORDER BY nama_barang ASC");

// ===============================
// HITUNG TOTAL DATA
// ===============================
$count_query = "SELECT COUNT(*) as total FROM barang_keluar bk
                LEFT JOIN barang b ON bk.id_barang = b.id_barang";
if(!empty($search)){
    $count_query .= " WHERE b.nama_barang LIKE '%$search%' OR bk.tujuan LIKE '%$search%'";
}
$total_result = mysqli_query($koneksi, $count_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_data = $total_row['total'];
$total_page = ceil($total_data / $limit);

// ===============================
// AMBIL DATA BARANG KELUAR
// ===============================
$data_query = "SELECT bk.*, b.nama_barang 
               FROM barang_keluar bk
               LEFT JOIN barang b ON bk.id_barang = b.id_barang";
if(!empty($search)){
    $data_query .= " WHERE b.nama_barang LIKE '%$search%' OR bk.tujuan LIKE '%$search%'";
}
$data_query .= " ORDER BY bk.tanggal DESC LIMIT $start, $limit";
$data_keluar = mysqli_query($koneksi, $data_query);
?>

<div class="main-content">
    <div class="topbar mb-4">
        <h4 class="mb-0">Barang Keluar</h4>
        <small class="text-muted">Pencatatan barang keluar dari gudang</small>
    </div>

    <!-- FORM INPUT BARANG KELUAR -->
    <div class="card mb-4">
        <div class="card-header fw-semibold">
            <i class="bi bi-box-arrow-up me-2"></i> Tambah Barang Keluar
        </div>
        <div class="card-body">
            <form action="simpan.php" method="POST">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Nama Barang</label>
                        <select name="id_barang" class="form-control" required>
                            <option value="">-- Pilih Barang --</option>
                            <?php while($b = mysqli_fetch_assoc($barang_query)): ?>
                                <option value="<?= $b['id_barang']; ?>"><?= htmlspecialchars($b['nama_barang']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" min="1" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tujuan</label>
                        <input type="text" name="tujuan" class="form-control" placeholder="Contoh: Cabang A">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Opsional"></textarea>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                    <button type="reset" class="btn btn-secondary">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- FORM PENCARIAN -->
    <form method="GET" class="d-flex mb-3">
        <input type="text" name="search" class="form-control form-control-sm me-2" placeholder="Cari nama barang / tujuan..." value="<?= htmlspecialchars($search); ?>">
        <button class="btn btn-sm btn-primary">Cari</button>
    </form>

    <!-- TABEL DATA BARANG KELUAR (STYLE SEPERTI DATA BARANG) -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Tanggal</th>
                    <th>Tujuan</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($data_keluar) > 0): ?>
                    <?php $no = $start + 1; while($row = mysqli_fetch_assoc($data_keluar)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                            <td><?= $row['jumlah']; ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                            <td><?= htmlspecialchars($row['tujuan'] ?? '-'); ?></td>
                            <td><?= htmlspecialchars($row['keterangan'] ?? '-'); ?></td>
                            <td>
                                <a href="edit.php?id=<?= $row['id_keluar']; ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a href="hapus.php?id=<?= $row['id_keluar']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">Data barang keluar belum tersedia</td>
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
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i; ?>&search=<?= urlencode($search); ?>"><?= $i; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
