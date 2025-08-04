<?php
// Memanggil file header dan data berita
include('../core/header.php');
include('../data/berita_data.php'); // Mengambil data dari file terpisah

// Fungsi untuk memformat tanggal
function formatTanggal($tanggal_str) {
    $date = date_create($tanggal_str);
    $hari = date_format($date, 'd');
    $bulan_tahun = date_format($date, 'M Y');
    return ['hari' => $hari, 'bulan_tahun' => $bulan_tahun];
}
?>

<div class="container">
    <div class="page-content-wrapper">

        <div class="berita-header">
            <h2>Berita Desa</h2>
            <p>Menyajikan informasi terbaru tentang peristiwa, berita terkini, dan artikel-artikel jurnalistik dari Desa Pasirtalaga.</p>
        </div>

        <div class="berita-grid">
            
            <?php foreach ($artikel_berita as $index => $artikel): ?>
            <a href="berita_detail.php?id=<?= $index ?>" class="berita-card-link">
                <div class="berita-card">
                    <div class="berita-card-image">
                        <img src="<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($artikel['gambar']) ?>" alt="<?= htmlspecialchars($artikel['judul']) ?>">
                    </div>
                    <div class="berita-card-content">
                        <h3 class="berita-card-title"><?= htmlspecialchars($artikel['judul']) ?></h3>
                        <p class="berita-card-excerpt"><?= htmlspecialchars($artikel['kutipan']) ?></p>
                    </div>
                    <div class="berita-card-footer">
                        <div class="berita-card-meta">
                            <span><i class="icon-user"></i> <?= htmlspecialchars($artikel['penulis']) ?></span>
                            <span><i class="icon-eye"></i> Dilihat <?= htmlspecialchars($artikel['dilihat']) ?> kali</span>
                        </div>
                        <?php $tanggal_format = formatTanggal($artikel['tanggal']); ?>
                        <div class="date-badge">
                            <span class="day"><?= $tanggal_format['hari'] ?></span>
                            <span class="month-year"><?= $tanggal_format['bulan_tahun'] ?></span>
                        </div>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>

        </div> </div> </div> <?php
// Memanggil file footer
include('../core/footer.php');
?>