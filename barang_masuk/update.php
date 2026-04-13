<?php
include '../koneksi/koneksi.php';

// Cek apakah ada id yang dikirim
if (!isset($_GET['id'])) {
    header("Location: ../data_barang/data_barang.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data barang dari database
$query = mysqli_query($koneksi, "SELECT * FROM barang_masuk WHERE id_barang='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location.href='../data_barang/data_barang.php';</script>";
    exit;
}

// Proses update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_barang = mysqli_real_escape_string($koneksi, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $kategori    = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
    $tanggal_produksi = mysqli_real_escape_string($koneksi, $_POST['tanggal_produksi']);
    $tanggal_expired  = mysqli_real_escape_string($koneksi, $_POST['tanggal_expired']);
    $harga       = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $jumlah      = mysqli_real_escape_string($koneksi, $_POST['jumlah']);
    $tanggal     = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $keterangan  = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    // Validasi tanggal kadaluarsa
    if ($tanggal_expired < $tanggal_produksi) {
        echo "<script>alert('Tanggal kadaluarsa harus setelah tanggal produksi!'); window.history.back();</script>";
        exit;
    }

    // Update data
    $update = "UPDATE barang_masuk SET
                kode_barang='$kode_barang',
                nama_barang='$nama_barang',
                id_kategori='$kategori',
                tanggal_produksi='$tanggal_produksi',
                tanggal_expired='$tanggal_expired',
                harga='$harga',
                jumlah='$jumlah',
                tanggal='$tanggal',
                keterangan='$keterangan'
               WHERE id_barang='$id'";

    if (mysqli_query($koneksi, $update)) {
        header("Location: ../data_barang/data_barang.php?pesan=updated");
        exit;
    } else {
        echo "Gagal update: " . mysqli_error($koneksi);
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar mb-4">
        <h4>Edit Barang Masuk</h4>
        <small class="text-muted">Ubah informasi barang masuk</small>
    </div>

    <div class="card mb-4">
        <div class="card-header fw-semibold">
            <i class="bi bi-pencil-square me-2"></i> Edit Barang
        </div>
        <div class="card-body">
            <form action="" method="POST" id="formUpdateBarang">
                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control" value="<?= htmlspecialchars($data['kode_barang']); ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" value="<?= htmlspecialchars($data['nama_barang']); ?>" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="id_kategori" class="form-control" value="<?= htmlspecialchars($data['id_kategori']); ?>" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal Produksi</label>
                        <input type="date" name="tanggal_produksi" class="form-control" value="<?= $data['tanggal_produksi']; ?>" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal Kadaluarsa</label>
                        <input type="date" name="tanggal_expired" class="form-control" value="<?= $data['tanggal_expired']; ?>" required>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" class="form-control" min="0" value="<?= $data['harga']; ?>" required>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" min="1" value="<?= $data['jumlah']; ?>" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal']; ?>" required>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2"><?= htmlspecialchars($data['keterangan']); ?></textarea>
                    </div>

                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Update
                    </button>
                    <a href="../data_barang/data_barang.php" class="btn btn-secondary ms-2">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
