<?php
include '../koneksi/koneksi.php';
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="main-content">
    <div class="topbar mb-4">
        <h4 class="mb-0">Barang Masuk</h4>
        <small class="text-muted">Form input barang masuk gudang</small>
    </div>

    <div class="card mb-4">
        <div class="card-header fw-semibold">
            <i class="bi bi-arrow-down-circle me-2"></i> Tambah Barang Masuk
        </div>
        <div class="card-body">
            <form action="simpan.php" method="POST" id="formBarangMasuk">
                <div class="row g-3">

                    <!-- NAMA BARANG -->
                    <div class="col-md-4">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Kopi Arabica 250g" required>
                    </div>

                    <!-- KATEGORI -->
                    <div class="col-md-3">
                        <label class="form-label">Kategori</label>
                        <select name="id_kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php
                            $kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                            while($row = mysqli_fetch_assoc($kategori)){
                                echo "<option value='".$row['id_kategori']."'>".$row['nama_kategori']."</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- HARGA -->
                    <div class="col-md-2">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" class="form-control" min="0" step="0.01" required>
                    </div>

                    <!-- STOK -->
                    <div class="col-md-2">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" min="1" required>
                    </div>

                    <!-- TANGGAL KADALUARSA -->
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Kadaluarsa</label>
                        <input type="date" name="tanggal_expired" class="form-control">
                    </div>

                    <!-- KETERANGAN -->
                    <div class="col-md-12">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Opsional"></textarea>
                    </div>

                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i> Simpan</button>
                    <button type="button" class="btn btn-secondary ms-2" onclick="document.getElementById('formBarangMasuk').reset();"><i class="bi bi-x-circle me-1"></i> Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
