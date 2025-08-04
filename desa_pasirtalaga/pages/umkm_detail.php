<?php
include('../core/header.php');
include('../data/umkm_data.php');

$produk_id = isset($_GET['id']) ? (int)$_GET['id'] : -1;

if ($produk_id >= 0 && isset($produk_umkm[$produk_id])) {
    $produk = $produk_umkm[$produk_id];
} else {
    $produk = null;
}
?>

<div class="container">
    <div class="page-content-wrapper">
        <?php if ($produk): ?>
            <div class="produk-detail-grid">
                <div class="produk-gambar">
                    <img src="<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($produk['gambar']) ?>" alt="<?= htmlspecialchars($produk['nama']) ?>">
                </div>

                <div class="produk-info">
                    <span class="produk-kategori"><?= htmlspecialchars($produk['kategori']) ?></span>
                    <h1 class="produk-nama"><?= htmlspecialchars($produk['nama']) ?></h1>
                    <div class="produk-penilaian">
                        <div class="umkm-card-rating">
                            <?php for ($i = 0; $i < 5; $i++): ?>
                                <span class="star <?= ($i < $produk['rating']) ? 'filled' : '' ?>">&#9733;</span>
                            <?php endfor; ?>
                        </div>
                        <span>Penilaian (<?= count($produk['ulasan']) ?>)</span>
                    </div>
                    <div class="produk-harga">Rp <?= htmlspecialchars($produk['harga']) ?></div>
                    <p class="produk-deskripsi-singkat"><?= htmlspecialchars($produk['deskripsi_singkat']) ?></p>
                    
                    <a href="https://wa.me/<?= htmlspecialchars($produk['nomor_wa']) ?>" target="_blank" class="btn-whatsapp">
                        <i class="icon-whatsapp"></i> Hubungi Penjual
                    </a>

                    <div class="info-penjual">
                        <strong>Penjual:</strong> <?= htmlspecialchars($produk['penjual']) ?><br>
                        <strong>Alamat:</strong> <?= htmlspecialchars($produk['alamat']) ?>
                    </div>
                </div>
            </div>

            <section class="produk-ulasan">
                <h3>Ulasan Pembeli</h3>
                <?php if (empty($produk['ulasan'])): ?>
                    <div class="ulasan-kosong">
                        <i class="icon-chat"></i> Tidak ada ulasan untuk saat ini.
                    </div>
                <?php else: ?>
                    <?php foreach ($produk['ulasan'] as $ulasan): ?>
                        <div class="ulasan-item">
                            <div class="ulasan-nama"><?= htmlspecialchars($ulasan['nama']) ?></div>
                            <div class="umkm-card-rating">
                                <?php for ($i = 0; $i < 5; $i++): ?>
                                    <span class="star <?= ($i < $ulasan['rating']) ? 'filled' : '' ?>">&#9733;</span>
                                <?php endfor; ?>
                            </div>
                            <p class="ulasan-komentar">"<?= htmlspecialchars($ulasan['komentar']) ?>"</p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>

        <?php else: ?>
            <div class="berita-header">
                <h2>Produk Tidak Ditemukan</h2>
                <p>Maaf, produk yang Anda cari tidak dapat ditemukan.</p>
                <a href="umkm.php" class="btn-kembali">Kembali ke Halaman UMKM</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
include('../core/footer.php');
?>