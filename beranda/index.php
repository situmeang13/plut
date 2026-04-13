<?php
include '../koneksi/koneksi.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Tanggal hari ini
$today = date('Y-m-d');

// Total produk
$total_produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang"))['total'];

// Barang kadaluarsa
$barang_kadaluarsa = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang WHERE tanggal_expired < '$today'"))['total'];

// Barang mendekati kadaluarsa (7 hari dari hari ini)
$barang_hampir_kadaluarsa = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang WHERE tanggal_expired BETWEEN '$today' AND DATE_ADD('$today', INTERVAL 7 DAY)"))['total'];
?>

<div class="main-content">
    <div class="topbar mb-4">
        <h4 class="mb-0">Dashboard</h4>
        <small class="text-muted">Ringkasan inventaris</small>
    </div>

    <div class="row g-3 mb-4">
        <!-- Total Produk -->
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Produk</h5>
                    <p class="card-text fs-4"><?= $total_produk; ?></p>
                </div>
            </div>
        </div>

        <!-- Barang Kadaluarsa -->
        <div class="col-md-4">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5 class="card-title">Kadaluarsa</h5>
                    <p class="card-text fs-4"><?= $barang_kadaluarsa; ?></p>
                </div>
            </div>
        </div>

        <!-- Barang Hampir Kadaluarsa -->
        <div class="col-md-4">
            <div class="card text-dark bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Hampir Kadaluarsa</h5>
                    <p class="card-text fs-4"><?= $barang_hampir_kadaluarsa; ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Aksi Cepat -->
    <div class="mb-4">
        <a href="../barang_masuk/barang_masuk.php" class="btn btn-success me-2">
            <i class="bi bi-plus-circle me-1"></i> Tambah Barang Baru
        </a>
        <a href="../barang_keluar/barang_keluar.php" class="btn btn-primary">
            <i class="bi bi-box-arrow-up-right me-1"></i> Tambah Barang Keluar
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
