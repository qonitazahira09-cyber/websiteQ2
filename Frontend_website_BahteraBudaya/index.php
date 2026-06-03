<?php
require_once 'listcard/config.php';

function getpage() {
    $page = isset($_GET['page']) ? $_GET['page'] : 'LandingPage';

    switch ($page) {
        case 'Katalog': 
            $target_file = "Katalog/katalog02.php"; 
            break;
        case 'timkami': 
            $target_file = "timkami/timkami02.php"; 
            break;
        case 'syarat':  
            $target_file = "syaratdankententuan/syarat_dan_ketentuan02.php"; 
            break;
        case 'kebijakan':
            $target_file = "KebijakanPrivasi/navigasilink.php"; 
            break;
        case 'mapsR':
            $target_file = "mapsR/mapsR.php"; 
            break;
        case 'mapsT':
            $target_file = "mapsRT/mapsT.php"; 
            break;
        case 'mapsP':
            $target_file = "mapsP/mapsP.php"; 
            break;
        case 'mapsM':
            $target_file = "mapsM/mapsM.php"; 
            break;
        default:        
            $target_file = "LandingPage/landingpage02.php"; 
            break;
    }

    if (file_exists($target_file)) {
        include $target_file;
    } else {
        echo "<h2 style='text-align:center; padding:100px 0;'>Halaman Tidak Ditemukan!</h2>";
    }
}

// Tentukan CSS yang akan diload
$page = isset($_GET['page']) ? $_GET['page'] : 'LandingPage';
$css_map = [
    'Katalog'   => 'Katalog/katalog02.css',
    'timkami'   => 'timkami/timkami02.css',
    'syarat'    => 'syaratdankententuan/styles-syarat02.css',
    'kebijakan' => 'KebijakanPrivasi/navigasilink.css',
    'LandingPage' => 'LandingPage/Landingpage02.css',
    'mapsR'=> 'mapsR/mapsR.css',
    'mapsT'=> 'mapsT/mapsT.css',
    'mapsP'=> 'mapsP/mapsP.css',
    'mapsM'=> 'mapsM/mapsM.css',
];
$active_css = $css_map[$page] ?? $css_map['LandingPage'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bahtera Budaya</title>
    <!-- Hanya load CSS halaman yang aktif -->
    <link rel="stylesheet" href="<?= BASE_URL . $active_css ?>">
</head>
<body>
    <?php 
    include "header.php"; 
    getpage(); 
    include "footer.php"; 
    ?>
</body>
</html>