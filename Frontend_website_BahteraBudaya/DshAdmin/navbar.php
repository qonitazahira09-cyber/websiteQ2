<?php
require_once '../listcard/config.php';
include 'koneksiKA.php';

// Query data admin untuk navbar
$data_admin = [];
$query_admin = mysqli_query($koneksi, "SELECT nama_lengkap, foto FROM admin LIMIT 1");
if ($query_admin && mysqli_num_rows($query_admin) > 0) {
    $data_admin = mysqli_fetch_assoc($query_admin);
}

// ... sisa kode index.php seperti biasa
?>
<header>
    <div class="header-left">
        <button class="hamburger" id="hamburger">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <h1>Bahtera Budaya</h1>
    </div>
    <nav>
        <ul>
            <li>
                <a href="#" id="notification-bell">
                    <img src="aset/bell.png" alt="Notifikasi">
                </a>
                <div id="notification-dropdown" class="hidden"></div>
            </li>
            <li class="profile">
                <img src="<?php echo (!empty($data_admin['foto']) && file_exists('aset/' . $data_admin['foto'])) ? 'aset/' . $data_admin['foto'] : 'aset/pp.jfif'; ?>" 
                     alt="foto-profile" class="profile-pic">
                <span><?php echo htmlspecialchars($data_admin['nama_lengkap'] ?? 'Admin'); ?></span>
            </li>
        </ul>
    </nav>
</header>