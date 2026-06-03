<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah Mod Aki Aksa | Bahtera Budaya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="penjelasancard02.css">
</head>
<body>
     <?php include '../header.php'; ?>

    <main class="detail-page">
        <div class="container">
            <div class="content-grid">
                <div class="left-column">
                    <div class="image-wrapper">
                        <img src="assetpenjelasancard/ModAkiAksa.jpg" alt="Rumah Mod Aki Aksa" class="house-image">
                    </div>
                    <div class="author-section">
                        <p class="author-label">Pembuat :</p>
                        <div class="author-detail">
                            <img src="assetpenjelasancard/profile.png" alt="Arif Pratama" class="author-photo">
                            <div class="author-info">
                                <p class="author-name">Arif Pratama</p>
                                <p class="author-role">Peneliti Sejarah dan Budaya</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="right-column">
                    <h1 class="page-title">Rumah Mod Aki Aksa</h1>
                    <div class="description-box">
                        <p class="description-text">Mod Aki Aksa, juga dikenal sebagai Igkojei atau Rumah Kaki Seribu, adalah rumah tradisional suku Arfak di Papua Barat. Disebut demikian karena memiliki banyak tiang penyangga tinggi, sehingga tampak seperti kaki seribu. Rumah ini diakui sebagai Warisan Budaya Takbenda Indonesia (2016) dalam domain Kemahiran dan Kerajinan Tradisional. Selain sebagai hunian, fungsinya meliputi penyimpanan harta, tempat menari, serta ruang berkumpul keluarga. Setiap ruangnya memiliki fungsi sosial yang jelas, mencerminkan nilai adat dan pembagian peran dalam masyarakat Arfak.</p>
                    </div>
                </div>
            </div>

            <!-- FULL-WIDTH SECTION -->
            <div class="full-width-section">
                <div class="description-box">
                    <p class="description-text">Setiap ruangnya memiliki fungsi sosial yang jelas, mencerminkan nilai adat dan pembagian peran dalam masyarakat Arfak. Rumah ini diakui sebagai Warisan Budaya Takbenda Indonesia (2016) dalam domain Kemahiran dan Kerajinan Tradisional. Selain sebagai hunian, fungsinya meliputi penyimpanan harta, tempat menari, serta ruang berkumpul keluarga.</p>
                </div>
                <div class="info-section">
                    <h2 class="info-title">Point Informasi Rumah Mod Aki Aksa :</h2>
                    <ul class="info-list">
                        <li><span class="check-icon">✓</span>Ciri Khas → Rumah panggung bertiang banyak & tinggi, mirip kaki seribu.</li>
                        <li><span class="check-icon">✓</span>Fungsi → Hunian, penyimpanan harta, tempat menari & berkumpul keluarga.</li>
                        <li><span class="check-icon">✓</span>Ruang Khusus → Beitet (kamar laki-laki), Beigwei (kamar perempuan), Run ti (gudang harta), Tiepou (ruang luas).</li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

     <?php include '../footer.php'; ?>

    <script>
        // Script untuk navbar functionality
        document.addEventListener('DOMContentLoaded', function() {
            const navToggle = document.getElementById('nav-toggle');
            const navLinks = document.querySelectorAll('.main-nav a');
           
            // Tutup menu hamburger saat link diklik (mobile)
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth <= 680) {
                        navToggle.checked = false;
                    }
                });
            });
           
            // Tutup dropdown language saat klik di luar
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.lang-menu')) {
                    document.getElementById('lang-toggle').checked = false;
                    document.getElementById('lang-toggle-mobile').checked = false;
                }
            });
            // Clear search functionality
            const searchInput = document.getElementById('searchInput');
            const searchClear = document.querySelector('.search-clear');
           
            if (searchInput && searchClear) {
                searchInput.addEventListener('input', function() {
                    if (this.value.length > 0) {
                        searchClear.style.opacity = '1';
                        searchClear.style.pointerEvents = 'auto';
                    } else {
                        searchClear.style.opacity = '0';
                        searchClear.style.pointerEvents = 'none';
                    }
                });
                searchClear.addEventListener('click', function() {
                    searchInput.value = '';
                    this.style.opacity = '0';
                    this.style.pointerEvents = 'none';
                });
            }

            // Script untuk footer functionality
            // FAQ Accordion functionality
            const faqItems = document.querySelectorAll('.faq__item');
           
            faqItems.forEach(item => {
                const question = item.querySelector('.faq__question');
               
                question.addEventListener('click', function() {
                    // Close other open FAQ items
                    if (!item.open) {
                        faqItems.forEach(otherItem => {
                            if (otherItem !== item && otherItem.open) {
                                otherItem.open = false;
                            }
                        });
                    }
                });
            });
            // Smooth scroll for navigation links
            const navFooterLinks = document.querySelectorAll('.nav__link');
           
            navFooterLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetUrl = this.getAttribute('href');
                   
                    // Add smooth transition effect
                    document.body.style.opacity = '0.7';
                    document.body.style.transition = 'opacity 0.3s ease';
                   
                    setTimeout(() => {
                        window.location.href = targetUrl;
                    }, 300);
                });
            });
            // Social media button hover effects
            const socialButtons = document.querySelectorAll('.social-btn');
           
            socialButtons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px) scale(1.05)';
                });
               
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
        });
    </script>
</body>
</html>