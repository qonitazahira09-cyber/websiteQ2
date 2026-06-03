<?php
include 'koneksiKA.php';

// ==========================================
// 1. PROSES TAMBAH KATEGORI (CREATE)
// ==========================================
if (isset($_POST['tambah_kategori'])) {
    $nama_kategori = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
    
    $nama_gambar = $_FILES['gambar_kategori']['name'];
    $tmp_gambar  = $_FILES['gambar_kategori']['tmp_name'];
    
    if (!empty($nama_kategori)) {
        if (!empty($nama_gambar)) {
            $gambar_baru = time() . '_' . $nama_gambar;
            $path = __DIR__ . "/assets/images/" . $gambar_baru;
            

            if (move_uploaded_file($tmp_gambar, $path)) {
                $query_tambah = "INSERT INTO kategori (nama_kategori, gambar_kategori) VALUES ('$nama_kategori', '$gambar_baru')";
            } else {
                echo "<script>alert('Gagal mengunggah gambar fisik!'); window.location='indexD.php?page=kategori';</script>";
                exit;
            }
        } else {
            $query_tambah = "INSERT INTO kategori (nama_kategori, gambar_kategori) VALUES ('$nama_kategori', '')";
        }

        if (mysqli_query($koneksi, $query_tambah)) {
            echo "<script>alert('Kategori berhasil ditambahkan!'); window.location='indexD.php?page=kategori';</script>";
        } else {
            echo "<script>alert('Gagal menambah kategori: " . mysqli_error($koneksi) . "');</script>";
        }
    }
}

// ==========================================
// 2. PROSES EDIT KATEGORI (UPDATE)
// ==========================================
if (isset($_POST['edit_kategori'])) {
    $id_kategori   = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
    $nama_kategori = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
    
    $nama_gambar = $_FILES['gambar_kategori']['name'];
    $tmp_gambar  = $_FILES['gambar_kategori']['tmp_name'];

    if (!empty($nama_kategori) && !empty($id_kategori)) {
        if (!empty($nama_gambar)) {
            $gambar_baru = time() . '_' . $nama_gambar;
            $path = __DIR__ . "/aset/" . $gambar_baru;

            if (move_uploaded_file($tmp_gambar, $path)) {
                $query_update = "UPDATE kategori SET nama_kategori = '$nama_kategori', gambar_kategori = '$gambar_baru' WHERE id_kategori = '$id_kategori'";
            } else {
                echo "<script>alert('Gagal mengunggah gambar baru!'); window.location='indexD.php?page=kategori';</script>";
                exit;
            }
        } else {
            $query_update = "UPDATE kategori SET nama_kategori = '$nama_kategori' WHERE id_kategori = '$id_kategori'";
        }

        if (mysqli_query($koneksi, $query_update)) {
            echo "<script>alert('Kategori berhasil diperbarui!'); window.location='indexD.php?page=kategori';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui kategori: " . mysqli_error($koneksi) . "');</script>";
        }
    }
}

// ==========================================
// 3. PROSES HAPUS KATEGORI (DELETE)
// ==========================================
if (isset($_GET['hapus'])) {
    $id_hapus    = (int) $_GET['hapus'];
    $query_hapus = "DELETE FROM kategori WHERE id_kategori = '$id_hapus'";
    if (mysqli_query($koneksi, $query_hapus)) {
        echo "<script>alert('Kategori berhasil dihapus!'); window.location='indexD.php?page=kategori';</script>";
    } else {
        echo "<script>alert('Gagal menghapus kategori: " . mysqli_error($koneksi) . "');</script>";
    }
}

// ==========================================
// 4. AMBIL DATA KATEGORI (READ)
// ==========================================
$query_tampil    = "SELECT * FROM kategori ORDER BY id_kategori DESC";
$result_kategori = mysqli_query($koneksi, $query_tampil);

?>



        <h1 class="page-title">Manajemen Kategori</h1>

        <div class="form-section">
            <h3 id="form-title">Tambah Kategori Baru</h3>

            <form action="indexD.php?page=kategori" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_kategori" id="id_kategori">

                <div class="form-group">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="nama_kategori"
                           placeholder="Contoh: Alat Musik Daerah" required>
                </div>

                <div class="form-group">
                    <label>Pilih Gambar Kategori:</label>
                    <input type="file" name="gambar_kategori" id="gambar_kategori">
                    <small style="color: #7f8c8d;">Kosongkan jika tidak ingin mengubah/menambahkan gambar baru.</small>
                </div>

                <button type="submit" name="tambah_kategori" id="btn-submit" class="btn-simpan">+ Simpan Kategori</button>
                <button type="button" id="btn-batal" class="btn-batal" style="display: none;" onclick="resetForm()">Batal</button>
            </form>
        </div>

        <div class="category-grid">
            <?php if (mysqli_num_rows($result_kategori) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result_kategori)): ?>

                    <div class="category-card">
                        <div class="category-icon-wrapper">
                            <?php if (!empty($row['gambar_kategori'])): ?>
                                <img src="aset/<?php echo $row['gambar_kategori']; ?>"
                                     alt="<?php echo htmlspecialchars($row['nama_kategori']); ?>"
                                     style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                            <?php else: ?>
                                <span style="font-size: 1.5rem;">📂</span>
                            <?php endif; ?>
                        </div>

                        <h3><?php echo htmlspecialchars($row['nama_kategori']); ?></h3>
                        <p>Manajemen data konten pelestarian budaya untuk kategori ini.</p>

                        <div class="card-actions">
                            <button type="button" title="Edit"
                                onclick="editCategory('<?php echo $row['id_kategori']; ?>', '<?php echo htmlspecialchars($row['nama_kategori'], ENT_QUOTES); ?>')">✏️</button>
                            <a href="indexD.php?page=kategori&hapus=<?php echo $row['id_kategori']; ?>"
                               title="Hapus"
                               onclick="return confirm('Yakin ingin menghapus kategori \'<?php echo htmlspecialchars($row['nama_kategori'], ENT_QUOTES); ?>\'?')">🗑️</a>
                        </div>
                    </div>

                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    Belum ada kategori. Tambahkan kategori baru di atas.
                </div>
            <?php endif; ?>
        </div>

    

<script>
    function editCategory(id, nama) {
        document.getElementById('form-title').innerText = "Edit Kategori";
        document.getElementById('id_kategori').value = id;
        document.getElementById('nama_kategori').value = nama;

        const btnSubmit = document.getElementById('btn-submit');
        btnSubmit.name      = "edit_kategori";
        btnSubmit.innerText = "💾 Update Kategori";

        document.getElementById('btn-batal').style.display = "inline-block";
        document.querySelector('.form-section').scrollIntoView({ behavior: 'smooth' });
    }

    function resetForm() {
        document.getElementById('form-title').innerText = "Tambah Kategori Baru";
        document.getElementById('id_kategori').value    = "";
        document.getElementById('nama_kategori').value  = "";
        document.getElementById('gambar_kategori').value = "";

        const btnSubmit = document.getElementById('btn-submit');
        btnSubmit.name      = "tambah_kategori";
        btnSubmit.innerText = "+ Simpan Kategori";

        document.getElementById('btn-batal').style.display = "none";
    }
</script>