<?php
// Mendapatkan nama file saat ini untuk menandai menu aktif
$currentPage = basename($_SERVER['PHP_SELF']);

// Definisikan URL dasar (Pastikan nama folder ini sudah benar)
define('BASE_URL', 'http://localhost/desa_pasirtalaga'); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <title>Desa Pasirtalaga - Kabupaten Karawang</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/coba.css">
</head>
<body>

<header class="site-header">
    <div class="container">
        <div class="header-left">
            <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="Logo Desa" class="logo">
            <div class="desa-info">
                <span class="desa-title">Desa Pasirtalaga</span>
                <span class="kabupaten-subtitle">Kabupaten Karawang</span>
            </div>
        </div>
        <div class="header-right">
            <nav class="header-nav">
                <ul>
                    <li><a href="<?= BASE_URL ?>/pages/home.php" class="<?= ($currentPage == 'home.php') ? "active" : '' ?>">Home</a></li>
                    <li><a href="<?= BASE_URL ?>/pages/profil.php" class="<?= ($currentPage == 'profil.php') ? "active" : '' ?>">Profil Desa</a></li>
                    <li><a href="<?= BASE_URL ?>/pages/umkm.php" class="<?= ($currentPage == 'umkm.php') ? "active" : '' ?>">UMKM</a></li>
                    <li><a href="<?= BASE_URL ?>/pages/berita.php" class="<?= ($currentPage == 'berita.php') ? "active" : '' ?>">Berita</a></li>
                </ul>
            </nav>
        </div>
    </div>
</header>