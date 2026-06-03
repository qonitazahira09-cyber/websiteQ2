<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Bahtera Edukasi</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="<?php echo asset('LandingPage/landingpage02.css'); ?>"></head>
<body>

  <?php include 'header.php'; ?>

  <!-- ============================================ -->
  <!-- HERO SECTION                                 -->
  <!-- ============================================ -->
  <section id="home" class="hero">
    <div class="hero-content">
      <h1>Kenali Budaya Nusantara Dengan Cara yang Lebih Mudah dan Menarik</h1>
      <p>Jelajahi kekayaan budaya Nusantara, dari keindahan pakaian adat hingga cita rasa kuliner tradisional yang mengagumkan. Temukan cerita, seni, dan tradisi yang menjadi bagian dari jiwa bangsa kita.</p>
      <a href="#about" class="btn-explore">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
          <path fill="currentColor" d="M19.512 12.566a1.4 1.4 0 0 1-.32.69a1.5 1.5 0 0 1-.64.42l-4.48.85l2.24 4.23c.088.137.15.29.18.45c.035.185.035.375 0 .56a1.3 1.3 0 0 1-.23.51c-.112.157-.255.29-.42.39l-1.69.88a1.36 1.36 0 0 1-.65.16q-.21 0-.41-.06a1.42 1.42 0 0 1-.82-.68l-2.25-4.27l-3.21 3.08a1.4 1.4 0 0 1-1.55.24a1.43 1.43 0 0 1-.79-1.33V3.696a1.5 1.5 0 0 1 .19-.71a1.35 1.35 0 0 1 .54-.52a1.39 1.39 0 0 1 1.43.06l12.3 8.66c.21.153.376.36.48.6c.107.245.141.515.1.78"/>
        </svg>
        Jelajahi
      </a>
    </div>
  </section>

  <!-- ============================================ -->
  <!-- INFO SECTION 1 - Rumah Adat                 -->
  <!-- ============================================ -->
  <section id="about" class="info-section">
    <div class="container">
<div class="info-image" style="background-image: url('<?php echo asset('LandingPage/assetLandingPage/RumahGadang.png'); ?>');"></div>      <div class="info-shape">
        <div class="info-content">
          <h1>Apa itu rumah adat ?</h1>
          <p>
            Rumah adat adalah bangunan tradisional warisan
            leluhur yang mencerminkan budaya, nilai, dan cara
            hidup masyarakat. Dibangun dari bahan alami dan
            beragam bentuk sesuai lingkungan serta tradisi
            daerah, rumah adat berfungsi sebagai hunian, pusat
            kegiatan adat, sekaligus simbol identitas dan
            penghormatan kepada leluhur.
          </p>
          <a href="<?php echo asset('mapsR/mapsR.html'); ?>" class="btn-rumah">
          <img src="<?php echo asset('LandingPage/assetLandingPage/btn-rumah.svg'); ?>" alt="Rumah" class="btn-icon">
    RUMAH
</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ============================================ -->
  <!-- INFO SECTION 2 - Tarian Tradisional          -->
  <!-- ============================================ -->
  <section id="info2" class="info-section">
    <div class="container">
<div class="info-image" style="background-image: url('<?php echo asset('LandingPage/assetLandingPage/tarikck.png'); ?>');"></div>
        <div class="info-content right">
          <h1>Apa itu tarian tradisional ?</h1>
          <p>
            Tari tradisional adalah warisan budaya yang
            diwariskan turun-temurun dengan gerakan, kostum,
            sebagai hiburan, tari tradisional berperan dalam
            upacara adat, perayaan, hingga ungkapan doa dan
            syukur. Tarian ini mencerminkan kekayaan budaya,
            memperkuat identitas bangsa, serta menanamkan
            nilai luhur kepada generasi muda.
          </p>
          <a href="<?php echo asset('mapsT/mapsT.html'); ?>" class="btn-tarian">
    <img src="<?php echo asset('LandingPage/assetLandingPage/btn-trn.svg'); ?>" alt="Tarian" class="btn-icon">
    TARIAN
</a>
        </div>
      </div>
      <div class="info-image" style="background-image: url('assetLandingPage/tarikck.png');"></div>
    </div>
  </section>

  <!-- ============================================ -->
  <!-- INFO SECTION 3 - Pakaian Tradisional         -->
  <!-- ============================================ -->
  <section id="info3" class="info-section">
    <div class="container">
<div class="info-image" style="background-image: url('<?php echo asset('LandingPage/assetLandingPage/apaitupakaiantrdsl.jpeg'); ?>');"></div>      <div class="info-shape">
        <div class="info-content">
          <h1>Apa itu pakaian tradisional ?</h1>
          <p>
            Pakaian tradisional adalah warisan budaya yang
            mencerminkan identitas, adat, dan nilai
            masyarakat melalui motif, warna, serta bentuknya.
            Selain berfungsi sebagai busana, pakaian ini
            dipakai dalam upacara adat, perayaan, hingga
            simbol kehormatan dan kekayaan budaya bangsa.
          </p>
          <a href="<?php echo asset('mapsP/mapsP.html'); ?>" class="btn-pakaian">
    <img src="<?php echo asset('LandingPage/assetLandingPage/btn-pkn.svg'); ?>" alt="Pakaian" class="btn-icon">
    PAKAIAN
</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ============================================ -->
  <!-- INFO SECTION 4 - Makanan Tradisional         -->
  <!-- ============================================ -->
  <section id="info4" class="info-section">
    <div class="container">
<div class="info-image" style="background-image: url('<?php echo asset('LandingPage/assetLandingPage/rendang.jpeg'); ?>');"></div>        <div class="info-content right">
          <h1>Apa itu makanan tradisional ?</h1>
          <p>
            Makanan khas daerah adalah warisan budaya
            yang lahir dari kekayaan alam dan tradisi setiap
            wilayah. Dengan cita rasa, bahan, dan cara masak
            yang unik, makanan ini mencerminkan identitas
            masyarakat. Selain sebagai santapan, ia hadir
            dalam upacara dan perayaan sebagai simbol
            syukur dan kebersamaan, sekaligus memperkuat
            jati diri bangsa.
          </p>
          <a href="<?php echo asset('mapsM/mapsM.html'); ?>" class="btn-makanan">
    <img src="<?php echo asset('LandingPage/assetLandingPage/btn-mkn.svg'); ?>" alt="Makanan" class="btn-icon">
    MAKANAN
</a>
        </div>
      </div>
      <div class="info-image" style="background-image: url('assetLandingPage/rendang.jpeg');"></div>
    </div>
  </section>


  <!-- ============================================ -->
  <!-- SCRIPTS                                      -->
  <!-- ============================================ -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {

      // ── Intersection Observer untuk animasi scroll ──
      const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
      };

      const animateOnScroll = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            animateOnScroll.unobserve(entry.target);
          }
        });
      }, observerOptions);

      const animatedElements = [
        // Hero
        '.hero-content h1',
        '.hero-content p',
        '.btn-explore',
        // Section 1
        '#about .info-content h1',
        '#about .info-content p',
        '.btn-rumah',
        '#about .info-image',
        // Section 2
        '#info2 .info-content h1',
        '#info2 .info-content p',
        '.btn-tarian',
        '#info2 .info-image',
        // Section 3
        '#info3 .info-content h1',
        '#info3 .info-content p',
        '.btn-pakaian',
        '#info3 .info-image',
        // Section 4
        '#info4 .info-content h1',
        '#info4 .info-content p',
        '.btn-makanan',
        '#info4 .info-image',
        // Footer
        '.footer__title',
        '.contact__item',
        '.social__container',
        '.nav__links',
        '.faq__item'
      ];

      animatedElements.forEach(selector => {
        document.querySelectorAll(selector).forEach(element => {
          if (
            element.classList.contains('btn-rumah') ||
            element.classList.contains('btn-tarian') ||
            element.classList.contains('btn-pakaian') ||
            element.classList.contains('btn-makanan') ||
            element.classList.contains('btn-explore')
          ) {
            element.classList.add('bounce');
          } else if (element.classList.contains('info-image')) {
            element.classList.add('scale-in');
          } else if (element.tagName === 'H1' || element.tagName === 'H2') {
            element.classList.add('slide-up');
          } else {
            element.classList.add('fade-in');
          }
          animateOnScroll.observe(element);
        });
      });

      // Aktifkan elemen yang sudah terlihat saat load
      setTimeout(() => {
        document.querySelectorAll('.fade-in, .slide-up, .scale-in, .bounce').forEach(element => {
          const rect = element.getBoundingClientRect();
          if (rect.top < window.innerHeight && rect.bottom > 0) {
            element.classList.add('visible');
            animateOnScroll.unobserve(element);
          }
        });
      }, 300);

    });
  </script>

</body>
</html>