<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "koneksiKA.php"; // Sesuaikan dengan file koneksi database kamu

if (isset($_POST['tambah_kategori'])) {
    $nama_kategori = $_POST['nama_kategori'];
    
    // 1. Ambil informasi data file gambar yang diunggah
    $nama_gambar   = $_FILES['gambar_kategori']['name'];
    $tmp_gambar    = $_FILES['gambar_kategori']['tmp_name'];
    $error_gambar  = $_FILES['gambar_kategori']['error'];
    
    // Pastikan admin memilih file gambar
    if ($error_gambar === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu!'); window.location='Kadmin.php';</script>";
        exit;
    }

    // Ekstensi file yang diperbolehkan
    $ekstensi_valid = ['jpg', 'jpeg', 'png'];
    $ekstensi_file  = explode('.', $nama_gambar);
    $ekstensi_file  = strtolower(end($ekstensi_file));

    // Validasi apakah benar-benar file gambar yang dimasukkan
    if (!in_array($ekstensi_file, $ekstensi_valid)) {
        echo "<script>alert('Format file harus JPG, JPEG, atau PNG!'); window.location='Kadmin.php';</script>";
        exit;
    }

    // 2. Generate nama file baru agar unik dan tidak bentrok di server
    $nama_gambar_baru = time() . '_' . rand(100, 999) . '.' . $ekstensi_file;
    
    // 3. Tentukan jalur tujuan folder (Keluar DshAdmin, masuk ke Katalog/uploads/)
    $folder_tujuan = "../Katalog/uploads/" . $nama_gambar_baru;

    // 4. Proses pemindahan file dari folder temporary ke folder asli proyek
    if (move_uploaded_file($tmp_gambar, $folder_tujuan)) {
        
        // 5. JIKA BERHASIL PINDAH: Simpan nama_gambar_baru tersebut ke database kolom `gambar_kategori`
        $query = "INSERT INTO kategori (nama_kategori, gambar_kategori) VALUES ('$nama_kategori', '$nama_gambar_baru')";
        $eksekusi = mysqli_query($koneksi, $query);

        if ($eksekusi) {
            echo "<script>alert('Kategori baru berhasil ditambahkan beserta gambarnya!'); window.location='Kadmin.php';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan data ke database.'); window.location='Kadmin.php';</script>";
        }
    } else {
        echo "<script>alert('Gagal mengunggah file gambar ke server. Periksa permission foldermu.'); window.location='Kadmin.php';</script>";
    }
}
?>