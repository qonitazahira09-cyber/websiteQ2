<?php
include "koneksiKA.php";

if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM konten_budaya WHERE id_konten = $id");
    header("Location: KBadmin.php");
    header("Location: indexD.php?page=konten");
    exit();
}

$query = "SELECT konten_budaya.*, kategori.nama_kategori 
          FROM konten_budaya 
          JOIN kategori ON konten_budaya.id_kategori = kategori.id_kategori 
          ORDER BY konten_budaya.id_konten DESC";
$result = mysqli_query($koneksi, $query);
?>


    <h1 class="page-title">Manajemen Konten Budaya</h1>
<div style="text-align: right; margin-bottom: 15px;">
    <a href="tambah_konten.php" class="add-content-btn">+ Tambahkan Konten</a>
</div>

<div class="filter-bar">
        <div class="filter-group">
            <input type="text" placeholder="Cari konten..." class="search-input">
        </div>
        <div class="filter-group">
            <select class="filter-dropdown">
                <option>Semua Kategori</option>
                <option>Rumah Adat</option>
                <option>Pakaian Adat</option>
            </select>
            <select class="filter-dropdown">
                <option>Semua Provinsi</option>
                <option>Sumatera Barat</option>
                <option>Jawa Tengah</option>
            </select>
            <select class="filter-dropdown sort-dropdown">
                <option>Urutkan</option>
                <option>Terbaru</option>
                <option>Rating Tertinggi</option>
            </select>
        </div>
    </div>

    <div class="data-table-container">
        <table>
            <thead>
                <tr>
                    <th><input type="checkbox"></th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Provinsi</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><input type="checkbox"></td>
                        <td><?php echo htmlspecialchars($row['judul']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                        <td><?php echo htmlspecialchars($row['provinsi']); ?></td>
                        <td>⭐⭐⭐⭐⭐ 5.0</td>
                        <td>
                            <?php if (strtolower($row['status_konten']) == 'published'): ?>
                                <span class="badge-status published">Published</span>
                            <?php else: ?>
                                <span class="badge-status draft">Draft</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="edit_konten.php?id=<?php echo $row['id_konten']; ?>" class="action-btn" title="Edit">📝</a>
                                <a href="KBadmin.php?hapus=<?php echo $row['id_konten']; ?>" class="action-btn" title="Hapus" onclick="return confirm('Yakin ingin menghapus konten \'<?php echo htmlspecialchars($row['judul']); ?>\'?')">🗑️</a>
                                <a href="detail_konten.php?id=<?php echo $row['id_konten']; ?>" class="action-btn" title="Lihat Detail">👁️</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding: 20px; color: #6c757d;">
                            Belum ada konten budaya yang ditambahkan.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>



