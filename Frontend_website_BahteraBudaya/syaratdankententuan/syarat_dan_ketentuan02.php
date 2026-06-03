<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Syarat & Ketentuan - Edukasi Budaya Nusantara</title>
  <link rel="stylesheet" href="styles-syarat02.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
 

  <section class="main-title" id="home">
    <div class="container">
      <h1>Navigasi Link</h1>
      <p>Temukan tautan penting untuk memandu Anda menjelajahi Website Edukasi Budaya Nusantara. Dari syarat & ketentuan, kebijakan privasi, hingga informasi kontak — semua tersedia untuk memastikan pengalaman belajar budaya yang aman dan nyaman.</p>
    </div>
  </section>

  <section class="terms-section">
    <div class="container">
      <h2>Syarat dan Ketentuan</h2>
    </div>
  </section>

  <section class="content">
    <div class="container">
      <p>Website Edukasi Budaya Nusantara dikelola oleh Tim Edukasi Budaya Nusantara. Dengan mengakses dan menggunakan Website ini, Anda dianggap telah membaca, memahami, dan menyetujui syarat dan ketentuan berikut:</p>

      <ol>
        <li>
          <strong>Definisi</strong>
          Pengelola: tim pengembang dan admin resmi Website Edukasi Budaya Nusantara.<br>
          Pengguna: setiap individu yang mengakses Website, baik sebagai pengunjung maupun pemberi ulasan/rating.<br>
          Admin: pihak yang memiliki akun resmi untuk mengelola konten budaya (CRUD).<br>
          Konten Budaya: seluruh materi berupa teks, gambar, audio, atau video yang tersedia di Website.
        </li>
        <li>
          <strong>Akses & Penggunaan</strong>
          Website dapat diakses tanpa registrasi khusus untuk umum.<br>
          Penggunaan Website hanya diperbolehkan untuk tujuan edukasi, pembelajaran, dan informasi budaya.<br>
          Dilarang menggunakan Website untuk tujuan yang melanggar hukum, menyebarkan konten yang merugikan, atau melakukan tindakan yang dapat mengganggu sistem.
        </li>
        <li>
          <strong>Hak Kekayaan Intelektual</strong>
          Seluruh konten budaya di Website dilindungi oleh hak cipta dan hanya boleh digunakan untuk kepentingan non-komersial.<br>
          Pengguna tidak diperbolehkan menyalin, menyebarkan, atau menggunakan konten tanpa izin tertulis dari Pengelola.
        </li>
        <li>
          <strong>Ulasan & Rating Pengguna</strong>
          Pengguna dapat memberikan ulasan atau rating dengan sopan dan bertanggung jawab.<br>
          Konten ulasan yang mengandung SARA, ujaran kebencian, pornografi, atau pelanggaran hukum akan dihapus.<br>
          Pengelola berhak menonaktifkan akses pengguna yang melanggar aturan ini.
        </li>
        <li>
          <strong>Batasan Tanggung Jawab</strong>
          Informasi budaya di Website disediakan untuk tujuan edukasi.<br>
          Pengelola tidak menjamin sepenuhnya kelengkapan atau keakuratan informasi, serta tidak bertanggung jawab atas kerugian yang timbul dari penggunaan informasi di Website.<br>
          Tautan ke situs pihak ketiga hanya sebagai referensi. Pengelola tidak bertanggung jawab atas isi maupun kebijakan situs eksternal tersebut.
        </li>
        <li>
          <strong>Perubahan Ketentuan</strong>
          Pengelola berhak mengubah atau memperbarui Syarat & Ketentuan ini sewaktu-waktu tanpa pemberitahuan sebelumnya.<br>
          Perubahan akan berlaku sejak dipublikasikan di Website.
        </li>
        <li>
          <strong>Hukum yang Berlaku</strong>
          Syarat & Ketentuan ini diatur dan ditafsirkan sesuai dengan hukum yang berlaku di Republik Indonesia.
        </li>
        <li>
          <strong>Kontak</strong>
          Untuk pertanyaan, saran, atau pengaduan terkait Website, silakan hubungi kami melalui alamat email @BahteraBudaya
        </li>
      </ol>
    </div>
  </section>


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
      const navLinksFooter = document.querySelectorAll('.nav__link');
    
      navLinksFooter.forEach(link => {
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