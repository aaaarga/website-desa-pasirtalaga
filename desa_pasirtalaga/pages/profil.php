<?php
// Memanggil file header
include('../core/header.php');
?>

<div class="container">
    <div class="page-content-wrapper">

        <h2 style="text-align:center; font-weight:bold; margin-bottom:1.5rem;">Profil Desa Pasirtalaga</h2>

        <section id="visi-misi" class="profile-section">
            <h3>Visi & Misi</h3>
            <div class="grid-container-visimisi">
                <div class="card-visimisi card-visi">
                    <h4>Visi</h4>
                    <p>“Desa Kersik sebagai Desa Wisata yang mampu mengelolah potensi Desa dan pembangunan berkelanjutan untuk mewujudkan masyarakat yang sejahtera”</p>
                </div>
                <div class="card-visimisi card-misi">
                    <h4>Misi</h4>
                    <ol>
                        <li>Mewujudkan tata kelola pemerintahan yang baik</li>
                        <li>Mengembangkan kegiatan keagamaan</li>
                        <li>Meningkatkan kualitas pendidikan dan sumber daya manusia</li>
                        <li>Mengembangkan teknologi informasi</li>
                        <li>Pembangunan infrastruktur, sarana dan prasarana</li>
                    </ol>
                </div>
            </div>
        </section>


        <section id="wilayah" class="profile-section">
            <h3>Wilayah Desa</h3>
            <div class="grid-container-wilayah">
                <div class="kolom-peta">
                    <h4>Lokasi Desa di Peta</h4>
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.961053158334!2d107.46463997385961!3d-6.268758561385154!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e696c65a4135597%3A0x8e83f9827a58aa09!2sKantor%20Kepala%20Desa%20Pasirtalaga!5e0!3m2!1sen!2sid!4v1722889693425!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                <div class="kolom-batas">
                    <h4>Batas Administratif</h4>
                    <table class="table-data-geografis">
                        <tbody>
                            <tr>
                                <td>Batas Utara</td>
                                <td>Desa Talagasari</td>
                            </tr>
                            <tr>
                                <td>Batas Timur</td>
                                <td>Desa Talagamulya</td>
                            </tr>
                            <tr>
                                <td>Batas Selatan</td>
                                <td>Desa Pasirmulya</td>
                            </tr>
                            <tr>
                                <td>Batas Barat</td>
                                <td>Desa Majalaya</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>


        <section id="pemerintahan" class="profile-section">
            <h3>Struktur Pemerintahan</h3>
            <p>Berikut adalah bagan struktur organisasi Pemerintah Desa Pasirtalaga yang berlaku:</p>
            <div class="struktur-organisasi-container">
                <img src="<?= BASE_URL ?>/assets/images/struktur_organisasi.png" alt="Struktur Organisasi Desa Pasirtalaga" style="width:100%; height:auto;">
            </div>
        </section>

    </div> </div> <?php
// Memanggil file footer
include('../core/footer.php');
?>