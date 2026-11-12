<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    @includeIf('partials.gtm-head')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All News &amp; Articles — Jakarta Cosmopolite Islamic School (JACOS)</title>
    <link rel="icon" type="image/png" href="{{ asset('Asset/LOGO-JACOS.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Inter:wght@400;500;600&family=Montserrat:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        jacos: {
                            blue: '#0D72B5',
                            indigo: '#2F3181',
                            gold: '#FFD225',
                            goldLight1: '#FFDA50',
                            goldLight2: '#FFE47D',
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
        body { font-family: 'Inter', sans-serif; background-color: #F4F5F8; color: #1E293B; }
        h1, h2, h3, h4 { font-family: 'Montserrat', sans-serif; }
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
<body class="nhs-watermark-bg min-h-screen flex flex-col justify-between selection:bg-jacos-gold selection:text-jacos-indigo">
    @includeIf('partials.gtm-body')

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
                    <a href="{{ url('/programs') }}" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors inline-flex items-center gap-1.5">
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

                <a href="{{ url('/news') }}" data-i18n="nav.news" class="nav-item nav-link-underlined active-nav text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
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

                <a href="{{ url('/merchandise') }}" data-i18n="nav.merchandise" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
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
                <a href="{{ url('/news') }}" data-i18n="nav.news" class="mobile-nav-link py-2 border-b border-slate-100 text-jacos-blue font-extrabold">News</a>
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
                <a href="{{ url('/merchandise') }}" data-i18n="nav.merchandise" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Merchandise</a>
                <a href="https://wa.me/6282140000477" target="_blank" rel="noopener noreferrer" data-i18n="nav.contact" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Contact Us</a>
            </div>
        </div>
    </header>

    <!-- ==========================================================================
         SECTION 2: HERO HEADER NEWS/ALL
         ========================================================================== -->
    <section class="relative w-full min-h-[420px] pt-32 pb-16 lg:pt-40 lg:pb-20 bg-gradient-to-br from-[#1E205E] via-jacos-indigo to-jacos-blue text-white border-b-4 border-jacos-gold flex items-center">
        <div class="max-w-[1360px] w-full mx-auto px-6 sm:px-10 lg:px-16">
            <div class="text-center max-w-2xl mx-auto">
                <span class="px-3.5 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-widest">
                    JACOS Media Center
                </span>
                <h1 class="font-heading font-extrabold text-3xl sm:text-5xl mt-4 uppercase">
                    Semua Berita &amp; Artikel
                </h1>
                <p class="text-white/85 text-sm sm:text-base mt-3 leading-relaxed">
                    Arsip lengkap kegiatan siswa, prestasi, inovasi kurikulum, dan wawasan parenting Jakarta Cosmopolite Islamic School.
                </p>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         SECTION 3: DAFTAR SELURUH BERITA & TOMBOL KEMBALI KE NEWS
         ========================================================================== -->
    <main class="max-w-[1360px] w-full mx-auto px-6 sm:px-10 lg:px-16 py-12 lg:py-16 flex-1">
        
        <!-- Baris Atas: Tombol Kembali ke News (/news) & Pencarian Artikel -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-10">
            <a href="{{ url('/news') }}" class="inline-flex items-center justify-center sm:justify-start gap-2.5 px-6 py-3.5 rounded-2xl bg-white hover:bg-jacos-indigo text-jacos-indigo hover:text-white border border-slate-200 font-heading font-extrabold text-xs uppercase tracking-wider shadow-sm transition-all">
                <i class="ph-bold ph-arrow-left text-base"></i>
                <span>Kembali ke News</span>
            </a>

            <div class="relative w-full sm:w-80">
                <i class="ph-bold ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" id="search-all-news" placeholder="Cari judul berita atau kategori..."
                       class="w-full pl-11 pr-4 py-3 rounded-2xl bg-white border border-slate-200 focus:border-jacos-blue outline-none text-sm shadow-sm">
            </div>
        </div>

        @if(!isset($allNews) || $allNews->isEmpty())
            <div class="bg-white rounded-3xl border-2 border-dashed border-slate-200 p-14 text-center max-w-xl mx-auto my-8">
                <i class="ph-duotone ph-newspaper text-4xl text-jacos-blue mb-3 inline-block"></i>
                <h2 class="font-heading font-extrabold text-xl text-jacos-indigo">Belum Ada Artikel Berita</h2>
                <p class="text-slate-500 text-sm mt-1">Artikel berita terbaru akan segera ditampilkan di halaman ini.</p>
                <a href="{{ url('/news') }}" class="inline-flex items-center gap-2 mt-6 px-6 py-3 rounded-xl bg-jacos-indigo hover:bg-jacos-blue text-white font-heading font-extrabold text-xs uppercase tracking-wider transition-all">
                    <i class="ph-bold ph-arrow-left"></i>
                    <span>Kembali ke News</span>
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="news-all-grid">
                @foreach($allNews as $newsItem)
                    @php
                        $imgUrl = $newsItem->image
                            ? (str_starts_with($newsItem->image, 'http') || str_starts_with($newsItem->image, 'Asset/') ? asset($newsItem->image) : asset('storage/' . $newsItem->image))
                            : 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=800&q=80';
                        $artLink = !empty($newsItem->external_url) ? $newsItem->external_url : null;
                        $artDate = optional($newsItem->published_at ?? $newsItem->created_at)->translatedFormat('d F Y');
                    @endphp

                    <article id="all-article-{{ $newsItem->id }}"
                             data-title="{{ strtolower($newsItem->title . ' ' . ($newsItem->category ?? '')) }}"
                             data-redirect-url="{{ $artLink }}"
                             class="news-card-item bg-white rounded-3xl border border-slate-200/90 hover:border-jacos-blue shadow-editorial overflow-hidden flex flex-col justify-between group transition-all duration-300 hover:-translate-y-2">
                        <div>
                            <!-- Thumbnail -->
                            <div class="relative h-56 overflow-hidden bg-slate-100 cursor-pointer"
                                 @if($artLink) onclick="window.open('{{ $artLink }}', '_blank')" @else onclick="openArticleReader('all-article-{{ $newsItem->id }}')" @endif>
                                <img data-article-image src="{{ $imgUrl }}" alt="{{ $newsItem->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                
                                @if(!empty($newsItem->badge) || !empty($newsItem->category))
                                    <span data-article-badge class="absolute top-4 left-4 px-3 py-1 rounded-full bg-jacos-indigo/90 text-jacos-gold font-heading font-extrabold text-[10px] uppercase tracking-wider">
                                        {{ $newsItem->badge ?? $newsItem->category }}
                                    </span>
                                @endif
                            </div>

                            <div class="p-6">
                                <span data-article-date class="text-xs text-slate-400 font-heading font-semibold block mb-2">
                                    {{ $artDate }}
                                </span>
                                <h3 data-article-title
                                    @if($artLink) onclick="window.open('{{ $artLink }}', '_blank')" @else onclick="openArticleReader('all-article-{{ $newsItem->id }}')" @endif
                                    class="cursor-pointer font-heading font-extrabold text-lg text-jacos-indigo group-hover:text-jacos-blue transition-colors line-clamp-2">
                                    {{ $newsItem->title }}
                                </h3>
                                <p class="text-slate-600 text-xs sm:text-sm mt-2.5 line-clamp-3 leading-relaxed">
                                    {{ $newsItem->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($newsItem->body ?? ''), 130) }}
                                </p>

                                <!-- Isi Lengkap Berita untuk Modal -->
                                <div data-article-body class="hidden">
                                    {!! $newsItem->body !!}
                                </div>
                            </div>
                        </div>

                        <!-- JIKA ADA LINK MAKA REDIRECT, JIKA TIDAK MAKA LIHAT LENGKAP BERITA -->
                        <div class="px-6 pb-6 pt-3 border-t border-slate-100 flex items-center justify-between">
                            @if($artLink)
                                <a href="{{ $artLink }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 font-heading font-extrabold text-xs uppercase tracking-wider text-jacos-blue group-hover:text-jacos-indigo">
                                    <span>Baca Selengkapnya</span>
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </a>
                            @else
                                <button type="button" onclick="openArticleReader('all-article-{{ $newsItem->id }}')"
                                        class="inline-flex items-center gap-2 font-heading font-extrabold text-xs uppercase tracking-wider text-jacos-blue group-hover:text-jacos-indigo">
                                    <span>Baca Selengkapnya</span>
                                    <i class="ph-bold ph-arrow-right"></i>
                                </button>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Tombol Kembali ke News di Bagian Bawah -->
            <div class="mt-12 text-center">
                <a href="{{ url('/news') }}" class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-2xl bg-jacos-indigo hover:bg-jacos-blue text-white font-heading font-extrabold text-xs uppercase tracking-wider shadow-md transition-all">
                    <i class="ph-bold ph-arrow-left text-jacos-gold text-base"></i>
                    <span>Kembali ke News</span>
                </a>
            </div>
        @endif
    </main>

    <!-- ==========================================================================
         SECTION 4: FULL ARTICLE READER MODAL (UNTUK BERITA TANPA LINK REDIRECT)
         ========================================================================== -->
    <div id="article-reader-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-jacos-indigo/80 backdrop-blur-sm p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl max-w-3xl w-full max-h-[90vh] flex flex-col overflow-hidden shadow-2xl border-2 border-jacos-gold my-auto">
            
            <div class="relative h-64 sm:h-72 bg-slate-900 shrink-0">
                <img id="reader-modal-image" src="" alt="Article Cover" class="w-full h-full object-cover object-center">
                <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo via-jacos-indigo/50 to-black/30"></div>

                <button type="button" onclick="closeArticleReader()" class="absolute top-4 right-4 w-10 h-10 rounded-full bg-black/50 hover:bg-jacos-gold text-white hover:text-jacos-indigo flex items-center justify-center transition-colors">
                    <i class="ph-bold ph-x text-lg"></i>
                </button>

                <div class="absolute bottom-5 left-6 right-6 text-white">
                    <div class="flex flex-wrap items-center gap-3 mb-2">
                        <span id="reader-modal-badge" class="px-3 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[11px] uppercase tracking-wider"></span>
                        <span id="reader-modal-date" class="text-xs font-heading font-semibold text-jacos-goldLight2"></span>
                    </div>
                    <h3 id="reader-modal-title" class="font-heading font-extrabold text-xl sm:text-2xl leading-snug"></h3>
                </div>
            </div>

            <div id="reader-modal-body" class="p-6 sm:p-9 overflow-y-auto space-y-4 text-slate-700 text-sm sm:text-base leading-relaxed">
            </div>

            <div class="px-6 py-4 sm:px-9 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-end gap-4 shrink-0">
                <button type="button" onclick="closeArticleReader()" class="px-5 py-2.5 rounded-xl bg-jacos-indigo hover:bg-jacos-blue text-white font-heading font-extrabold text-xs uppercase tracking-wider transition-colors">
                    Tutup Berita
                </button>
            </div>

        </div>
    </div>

    <footer class="bg-[#1E205E] text-white py-8 border-t-4 border-jacos-gold">
        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16 flex flex-col sm:flex-row items-center justify-between text-xs text-white/70 gap-4">
            <p>© 2026 Jakarta Cosmopolite Islamic School (JACOS). All Rights Reserved.</p>
            <a href="{{ url('/news') }}" class="text-jacos-gold hover:underline font-heading font-bold">&larr; Kembali ke News</a>
        </div>
    </footer>

    <script>
        const searchNewsInput = document.getElementById('search-all-news');
        if (searchNewsInput) {
            searchNewsInput.addEventListener('input', function () {
                const q = this.value.toLowerCase().trim();
                document.querySelectorAll('.news-card-item').forEach(card => {
                    const title = card.getAttribute('data-title') || '';
                    card.style.display = (q === '' || title.includes(q)) ? 'flex' : 'none';
                });
            });
        }

        function openArticleReader(articleId) {
            const articleEl = document.getElementById(articleId);
            if (!articleEl) return;

            const redirectUrl = (articleEl.getAttribute('data-redirect-url') || '').trim();
            if (redirectUrl !== '') {
                window.open(redirectUrl, '_blank', 'noopener,noreferrer');
                return;
            }

            const imgSrc = articleEl.querySelector('[data-article-image]')?.getAttribute('src') || '';
            const badgeText = articleEl.querySelector('[data-article-badge]')?.textContent.trim() || 'News & Articles';
            const dateText = articleEl.querySelector('[data-article-date]')?.textContent.trim() || '';
            const titleText = articleEl.querySelector('[data-article-title]')?.textContent.trim() || '';
            const bodyHtml = articleEl.querySelector('[data-article-body]')?.innerHTML || '';

            document.getElementById('reader-modal-image').src = imgSrc;
            document.getElementById('reader-modal-badge').textContent = badgeText;
            document.getElementById('reader-modal-date').textContent = dateText;
            document.getElementById('reader-modal-title').textContent = titleText;
            document.getElementById('reader-modal-body').innerHTML = bodyHtml;

            const modal = document.getElementById('article-reader-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeArticleReader() {
            const modal = document.getElementById('article-reader-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        const mainNavbar = document.getElementById('main-navbar');
        const navbarLogoText = document.getElementById('navbar-logo-text');
        const navItems = document.querySelectorAll('.nav-item');
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenuDrawer = document.getElementById('mobile-menu-drawer');

        if (mobileMenuBtn && mobileMenuDrawer) {
            mobileMenuBtn.addEventListener('click', () => mobileMenuDrawer.classList.toggle('hidden'));
        }

        window.addEventListener('scroll', () => {
            if (window.scrollY > 40) {
                mainNavbar.classList.add('navbar-scrolled', 'bg-white', 'shadow-nav', 'py-3');
                mainNavbar.classList.remove('bg-gradient-to-b', 'from-black/80', 'via-black/40', 'to-transparent', 'py-4', 'lg:py-5');
                navbarLogoText.classList.replace('text-white', 'text-jacos-blue');
                navItems.forEach(el => {
                    el.classList.remove('text-white', 'hover:text-jacos-gold');
                    el.classList.add('text-jacos-indigo', 'hover:text-jacos-blue');
                });
            } else {
                mainNavbar.classList.remove('navbar-scrolled', 'bg-white', 'shadow-nav', 'py-3');
                mainNavbar.classList.add('bg-gradient-to-b', 'from-black/80', 'via-black/40', 'to-transparent', 'py-4', 'lg:py-5');
                navbarLogoText.classList.replace('text-jacos-blue', 'text-white');
                navItems.forEach(el => {
                    el.classList.add('text-white', 'hover:text-jacos-gold');
                    el.classList.remove('text-jacos-indigo', 'hover:text-jacos-blue');
                });
            }
        });
    </script>
    @includeIf('partials.trilingual')
</body>
</html>