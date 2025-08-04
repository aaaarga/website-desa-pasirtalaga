<?php
// DATA CONTOH (DUMMY DATA) UNTUK PRODUK UMKM DESA
$produk_umkm = [
    [
        'gambar' => 'umkm1.jpg',
        'nama' => 'Talam Susu Khas Desa',
        'harga' => '25.000',
        'rating' => 4,
        'kategori' => 'Makanan Ringan',
        'deskripsi_singkat' => 'Jajanan pasar tradisional dengan rasa manis dan tekstur yang lembut, dibuat dari bahan-bahan berkualitas.',
        'penjual' => 'Ibu Siti Aminah',
        'alamat' => 'Dusun Pasirtalaga I',
        'nomor_wa' => '6281234567890', // Format internasional tanpa '+' atau '0' di depan
        'ulasan' => [] // Ulasan masih kosong
    ],
    [
        'gambar' => 'umkm2.jpg',
        'nama' => 'Souvenir Gantungan Kunci',
        'harga' => '15.000',
        'rating' => 5,
        'kategori' => 'Kerajinan Tangan',
        'deskripsi_singkat' => 'Gantungan kunci unik buatan tangan pengrajin lokal, cocok untuk oleh-oleh.',
        'penjual' => 'Bapak Ujang',
        'alamat' => 'Dusun Pasirtalaga II',
        'nomor_wa' => '6281209876543',
        'ulasan' => [
            ['nama' => 'Budi', 'rating' => 5, 'komentar' => 'Bagus sekali, detailnya rapi!']
        ]
    ],
    [
        'gambar' => 'umkm3.jpg',
        'nama' => 'MICROPAY - Agen Pembayaran',
        'harga' => 'Layanan',
        'rating' => 5,
        'kategori' => 'Jasa',
        'deskripsi_singkat' => 'Menyediakan layanan pembayaran tagihan listrik, air, pulsa, dan top up dompet digital.',
        'penjual' => 'Agen Micropay Pasirtalaga',
        'alamat' => 'Dusun Pasirtalaga III',
        'nomor_wa' => '6285712345678',
        'ulasan' => []
    ],
    [
        'gambar' => 'umkm4.jpg',
        'nama' => 'Keripik Singkong Renyah',
        'harga' => '12.000',
        'rating' => 4,
        'kategori' => 'Makanan Ringan',
        'deskripsi_singkat' => 'Keripik singkong gurih dengan bumbu rempah pilihan, cocok untuk teman bersantai.',
        'penjual' => 'Kelompok Tani Wanita',
        'alamat' => 'Dusun Pasirtalaga I',
        'nomor_wa' => '6281211223344',
        'ulasan' => []
    ],
    // Anda bisa tambahkan produk lain di sini
];