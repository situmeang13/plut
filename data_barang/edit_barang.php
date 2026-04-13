<?php
include '../koneksi/koneksi.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Ambil ID barang
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data barang
$result = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'");
if(mysqli_num_rows($result) == 0){
    echo "<div class='alert alert-danger'>Barang tidak ditemukan!</div>";
    exit();
}
$row = mysqli_fetch_assoc($result);

// Ambil semua kategori untuk dropdown
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
?>

<div class="main-content">
    <div class="topbar mb-4">
        <h4 class="mb-0">Edit Barang</h4>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="update_barang.php" method="POST">
                <input type="hidden" name="id_barang" value="<?= $row['id_barang']; ?>">

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" value="<?= $row['nama_barang']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php while($k = mysqli_fetch_assoc($kategori)): ?>
                            <option value="<?= $k['id_kategori']; ?>" <?= ($k['id_kategori'] == $row['id_kategori']) ? 'selected' : ''; ?>>
                                <?= $k['nama_kategori']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" min="0" step="0.01" value="<?= $row['harga']; ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" min="0" value="<?= $row['stok']; ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Expired</label>
                    <input type="date" name="tanggal_expired" class="form-control" value="<?= $row['tanggal_expired']; ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2"><?= $row['keterangan']; ?></textarea>
                </div>

                <button type="submit" class="btn btn-success">Update</button>
                <a href="../data_barang/data_barang.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
