<?php
include 'koneksiKA.php';

//if (!isset($_SESSION['id_admin'])) {
    //header("Location: ../loginadmin(FIX_MAULANA)/page-loginAdmin.php");
    //exit;
//}

$_SESSION['id_admin']=1;

$id_admin = $_SESSION ['id_admin'];

$query = mysqli_query($koneksi, "SELECT * FROM admin WHERE id_admin = '$id_admin'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data admin tidak ditemukan di database. Pastikan data dummy sudah diisi.";
    exit;
}
?>


    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page</title>
    <link rel="stylesheet" href="styleP.css">
    

<body>


        <h1 class="page-title">Profil Admin</h1>

        <div class="profile-container">
            
            <!-- Kolom Kiri: Profil Admin Statis -->
            <div class="col-left">
                <div class="card info-card">
                    
                    <!-- Gambar Profil -->
                    <div class="profile-avatar-wrapper" style="text-align: center; margin-bottom: 20px;">
    <img 
        src="<?php echo (!empty($data['foto']) && file_exists('aset/' . $data['foto'])) ? 'aset/' . $data['foto'] : 'https://placehold.co/120x120/cccccc/333333?text=P'; ?>" 
        alt="Foto Admin Besar" 
        class="main-profile-photo"
        style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #fff; box-shadow: 0px 4px 10px rgba(0,0,0,0.1);"
    >
</div>
                    
                    <h2 class="admin-name"><?php echo htmlspecialchars($data['nama_lengkap']); ?></h2>
                    <p class="admin-email"><?php echo htmlspecialchars($data['email']); ?></p>
                    <span class="super-admin-tag">Super Admin</span>

                    <div class="stats-grid">
                        <div class="stat-item">
                            <span class="stat-label">Bergabung</span>
                            <span>Jan 2024</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Konten Dibuat</span>
                            <span>156</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Terakhir Login</span>
                            <span>2 jam lalu</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Form Edit dan Ganti Password -->
            <div class="col-right">
    
    <form action="proses_profile.php" method="POST" enctype="multipart/form-data">
        
        <div class="card edit-profile-section">
            <div class="form-title">Edit Profil</div>

            <?php if (isset($_SESSION["sukses_update"])): ?>
                <script>
                    alert("<?php echo $_SESSION['sukses_update']; ?>");
                </script>
                <?php 
                unset($_SESSION['sukses_update']); 
                ?>
            <?php endif; ?>

            <div class="form-group">
                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-input" value="<?php echo $data['nama_lengkap']; ?>">
            </div>
            
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-input input-readonly" value="<?php echo $data['email']; ?>" readonly>
            </div>
            
            <div class="form-group">
                <label for="bio" class="form-label">Bio</label>
                <textarea id="bio" name="bio" class="form-textarea"><?php echo $data['bio']; ?></textarea>
            </div>

            <div class="form-group">
    <label class="form-label">Foto Profil</label>
    <div class="photo-upload-group" style="display: flex; align-items: center; gap: 15px;">
        
        <img 
            src="<?php echo (!empty($data['foto']) && file_exists('aset/' . $data['foto'])) ? 'aset/' . $data['foto'] : 'https://placehold.co/60x60/cccccc/333333?text=P'; ?>" 
            alt="Foto Profil Admin" 
            id="avatar_preview"
            class="current-photo"
            style="width: 60px; height: 60px; border-radius: 12px; object-fit: cover;"
        >
        
        <button type="button" class="btn-change-photo" onclick="pemicuUpload()">Ganti Foto</button>
        
        <input type="file" id="foto_asli" name="foto_profil" accept="image/*" style="display: none;" onchange="intipGambar(this)">
    </div>
</div>
        
        <div class="card password-section">
            <div class="form-title">Ganti Password</div>

            <div class="form-group">
                <label for="password_saat_ini" class="form-label">Password Saat Ini</label>
                <input type="password" id="password_saat_ini" name="password_saat_ini" class="form-input" placeholder="Kosongkan jika tidak ingin diubah">
            </div>
            
            <div class="form-group">
                <label for="password_baru" class="form-label">Password Baru</label>
                <input type="password" id="password_baru" name="password_baru" class="form-input" placeholder="Kosongkan jika tidak ingin diubah">
            </div>
            
            <div class="form-group">
                <label for="konfirmasi_password" class="form-label">Konfirmasi Password Baru</label>
                <input type="password" id="konfirmasi_password" name="konfirmasi_password" class="form-input" placeholder="Kosongkan jika tidak ingin diubah">
            </div>

            <button class="btn-primary" type="submit" name="simpan" style="margin-top: 20px; width: 100%;">Simpan Perubahan Profil & Password</button>
        </div>

    </form> 

</body>
<script>
    document.getElementById('notification-bell').addEventListener('click', function (e) {
        e.preventDefault(); // Mencegah browser scroll ke atas
        document.getElementById('notification-dropdown').classList.toggle('hidden');
    });
    
    function pemicuUpload() {
    // Memaksa klik masuk ke input file rahasia kita
    document.getElementById('foto_asli').click();
}

function intipGambar(input) {
    // Fitur keren tambahan: Mengubah gambar profil langsung di layar saat admin memilih file baru
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatar_preview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

</script>

</html>