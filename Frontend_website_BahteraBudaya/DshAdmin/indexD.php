<?php
// index.php
session_start();
require_once '../listcard/config.php'; 
//if (!isset($_SESSION['admin'])) {
  //  header("Location: ../loginadmin(FIX_MAULANA)/page-loginAdmin.php");
   // exit;
//}

// Ambil parameter 'page' dari URL
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Mapping: URL ?page=X akan memanggil file Y
$map = [
    'dashboard' => 'DCadmin.php',
    'konten'    => 'KBadmin.php',
    'ulasan'    => 'URadmin.php',
    'kategori'  => 'Kadmin.php',
    'profile'   => 'Padmin.php'
];

// Cek apakah file ada dalam daftar dan file tersebut benar ada di folder
if (array_key_exists($page, $map) && file_exists($map[$page])) {
    $file = $map[$page];
} else {
    $file = 'DCadmin.php'; // Default ke dashboard jika tidak ditemukan
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="style.css">
</head>
<script>
    const hamburger = document.getElementById('hamburger');
    const sidebar   = document.getElementById('sidebar');
    const overlay   = document.getElementById('sidebarOverlay');

    hamburger.addEventListener('click', function() {
        sidebar.classList.toggle('active');
        overlay.style.display = sidebar.classList.contains('active') ? 'block' : 'none';
    });

    overlay.addEventListener('click', function() {
        sidebar.classList.remove('active');
        overlay.style.display = 'none';
    });
</script>
<body>
    <?php include 'navbar.php'; ?>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="content-wrapper">
            <?php include $file; ?> 
        </div>
    </div>
</body>
</html>