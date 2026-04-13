<!-- Mobile Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Mobile Toggle Button (Fixed Position for easy access) -->
<button class="btn btn-primary d-md-none rounded-circle shadow-lg" id="mobileToggleBtn" style="position: fixed; bottom: 20px; right: 20px; z-index: 1050; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
    <i class="bi bi-list fs-1"></i>
</button>

<div class="sidebar d-flex flex-column" id="mainSidebar">
    <div class="sidebar-header">
        INVENTARIS PLUT
    </div>

    <?php $page = basename($_SERVER['PHP_SELF']); ?>
    <nav class="nav flex-column flex-grow-1 mt-3">
        <a href="../beranda/index.php" class="nav-link <?= $page == 'index.php' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="../barang_masuk/barang_masuk.php" class="nav-link <?= $page == 'barang_masuk.php' ? 'active' : '' ?>">
            <i class="bi bi-box-seam"></i> Barang Masuk
        </a>
        <a href="../barang_keluar/barang_keluar.php" class="nav-link <?= $page == 'barang_keluar.php' ? 'active' : '' ?>">
            <i class="bi bi-arrow-down-circle"></i> Barang Keluar
        </a>
        <a href="../data_barang/data_barang.php" class="nav-link <?= $page == 'data_barang.php' ? 'active' : '' ?>">
            <i class="bi bi-arrow-up-circle"></i> Data Barang 
        </a>
        <a href="../supplier/supplier.php" class="nav-link <?= $page == 'supplier.php' ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Supplier
        </a>

        <hr class="mx-3">

        <a href="../laporan/laporan.php" class="nav-link <?= $page == 'laporan.php' ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-bar-graph"></i> Laporan
        </a>
    </nav>

    <div class="p-3">
        <a href="../auth/logout.php" class="nav-link text-danger">
            <i class="bi bi-box-arrow-right"></i> Keluar
        </a>
    </div>
</div>
