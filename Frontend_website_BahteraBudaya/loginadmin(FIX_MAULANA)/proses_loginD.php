<?php
session_start();

date_default_timezone_set('Asia/Jakarta');

// Koneksi ke database db_bahtera (tabel admin)
$koneksi = mysqli_connect("localhost", "root", "", "db_bahtera");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password_input = $_POST['password']; // Jangan di-escape, password_verify butuh string asli

    // Ambil data admin berdasarkan username saja dulu
    $query = "SELECT * FROM admin WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) === 1) {
        $data_admin = mysqli_fetch_assoc($result);

        // Verifikasi password input dengan hash yang tersimpan di database
        if (password_verify($password_input, $data_admin['password'])) {
            // Login berhasil
            $_SESSION['admin'] = $data_admin['username'];
            $_SESSION['id_admin'] = $data_admin['id_admin'];
            $_SESSION['nama_lengkap'] = $data_admin['nama_lengkap'];
            header("Location: ../DshAdmin/DCadmin.php");
            exit;
        } else {
            // Password salah
            echo "<script>
                    alert('Username atau Password salah!');
                    window.location.href='page-loginAdmin.php';
                  </script>";
        }
    } else {
        // Username tidak ditemukan
        echo "<script>
                alert('Username atau Password salah!');
                window.location.href='page-loginAdmin.php';
              </script>";
    }
}

mysqli_close($koneksi);
?>