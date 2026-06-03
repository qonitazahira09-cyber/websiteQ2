<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar - Bahtera Edukasi</title>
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
            padding-top: 4.5rem;
        }

        input[type="search"]::-webkit-search-cancel-button,
        input[type="search"]::-webkit-search-decoration,
        input[type="search"]::-webkit-search-results-button,
        input[type="search"]::-webkit-search-results-decoration {
            display: none;
        }

        /* =========================================== */
        /* NAVBAR STYLES                               */
        /* =========================================== */
        .site-header {
            background: #5a1919;
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 4.5rem;
            z-index: 1000;
            box-shadow: 0 0.125rem 0.375rem rgba(0, 0, 0, 0.1);
        }

        .container {
            max-width: 90rem;
            margin: 0 auto;
            padding: 0 5rem;
            height: 100%;
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100%;
        }

        .brand {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #fff;
        }

        .brand-icon {
            display: block;
            width: 7.5rem;
            height: 4.375rem;
            object-fit: contain;
        }

        /* HAMBURGER MENU */
        #nav-toggle {
            display: none;
        }

        .hamburger {
            display: none;
            cursor: pointer;
            padding: 0 0.625rem;
            z-index: 1001;
            color: #fff;
        }

        .hamburger svg {
            width: 1.5rem;
            height: 1.5rem;
            transition: transform 0.3s ease;
            stroke: #fff !important;
        }

        /* NAVIGATION */
        .main-nav {
            margin-left: auto;
            margin-right: 2.8125rem;
        }

        .main-nav ul {
            display: flex;
            gap: 2.1875rem;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .main-nav a {
            position: relative;
            display: inline-block;
            color: #ffffff;
            text-decoration: none;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 1.0625rem;
            letter-spacing: 0.0375rem;
            padding: 0.5rem 0;
            transition: opacity 0.18s ease, transform 0.18s ease;
        }

        .main-nav a::after {
            content: "";
            position: absolute;
            bottom: -0.0625rem;
            left: 0;
            width: 0%;
            height: 0.125rem;
            background-color: #ffffff;
            transition: width 0.3s ease;
        }

        .main-nav a:hover::after,
        .main-nav a.active::after {
            width: 100%;
        }

        .main-nav a:hover,
        .main-nav a.active {
            opacity: 0.9;
            transform: translateY(-0.125rem);
        }

        /* MOBILE ACTIONS */
        .mobile-actions {
            display: none;
            flex-direction: column;
            align-items: center;
            gap: 1.25rem;
            margin-top: 1.875rem;
            width: 100%;
            padding: 0 1.25rem;
        }

        .mobile-search {
            width: 100%;
            max-width: 18.75rem;
        }

        .mobile-search input {
            width: 100% !important;
        }

        /* ACTIONS */
        .actions {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .search {
            display: flex;
            align-items: center;
            background: #fff;
            border-radius: 0.9375rem;
            height: 2.375rem;
            overflow: hidden;
            transition: all 0.18s ease;
        }

        .search:hover {
            box-shadow: 0 0.125rem 0.5rem rgba(0, 0, 0, 0.15);
        }

        .search input {
            border: none;
            outline: none;
            padding: 0 1rem;
            height: 2.375rem;
            width: 14.375rem;
            font-size: 0.875rem;
            background: transparent;
            color: #222222;
            transition: all 0.18s ease;
        }

        .search input::placeholder {
            color: #808080;
        }

        .search-btn,
        .search-clear {
            border: none;
            background: transparent;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            transition: all 0.18s ease;
        }

        .search-btn {
            color: #222222;
            padding: 0 0.75rem;
        }

        .search-clear {
            color: #808080;
            height: 100%;
            font-size: 0.75rem;
            opacity: 0;
            pointer-events: none;
            padding: 0 0.5rem;
        }

        .search-btn svg,
        .search-clear svg {
            width: 1.125rem;
            height: 1.125rem;
        }

        .search input:not(:placeholder-shown) + .search-clear {
            opacity: 1;
            pointer-events: auto;
        }

        /* LANGUAGE MENU */
        .lang-menu {
            position: relative;
        }

        .lang-btn {
            background: none;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.375rem;
            color: #fff;
            padding: 0.25rem;
            transition: transform 0.15s ease;
        }

        .lang-btn:hover {
            transform: scale(1.05);
        }

        .lang-menu .flag {
            width: 2.6875rem;
            height: 2.6875rem;
            border-radius: 50%;
            overflow: hidden;
            display: inline-block;
            border: 0.125rem solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 0.5rem rgba(0, 0, 0, 0.1);
        }

        .chev {
            width: 0.625rem;
            height: 0.375rem;
        }

        .lang-dropdown {
            position: absolute;
            top: 3.5625rem;
            right: 0;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(0.75rem);
            border-radius: 0.75rem;
            box-shadow: 0 0.375rem 1.125rem rgba(0, 0, 0, 0.15);
            display: none;
            flex-direction: column;
            min-width: 11.25rem;
            overflow: hidden;
            border: 0.0625rem solid rgba(255, 255, 255, 0.3);
            transform: translateY(-0.5rem);
            opacity: 0;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }

        #lang-toggle:checked ~ .lang-dropdown,
        #lang-toggle-mobile:checked ~ .lang-dropdown {
            display: flex;
            transform: translateY(0);
            opacity: 1;
        }

        .lang-option {
            padding: 0.75rem 1rem;
            color: #222;
            text-decoration: none;
            font-size: 0.9375rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.625rem;
            transition: all 0.25s ease;
            background: transparent;
        }

        .lang-option:hover {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.8), rgba(245, 245, 245, 0.95));
            transform: translateX(0.3125rem) scale(1.03);
            box-shadow: 0 0.125rem 0.375rem rgba(0, 0, 0, 0.08);
        }

        .lang-option:hover .opt-flag {
            box-shadow: 0 0 0.625rem rgba(100, 100, 100, 0.4);
        }

        .opt-flag {
            width: 1.25rem;
            height: 1.25rem;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
        }

        .opt-flag svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        #lang-toggle,
        #lang-toggle-mobile {
            display: none;
        }

        /* =========================================== */
        /* RESPONSIVE NAVBAR                           */
        /* =========================================== */
        @media (max-width: 680px) {
            .hamburger {
                display: flex !important;
                align-items: center;
            }

            .main-nav {
                position: fixed;
                top: 4.5rem;
                left: -100%;
                width: 100%;
                height: calc(100vh - 4.5rem);
                background: #5a1919;
                flex-direction: column;
                align-items: stretch;
                justify-content: flex-start;
                padding: 2.5rem 1.25rem 1.25rem;
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                z-index: 999;
                overflow-y: auto;
                display: flex !important;
                margin: 0;
                opacity: 0;
                visibility: hidden;
                transform: translateX(-100%);
            }

            #nav-toggle:checked ~ .main-nav {
                left: 0;
                opacity: 1;
                visibility: visible;
                transform: translateX(0);
            }

            #nav-toggle:checked + .hamburger svg {
                transform: rotate(90deg);
            }

            .main-nav ul {
                flex-direction: column;
                gap: 1.5625rem;
                width: 100%;
                text-align: center;
                padding: 0;
                order: 2;
                margin-bottom: 1.875rem;
            }

            .main-nav li {
                list-style: none;
                width: 100%;
            }

            .main-nav a {
                font-size: 1.125rem;
                padding: 0.9375rem 0;
                display: block;
                width: 100%;
                color: #fff;
                text-decoration: none;
                border-bottom: 0.0625rem solid rgba(255, 255, 255, 0.1);
                transition: all 0.3s ease;
            }

            .main-nav a:hover {
                background: rgba(255, 255, 255, 0.1);
                padding-left: 0.9375rem;
            }

            .mobile-actions {
                display: flex;
                order: 1;
                flex-direction: column;
                align-items: stretch;
                gap: 1.25rem;
                margin: 0 0 2.5rem 0;
                padding: 0;
                width: 100%;
            }

            .mobile-search {
                width: 100%;
                max-width: 100%;
            }

            .mobile-search input {
                width: 100% !important;
                font-size: 1rem;
                padding: 0.75rem 1rem;
                border-radius: 0.5rem;
                border: 0.0625rem solid rgba(255, 255, 255, 0.3);
                background: rgba(255, 255, 255, 0.1);
                color: white;
            }

            .mobile-search input::placeholder {
                color: rgba(255, 255, 255, 0.7);
            }

            .lang-menu {
                width: 100%;
                display: flex;
                flex-direction: column;
                align-items: stretch;
            }

            .lang-btn {
                justify-content: center;
                width: 100%;
                padding: 0.9375rem 1.25rem;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 0.5rem;
                border: 0.0625rem solid rgba(255, 255, 255, 0.2);
                font-size: 1rem;
                font-weight: 600;
                transition: all 0.3s ease;
            }

            .lang-btn:hover {
                background: rgba(255, 255, 255, 0.2);
                transform: none;
            }

            .lang-menu .flag {
                width: 2rem;
                height: 2rem;
                border: 0.125rem solid rgba(255, 255, 255, 0.5);
            }

            .lang-dropdown {
                position: static;
                width: 100%;
                margin-top: 0.625rem;
                background: rgba(255, 255, 255, 0.95);
                transform: translateY(0);
                opacity: 1;
                display: none;
                border-radius: 0.5rem;
                overflow: hidden;
            }

            #lang-toggle-mobile:checked ~ .lang-dropdown {
                display: flex;
            }

            .lang-option {
                padding: 0.9375rem 1.25rem;
                font-size: 1rem;
                border-bottom: 0.0625rem solid rgba(0, 0, 0, 0.1);
            }

            .lang-option:last-child {
                border-bottom: none;
            }

            .lang-option:hover {
                transform: none;
                background: rgba(0, 0, 0, 0.05);
            }

            .header-inner .actions {
                display: none !important;
            }

            .container {
                padding: 0 1.25rem;
            }
        }

        @media (max-width: 920px) {
            .container {
                padding: 0 2.5rem;
            }

            .main-nav ul {
                gap: 1.5625rem;
            }

            .search input {
                width: 11.25rem;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 1.25rem;
            }

            .site-header {
                height: 3.75rem;
            }

            body {
                padding-top: 3.75rem;
            }

            .brand-icon {
                width: 6.25rem;
                height: 3.125rem;
            }

            .main-nav {
                margin-right: 1.25rem;
            }

            .main-nav ul {
                gap: 0.9375rem;
            }

            .main-nav a {
                font-size: 1rem;
            }

            .search input {
                width: 6.25rem;
                font-size: 0.75rem;
            }

            .search {
                height: 2rem;
            }

            .search input {
                height: 2rem;
                padding: 0 0.75rem;
            }
        }
    </style>
</head>
<body>

    <!-- ============================================ -->
    <!-- NAVBAR COMPONENT                             -->
    <!-- Cara pakai: copy semua kode di dalam <header> -->
    <!-- beserta CSS di atas ke halaman Anda.          -->
    <!-- ============================================ -->

    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="#home">
<img class="brand-icon" 
       src="LogoBahtera(SVG).svg" 
       alt="Logo Bahtera Edukasi" 
       width="120" height="70">           
     </a>

            <!-- HAMBURGER TOGGLE -->
            <input type="checkbox" id="nav-toggle" hidden>
            <label for="nav-toggle" class="hamburger">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </label>

            <nav class="main-nav" aria-label="Utama">
                <ul>
                    <?php require_once 'listcard/config.php'; ?>
                    <li><a href="index.php?page=LandingPage">Beranda</a></li>
                    <li><a href="index.php?page=timkami">Tim Kami</a></li>
                    <li><a href="index.php?page=Katalog">Katalog</a></li>
                </ul>

                <!-- Mobile: Search + Language -->
                <div class="mobile-actions">
                    <form class="search-form" role="search" action="#" method="get">
                        <label class="search mobile-search">
                            <button class="search-btn" type="submit" aria-hidden="true" title="Cari">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.5" d="m21 21l-4.343-4.343m0 0A8 8 0 1 0 5.343 5.343a8 8 0 0 0 11.314 11.314" />
                                </svg>
                            </button>
                            <input type="search" placeholder="Cari..." aria-label="Cari">
                        </label>
                    </form>
                    <div class="lang-menu">
                        <input type="checkbox" id="lang-toggle-mobile" hidden>
                        <label for="lang-toggle-mobile" class="lang-btn" aria-haspopup="true" aria-expanded="false">
                            <span class="flag">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" fill="#fff" />
                                    <circle cx="12" cy="12" r="9" fill="none" stroke="#ccc" stroke-width="0.5" />
                                    <path d="M12 2a10 10 0 0 1 0 20" fill="#f00" />
                                </svg>
                            </span>
                            ID
                        </label>
                        <div class="lang-dropdown" role="menu" aria-label="Pilih Bahasa">
                            <a href="#" class="lang-option" role="menuitem">
                                <span class="opt-flag">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10" fill="#fff" />
                                        <path d="M12 2a10 10 0 0 1 0 20" fill="#f00" />
                                    </svg>
                                </span>
                                Indonesia
                            </a>
                            <a href="#" class="lang-option" role="menuitem">
                                <span class="opt-flag">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
                                        <rect width="24" height="24" fill="#012169" />
                                    </svg>
                                </span>
                                English
                            </a>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Desktop: Search + Language -->
            <div class="actions">
                <form class="search-form" role="search" action="#" method="get">
                    <label class="search">
                        <button class="search-btn" type="submit" aria-hidden="true" title="Cari">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="1.5" d="m21 21l-4.343-4.343m0 0A8 8 0 1 0 5.343 5.343a8 8 0 0 0 11.314 11.314" />
                            </svg>
                        </button>
                        <input id="searchInput" name="q" type="search" placeholder="Cari..." aria-label="Cari">
                        <button class="search-clear" type="reset" aria-label="Bersihkan pencarian" title="Bersihkan">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="currentColor"
                                    d="M18.3 5.71a.996.996 0 0 0-1.41 0L12 10.59L7.11 5.7A.996.996 0 1 0 5.7 7.11L10.59 12L5.7 16.89a.996.996 0 1 0 1.41 1.41L12 13.41l4.89 4.89a.996.996 0 1 0 1.41-1.41L13.41 12l4.89-4.89c.38-.38.38-1.02 0-1.4" />
                            </svg>
                        </button>
                    </label>
                </form>
                <div class="lang-menu">
                    <input type="checkbox" id="lang-toggle" hidden>
                    <label for="lang-toggle" class="lang-btn" aria-haspopup="true" aria-expanded="false">
                        <span class="flag">
                            <svg xmlns="http://www.w3.org/2000/svg" shape-rendering="geometricPrecision"
                                text-rendering="geometricPrecision" image-rendering="optimizeQuality" fill-rule="evenodd"
                                clip-rule="evenodd" viewBox="0 0 512 512" aria-hidden="true">
                                <g fill-rule="nonzero">
                                    <path fill="#999"
                                        d="M256 0c70.68 0 134.69 28.66 181.01 74.99C483.34 121.31 512 185.32 512 256c0 70.68-28.66 134.69-74.99 181.01C390.69 483.34 326.68 512 256 512c-70.68 0-134.69-28.66-181.01-74.99C28.66 390.69 0 326.68 0 256c0-70.68 28.66-134.69 74.99-181.01C121.31 28.66 185.32 0 256 0z" />
                                    <path fill="#fff"
                                        d="M256 19.48c65.3 0 124.46 26.48 167.25 69.27l1.09 1.18c42.14 42.71 68.18 101.37 68.18 166.06 0 65.31-26.5 124.46-69.29 167.25l-1.18 1.09c-42.73 42.16-101.4 68.19-166.05 68.19-65.23 0-124.37-26.51-167.18-69.33-42.84-42.74-69.33-101.89-69.33-167.2 0-65.31 26.48-124.45 69.27-167.24C131.55 45.96 190.7 19.48 256 19.48z" />
                                    <path fill="red"
                                        d="M472.41 256.42H39.6v-.43c0-119.51 96.89-216.4 216.4-216.4 119.52 0 216.41 96.89 216.41 216.4v.43z" />
                                </g>
                            </svg>
                        </span>
                        <svg class="chev" width="10" height="6" viewBox="0 0 10 6" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M1 1l4 3 4-3" fill="none" stroke="#fff" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </label>
                    <div class="lang-dropdown" role="menu" aria-label="Pilih Bahasa">
                        <a href="#" class="lang-option" role="menuitem">
                            <span class="opt-flag">
                                <svg xmlns="http://www.w3.org/2000/svg" shape-rendering="geometricPrecision" viewBox="0 0 512 512" aria-hidden="true">
                                    <g fill-rule="nonzero">
                                        <path fill="#999" d="M256 0c70.68 0 134.69 28.66 181.01 74.99C483.34 121.31 512 185.32 512 256c0 70.68-28.66 134.69-74.99 181.01C390.69 483.34 326.68 512 256 512c-70.68 0-134.69-28.66-181.01-74.99C28.66 390.69 0 326.68 0 256c0-70.68 28.66-134.69 74.99-181.01C121.31 28.66 185.32 0 256 0z" />
                                        <path fill="#fff" d="M256 19.48c65.3 0 124.46 26.48 167.25 69.27l1.09 1.18c42.14 42.71 68.18 101.37 68.18 166.06 0 65.31-26.5 124.46-69.29 167.25l-1.18 1.09c-42.73 42.16-101.4 68.19-166.05 68.19-65.23 0-124.37-26.51-167.18-69.33-42.84-42.74-69.33-101.89-69.33-167.2 0-65.31 26.48-124.45 69.27-167.24C131.55 45.96 190.7 19.48 256 19.48z" />
                                        <path fill="red" d="M472.41 256.42H39.6v-.43c0-119.51 96.89-216.4 216.4-216.4 119.52 0 216.41 96.89 216.41 216.4v.43z" />
                                    </g>
                                </svg>
                            </span>
                            Indonesia
                        </a>
                        <a href="#" class="lang-option" role="menuitem">
                            <span class="opt-flag">
                                <svg xmlns="http://www.w3.org/2000/svg" shape-rendering="geometricPrecision" viewBox="0 0 512 512" aria-hidden="true">
                                    <g fill-rule="nonzero">
                                        <path fill="#012169" d="M0 0h512v512H0z" />
                                        <path fill="#FEFEFE" d="M256 39.59c119.52 0 216.41 96.89 216.41 216.4 0 119.52-96.89 216.42-216.41 216.42-119.51 0-216.4-96.9-216.4-216.42 0-119.51 96.89-216.4 216.4-216.4z" />
                                        <path fill="#C8102E" d="M212.41 299.26v168.75c14.08 2.87 28.66 4.4 43.59 4.4 14.76 0 29.19-1.49 43.13-4.3V299.26h168.94c2.83-13.98 4.34-28.44 4.34-43.27 0-14.88-1.51-29.42-4.37-43.47H299.13V43.9A217.404 217.404 0 0 0 256 39.59c-14.93 0-29.51 1.54-43.59 4.4v168.53H43.97a217.777 217.777 0 0 0-4.37 43.47c0 14.83 1.51 29.29 4.34 43.27h168.47z" />
                                    </g>
                                </svg>
                            </span>
                            English
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // ── Hamburger: tutup nav saat link diklik (mobile) ──
            const navLinks = document.querySelectorAll('.main-nav a');
            const navToggle = document.getElementById('nav-toggle');
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth <= 680) navToggle.checked = false;
                });
            });

            // ── Tutup lang dropdown saat klik di luar ──
            document.addEventListener('click', function (e) {
                if (!e.target.closest('.lang-menu')) {
                    const lt = document.getElementById('lang-toggle');
                    const ltm = document.getElementById('lang-toggle-mobile');
                    if (lt) lt.checked = false;
                    if (ltm) ltm.checked = false;
                }
            });

            // ── Search clear button ──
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

        });
    </script>

</body>
</html>