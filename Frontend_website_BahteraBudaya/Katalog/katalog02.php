<?php
// Hubungkan ke database - Path disesuaikan dari posisi root index.php
include "DshAdmin/koneksiKA.php"; 

// Ambil data kategori dari database
$query = mysqli_query($koneksi, "SELECT * FROM kategori");
?>

<section class="hero" id="home">
    <div class="container">
        <h2>Kenali Budaya, Cintai Literasi</h2>
        <p>Silakan pilih kategori untuk mulai menjelajahi konten budaya.</p>
    </div>
</section>

<div class="container-kategori-grid card-grid">
    
    <?php 
    while ($data = mysqli_fetch_array($query)) { 
        
        // 1. Cek ketersediaan file gambar hasil upload admin
        if (!empty($data['gambar_kategori'])) {
            $gambar = 'Katalog/uploads/' . $data['gambar_kategori']; 
        } else {
            // 2. Fallback gambar default lokal bawaan
            $gambar = 'Katalog/default.jpg'; 
            $nama_kategori_lc = strtolower($data['nama_kategori']);

            if (strpos($nama_kategori_lc, 'rumah') !== false) {
                $gambar = 'Katalog/assetkatalog/ktlgrumahadt.png'; 
            } elseif (strpos($nama_kategori_lc, 'tari') !== false) {
                $gambar = 'Katalog/assetkatalog/ktlgtarian.png';
            } elseif (strpos($nama_kategori_lc, 'pakaian') !== false) {
                $gambar = 'Katalog/assetkatalog/ktlgpkn.png';
            } elseif (strpos($nama_kategori_lc, 'makanan') !== false) {
                $gambar = 'Katalog/assetkatalog/ktlgmkn.png';
            } elseif (strpos($nama_kategori_lc, 'musik') !== false) {
                $gambar = 'Katalog/assetkatalog/assetkatalog/alat_musik.jpg'; 
            }
        }

        // 3. Penentuan Halaman Link Tujuan
        $nama_kategori_lc = strtolower($data['nama_kategori']);
        $halaman_tujuan = "Katalog/konten.php?id_kategori=" . $data['id_kategori']; 

        if (strpos($nama_kategori_lc, 'rumah') !== false) {
            $halaman_tujuan = "mapsR/mapsR.php"; 
        } elseif (strpos($nama_kategori_lc, 'tari') !== false) {
            $halaman_tujuan = "mapsT/mapsT.php"; 
            
        } elseif (strpos($nama_kategori_lc, 'pakaian') !== false) {
            $halaman_tujuan = "mapsP/mapsP.php"; 
        } elseif (strpos($nama_kategori_lc, 'makanan') !== false) {
            $halaman_tujuan = "mapsM/mapsM.php"; 
        } elseif (strpos($nama_kategori_lc, 'musik') !== false) {
            $halaman_tujuan = "mapsR/mapsR.php"; 
        }
    ?>
        
        <a href="<?php echo $halaman_tujuan; ?>" class="card-link">
            <div class="box">
                <div class="card-background" style="background-image: url('<?php echo $gambar; ?>');"></div>
                
                <div class="card-content">
                    <h4 class="card-title"><?php echo $data['nama_kategori']; ?></h4>
                    <p class="card-description">Menampilkan data konten pelestarian budaya untuk kategori ini.</p>
                </div>
            </div>
        </a>

    <?php 
    } 
    ?>

</div>