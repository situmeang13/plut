<?php
include '../koneksi/koneksi.php';
include '../includes/header.php';
include '../includes/sidebar.php';

$id = $_GET['id'] ?? '';
if(!$id) { echo "ID supplier tidak ditemukan."; exit; }

$result = mysqli_query($koneksi, "SELECT * FROM supplier WHERE id_supplier='$id'");
$row = mysqli_fetch_assoc($result);

if(!$row) { echo "Data tidak ditemukan."; exit; }
?>

<div class="main-content">
    <div class="card">
        <div class="card-header">Edit Supplier</div>
        <div class="card-body">
            <form action="update.php" method="POST">
                <input type="hidden" name="id_supplier" value="<?= $row['id_supplier']; ?>">

                <div class="mb-3">
                    <label>Nama Supplier</label>
                    <input type="text" name="nama_supplier" class="form-control" value="<?= $row['nama_supplier']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" value="<?= $row['nama_barang']; ?>">
                </div>
                <div class="mb-3">
                    <label>Telepon</label>
                    <input type="text" name="telepon" class="form-control" value="<?= $row['telepon']; ?>">
                </div>
                <div class="mb-3">
                    <label>Alamat</label>
                    <input type="text" name="alamat" class="form-control" value="<?= $row['alamat']; ?>">
                </div>

                <button type="submit" class="btn btn-success">Update</button>
                <a href="supplier.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
