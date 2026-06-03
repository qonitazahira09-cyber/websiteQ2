<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../listcard/config.php'; 

$_SESSION['id_admin'] = 1; 
$id_admin = $_SESSION['id_admin'];

// Ambil data admin untuk navbar
$stmt_admin = $pdo->prepare("SELECT * FROM admin WHERE id_admin = ?");
$stmt_admin->execute([$id_admin]);
$data_admin = $stmt_admin->fetch(PDO::FETCH_ASSOC);
 

// 2. Bangun Query Data Ulasan dari tabel REVIEWS (Disinkronkan dengan Sisi User)
// Kita gunakan INNER JOIN ke tabel USERS untuk mendapatkan nama asli user yang mengulas
$query_str = "SELECT 
                r.id, 
                u.nama AS nama_user, 
                r.konten_id AS nama_konten, 
                r.rating, 
                r.ulasan AS komentar, 
                r.created_at AS tanggal_kirim
              FROM reviews r
              JOIN users u ON r.user_id = u.id
              WHERE 1=1";

$params = [];

// Cek apakah ada filter rating yang dipilih
if (isset($_GET['rating']) && $_GET['rating'] != '') {
    $query_str .= " AND r.rating = :rating"; 
    $params[':rating'] = (int)$_GET['rating'];
}

// Cek jika ada input pencarian teks (mencari berdasarkan nama user atau isi komentar ulasan)
if (isset($_GET['search']) && $_GET['search'] != '') {
    // Kita buat nama parameter yang unik untuk masing-masing kolom agar PDO tidak bingung
    $query_str .= " AND (u.nama LIKE :search_nama OR r.ulasan LIKE :search_ulasan OR r.konten_id LIKE :search_konten)";
    
    $search_value = '%' . $_GET['search'] . '%';
    $params[':search_nama'] = $search_value;
    $params[':search_ulasan'] = $search_value;
    $params[':search_konten'] = $search_value;
}

// Urutkan berdasarkan ulasan yang paling baru masuk
$query_str .= " ORDER BY r.created_at DESC";

// Eksekusi query utama menggunakan PDO
try {
    $stmt_reviews = $pdo->prepare($query_str);
    $stmt_reviews->execute($params);
    $reviews_data = $stmt_reviews->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Query error: " . $e->getMessage() . "<br>Query: " . $query_str);
}
?>


    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan & Rating Admin</title>
    <link rel="stylesheet" href="styleUR.css">


    <?php if (isset($_SESSION['sukses_update'])): ?>
        <script>
            alert("<?php echo $_SESSION['sukses_update']; ?>");
        </script>
        <?php unset($_SESSION['sukses_update']); ?>
    <?php endif; ?>

   
    

            <h1 class="page-title">Ulasan & Rating</h1>
            
            <form action="URadmin.php" method="GET" class="filter-row">
                <input type="text" name="search" placeholder="Cari nama user atau isi ulasan..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                
                <select name="rating">
                    <option value="">Semua Rating</option>
                    <option value="5" <?php echo (isset($_GET['rating']) && $_GET['rating'] == '5') ? 'selected' : ''; ?>>⭐⭐⭐⭐⭐</option>
                    <option value="4" <?php echo (isset($_GET['rating']) && $_GET['rating'] == '4') ? 'selected' : ''; ?>>⭐⭐⭐⭐</option>
                    <option value="3" <?php echo (isset($_GET['rating']) && $_GET['rating'] == '3') ? 'selected' : ''; ?>>⭐⭐⭐</option>
                    <option value="2" <?php echo (isset($_GET['rating']) && $_GET['rating'] == '2') ? 'selected' : ''; ?>>⭐⭐</option>
                    <option value="1" <?php echo (isset($_GET['rating']) && $_GET['rating'] == '1') ? 'selected' : ''; ?>>⭐</option>
                </select>
                
                <button type="submit">Filter</button>
            </form>

            <div class="review-list">
                <?php 
                if (count($reviews_data) > 0) {
                    foreach ($reviews_data as $row) { 
                ?>
                    <div class="review-card">
                        <div class="review-header">
                            <div class="reviewer-info">
                                <h3><?= htmlspecialchars($row['nama_user']); ?></h3>
                                
                                <div class="rating-stars">
                                    <?php 
                                    $bintang = (int)$row['rating'];
                                    for ($i = 1; $i <= 5; $i++) {
                                        echo ($i <= $bintang) ? "⭐" : "☆"; 
                                    }
                                    ?>
                                </div>
                                
                                <span class="review-source" style="margin-right: 15px; color:#777; font-size:13px;">
                                    📅 <?= htmlspecialchars($row['tanggal_kirim']); ?>
                                </span>
                                <span class="review-source" style="font-weight: bold; color: #6D2323; font-size:13px;">
                                    📌 ID Konten: <?= htmlspecialchars($row['nama_konten']); ?>
                                </span>
                            </div>
                        </div>
                        <p class="review-text">"<?= htmlspecialchars($row['komentar']); ?>"</p>
                    </div>
                <?php 
                    }
                } else {
                    echo "<p style='text-align: center; color: #6D2323; padding: 30px; background: #fff; border-radius: 8px;'>Tidak ada ulasan yang masuk atau sesuai dengan kriteria filter.</p>";
                }
                ?>
            </div> 
        

    <script>
        document.getElementById('notification-bell').addEventListener('click', function (e) {
            e.preventDefault();
            document.getElementById('notification-dropdown').classList.toggle('hidden');
        });
    </script>

