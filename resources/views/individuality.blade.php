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
        'seoTitle' => 'Celebrating Individuality | Jakarta Cosmopolite Islamic School (JACOS)',
        'seoDescription' => 'We value and celebrate the unique potential of every student and educator at Jakarta Cosmopolite Islamic School (JACOS).',
        'seoCanonical' => url('/celebrating-individuality'),
    ])
    <link rel="icon" type="image/png" href="{{ asset('Asset/LOGO-JACOS.png') }}">

    <!-- ==========================================================================
         01. BRAND GUIDELINE TYPOGRAPHY (JACOS 2026)
         - Primary / Headings / Navigation / Buttons: Montserrat (600, 700, 800)
         - Secondary / Body Copy / Descriptions: Inter (400, 500, 600)
         ========================================================================== -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Phosphor Icons Library for Clean Editorial UI -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- ==========================================================================
         02. TAILWIND CSS CONFIGURATION & JACOS 2026 COLOR PALETTE
         Color Proportions: 60% Blue | 25% Light/White | 10% Indigo | 5% Gold Accent
         ========================================================================== -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        jacos: {
                            // 60% Core Blue & Tints
                            blue: '#0D72B5',
                            blueLight1: '#3D8EC5',
                            blueLight2: '#6DAAD3',
                            blueLight3: '#9EC6E1',
                            // 10% Core Indigo & Tints
                            indigo: '#2F3181',
                            indigoLight1: '#484A92',
                            indigoLight2: '#5E5FA0',
                            indigoLight3: '#7474AD',
                            // 5% Core Flat Gold Accent & Tints
                            gold: '#FFD225',
                            goldLight1: '#FFDA50',
                            goldLight2: '#FFE47D',
                            goldLight3: '#FFEDA6',
                        }
                    },
                    fontFamily: {
                        heading: ['Montserrat', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        'nav': '0 12px 32px -10px rgba(47, 49, 129, 0.12)',
                        'editorial': '0 24px 48px -15px rgba(13, 114, 181, 0.14)',
                        'gold-glow': '0 10px 25px -5px rgba(255, 210, 37, 0.4)',
                    }
                }
            }
        }
    </script>

    <!-- ==========================================================================
         03. CUSTOM CSS (NAVBAR STATES, NHS WATERMARK, VERTICAL RIBBON, ANIMATIONS)
         ========================================================================== -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #1E293B;
            background-color: #FFFFFF;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .font-montserrat {
            font-family: 'Montserrat', sans-serif;
        }

        .logo-safe-zone {
            padding: 0.35rem 0.5rem;
        }

        /* A. NAVBAR UNDERLINE STYLING */
        .nav-link-underlined {
            position: relative;
            padding-bottom: 6px;
            transition: color 0.3s ease;
        }
        .nav-link-underlined::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1.5px;
            background-color: rgba(255, 255, 255, 0.55);
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .nav-link-underlined:hover::after,
        .nav-link-underlined.active-nav::after {
            height: 2.5px;
            background-color: #FFD225;
        }

        header.navbar-scrolled .nav-link-underlined::after {
            background-color: rgba(13, 114, 181, 0.28);
        }
        header.navbar-scrolled .nav-link-underlined:hover::after,
        header.navbar-scrolled .nav-link-underlined.active-nav::after {
            height: 2.5px;
            background-color: #0D72B5;
        }

        .hero-bottom-link {
            position: relative;
            padding-bottom: 8px;
        }
        .hero-bottom-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: #3D8EC5;
            transition: all 0.35s ease;
        }
        .hero-bottom-link:hover::after {
            background-color: #FFD225;
            height: 3px;
        }

        /* B. WATERMARK PATTERN & VERTICAL TAG */
        .nhs-watermark-bg {
            background-color: #F4F5F8;
            background-image: url("data:image/svg+xml,%3Csvg width='84' height='84' viewBox='0 0 84 84' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%230D72B5' stroke-width='1.2' stroke-opacity='0.07'%3E%3Cpath d='M42 14L22 22v20c0 16 20 26 20 28 0-2 20-12 20-28V22L42 14z'/%3E%3Ccircle cx='42' cy='34' r='6'/%3E%3Cpath d='M30 48c8-6 16-6 24 0'/%3E%3C/g%3E%3C/svg%3E");
        }

        .indiv-vertical-tag {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            white-space: nowrap;
        }

        /* C. FILTER PILL ACTIVE STATE */
        .indiv-filter-btn.active {
            background-color: #2F3181;
            color: #FFD225;
            border-color: #2F3181;
            box-shadow: 0 10px 25px -5px rgba(47, 49, 129, 0.25);
        }

        /* D. SMOOTH SCROLL-REVEAL ANIMATIONS */
        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(42px);
            transition: opacity 0.85s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.85s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }
        .reveal-on-scroll.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #F8FAFC;
        }
        ::-webkit-scrollbar-thumb {
            background: #0D72B5;
            border-radius: 5px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #2F3181;
        }
    </style>
</head>
<body class="selection:bg-jacos-gold selection:text-jacos-indigo">
    @include('partials.gtm-body')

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
                <a href="{{ url('/') }}" data-i18n="nav.home" class="nav-item nav-link-underlined active-nav text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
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

                <a href="{{ url('/merchandise') }}" data-i18n="nav.merchandise" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Merchandise
                </a>
            </nav>

            <!-- 1.3 Pojok Kanan: Contact Us + Bahasa + Hamburger -->
            <div class="flex items-center justify-end space-x-4 shrink-0 z-10">
                <a href="{{ url('/connect') }}" data-i18n="nav.contact" class="nav-item nav-link-underlined hidden lg:inline-block text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Connect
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
                <a href="{{ url('/') }}" data-i18n="nav.home" class="mobile-nav-link py-2 border-b border-slate-100 text-jacos-blue font-extrabold">Home</a>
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
                <a href="{{ url('/merchandise') }}" data-i18n="nav.merchandise" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Merchandise</a>
                <a href="{{ url('/connect') }}" data-i18n="nav.contact" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Connect</a>
            </div>
        </div>
    </header>


    <!-- ==========================================================================
         SECTION 2: CELEBRATING INDIVIDUALITY HERO BANNER
         ========================================================================== -->
    <section id="individuality-hero" class="relative w-full h-[60vh] min-h-[600px] max-h-[620px] flex flex-col justify-between overflow-hidden bg-slate-900">
        
        <!-- 2.1 Background Image & Editorial Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1920&q=85" 
                 alt="Celebrating Individuality Jakarta Cosmopolite Islamic School" 
                 class="w-full h-full object-cover object-center scale-105 animate-[pulse_16s_ease-in-out_infinite]"
                 onerror="this.src='https://placehold.co/1920x900/2F3181/FFD225?text=Celebrating+Individuality'">
            <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-jacos-indigo/70 to-jacos-indigo/95"></div>
        </div>

        <!-- Top Spacer for Fixed Navbar -->
        <div class="h-24 relative z-10"></div>

        <!-- 2.2 Center Hero Title & Subtitle -->
        <div class="relative z-10 max-w-4xl mx-auto px-6 text-center text-white my-auto">
            <div class="inline-flex justify-center mb-4">
                <img src="{{ asset('Asset/LOGO-JACOS.png') }}" alt="Logo JACOS" class="w-16 h-16 object-contain">
            </div>
            <h1 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl leading-[1.12] tracking-tight">
                Celebrating <span class="text-jacos-gold">Individuality</span>
            </h1>
            <p class="font-heading font-semibold text-jacos-goldLight2 text-base sm:text-xl tracking-wide mt-3">
                Student &amp; Educator Hall of Achievements
            </p>
            <p class="font-body text-white/85 text-sm sm:text-base max-w-2xl mx-auto mt-3 leading-relaxed">
                We value and celebrate the unique potential of every individual at Jakarta Cosmopolite Islamic School. We are a community that embraces our differences and collectively nurtures each other.
            </p>
        </div>

        <!-- 2.3 Bottom Quick Anchor Links -->
        <div class="relative z-10 w-full pb-8 pt-6 bg-gradient-to-t from-black/85 via-black/40 to-transparent">
            <div class="max-w-7xl mx-auto px-6 flex flex-wrap items-center justify-center gap-8 sm:gap-16">
                <a href="{{ url('/#celebrating-individuality') }}" class="hero-bottom-link text-white hover:text-jacos-gold font-heading font-semibold text-sm sm:text-base tracking-wide transition-colors flex items-center gap-2 group">
                    <i class="ph-bold ph-arrow-left text-sm text-jacos-gold group-hover:-translate-x-1 transition-transform"></i>
                    <span>Back to Homepage Spotlight</span>
                </a>
                <a href="#all-profiles-directory" class="hero-bottom-link text-white hover:text-jacos-gold font-heading font-semibold text-sm sm:text-base tracking-wide transition-colors flex items-center gap-2 group">
                    <span>Explore All Profiles</span>
                    <i class="ph-bold ph-arrow-down-right text-sm text-jacos-gold group-hover:translate-x-0.5 group-hover:translate-y-0.5 transition-transform"></i>
                </a>
            </div>
        </div>

    </section>


    <!-- ==========================================================================
         SECTION 3: ALL INDIVIDUALITY PROFILES + INFINITE SCROLL (10 PER LOAD)
         ========================================================================== -->
    <section id="all-profiles-directory" class="py-20 lg:py-28 nhs-watermark-bg border-t border-slate-200/80 relative overflow-hidden">
        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10">

            <!-- 3.1 Section Header, Search & Category Filter Bar -->
            <div class="reveal-on-scroll flex flex-col lg:flex-row lg:items-end justify-between gap-8 mb-14">
                <div>
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-jacos-blue/10 text-jacos-blue font-heading font-extrabold text-xs uppercase tracking-[0.2em] mb-3">
                        <span class="w-2 h-2 rounded-full bg-jacos-blue"></span>
                        <span>Showing <span id="loaded-count-badge">{{ isset($initialProfiles) ? count($initialProfiles) : 0 }}</span> of <span id="total-count-badge">{{ $totalCount ?? 0 }}</span> Profiles</span>
                    </div>
                    <h2 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-jacos-indigo leading-tight">
                        Inspiring <span class="text-jacos-blue">JACOS Stories</span>
                    </h2>
                </div>

                <!-- Live Search & Role Filter Buttons -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5">
                    <div class="relative">
                        <i class="ph-bold ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input id="indiv-search-input" type="text" oninput="applyClientFilter()" placeholder="Search student or teacher..." 
                               class="w-full sm:w-64 pl-11 pr-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm text-slate-700 focus:outline-none focus:border-jacos-blue shadow-sm">
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="setRoleFilter('all', this)" class="indiv-filter-btn active px-4 py-2.5 rounded-xl bg-white border border-slate-200 font-heading font-bold text-xs uppercase tracking-wider text-slate-700 transition-all">
                            All Profiles
                        </button>
                        <button type="button" onclick="setRoleFilter('Student', this)" class="indiv-filter-btn px-4 py-2.5 rounded-xl bg-white border border-slate-200 font-heading font-bold text-xs uppercase tracking-wider text-slate-700 hover:border-jacos-blue transition-all">
                            Students
                        </button>
                        <button type="button" onclick="setRoleFilter('Teacher', this)" class="indiv-filter-btn px-4 py-2.5 rounded-xl bg-white border border-slate-200 font-heading font-bold text-xs uppercase tracking-wider text-slate-700 hover:border-jacos-blue transition-all">
                            Teachers
                        </button>
                    </div>
                </div>
            </div>

            <!-- 3.2 Profiles Grid (10 Initial Items + 10 Items per Scroll Down) -->
            <div id="individuality-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                <!-- Rendered via JS from Filament data -->
            </div>

            <!-- Empty State Message (When DB is empty or no search match) -->
            <div id="indiv-empty-state" class="hidden rounded-[2.25rem] bg-gradient-to-b from-slate-50 to-white border-2 border-dashed border-jacos-blueLight2/70 p-10 sm:p-14 text-center shadow-editorial max-w-3xl mx-auto mt-8">
                <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-jacos-indigo to-jacos-blue text-jacos-gold flex items-center justify-center mx-auto shadow-lg border-4 border-white mb-5">
                    <i class="ph-duotone ph-users-three text-4xl"></i>
                </div>
                <h3 class="font-heading font-extrabold text-xl sm:text-2xl text-jacos-indigo">Belum Ada Data Profil yang Ditampilkan</h3>
                <p class="text-slate-500 text-sm mt-2 max-w-lg mx-auto">
                    Silakan tambahkan data prestasi siswa atau guru melalui menu <strong>Celebrating Individuality</strong> di panel Admin Filament, atau atur ulang kata kunci pencarian Anda.
                </p>
            </div>

            <!-- 3.3 Infinite Scroll Trigger Sentinel & Loading Indicator -->
            <div id="infinite-scroll-sentinel" class="mt-14 flex flex-col items-center justify-center py-6">
                <div id="loading-spinner" class="{{ !empty($hasMore) ? 'flex' : 'hidden' }} items-center gap-3 px-6 py-3.5 rounded-full bg-white shadow-editorial border border-slate-200 text-jacos-indigo font-heading font-bold text-xs uppercase tracking-wider">
                    <span class="w-4 h-4 rounded-full border-2 border-jacos-blue border-t-transparent animate-spin"></span>
                    <span>Loading next 10 profiles...</span>
                </div>

                <div id="end-of-results-msg" class="{{ (!empty($hasMore) || empty($initialProfiles) || count($initialProfiles) === 0) ? 'hidden' : 'flex' }} items-center gap-2 text-xs font-heading font-bold uppercase tracking-widest text-slate-400">
                    <i class="ph-fill ph-check-circle text-jacos-blue text-base"></i>
                    <span>All profiles have been loaded</span>
                </div>
            </div>

        </div>
    </section>


    <!-- ==========================================================================
         SECTION 4: STUDENT / TEACHER PROFILE DETAIL MODAL
         ========================================================================== -->
    <div id="indiv-profile-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-jacos-indigo/75 backdrop-blur-sm p-4">
        <div class="bg-white rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl border-2 border-jacos-gold animate-[fadeIn_0.25s_ease-out]">
            <div class="grid grid-cols-1 sm:grid-cols-12">
                <div class="sm:col-span-5 h-64 sm:h-auto relative bg-slate-900">
                    <img id="modal-student-img" src="" alt="JACOS Profile" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo/90 via-transparent to-transparent"></div>
                    <span id="modal-student-tag" class="absolute top-4 left-4 px-3 py-1 rounded bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[11px] uppercase tracking-wider"></span>
                </div>
                <div class="sm:col-span-7 p-6 sm:p-8 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span id="modal-student-role" class="text-xs font-heading font-bold uppercase tracking-widest text-jacos-blue">Celebrating Individuality</span>
                            <button type="button" onclick="closeIndividualityModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center">
                                <i class="ph-bold ph-x"></i>
                            </button>
                        </div>
                        <h3 id="modal-student-name" class="font-heading font-extrabold text-2xl text-jacos-indigo mt-2"></h3>
                        <p id="modal-student-grade" class="text-xs font-heading font-semibold text-jacos-blue mt-0.5"></p>
                        <p id="modal-student-story" class="text-slate-600 text-sm leading-relaxed mt-4"></p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div class="flex gap-2">
                            <button type="button" onclick="modalStepProfile(-1)" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-jacos-blue hover:text-white text-xs font-heading font-bold transition-colors">
                                &larr; Prev
                            </button>
                            <button type="button" onclick="modalStepProfile(1)" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-jacos-blue hover:text-white text-xs font-heading font-bold transition-colors">
                                Next &rarr;
                            </button>
                        </div>
                        <button type="button" onclick="closeIndividualityModal()" class="px-4 py-1.5 rounded-lg bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- ==========================================================================
         SECTION 5: OFFICIAL FOOTER (JACOS 2026 BRAND GUIDELINE COMPLIANT)
         ========================================================================== -->
    <footer id="footer-contact" class="bg-jacos-blue text-white pt-20 pb-12 border-t-4 border-jacos-gold">
        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16">
            
            <!-- Top CTA Strip Inside Footer -->
            <div class="rounded-3xl bg-jacos-indigo p-8 sm:p-10 mb-16 shadow-xl flex flex-col lg:flex-row items-center justify-between gap-6 border border-jacos-indigoLight3">
                <div>
                    <span class="px-3 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider">
                        Admissions 2027/2028
                    </span>
                    <h3 class="font-heading font-extrabold text-2xl sm:text-3xl mt-3">
                        Ready to Experience JACOS Firsthand?
                    </h3>
                    <p class="text-white/90 text-sm sm:text-base mt-1">
                        Schedule a Private School Tour or Free Trial Class for Preschool, Kindergarten, or Primary School.
                    </p>
                </div>
                <div class="flex flex-wrap gap-4 shrink-0">
                    <a href="https://wa.me/6282140000477" target="_blank" rel="noopener noreferrer" class="px-6 py-3.5 rounded-xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-sm uppercase tracking-wider shadow-lg transition-all flex items-center gap-2">
                        <i class="ph-fill ph-whatsapp-logo text-xl"></i>
                        <span>WhatsApp Admissions</span>
                    </a>
                    <a href="{{ url('#') }}" class="px-6 py-3.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-heading font-bold text-sm uppercase tracking-wider transition-all">
                        Explore Programs
                    </a>
                </div>
            </div>

            <!-- 5.2 Main Footer Columns -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12 pb-14 border-b border-white/15">
                
                <!-- Column 1: Reversed White Logo & Mission (4 cols) -->
                <div class="lg:col-span-4 space-y-5">
                    <a href="{{ url('/') }}" class="logo-safe-zone inline-flex items-center gap-3.5">
                        <img src="{{ asset('Asset/LOGO-JACOS.png') }}" alt="Logo JACOS" class="w-16 h-16 object-contain transition-transform duration-300 group-hover:scale-105">
                        <div class="flex flex-col justify-center leading-[1.12] font-heading font-extrabold text-white text-sm tracking-wide">
                            <span>JAKARTA</span>
                            <span>COSMOPOLITE</span>
                            <span>ISLAMIC SCHOOL</span>
                        </div>
                    </a>

                    <p class="text-white/80 text-sm leading-relaxed">
                        <strong>World Class Islamic School</strong> — Nurturing Faith, Building Character, and Inspiring Joyful Learning. Progressive &bull; Islamic &bull; International &bull; Academic &bull; Clean.
                    </p>

                    <div class="flex items-center gap-3 pt-1">
                        <a href="https://jacos.sch.id" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-white/10 hover:bg-jacos-gold hover:text-jacos-indigo flex items-center justify-center transition-colors" title="Official Website jacos.sch.id">
                            <i class="ph-bold ph-globe text-lg"></i>
                        </a>
                        <a href="https://instagram.com/jacos.school" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-white/10 hover:bg-jacos-gold hover:text-jacos-indigo flex items-center justify-center transition-colors" title="Instagram @jacos.school">
                            <i class="ph-bold ph-instagram-logo text-lg"></i>
                        </a>
                        <a href="https://www.youtube.com/@jacos_id" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-white/10 hover:bg-jacos-gold hover:text-jacos-indigo flex items-center justify-center transition-colors" title="YouTube JACOS">
                            <i class="ph-bold ph-youtube-logo text-lg"></i>
                        </a>
                        <a href="https://www.tiktok.com/@jacos_id" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-white/10 hover:bg-jacos-gold hover:text-jacos-indigo flex items-center justify-center transition-colors" title="TikTok @jacos_id">
                            <i class="ph-bold ph-tiktok-logo text-lg"></i>
                        </a>
                    </div>
                </div>

                <!-- Column 2: Navigation Directory (2 cols) -->
                <div class="lg:col-span-2 space-y-3">
                    <h4 class="font-heading font-bold text-xs uppercase tracking-[0.2em] text-jacos-gold">Navigation</h4>
                    <ul class="space-y-2.5 text-sm text-white/80">
                        <li><a href="{{ url('/') }}" class="hover:text-jacos-gold transition-colors">Home</a></li>
                        <li><a href="{{ url('#') }}" class="hover:text-jacos-gold transition-colors">Programs</a></li>
                        <li><a href="{{ url('/news') }}" class="hover:text-jacos-gold transition-colors">News</a></li>
                        <li><a href="{{ url('/career') }}" class="hover:text-jacos-gold transition-colors">Career</a></li>
                        <li><a href="{{ url('/admission') }}" class="hover:text-jacos-gold transition-colors">Admission</a></li>
                    </ul>
                </div>

                <!-- Column 3: Individuality Categories (3 cols) -->
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="font-heading font-bold text-xs uppercase tracking-[0.2em] text-jacos-gold">Celebrating Individuality</h4>
                    <ul class="space-y-2.5 text-sm text-white/80">
                        <li><a href="#all-profiles-directory" onclick="setRoleFilter('all', document.querySelector('.indiv-filter-btn'))" class="hover:text-jacos-gold transition-colors">All Profiles Directory</a></li>
                        <li><a href="#all-profiles-directory" onclick="setRoleFilter('Student', document.querySelectorAll('.indiv-filter-btn')[1])" class="hover:text-jacos-gold transition-colors">Student Achievements</a></li>
                        <li><a href="#all-profiles-directory" onclick="setRoleFilter('Teacher', document.querySelectorAll('.indiv-filter-btn')[2])" class="hover:text-jacos-gold transition-colors">Educator &amp; Teacher Spotlight</a></li>
                        <li><a href="{{ url('/#celebrating-individuality') }}" class="hover:text-jacos-gold transition-colors">Top 10 Homepage Spotlight</a></li>
                    </ul>
                </div>

                <!-- Column 4: Official JACOS Contact Details (3 cols) -->
                <div class="lg:col-span-3 space-y-4">
                    <h4 class="font-heading font-bold text-xs uppercase tracking-[0.2em] text-jacos-gold">Contact Us</h4>
                    <ul class="space-y-3 text-sm text-white/85">
                        <li class="flex items-start gap-3">
                            <i class="ph-fill ph-map-pin text-jacos-gold text-lg shrink-0 mt-0.5"></i>
                            <span><strong class="block font-semibold text-white">Preschool &amp; Kindergarten</strong>Jl. Swadaya Raya No.2, RT.8/RW.1, Duren Sawit, Kec. Duren Sawit, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13440</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="ph-fill ph-map-pin text-jacos-gold text-lg shrink-0 mt-0.5"></i>
                            <span><strong class="block font-semibold text-white">Primary School</strong>Jl. Swadaya Raya No.17, RT.8/RW.1, Duren Sawit, Kec. Duren Sawit, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13440</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="ph-fill ph-phone-call text-jacos-gold text-lg shrink-0"></i>
                            <span>+62 821-4000-0477 / +62 813-7000-244</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="ph-fill ph-envelope-simple text-jacos-gold text-lg shrink-0"></i>
                            <span>admission@jacos.id</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="ph-fill ph-globe text-jacos-gold text-lg shrink-0"></i>
                            <span>jacos.sch.id</span>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- 5.3 Bottom Copyright -->
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-white/60 gap-4">
                <p>© 2026 Jakarta Cosmopolite Islamic School (JACOS). All Rights Reserved.</p>
                <div class="flex items-center gap-2">
                    <span>JACOS 2026 Identity System:</span>
                    <span class="w-8 h-2.5 rounded-full bg-jacos-blue inline-block"></span>
                    <span class="w-5 h-2.5 rounded-full bg-white inline-block"></span>
                    <span class="w-3 h-2.5 rounded-full bg-jacos-indigoLight1 border border-white/30 inline-block"></span>
                    <span class="w-2 h-2.5 rounded-full bg-jacos-gold inline-block"></span>
                </div>
            </div>

        </div>
    </footer>


    <!-- ==========================================================================
         SECTION 6: JAVASCRIPT CONTROLLERS (MURNI DATA DARI ADMIN + INFINITE SCROLL)
         ========================================================================== -->
    <script>
        // ----------------------------------------------------------------------
        // 1. NAVBAR SCROLL BEHAVIOR
        // ----------------------------------------------------------------------
        const mainNavbar = document.getElementById('main-navbar');
        const navbarLogoText = document.getElementById('navbar-logo-text');
        const navItems = document.querySelectorAll('.nav-item');
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenuDrawer = document.getElementById('mobile-menu-drawer');

        function updateNavbarOnScroll() {
            if (!mainNavbar) return;
            if (window.scrollY > 40) {
                mainNavbar.classList.add('navbar-scrolled', 'bg-white', 'shadow-nav', 'py-3');
                mainNavbar.classList.remove('bg-gradient-to-b', 'from-black/80', 'via-black/40', 'to-transparent', 'py-4', 'lg:py-5');
                if (navbarLogoText) {
                    navbarLogoText.classList.remove('text-white');
                    navbarLogoText.classList.add('text-jacos-blue');
                }
                navItems.forEach(link => {
                    link.classList.remove('text-white', 'hover:text-jacos-gold');
                    link.classList.add('text-jacos-indigo', 'hover:text-jacos-blue');
                });
                if (mobileMenuBtn) {
                    mobileMenuBtn.classList.remove('text-white', 'hover:bg-white/15');
                    mobileMenuBtn.classList.add('text-jacos-indigo', 'hover:bg-slate-100');
                }
            } else {
                mainNavbar.classList.remove('navbar-scrolled', 'bg-white', 'shadow-nav', 'py-3');
                mainNavbar.classList.add('bg-gradient-to-b', 'from-black/80', 'via-black/40', 'to-transparent', 'py-4', 'lg:py-5');
                if (navbarLogoText) {
                    navbarLogoText.classList.add('text-white');
                    navbarLogoText.classList.remove('text-jacos-blue');
                }
                navItems.forEach(link => {
                    link.classList.add('text-white', 'hover:text-jacos-gold');
                    link.classList.remove('text-jacos-indigo', 'hover:text-jacos-blue');
                });
                if (mobileMenuBtn) {
                    mobileMenuBtn.classList.add('text-white', 'hover:bg-white/15');
                    mobileMenuBtn.classList.remove('text-jacos-indigo', 'hover:bg-slate-100');
                }
            }
        }

        window.addEventListener('scroll', updateNavbarOnScroll);
        window.addEventListener('load', updateNavbarOnScroll);

        if (mobileMenuBtn && mobileMenuDrawer) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenuDrawer.classList.toggle('hidden');
            });
        }
        document.querySelectorAll('.mobile-nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (mobileMenuDrawer) mobileMenuDrawer.classList.add('hidden');
            });
        });

        // ----------------------------------------------------------------------
        // 2. DATA STORE (MURNI DARI ADMIN FILAMENT, TANPA FALLBACK STATIS)
        // ----------------------------------------------------------------------
        let loadedProfiles = @json($initialProfiles ?? []);
        let currentPage = 1;
        let hasMorePages = @json($hasMore ?? false);
        let isFetching = false;
        let activeRoleFilter = 'all';
        let activeModalIdx = 0;

        const gridContainer = document.getElementById('individuality-grid');
        const loadedCountBadge = document.getElementById('loaded-count-badge');
        const totalCountBadge = document.getElementById('total-count-badge');
        const loadingSpinner = document.getElementById('loading-spinner');
        const endOfResultsMsg = document.getElementById('end-of-results-msg');

        function buildProfileCard(profile, index) {
            const roleType = profile.role_type || 'Student';
            const roleBadgeClass = roleType === 'Teacher'
                ? 'bg-jacos-gold text-jacos-indigo'
                : 'bg-jacos-blue text-white';

            return `
                <article data-role="${roleType}"
                         data-name="${(profile.name || '').toLowerCase()}"
                         data-grade="${(profile.grade || '').toLowerCase()}"
                         data-story="${(profile.story || '').toLowerCase()}"
                         onclick="openIndividualityModal(${index})"
                         class="indiv-card-item bg-white rounded-[2rem] shadow-editorial border border-slate-100 hover:border-jacos-blue overflow-hidden flex flex-col justify-between group transition-all duration-500 hover:-translate-y-2 cursor-pointer">
                    <div>
                        <!-- Framed Photo Container matching Homepage Nottingham Style -->
                        <div class="relative h-80 bg-[#0D72B5] p-[7px] border-b border-[#2F3181]">
                            <div class="relative w-full h-full overflow-hidden bg-jacos-indigo rounded-[1.4rem]">
                                <img src="${profile.img}" 
                                     alt="${profile.name}" 
                                     class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105"
                                     onerror="this.src='https://placehold.co/700x900/2F3181/FFD225?text=JACOS'">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent"></div>

                                <!-- Top-Left Vertical Ribbon Tag -->
                                <div class="absolute top-0 left-0 bg-[#0D72B5]/95 text-white px-1.5 py-2.5 shadow-md">
                                    <span class="indiv-vertical-tag block font-heading font-bold text-[10px] sm:text-[11px] tracking-wider uppercase text-jacos-gold">
                                        ${profile.tag || '2026'}
                                    </span>
                                </div>

                                <!-- Top-Right Role & Homepage Status Badges -->
                                <div class="absolute top-3.5 right-3.5 flex flex-col items-end gap-1.5">
                                    <span class="px-3 py-1 rounded-full ${roleBadgeClass} font-heading font-extrabold text-[10px] uppercase tracking-wider shadow">
                                        ${roleType}
                                    </span>
                                    ${profile.is_active ? `
                                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/95 text-white font-heading font-bold text-[9px] uppercase tracking-wider shadow">
                                            Top 10 Homepage
                                        </span>
                                    ` : ''}
                                </div>

                                <!-- Bottom Name & Grade Inside Photo -->
                                <div class="absolute bottom-4 left-4 right-4">
                                    <h3 class="font-heading font-extrabold text-white text-lg sm:text-xl leading-snug drop-shadow">
                                        ${profile.name}
                                    </h3>
                                    <p class="font-heading font-semibold text-jacos-gold text-xs mt-1 truncate">
                                        ${profile.grade || ''}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Story Excerpt -->
                        <div class="p-6">
                            <p class="font-body text-slate-600 text-sm leading-relaxed line-clamp-3">
                                ${profile.story || ''}
                            </p>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="font-heading font-extrabold text-xs uppercase tracking-wider text-jacos-blue group-hover:text-jacos-indigo transition-colors">
                            Read Full Story &raquo;
                        </span>
                        <span class="w-8 h-8 rounded-xl bg-slate-100 group-hover:bg-jacos-gold text-jacos-indigo flex items-center justify-center transition-colors">
                            <i class="ph-bold ph-arrow-up-right text-sm"></i>
                        </span>
                    </div>
                </article>
            `;
        }

        function renderInitialGrid() {
            if (!gridContainer) return;
            gridContainer.innerHTML = loadedProfiles.map((p, idx) => buildProfileCard(p, idx)).join('');
            if (loadedCountBadge) loadedCountBadge.textContent = loadedProfiles.length;
            applyClientFilter();
        }

        // ----------------------------------------------------------------------
        // 3. INFINITE SCROLL FETCHER (LOADS NEXT 10 PROFILES ON SCROLL DOWN)
        // ----------------------------------------------------------------------
        async function fetchNextTenProfiles() {
            if (!hasMorePages || isFetching) return;
            isFetching = true;

            if (loadingSpinner) {
                loadingSpinner.classList.remove('hidden');
                loadingSpinner.classList.add('flex');
            }

            try {
                const nextPage = currentPage + 1;
                const response = await fetch(`{{ url('/celebrating-individuality') }}?page=${nextPage}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (result.data && result.data.length > 0) {
                    const startIdx = loadedProfiles.length;
                    loadedProfiles = loadedProfiles.concat(result.data);

                    const newCardsHtml = result.data.map((p, idx) => buildProfileCard(p, startIdx + idx)).join('');
                    gridContainer.insertAdjacentHTML('beforeend', newCardsHtml);

                    currentPage = nextPage;
                    hasMorePages = result.has_more;

                    if (loadedCountBadge) loadedCountBadge.textContent = loadedProfiles.length;
                    applyClientFilter();
                } else {
                    hasMorePages = false;
                }
            } catch (error) {
                console.error('Failed to load next 10 profiles:', error);
            } finally {
                isFetching = false;
                if (!hasMorePages) {
                    if (loadingSpinner) {
                        loadingSpinner.classList.add('hidden');
                        loadingSpinner.classList.remove('flex');
                    }
                    if (endOfResultsMsg && loadedProfiles.length > 0) {
                        endOfResultsMsg.classList.remove('hidden');
                        endOfResultsMsg.classList.add('flex');
                    }
                }
            }
        }

        // ----------------------------------------------------------------------
        // 4. FILTER BY ROLE (STUDENT / TEACHER) & KEYWORD SEARCH
        // ----------------------------------------------------------------------
        function setRoleFilter(role, btnEl) {
            activeRoleFilter = role;
            document.querySelectorAll('.indiv-filter-btn').forEach(btn => btn.classList.remove('active'));
            if (btnEl) btnEl.classList.add('active');
            applyClientFilter();
        }

        function applyClientFilter() {
            const query = (document.getElementById('indiv-search-input')?.value || '').toLowerCase().trim();
            const cards = document.querySelectorAll('.indiv-card-item');
            let visibleCount = 0;

            cards.forEach(card => {
                const role = card.getAttribute('data-role') || 'Student';
                const name = card.getAttribute('data-name') || '';
                const grade = card.getAttribute('data-grade') || '';
                const story = card.getAttribute('data-story') || '';

                const matchRole = (activeRoleFilter === 'all') || (role === activeRoleFilter);
                const matchSearch = !query || name.includes(query) || grade.includes(query) || story.includes(query);

                if (matchRole && matchSearch) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            const emptyState = document.getElementById('indiv-empty-state');
            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }
        }

        // ----------------------------------------------------------------------
        // 5. MODAL READER CONTROLLER
        // ----------------------------------------------------------------------
        function openIndividualityModal(index) {
            const profile = loadedProfiles[index];
            if (!profile) return;
            activeModalIdx = index;

            document.getElementById('modal-student-img').src = profile.img;
            document.getElementById('modal-student-tag').textContent = profile.tag || '2026';
            document.getElementById('modal-student-role').textContent = `${profile.role_type || 'Student'} Achievement`;
            document.getElementById('modal-student-name').textContent = profile.name;
            document.getElementById('modal-student-grade').textContent = profile.grade || '';
            document.getElementById('modal-student-story').textContent = profile.story || '';

            const modal = document.getElementById('indiv-profile-modal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeIndividualityModal() {
            const modal = document.getElementById('indiv-profile-modal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        function modalStepProfile(step) {
            const total = loadedProfiles.length;
            if (total === 0) return;
            const nextIndex = (activeModalIdx + step + total) % total;
            openIndividualityModal(nextIndex);
        }

        // ----------------------------------------------------------------------
        // 6. INITIALIZE SCROLL-REVEAL & INFINITE SCROLL OBSERVER
        // ----------------------------------------------------------------------
        function initSmoothScrollReveal() {
            const revealElements = document.querySelectorAll('.reveal-on-scroll');
            if (!('IntersectionObserver' in window)) {
                revealElements.forEach(el => el.classList.add('is-visible'));
                return;
            }
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                    }
                });
            }, { threshold: 0.12 });
            revealElements.forEach(el => observer.observe(el));
        }

        window.addEventListener('DOMContentLoaded', () => {
            renderInitialGrid();
            initSmoothScrollReveal();

            const sentinel = document.getElementById('infinite-scroll-sentinel');
            if ('IntersectionObserver' in window && sentinel) {
                const infiniteObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting && hasMorePages && !isFetching) {
                            fetchNextTenProfiles();
                        }
                    });
                }, {
                    rootMargin: '0px 0px 280px 0px'
                });

                infiniteObserver.observe(sentinel);
            }
        });

        document.addEventListener('click', function (e) {
            const link = e.target.closest('a, button');
            if (!link) return;
            const text = (link.innerText || '').toLowerCase();
            const href = (link.getAttribute('href') || '').toLowerCase();

            let btnType = null;
            if (text.includes('apply') || text.includes('register') || href.includes('/admission')) {
                btnType = 'Apply Now';
            } else if (text.includes('contact') || text.includes('whatsapp') || href.includes('wa.me')) {
                btnType = 'Contact Us';
            }

            if (btnType && navigator.sendBeacon) {
                const data = new FormData();
                data.append('_token', '{{ csrf_token() }}');
                data.append('button_name', btnType);
                data.append('page_path', window.location.pathname);
                navigator.sendBeacon('{{ route("track.analytic") }}', data);
            }
        });
    </script>
    @includeIf('partials.trilingual')
@include('partials.wa-float')
</body>
</html>