<?php
include('../core/header.php');
include('../data/umkm_data.php'); // Mengambil data dari file terpisah

// --- LOGIKA PAGINATION ---
$produk_per_halaman = 6; // Tentukan berapa produk yang tampil per halaman
$total_produk = count($produk_umkm);
$total_halaman = ceil($total_produk / $produk_per_halaman);

// Ambil halaman saat ini dari URL, default ke halaman 1 jika tidak ada
$halaman_aktif = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($halaman_aktif < 1) $halaman_aktif = 1;
if ($halaman_aktif > $total_halaman) $halaman_aktif = $total_halaman;

// Tentukan data produk mana yang akan ditampilkan di halaman ini
$index_awal = ($halaman_aktif - 1) * $produk_per_halaman;
$produk_di_halaman_ini = array_slice($produk_umkm, $index_awal, $produk_per_halaman);

?>

<div class="container">
    <div class="page-content-wrapper">

        <div class="berita-header"> <h2>Produk UMKM Desa</h2>
            <p>Temukan produk dan jasa unggulan dari para pelaku usaha mikro, kecil, dan menengah di Desa Pasirtalaga.</p>
        </div>

        <div class="umkm-grid">
            
            <?php foreach ($produk_di_halaman_ini as $index => $produk): ?>
                <?php $produk_id = $index_awal + $index; ?>
                <a href="umkm_detail.php?id=<?= $produk_id ?>" class="umkm-card-link">
                    <div class="umkm-card">
                        <div class="umkm-card-image">
                            <img src="<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($produk['gambar']) ?>" alt="<?= htmlspecialchars($produk['nama']) ?>">
                        </div>
                        <div class="umkm-card-content">
                            <h3 class="umkm-card-title"><?= htmlspecialchars($produk['nama']) ?></h3>
                            <div class="umkm-card-footer">
                                <div class="umkm-card-rating">
                                    <?php for ($i = 0; $i < 5; $i++): ?>
                                        <span class="star <?= ($i < $produk['rating']) ? 'filled' : '' ?>">&#9733;</span>
                                    <?php endfor; ?>
                                </div>
                                <span class="umkm-card-price">Rp <?= htmlspecialchars($produk['harga']) ?></span>
                            </div>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>

        </div> <nav class="pagination-wrapper">
            <ul class="pagination">
                <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
                    <li class="page-item <?= ($i == $halaman_aktif) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>


    </div> </div> <?php
include('../core/footer.php');
?>