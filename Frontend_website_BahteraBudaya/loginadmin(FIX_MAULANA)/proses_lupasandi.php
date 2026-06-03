<?php
// TENTUKAN TIMEZONE DI PALING ATAS AGAR WAKTU DI PHP DAN DATABASE AKURAT (WIB)
date_default_timezone_set('Asia/Jakarta');

// 1. Hubungkan ke database UTAMA yang digunakan web sekarang
$koneksi = mysqli_connect("localhost", "root", "", "db_bahtera");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 2. Ambil data email dari form HTML
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);

    // 3. Cek apakah email terdaftar di tabel 'admin' di dalam database 'db_bahtera'
    $query = "SELECT * FROM admin WHERE email = '$email'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        // 4. Jika EMAIL ADMIN DITEMUKAN, buat token acak unik
        $token = bin2hex(random_bytes(32)); 
        $expires = date("Y-m-d H:i:s", strtotime("+30 minutes")); // token aktif 30 menit

        // 5. Simpan token ini ke tabel admin
        $update_query = "UPDATE admin SET reset_token = '$token', token_expires = '$expires' WHERE email = '$email'";
        mysqli_query($koneksi, $update_query);

        // 6. Buat link reset password yang mengarah ke halaman baru Anda nanti
        $link_reset = "http://localhost/websiteQ/Frontend_website_BahteraBudaya/loginadmin(FIX_MAULANA)/buat_sandibaru.php?token=" . $token;

        // 7. PROSES SIMULASI / KIRIM EMAIL
        $to = $email;
        $subject = "Reset Kata Sandi Admin - Bahtera Edukasi";
        $message = "Halo Admin, Anda meminta untuk mereset kata sandi. Silakan klik tautan berikut untuk membuat password baru:\n\n" . $link_reset;
        $headers = "From: no-reply@bahteraedukasi.com";

        // Mengingat di localhost fungsi mail() butuh setup ekstra, 
        // jika gagal, link akan dimunculkan di alert untuk mempermudah Anda testing codingannya.
        if (@mail($to, $subject, $message, $headers)) {
            echo "<script>alert('Tautan reset password admin telah dikirim ke email Anda.'); window.location.href='page-loginAdmin.php';</script>";
        } else {
            // Membantu proses testing agar Anda tinggal klik OK langsung diarahkan ke halaman set password baru
            echo "<script>alert('Sistem lokal (SMTP) belum siap mengirim email. Untuk testing, ini link reset Anda: " . $link_reset . "'); window.location.href='buat_sandibaru.php?token=" . $token . "';</script>";
        }

    } else {
        // Jika EMAIL TIDAK COCOK dengan data di tabel admin
        echo "<script>alert('Maaf, email Admin tidak terdaftar di sistem kami.'); window.history.back();</script>";
    }
} else {
    header("Location: lupakatasandi.html");
    exit();
}
?>