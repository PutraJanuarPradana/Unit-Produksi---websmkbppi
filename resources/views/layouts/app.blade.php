<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SMK BPPI Baleendah')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS Utama -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>

        
        /* ========================================
           GLOBAL
        ======================================== */

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            color: #334155;
        }

        /* ========================================
           TYPOGRAPHY GLOBAL - SERAGAM
           Menggunakan Inter dan format huruf normal
        ======================================== */

        html,
        body,
        button,
        input,
        select,
        textarea {
            font-family: 'Inter', sans-serif !important;
            text-transform: none !important;
        }

        body {
            font-size: 15px;
            font-weight: 400;
            line-height: 1.6;
            letter-spacing: 0;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Inter', sans-serif;
            color: #1e3a5f;
            line-height: 1.3;
            letter-spacing: -0.02em;
            text-transform: none !important;
        }

        h1 { font-size: clamp(1.8rem, 3vw, 2.25rem); font-weight: 700; }
        h2 { font-size: clamp(1.55rem, 2.5vw, 1.9rem); font-weight: 700; }
        h3 { font-size: 1.4rem; font-weight: 650; }
        h4 { font-size: 1.2rem; font-weight: 650; }
        h5 { font-size: 1.05rem; font-weight: 600; }
        h6 { font-size: 0.95rem; font-weight: 600; }

        p, li, label, small, .form-text {
            font-family: 'Inter', sans-serif;
            text-transform: none !important;
        }

        p, li {
            font-size: 0.95rem;
            line-height: 1.7;
        }

        button, .btn, input, select, textarea {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .btn {
            line-height: 1.4;
        }

        table, th, td {
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            text-transform: none !important;
        }

        .form-label, label {
            font-size: 0.9rem;
            font-weight: 600;
        }

        /* Hilangkan kapital paksa dari stylesheet halaman lain. */
        * {
            text-transform: none;
        }

        main.container {
            padding-top: 120px;
            min-height: 60vh;
        }

        /* ========================================
           NAVBAR
        ======================================== */

        .smk-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 9990;
            background: #ffffff;
            border-bottom: 1px solid #e8edf5;
            box-shadow: 0 3px 18px rgba(20, 50, 90, 0.05);
        }

        .smk-navbar {
            width: 100%;
            max-width: 1440px;
            min-height: 82px;
            padding: 0 50px;
            margin: 0 auto;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }

        /* LOGO DAN NAMA SEKOLAH */

        .smk-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
            text-decoration: none;
        }

        .smk-brand img {
            width: 49px;
            height: 49px;
            object-fit: contain;
        }

        .smk-brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.3;
        }

        .smk-brand-text strong {
            color: #153f70;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 0.3px;
        }

        .smk-brand-text span {
            color: #8291a5;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.5px;
        }

        /* ========================================
           MENU NAVIGASI KANAN
        ======================================== */

        .smk-nav-links {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex: 1;
        }

        .smk-nav-list {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 7px;
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .smk-nav-list > li {
            position: relative;
            list-style: none;
        }

        .smk-nav-link,
        .smk-dropdown-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            padding: 12px 13px;

            border: none;
            border-radius: 7px;

            background: transparent;
            color: #34465e;

            font-family: inherit;
            font-size: 13.5px;
            font-weight: 600;

            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;

            transition: color 0.25s ease,
                        background 0.25s ease;
        }

        .smk-nav-link:hover,
        .smk-dropdown-toggle:hover {
            color: #1261b5;
            background: #eff6ff;
        }

        .smk-nav-link:focus-visible,
        .smk-dropdown-toggle:focus-visible {
            outline: 2px solid #3685d5;
            outline-offset: 3px;
        }

        /* PANAH DROPDOWN */

        .smk-chevron {
            font-size: 10px;
            transition: transform 0.25s ease;
        }

        /* ========================================
           DROPDOWN DESKTOP
        ======================================== */

        .smk-dropdown {
            position: absolute;
            top: 100%;
            left: 0;

            min-width: 225px;
            padding: 9px;
            margin: 0;

            list-style: none;
            background: #ffffff;

            border: 1px solid #e8edf5;
            border-radius: 10px;

            box-shadow: 0 12px 35px rgba(20, 50, 90, 0.12);

            opacity: 0;
            visibility: hidden;
            pointer-events: none;

            transform: translateY(8px);

            transition: opacity 0.2s ease,
                        transform 0.2s ease,
                        visibility 0.2s ease;

            z-index: 9995;
        }

        .smk-dropdown li {
            position: relative;
            list-style: none;
        }

        .smk-dropdown li a,
        .smk-dropdown li button {
            width: 100%;
            display: flex;
            align-items: center;

            padding: 11px 12px;

            border: none;
            border-radius: 7px;

            background: transparent;
            color: #34465e;

            font-family: inherit;
            font-size: 13px;
            font-weight: 500;

            text-decoration: none;
            text-align: left;
            cursor: pointer;

            transition: all 0.2s ease;
        }

        .smk-dropdown li a:hover,
        .smk-dropdown li button:hover {
            color: #1261b5;
            background: #eff6ff;
            padding-left: 17px;
        }

        /* HOVER KHUSUS DESKTOP */

        @media (min-width: 992px) {

            .smk-dropdown-parent:hover > .smk-dropdown,
            .smk-dropdown-parent:focus-within > .smk-dropdown {
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
                transform: translateY(0);
            }

            .smk-dropdown-parent:hover > .smk-dropdown-toggle .smk-chevron {
                transform: rotate(180deg);
            }

            .smk-submenu {
                position: relative;
            }

            .smk-submenu > .smk-dropdown {
                top: 0;
                left: 100%;
            }

            .smk-submenu:hover > .smk-dropdown,
            .smk-submenu:focus-within > .smk-dropdown {
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
                transform: translateY(0);
            }
        }

        /* ========================================
           ADMIN PROFILE
        ======================================== */

        .smk-admin-item {
            margin-left: 10px;
        }

        .smk-admin-toggle {
            display: flex;
            align-items: center;
            gap: 9px;

            padding: 6px 11px;

            border: 1px solid #e3ebf5;
            border-radius: 30px;

            background: #ffffff;
            color: #24456b;

            cursor: pointer;
            transition: all 0.25s ease;
        }

        .smk-admin-toggle:hover {
            background: #eff6ff;
            border-color: #b8d4f5;
        }

        .smk-admin-toggle img {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
        }

        .smk-admin-toggle span {
            font-size: 12px;
            font-weight: 700;
        }

        .smk-admin-dropdown {
            left: auto;
            right: 0;
            min-width: 225px;
        }

        .smk-admin-info {
            padding: 12px;
            text-align: center;
        }

        .smk-admin-info strong {
            display: block;
            color: #1c3555;
            font-size: 14px;
        }

        .smk-admin-info small {
            display: block;
            margin-top: 4px;
            color: #8290a3;
            font-size: 11px;
        }

        .smk-dropdown-divider {
            height: 1px;
            margin: 7px 0;
            background: #edf0f5;
        }

        .smk-logout-button {
            color: #dc3545 !important;
        }

        .smk-logout-button:hover {
            background: #fff1f2 !important;
        }

        /* ========================================
           HAMBURGER MOBILE
        ======================================== */

        .smk-hamburger {
            display: none;
            width: 42px;
            height: 42px;
            padding: 9px;

            border: 1px solid #e4ebf4;
            border-radius: 8px;

            background: #ffffff;
            cursor: pointer;
        }

        .smk-hamburger span {
            display: block;
            width: 100%;
            height: 2px;
            margin: 5px 0;

            background: #164b83;
            border-radius: 5px;

            transition: all 0.25s ease;
        }

        .smk-hamburger.is-active span:nth-child(1) {
            transform: translateY(7px) rotate(45deg);
        }

        .smk-hamburger.is-active span:nth-child(2) {
            opacity: 0;
        }

        .smk-hamburger.is-active span:nth-child(3) {
            transform: translateY(-7px) rotate(-45deg);
        }

        /* ========================================
           RESPONSIVE TABLET DAN MOBILE
        ======================================== */

        @media (max-width: 1200px) and (min-width: 992px) {

            .smk-navbar {
                padding: 0 25px;
                gap: 12px;
            }

            .smk-nav-list {
                gap: 2px;
            }

            .smk-nav-link,
            .smk-dropdown-toggle {
                padding: 11px 8px;
                font-size: 12px;
            }

            .smk-brand-text strong {
                font-size: 17px;
            }
        }

        @media (max-width: 991px) {

            .smk-navbar {
                min-height: 75px;
                padding: 0 22px;
            }

            .smk-hamburger {
                display: block;
                flex-shrink: 0;
            }

            .smk-nav-links {
                position: absolute;
                top: 100%;
                left: 0;

                width: 100%;
                max-height: calc(100vh - 75px);
                overflow-y: auto;

                display: none;
                padding: 12px 22px 22px;

                background: #ffffff;
                border-top: 1px solid #edf0f5;

                box-shadow: 0 12px 20px rgba(20, 50, 90, 0.10);
            }

            .smk-nav-links.is-active {
                display: block;
            }

            .smk-nav-list {
                flex-direction: column;
                align-items: stretch;
                gap: 4px;
            }

            .smk-nav-list > li {
                width: 100%;
            }

            .smk-nav-link,
            .smk-dropdown-toggle {
                width: 100%;
                min-height: 45px;
                justify-content: space-between;
                padding: 12px 14px;
                font-size: 14px;
            }

            /* DROPDOWN MOBILE */

            .smk-dropdown {
                position: static;
                display: none;

                width: 100%;
                min-width: 100%;

                padding: 5px 8px;
                margin: 3px 0 7px;

                border: none;
                border-radius: 7px;

                background: #f5f8fc;
                box-shadow: none;

                opacity: 1;
                visibility: visible;
                pointer-events: auto;
                transform: none;
                transition: none;
            }

            .smk-dropdown-parent.is-open > .smk-dropdown {
                display: block;
            }

            .smk-dropdown-parent.is-open > .smk-dropdown-toggle .smk-chevron {
                transform: rotate(180deg);
            }

            .smk-submenu > .smk-dropdown {
                position: static;
                margin-left: 12px;
                width: calc(100% - 12px);
                background: #edf4fc;
            }

            /* ADMIN MOBILE */

            .smk-admin-item {
                margin: 5px 0 0;
            }

            .smk-admin-toggle {
                width: 100%;
                justify-content: flex-start;
                border-radius: 8px;
                padding: 9px 13px;
            }

            .smk-admin-dropdown {
                position: static;
                width: 100%;
                margin-top: 5px;
            }

            main.container {
                padding-top: 105px;
            }
        }

        @media (max-width: 480px) {

            .smk-navbar {
                padding: 0 15px;
                min-height: 70px;
            }

            .smk-brand img {
                width: 43px;
                height: 43px;
            }

            .smk-brand-text strong {
                font-size: 16px;
            }

            .smk-brand-text span {
                font-size: 9px;
            }

            .smk-nav-links {
                padding: 12px 15px 20px;
            }

            .smk-hamburger {
                width: 39px;
                height: 39px;
            }

            main.container {
                padding-top: 95px;
            }
        }

        /* ========================================
           FOOTER
        ======================================== */

        .footer-section {
            background-color: #f8f9fa;
            padding: 40px 20px;
            margin-top: 50px;
        }

        .contact-info-footer {
            padding-left: 30px;
        }

        .social-media-footer a {
            display: inline-block;
            font-size: 24px;
            margin-right: 15px;
            color: #333333;
            transition: color 0.3s ease;
        }

        .social-media-footer a:hover {
            color: #007bff;
        }

        .footer-divider {
            border-top: 1px solid #cccccc;
            margin-top: 40px;
            margin-bottom: 10px;
        }

        .footer-text {
            text-align: center;
            font-size: 14px;
            color: #555555;
        }

        .footer-text strong {
            color: #007bff;
        }

        @media (max-width: 767px) {
            .contact-info-footer {
                padding-left: 12px;
            }
        }

                /* ========================================
           PERBAIKAN VIDEO HOME (FULL WIDTH & RESPONSIVE)
           Ditaruh paling bawah agar menimpa aturan lain
        ======================================== */
 /* Fix Scroll Horizontal */
html, body {
    overflow-x: hidden !important;
    width: 100%;
    margin: 0;
    padding: 0;
}

/* Fix Video */
#home {
    position: relative;
    width: 100vw;
    margin-left: calc(50% - 50vw);
    
    /* Tarik ke atas menimpa padding main.container (120px) + mt-5 (48px) */
    margin-top: -168px; 
    
    /* Set tinggi layar penuh */
    height: 100vh; 
    
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    
    /* Agar video berada di paling bawah navbar */
    padding-top: 82px; /* Sesuaikan dengan tinggi navbar */
}

#home .bg_vid {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 100vw;
    height: 100%;
    object-fit: cover;
    transform: translate(-50%, -50%);
    z-index: -1;
}

/* Responsive Adjustments */
@media (max-width: 991px) {
    #home {
        margin-top: -153px; /* 105px padding + 48px margin */
        padding-top: 75px;
    }
}

@media (max-width: 480px) {
    #home {
        margin-top: -143px; /* 95px padding + 48px margin */
        padding-top: 70px;
    }
}

        /* ========================================
           PERBAIKAN MAIN MENU NAVBAR (KAPITAL & SERAGAM)
           Ditaruh paling bawah untuk menimpa aturan lain
        ======================================== */
        
        /* Menargetkan menu utama, toggle dropdown, isi dropdown, dan nama admin */
        .smk-nav-link, 
        .smk-dropdown-toggle,
        .smk-dropdown li a, 
        .smk-dropdown li button,
        .smk-admin-toggle span {
            text-transform: uppercase !important; /* Paksa kapital semua */
            font-size: 13px !important; /* Samakan ukuran font semuanya */
        }

        /* Khusus untuk tampilan Mobile agar ukurannya tetap seragam */
        @media (max-width: 991px) {
            .smk-nav-link, 
            .smk-dropdown-toggle,
            .smk-dropdown li a, 
            .smk-dropdown li button,
            .smk-admin-toggle span {
                font-size: 13px !important; /* Pastikan tidak ada yang membesar di HP */
            }
        }
                /* ========================================
           PERBAIKAN TAMPILAN MENU ADMIN (KANAN & MOBILE ACCORDION)
           ======================================== */

        /* 1. Posisi lebih mentok ke kanan */
        .smk-nav-list > .smk-admin-item {
            margin-left: auto !important; /* Dorong mentok ke kanan */
            margin-right: 0 !important; /* Hapus jarak agar lebih mentok */
        }

        /* ========================================
           TAMPILAN DESKTOP (Layar Lebar)
        ======================================== */
        @media (min-width: 992px) {
            
            /* 2. Tombol Profil Bulat Kecil */
            .smk-admin-toggle {
                width: 42px !important;
                height: 42px !important;
                padding: 0 !important;
                border-radius: 50% !important; 
                justify-content: center !important;
                border: 2px solid #e3ebf5 !important;
                overflow: hidden;
                background: #ffffff;
            }
            
            .smk-admin-toggle:hover {
                border-color: #1261b5 !important;
                transform: scale(1.05);
            }

            /* Sembunyikan teks dan panah di dalam tombol bulat */
            .smk-admin-toggle span,
            .smk-admin-toggle .smk-chevron {
                display: none !important;
            }

            .smk-admin-toggle img {
                width: 100% !important;
                height: 100% !important;
                object-fit: cover;
                margin: 0 !important;
            }

            /* 3. Dropdown Desktop (Ke Bawah & Rapi) */
            .smk-admin-dropdown {
                position: absolute !important;
                top: calc(100% + 10px) !important; 
                right: 0 !important; 
                left: auto !important; 
                min-width: 220px !important;
                display: flex !important;
                flex-direction: column !important; /* Paksa berderet ke bawah */
                box-shadow: 0 10px 30px rgba(20, 50, 90, 0.15) !important;
            }

            .smk-admin-dropdown li {
                width: 100% !important;
                display: block !important;
                margin: 0 !important;
            }

            .smk-admin-dropdown li a, 
            .smk-admin-dropdown li button {
                width: 100% !important;
                display: flex !important;
                text-align: left !important;
                box-sizing: border-box !important;
            }
            
            /* Panah kecil di atas dropdown */
            .smk-admin-dropdown::before {
                content: '';
                position: absolute;
                top: -6px;
                right: 15px; 
                width: 12px;
                height: 12px;
                background: #ffffff;
                border-left: 1px solid #e8edf5;
                border-top: 1px solid #e8edf5;
                transform: rotate(45deg);
            }
        }

        /* ========================================
           TAMPILAN MOBILE (Layar HP/Tablet)
        ======================================== */
        @media (max-width: 991px) {
            /* Tombol kembali persegi panjang di HP */
            .smk-admin-toggle {
                width: 100% !important;
                border-radius: 8px !important;
                justify-content: flex-start !important;
                padding: 9px 13px !important;
            }
            
            /* Tampilkan teks nama admin di mobile */
            .smk-admin-toggle span {
                display: block !important;
            }

            /* 
               KUNCI PERBAIKAN: 
               Biarkan CSS bawaan Anda yang mengatur (display: none). 
               JavaScript Anda akan menambahkan class .is-open saat di-klik 
               untuk memunculkan menu ini.
            */
            .smk-admin-dropdown {
                position: static !important;
                width: 100% !important;
                margin-top: 5px !important;
                box-shadow: none !important;
                background: #f5f8fc !important; /* Warna latar submenu mobile */
            }

            /* Pastikan saat terbuka, isinya rapi ke bawah */
            .smk-dropdown-parent.is-open > .smk-admin-dropdown {
                display: block !important; 
            }
        }
    </style>

    <!-- JavaScript Utama -->
    <script src="{{ asset('js/script.js') }}" defer></script>

</head>

<body>

    <!-- ========================================
         NAVBAR SEKOLAH
    ======================================== -->

    <header class="smk-header">

        <nav class="smk-navbar">

            <!-- LOGO DAN IDENTITAS SEKOLAH -->

            <a href="{{ route('home') }}" class="smk-brand">

                <img
                    src="{{ asset('img/logosmk.png') }}"
                    alt="Logo SMK BPPI">

                <div class="smk-brand-text">
                    <strong>SMK BPPI</strong>
                    <span>Baleendah</span>
                </div>

            </a>

            <!-- HAMBURGER -->

            <button
                class="smk-hamburger"
                id="smkHamburger"
                type="button"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="smkNavLinks">

                <span></span>
                <span></span>
                <span></span>

            </button>

            <!-- MENU NAVIGASI -->

            <div class="smk-nav-links" id="smkNavLinks">

                <ul class="smk-nav-list">

                    <!-- BERANDA -->

                    <li>
                        <a href="{{ route('home') }}" class="smk-nav-link">
                            Beranda
                        </a>
                    </li>

                    <!-- INFORMASI -->

                    <li class="smk-dropdown-parent">

                        <button
                            type="button"
                            class="smk-dropdown-toggle"
                            aria-expanded="false">

                            Informasi

                            <i class="fas fa-chevron-down smk-chevron"></i>

                        </button>

                        <ul class="smk-dropdown">

                            <li>
                                <a href="{{ route('articles.index') }}">
                                    Artikel
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('news.index') }}">
                                    Berita
                                </a>
                            </li>

                        </ul>

                    </li>

                    <!-- PROGRAM KEAHLIAN -->

                    <li class="smk-dropdown-parent">

                        <button
                            type="button"
                            class="smk-dropdown-toggle"
                            aria-expanded="false">

                            Program Keahlian

                            <i class="fas fa-chevron-down smk-chevron"></i>

                        </button>

                        <ul class="smk-dropdown">

                            @forelse ($navJurusans as $navJurusan)

                                <li>
                                    <a href="{{ route('jurusan.show', $navJurusan->id) }}">
                                        {{ $navJurusan->nama_jurusan }}
                                    </a>
                                </li>

                            @empty

                                <li>
                                    <a href="{{ route('jurusan.index') }}">
                                        Lihat Semua Jurusan
                                    </a>
                                </li>

                            @endforelse

                        </ul>

                    </li>

                    <!-- EKSTRAKURIKULER -->

                    <li>
                        <a href="{{ route('ekskul.index') }}" class="smk-nav-link">
                            Ekstrakurikuler
                        </a>
                    </li>

                    <!-- TIM SEKOLAH -->

                    <li>
                        <a href="{{ route('tim_sekolah.index') }}" class="smk-nav-link">
                            Tim Sekolah
                        </a>
                    </li>

                    <!-- KONTAK -->

                    <li>
                        <a href="#kontak" class="smk-nav-link">
                            Kontak
                        </a>
                    </li>

                    <!-- ADMIN PROFILE -->

                    @auth

                        @if(auth()->user()->role === 'admin')

                            <li class="smk-admin-item smk-dropdown-parent">

                                <button
                                    type="button"
                                    class="smk-admin-toggle smk-dropdown-toggle"
                                    aria-expanded="false">

                                    <img
                                        src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=1557a0&color=fff"
                                        alt="Profile">

                                    <span>{{ auth()->user()->name }}</span>

                                    <i class="fas fa-chevron-down smk-chevron"></i>

                                </button>

                                <ul class="smk-dropdown smk-admin-dropdown">

                                    <li class="smk-admin-info">

                                        <strong>
                                            {{ auth()->user()->name }}
                                        </strong>

                                        <small>
                                            Role: {{ auth()->user()->role }}
                                        </small>

                                    </li>

                                    <li class="smk-dropdown-divider"></li>

                                    <li>
                                        <a href="{{ route('register') }}">
                                            Tambah Admin Baru
                                        </a>
                                    </li>

                                    <li class="smk-dropdown-divider"></li>

                                    <li>

                                        <form action="{{ route('logout') }}" method="POST">

                                            @csrf

                                            <button
                                                type="submit"
                                                class="smk-logout-button">

                                                Logout

                                            </button>

                                        </form>

                                    </li>

                                </ul>

                            </li>

                        @endif

                    @endauth

                </ul>

            </div>

        </nav>

    </header>


    <!-- ========================================
         KONTEN HALAMAN
    ======================================== -->

    <div class="container">

        <main class="container mt-5">

            <!-- SUCCESS MESSAGE -->

            @if (session('success'))

                <div
                    id="flash-message"
                    style="
                        position: fixed;
                        top: 20px;
                        left: 50%;
                        transform: translateX(-50%);
                        background-color: #d4edda;
                        color: #155724;
                        border: 1px solid #c3e6cb;
                        padding: 12px 20px;
                        border-radius: 8px;
                        z-index: 9999;
                        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
                    ">

                    {{ session('success') }}

                </div>

                <script>
                    setTimeout(function () {
                        const msg = document.getElementById('flash-message');

                        if (msg) {
                            msg.style.opacity = '0';
                            msg.style.transition = 'opacity 0.5s ease';

                            setTimeout(function () {
                                msg.remove();
                            }, 500);
                        }
                    }, 3500);
                </script>

            @endif

            <!-- ERROR MESSAGE -->

            @if (session('error'))

                <div
                    id="flash-error"
                    style="
                        position: fixed;
                        top: 20px;
                        left: 50%;
                        transform: translateX(-50%);
                        background-color: #f8d7da;
                        color: #842029;
                        border: 1px solid #f5c2c7;
                        padding: 12px 20px;
                        border-radius: 8px;
                        z-index: 9999;
                        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
                    ">

                    {{ session('error') }}

                </div>

                <script>
                    setTimeout(function () {
                        const msg = document.getElementById('flash-error');

                        if (msg) {
                            msg.style.opacity = '0';
                            msg.style.transition = 'opacity 0.5s ease';

                            setTimeout(function () {
                                msg.remove();
                            }, 500);
                        }
                    }, 3500);
                </script>

            @endif

            <!-- KONTEN DINAMIS -->

            @yield('content')

        </main>

    </div>


    <!-- ========================================
         FOOTER
    ======================================== -->

    <footer class="footer-section">

        <div class="container" id="kontak">

            <div class="row">

                <!-- GOOGLE MAPS -->

                <div class="col-md-6 mb-4">

                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7920.179158852538!2d107.623453!3d-6.998732!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e688d37d39a17d1%3A0x336ee79e5df2ec1d!2sSMK%20BPPI%20Baleendah!5e0!3m2!1sid!2sid!4v1739975396655!5m2!1sid!2sid"
                        width="100%"
                        height="250"
                        style="border:0; border-radius:10px;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>

                </div>

                <!-- KONTAK -->

                <div class="col-md-6 contact-info-footer">

                    <h4 class="mb-3 fw-bold text-primary">
                        Kontak
                    </h4>

                    <br>

                    <p>
                        <i class="fas fa-map-marker-alt text-primary"></i>
                        <strong>Lokasi:</strong><br>
                        Jl. Adipati Agung No.23, Baleendah, Kab. Bandung.
                    </p>

                    <p>
                        <i class="fas fa-envelope text-primary"></i>
                        <strong>Email:</strong><br>
                        smk@bppi.sch.id | smkbppi2008@gmail.com
                    </p>

                    <p>
                        <i class="fas fa-phone text-primary"></i>
                        <strong>Telepon:</strong><br>
                        022-5943350 | HP: 0857-2304-5600
                    </p>

                    <!-- SOCIAL MEDIA -->

                    <div class="social-media-footer mt-3">

                        <a
                            href="https://www.instagram.com/smkbppi_be?igsh=MW5jdTZ4ajcwZ3A4cQ=="
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Instagram">

                            <i class="fab fa-instagram"></i>

                        </a>

                        <a
                            href="https://www.tiktok.com/@smkbppibaleendah?_r=1&_t=ZS-93FjFTnnv4H"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="TikTok">

                            <i class="fab fa-tiktok"></i>

                        </a>

                    </div>

                </div>

            </div>

            <div class="footer-divider"></div>

            <div class="footer-text">

                <p>
                    © Copyright <strong>Unit Produksi PPLG</strong>
                </p>

                <p>
                    Developed by <strong>SM Studio</strong>
                </p>

            </div>

        </div>

    </footer>


    <!-- ========================================
         JAVASCRIPT LIBRARIES
    ======================================== -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="{{ asset('tinymce/tinymce.min.js') }}"></script>


    <!-- ========================================
         JAVASCRIPT NAVBAR
    ======================================== -->

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const hamburger = document.getElementById('smkHamburger');
            const navLinks = document.getElementById('smkNavLinks');

            function isDesktop() {
                return window.innerWidth > 991;
            }

            function closeDropdowns() {

                document.querySelectorAll('.smk-dropdown-parent.is-open').forEach(function (item) {

                    item.classList.remove('is-open');

                    const button = item.querySelector(':scope > .smk-dropdown-toggle');

                    if (button) {
                        button.setAttribute('aria-expanded', 'false');
                    }

                });

            }

            function closeMobileMenu() {

                if (navLinks) {
                    navLinks.classList.remove('is-active');
                }

                if (hamburger) {
                    hamburger.classList.remove('is-active');
                    hamburger.setAttribute('aria-expanded', 'false');
                }

                closeDropdowns();

            }

            /* HAMBURGER */

            if (hamburger && navLinks) {

                hamburger.addEventListener('click', function () {

                    const active = navLinks.classList.toggle('is-active');

                    hamburger.classList.toggle('is-active', active);

                    hamburger.setAttribute('aria-expanded', active);

                    if (!active) {
                        closeDropdowns();
                    }

                });

            }

            /* DROPDOWN */

            document.querySelectorAll('.smk-dropdown-toggle').forEach(function (button) {

                button.addEventListener('click', function (event) {

                    // Desktop hanya menggunakan hover.
                    if (isDesktop()) {
                        event.preventDefault();
                        return;
                    }

                    // Mobile menggunakan klik.
                    event.preventDefault();
                    event.stopPropagation();

                    const parent = button.closest('.smk-dropdown-parent');

                    if (!parent) return;

                    const isOpen = parent.classList.contains('is-open');

                    // Tutup menu lain pada tingkat yang sama.
                    Array.from(parent.parentElement.children).forEach(function (sibling) {

                        if (sibling !== parent) {

                            sibling.classList.remove('is-open');

                            const siblingButton = sibling.querySelector(':scope > .smk-dropdown-toggle');

                            if (siblingButton) {
                                siblingButton.setAttribute('aria-expanded', 'false');
                            }

                            sibling.querySelectorAll('.smk-dropdown-parent.is-open').forEach(function (child) {

                                child.classList.remove('is-open');

                                const childButton = child.querySelector(':scope > .smk-dropdown-toggle');

                                if (childButton) {
                                    childButton.setAttribute('aria-expanded', 'false');
                                }

                            });

                        }

                    });

                    parent.classList.toggle('is-open', !isOpen);

                    button.setAttribute('aria-expanded', !isOpen);

                });

            });

            /* TUTUP MENU SETELAH KLIK LINK MOBILE */

            document.querySelectorAll('.smk-nav-links a').forEach(function (link) {

                link.addEventListener('click', function () {

                    if (!isDesktop()) {
                        closeMobileMenu();
                    }

                });

            });

            /* KLIK DI LUAR NAVBAR */

            document.addEventListener('click', function (event) {

                if (!event.target.closest('.smk-header')) {
                    closeMobileMenu();
                }

            });

            /* TOMBOL ESCAPE */

            document.addEventListener('keydown', function (event) {

                if (event.key === 'Escape') {

                    closeMobileMenu();

                    if (hamburger && !isDesktop()) {
                        hamburger.focus();
                    }

                }

            });

            /* RESIZE */

            window.addEventListener('resize', function () {

                if (isDesktop()) {
                    closeMobileMenu();
                }

            });

        });


        /* ========================================
           TINYMCE
        ======================================== */

        if (typeof tinymce !== 'undefined') {

            tinymce.init({

                selector: '#content',

                plugins: 'image link code lists',

                toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist | link image | code',

                height: 400,

                automatic_uploads: true,

                relative_urls: false,

                remove_script_host: false,

                branding: false,

                file_picker_types: 'image',

                file_picker_callback: function (callback, value, meta) {

                    if (meta.filetype === 'image') {

                        let input = document.createElement('input');

                        input.setAttribute('type', 'file');
                        input.setAttribute('accept', 'image/*');

                        input.onchange = function () {

                            let file = this.files[0];

                            if (!file) return;

                            let reader = new FileReader();

                            reader.onload = function () {

                                callback(reader.result, {
                                    alt: file.name
                                });

                            };

                            reader.readAsDataURL(file);

                        };

                        input.click();

                    }

                },

                images_upload_handler: function (blobInfo, success, failure) {

                    let xhr = new XMLHttpRequest();

                    xhr.open('POST', "{{ route('articles.upload-image') }}");

                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                    xhr.setRequestHeader('X-CSRF-TOKEN', token);

                    xhr.onload = function () {

                        if (xhr.status !== 200) {

                            failure('HTTP Error: ' + xhr.status);

                            return;

                        }

                        let json;

                        try {

                            json = JSON.parse(xhr.responseText);

                        } catch (error) {

                            failure('Respons server bukan JSON yang valid.');

                            return;

                        }

                        if (!json || typeof json.location !== 'string') {

                            failure('Invalid JSON: ' + xhr.responseText);

                            return;

                        }

                        success(json.location);

                    };

                    xhr.onerror = function () {
                        failure('Gagal menghubungi server.');
                    };

                    let formData = new FormData();

                    formData.append('file', blobInfo.blob(), blobInfo.filename());

                    xhr.send(formData);

                }

            });

        }

    </script>

    @stack('scripts')

</body>
</html>