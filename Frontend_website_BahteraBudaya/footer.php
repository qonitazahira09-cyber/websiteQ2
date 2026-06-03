<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer - Bahtera Edukasi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* =========================================== */
        /* GLOBAL RESET (untuk preview standalone)     */
        /* =========================================== */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f8f9fa;
        }

        /* =========================================== */
        /* FOOTER STYLES                               */
        /* =========================================== */
        .footer {
            background-color: #ffffff;
            padding: 2.5rem 0 1.25rem;
            font-family: 'Poppins', Arial, sans-serif;
            color: #333333;
            border-top: 1px solid #e0e0e0;
        }

        .footer__container {
            display: flex;
            align-items: flex-start;
            padding: 0 5rem;
            max-width: 90rem;
            margin: 0 auto;
            gap: 1.875rem;
        }

        .footer__column {
            padding: 0 0.9375rem;
        }

        .footer__column--left {
            flex: 0 0 35%;
        }

        .footer__column--right {
            flex: 0 0 65%;
        }

        .footer__title {
            color: #a31d1d;
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1.5625rem;
            letter-spacing: 0.03125rem;
            font-family: 'Poppins', sans-serif;
        }

        .footer__column--right .footer__title {
            max-width: 70%;
            margin: 0 0 1.875rem 9.375rem;
            text-align: left;
        }

        .footer__title--faq {
            margin-top: 1.25rem;
            margin-left: 9.375rem;
        }

        /* CONTACT */
        .contact__item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.125rem;
            gap: 0.75rem;
        }

        .contact__icon {
            width: 1.5rem;
            height: 1.5rem;
            background-color: #a31d1d;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 0.875rem;
            flex-shrink: 0;
        }

        .contact__label {
            color: #000000;
            font-weight: 500;
            font-size: 0.875rem;
            display: inline;
        }

        .contact__value {
            color: #A31D1D;
            font-weight: 500;
            font-size: 0.875rem;
            display: inline;
        }

        /* SOCIAL BUTTONS */
        .social__container {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            margin-top: 1.25rem;
            padding: 0.5rem 0;
            width: 100%;
            gap: 0.625rem;
            flex-wrap: wrap;
        }

        .social-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            min-width: 2.5rem;
            min-height: 2.5rem;
            background-color: #A31D1D;
            border-radius: 50%;
            color: #ffffff;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            flex-shrink: 0;
            flex-grow: 0;
            padding: 0;
            line-height: 1;
        }

        .social-btn svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
            display: block;
        }

        .social-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 0 0.625rem rgba(0, 0, 0, 0.2);
        }

        .social-btn-tiktok {
            background-color: #000000;
        }

        .social-btn-tiktok:hover {
            background-color: #333333;
        }

        .social-btn-instagram {
            background: linear-gradient(45deg, #405de6, #5851db, #833ab4, #c13584, #e1306c, #fd1d1d);
        }

        .social-btn-instagram:hover {
            background: linear-gradient(45deg, #304de6, #4841db, #733ab4, #b13584, #d1306c, #fd0d0d);
        }

        .social-btn-linkedin {
            background-color: #0077b5;
        }

        .social-btn-linkedin:hover {
            background-color: #005885;
        }

        /* NAVIGATION LINKS */
        .nav__links {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            margin-bottom: 1.25rem;
            max-width: 70%;
            margin-left: 9.375rem;
            margin-right: auto;
            padding-left: 0;
        }

        .nav__link {
            color: #000000;
            text-decoration: none;
            font-size: 0.8125rem;
            font-family: 'Poppins', sans-serif;
            transition: padding-left 0.3s;
        }

        .nav__link:hover {
            color: #A31D1D;
            padding-left: 0.3125rem;
        }

        /* FAQ SECTION */
        .faq__container {
            margin-top: 0;
            max-width: 70%;
            margin-left: 9.375rem;
            margin-right: auto;
        }

        .faq__item {
            background: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 0.75rem;
            margin-bottom: 0.75rem;
            overflow: hidden;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.1);
        }

        .faq__question {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 1rem;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            color: #A31D1D;
            font-size: 0.8125rem;
            font-weight: 500;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            list-style: none;
        }

        .faq__question::-webkit-details-marker {
            display: none;
        }

        .faq__arrow {
            color: #333333;
            width: 1.5rem;
            height: 1.5rem;
            margin-left: 0.625rem;
            transition: transform 0.3s;
            flex-shrink: 0;
        }

        .faq__answer {
            padding: 0 1rem 0.75rem;
            color: #000000;
            font-size: 0.75rem;
            line-height: 1.6;
            font-family: 'Poppins', sans-serif;
        }

        .faq__answer p {
            margin-bottom: 0.625rem;
        }

        .faq__answer ul {
            padding-left: 1.25rem;
            margin: 0.625rem 0;
        }

        .faq__answer li {
            margin-bottom: 0.3125rem;
            list-style-type: disc;
        }

        details[open] > .faq__question .faq__arrow {
            transform: rotate(180deg);
        }

        details[open] > .faq__question {
            border-bottom: 1px solid #e0e0e0;
        }

        /* FOOTER BOTTOM */
        .footer__bottom {
            padding: 1.5625rem 0 0.9375rem;
            text-align: center;
            margin-top: 2.5rem;
            border-top: 1px solid #e0e0e0;
        }

        .copyright {
            color: #666;
            font-size: 0.875rem;
            font-family: 'Poppins', sans-serif;
        }

        /* =========================================== */
        /* RESPONSIVE FOOTER                           */
        /* =========================================== */
        @media (max-width: 920px) {
            .footer__container {
                padding: 0 2.5rem;
            }
        }

        @media (max-width: 768px) {
            .footer__container {
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 0 1.25rem;
                gap: 3.125rem;
            }

            .footer__column {
                width: 100%;
                padding: 0;
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            .footer__column--right .footer__title,
            .footer__title--faq,
            .nav__links,
            .faq__container {
                margin-left: 0 !important;
                margin-right: 0 !important;
                max-width: 100% !important;
                text-align: center;
            }

            .footer__title {
                text-align: center;
                margin: 0 0 1.5625rem 0;
                width: 100%;
                font-size: 1.375rem;
            }

            .footer__title--faq {
                margin-top: 2.5rem;
            }

            .contact__item {
                justify-content: center;
                text-align: center;
                width: 100%;
                margin-bottom: 1.5625rem;
            }

            .contact__text {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0.3125rem;
            }

            .contact__label,
            .contact__value {
                font-size: 1rem;
            }

            .social__container {
                justify-content: center;
                width: 100%;
                margin-top: 1.875rem;
                gap: 0.75rem;
            }

            .nav__links {
                align-items: center;
                width: 100%;
                gap: 1.5625rem;
                margin-bottom: 2.5rem;
            }

            .nav__link {
                text-align: center;
                padding: 0.75rem 0;
                font-size: 1rem;
                border-bottom: 1px solid #e0e0e0;
                width: 100%;
                transition: all 0.3s ease;
            }

            .nav__link:hover {
                padding-left: 0;
                color: #A31D1D;
                background: rgba(163, 29, 29, 0.05);
            }

            .nav__link:last-child {
                border-bottom: none;
            }

            .faq__container {
                text-align: left;
                width: 100%;
            }

            .faq__question {
                text-align: left;
                justify-content: space-between;
                padding: 1rem 1.25rem;
                font-size: 0.9375rem;
            }

            .faq__answer {
                padding: 0 1.25rem 1rem;
                font-size: 0.875rem;
            }

            .footer__column--left {
                padding-bottom: 1.875rem;
                border-bottom: 1px solid #e0e0e0;
            }

            .footer__bottom {
                padding: 1.5625rem 1.25rem 0.9375rem;
                text-align: center;
                margin-top: 1.875rem;
            }

            .copyright {
                font-size: 0.875rem;
            }
        }

        @media (max-width: 480px) {
            .footer__container {
                padding: 0 1.25rem;
            }

            .footer__bottom {
                padding: 0.9375rem 1.25rem 0.5rem;
            }

            .social__container {
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    <!-- ============================================ -->
    <!-- FOOTER COMPONENT                             -->
    <!-- Cara pakai: copy semua kode di dalam <footer>-->
    <!-- beserta CSS di atas ke halaman Anda.          -->
    <!-- ============================================ -->

    <footer id="footer" class="footer">
        <div class="footer__container">

            <!-- Kolom Kiri: Kontak & Sosial Media -->
            <div class="footer__column footer__column--left">
                <h2 class="footer__title">Kontak & Sosial Media</h2>

                <div class="contact__item">
                    <div class="contact__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                        </svg>
                    </div>
                    <div class="contact__text">
                        <span class="contact__label">Email: </span>
                        <span class="contact__value">@BahteraBudaya</span>
                    </div>
                </div>

                <div class="contact__item">
                    <div class="contact__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                        </svg>
                    </div>
                    <div class="contact__text">
                        <span class="contact__label">Nomor: </span>
                        <span class="contact__value">085649523868</span>
                    </div>
                </div>

                <div class="contact__item">
                    <div class="contact__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                        </svg>
                    </div>
                    <div class="contact__text">
                        <span class="contact__label">Lokasi: </span>
                        <span class="contact__value">Malang, Indonesia</span>
                    </div>
                </div>

                <div class="social__container">
                    <a href="https://www.tiktok.com/" target="_blank" rel="noopener noreferrer" class="social-btn social-btn-tiktok" aria-label="TikTok">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z" />
                        </svg>
                    </a>
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" class="social-btn social-btn-instagram" aria-label="Instagram">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                        </svg>
                    </a>
                    <a href="https://id.linkedin.com/" target="_blank" rel="noopener noreferrer" class="social-btn social-btn-linkedin" aria-label="LinkedIn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Kolom Kanan: Navigasi & FAQ -->
            <div class="footer__column footer__column--right">
                <h2 class="footer__title">Navigasi Link</h2>
<?php require_once 'listcard/config.php'; ?>
<nav class="nav__links">
    <a href="index.php?page=syarat" class="nav__link">Syarat dan Ketentuan</a>
    <a href="index.php?page=kebijakan" class="nav__link">Kebijakan Privasi</a>
</nav>

                <h2 class="footer__title footer__title--faq">FAQ (Pertanyaan Umum)</h2>
                <div class="faq__container">
                    <details class="faq__item">
                        <summary class="faq__question">
                            Apa itu situs Budaya Nusantara ini?
                            <svg class="faq__arrow" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48">
                                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M36 18L24 30L12 18" />
                            </svg>
                        </summary>
                        <div class="faq__answer">
                            <p>Edukasi Budaya Nusantara adalah platform digital berbasis web yang bertujuan memperkenalkan, melestarikan, dan menyebarkan informasi tentang kekayaan budaya Indonesia.</p>
                        </div>
                    </details>
                    <details class="faq__item">
                        <summary class="faq__question">
                            Dari mana sumber informasi budaya di situs ini diambil?
                            <svg class="faq__arrow" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48">
                                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M36 18L24 30L12 18" />
                            </svg>
                        </summary>
                        <div class="faq__answer">
                            <p>Konten berasal dari sumber terpercaya: Kemendikbudristek, UNESCO, dan DAPOBUD.</p>
                        </div>
                    </details>
                    <details class="faq__item">
                        <summary class="faq__question">
                            Bagaimana cara menghubungi tim pengelola situs ini?
                            <svg class="faq__arrow" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48">
                                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M36 18L24 30L12 18" />
                            </svg>
                        </summary>
                        <div class="faq__answer">
                            <p>Anda dapat menghubungi tim melalui informasi kontak yang tersedia di atas.</p>
                        </div>
                    </details>
                </div>
            </div>

        </div>

        <div class="footer__bottom">
            <p class="copyright">© 2025 Bahtera Budaya. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // ── FAQ accordion: tutup item lain saat satu dibuka ──
            document.querySelectorAll('.faq__item').forEach(item => {
                item.querySelector('.faq__question').addEventListener('click', function () {
                    if (!item.open) {
                        document.querySelectorAll('.faq__item').forEach(other => {
                            if (other !== item) other.open = false;
                        });
                    }
                });
            });

            // ── Footer nav: smooth transition saat pindah halaman ──
            document.querySelectorAll('.nav__link').forEach(link => {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    const url = this.getAttribute('href');
                    document.body.style.opacity = '0.7';
                    document.body.style.transition = 'opacity 0.3s ease';
                    setTimeout(() => { window.location.href = url; }, 300);
                });
            });

        });
    </script>

</body>
</html>