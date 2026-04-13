<?php
include '../koneksi/koneksi.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// ===============================
// Filter kategori & bulan
// ===============================
$filter_kategori = $_GET['kategori'] ?? '';
$filter_bulan = $_GET['bulan'] ?? '';

// ===============================
// Kondisi tambahan untuk query
// ===============================
$where_masuk = [];
$where_keluar = [];

if($filter_kategori != ''){
    $where_masuk[] = "id_kategori = '$filter_kategori'";
    $where_keluar[] = "b.id_kategori = '$filter_kategori'";
}

if($filter_bulan != ''){
    $tanggal_mulai = $filter_bulan . "-01";
    $tanggal_akhir = date("Y-m-t", strtotime($tanggal_mulai));
    $where_masuk[] = "created_at BETWEEN '$tanggal_mulai' AND '$tanggal_akhir'";
    $where_keluar[] = "bk.tanggal BETWEEN '$tanggal_mulai' AND '$tanggal_akhir'";
}

$where_masuk_sql = count($where_masuk) ? "WHERE " . implode(' AND ', $where_masuk) : '';
$where_keluar_sql = count($where_keluar) ? "WHERE " . implode(' AND ', $where_keluar) : '';

// ===============================
// Query Data
// ===============================
$barang_masuk_query = mysqli_query($koneksi, "SELECT COUNT(*) as total_masuk, SUM(stok) as jumlah_masuk FROM barang $where_masuk_sql");
$barang_masuk = mysqli_fetch_assoc($barang_masuk_query);

$barang_keluar_query = mysqli_query($koneksi, "
    SELECT COUNT(*) as total_keluar, SUM(jumlah) as jumlah_keluar 
    FROM barang_keluar bk
    LEFT JOIN barang b ON bk.id_barang = b.id_barang
    $where_keluar_sql
");
$barang_keluar = mysqli_fetch_assoc($barang_keluar_query);

$barang_kadaluarsa_query = mysqli_query($koneksi, "SELECT COUNT(*) as total_kadaluarsa FROM barang WHERE tanggal_expired < CURDATE()");
$barang_kadaluarsa = mysqli_fetch_assoc($barang_kadaluarsa_query);

$barang_hampir_query = mysqli_query($koneksi, "SELECT COUNT(*) as total_hampir FROM barang WHERE tanggal_expired BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)");
$barang_hampir = mysqli_fetch_assoc($barang_hampir_query);

$supplier_query = mysqli_query($koneksi, "SELECT COUNT(*) as total_supplier FROM supplier");
$supplier = mysqli_fetch_assoc($supplier_query);
?>

<div class="main-content">
    <div class="topbar mb-4">
        <h4 class="mb-0">Laporan Data Gudang</h4>
        <small class="text-muted">Ringkasan data barang dan supplier</small>
    </div>

    <!-- FORM FILTER & EXCEL -->
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                <?php
                $kategori_query = mysqli_query($koneksi, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");
                while($k = mysqli_fetch_assoc($kategori_query)){
                    $selected = ($filter_kategori==$k['id_kategori']) ? 'selected' : '';
                    echo "<option value='".$k['id_kategori']."' $selected>".$k['nama_kategori']."</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-4">
            <input type="month" name="bulan" class="form-control" value="<?= htmlspecialchars($filter_bulan) ?>">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
        <div class="col-md-2">
            <a href="export_excel.php?<?= http_build_query($_GET) ?>" class="btn btn-success w-100">
                <i class="bi bi-download"></i> Unduh Excel
            </a>
        </div>
    </form>

    <!-- DASHBOARD RINGKASAN -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Total Barang Masuk</h5>
                    <p class="display-6"><?= $barang_masuk['total_masuk']; ?> Produk</p>
                    <small>Jumlah unit: <?= $barang_masuk['jumlah_masuk'] ?? 0 ?></small>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Total Barang Keluar</h5>
                    <p class="display-6"><?= $barang_keluar['total_keluar']; ?> Produk</p>
                    <small>Jumlah unit: <?= $barang_keluar['jumlah_keluar'] ?? 0 ?></small>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Barang Kadaluarsa</h5>
                    <p class="display-6"><?= $barang_kadaluarsa['total_kadaluarsa']; ?> Produk</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Barang Hampir Kadaluarsa (7 hari)</h5>
                    <p class="display-6"><?= $barang_hampir['total_hampir']; ?> Produk</p>
                </div>
            </div>
        </div>
        <div class="col-md-12 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Total Supplier</h5>
                    <p class="display-6"><?= $supplier['total_supplier']; ?> Supplier</p>
                </div>
            </div>
        </div>
    </div>

    <!-- GRAFIK -->
    <div class="card mb-4">
        <div class="card-header fw-semibold">Grafik Barang</div>
        <div class="card-body">
            <canvas id="grafikBarang"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('grafikBarang').getContext('2d');
const grafik = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Barang Masuk', 'Barang Keluar', 'Kadaluarsa', 'Hampir Kadaluarsa', 'Supplier'],
        datasets: [{
            label: 'Jumlah',
            data: [
                <?= $barang_masuk['total_masuk'] ?>,
                <?= $barang_keluar['total_keluar'] ?>,
                <?= $barang_kadaluarsa['total_kadaluarsa'] ?>,
                <?= $barang_hampir['total_hampir'] ?>,
                <?= $supplier['total_supplier'] ?>
            ],
            backgroundColor: [
                '#0d6efd','#198754','#dc3545','#ffc107','#6c757d'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                enabled: true,
                callbacks: {
                    label: function(context){
                        return context.parsed.y + " unit";
                    }
                }
            }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

<?php include '../includes/footer.php'; ?>
