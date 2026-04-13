<?php
include '../koneksi/koneksi.php';
include '../includes/header.php';
include '../includes/sidebar.php';

$id = $_GET['id'] ?? '';
if(!$id){ echo "ID tidak ditemukan."; exit; }

// Ambil data barang keluar
$result = mysqli_query($koneksi, "SELECT bk.*, b.nama_barang, b.stok FROM barang_keluar bk
                                  LEFT JOIN barang b ON bk.id_barang=b.id_barang
                                  WHERE bk.id_keluar='$id'");
$row = mysqli_fetch_assoc($result);

if(!$row){ echo "Data tidak ditemukan."; exit; }

// Ambil daftar barang untuk select
$barang_list = mysqli_query($koneksi, "SELECT id_barang, nama_barang, stok FROM barang");
?>

<div class="main-content">
    <div class="card">
        <div class="card-header">Edit Barang Keluar</div>
        <div class="card-body">
            <form action="update.php" method="POST">
                <input type="hidden" name="id_keluar" value="<?= $row['id_keluar']; ?>">
                <input type="hidden" name="stok_lama" value="<?= $row['jumlah']; ?>">
                
                <div class="mb-3">
                    <label>Barang</label>
                    <select name="id_barang" class="form-control" required>
                        <?php while($b = mysqli_fetch_assoc($barang_list)): ?>
                            <option value="<?= $b['id_barang']; ?>" 
                                <?= $b['id_barang']==$row['id_barang']?'selected':'' ?>>
                                <?= $b['nama_barang']; ?> (Stok: <?= $b['stok']; ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" value="<?= $row['jumlah']; ?>" min="1" required>
                </div>
                <div class="mb-3">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?= $row['tanggal']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Tujuan</label>
                    <input type="text" name="tujuan" class="form-control" value="<?= $row['tujuan']; ?>">
                </div>
                <div class="mb-3">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control"><?= $row['keterangan']; ?></textarea>
                </div>
                <button type="submit" class="btn btn-success">Update</button>
                <a href="barang_keluar.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
