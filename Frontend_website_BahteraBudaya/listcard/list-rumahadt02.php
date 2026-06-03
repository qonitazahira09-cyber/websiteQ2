<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bahtera Edukasi - Rumah Adat Papua</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="list-rumahadt02.css">
</head>
<body>
      <?php include '../header.php'; ?>

    <!-- Konten Utama -->
    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">Rumah Adat Papua</h1>
            <div class="filter-controls">
                <!-- Dropdown Filter -->
                <div class="dropdown-container filter-container">
                    <button class="filter-btn dropdown-toggle" aria-expanded="false" aria-controls="filter-menu">
                        <span class="dropdown-text">Filter</span>
                        <span class="dropdown-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M12.707 15.707a1 1 0 0 1-1.414 0L5.636 10.05A1 1 0 1 1 7.05 8.636l4.95 4.95l4.95-4.95a1 1 0 0 1 1.414 1.414z"/>
                            </svg>
                        </span>
                    </button>
                    <div class="dropdown-menu filter-menu" id="filter-menu" role="menu">
                        <div class="dropdown-item active" data-value="all" role="menuitem" tabindex="0"><span class="item-text">Semua</span></div>
                        <div class="dropdown-item" data-value="latest" role="menuitem" tabindex="0"><span class="item-text">Terbaru</span></div>
                        <div class="dropdown-item" data-value="popular" role="menuitem" tabindex="0"><span class="item-text">Populer</span></div>
                    </div>
                </div>
                <!-- Dropdown Sort -->
                <div class="dropdown-container sort-container">
                    <button class="sort-btn dropdown-toggle" aria-expanded="false" aria-controls="sort-menu">
                        <span class="dropdown-text">Sort</span>
                        <span class="dropdown-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M12.707 15.707a1 1 0 0 1-1.414 0L5.636 10.05A1 1 0 1 1 7.05 8.636l4.95 4.95l4.95-4.95a1 1 0 0 1 1.414 1.414z"/>
                            </svg>
                        </span>
                    </button>
                    <div class="dropdown-menu sort-menu" id="sort-menu" role="menu">
                        <div class="dropdown-item active" data-value="a-z" role="menuitem" tabindex="0"><span class="item-text">A-Z</span></div>
                        <div class="dropdown-item" data-value="z-a" role="menuitem" tabindex="0"><span class="item-text">Z-A</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grid Card -->
        <div class="card-grid">

            <!-- Card 1: Mod Aki Aksa -->
            <div class="cultural-card">
                <div class="card-image">
                    <img src="assetlistCard/ModAkiAksa.jpg" alt="Mod Aki Aksa - Rumah Adat Suku Arfak Papua">
                </div>
                <div class="card-content">
                    <div class="card-text">
                        <h2 class="card-title">Mod Aki Aksa</h2>
                        <p class="card-description">
                            Mod Aki Aksa atau Rumah Kaki Seribu merupakan rumah adat suku Arfak di Papua Barat dengan ciri khas penyangga tinggi, berfungsi sebagai hunian, tempat berkumpul, serta simbol identitas dan nilai adat masyarakat Arfak.
                        </p>
                    </div>
                    <div class="card-footer">
                        <div class="card-rating">
                            <div class="star-rating">★★★★★</div>
                            <span class="rating-value">5.0</span>
                        </div>
                        <div class="card-actions">
                            <button class="action-btn read-btn" onclick="window.location.href='../penjelasancard/penjelasancard02.php'">Baca</button>
                            <button class="action-btn review-btn" onclick="window.location.href='pop-upUlasan.php?konten=mod-aki-aksa'">Ulasan</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Rumah Honai -->
            <div class="cultural-card">
                <div class="card-image">
                    <img src="assetlistCard/RumahHonai.jpg" alt="Rumah Honai - Rumah Adat Papua">
                </div>
                <div class="card-content">
                    <div class="card-text">
                        <h2 class="card-title">Rumah Honai</h2>
                        <p class="card-description">
                            Rumah adat suku Dani yang paling terkenal, berbentuk bulat atau kerucut dengan atap jerami. Dihuni oleh laki-laki dewasa dan berfungsi untuk menghangatkan diri di daerah pegunungan yang dingin.
                        </p>
                    </div>
                    <div class="card-footer">
                        <div class="card-rating">
                            <div class="star-rating">★★★★★</div>
                            <span class="rating-value">5.0</span>
                        </div>
                        <div class="card-actions">
                            <button class="action-btn read-btn">Baca</button>
                            <button class="action-btn review-btn" onclick="window.location.href='pop-upUlasan.html?konten=rumah-honai'">Ulasan</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Rumah Ebei -->
            <div class="cultural-card">
                <div class="card-image">
                    <img src="assetlistCard/RumahEbeai.jpg" alt="Rumah Ebei - Rumah Adat Papua">
                </div>
                <div class="card-content">
                    <div class="card-text">
                        <h2 class="card-title">Rumah Ebei</h2>
                        <p class="card-description">
                            Rumah adat perempuan suku Dani, memiliki bentuk yang serupa dengan Honai namun berukuran lebih besar. Digunakan untuk kegiatan khusus kaum perempuan, seperti memasak dan mengasuh anak.
                        </p>
                    </div>
                    <div class="card-footer">
                        <div class="card-rating">
                            <div class="star-rating">★★★★★</div>
                            <span class="rating-value">5.0</span>
                        </div>
                        <div class="card-actions">
                            <button class="action-btn read-btn">Baca</button>
                            <button class="action-btn review-btn" onclick="window.location.href='pop-upUlasan.html?konten=rumah-ebei'">Ulasan</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: Rumah Jew -->
            <div class="cultural-card">
                <div class="card-image">
                    <img src="assetlistCard/RumahJew.jpg" alt="Rumah Jew - Rumah Adat Papua">
                </div>
                <div class="card-content">
                    <div class="card-text">
                        <h2 class="card-title">Rumah Jew</h2>
                        <p class="card-description">
                            Rumah adat suku Asmat di Papua Selatan, berukuran sangat besar dan panjang. Hanya diperuntukkan bagi laki-laki yang belum menikah dan menjadi tempat upacara adat.
                        </p>
                    </div>
                    <div class="card-footer">
                        <div class="card-rating">
                            <div class="star-rating">★★★★★</div>
                            <span class="rating-value">5.0</span>
                        </div>
                        <div class="card-actions">
                            <button class="action-btn read-btn">Baca</button>
                            <button class="action-btn review-btn" onclick="window.location.href='pop-upUlasan.html?konten=rumah-jew'">Ulasan</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 5: Rumah Wamai -->
            <div class="cultural-card">
                <div class="card-image">
                    <img src="assetlistCard/RumahWamai.jpg" alt="Rumah Wamai - Rumah Adat Papua">
                </div>
                <div class="card-content">
                    <div class="card-text">
                        <h2 class="card-title">Rumah Wamai</h2>
                        <p class="card-description">
                            Rumah Wamai digunakan sebagai kandang ternak, terutama untuk babi. Biasanya berbentuk bundar atau persegi panjang, terbuat dari bahan alami, dan berada dalam satu kompleks dengan Honai dan Ebei.
                        </p>
                    </div>
                    <div class="card-footer">
                        <div class="card-rating">
                            <div class="star-rating">★★★★★</div>
                            <span class="rating-value">5.0</span>
                        </div>
                        <div class="card-actions">
                            <button class="action-btn read-btn">Baca</button>
                            <button class="action-btn review-btn" onclick="window.location.href='pop-upUlasan.html?konten=rumah-wamai'">Ulasan</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 6: Rumah Adat Lainnya -->
            <div class="cultural-card">
                <div class="card-image">
                    <img src="assetlistCard/" alt="Rumah Adat Lainnya">
                </div>
                <div class="card-content">
                    <div class="card-text">
                        <h2 class="card-title">Rumah Adat Lainnya</h2>
                        <p class="card-description">
                            Koleksi lengkap rumah adat dari berbagai daerah di Indonesia yang menampilkan kekayaan arsitektur tradisional, filosofi budaya, dan nilai-nilai lokal yang terkandung di dalamnya.
                        </p>
                    </div>
                    <div class="card-footer">
                        <div class="card-rating">
                            <div class="star-rating">★★★★★</div>
                            <span class="rating-value">5.0</span>
                        </div>
                        <div class="card-actions">
                            <button class="action-btn read-btn">Baca</button>
                            <button class="action-btn review-btn" onclick="window.location.href='pop-upUlasan.html?konten=rumah-adat-lainnya'">Ulasan</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

      <?php include '../footer.php'; ?>


    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // ── Hamburger nav ──────────────────────────────
            const navLinks = document.querySelectorAll('.main-nav a');
            const navToggle = document.getElementById('nav-toggle');
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth <= 680) navToggle.checked = false;
                });
            });

            // ── Tutup lang dropdown saat klik luar ─────────
            document.addEventListener('click', function (e) {
                if (!e.target.closest('.lang-menu')) {
                    document.getElementById('lang-toggle').checked = false;
                    document.getElementById('lang-toggle-mobile').checked = false;
                }
            });

            // ── Search clear button ────────────────────────
            const searchInput = document.getElementById('searchInput');
            const searchClear = document.querySelector('.search-clear');
            if (searchInput && searchClear) {
                searchInput.addEventListener('input', function () {
                    searchClear.style.opacity = this.value.length > 0 ? '1' : '0';
                    searchClear.style.pointerEvents = this.value.length > 0 ? 'auto' : 'none';
                });
                searchClear.addEventListener('click', function () {
                    searchInput.value = '';
                    this.style.opacity = '0';
                    this.style.pointerEvents = 'none';
                });
            }

            // ── FAQ accordion ──────────────────────────────
            document.querySelectorAll('.faq__item').forEach(item => {
                item.querySelector('.faq__question').addEventListener('click', function () {
                    if (!item.open) {
                        document.querySelectorAll('.faq__item').forEach(other => {
                            if (other !== item) other.open = false;
                        });
                    }
                });
            });

            // ── Footer nav smooth transition ───────────────
            document.querySelectorAll('.nav__link').forEach(link => {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    const url = this.getAttribute('href');
                    document.body.style.opacity = '0.7';
                    document.body.style.transition = 'opacity 0.3s ease';
                    setTimeout(() => { window.location.href = url; }, 300);
                });
            });

            // ── Dropdown filter & sort ─────────────────────
            document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
                toggle.addEventListener('click', function () {
                    const menuId = this.getAttribute('aria-controls');
                    const menu = document.getElementById(menuId);
                    const isExpanded = this.getAttribute('aria-expanded') === 'true';
                    this.setAttribute('aria-expanded', !isExpanded);
                    menu.classList.toggle('show');
                    document.querySelector('.card-grid').classList.toggle('dropdown-active', !isExpanded);
                });
            });

            document.addEventListener('click', function (e) {
                if (!e.target.closest('.dropdown-container')) {
                    document.querySelectorAll('.dropdown-menu.show').forEach(m => m.classList.remove('show'));
                    document.querySelectorAll('.dropdown-toggle[aria-expanded="true"]').forEach(t => t.setAttribute('aria-expanded', 'false'));
                    document.querySelector('.card-grid').classList.remove('dropdown-active');
                }
            });

            document.querySelectorAll('.dropdown-item').forEach(item => {
                item.addEventListener('click', function () {
                    const menu = this.closest('.dropdown-menu');
                    menu.querySelectorAll('.dropdown-item').forEach(i => i.classList.remove('active'));
                    this.classList.add('active');
                    const toggle = menu.previousElementSibling;
                    toggle.querySelector('.dropdown-text').textContent = this.querySelector('.item-text').textContent;
                    menu.classList.remove('show');
                    toggle.setAttribute('aria-expanded', 'false');
                    document.querySelector('.card-grid').classList.remove('dropdown-active');
                    console.log('Selected:', this.dataset.value);
                });
            });

        });
    </script>
</body>
</html>