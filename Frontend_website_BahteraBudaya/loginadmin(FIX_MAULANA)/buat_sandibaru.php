<?php
// 1. Hubungkan ke database db_bahtera
$koneksi = mysqli_connect("localhost", "root", "", "db_bahtera");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set timezone PHP ke WIB
date_default_timezone_set('Asia/Jakarta');

$token_valid = false;
$token = "";

// 2. Tangkap token dari URL (Method GET)
if (isset($_GET['token'])) {
    $token = mysqli_real_escape_string($koneksi, $_GET['token']);

    $query = "SELECT * FROM admin WHERE reset_token = '$token'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $data_admin = mysqli_fetch_assoc($result);

        $waktu_expires = strtotime($data_admin['token_expires']);
        $waktu_sekarang = time();

        if ($waktu_sekarang > $waktu_expires) {
            echo "<script>alert('Tautan tidak valid atau sudah kedaluwarsa (Waktu Habis).'); window.location.href='lupakatasandi.html';</script>";
            exit();
        } else {
            $token_valid = true;
        }
    } else {
        echo "<script>alert('Tautan tidak valid atau token salah.'); window.location.href='lupakatasandi.html';</script>";
        exit();
    }
} else {
    header("Location: lupakatasandi.html");
    exit();
}

// 3. Proses Update Password Baru (Method POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token_post = mysqli_real_escape_string($koneksi, $_POST['token']);
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    if ($password_baru === $konfirmasi_password) {
        $password_hashed = password_hash($password_baru, PASSWORD_BCRYPT);

        // Update password dan bersihkan token
        $update_query = "UPDATE admin SET password = '$password_hashed', reset_token = NULL, token_expires = NULL WHERE reset_token = '$token_post'";

        if (mysqli_query($koneksi, $update_query)) {
            echo "<script>alert('Password admin berhasil diperbarui! Silakan login.'); window.location.href='page-loginAdmin.php';</script>";
            exit();
        } else {
            echo "<script>alert('Gagal memperbarui password. Silakan coba lagi.');</script>";
        }
    } else {
        echo "<script>alert('Konfirmasi password tidak cocok! Pastikan kedua password sama.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Sandi Baru - Bahtera Edukasi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            overflow-y: auto;
        }

        .forgot-container {
            display: flex;
            width: 100%;
            max-width: 900px;
            background-color: #FFFFFF;
            border-radius: 8px;
            overflow: hidden;
            min-height: 500px;
        }

        /* Kolom kiri: Logo */
        .forgot-illustration {
            flex: 1;
            background-color: transparent;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .illustration-logo {
            width: 100%;
            max-width: none;
            height: auto;
            display: block;
        }

        /* Kolom kanan: Form */
        .forgot-form {
            flex: 1;
            padding: 40px 35px;
            background-color: #FFFFFF;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-title {
            color: #C00000;
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 15px;
            text-align: left;
        }

        .form-subtitle {
            color: #333333;
            font-family: 'Garamond', serif;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 30px;
            word-wrap: break-word;
        }

        .input-group {
            margin-bottom: 20px;
            position: relative;
        }

        .input-label {
            display: block;
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 14px;
            color: #555;
        }

        .input-wrapper {
            position: relative;
        }

        .input-field {
            width: 100%;
            padding: 12px 45px 12px 15px;
            background-color: #F5F5F5;
            border: 1px solid #D0D0D0;
            border-radius: 6px;
            font-size: 16px;
            font-family: 'Montserrat', sans-serif;
            transition: border-color 0.3s;
        }

        .input-field:focus {
            outline: none;
            border-color: #A31D1D;
        }

        /* Tombol show/hide password */
        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            color: #888;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: #A31D1D;
        }

        .toggle-password svg {
            width: 20px;
            height: 20px;
        }

        /* Indikator kekuatan password */
        .password-strength {
            margin-top: 8px;
            display: none;
        }

        .strength-bar {
            height: 4px;
            border-radius: 2px;
            background-color: #E0E0E0;
            overflow: hidden;
            margin-bottom: 4px;
        }

        .strength-fill {
            height: 100%;
            border-radius: 2px;
            width: 0%;
            transition: width 0.3s, background-color 0.3s;
        }

        .strength-text {
            font-size: 12px;
            font-family: 'Montserrat', sans-serif;
            color: #888;
        }

        .btn-reset {
            width: 100%;
            padding: 15px;
            background-color: #A31D1D;
            color: #FFFFFF;
            border: none;
            border-radius: 6px;
            font-size: 18px;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            letter-spacing: 1px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
            margin-top: 10px;
        }

        .btn-reset:hover {
            background-color: #8a1818;
            transform: translateY(-2px);
        }

        .back-to-login {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-family: 'Montserrat', sans-serif;
            font-size: 14px;
            color: #A31D1D;
            text-decoration: none;
            transition: color 0.2s;
        }

        .back-to-login:hover {
            color: #A31D1D;
            text-decoration: underline;
        }

        /* Responsivitas */
        @media (max-width: 768px) {
            .forgot-container {
                flex-direction: column;
                max-width: 100%;
                min-height: auto;
            }

            .forgot-illustration {
                flex: none;
                padding: 20px;
                order: -1;
            }

            .illustration-logo {
                max-width: 250px;
            }

            .forgot-form {
                padding: 30px 20px;
            }

            .form-title {
                font-size: 28px;
                text-align: center;
            }

            .form-subtitle {
                font-size: 14px;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
                overflow-y: auto;
            }

            .forgot-container {
                border-radius: 0;
            }

            .illustration-logo {
                max-width: 200px;
            }

            .forgot-form {
                padding: 20px 15px;
            }

            .form-title {
                font-size: 24px;
            }

            .form-subtitle {
                font-size: 13px;
            }

            .btn-reset {
                padding: 12px;
                font-size: 16px;
            }

            .back-to-login {
                font-size: 13px;
                margin-top: 15px;
            }
        }

        @media (min-width: 769px) {
            body {
                overflow: hidden;
            }
        }
    </style>
</head>
<body>
    <div class="forgot-container">

        <!-- Kolom Kiri: Logo -->
        <div class="forgot-illustration">
            <img
                src="assetloginAdmin/Group 81.png"
                alt="Logo Bahtera Edukasi"
                class="illustration-logo"
                style="width: 100%; max-width: none; height: auto;"
            >
        </div>

        <!-- Kolom Kanan: Form Buat Sandi Baru -->
        <div class="forgot-form">
            <h1 class="form-title">Buat Sandi Baru</h1>
            <p class="form-subtitle">
                Masukkan kata sandi baru Anda. Pastikan minimal 8 karakter dan mudah diingat.
            </p>

            <form action="buat_sandibaru.php?token=<?php echo htmlspecialchars($token); ?>" method="POST">
                <!-- Token tersembunyi -->
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

                <!-- Input Password Baru -->
                <div class="input-group">
                    <label for="password_baru" class="input-label">Kata Sandi Baru</label>
                    <div class="input-wrapper">
                        <input
                            type="password"
                            id="password_baru"
                            name="password_baru"
                            class="input-field"
                            placeholder="Masukkan kata sandi baru"
                            required
                            minlength="8"
                            oninput="checkStrength(this.value)"
                        >
                        <button type="button" class="toggle-password" onclick="toggleVisibility('password_baru', this)">
                            <!-- Icon Mata Terbuka -->
                            <svg id="icon-baru" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <!-- Indikator Kekuatan Password -->
                    <div class="password-strength" id="strength-indicator">
                        <div class="strength-bar">
                            <div class="strength-fill" id="strength-fill"></div>
                        </div>
                        <span class="strength-text" id="strength-text">Kekuatan password</span>
                    </div>
                </div>

                <!-- Input Konfirmasi Password -->
                <div class="input-group">
                    <label for="konfirmasi_password" class="input-label">Konfirmasi Kata Sandi</label>
                    <div class="input-wrapper">
                        <input
                            type="password"
                            id="konfirmasi_password"
                            name="konfirmasi_password"
                            class="input-field"
                            placeholder="Ulangi kata sandi baru"
                            required
                            minlength="8"
                        >
                        <button type="button" class="toggle-password" onclick="toggleVisibility('konfirmasi_password', this)">
                            <svg id="icon-konfirmasi" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-reset">Simpan Kata Sandi</button>
            </form>

            <a href="page-loginAdmin.php" class="back-to-login">Kembali ke Login</a>
        </div>
    </div>

    <script>
        // Toggle show/hide password
        function toggleVisibility(fieldId, btn) {
            const field = document.getElementById(fieldId);
            const isPassword = field.type === 'password';
            field.type = isPassword ? 'text' : 'password';

            // Ganti icon
            const eyeOpen = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />`;
            const eyeClosed = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />`;

            btn.querySelector('svg').innerHTML = isPassword ? eyeClosed : eyeOpen;
        }

        // Indikator kekuatan password
        function checkStrength(password) {
            const indicator = document.getElementById('strength-indicator');
            const fill = document.getElementById('strength-fill');
            const text = document.getElementById('strength-text');

            if (password.length === 0) {
                indicator.style.display = 'none';
                return;
            }

            indicator.style.display = 'block';

            let score = 0;
            if (password.length >= 8) score++;
            if (/[A-Z]/.test(password)) score++;
            if (/[0-9]/.test(password)) score++;
            if (/[^A-Za-z0-9]/.test(password)) score++;

            const levels = [
                { width: '25%', color: '#e74c3c', label: 'Lemah' },
                { width: '50%', color: '#e67e22', label: 'Cukup' },
                { width: '75%', color: '#f1c40f', label: 'Kuat' },
                { width: '100%', color: '#27ae60', label: 'Sangat Kuat' },
            ];

            const level = levels[score - 1] || levels[0];
            fill.style.width = level.width;
            fill.style.backgroundColor = level.color;
            text.textContent = 'Kekuatan: ' + level.label;
            text.style.color = level.color;
        }
    </script>
</body>
</html>