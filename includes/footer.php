<footer class="text-center text-muted mt-5 mb-3">
    <hr>
    <small>&copy; <?= date('Y'); ?> Inventory Management System | PLUT</small>
</footer>

<!-- Bootstrap 5 JS (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Script Mobile Sidebar Config
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('mobileToggleBtn');
        const sidebar = document.getElementById('mainSidebar'); // Perlu ID ini di sidebar.php
        const overlay = document.getElementById('sidebarOverlay');

        // Fungsi buka/tutup
        function toggleSidebar() {
            // Cek apakah element ada (untuk menghindari error di halaman login misalnya)
            if(sidebar && overlay) {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
            }
        }

        // Event Listeners
        if(toggleBtn) {
            toggleBtn.addEventListener('click', function(e) {
                e.stopPropagation(); // Stop event bubbling
                toggleSidebar();
            });
        }

        if(overlay) {
            overlay.addEventListener('click', toggleSidebar);
        }
    });
</script>

</body>
</html>
