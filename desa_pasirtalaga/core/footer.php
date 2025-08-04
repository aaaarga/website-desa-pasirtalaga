<footer class="site-footer-main">
    <div class="container">
        <p>&copy; <?= date('Y') ?> Pemerintah Desa Pasirtalaga. Semua Hak Dilindungi.</p>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabLinks = document.querySelectorAll('.nav-tabs .nav-link');
    const tabPanes = document.querySelectorAll('.tab-content .tab-pane');

    tabLinks.forEach(function(link) {
        link.addEventListener('click', function(event) {
            event.preventDefault(); // Mencegah link pindah halaman

            // Hapus kelas 'active' dari semua link dan pane
            tabLinks.forEach(l => l.classList.remove('active'));
            tabPanes.forEach(p => p.classList.remove('active'));

            // Tambahkan kelas 'active' ke link yang diklik
            this.classList.add('active');

            // Tampilkan pane yang sesuai
            const activeTabId = this.getAttribute('data-tab');
            const activePane = document.getElementById(activeTabId);
            if (activePane) {
                activePane.classList.add('active');
            }
        });
    });
});
</script>

</body>
</html>