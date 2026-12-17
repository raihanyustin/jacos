<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    @includeIf('partials.gtm-head')
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-TR3S39XZ"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.seo-meta', [
        'seoTitle' => 'Official Merchandise | Jakarta Cosmopolite Islamic School (JACOS)',
        'seoDescription' => 'Shop official JACOS Merchandise: T-Shirts, Hoodies, Sweaters, Caps, and Stickers. Direct link to our official E-Commerce store.',
        'seoCanonical' => url('/merchandise'),
    ])
    <link rel="icon" type="image/png" href="{{ asset('Asset/LOGO-JACOS.png') }}">

    <!-- Fonts: Montserrat, Inter & IBM Plex Sans Arabic -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Inter:wght@400;500;600&family=Montserrat:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        jacos: {
                            blue: '#0D72B5',
                            blueLight1: '#3D8EC5',
                            blueLight2: '#6DAAD3',
                            blueLight3: '#9EC6E1',
                            indigo: '#2F3181',
                            indigoLight1: '#484A92',
                            gold: '#FFD225',
                            goldLight1: '#FFDA50',
                        }
                    },
                    fontFamily: {
                        heading: ['Montserrat', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        'nav': '0 12px 32px -10px rgba(47, 49, 129, 0.12)',
                        'editorial': '0 24px 48px -15px rgba(13, 114, 181, 0.14)',
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Inter', sans-serif; color: #1E293B; background-color: #F4F5F8; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Montserrat', sans-serif; }
        .logo-safe-zone { padding: 0.35rem 0.5rem; }
        .nav-link-underlined { position: relative; padding-bottom: 6px; transition: color 0.3s ease; }
        .nav-link-underlined::after {
            content: ''; position: absolute; bottom: 0; left: 0; width: 100%; height: 1.5px;
            background-color: rgba(255, 255, 255, 0.55); transition: all 0.35s ease;
        }
        .nav-link-underlined:hover::after, .nav-link-underlined.active-nav::after {
            height: 2.5px; background-color: #FFD225;
        }
        header.navbar-scrolled .nav-link-underlined::after { background-color: rgba(13, 114, 181, 0.28); }
        header.navbar-scrolled .nav-link-underlined:hover::after,
        header.navbar-scrolled .nav-link-underlined.active-nav::after {
            height: 2.5px; background-color: #0D72B5;
        }
        .nhs-watermark-bg {
            background-color: #F4F5F8;
            background-image: url("data:image/svg+xml,%3Csvg width='84' height='84' viewBox='0 0 84 84' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%230D72B5' stroke-width='1.2' stroke-opacity='0.07'%3E%3Cpath d='M42 14L22 22v20c0 16 20 26 20 28 0-2 20-12 20-28V22L42 14z'/%3E%3Ccircle cx='42' cy='34' r='6'/%3E%3Cpath d='M30 48c8-6 16-6 24 0'/%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="nhs-watermark-bg selection:bg-jacos-gold selection:text-jacos-indigo min-h-screen flex flex-col justify-between">
    @includeIf('partials.gtm-body')

    @php
        $catalogItems = isset($merchandises) ? $merchandises : collect();
    @endphp

    <!-- ==========================================================================
         SECTION 1: NAVBAR (DENGAN DROPDOWN OPEN HOUSE & SCREENING SISWA)
         ========================================================================== -->
    <header id="main-navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-gradient-to-b from-black/80 via-black/40 to-transparent py-4 lg:py-5">
        <div class="relative w-full px-4 sm:px-8 lg:px-10 flex items-center justify-between">

            <!-- 1.1 Pojok Kiri: Logo JACOS -->
            <a href="{{ url('/') }}" class="logo-safe-zone flex items-center gap-3.5 group focus:outline-none shrink-0 z-10" aria-label="Jakarta Cosmopolite Islamic School Home">
                <img src="{{ asset('Asset/LOGO-JACOS.png') }}" alt="Logo JACOS" class="w-14 h-14 sm:w-16 sm:h-16 object-contain transition-transform duration-300 group-hover:scale-105">
                <div id="navbar-logo-text" class="flex flex-col justify-center leading-[1.12] tracking-wide font-heading font-extrabold text-white transition-colors duration-300 text-xs sm:text-sm md:text-[15px]">
                    <span>JAKARTA</span>
                    <span>COSMOPOLITE</span>
                    <span>ISLAMIC SCHOOL</span>
                </div>
            </a>

            <!-- 1.2 Tengah (Center): Menu Navigasi -->
            <nav class="hidden lg:flex items-center justify-center space-x-5 xl:space-x-7 lg:absolute lg:left-1/2 lg:-translate-x-1/2 z-10 whitespace-nowrap" aria-label="Primary Navigation">
                <a href="{{ url('/') }}" data-i18n="nav.home" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Home
                </a>

                <!-- Programs Dropdown -->
                <div class="relative group">
                    <a href="{{ url('#') }}" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors inline-flex items-center gap-1.5">
                        <span data-i18n="nav.programs">Programs</span>
                        <i class="ph-bold ph-caret-down text-xs transition-transform duration-300 group-hover:rotate-180"></i>
                    </a>
                    <div class="absolute left-1/2 -translate-x-1/2 top-full pt-4 w-72 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 z-50 whitespace-normal">
                        <div class="bg-white rounded-2xl shadow-editorial border border-slate-100 border-t-4 border-t-jacos-gold p-2.5 space-y-1 text-left">
                            <a href="{{ route('programs.preschool', [], false) }}" class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/item">
                                <div class="w-9 h-9 rounded-xl bg-jacos-blue/10 text-jacos-blue group-hover/item:bg-jacos-blue group-hover/item:text-white flex items-center justify-center shrink-0 transition-colors mt-0.5">
                                    <i class="ph-fill ph-backpack text-lg"></i>
                                </div>
                                <div>
                                    <span data-i18n="nav.preschool_title" class="block font-heading font-extrabold text-xs text-jacos-indigo group-hover/item:text-jacos-blue transition-colors">1. Preschool &amp; Kindergarten</span>
                                    <span data-i18n="nav.preschool_sub" class="block font-body text-[11px] text-slate-500 mt-0.5">Ages 2.5 – 6 Years (P1–P2 &amp; K1–K2)</span>
                                </div>
                            </a>
                            <a href="{{ route('programs.primary', [], false) }}" class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/item">
                                <div class="w-9 h-9 rounded-xl bg-jacos-indigo text-jacos-gold flex items-center justify-center shrink-0 transition-colors mt-0.5">
                                    <i class="ph-fill ph-graduation-cap text-lg"></i>
                                </div>
                                <div>
                                    <span data-i18n="nav.primary_title" class="block font-heading font-extrabold text-xs text-jacos-indigo group-hover/item:text-jacos-blue transition-colors">2. Primary School</span>
                                    <span data-i18n="nav.primary_sub" class="block font-body text-[11px] text-slate-500 mt-0.5">Ages 6 – 12 Years (Grades 1 – 6)</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <a href="{{ url('/news') }}" data-i18n="nav.news" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    News
                </a>
                <a href="{{ url('/career') }}" data-i18n="nav.career" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Career
                </a>
                <a href="{{ url('/admission') }}" data-i18n="nav.admission" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Admission
                </a>

                <!-- Open House & Screening Siswa Dropdown -->
                <div class="relative group">
                    <a href="{{ url('/open-house') }}" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors inline-flex items-center gap-1.5">
                        <span data-i18n="nav.activity">Activity</span>
                        <i class="ph-bold ph-caret-down text-xs transition-transform duration-300 group-hover:rotate-180"></i>
                    </a>

                    <div class="absolute left-1/2 -translate-x-1/2 top-full pt-4 w-80 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 z-50 whitespace-normal">
                        <div class="bg-white rounded-2xl shadow-editorial border border-slate-100 border-t-4 border-t-jacos-gold p-2.5 space-y-1 text-left">
                            <a href="{{ url('/open-house') }}" class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/item">
                                <div class="w-9 h-9 rounded-xl bg-jacos-blue/10 text-jacos-blue group-hover/item:bg-jacos-blue group-hover/item:text-white flex items-center justify-center shrink-0 transition-colors mt-0.5">
                                    <i class="ph-fill ph-calendar-check text-lg"></i>
                                </div>
                                <div>
                                    <span data-i18n="nav.open_house_item" class="block font-heading font-extrabold text-xs text-jacos-indigo group-hover/item:text-jacos-blue transition-colors">
                                        1. Open House Registration
                                    </span>
                                    <span data-i18n="nav.open_house_sub" class="block font-body text-[11px] text-slate-500 mt-0.5">
                                        Campus Tour, Talkshow &amp; E-Ticket
                                    </span>
                                </div>
                            </a>

                            <a href="{{ url('/screening') }}" class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/item">
                                <div class="w-9 h-9 rounded-xl bg-jacos-indigo text-jacos-gold flex items-center justify-center shrink-0 transition-colors mt-0.5">
                                    <i class="ph-fill ph-student text-lg"></i>
                                </div>
                                <div>
                                    <span data-i18n="nav.screening_title" class="block font-heading font-extrabold text-xs text-jacos-indigo group-hover/item:text-jacos-blue transition-colors">
                                        2. Screening Siswa (Observasi)
                                    </span>
                                    <span data-i18n="nav.screening_sub" class="block font-body text-[11px] text-slate-500 mt-0.5">
                                        Observasi Kesiapan Belajar 2027/2028
                                    </span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <a href="{{ url('/merchandise') }}" data-i18n="nav.merchandise" class="nav-item nav-link-underlined active-nav text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Merchandise
                </a>
            </nav>

            <!-- 1.3 Pojok Kanan: Contact Us + Bahasa + Hamburger -->
            <div class="flex items-center justify-end space-x-4 shrink-0 z-10">
                <a href="https://wa.me/6282140000477" target="_blank" rel="noopener noreferrer" data-i18n="nav.contact" class="nav-item nav-link-underlined hidden lg:inline-block text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Contact Us
                </a>

                <div class="relative" id="lang-switcher-container">
                    <button type="button" id="lang-switcher-btn" onclick="document.getElementById('lang-dropdown-menu').classList.toggle('hidden')" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white/15 hover:bg-white/25 border border-white/30 text-white font-heading font-bold text-xs uppercase tracking-wider backdrop-blur-md transition-all focus:outline-none shadow-sm">
                        <span id="current-lang-flag" class="w-5 h-3.5 rounded-[3px] overflow-hidden inline-flex shrink-0 shadow-sm"></span>
                        <span id="current-lang-code">EN</span>
                        <i class="ph-bold ph-caret-down text-[11px]"></i>
                    </button>
                    <div id="lang-dropdown-menu" class="hidden absolute right-0 mt-2.5 w-48 bg-white rounded-2xl shadow-editorial border border-slate-100 border-t-4 border-t-jacos-gold p-2 z-50 space-y-1 text-left">
                        <button type="button" onclick="setJacosLanguage('en')" class="lang-option w-full flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-slate-50 transition-colors text-xs font-heading font-bold text-jacos-indigo" data-lang-opt="en">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-5 h-3.5 rounded-[3px] shadow-sm shrink-0" viewBox="0 0 60 30"><path d="M0,0 v30 h60 v-30 z" fill="#012169"/><path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6"/><path d="M0,0 L60,30 M60,0 L0,30" stroke="#C8102E" stroke-width="4"/><path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10"/><path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6"/></svg>
                                <span>English</span>
                            </span>
                            <span class="text-[10px] font-extrabold text-jacos-blue">EN</span>
                        </button>
                        <button type="button" onclick="setJacosLanguage('id')" class="lang-option w-full flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-slate-50 transition-colors text-xs font-heading font-bold text-jacos-indigo" data-lang-opt="id">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-5 h-3.5 rounded-[3px] shadow-sm border border-slate-200 shrink-0" viewBox="0 0 3 2"><rect width="3" height="1" fill="#E70011"/><rect y="1" width="3" height="1" fill="#FFFFFF"/></svg>
                                <span>Indonesia</span>
                            </span>
                            <span class="text-[10px] font-extrabold text-jacos-blue">ID</span>
                        </button>
                        <button type="button" onclick="setJacosLanguage('ar')" class="lang-option w-full flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-slate-50 transition-colors text-xs font-bold text-jacos-indigo" style="font-family: 'IBM Plex Sans Arabic', sans-serif;" data-lang-opt="ar">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-5 h-3.5 rounded-[3px] shadow-sm shrink-0" viewBox="0 0 30 20"><rect width="30" height="20" fill="#006C35"/><rect x="6" y="6" width="18" height="4" rx="1" fill="#FFFFFF" opacity="0.9"/><rect x="8" y="12" width="14" height="1.8" rx="0.9" fill="#FFFFFF"/></svg>
                                <span>العربية</span>
                            </span>
                            <span class="text-[10px] font-heading font-extrabold text-jacos-blue">AR</span>
                        </button>
                    </div>
                </div>

                <button id="mobile-menu-btn" type="button" class="lg:hidden text-white p-2.5 rounded-xl hover:bg-white/15 focus:outline-none transition-colors" aria-label="Toggle Menu">
                    <i class="ph-bold ph-list text-2xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Drawer -->
        <div id="mobile-menu-drawer" class="hidden lg:hidden bg-white border-t border-slate-100 shadow-2xl px-6 py-6 mt-3">
            <div class="flex flex-col space-y-4 font-heading font-bold text-sm text-jacos-indigo">
                <a href="{{ url('/') }}" data-i18n="nav.home" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Home</a>
                <div class="border-b border-slate-100 pb-2">
                    <button type="button" onclick="const sub = document.getElementById('mobile-programs-submenu'); const icon = document.getElementById('mobile-programs-icon'); sub.classList.toggle('hidden'); icon.classList.toggle('rotate-180');" class="w-full py-2 flex items-center justify-between text-left hover:text-jacos-blue focus:outline-none">
                        <span data-i18n="nav.programs">Programs</span>
                        <i id="mobile-programs-icon" class="ph-bold ph-caret-down text-xs transition-transform duration-300"></i>
                    </button>
                    <div id="mobile-programs-submenu" class="hidden pl-4 mt-2 mb-1 space-y-2.5 border-l-2 border-jacos-gold">
                        <a href="{{ route('programs.preschool', [], false) }}" data-i18n="nav.preschool_title" class="mobile-nav-link block py-1 text-xs font-semibold text-slate-600 hover:text-jacos-blue">1. Preschool &amp; Kindergarten</a>
                        <a href="{{ route('programs.primary', [], false) }}" data-i18n="nav.primary_title" class="mobile-nav-link block py-1 text-xs font-semibold text-slate-600 hover:text-jacos-blue">2. Primary School</a>
                    </div>
                </div>
                <a href="{{ url('/news') }}" data-i18n="nav.news" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">News</a>
                <a href="{{ url('/career') }}" data-i18n="nav.career" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Career</a>
                <a href="{{ url('/admission') }}" data-i18n="nav.admission" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Admission</a>
                <div class="border-b border-slate-100 pb-2">
                    <button type="button" onclick="const sub = document.getElementById('mobile-openhouse-submenu'); const icon = document.getElementById('mobile-openhouse-icon'); sub.classList.toggle('hidden'); icon.classList.toggle('rotate-180');" class="w-full py-2 flex items-center justify-between text-left hover:text-jacos-blue focus:outline-none">
                        <span data-i18n="nav.activity">Activity</span>
                        <i id="mobile-openhouse-icon" class="ph-bold ph-caret-down text-xs transition-transform duration-300"></i>
                    </button>
                    <div id="mobile-openhouse-submenu" class="hidden pl-4 mt-2 mb-1 space-y-2.5 border-l-2 border-jacos-gold">
                        <a href="{{ url('/open-house') }}" data-i18n="nav.open_house_item" class="mobile-nav-link block py-1 text-xs font-semibold text-slate-600 hover:text-jacos-blue">1. Open House Registration</a>
                        <a href="{{ url('/screening') }}" data-i18n="nav.screening_title" class="mobile-nav-link block py-1 text-xs font-semibold text-slate-600 hover:text-jacos-blue">2. Screening Siswa (Observasi)</a>
                    </div>
                </div>
                <a href="{{ url('/merchandise') }}" data-i18n="nav.merchandise" class="mobile-nav-link py-2 border-b border-slate-100 text-jacos-blue font-extrabold">Merchandise</a>
                <a href="https://wa.me/6282140000477" target="_blank" rel="noopener noreferrer" data-i18n="nav.contact" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Contact Us</a>
            </div>
        </div>
    </header>

    <!-- 2. HERO BANNER -->
    <section class="relative w-full pt-36 pb-16 lg:pt-44 lg:pb-20 bg-gradient-to-br from-[#1E205E] via-jacos-indigo to-jacos-blue text-white overflow-hidden">
        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-widest mb-4">
                <i class="ph-fill ph-shopping-bag-open"></i>
                <span>JACOS Official Store</span>
            </span>
            <h1 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl leading-tight tracking-tight uppercase">
                JACOS Official Merchandise
            </h1>
            <p class="text-white/85 text-sm sm:text-lg max-w-2xl mx-auto mt-4">
                Koleksi eksklusif T-Shirt, Hoodie, Sweater, Cap, dan Stickers resmi Jakarta Cosmopolite Islamic School. Klik produk untuk melihat slideshow detail foto.
            </p>
        </div>
    </section>

    <!-- 3. MAIN CATALOG -->
    <main class="max-w-[1360px] w-full mx-auto px-6 sm:px-10 lg:px-16 py-12 lg:py-16 flex-1">
        
        <!-- Tombol Kembali & Search Bar -->
        <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4 mb-8">

            <div class="relative w-full md:w-96">
                <i class="ph-bold ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                <input type="text"
                       id="merch-search-input"
                       placeholder="Cari merchandise (T-Shirt, Hoodie, Cap...)"
                       class="w-full pl-11 pr-10 py-3 rounded-2xl bg-white border border-slate-200 focus:border-jacos-blue focus:ring-2 focus:ring-jacos-blue/20 outline-none text-sm text-slate-700 font-body shadow-sm transition-all">
                <button type="button"
                        id="merch-search-clear"
                        class="hidden absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                    <i class="ph-fill ph-x-circle text-lg"></i>
                </button>
            </div>
        </div>

        <!-- Filter Kategori -->
        <div class="flex flex-wrap items-center justify-center gap-2.5 sm:gap-3 mb-12" id="merch-filters">
            <button type="button" data-category="all" class="merch-tab active px-5 py-2.5 rounded-full font-heading font-extrabold text-xs uppercase tracking-wider bg-jacos-indigo text-jacos-gold shadow-md transition-all">
                All Items
            </button>
            <button type="button" data-category="T-Shirt" class="merch-tab px-5 py-2.5 rounded-full font-heading font-bold text-xs uppercase tracking-wider bg-white text-slate-600 border border-slate-200 hover:border-jacos-blue transition-all">
                T-Shirt
            </button>
            <button type="button" data-category="Hoodie" class="merch-tab px-5 py-2.5 rounded-full font-heading font-bold text-xs uppercase tracking-wider bg-white text-slate-600 border border-slate-200 hover:border-jacos-blue transition-all">
                Hoodie
            </button>
            <button type="button" data-category="Sweater" class="merch-tab px-5 py-2.5 rounded-full font-heading font-bold text-xs uppercase tracking-wider bg-white text-slate-600 border border-slate-200 hover:border-jacos-blue transition-all">
                Sweater
            </button>
            <button type="button" data-category="Cap" class="merch-tab px-5 py-2.5 rounded-full font-heading font-bold text-xs uppercase tracking-wider bg-white text-slate-600 border border-slate-200 hover:border-jacos-blue transition-all">
                Cap
            </button>
            <button type="button" data-category="Stickers" class="merch-tab px-5 py-2.5 rounded-full font-heading font-bold text-xs uppercase tracking-wider bg-white text-slate-600 border border-slate-200 hover:border-jacos-blue transition-all">
                Stickers
            </button>
        </div>

        @if($catalogItems->isEmpty())
            <div class="bg-white rounded-3xl border-2 border-dashed border-slate-200 p-14 text-center max-w-xl mx-auto my-8 shadow-sm">
                <div class="w-20 h-20 rounded-3xl bg-jacos-blue/10 text-jacos-blue flex items-center justify-center mx-auto mb-5">
                    <i class="ph-duotone ph-shopping-bag-open text-4xl"></i>
                </div>
                <h2 class="font-heading font-extrabold text-2xl text-jacos-indigo">
                    Belum ada yang dijual
                </h2>
                <p class="text-slate-500 text-sm mt-2 leading-relaxed">
                    Saat ini belum ada produk merchandise yang dijual. Silakan kembali lagi nanti untuk melihat koleksi terbaru JACOS.
                </p>
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 mt-6 px-6 py-3 rounded-xl bg-jacos-indigo hover:bg-jacos-blue text-white font-heading font-extrabold text-xs uppercase tracking-wider transition-all">
                    <i class="ph-bold ph-house"></i>
                    <span>Kembali ke Homepage</span>
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-7" id="merch-grid">
                @foreach($catalogItems as $idx => $item)
                    @php
                        $images = $item->images_list;
                        $modalPayload = [
                            'name'          => $item->name,
                            'category'      => $item->category,
                            'badge'         => ($item->badge && $item->badge !== 'No Label') ? $item->badge : null,
                            'price_text'    => 'Rp ' . number_format($item->price, 0, ',', '.'),
                            'description'   => $item->description ?: 'Merchandise resmi berkualitas tinggi dari Jakarta Cosmopolite Islamic School (JACOS).',
                            'ecommerce_url' => $item->ecommerce_url,
                            'images'        => $images,
                        ];
                    @endphp
                    <article class="merch-card bg-white rounded-3xl border border-slate-200/90 hover:border-jacos-blue shadow-editorial p-5 flex flex-col justify-between group transition-all duration-300 hover:-translate-y-2"
                             data-cat="{{ $item->category }}"
                             data-search="{{ strtolower($item->name . ' ' . $item->category . ' ' . $item->description . ' ' . $item->badge) }}">
                        <div>
                            <!-- Square 1:1 Image Frame dengan Tombol Preview Slideshow -->
                            <div class="relative w-full aspect-square rounded-2xl overflow-hidden bg-slate-100 mb-5 cursor-pointer"
                                 onclick='openMerchModal(@json($modalPayload))'>
                                <img src="{{ $images[0] }}"
                                     alt="{{ $item->name }}"
                                     class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                                
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-jacos-indigo/90 text-jacos-gold font-heading font-extrabold text-[10px] uppercase tracking-wider">
                                    {{ $item->category }}
                                </span>

                                @if(!empty($item->badge) && $item->badge !== 'No Label')
                                    <span class="absolute top-3 right-3 px-3 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[10px] uppercase tracking-wider shadow">
                                        {{ $item->badge }}
                                    </span>
                                @endif

                                <!-- Indikator Jumlah Foto & Tombol Zoom Preview -->
                                <div class="absolute bottom-3 right-3 px-3 py-1.5 rounded-xl bg-black/70 backdrop-blur-md text-white font-heading font-bold text-[11px] flex items-center gap-1.5 shadow-md">
                                    <i class="ph-bold ph-images text-jacos-gold text-sm"></i>
                                    <span>{{ count($images) }} Foto &bull; Detail</span>
                                </div>
                            </div>

                            <h3 class="font-heading font-extrabold text-lg text-jacos-indigo group-hover:text-jacos-blue transition-colors leading-snug cursor-pointer"
                                onclick='openMerchModal(@json($modalPayload))'>
                                {{ $item->name }}
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-500 mt-2 line-clamp-2 leading-relaxed">
                                {{ $item->description }}
                            </p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                            <div>
                                <span class="block text-[10px] font-heading font-bold uppercase tracking-wider text-slate-400">Official Price</span>
                                <span class="font-heading font-extrabold text-base sm:text-lg text-jacos-indigo">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="button"
                                        onclick='openMerchModal(@json($modalPayload))'
                                        class="p-2.5 rounded-xl bg-slate-100 hover:bg-jacos-indigo text-jacos-indigo hover:text-white transition-colors"
                                        title="Lihat Detail & Slideshow Foto">
                                    <i class="ph-bold ph-eye text-base"></i>
                                </button>

                                <a href="{{ $item->ecommerce_url }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-jacos-gold hover:bg-jacos-blue text-jacos-indigo hover:text-white font-heading font-extrabold text-xs uppercase tracking-wider transition-all shadow-sm">
                                    <span>Buy Now</span>
                                    <i class="ph-bold ph-arrow-up-right text-sm"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div id="merch-no-results" class="hidden bg-white rounded-3xl border border-slate-200 p-12 text-center max-w-lg mx-auto my-8">
                <i class="ph-duotone ph-magnifying-glass text-4xl text-jacos-blue mb-3 inline-block"></i>
                <h3 class="font-heading font-extrabold text-lg text-jacos-indigo">Produk tidak ditemukan</h3>
                <p class="text-slate-500 text-xs sm:text-sm mt-1">Coba gunakan kata kunci pencarian atau kategori lainnya.</p>
            </div>
        @endif
    </main>

    <!-- ==========================================================================
         4. MODAL SLIDESHOW PREVIEW DETAIL MERCHANDISE
         ========================================================================== -->
    <div id="merch-detail-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4 sm:p-6">
        <div class="bg-white rounded-3xl max-w-4xl w-full overflow-hidden shadow-2xl border-2 border-jacos-gold relative grid grid-cols-1 md:grid-cols-12 max-h-[92vh]">
            
            <!-- Tombol Tutup Modal -->
            <button type="button"
                    onclick="closeMerchModal()"
                    class="absolute top-4 right-4 z-20 w-10 h-10 rounded-full bg-white/90 hover:bg-jacos-indigo text-jacos-indigo hover:text-white flex items-center justify-center shadow-lg transition-colors">
                <i class="ph-bold ph-x text-lg"></i>
            </button>

            <!-- Kiri (7 Kolom): Slideshow Foto Square 1:1 + Thumbnails -->
            <div class="md:col-span-7 bg-slate-100 p-5 flex flex-col justify-between">
                <div class="relative w-full aspect-square rounded-2xl overflow-hidden bg-white shadow-inner">
                    <img id="modal-main-image" src="" alt="Preview Merchandise" class="w-full h-full object-cover object-center transition-all duration-300">

                    <!-- Tombol Prev & Next Slideshow -->
                    <button type="button" id="modal-prev-btn" onclick="changeModalSlide(-1)"
                            class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-jacos-indigo text-jacos-indigo hover:text-jacos-gold flex items-center justify-center shadow-md transition-all">
                        <i class="ph-bold ph-caret-left text-lg"></i>
                    </button>
                    <button type="button" id="modal-next-btn" onclick="changeModalSlide(1)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-jacos-indigo text-jacos-indigo hover:text-jacos-gold flex items-center justify-center shadow-md transition-all">
                        <i class="ph-bold ph-caret-right text-lg"></i>
                    </button>

                    <!-- Counter Slide -->
                    <span id="modal-slide-counter" class="absolute bottom-3 left-1/2 -translate-x-1/2 px-3 py-1 rounded-full bg-black/65 text-white font-heading font-bold text-[11px]">
                        1 / 1
                    </span>
                </div>

                <!-- Baris Thumbnail Foto -->
                <div id="modal-thumbnails" class="flex items-center gap-2.5 overflow-x-auto pt-4 pb-1"></div>
            </div>

            <!-- Kanan (5 Kolom): Detail Informasi & Tombol Direct E-Commerce -->
            <div class="md:col-span-5 p-6 sm:p-8 flex flex-col justify-between overflow-y-auto">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span id="modal-category" class="px-3 py-1 rounded-full bg-jacos-indigo text-jacos-gold font-heading font-extrabold text-[10px] uppercase tracking-wider"></span>
                        <span id="modal-badge" class="hidden px-3 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[10px] uppercase tracking-wider"></span>
                    </div>

                    <h2 id="modal-title" class="font-heading font-extrabold text-2xl text-jacos-indigo leading-snug"></h2>
                    
                    <div class="mt-4 pb-4 border-b border-slate-100">
                        <span class="text-[11px] font-heading font-bold uppercase tracking-wider text-slate-400 block">Official Price</span>
                        <strong id="modal-price" class="font-heading font-extrabold text-2xl text-jacos-blue"></strong>
                    </div>

                    <div class="mt-4">
                        <span class="text-xs font-heading font-bold uppercase tracking-wider text-jacos-indigo block mb-1.5">Deskripsi Produk</span>
                        <p id="modal-description" class="text-sm text-slate-600 leading-relaxed whitespace-pre-line"></p>
                    </div>
                </div>

                <div class="mt-8 pt-4 border-t border-slate-100 space-y-3">
                    <a id="modal-buy-link"
                       href="#"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="w-full py-3.5 px-6 rounded-2xl bg-jacos-gold hover:bg-jacos-blue text-jacos-indigo hover:text-white font-heading font-extrabold text-xs uppercase tracking-wider flex items-center justify-center gap-2 shadow-lg transition-all">
                        <i class="ph-fill ph-shopping-Cart text-base"></i>
                        <span>Beli Sekarang di E-Commerce</span>
                        <i class="ph-bold ph-arrow-up-right text-sm"></i>
                    </a>
                    <button type="button" onclick="closeMerchModal()" class="w-full py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-heading font-bold text-xs uppercase tracking-wider transition-colors">
                        Tutup Preview
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- Footer Singkat -->
    <footer class="bg-[#1E205E] text-white py-8 border-t-4 border-jacos-gold">
        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16 flex flex-col sm:flex-row items-center justify-between text-xs text-white/70 gap-4">
            <p>© 2026 Jakarta Cosmopolite Islamic School (JACOS). All Rights Reserved.</p>
            <a href="{{ url('/') }}" class="text-jacos-gold hover:underline font-heading font-bold">Kembali ke Homepage</a>
        </div>
    </footer>

    <script>
        // === SLIDESHOW MODAL CONTROLLER ===
        let currentModalImages = [];
        let currentSlideIndex = 0;

        function openMerchModal(data) {
            currentModalImages = Array.isArray(data.images) && data.images.length > 0 ? data.images : ['{{ asset("Asset/LOGO-JACOS.png") }}'];
            currentSlideIndex = 0;

            document.getElementById('modal-title').textContent = data.name;
            document.getElementById('modal-category').textContent = data.category;
            document.getElementById('modal-price').textContent = data.price_text;
            document.getElementById('modal-description').textContent = data.description;
            document.getElementById('modal-buy-link').href = data.ecommerce_url;

            const badgeEl = document.getElementById('modal-badge');
            if (data.badge) {
                badgeEl.textContent = data.badge;
                badgeEl.classList.remove('hidden');
            } else {
                badgeEl.classList.add('hidden');
            }

            renderModalSlide();

            const modal = document.getElementById('merch-detail-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeMerchModal() {
            const modal = document.getElementById('merch-detail-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        function changeModalSlide(step) {
            if (currentModalImages.length <= 1) return;
            currentSlideIndex = (currentSlideIndex + step + currentModalImages.length) % currentModalImages.length;
            renderModalSlide();
        }

        function renderModalSlide() {
            const mainImg = document.getElementById('modal-main-image');
            const counter = document.getElementById('modal-slide-counter');
            const prevBtn = document.getElementById('modal-prev-btn');
            const nextBtn = document.getElementById('modal-next-btn');
            const thumbsContainer = document.getElementById('modal-thumbnails');

            mainImg.src = currentModalImages[currentSlideIndex];
            counter.textContent = `${currentSlideIndex + 1} / ${currentModalImages.length}`;

            const showArrows = currentModalImages.length > 1;
            prevBtn.style.display = showArrows ? 'flex' : 'none';
            nextBtn.style.display = showArrows ? 'flex' : 'none';

            thumbsContainer.innerHTML = '';
            currentModalImages.forEach((imgUrl, idx) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = `w-16 h-16 rounded-xl overflow-hidden border-2 shrink-0 transition-all ${idx === currentSlideIndex ? 'border-jacos-blue scale-105 shadow-md' : 'border-transparent opacity-60 hover:opacity-100'}`;
                btn.innerHTML = `<img src="${imgUrl}" class="w-full h-full object-cover">`;
                btn.onclick = () => {
                    currentSlideIndex = idx;
                    renderModalSlide();
                };
                thumbsContainer.appendChild(btn);
            });
        }

        // Tutup modal saat klik backdrop gelap atau tekan tombol ESC
        document.getElementById('merch-detail-modal').addEventListener('click', function (e) {
            if (e.target === this) closeMerchModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeMerchModal();
        });

        // === FILTER KATEGORI + SEARCH CONTROLLER ===
        const merchTabs = document.querySelectorAll('.merch-tab');
        const merchCards = document.querySelectorAll('.merch-card');
        const searchInput = document.getElementById('merch-search-input');
        const searchClear = document.getElementById('merch-search-clear');
        const noResultsBox = document.getElementById('merch-no-results');
        let activeCategory = 'all';

        function filterMerchandise() {
            const query = (searchInput ? searchInput.value : '').toLowerCase().trim();
            if (searchClear) searchClear.classList.toggle('hidden', query.length === 0);

            let visibleCount = 0;
            merchCards.forEach(card => {
                const matchCat = (activeCategory === 'all' || card.getAttribute('data-cat') === activeCategory);
                const matchSearch = (query === '' || (card.getAttribute('data-search') || '').includes(query));

                if (matchCat && matchSearch) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (noResultsBox && merchCards.length > 0) {
                noResultsBox.classList.toggle('hidden', visibleCount > 0);
            }
        }

        merchTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                merchTabs.forEach(t => {
                    t.classList.remove('active', 'bg-jacos-indigo', 'text-jacos-gold', 'shadow-md');
                    t.classList.add('bg-white', 'text-slate-600');
                });
                tab.classList.add('active', 'bg-jacos-indigo', 'text-jacos-gold', 'shadow-md');
                tab.classList.remove('bg-white', 'text-slate-600');
                activeCategory = tab.getAttribute('data-category');
                filterMerchandise();
            });
        });

        if (searchInput) searchInput.addEventListener('input', filterMerchandise);
        if (searchClear && searchInput) {
            searchClear.addEventListener('click', () => {
                searchInput.value = '';
                filterMerchandise();
                searchInput.focus();
            });
        }
    </script>

    @includeIf('partials.trilingual')
@include('partials.wa-float')
</body>
</html>