<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Peta Indonesia - Budaya Nusantara</title>
  <style>
    /* ====================================================================== */
    /* BASE STYLES - Reset dan styling dasar untuk seluruh halaman            */
    /* ====================================================================== */
    html, body {
      overflow-x: hidden;
      margin: 0;
      padding: 0;
    }

    * {
      padding: 0;
      margin: 0;
      box-sizing: border-box;
    }

    :root {
      --page-h-padding: 40px;
      --page-h-padding-sm: 20px;
    }

    body {
      background-color: #F8F8F8;
      font-family: 'Open Sans', sans-serif;
      padding-top: 72px;
      display: flex;
      flex-direction: column;
      min-height: 170vh;
    }

    @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap');

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    html, body {
      height: 100%;
    }
    body {
      font-family: 'Montserrat', sans-serif;
      line-height: 1.6;
      background: #ffffff;
      color: #222;
    }
    input[type="search"]::-webkit-search-cancel-button,
    input[type="search"]::-webkit-search-decoration,
    input[type="search"]::-webkit-search-results-button,
    input[type="search"]::-webkit-search-results-decoration {
      display: none;
    }

    .site-header {
      background: #5a1919;
      color: #fff;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 72px;
      z-index: 1000;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }
    .container {
      max-width: 1440px;
      margin: 0 auto;
      padding: 0 80px;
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
      width: 120px;
      height: 70px;
      object-fit: contain;
    }

    #nav-toggle {
      display: none;
    }
    .hamburger {
      display: none;
      cursor: pointer;
      padding: 0 10px;
      z-index: 1001;
      color: #fff;
    }
    .hamburger svg {
      width: 24px;
      height: 24px;
      transition: transform 0.3s ease;
      stroke: #fff !important;
    }

    .main-nav {
      margin-left: auto;
      margin-right: 45px;
    }
    .main-nav ul {
      display: flex;
      gap: 35px;
      list-style: none;
    }
    .main-nav a {
      position: relative;
      display: inline-block;
      color: #ffffff;
      text-decoration: none;
      font-family: 'Poppins', sans-serif;
      font-weight: 700;
      font-size: 17px;
      letter-spacing: 0.6px;
      padding: 8px 0;
      transition: opacity 0.18s ease, transform 0.18s ease;
    }
    .main-nav a::after {
      content: "";
      position: absolute;
      bottom: -1px;
      left: 0;
      width: 0%;
      height: 2px;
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
      transform: translateY(-2px);
    }

    .mobile-actions {
      display: none;
      flex-direction: column;
      align-items: center;
      gap: 20px;
      margin-top: 30px;
      width: 100%;
      padding: 0 20px;
    }
    .mobile-search {
      width: 100%;
      max-width: 300px;
    }
    .mobile-search input {
      width: 100% !important;
    }

    .actions {
      display: flex;
      align-items: center;
      gap: 24px;
    }
    .search {
      display: flex;
      align-items: center;
      background: #fff;
      border-radius: 15px;
      height: 38px;
      overflow: hidden;
    }
    .search input {
      border: none;
      outline: none;
      padding: 0 16px;
      height: 38px;
      width: 230px;
      font-size: 14px;
    }
    .search input::placeholder {
      color: #808080;
    }
    .search-btn {
      border: none;
      background: transparent;
      padding: 0 12px;
      cursor: pointer;
      color: #000000;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .search-clear {
      border: none;
      background: transparent;
      padding: 0 8px;
      height: 38px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #666;
      font-size: 12px;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.12s ease;
    }
    .search-clear svg,
    .search-btn svg {
      width: 18px;
      height: 18px;
    }
    .search-form input {
      padding-left: 10px;
    }
    .search input:not(:placeholder-shown) + .search-clear {
      opacity: 1;
      pointer-events: auto;
    }

    .lang-menu {
      position: relative;
    }
    .lang-btn {
      background: none;
      border: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 6px;
      color: #fff;
      padding: 4px;
      transition: transform 0.15s ease;
    }
    .lang-btn:hover {
      transform: scale(1.05);
    }
    .lang-menu .flag {
      width: 43px;
      height: 43px;
      border-radius: 50%;
      overflow: hidden;
      display: inline-block;
      border: 2px solid rgba(255, 255, 255, 0.3);
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
    }
    .chev {
      width: 10px;
      height: 6px;
    }
    .lang-dropdown {
      position: absolute;
      top: 57px;
      right: 0;
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(12px);
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.15);
      display: none;
      flex-direction: column;
      min-width: 180px;
      overflow: hidden;
      border: 1px solid rgba(255,255,255,0.3);
      transform: translateY(-8px);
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
      padding: 12px 16px;
      color: #222;
      text-decoration: none;
      font-size: 15px;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 10px;
      transition: all 0.25s ease;
      background: transparent;
    }
    .lang-option:hover {
      background: linear-gradient(90deg, rgba(255,255,255,0.8), rgba(245,245,245,0.95));
      transform: translateX(5px) scale(1.03);
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }
    .lang-option:hover .opt-flag {
      box-shadow: 0 0 10px rgba(100, 100, 100, 0.4);
    }
    .opt-flag {
      width: 20px;
      height: 20px;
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

    .main-nav a.active::after,
    .main-nav a:hover::after {
      width: 100%;
    }
    .main-nav a.active,
    .main-nav a:hover {
      opacity: 0.9;
      transform: translateY(-2px);
    }

    /* ====================================================================== */
    /* MAP SECTION STYLES                                                      */
    /* ====================================================================== */
    .main-content {
      flex: 1;
      overflow: hidden;
    }

    .map-trend-section {
      flex: 1;
      display: flex;
      flex-direction: column;
      overflow: hidden;
    }

    .content-wrapper {
      display: flex;
      max-width: 1540px;
      margin: 0 auto;
      width: 100%;
      padding: 20px var(--page-h-padding);
      flex: 1;
      gap: 40px;
    }

    .map-container {
      width: 40%;
      padding: 80px 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      overflow: hidden;
      flex-shrink: 0;
      position: relative;
    }

    .map-image-container {
      width: 100%;
      max-width: 800px;
      aspect-ratio: 350/280;
      overflow: hidden;
      border-radius: 16px;
      margin-bottom: 15px;
      position: relative;
    }

    .map-image-container img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      display: block;
      transition: opacity 0.4s ease;
    }

    .map-image-container img.loaded {
      opacity: 1;
    }

    .map-image-container .loading-placeholder {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(45deg, #f0f0f0, #e0e0e0);
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 16px;
    }

    .map-image-container .loading-spinner {
      width: 40px;
      height: 40px;
      border: 4px solid rgba(0,0,0,0.1);
      border-top: 4px solid #C0392B;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .map {
      width: 100%;
      max-width: 920px;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.4s ease;
      text-align: center;
      min-height: 350px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      position: absolute;
      top: 0;
      left: 0;
    }

    .map.active {
      opacity: 1;
      visibility: visible;
      position: relative;
      z-index: 10;
    }

    .map h3 {
      color: #C0392B;
      font-size: 20px;
      margin-bottom: 10px;
      font-weight: 700;
    }

    .map p {
      color: #333333;
      font-size: 16px;
      line-height: 1.5;
      max-width: 500px;
    }

    /* ====================================================================== */
    /* MAP LINK WRAPPER - Styling untuk link pembungkus map                   */
    /* ====================================================================== */
    .map-link {
      text-decoration: none;
      color: inherit;
      display: block;
      width: 100%;
      max-width: 920px;
      position: absolute;
      top: 0;
      left: 0;
      cursor: pointer;
    }

    .map-link:has(.map.active) {
      position: relative;
      z-index: 10;
    }

    .map-link .map {
      position: relative;
      top: auto;
      left: auto;
    }

    /* Efek hover pada map yang aktif saat dibungkus link */
    .map-link:hover .map.active .map-image-container img {
      transform: scale(1.03);
      transition: transform 0.35s ease;
    }

    .map-link:hover .map.active h3 {
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    /* ====================================================================== */
    /* CAROUSEL STYLES                                                         */
    /* ====================================================================== */
    .carousel-container {
      width: 60%;
      padding: 100px 0 5px;
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
    }

    .section-title {
      color: #C0392B;
      font-size: 28px;
      text-align: right;
      margin-bottom: 8px;
      font-weight: 700;
      width: 100%;
    }

    .section-description {
      color: #333333;
      font-size: 16px;
      max-width: 850px;
      margin: 0 0 15px auto;
      text-align: right;
      line-height: 1.5;
      width: 100%;
    }

    .map-cards-wrapper {
      position: relative;
      width: 100%;
    }

    .map-cards-container {
      position: relative;
      height: 250px;
      overflow: hidden;
      margin: 0 0 15px auto;
      border-radius: 10px;
      background: #ffffff;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      width: 90%;
    }

    .map-cards {
      display: flex;
      align-items: center;
      height: 100%;
      padding: 0 16px;
      justify-content: space-between;
      overflow-x: hidden;
      will-change: transform;
    }

    .map-card {
      flex: 0 0 calc((100% / 3) - 16px);
      height: 200px;
      position: relative;
      border-radius: 16px;
      overflow: hidden;
      opacity: 0.85;
      transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.12);
      margin: 0 8px;
      cursor: pointer;
      transform: translateZ(0);
      flex-shrink: 0;
      outline: none;
    }

    .map-card:focus {
      outline: 3px solid #ffffff;
      z-index: 20;
    }

    .map-card.active {
      opacity: 1;
      z-index: 10;
      transform: scale(1.08) translateZ(0);
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.18);
    }

    .map-card.hidden {
      display: none;
    }

    .card-shape {
      width: 100%;
      height: 100%;
      border-radius: 10px;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: transform 0.3s ease;
    }

    .card-shape img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.4s ease;
    }

    .card-shape img.loaded {
      opacity: 1;
    }

    .map-card:hover .card-shape img {
      transform: scale(1.05);
    }

    .map-card:hover:not(.active) {
      opacity: 0.95;
      transform: scale(1.02);
      transition: transform 0.3s ease;
    }

    .gradient-overlay {
      position: absolute;
      right: 0;
      top: 0;
      height: 100%;
      width: 60px;
      background: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,255,255,1) 100%);
      pointer-events: none;
      z-index: 5;
    }

    /* ====================================================================== */
    /* CAROUSEL NAVIGATION                                                     */
    /* ====================================================================== */
    .carousel-nav {
      display: flex;
      justify-content: flex-end;
      align-items: center;
      gap: 8px;
      margin-top: 5px;
      visibility: visible;
      opacity: 1;
      z-index: 20;
      width: 100%;
    }

    .arrow {
      background: none;
      border: none;
      color: #C0392B;
      font-size: 16px;
      cursor: pointer;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      flex-shrink: 0;
    }

    .arrow:hover {
      background-color: #ffffff;
      transform: scale(1.15);
      color: #A5392B;
    }

    .arrow:active {
      transform: scale(0.95);
    }

    .arrow:focus {
      outline: 2px solid #ffffff;
      outline-offset: 2px;
    }

    .indicators {
      display: flex;
      gap: 6px;
      padding: 5px 0;
      justify-content: flex-end;
      width: 100%;
      margin-right: 25px;
    }

    .indicator {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background-color: #CCCCCC;
      cursor: pointer;
      transition: all 0.3s ease;
      border: 2px solid #FFFFFF;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
      flex-shrink: 0;
    }

    .indicator:hover {
      transform: scale(1.2);
      cursor: pointer;
    }

    .indicator.active {
      width: 10px;
      height: 10px;
      background-color: #000000;
      transform: scale(1.1);
    }

    /* ====================================================================== */
    /* RESPONSIVE DESIGNS                                                      */
    /* ====================================================================== */
    @media (max-width: 1200px) {
      .content-wrapper {
        flex-direction: column;
        padding: 15px var(--page-h-padding-sm);
        gap: 20px;
      }

      .map-container,
      .carousel-container {
        width: 100%;
        padding: 10px 0 5px;
      }

      .section-description {
        text-align: left;
        margin-left: auto;
        margin-right: 0;
      }

      .section-title {
        text-align: left;
      }

      .map-cards-container {
        width: 100%;
      }

      .carousel-nav {
        justify-content: center;
        margin-right: 0;
      }

      .indicators {
        justify-content: center;
        margin-right: 0;
      }
    }

    @media (max-width: 768px) {
      .map-card {
        flex: 0 0 120px;
        height: 108px;
      }

      .map-card.active {
        flex: 0 0 140px;
      }

      .map-cards-container {
        height: 160px;
        width: 100%;
      }

      .section-title {
        font-size: 20px;
      }

      .container {
        padding: 0 var(--page-h-padding-sm);
      }

      .carousel-container {
        padding: 10px 0 5px;
      }

      .carousel-nav {
        flex-direction: column;
        gap: 8px;
        width: 100%;
      }

      .map {
        min-height: 280px;
      }

      .map-image-container {
        max-width: 100%;
        aspect-ratio: 350/280;
      }
    }

    @media (max-width: 480px) {
      .main-nav ul {
        gap: 20px;
        font-size: 14px;
      }

      .main-nav a {
        padding: 0 8px;
      }

      .section-title {
        font-size: 18px;
      }

      .map-cards-container {
        height: 140px;
      }

      .map-card {
        flex: 0 0 100px;
        height: 90px;
      }

      .map-card.active {
        flex: 0 0 120px;
      }

      .map {
        min-height: 250px;
      }

      .map-image-container {
        max-width: 100%;
        aspect-ratio: 320/250;
      }

      .carousel-container {
        padding: 10px 0 5px;
      }

      .carousel-nav {
        flex-direction: row;
        gap: 6px;
        width: 100%;
      }

      .arrow {
        width: 26px;
        height: 26px;
        font-size: 14px;
      }

      .indicators {
        margin-right: 0;
      }
    }

    /* ====================================================================== */
    /* FOOTER STYLES                                                           */
    /* ====================================================================== */
    .footer {
      background-color: #ffffff;
      padding: 40px 0 20px;
      font-family: 'Poppins', Arial, sans-serif;
      color: #333333;
      border-top: 1px solid #e0e0e0;
      padding-top: 40px;
      margin-top: 50px;
    }
    .footer__container {
      display: flex;
      align-items: flex-start;
      padding: 0 80px;
      max-width: 1440px;
      margin: 0 auto;
      gap: 30px;
    }
    .footer__column { padding: 0 15px; }
    .footer__column--left { flex: 0 0 35%; }
    .footer__column--right { flex: 0 0 65%; }
    .footer__title {
      color: #a31d1d;
      font-size: 20px;
      font-weight: 600;
      margin-bottom: 25px;
      letter-spacing: 0.5px;
      font-family: 'Poppins', sans-serif;
    }
    .footer__column--right .footer__title {
      max-width: 70%;
      margin: 0 0 30px 150px;
      text-align: left;
    }
    .footer__title--faq {
      margin-top: 20px;
      margin-left: 150px;
    }
    .contact__item {
      display: flex;
      align-items: flex-start;
      margin-bottom: 18px;
      gap: 12px;
    }
    .contact__icon {
      width: 24px;
      height: 24px;
      background-color: #a31d1d;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #ffffff;
      font-size: 14px;
      flex-shrink: 0;
    }
    .contact__label { color: #000000; font-weight: 500; font-size: 14px; display: inline; }
    .contact__value { color: #A31D1D; font-weight: 500; font-size: 14px; display: inline; }
    .social__container {
      display: flex;
      justify-content: flex-start;
      align-items: center;
      margin-top: 20px;
      padding: 8px 0;
      gap: 15px;
    }
    .social-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      background-color: #A31D1D;
      border-radius: 50%;
      color: #ffffff;
      text-decoration: none;
      transition: all 0.3s ease;
      flex-shrink: 0;
    }
    .social-btn:hover { transform: scale(1.1); box-shadow: 0 0 10px rgba(0,0,0,0.2); }
    .social-btn-tiktok { background-color: #000000; }
    .social-btn-tiktok:hover { background-color: #333333; }
    .social-btn-instagram { background: linear-gradient(45deg, #405de6, #5851db, #833ab4, #c13584, #e1306c, #fd1d1d); }
    .social-btn-linkedin { background-color: #0077b5; }
    .social-btn-linkedin:hover { background-color: #005885; }
    .nav__links {
      display: flex;
      flex-direction: column;
      gap: 20px;
      margin-bottom: 20px;
      max-width: 70%;
      margin-left: 150px;
      margin-right: auto;
    }
    .nav__link {
      color: #000000;
      text-decoration: none;
      font-size: 13px;
      font-family: 'Poppins', sans-serif;
      transition: padding-left 0.3s;
    }
    .nav__link:hover { color: #A31D1D; padding-left: 5px; }
    .faq__container {
      max-width: 70%;
      margin-left: 150px;
      margin-right: auto;
    }
    .faq__item {
      background: #ffffff;
      border: 1px solid #e0e0e0;
      border-radius: 12px;
      margin-bottom: 12px;
      overflow: hidden;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .faq__question {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 16px;
      color: #A31D1D;
      font-size: 13px;
      font-weight: 500;
      font-family: 'Poppins', sans-serif;
      cursor: pointer;
      list-style: none;
    }
    .faq__question::-webkit-details-marker { display: none; }
    .faq__arrow {
      color: #333333;
      width: 24px;
      height: 24px;
      margin-left: 10px;
      transition: transform 0.3s;
    }
    .faq__answer {
      padding: 0 16px 12px;
      color: #000000;
      font-size: 12px;
      line-height: 1.6;
      font-family: 'Poppins', sans-serif;
    }
    details[open] > .faq__question .faq__arrow { transform: rotate(180deg); }
    details[open] > .faq__question { border-bottom: 1px solid #e0e0e0; }
    .footer__bottom {
      padding: 25px 0 15px;
      text-align: center;
      margin-top: 40px;
      border-top: 1px solid #e0e0e0;
    }
    .copyright {
      color: #666;
      font-size: 14px;
      font-family: 'Poppins', sans-serif;
    }

    @media (max-width: 768px) {
      .footer__container {
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 0 20px;
        gap: 50px;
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
      .footer__title { text-align: center; margin: 0 0 25px 0; width: 100%; }
      .footer__title--faq { margin-top: 40px; }
      .contact__item { justify-content: center; width: 100%; }
      .contact__text { display: flex; flex-direction: column; align-items: center; gap: 5px; }
      .social__container { justify-content: center; }
      .nav__links { align-items: center; width: 100%; gap: 25px; }
      .nav__link { text-align: center; padding: 12px 0; font-size: 16px; border-bottom: 1px solid #e0e0e0; width: 100%; }
      .nav__link:hover { padding-left: 0; }
      .faq__container { text-align: left; width: 100%; }
      .footer__column--left { padding-bottom: 30px; border-bottom: 1px solid #e0e0e0; }
      .footer__bottom { padding: 25px 20px 15px; margin-top: 30px; }
    }
    @media (max-width: 920px) {
      .footer__container { padding: 0 40px; }
    }
    @media (max-width: 480px) {
      .footer__container { padding: 0 20px; }
    }
  </style>
  <link rel="preload" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Poppins:wght@700&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Poppins:wght@700&display=swap"></noscript>
</head>
<body>
  <!-- ====================================================================== -->
  <!-- NAVBAR SECTION                                                          -->
  <!-- ====================================================================== -->
        <?php include '../header.php'; ?>


  <!-- ====================================================================== -->
  <!-- MAIN CONTENT SECTION                                                    -->
  <!-- ====================================================================== -->
  <main class="main-content">
    <section class="map-trend-section" aria-labelledby="section-title">
      <div class="content-wrapper">
        <!-- Left: Interactive Map -->
        <div class="map-container" aria-label="Peta Wilayah Indonesia">

          <!-- ============================================================== -->
          <!-- PERUBAHAN: Setiap div.map sekarang dibungkus <a href="...">    -->
          <!-- Ganti URL di masing-masing href sesuai halaman tujuanmu        -->
          <!-- ============================================================== -->

          <!-- Map 1: SUMATRA -->
          <a href="halaman-sumatra.html" class="map-link" style="text-decoration: none; color: inherit;">
            <div class="map active" id="map-1" role="region" aria-labelledby="map-1-title">
              <div class="map-image-container">
                <img src="assetmaps/assetmap/sumatra/Group 116.png" alt="Peta wilayah Sumatra" loading="lazy">
              </div>
              <h3 id="map-1-title">SUMATRA</h3>
              <p><b>Tanah Harimau Andalas dengan hutan tropis liar, gunung berapi megah, dan tradisi Minang sampai Aceh yang berakar kuat di setiap sudut</b></p>
            </div>
          </a>

          <!-- Map 2: JAWA -->
          <a href="halaman-jawa.html" class="map-link" style="text-decoration: none; color: inherit;">
            <div class="map" id="map-2" role="region" aria-labelledby="map-2-title">
              <div class="map-image-container">
                <img src="assetmaps/assetmap/jawa/Group 117.png" alt="Peta wilayah Jawa" loading="lazy">
              </div>
              <h3 id="map-2-title">JAWA</h3>
              <p><b>Pulau jantung Nusantara yang dipenuhi kota raksasa, warisan kerajaan kuno, sawah bertingkat, dan pusat kebudayaan yang membentuk identitas Indonesia modern</b></p>
            </div>
          </a>

          <!-- Map 3: BALI -->
          <a href="halaman-bali.html" class="map-link" style="text-decoration: none; color: inherit;">
            <div class="map" id="map-3" role="region" aria-labelledby="map-3-title">
              <div class="map-image-container">
                <img src="assetmaps/assetmap/bali/Group 118.png" alt="Peta wilayah Bali" loading="lazy">
              </div>
              <h3 id="map-3-title">BALI</h3>
              <p><b>Surga tropis bertabur pura, seni sakral, pantai dunia kelas internasional, dan kehidupan budaya yang membuat wisatawan terus kembali seperti ritual wajib</b></p>
            </div>
          </a>

          <!-- Map 4: NUSA TENGGARA -->
          <a href="halaman-nusatenggara.html" class="map-link" style="text-decoration: none; color: inherit;">
            <div class="map" id="map-4" role="region" aria-labelledby="map-4-title">
              <div class="map-image-container">
                <img src="assetmaps/assetmap/nusatenggara/Group 122.png" alt="Peta wilayah Nusa Tenggara" loading="lazy">
              </div>
              <h3 id="map-4-title">NUSA TENGGARA</h3>
              <p><b>Rangkaian pulau eksotis nan berbukit kering, rumah komodo purba, lautan sebening kaca, dan kampung adat yang masih berdiri seperti buku sejarah hidup</b></p>
            </div>
          </a>

          <!-- Map 5: MALUKU -->
          <a href="halaman-maluku.html" class="map-link" style="text-decoration: none; color: inherit;">
            <div class="map" id="map-5" role="region" aria-labelledby="map-5-title">
              <div class="map-image-container">
                <img src="assetmaps/assetmap/maluku/Group 120.png" alt="Peta wilayah Maluku" loading="lazy">
              </div>
              <h3 id="map-5-title">MALUKU</h3>
              <p><b>Kepulauan rempah yang dulu diperebutkan dunia, dengan perairan biru jernih, rumah adat berkarakter kuat, dan harmoni musik tradisional dari timur</b></p>
            </div>
          </a>

          <!-- Map 6: PAPUA -->
          <a href="../listcard/list-rumahadt02.php"  style="text-decoration: none; color: inherit;">
            <div class="map" id="map-6" role="region" aria-labelledby="map-6-title">
              <div class="map-image-container">
                <img src="assetmaps/assetmap/papua/Group 115.png" alt="Peta wilayah Papua" loading="lazy">
              </div>
              <h3 id="map-6-title">PAPUA</h3>
              <p><b>Tanah emas, pegunungan raksasa, hutan perawan yang belum pernah tidur, dan ratusan suku dengan identitas budaya yang tetap kokoh melawan modernisasi</b></p>
            </div>
          </a>

          <!-- Map 7: SULAWESI -->
          <a href="halaman-sulawesi.html" class="map-link" style="text-decoration: none; color: inherit;">
            <div class="map" id="map-7" role="region" aria-labelledby="map-7-title">
              <div class="map-image-container">
                <img src="assetmaps/assetmap/sulawesi/Group 121.png" alt="Peta wilayah Sulawesi" loading="lazy">
              </div>
              <h3 id="map-7-title">SULAWESI</h3>
              <p><b>Pulau berlekuk seperti kupu-kupu raksasa dengan laut terdalam dunia, ritual Toraja yang monumental, dan ekosistem unik yang tidak ditemukan di tempat lain</b></p>
            </div>
          </a>

          <!-- Map 8: KALIMANTAN -->
          <a href="halaman-kalimantan.html" class="map-link" style="text-decoration: none; color: inherit;">
            <div class="map" id="map-8" role="region" aria-labelledby="map-8-title">
              <div class="map-image-container">
                <img src="assetmaps/assetmap/kalimantan/Group 119.png" alt="Peta wilayah Kalimantan" loading="lazy">
              </div>
              <h3 id="map-8-title">KALIMANTAN</h3>
              <p><b>Bentang hutan hujan purba Borneo, rumah orangutan, sungai raksasa yang membelah kota-kota sungai, dan budaya Dayak yang hidup berdampingan dengan alam</b></p>
            </div>
          </a>

        </div>

        <!-- Right: Dynamic Carousel -->
        <div class="carousel-container">
          <h2 class="section-title" id="section-title">PETA INDONESIA</h2>
          <p class="section-description"><b>
            Setelah memilih pulau, kamu akan diarahkan ke katalog budaya yang menampilkan pakaian tradisional, rumah adat, tarian, dan makanan khas dari setiap daerah.
          </b></p>

          <div class="map-cards-wrapper">
            <div class="map-cards-container">
              <div class="map-cards" id="cardsContainer" role="tablist" aria-label="Kartu wilayah Indonesia">
                <!-- Card 1: SUMATRA -->
                <div class="map-card active" role="tab" aria-selected="true" aria-controls="map-1" data-index="0" data-target="map-1" tabindex="0">
                  <div class="card-shape">
                    <img src="assetmaps/assetmap/sumatra/sumatra-horizontal.png" alt="Gambar wilayah Sumatra" loading="lazy">
                  </div>
                </div>
                <!-- Card 2: JAWA -->
                <div class="map-card" role="tab" aria-selected="false" aria-controls="map-2" data-index="1" data-target="map-2" tabindex="0">
                  <div class="card-shape">
                    <img src="assetmaps/assetmap/jawa/jawa-horizontal.png" alt="Gambar wilayah Jawa" loading="lazy">
                  </div>
                </div>
                <!-- Card 3: BALI -->
                <div class="map-card" role="tab" aria-selected="false" aria-controls="map-3" data-index="2" data-target="map-3" tabindex="0">
                  <div class="card-shape">
                    <img src="assetmaps/assetmap/bali/bali-horizontal.png" alt="Gambar wilayah Bali" loading="lazy">
                  </div>
                </div>
                <!-- Card 4: NUSA TENGGARA -->
                <div class="map-card" role="tab" aria-selected="false" aria-controls="map-4" data-index="3" data-target="map-4" tabindex="0">
                  <div class="card-shape">
                    <img src="assetmaps/assetmap/nusatenggara/nusatenggra-vertikal.png" alt="Gambar wilayah Nusa Tenggara" loading="lazy">
                  </div>
                </div>
                <!-- Card 5: MALUKU -->
                <div class="map-card" role="tab" aria-selected="false" aria-controls="map-5" data-index="4" data-target="map-5" tabindex="0">
                  <div class="card-shape">
                    <img src="assetmaps/assetmap/maluku/maluku-horizontal.png" alt="Gambar wilayah Maluku" loading="lazy">
                  </div>
                </div>
                <!-- Card 6: PAPUA -->
                <div class="map-card" role="tab" aria-selected="false" aria-controls="map-6" data-index="5" data-target="map-6" tabindex="0">
                  <div class="card-shape">
                    <img src="assetmaps/assetmap/papua/papua-horizontal.png" alt="Gambar wilayah Papua" loading="lazy">
                  </div>
                </div>
                <!-- Card 7: SULAWESI -->
                <div class="map-card" role="tab" aria-selected="false" aria-controls="map-7" data-index="6" data-target="map-7" tabindex="0">
                  <div class="card-shape">
                    <img src="assetmaps/assetmap/sulawesi/sulawesi-horizontal.png" alt="Gambar wilayah Sulawesi" loading="lazy">
                  </div>
                </div>
                <!-- Card 8: KALIMANTAN -->
                <div class="map-card" role="tab" aria-selected="false" aria-controls="map-8" data-index="7" data-target="map-8" tabindex="0">
                  <div class="card-shape">
                    <img src="assetmaps/assetmap/kalimantan/kalimantan-horizontal.png" alt="Gambar wilayah Kalimantan" loading="lazy">
                  </div>
                </div>
              </div>
            </div>
            <div class="gradient-overlay"></div>
          </div>

          <div class="carousel-nav" aria-label="Navigasi Carousel">
            <button class="arrow left" aria-label="Wilayah sebelumnya">◀</button>
            <div class="indicators" id="indicatorsContainer">
              <span class="indicator active" data-index="0" aria-label="Halaman 1 dari 8" aria-current="true"></span>
              <span class="indicator" data-index="1" aria-label="Halaman 2 dari 8"></span>
              <span class="indicator" data-index="2" aria-label="Halaman 3 dari 8"></span>
              <span class="indicator" data-index="3" aria-label="Halaman 4 dari 8"></span>
              <span class="indicator" data-index="4" aria-label="Halaman 5 dari 8"></span>
              <span class="indicator" data-index="5" aria-label="Halaman 6 dari 8"></span>
              <span class="indicator" data-index="6" aria-label="Halaman 7 dari 8"></span>
              <span class="indicator" data-index="7" aria-label="Halaman 8 dari 8"></span>
            </div>
            <button class="arrow right" aria-label="Wilayah berikutnya">▶</button>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php include '../footer.php'; ?>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const cardsContainer = document.getElementById('cardsContainer');
      const indicators = document.querySelectorAll('.indicator');
      const leftArrow = document.querySelector('.arrow.left');
      const rightArrow = document.querySelector('.arrow.right');
      const maps = document.querySelectorAll('.map');

      let currentActiveIndex = 0;
      let isAnimating = false;

       document.querySelectorAll('.map-link').forEach(link => {
        link.addEventListener('click', function(e) {
          const mapDiv = this.querySelector('.map');
          if (mapDiv && mapDiv.classList.contains('active')) {
            // Map aktif diklik → biarkan link berjalan normal
            window.location.href = this.href;
          }
          // Kalau bukan yang aktif, tidak terjadi apa-apa (sudah tersembunyi)
        });
      });

      function updateDots() {
        const activeCard = cardsContainer.querySelector('.map-card:first-child');
        if (activeCard) {
          currentActiveIndex = parseInt(activeCard.dataset.index);
          indicators.forEach((indicator, index) => {
            const isActive = index === currentActiveIndex;
            indicator.classList.toggle('active', isActive);
            indicator.setAttribute('aria-current', isActive ? 'true' : 'false');
          });
        }
      }

      function updateMap() {
        const activeCard = cardsContainer.querySelector('.map-card:first-child');
        if (activeCard) {
          const targetId = activeCard.dataset.target;

          maps.forEach(map => {
            map.classList.remove('active');
            map.setAttribute('aria-hidden', 'true');
          });

          const activeMap = document.getElementById(targetId);
          if (activeMap) {
            activeMap.classList.add('active');
            activeMap.setAttribute('aria-hidden', 'false');
          }
        }
      }

      function updateActiveCard() {
        document.querySelectorAll('.map-card').forEach(card => {
          card.classList.remove('active');
          card.setAttribute('aria-selected', 'false');
        });

        const firstCard = cardsContainer.querySelector('.map-card:first-child');
        if (firstCard) {
          firstCard.classList.add('active');
          firstCard.setAttribute('aria-selected', 'true');
        }
      }

      function handleArrowClick(direction) {
        return new Promise((resolve) => {
          if (isAnimating) {
            resolve();
            return;
          }
          isAnimating = true;

          const cards = cardsContainer.querySelectorAll('.map-card');
          const firstCard = cards[0];
          const lastCard = cards[cards.length - 1];
          const cardWidth = firstCard.offsetWidth + 20;

          const onTransitionEnd = () => {
            cardsContainer.removeEventListener('transitionend', onTransitionEnd);

            cardsContainer.style.transition = 'none';
            cardsContainer.style.transform = 'translateX(0)';

            if (isAnimating) {
              if (direction === 'right') {
                cardsContainer.appendChild(firstCard);
              } else {
                cardsContainer.insertBefore(lastCard, firstCard);
              }

              updateActiveCard();
              updateDots();
              updateMap();
            }

            isAnimating = false;
            resolve();
          };

          cardsContainer.addEventListener('transitionend', onTransitionEnd, { once: false });

          if (direction === 'right') {
            cardsContainer.style.transition = 'transform 0.4s ease';
            cardsContainer.style.transform = `translateX(-${cardWidth}px)`;
          } else {
            cardsContainer.insertBefore(lastCard, firstCard);
            cardsContainer.style.transform = `translateX(-${cardWidth}px)`;

            void cardsContainer.offsetHeight;

            cardsContainer.style.transition = 'transform 0.4s ease';
            cardsContainer.style.transform = 'translateX(0)';
          }

          setTimeout(() => {
            if (isAnimating) {
              cardsContainer.removeEventListener('transitionend', onTransitionEnd);
              onTransitionEnd();
            }
          }, 500);
        });
      }

      async function handleCardClick(e) {
        if (isAnimating) {
          return;
        }

        const clickedCard = e.currentTarget;
        const firstCard = cardsContainer.querySelector('.map-card:first-child');

        if (clickedCard === firstCard) {
          return;
        }

        const cards = cardsContainer.querySelectorAll('.map-card');
        let shiftCount = 0;

        for (let i = 0; i < cards.length; i++) {
          if (cards[i] === clickedCard) {
            shiftCount = i;
            break;
          }
        }

        for (let i = 0; i < shiftCount; i++) {
          await handleArrowClick('right');
        }
      }

      document.querySelectorAll('.map-card').forEach(card => {
        card.addEventListener('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          handleCardClick(e);
        });

        card.addEventListener('keydown', function(e) {
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            e.stopPropagation();
            handleCardClick({ currentTarget: this });
          }
        });
      });

      leftArrow.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        handleArrowClick('left');
      });

      rightArrow.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        handleArrowClick('right');
      });

      document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') {
          e.preventDefault();
          handleArrowClick('left');
        } else if (e.key === 'ArrowRight') {
          e.preventDefault();
          handleArrowClick('right');
        }
      });

      const cardObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting && entry.intersectionRatio === 1) {
            entry.target.classList.add('fully-visible');
            entry.target.style.opacity = '1';
          } else {
            entry.target.classList.remove('fully-visible');

            const ratio = entry.intersectionRatio;
            if (ratio < 0.3) {
              entry.target.style.opacity = '0.3';
            } else if (ratio < 0.6) {
              entry.target.style.opacity = '0.5';
            } else if (ratio < 1) {
              entry.target.style.opacity = '0.7';
            }
          }
        });
      }, {
        threshold: 1.0
      });

      document.querySelectorAll('.map-card').forEach(card => {
        cardObserver.observe(card);
      });

      updateDots();
      updateMap();
    });
  </script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const navToggle = document.getElementById('nav-toggle');
      const navLinks = document.querySelectorAll('.main-nav a');

      navLinks.forEach(link => {
        link.addEventListener('click', () => {
          if (window.innerWidth <= 680) {
            navToggle.checked = false;
          }
        });
      });

      document.addEventListener('click', function(e) {
        if (!e.target.closest('.lang-menu')) {
          document.getElementById('lang-toggle').checked = false;
          document.getElementById('lang-toggle-mobile').checked = false;
        }
      });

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
    });
  </script>
</body>
</html>