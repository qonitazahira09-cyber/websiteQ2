<?php
include 'koneksiKA.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_user   = mysqli_real_escape_string($koneksi, $_POST['nama_user']);
    $rating      = (int)$_POST['rating'];
    $komentar    = mysqli_real_escape_string($koneksi, $_POST['komentar']);
    $nama_konten = mysqli_real_escape_string($koneksi, $_POST['nama_konten']);

    $query = "INSERT INTO ulasan (nama_user, komentar, rating, nama_konten, tanggal_kirim) 
              VALUES ('$nama_user', '$komentar', '$rating', '$nama_konten', NOW())";

    if (mysqli_query($koneksi, $query)) {
        // Jika sukses, tendang balik ke halaman konten semula
        header("Location: pop-upUlasan.php?konten=" . urlencode($nama_konten) . "&status=sukses");
    } else {
        echo "Gagal menyimpan ulasan: " . mysqli_error($koneksi);
    }
}
?>