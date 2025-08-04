<?php
// Memanggil file header dan data berita
include('../core/header.php');
include('../data/berita_data.php'); // Mengambil data dari file terpisah

// Mengambil ID berita dari URL, contoh: berita_detail.php?id=0
$berita_id = isset($_GET['id']) ? (int)$_GET['id'] : -1;

// Mengecek apakah ID valid dan ada di dalam data kita
if ($berita_id >= 0 && isset($artikel_berita[$berita_id])) {
    $artikel = $artikel_berita[$berita_id];
} else {
    // Jika ID tidak ditemukan, tampilkan pesan error
    $artikel = null;
}
?>

<div class="container">
    <div class="page-content-wrapper">
        
        <?php if ($artikel): // Jika artikel ditemukan, tampilkan kontennya ?>
        <div class="berita-detail">
            <div class="breadcrumb">
                <a href="<?= BASE_URL ?>/pages/home.php">Home</a> / 
                <a href="<?= BASE_URL ?>/pages/berita.php">Berita Desa</a> / 
                <span><?= htmlspecialchars($artikel['judul']) ?></span>
            </div>
            
            <h1 class="berita-detail-title"><?= htmlspecialchars($artikel['judul']) ?></h1>

            <div class="berita-detail-meta">
                <span><i class="icon-calendar"></i> <?= date('d M Y', strtotime($artikel['tanggal'])) ?></span>
                <span><i class="icon-user"></i> Ditulis oleh <?= htmlspecialchars($artikel['penulis']) ?></span>
                <span class="views-count"><i class="icon-eye"></i> Dilihat <?= htmlspecialchars($artikel['dilihat']) ?> kali</span>
            </div>

            <div class="berita-detail-image">
                <img src="<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($artikel['gambar']) ?>" alt="<?= htmlspecialchars($artikel['judul']) ?>">
            </div>

            <div class="berita-detail-content">
                <p><?= nl2br(htmlspecialchars($artikel['konten_lengkap'])) ?></p>
                </div>
        </div>
        <?php else: // Jika artikel tidak ditemukan ?>
            <div class="berita-header">
                <h2>Berita Tidak Ditemukan</h2>
                <p>Maaf, artikel yang Anda cari tidak dapat ditemukan. Mungkin telah dihapus atau link yang Anda ikuti salah.</p>
                <a href="berita.php" class="btn-kembali">Kembali ke Daftar Berita</a>
            </div>
        <?php endif; ?>

    </div> </div> <?php
// Memanggil file footer
include('../core/footer.php');
?>