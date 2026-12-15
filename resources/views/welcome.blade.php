<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laboratorios Labet</title>

    <link rel="icon" href="https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/07/cropped-favicon-32x32.png" sizes="32x32">
    <link rel="icon" href="https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/07/cropped-favicon-192x192.png" sizes="192x192">
    <link rel="apple-touch-icon" href="https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/07/cropped-favicon-180x180.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;500;600;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --theme-palette-color-1: #03A450;
            --theme-palette-color-2: #06c764;
            --theme-palette-color-3: #395155;
            --theme-palette-color-4: #17383e;
            --theme-palette-color-5: #8c8c8c;
            --theme-palette-color-6: #F4F4F5;
            --theme-palette-color-7: #FBFBFB;
            --theme-palette-color-8: #ffffff;
            --theme-dropdown-bg: #10292e;
            --theme-input-bg: #f5f7f7;
            --theme-transition: all 0.12s cubic-bezier(0.455, 0.03, 0.515, 0.955);
            --container-width: min(100%, 90vw);
            --container-max: 1290px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body {
            font-family: 'Aceh', 'Lato', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: var(--theme-palette-color-3);
            background-color: var(--theme-palette-color-8);
            line-height: 1.6;
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
            transition: var(--theme-transition);
        }

        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        ul {
            list-style: none;
        }

        .ct-container {
            width: var(--container-width);
            max-width: var(--container-max);
            margin-inline: auto;
        }

        /* ================= TOP BAR ================= */
        .top-bar {
            background-color: var(--theme-palette-color-1);
            color: var(--theme-palette-color-8);
            min-height: 50px;
            font-size: 15px;
            display: flex;
            align-items: center;
        }

        .top-bar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-block: 8px;
        }

        .top-bar-info {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 18px;
        }

        .top-bar-info .brand-tag {
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .top-bar-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .top-bar-item a:hover {
            opacity: 0.85;
        }

        .social-circles {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .social-circle {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background-color: var(--theme-palette-color-8);
            color: var(--theme-palette-color-1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: var(--theme-transition);
        }

        .social-circle:hover {
            transform: translateY(-2px);
            background-color: var(--theme-palette-color-6);
        }

        /* ================= MAIN HEADER ================= */
        .main-header {
            background-color: var(--theme-palette-color-8);
            min-height: 80px;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 2px 10px rgba(23, 56, 62, 0.06);
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 80px;
            gap: 20px;
        }

        .header-logo img {
            height: 46px;
            width: auto;
        }

        .main-nav {
            display: flex;
            align-items: center;
            gap: 26px;
        }

        .nav-item {
            position: relative;
        }

        .nav-link {
            font-size: 16px;
            font-weight: 600;
            color: var(--theme-palette-color-5);
            padding: 12px 2px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .nav-link.active,
        .nav-link:hover,
        .nav-item:hover > .nav-link {
            color: var(--theme-palette-color-2);
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 270px;
            background-color: var(--theme-dropdown-bg);
            border-radius: 4px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.22);
            opacity: 0;
            visibility: hidden;
            transform: translateY(8px);
            transition: all 0.18s ease;
            z-index: 60;
            overflow: hidden;
        }

        .nav-item:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-menu a {
            display: block;
            padding: 13px 19.5px;
            font-size: 15px;
            font-weight: 500;
            color: var(--theme-palette-color-8);
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .dropdown-menu a:last-child {
            border-bottom: none;
        }

        .dropdown-menu a:hover {
            background-color: var(--theme-palette-color-1);
            color: var(--theme-palette-color-8);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .btn-cta-header {
            background-color: var(--theme-palette-color-1);
            color: var(--theme-palette-color-8);
            font-weight: 700;
            font-size: 15px;
            padding: 8px 20px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: var(--theme-transition);
        }

        .btn-cta-header:hover {
            background-color: var(--theme-palette-color-2);
        }

        .search-btn,
        .mobile-menu-btn {
            background: transparent;
            border: none;
            color: var(--theme-palette-color-3);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px;
            transition: var(--theme-transition);
        }

        .search-btn:hover,
        .mobile-menu-btn:hover {
            color: var(--theme-palette-color-1);
        }

        .mobile-menu-btn {
            display: none;
        }

        /* ================= SEARCH OVERLAY ================= */
        .search-overlay {
            position: fixed;
            inset: 0;
            background: rgba(16, 41, 46, 0.92);
            z-index: 100;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .search-overlay.open {
            display: flex;
        }

        .search-box {
            width: 100%;
            max-width: 600px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 16px 56px 16px 20px;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: var(--theme-palette-color-3);
        }

        .search-box button[type="submit"] {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--theme-palette-color-1);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 8px 12px;
            cursor: pointer;
        }

        .search-close {
            position: absolute;
            top: 24px;
            right: 28px;
            background: transparent;
            border: none;
            color: #fff;
            font-size: 32px;
            cursor: pointer;
        }

        /* ================= HERO SLIDER ================= */
        .hero-slider {
            position: relative;
            width: 100%;
            overflow: hidden;
            background: var(--theme-palette-color-6);
        }

        .hero-track {
            display: flex;
            transition: transform 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .hero-slide {
            min-width: 100%;
            flex-shrink: 0;
        }

        .hero-slide img {
            width: 100%;
            height: auto;
            max-height: 520px;
            object-fit: cover;
        }

        .slider-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: none;
            background: rgba(255, 255, 255, 0.85);
            color: var(--theme-palette-color-1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.14);
            transition: var(--theme-transition);
        }

        .slider-arrow:hover {
            background: var(--theme-palette-color-1);
            color: #fff;
        }

        .slider-arrow.prev {
            left: 20px;
        }

        .slider-arrow.next {
            right: 20px;
        }

        .hero-dots {
            position: absolute;
            bottom: 14px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 8px;
            z-index: 10;
        }

        .hero-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            border: none;
            background: rgba(255, 255, 255, 0.55);
            cursor: pointer;
            transition: var(--theme-transition);
        }

        .hero-dot.active {
            background: var(--theme-palette-color-1);
            transform: scale(1.2);
        }

        /* ================= SECTION HEADINGS ================= */
        .section-block {
            padding-block: 56px;
        }

        .section-title {
            font-size: 40px;
            font-weight: 700;
            color: var(--theme-palette-color-1);
            line-height: 1.2;
        }

        .section-title.centered {
            text-align: center;
            margin-bottom: 36px;
        }

        .section-header-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 32px;
        }

        .ver-mas-link {
            font-size: 16px;
            font-weight: 700;
            color: var(--theme-palette-color-3);
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        .ver-mas-link:hover {
            color: var(--theme-palette-color-1);
        }

        /* ================= SPECIES CAROUSEL (FOOGALLERY STYLE) ================= */
        .species-carousel-wrap {
            position: relative;
            padding-inline: 48px;
        }

        .species-viewport {
            overflow: hidden;
        }

        .species-track {
            display: flex;
            transition: transform 650ms cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .species-item {
            flex: 0 0 20%;
            display: flex;
            justify-content: center;
            padding: 8px;
        }

        .species-card {
            width: 160px;
            height: 160px;
            display: block;
            position: relative;
            background-size: contain;
            background-position: center;
            background-repeat: no-repeat;
        }

        .species-card img {
            width: 160px;
            height: 160px;
            object-fit: contain;
            transition: opacity 0.25s ease, transform 0.25s ease;
        }

        .species-card:hover img {
            opacity: 0;
        }

        .species-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid #e2e8e6;
            background: #fff;
            color: var(--theme-palette-color-1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--theme-transition);
            z-index: 5;
        }

        .species-arrow:hover {
            background: var(--theme-palette-color-1);
            color: #fff;
            border-color: var(--theme-palette-color-1);
        }

        .species-arrow.prev {
            left: 0;
        }

        .species-arrow.next {
            right: 0;
        }

        /* ================= PRODUCTS GRID ================= */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 30px;
        }

        .product-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            background: #fff;
        }

        .product-thumb {
            width: 100%;
            aspect-ratio: 1 / 1;
            overflow: hidden;
            margin-bottom: 18px;
            background: #fff;
        }

        .product-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        @media (hover: hover) {
            .product-card:hover .product-thumb img {
                transform: scale(1.2);
            }
        }

        .product-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--theme-palette-color-1);
            margin-bottom: 6px;
        }

        .product-category {
            font-size: 16px;
            font-weight: 500;
            color: var(--theme-palette-color-3);
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .product-price {
            font-size: 18px;
            font-weight: 700;
            color: var(--theme-palette-color-1);
            margin-bottom: 16px;
            min-height: 28px;
        }

        .btn-product {
            background-color: var(--theme-palette-color-1);
            color: var(--theme-palette-color-8);
            font-size: 15px;
            font-weight: 700;
            padding: 12px 28px;
            border-radius: 0;
            display: inline-block;
            transition: var(--theme-transition);
        }

        .btn-product:hover {
            background-color: var(--theme-palette-color-2);
        }

        /* ================= VADEMECUM BANNER ================= */
        .catalog-banner-section {
            padding-block: 24px 56px;
        }

        .catalog-banner-link {
            display: block;
            overflow: hidden;
            border-radius: 8px;
        }

        .catalog-banner-link img {
            width: 100%;
            transition: transform 0.35s ease;
        }

        .catalog-banner-link:hover img {
            transform: scale(1.015);
        }

        .banner-mobile {
            display: none;
        }

        /* ================= NEWSLETTER CARD ================= */
        .newsletter-wrapper {
            position: relative;
            z-index: 3;
            margin-bottom: -85px;
        }

        .newsletter-card {
            background-color: var(--theme-palette-color-8);
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0px 0px 20px -10px rgb(23, 56, 62);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
        }

        .newsletter-left {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .newsletter-left img {
            width: 83px;
            height: 71px;
            flex-shrink: 0;
            object-fit: contain;
        }

        .newsletter-left h3 {
            font-size: 30px;
            font-weight: 400;
            color: var(--theme-palette-color-1);
            line-height: 1.25;
        }

        .newsletter-form {
            display: flex;
            align-items: center;
            flex: 1;
            max-width: 480px;
        }

        .newsletter-form input[type="email"] {
            flex: 1;
            height: 45px;
            padding: 0 15px;
            border: none;
            background-color: var(--theme-input-bg);
            color: var(--theme-palette-color-3);
            font-size: 15px;
            outline: none;
            border-radius: 0;
        }

        .newsletter-form button {
            height: 45px;
            padding: 5px 35px;
            border: none;
            background-color: var(--theme-palette-color-1);
            color: var(--theme-palette-color-8);
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            border-radius: 0;
            transition: var(--theme-transition);
        }

        .newsletter-form button:hover {
            background-color: var(--theme-palette-color-2);
        }

        .newsletter-msg {
            font-size: 13px;
            margin-top: 8px;
            color: var(--theme-palette-color-1);
            display: none;
        }

        /* ================= FOOTER ================= */
        .site-footer {
            background-color: var(--theme-palette-color-4);
            background-image: url("https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/2811_8.jpg");
            background-size: cover;
            background-position: center;
            color: var(--theme-palette-color-8);
            padding-top: 135px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.7fr 0.9fr 0.9fr 1.75fr;
            gap: 40px;
            padding-bottom: 40px;
        }

        .footer-logo {
            width: 200px;
            height: auto;
            margin-bottom: 20px;
        }

        .footer-about p {
            font-size: 15px;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.9);
        }

        .footer-col h6 {
            font-size: 20px;
            font-weight: 700;
            color: var(--theme-palette-color-8);
            margin-bottom: 18px;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.88);
        }

        .footer-links a:hover {
            color: var(--theme-palette-color-2);
        }

        .footer-contact-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 16px;
            font-size: 15px;
            color: rgba(255, 255, 255, 0.92);
        }

        .footer-contact-list img {
            width: 20px;
            height: 20px;
            object-fit: contain;
            margin-top: 3px;
            flex-shrink: 0;
        }

        .footer-social-row {
            padding-block: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            display: flex;
            justify-content: center;
        }

        .footer-bottom {
            padding-block: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            text-align: center;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.85);
        }

        /* ================= WHATSAPP FLOATING BUTTON (JOINCHAT) ================= */
        .joinchat-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: #25d366;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: rgba(7, 94, 84, 0.24) 1px 6px 24px 0px;
            z-index: 90;
            transition: transform 0.2s ease;
        }

        .joinchat-btn:hover {
            transform: scale(1.07);
        }

        .joinchat-badge {
            position: absolute;
            top: -3px;
            right: -3px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #ff2b2b;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ================= MOBILE DRAWER ================= */
        .mobile-drawer {
            position: fixed;
            inset: 0;
            background: rgba(16, 41, 46, 0.96);
            color: #fff;
            z-index: 120;
            display: none;
            flex-direction: column;
            padding: 28px;
            overflow-y: auto;
        }

        .mobile-drawer.open {
            display: flex;
        }

        .mobile-drawer-close {
            align-self: flex-end;
            background: transparent;
            border: none;
            color: #fff;
            font-size: 32px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .mobile-drawer a {
            display: block;
            padding: 12px 0;
            font-size: 18px;
            font-weight: 600;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 1024px) {
            .main-nav,
            .btn-cta-header {
                display: none;
            }

            .mobile-menu-btn {
                display: inline-flex;
            }

            .species-item {
                flex: 0 0 33.3333%;
            }

            .footer-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .newsletter-card {
                flex-direction: column;
                align-items: stretch;
            }

            .newsletter-form {
                max-width: 100%;
            }
        }

        @media (max-width: 768px) {
            .top-bar-inner {
                justify-content: center;
                text-align: center;
            }

            .top-bar .social-circles {
                display: none;
            }

            .section-title {
                font-size: 28px;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .species-item {
                flex: 0 0 50%;
            }

            .banner-desktop {
                display: none;
            }

            .banner-mobile {
                display: block;
            }

            .newsletter-left {
                flex-direction: column;
                text-align: center;
            }

            .newsletter-left h3 {
                font-size: 22px;
            }

            .newsletter-form {
                flex-direction: column;
                gap: 10px;
            }

            .newsletter-form input[type="email"],
            .newsletter-form button {
                width: 100%;
            }

            .footer-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- TOP BAR -->
    <div class="top-bar">
        <div class="ct-container top-bar-inner">
            <div class="top-bar-info">
                <span class="brand-tag">LABET SAC</span>
                <span class="top-bar-item">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    <a href="https://wa.me/51922639908" target="_blank" rel="noopener">+51 922 639 908</a>
                    <span>/</span>
                    <a href="https://wa.me/51969008834" target="_blank" rel="noopener">+51 969 008 834</a>
                </span>
                <span class="top-bar-item">
                    <svg width="14" height="10" viewBox="0 0 16 12" fill="currentColor" aria-hidden="true">
                        <path d="M14.5 0h-13C.673 0 0 .673 0 1.5v9c0 .827.673 1.5 1.5 1.5h13c.827 0 1.5-.673 1.5-1.5v-9c0-.827-.673-1.5-1.5-1.5zm0 1.5l-6.5 4.25L1.5 1.5h13zm-13 9V3.25l6.5 4.25 6.5-4.25V10.5h-13z"/>
                    </svg>
                    <a href="mailto:ventas@laboratorioslabet.com.pe">ventas@laboratorioslabet.com.pe</a>
                </span>
            </div>

            <div class="social-circles">
                <a class="social-circle" href="https://www.facebook.com/lab.labet" target="_blank" rel="noopener" aria-label="Facebook">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M22.675 0H1.325C.593 0 0 .593 0 1.325v21.351C0 23.407.593 24 1.325 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.593 1.323-1.325V1.325C24 .593 23.407 0 22.675 0z"/></svg>
                </a>
                <a class="social-circle" href="https://www.instagram.com/labetlaboratorios/" target="_blank" rel="noopener" aria-label="Instagram">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                </a>
                <a class="social-circle" href="https://www.tiktok.com/@laboratorioslabetsac" target="_blank" rel="noopener" aria-label="TikTok">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 00-.79-.05A6.34 6.34 0 003.15 15.2 6.34 6.34 0 009.49 21.54a6.34 6.34 0 006.34-6.34V8.73a8.19 8.19 0 004.76 1.52v-3.4a4.85 4.85 0 01-1-.16z"/></svg>
                </a>
                <a class="social-circle" href="https://www.linkedin.com/company/laboratorios-labet/" target="_blank" rel="noopener" aria-label="LinkedIn">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                </a>
            </div>
        </div>
    </div>

    <!-- MAIN HEADER -->
    <header class="main-header">
        <div class="ct-container header-inner">
            <a href="/" class="header-logo">
                <img src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/logo_200.png" alt="Laboratorio Labet">
            </a>

            <nav class="main-nav" aria-label="Menú principal">
                <div class="nav-item">
                    <a href="/" class="nav-link active">INICIO</a>
                </div>
                <div class="nav-item">
                    <a href="https://www.laboratorioslabet.com.pe/nosotros/" class="nav-link">NOSOTROS</a>
                </div>
                <div class="nav-item">
                    <a href="https://www.laboratorioslabet.com.pe/productos/" class="nav-link">
                        PRODUCTOS
                        <svg width="10" height="10" viewBox="0 0 10 6" fill="none"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <div class="dropdown-menu">
                        <a href="https://www.laboratorioslabet.com.pe/c/antimicrobianos/">Antimicrobianos</a>
                        <a href="https://www.laboratorioslabet.com.pe/c/antiparasitarios-internos/">Antiparasitarios Internos</a>
                        <a href="https://www.laboratorioslabet.com.pe/c/antiparasitarios-externos/">Antiparasitarios Externos</a>
                        <a href="https://www.laboratorioslabet.com.pe/c/antiparasitarios-internos-y-externos/">Antiparasitarios Internos y Externos</a>
                        <a href="https://www.laboratorioslabet.com.pe/c/reconstituyentes-nutricionales/">Reconstituyentes Nutricionales</a>
                        <a href="https://www.laboratorioslabet.com.pe/c/antiinflamatorios-y-analgesicos/">Antiinflamatorios y Analgésicos</a>
                        <a href="https://www.laboratorioslabet.com.pe/c/suplementos-nutricionales/">Suplementos Nutricionales</a>
                        <a href="https://www.laboratorioslabet.com.pe/c/otros/">Otros</a>
                    </div>
                </div>
                <div class="nav-item">
                    <a href="https://www.laboratorioslabet.com.pe/maquila/" class="nav-link">
                        SERVICIOS
                        <svg width="10" height="10" viewBox="0 0 10 6" fill="none"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <div class="dropdown-menu">
                        <a href="https://www.laboratorioslabet.com.pe/maquila/">Maquila</a>
                    </div>
                </div>
                <div class="nav-item">
                    <a href="https://www.laboratorioslabet.com.pe/terminos-y-condiciones/" class="nav-link">TÉRMINOS Y CONDICIONES</a>
                </div>
            </nav>

            <div class="header-actions">
                <a href="https://www.laboratorioslabet.com.pe/contacto/" class="btn-cta-header">¡CONTÁCTANOS!</a>
                <button type="button" class="search-btn" id="openSearchBtn" aria-label="Buscar">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                </button>
                <button type="button" class="mobile-menu-btn" id="openMobileMenuBtn" aria-label="Abrir menú">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                </button>
            </div>
        </div>
    </header>

    <!-- SEARCH OVERLAY -->
    <div class="search-overlay" id="searchOverlay">
        <button type="button" class="search-close" id="closeSearchBtn" aria-label="Cerrar búsqueda">&times;</button>
        <form class="search-box" action="https://www.laboratorioslabet.com.pe/" method="get">
            <input type="search" name="s" placeholder="Buscar productos...">
            <button type="submit">Buscar</button>
        </form>
    </div>

    <!-- MOBILE DRAWER -->
    <div class="mobile-drawer" id="mobileDrawer">
        <button type="button" class="mobile-drawer-close" id="closeMobileMenuBtn" aria-label="Cerrar menú">&times;</button>
        <a href="/">INICIO</a>
        <a href="https://www.laboratorioslabet.com.pe/nosotros/">NOSOTROS</a>
        <a href="https://www.laboratorioslabet.com.pe/productos/">PRODUCTOS</a>
        <a href="https://www.laboratorioslabet.com.pe/maquila/">SERVICIOS — Maquila</a>
        <a href="https://www.laboratorioslabet.com.pe/terminos-y-condiciones/">TÉRMINOS Y CONDICIONES</a>
        <a href="https://www.laboratorioslabet.com.pe/contacto/">¡CONTÁCTANOS!</a>
    </div>

    <!-- SECCIÓN 1: HERO SLIDER -->
    <section class="hero-slider" aria-label="Banners principales">
        <div class="hero-track" id="heroTrack">
            <div class="hero-slide">
                <img src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/08/BANNER-PRESENTACION-1024x373-WEB-1536x560.jpg" alt="Laboratorios Labet Presentación">
            </div>
            <div class="hero-slide">
                <img src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/08/BANNER-NUESTRA-PRESENCIA-1024X373-ALTA-2.0-1536x560.jpg" alt="Nuestra Presencia">
            </div>
            <div class="hero-slide">
                <img src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/08/BANNER-PORTADA-FACEBOOK-2-1024X373-ALTA-2.0-1-1536x560.jpg" alt="Laboratorios Labet Portada">
            </div>
            <div class="hero-slide">
                <img src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/08/BANNER-PORTADA-FACEBOOK-1024X373-ALTA-2-1536x560.jpg" alt="Productos Veterinarios Labet">
            </div>
            <div class="hero-slide">
                <img src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/08/BANNER-FAMILIA-FLURALB-PERRO-1024X373-ALTA-1-1536x560.jpg" alt="Familia Fluralb Perro">
            </div>
            <div class="hero-slide">
                <img src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/08/BANNER-FAMILIA-FLURALB-CAT-1024X373-ALTA-1-1536x560.jpg" alt="Familia Fluralb Gato">
            </div>
        </div>

        <button type="button" class="slider-arrow prev" id="heroPrev" aria-label="Anterior">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
        </button>
        <button type="button" class="slider-arrow next" id="heroNext" aria-label="Siguiente">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
        </button>
        <div class="hero-dots" id="heroDots"></div>
    </section>

    <!-- SECCIÓN 2: PRODUCTOS POR ESPECIE -->
    <section class="section-block">
        <div class="ct-container">
            <h2 class="section-title centered">PRODUCTOS POR ESPECIE</h2>

            <div class="species-carousel-wrap">
                <button type="button" class="species-arrow prev" id="speciesPrev" aria-label="Especies anteriores">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
                </button>

                <div class="species-viewport">
                    <div class="species-track" id="speciesTrack">
                        @php
                            $species = [
                                ['name' => 'Equinos', 'url' => 'https://www.laboratorioslabet.com.pe/e/especie-equinos/', 'base' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-06/2144803198.png', 'hover' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-19.png'],
                                ['name' => 'Gallos', 'url' => 'https://www.laboratorioslabet.com.pe/e/especie-gallos/', 'base' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-04/1502417503.png', 'hover' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-17.png'],
                                ['name' => 'Pavos', 'url' => 'https://www.laboratorioslabet.com.pe/e/especie-pavos/', 'base' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-03/3303669044.png', 'hover' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-16.png'],
                                ['name' => 'Porcinos', 'url' => 'https://www.laboratorioslabet.com.pe/e/especie-porcinos/', 'base' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-05/3315641629.png', 'hover' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-18.png'],
                                ['name' => 'Caninos', 'url' => 'https://www.laboratorioslabet.com.pe/e/especie-caninos/', 'base' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-11/1703224495.png', 'hover' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-24.png'],
                                ['name' => 'Gallinas', 'url' => 'https://www.laboratorioslabet.com.pe/e/especie-gallinas/', 'base' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-02/1808847229.png', 'hover' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-15.png'],
                                ['name' => 'Caprinos', 'url' => 'https://www.laboratorioslabet.com.pe/e/especie-caprinos/', 'base' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-08/2208966125.png', 'hover' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-21.png'],
                                ['name' => 'Camélidos', 'url' => 'https://www.laboratorioslabet.com.pe/e/especie-camelidos/', 'base' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-09/2041494713.png', 'hover' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-22.png'],
                                ['name' => 'Ovinos', 'url' => 'https://www.laboratorioslabet.com.pe/e/especie-ovinos/', 'base' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-10/3862648227.png', 'hover' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-23.png'],
                                ['name' => 'Bovinos', 'url' => 'https://www.laboratorioslabet.com.pe/e/especie-bovinos/', 'base' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-07/3442200883.png', 'hover' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-20.png'],
                                ['name' => 'Cuyes', 'url' => 'https://www.laboratorioslabet.com.pe/e/especie-cuyes/', 'base' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-14/927788612.png', 'hover' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-27.png'],
                                ['name' => 'Conejos', 'url' => 'https://www.laboratorioslabet.com.pe/e/especie-conejos/', 'base' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-13/2854748463.png', 'hover' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-26.png'],
                                ['name' => 'Felinos', 'url' => 'https://www.laboratorioslabet.com.pe/e/especie-felinos/', 'base' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-12/906346093.png', 'hover' => 'https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/ICONO-25.png'],
                            ];
                        @endphp

                        @foreach ($species as $sp)
                            <div class="species-item">
                                <a href="{{ $sp['url'] }}" class="species-card" style="background-image: url('{{ $sp['hover'] }}');" title="{{ $sp['name'] }}">
                                    <img src="{{ $sp['base'] }}" alt="{{ $sp['name'] }}">
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>

                <button type="button" class="species-arrow next" id="speciesNext" aria-label="Especies siguientes">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
                </button>
            </div>
        </div>
    </section>

    <!-- SECCIÓN 3: NUEVOS PRODUCTOS -->
    <section class="section-block">
        <div class="ct-container">
            <div class="section-header-row">
                <h2 class="section-title">NUEVOS PRODUCTOS</h2>
                <a href="https://www.laboratorioslabet.com.pe/productos/" class="ver-mas-link">VER MÁS</a>
            </div>

            <div class="products-grid">
                <article class="product-card">
                    <a href="https://www.laboratorioslabet.com.pe/p/triamilab/" class="product-thumb">
                        <img src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2025/03/triamilab-400x400.jpg" alt="TRIAMILAB">
                    </a>
                    <h3 class="product-title"><a href="https://www.laboratorioslabet.com.pe/p/triamilab/">TRIAMILAB</a></h3>
                    <p class="product-category">ANTIINFLAMATORIOS Y ANALGÉSICOS</p>
                    <p class="product-price"></p>
                    <a href="https://www.laboratorioslabet.com.pe/p/triamilab/" class="btn-product">Leer más</a>
                </article>

                <article class="product-card">
                    <a href="https://www.laboratorioslabet.com.pe/p/doxilab-la-20/" class="product-thumb">
                        <img src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2025/03/Doxilab-L.A.-20-400x400.jpg" alt="DOXILAB LA 20%">
                    </a>
                    <h3 class="product-title"><a href="https://www.laboratorioslabet.com.pe/p/doxilab-la-20/">DOXILAB LA 20%</a></h3>
                    <p class="product-category">ANTIMICROBIANOS</p>
                    <p class="product-price">S/ 8.35 - S/ 87.74</p>
                    <a href="https://www.laboratorioslabet.com.pe/p/doxilab-la-20/" class="btn-product">Seleccionar opciones</a>
                </article>

                <article class="product-card">
                    <a href="https://www.laboratorioslabet.com.pe/p/doxilab-la-10/" class="product-thumb">
                        <img src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2025/03/Doxilab-L.A.-10-400x400.jpg" alt="DOXILAB LA 10%">
                    </a>
                    <h3 class="product-title"><a href="https://www.laboratorioslabet.com.pe/p/doxilab-la-10/">DOXILAB LA 10%</a></h3>
                    <p class="product-category">ANTIMICROBIANOS</p>
                    <p class="product-price">S/ 5.89 - S/ 55.64</p>
                    <a href="https://www.laboratorioslabet.com.pe/p/doxilab-la-10/" class="btn-product">Seleccionar opciones</a>
                </article>
            </div>
        </div>
    </section>

    <!-- SECCIÓN 4: PRODUCTOS MÁS VENDIDOS -->
    <section class="section-block">
        <div class="ct-container">
            <div class="section-header-row">
                <h2 class="section-title">PRODUCTOS MÁS VENDIDOS</h2>
                <a href="https://www.laboratorioslabet.com.pe/productos/" class="ver-mas-link">VER MÁS</a>
            </div>

            <div class="products-grid">
                <article class="product-card">
                    <a href="https://www.laboratorioslabet.com.pe/p/clozalben-20/" class="product-thumb">
                        <img src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2025/03/CLOZALBEN-20-400x400.jpg" alt="CLOZALBEN 20%">
                    </a>
                    <h3 class="product-title"><a href="https://www.laboratorioslabet.com.pe/p/clozalben-20/">CLOZALBEN 20%</a></h3>
                    <p class="product-category">ANTIPARASITARIOS INTERNOS</p>
                    <p class="product-price">S/ 30.55 - S/ 381.95</p>
                    <a href="https://www.laboratorioslabet.com.pe/p/clozalben-20/" class="btn-product">Seleccionar opciones</a>
                </article>

                <article class="product-card">
                    <a href="https://www.laboratorioslabet.com.pe/p/aminolab-premium/" class="product-thumb">
                        <img src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2025/03/AMINOLAB-PREMIUM-400x400.jpg" alt="AMINOLAB PREMIUM">
                    </a>
                    <h3 class="product-title"><a href="https://www.laboratorioslabet.com.pe/p/aminolab-premium/">AMINOLAB PREMIUM</a></h3>
                    <p class="product-category">SUPLEMENTOS NUTRICIONALES</p>
                    <p class="product-price">S/ 19.45 - S/ 133.34</p>
                    <a href="https://www.laboratorioslabet.com.pe/p/aminolab-premium/" class="btn-product">Seleccionar opciones</a>
                </article>

                <article class="product-card">
                    <a href="https://www.laboratorioslabet.com.pe/p/fasiovet-plus-22/" class="product-thumb">
                        <img src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2025/03/FASIOVET-PLUS-22-400x400.jpg" alt="FASIOVET PLUS 22%">
                    </a>
                    <h3 class="product-title"><a href="https://www.laboratorioslabet.com.pe/p/fasiovet-plus-22/">FASIOVET PLUS 22%</a></h3>
                    <p class="product-category">ANTIPARASITARIOS INTERNOS</p>
                    <p class="product-price">S/ 4.50 - S/ 105.51</p>
                    <a href="https://www.laboratorioslabet.com.pe/p/fasiovet-plus-22/" class="btn-product">Seleccionar opciones</a>
                </article>
            </div>
        </div>
    </section>

    <!-- SECCIÓN 5: BANNER CATÁLOGOS DIGITALES / VADEMÉCUMS -->
    <section class="catalog-banner-section">
        <div class="ct-container">
            <a href="https://www.laboratorioslabet.com.pe/catalogos-digitales/" class="catalog-banner-link">
                <img class="banner-desktop" src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2026/03/BANNER-WEB-VADEMECUMS-2048-x-480-1.jpg" alt="Catálogos Digitales y Vademécums">
                <img class="banner-mobile" src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/baner-catalogo-mobile.jpg" alt="Catálogos Digitales y Vademécums">
            </a>
        </div>
    </section>

    <!-- SECCIÓN 6: TARJETA FLOTANTE NEWSLETTER -->
    <div class="newsletter-wrapper">
        <div class="ct-container">
            <div class="newsletter-card">
                <div class="newsletter-left">
                    <img src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/12/31_1.png" alt="Suscríbete">
                    <h3><strong>Suscríbete</strong> ahora para obtener<br>últimas actualizaciones</h3>
                </div>

                <div>
                    <form class="newsletter-form" id="newsletterForm">
                        <input type="email" name="email" placeholder="E-mail*" required>
                        <button type="submit">SUSCRIBETE</button>
                    </form>
                    <p class="newsletter-msg" id="newsletterMsg">¡Gracias por suscribirte a Laboratorios Labet!</p>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="ct-container">
            <div class="footer-grid">
                <div class="footer-about">
                    <img class="footer-logo" src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/2811_10.png" alt="Laboratorios Labet">
                    <p>
                        Laboratorio Químico Veterinario LABET S.A.C, es una empresa de capitales peruanos, especializada en producción y comercialización de productos veterinarios. Este año cumplimos 15 años de presencia exitosa en el mercado nacional, con importantes proyecciones comerciales a los mercados de América Latina.
                    </p>
                </div>

                <div class="footer-col">
                    <h6>Categorías</h6>
                    <ul class="footer-links">
                        <li><a href="https://www.laboratorioslabet.com.pe/c/antimicrobianos/">Antimicrobianos</a></li>
                        <li><a href="https://www.laboratorioslabet.com.pe/c/antiparasitarios-internos/">Antiparasitarios Internos</a></li>
                        <li><a href="https://www.laboratorioslabet.com.pe/c/antiparasitarios-externos/">Antiparasitarios Externos</a></li>
                        <li><a href="https://www.laboratorioslabet.com.pe/c/antiparasitarios-internos-y-externos/">Antiparasitarios Internos y Externos</a></li>
                        <li><a href="https://www.laboratorioslabet.com.pe/c/reconstituyentes-nutricionales/">Reconstituyentes Nutricionales</a></li>
                        <li><a href="https://www.laboratorioslabet.com.pe/c/antiinflamatorios-y-analgesicos/">Antiinflamatorios y Analgésicos</a></li>
                        <li><a href="https://www.laboratorioslabet.com.pe/c/suplementos-nutricionales/">Suplementos Nutricionales</a></li>
                        <li><a href="https://www.laboratorioslabet.com.pe/c/otros/">Otros</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h6>Enlaces</h6>
                    <ul class="footer-links">
                        <li><a href="https://www.laboratorioslabet.com.pe/maquila/">Servicios</a></li>
                        <li><a href="https://www.laboratorioslabet.com.pe/wp-content/uploads/2026/03/preguntas-frecuentes.pdf" target="_blank" rel="noopener">Preguntas Frecuentes</a></li>
                        <li><a href="https://www.laboratorioslabet.com.pe/wp-content/uploads/2026/03/politicas-de-seguridad.pdf" target="_blank" rel="noopener">Políticas de seguridad</a></li>
                        <li><a href="https://forms.gle/4EppGqsajdRTU98E8" target="_blank" rel="noopener">Libro de reclamaciones</a></li>
                        <li><a href="https://www.laboratorioslabet.com.pe/wp-content/uploads/2026/03/terminos-y-condiciones.pdf" target="_blank" rel="noopener">Términos y condiciones</a></li>
                        <li><a href="https://forms.gle/xpJp8U4XFYCe2Vnx5" target="_blank" rel="noopener">Farmacovigilancia</a></li>
                        <li><a href="https://www.laboratorioslabet.com.pe/contacto/">Contáctenos</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h6>Contacto</h6>
                    <ul class="footer-contact-list">
                        <li>
                            <img src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/3011_4_2.png" alt="Ubicación">
                            <span>Mza. A Lote 1-2 Urb. Sol de Santa María – Carabayllo, Lima, Perú</span>
                        </li>
                        <li>
                            <img src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/11/3011_5.png" alt="Correo">
                            <a href="mailto:ventas@laboratorioslabet.com.pe">ventas@laboratorioslabet.com.pe</a>
                        </li>
                        <li>
                            <img src="https://www.laboratorioslabet.com.pe/wp-content/uploads/2024/12/whatsapp_2.png" alt="WhatsApp">
                            <span>+51 922 639 908 / +51 969 008 834</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-social-row">
                <div class="social-circles">
                    <a class="social-circle" href="https://www.facebook.com/lab.labet" target="_blank" rel="noopener" aria-label="Facebook">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M22.675 0H1.325C.593 0 0 .593 0 1.325v21.351C0 23.407.593 24 1.325 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.593 1.323-1.325V1.325C24 .593 23.407 0 22.675 0z"/></svg>
                    </a>
                    <a class="social-circle" href="https://www.instagram.com/labetlaboratorios/" target="_blank" rel="noopener" aria-label="Instagram">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                    <a class="social-circle" href="https://www.tiktok.com/@laboratorioslabetsac" target="_blank" rel="noopener" aria-label="TikTok">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 00-.79-.05A6.34 6.34 0 003.15 15.2 6.34 6.34 0 009.49 21.54a6.34 6.34 0 006.34-6.34V8.73a8.19 8.19 0 004.76 1.52v-3.4a4.85 4.85 0 01-1-.16z"/></svg>
                    </a>
                    <a class="social-circle" href="https://www.linkedin.com/company/laboratorios-labet/" target="_blank" rel="noopener" aria-label="LinkedIn">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                </div>
            </div>

            <div class="footer-bottom">
                © All Copyright 2026 by Laboratorios Labet
            </div>
        </div>
    </footer>

    <!-- BOTÓN FLOTANTE WHATSAPP -->
    <a href="https://wa.me/51922639908" target="_blank" rel="noopener" class="joinchat-btn" aria-label="Chatear por WhatsApp">
        <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
        <span class="joinchat-badge">1</span>
    </a>

    <script>
        (() => {
            // Search & Mobile menu
            const searchOverlay = document.getElementById('searchOverlay');
            document.getElementById('openSearchBtn')?.addEventListener('click', () => searchOverlay.classList.add('open'));
            document.getElementById('closeSearchBtn')?.addEventListener('click', () => searchOverlay.classList.remove('open'));
            searchOverlay?.addEventListener('click', (e) => {
                if (e.target === searchOverlay) searchOverlay.classList.remove('open');
            });

            const mobileDrawer = document.getElementById('mobileDrawer');
            document.getElementById('openMobileMenuBtn')?.addEventListener('click', () => mobileDrawer.classList.add('open'));
            document.getElementById('closeMobileMenuBtn')?.addEventListener('click', () => mobileDrawer.classList.remove('open'));

            // Hero Slider
            const heroTrack = document.getElementById('heroTrack');
            const heroDotsWrap = document.getElementById('heroDots');
            const slides = heroTrack ? Array.from(heroTrack.children) : [];
            let heroIndex = 0;

            const updateHero = (index) => {
                heroIndex = (index + slides.length) % slides.length;
                heroTrack.style.transform = `translateX(-${heroIndex * 100}%)`;
                heroDotsWrap.querySelectorAll('.hero-dot').forEach((dot, i) => {
                    dot.classList.toggle('active', i === heroIndex);
                });
            };

            slides.forEach((_, i) => {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'hero-dot' + (i === 0 ? ' active' : '');
                dot.setAttribute('aria-label', `Slide ${i + 1}`);
                dot.addEventListener('click', () => updateHero(i));
                heroDotsWrap.appendChild(dot);
            });

            document.getElementById('heroPrev')?.addEventListener('click', () => updateHero(heroIndex - 1));
            document.getElementById('heroNext')?.addEventListener('click', () => updateHero(heroIndex + 1));
            setInterval(() => updateHero(heroIndex + 1), 5000);

            // Species Carousel
            const speciesTrack = document.getElementById('speciesTrack');
            const speciesItems = speciesTrack ? Array.from(speciesTrack.children) : [];
            let speciesIndex = 0;

            const getVisibleSpecies = () => {
                if (window.innerWidth <= 768) return 2;
                if (window.innerWidth <= 1024) return 3;
                return 5;
            };

            const updateSpecies = (index) => {
                const visible = getVisibleSpecies();
                const maxIndex = Math.max(0, speciesItems.length - visible);
                speciesIndex = index < 0 ? maxIndex : index > maxIndex ? 0 : index;
                const percent = (100 / visible) * speciesIndex;
                speciesTrack.style.transform = `translateX(-${percent}%)`;
            };

            document.getElementById('speciesPrev')?.addEventListener('click', () => updateSpecies(speciesIndex - 1));
            document.getElementById('speciesNext')?.addEventListener('click', () => updateSpecies(speciesIndex + 1));
            window.addEventListener('resize', () => updateSpecies(speciesIndex));

            // Newsletter form feedback
            document.getElementById('newsletterForm')?.addEventListener('submit', (e) => {
                e.preventDefault();
                document.getElementById('newsletterMsg').style.display = 'block';
                e.target.reset();
            });
        })();
    </script>
</body>
</html>
