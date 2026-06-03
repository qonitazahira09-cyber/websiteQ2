<?php
// Data tim hardcoded sesuai file yang ada di assettimkami
$tim_developer = [
    ["nama" => "Rizky Pratama",    "role" => "Frontend Developer",        "foto" => "Rizky Pratama.png"],
    ["nama" => "Andini Saraswati", "role" => "UI/UX Designer",            "foto" => "Andini Saraswati.png"],
    ["nama" => "Fahmi Nurhadi",    "role" => "Backend Developer",         "foto" => "Fahmi Nurhadi.png"],
    ["nama" => "Siti Rahmawati",   "role" => "Web Designer",              "foto" => "Siti Rahmawati.png"],
    ["nama" => "Intan Maharani",   "role" => "Frontend Engineer",         "foto" => "Intan Maharani.png"],
    ["nama" => "Dian Saputra",     "role" => "Fullstack Developer",       "foto" => "Dian Saputra.png"],
    ["nama" => "Bagas Nugroho",    "role" => "Junior Web Developer",      "foto" => "Bagas Nugroho.png"],
    ["nama" => "M. Arief Hidayat", "role" => "DevOps Engineer",           "foto" => "M. Arief Hidayat.png"],
];

$tim_admin = [
    ["nama" => "Nurul Azzahra",    "role" => "Data Entry Admin",          "foto" => "Nurul Azzahra.png"],
    ["nama" => "Putri Ramadhani",  "role" => "Konten & Artikel Admin",    "foto" => "Putri Ramadhani.png"],
    ["nama" => "Aditya Kurniawan", "role" => "Website Maintenance Admin", "foto" => "Aditya Kurniawan.png"],
    ["nama" => "Tasya Amalia",     "role" => "Media & File Manager",      "foto" => "Tasya Amalia.png"],
    ["nama" => "Eka Wibowo",       "role" => "Web Content Admin",         "foto" => "Eka Wibowo.png"],
    ["nama" => "Citra Dewi",       "role" => "Customer Inquiry Admin",    "foto" => "Citra Dewi.png"],
    ["nama" => "Gilang Mahardika", "role" => "SEO Content Admin",         "foto" => "Gilang Mahardika.png"],
    ["nama" => "Ayu Kartika",      "role" => "Dokumentasi & Arsip Admin", "foto" => "Ayu Kartika.png"],
];
?>

<section class="hero">
  <div class="container">
    <h1 class="hero-title">Tim Kami</h1>
    <p class="hero-subtitle">Bahtera ini berlayar bukan hanya membawa pengetahuan, tetapi juga harapan untuk masa depan budaya Nusantara.</p>
  </div>
</section>

<div class="sticky-container">
  <nav class="tab-navigation">
    <div class="container">
      <ul class="tab-list">
        <li class="tab-item active"><a href="#developer">Tim Website Developer</a></li>
        <li class="tab-item"><a href="#admin">Tim Admin Web</a></li>
        <li class="tab-item"><a href="#about">Tentang Kami</a></li>
      </ul>
    </div>
  </nav>
</div>

<main>

  <!-- TIM DEVELOPER -->
  <section id="developer" class="team-section">
    <div class="container">
      <h2 class="section-title">Tim Website Developer</h2>
      <div class="container-tim-grid team-grid">
        <?php foreach ($tim_developer as $anggota): ?>
        <div class="box-team">
          <div class="member-image" style="background-image: url('timkami/assettimkami/<?php echo urlencode($anggota['foto']); ?>');"></div>
          <div class="member-content">
            <h4 class="member-name"><?php echo $anggota['nama']; ?></h4>
            <p class="member-role"><?php echo $anggota['role']; ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- TIM ADMIN -->
  <section id="admin" class="team-section">
    <div class="container">
      <h2 class="section-title">Tim Admin Web</h2>
      <div class="container-tim-grid team-grid">
        <?php foreach ($tim_admin as $anggota): ?>
        <div class="box-team">
          <div class="member-image" style="background-image: url('timkami/assettimkami/<?php echo urlencode($anggota['foto']); ?>');"></div>
          <div class="member-content">
            <h4 class="member-name"><?php echo $anggota['nama']; ?></h4>
            <p class="member-role"><?php echo $anggota['role']; ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- TENTANG KAMI -->
  <section id="about" class="about-section">
    <div class="container">

      <div class="about-card">
        <div class="about-header"><h2>Tentang Kami</h2></div>
        <div class="about-content">
          <h3>Tentang Kami – Edukasi Budaya Nusantara</h3>
          <p>Edukasi Budaya Nusantara adalah platform digital yang hadir untuk memperkenalkan, melestarikan, dan merayakan kekayaan budaya Indonesia. Kami percaya bahwa warisan budaya bukan hanya peninggalan, tetapi juga identitas yang harus dijaga dan diwariskan kepada generasi berikutnya.</p>
          <p>Website ini dikembangkan oleh tim muda kreatif dengan tujuan menjadi sumber informasi terpercaya mengenai rumah adat, pakaian tradisional, tarian, makanan khas, dan kekayaan budaya lain dari berbagai daerah di Nusantara.</p>
          <p>Melalui fitur katalog budaya, pencarian, kategori interaktif, ulasan, hingga opsi bahasa (Indonesia – Inggris), kami berkomitmen memberikan pengalaman belajar budaya yang mudah diakses, menyenangkan, dan relevan bagi pelajar, guru, masyarakat umum, maupun khalayak internasional.</p>
          <p>Kami berharap hadirnya Edukasi Budaya Nusantara dapat menumbuhkan rasa cinta, kebanggaan, serta kepedulian untuk terus melestarikan budaya bangsa.</p>
        </div>
      </div>

      <div class="about-card">
        <div class="about-header"><h2>Visi</h2></div>
        <div class="about-content">
          <p>Menjadi platform edukasi budaya digital yang terpercaya, interaktif, dan mudah diakses, untuk memperkenalkan serta melestarikan kekayaan budaya Nusantara kepada generasi muda, masyarakat luas, dan dunia internasional.</p>
        </div>
      </div>

      <div class="about-card">
        <div class="about-header"><h2>Misi</h2></div>
        <div class="about-content">
          <ol class="mission-list">
            <li>Menyediakan katalog budaya Nusantara yang lengkap dan akurat, meliputi rumah adat, pakaian tradisional, tarian, dan makanan khas daerah.</li>
            <li>Memanfaatkan teknologi digital agar informasi budaya mudah diakses kapan saja dan di mana saja.</li>
            <li>Menghadirkan konten interaktif berupa ulasan, rating, dan fitur pencarian untuk meningkatkan keterlibatan pengguna.</li>
            <li>Mendorong generasi muda mencintai budaya lokal, dengan tampilan yang sederhana, menarik, dan sesuai kebutuhan pelajar.</li>
            <li>Memperluas jangkauan budaya Nusantara ke masyarakat internasional melalui fitur multi-bahasa (Indonesia – Inggris).</li>
            <li>Berperan dalam pelestarian budaya dengan menyajikan sumber informasi yang kredibel dari Kemendikbudristek, UNESCO, dan DAPOBUD.</li>
          </ol>
        </div>
      </div>

      <div class="about-card">
        <div class="about-header"><h2>Pesan & Harapan</h2></div>
        <div class="about-content">
          <p>Sebagai generasi muda, kami menyadari bahwa budaya Nusantara adalah warisan yang sangat berharga dan tidak ternilai. Namun, di tengah perkembangan zaman dan teknologi, banyak anak bangsa yang mulai kurang mengenal kekayaan budayanya sendiri.</p>
          <p>Melalui website Edukasi Budaya Nusantara, kami ingin menghadirkan sebuah ruang digital yang mudah diakses, interaktif, dan menyenangkan untuk belajar budaya. Harapan kami, platform ini dapat menjadi jembatan bagi pelajar, guru, maupun masyarakat umum untuk mengenal, mencintai, dan melestarikan warisan budaya Indonesia.</p>
          <p>Kami percaya bahwa dengan menjaga dan melestarikan budaya, kita sedang menjaga identitas bangsa dan memperkuat rasa persatuan. Semoga website ini bermanfaat, menginspirasi, serta mampu menjadi langkah kecil menuju generasi yang lebih peduli dan bangga terhadap budaya Nusantara.</p>
        </div>
      </div>

    </div>
  </section>

</main>

<script>
  const tabItems = document.querySelectorAll('.tab-item');
  const sections = document.querySelectorAll('.team-section, .about-section');

  tabItems.forEach(item => {
    item.addEventListener('click', function(e) {
      e.preventDefault();
      tabItems.forEach(i => i.classList.remove('active'));
      this.classList.add('active');
      const targetId = this.querySelector('a').getAttribute('href');
      const targetSection = document.querySelector(targetId);
      if (targetSection) {
        window.scrollTo({ top: targetSection.offsetTop - 72, behavior: 'smooth' });
      }
    });
  });

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const id = entry.target.getAttribute('id');
        tabItems.forEach(item => {
          item.classList.remove('active');
          if (item.querySelector('a').getAttribute('href') === `#${id}`) {
            item.classList.add('active');
          }
        });
      }
    });
  }, { rootMargin: '-72px 0px 0px 0px', threshold: 0.1 });

  sections.forEach(section => observer.observe(section));

  const stickyContainer = document.querySelector('.sticky-container');
  const heroSection = document.querySelector('.hero');
  window.addEventListener('scroll', () => {
    if (stickyContainer && heroSection) {
      if (window.scrollY > heroSection.offsetHeight + 72) {
        stickyContainer.style.position = 'fixed';
        stickyContainer.style.top = '72px';
        stickyContainer.style.width = '100%';
        stickyContainer.style.zIndex = '999';
      } else {
        stickyContainer.style.position = 'sticky';
        stickyContainer.style.top = '0';
      }
    }
  });
</script>