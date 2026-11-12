<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Programs | Jakarta Cosmopolite Islamic School (JACOS)</title>
    <meta name="description" content="Explore JACOS Education Levels: Preschool (P1 & P2), Kindergarten (K1 & K2), and Primary School (Coming Soon), plus our International Curriculum and Play Based Facilities.">
    <link rel="icon" type="image/png" href="Asset/LOGO-JACOS.png">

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
         03. CUSTOM CSS (NAVBAR STATES, NHS WATERMARK, SMOOTH REVEAL ANIMATION)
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

        /* Logo Minimum Clear Space (1X Safe Zone per Page 5 of Brand Guideline) */
        .logo-safe-zone {
            padding: 0.35rem 0.5rem;
        }

        /* ----------------------------------------------------------------------
           A. NAVBAR UNDERLINE STYLING (MATCHING WIREFRAME & NOTTINGHAM STYLE)
           ---------------------------------------------------------------------- */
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

        /* When Scrolled (White Background State) */
        header.navbar-scrolled .nav-link-underlined::after {
            background-color: rgba(13, 114, 181, 0.28);
        }
        header.navbar-scrolled .nav-link-underlined:hover::after,
        header.navbar-scrolled .nav-link-underlined.active-nav::after {
            height: 2.5px;
            background-color: #0D72B5;
        }

        /* Bottom Hero Quick Links */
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

        /* ----------------------------------------------------------------------
           B. NOTTINGHAM HIGH SCHOOL WATERMARK PATTERN BACKGROUND
           ---------------------------------------------------------------------- */
        .nhs-watermark-bg {
            background-color: #F4F5F8;
            background-image: url("data:image/svg+xml,%3Csvg width='84' height='84' viewBox='0 0 84 84' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%230D72B5' stroke-width='1.2' stroke-opacity='0.07'%3E%3Cpath d='M42 14L22 22v20c0 16 20 26 20 28 0-2 20-12 20-28V22L42 14z'/%3E%3Ccircle cx='42' cy='34' r='6'/%3E%3Cpath d='M30 48c8-6 16-6 24 0'/%3E%3C/g%3E%3C/svg%3E");
        }

        /* ----------------------------------------------------------------------
           C. SMOOTH SCROLL-REVEAL ANIMATIONS (INTERSECTION OBSERVER)
           ---------------------------------------------------------------------- */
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
        .reveal-delay-100 { transition-delay: 100ms; }
        .reveal-delay-200 { transition-delay: 200ms; }
        .reveal-delay-300 { transition-delay: 300ms; }
        .reveal-delay-400 { transition-delay: 400ms; }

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
                <a href="{{ url('/') }}" data-i18n="nav.home" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Home
                </a>

                <!-- Programs Dropdown (AKTIF) -->
                <div class="relative group">
                    <a href="{{ url('/programs') }}" class="nav-item nav-link-underlined active-nav text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors inline-flex items-center gap-1.5">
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
                    <button type="button" onclick="const sub = document.getElementById('mobile-programs-submenu'); const icon = document.getElementById('mobile-programs-icon'); sub.classList.toggle('hidden'); icon.classList.toggle('rotate-180');" class="w-full py-2 flex items-center justify-between text-left text-jacos-blue font-extrabold focus:outline-none">
                        <span data-i18n="nav.programs">Programs</span>
                        <i id="mobile-programs-icon" class="ph-bold ph-caret-down text-xs transition-transform duration-300"></i>
                    </button>
                    <div id="mobile-programs-submenu" class="pl-4 mt-2 mb-1 space-y-2.5 border-l-2 border-jacos-gold">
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
                <a href="https://wa.me/6282140000477" target="_blank" rel="noopener noreferrer" data-i18n="nav.contact" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Contact Us</a>
            </div>
        </div>
    </header>


    <!-- ==========================================================================
         SECTION 2: PROGRAMS HERO BANNER (NOTTINGHAM HIGH SCHOOL INNER PAGE STYLE)
         ========================================================================== -->
    <section id="programs-hero" class="relative w-full h-[64vh] min-h-[650px] max-h-[660px] flex flex-col justify-between overflow-hidden bg-slate-900">
        
        <!-- 2.1 Background Image & Editorial Gradient -->
        <div class="absolute inset-0 z-0">
            <img src="Asset/Programs Background.png" 
                 alt="JACOS Academic Programs" 
                 class="w-full h-full object-cover object-center scale-100 animate-[pulse_16s_ease-in-out_infinite]"
                 onerror="this.src='https://placehold.co/1920x900/2F3181/FFD225?text=JACOS+Academic+Programs'">
            <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-jacos-indigo/65 to-jacos-indigo/95"></div>
        </div>

        <!-- Top Spacer for Fixed Navbar -->
        <div class="h-24 relative z-10"></div>

        <!-- 2.2 Center Hero Heading & Breadcrumb -->
        <div class="relative z-10 max-w-4xl mx-auto px-6 text-center text-white my-auto">
            <h1 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl leading-[1.12] tracking-tight">
                Academic Pathways &amp; <span class="text-jacos-gold">Excellence</span>
            </h1>
            <p class="font-body text-white/90 text-sm sm:text-lg max-w-2xl mx-auto mt-4 leading-relaxed">
                Nurturing a globally competitive Islamic generation through progressive stages of learning, world class curriculum integration, and joyful play based discovery.
            </p>
        </div>

        <!-- 2.3 Bottom Quick Section Anchors -->
        <div class="relative z-10 w-full pb-8 pt-8 bg-gradient-to-t from-black/85 via-black/40 to-transparent">
            <div class="max-w-7xl mx-auto px-6 flex flex-wrap items-center justify-center gap-8 sm:gap-16">
                <a href="#education-levels" class="hero-bottom-link text-white hover:text-jacos-gold font-heading font-semibold text-sm sm:text-base tracking-wide transition-colors flex items-center gap-2 group">
                    <span>JACOS Education Levels</span>
                    <i class="ph-bold ph-arrow-down-right text-sm text-jacos-gold group-hover:translate-x-0.5 group-hover:translate-y-0.5 transition-transform"></i>
                </a>
                <a href="#what-we-offers" class="hero-bottom-link text-white hover:text-jacos-gold font-heading font-semibold text-sm sm:text-base tracking-wide transition-colors flex items-center gap-2 group">
                    <span>What We Offers?</span>
                    <i class="ph-bold ph-arrow-down-right text-sm text-jacos-gold group-hover:translate-x-0.5 group-hover:translate-y-0.5 transition-transform"></i>
                </a>
            </div>
        </div>

    </section>


    <!-- ==========================================================================
         SECTION 3: JACOS EDUCATION LEVELS (3 CARDS)
          CATATAN UNTUK EDIT KATA-KATA:
         Sekarang SEMUA teks kartu & pop-up modal berada langsung di dalam HTML
         di bawah ini (tidak ada lagi teks duplikat di JavaScript).
         Jika Anda mengubah teks di dalam <article>, tampilan kartu DAN modal
         akan otomatis ikut berubah!
         ========================================================================== -->
    <section id="education-levels" class="py-24 lg:py-32 bg-white relative overflow-hidden">
        <!-- Decorative Brand Blurs -->
        <div class="absolute top-16 left-0 w-96 h-96 bg-jacos-blueLight3/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-16 right-0 w-96 h-96 bg-jacos-goldLight3/30 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10">
            
            <!-- 3.1 Section Title & Editorial Intro (SILAKAN UBAH TEKS JUDUL DI SINI) -->
            <div class="reveal-on-scroll max-w-3xl mx-auto text-center mb-16 lg:mb-20">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-jacos-indigo text-jacos-gold font-heading font-extrabold text-xs uppercase tracking-[0.2em] mb-4">
                    <span class="w-2 h-2 rounded-full bg-jacos-gold"></span>
                    <span>Educational Stages</span>
                </div>
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-jacos-indigo leading-tight">
                    JACOS <span class="text-jacos-blue">Education Levels</span>
                </h2>
                <p class="font-body text-slate-600 text-base sm:text-lg leading-relaxed mt-4">
                    Tailored developmental pathways designed to nurture faith, noble character, trilingual communication, and intellectual curiosity at every stage of your child's growth.
                </p>
            </div>

            <!-- 3.2 Three Cards Grid: Preschool (P1 & P2) | Kindergarten (K1 & K2) | Primary School (Coming Soon) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-10 items-stretch">

                <!-- ==============================================================
                     CARD 1: PRESCHOOL (P1 & P2) - PRESCHOOL CLASS
                     (Ubah kata-kata langsung pada elemen di bawah ini)
                     ============================================================== -->
                <article id="card-level-preschool" class="reveal-on-scroll reveal-delay-100 bg-white rounded-[2rem] shadow-editorial border border-slate-100 hover:border-jacos-blue/50 overflow-hidden flex flex-col justify-between group transition-all duration-500 hover:-translate-y-2">
                    <div>
                        <!-- Top Image Header -->
                        <div class="relative h-64 overflow-hidden bg-slate-900">
                            <img src="https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=900&q=85" 
                                 alt="Preschool (P1 & P2) Preschool Class" 
                                 class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-110"
                                 onerror="this.src='https://placehold.co/800x500/0D72B5/FFFFFF?text=Preschool+(P1+%26+P2)'">
                            <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo/90 via-jacos-indigo/25 to-transparent"></div>

                            <!-- Top Status & Age Badges -->
                            <div class="absolute top-4 left-4 right-4 flex items-center justify-between gap-2">
                                <span data-modal-badge class="px-3.5 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[11px] uppercase tracking-wider shadow">
                                    Ages 2.5 – 4 Years
                                </span>
                                <span class="px-3 py-1 rounded-full bg-emerald-500/90 backdrop-blur-sm text-white font-heading font-bold text-[11px] uppercase tracking-wider flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-ping"></span>
                                    <span>Open Enrollment</span>
                                </span>
                            </div>

                            <!-- Bottom Subtitle inside Image -->
                            <div class="absolute bottom-4 left-6 right-6">
                                <span class="inline-block px-3 py-0.5 rounded bg-jacos-blue text-white font-heading font-bold text-[11px] uppercase tracking-widest">
                                    Preschool Class
                                </span>
                            </div>
                        </div>

                        <!-- Card Body Content (EDIT TEKS PRESCHOOL DI SINI) -->
                        <div class="p-7 sm:p-8">
                            <h3 data-modal-title class="font-heading font-extrabold text-2xl sm:text-[26px] text-jacos-indigo leading-snug group-hover:text-jacos-blue transition-colors">
                                Preschool (P1 &amp; P2)
                            </h3>
                            <p data-modal-subtitle class="font-heading font-bold text-xs uppercase tracking-widest text-jacos-blue mt-1">
                                Preschool Class &bull; Early Sensory &amp; Faith Foundation
                            </p>

                            <p data-modal-desc class="font-body text-slate-600 text-sm sm:text-[15px] leading-relaxed mt-4">
                                A warm, secure "second home" where young learners take their first joyful steps into social interaction, sensory discovery, motor coordination, and loving Islamic habits.
                            </p>

                            <!-- Class Schedule & Key Focus List -->
                            <ul data-modal-list class="mt-6 pt-5 border-t border-slate-100 space-y-3 text-xs sm:text-sm text-slate-700">
                                <li data-modal-schedule class="flex items-start gap-2.5">
                                    <i class="ph-fill ph-clock text-jacos-blue text-lg shrink-0 mt-0.5"></i>
                                    <span><strong>Class Schedule:</strong> Monday – Friday (08:00 – 11:00 WIB)</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <i class="ph-fill ph-book-open-text text-jacos-blue text-lg shrink-0 mt-0.5"></i>
                                    <span><strong>Islamic Habit:</strong> Daily Du'a, short Juz 30 Surahs &amp; Prophetic Adab</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <i class="ph-fill ph-hand-heart text-jacos-blue text-lg shrink-0 mt-0.5"></i>
                                    <span><strong>Core Focus:</strong> Fine &amp; gross motor skills, sensory play &amp; trilingual exposure</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Card Footer CTA -->
                    <div class="px-7 pb-7 sm:px-8 sm:pb-8 pt-2">
                        <button type="button" onclick="openLevelDetailFromCard('card-level-preschool')" class="w-full py-3.5 px-5 rounded-xl bg-jacos-blue hover:bg-jacos-indigo text-white font-heading font-extrabold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2 shadow-md">
                            <span>Explore Preschool Class</span>
                            <i class="ph-bold ph-arrow-right text-sm"></i>
                        </button>
                    </div>
                </article>

                <!-- ==============================================================
                     CARD 2: KINDERGARTEN (K1 & K2) - KINDERGARTEN CLASS
                     (Ubah kata-kata langsung pada elemen di bawah ini)
                     ============================================================== -->
                <article id="card-level-kindergarten" class="reveal-on-scroll reveal-delay-200 bg-white rounded-[2rem] shadow-editorial border border-slate-100 hover:border-jacos-blue/50 overflow-hidden flex flex-col justify-between group transition-all duration-500 hover:-translate-y-2">
                    <div>
                        <!-- Top Image Header -->
                        <div class="relative h-64 overflow-hidden bg-slate-900">
                            <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=900&q=85" 
                                 alt="Kindergarten (K1 & K2) Kindergarten Class" 
                                 class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-110"
                                 onerror="this.src='https://placehold.co/800x500/0D72B5/FFFFFF?text=Kindergarten+(K1+%26+K2)'">
                            <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo/90 via-jacos-indigo/25 to-transparent"></div>

                            <!-- Top Status & Age Badges -->
                            <div class="absolute top-4 left-4 right-4 flex items-center justify-between gap-2">
                                <span data-modal-badge class="px-3.5 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[11px] uppercase tracking-wider shadow">
                                    Ages 4 – 6 Years
                                </span>
                                <span class="px-3 py-1 rounded-full bg-emerald-500/90 backdrop-blur-sm text-white font-heading font-bold text-[11px] uppercase tracking-wider flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-ping"></span>
                                    <span>Open Enrollment</span>
                                </span>
                            </div>

                            <!-- Bottom Subtitle inside Image -->
                            <div class="absolute bottom-4 left-6 right-6">
                                <span class="inline-block px-3 py-0.5 rounded bg-jacos-blue text-white font-heading font-bold text-[11px] uppercase tracking-widest">
                                    Kindergarten Class
                                </span>
                            </div>
                        </div>

                        <!-- Card Body Content (EDIT TEKS KINDERGARTEN DI SINI) -->
                        <div class="p-7 sm:p-8">
                            <h3 data-modal-title class="font-heading font-extrabold text-2xl sm:text-[26px] text-jacos-indigo leading-snug group-hover:text-jacos-blue transition-colors">
                                Kindergarten (K1 &amp; K2)
                            </h3>
                            <p data-modal-subtitle class="font-heading font-bold text-xs uppercase tracking-widest text-jacos-blue mt-1">
                                Kindergarten Class &bull; Character &amp; Primary Readiness
                            </p>

                            <p data-modal-desc class="font-body text-slate-600 text-sm sm:text-[15px] leading-relaxed mt-4">
                                Empowering curious young minds with structured phonics, early numeracy, hands on science discovery, active trilingual conversation, and joyful Tahfiz Al-Qur'an.
                            </p>

                            <!-- Class Schedule & Key Focus List -->
                            <ul data-modal-list class="mt-6 pt-5 border-t border-slate-100 space-y-3 text-xs sm:text-sm text-slate-700">
                                <li data-modal-schedule class="flex items-start gap-2.5">
                                    <i class="ph-fill ph-clock text-jacos-blue text-lg shrink-0 mt-0.5"></i>
                                    <span><strong>Class Schedule:</strong> Monday – Friday (07:30 – 12:15 WIB)</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <i class="ph-fill ph-book-bookmark text-jacos-blue text-lg shrink-0 mt-0.5"></i>
                                    <span><strong>Qur'anic Target:</strong> Juz 30 Tahfiz, Iqra/Tilawah &amp; Islamic Leadership</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <i class="ph-fill ph-atom text-jacos-blue text-lg shrink-0 mt-0.5"></i>
                                    <span><strong>Core Focus:</strong> Trilingual literacy, Little Scientists STEAM &amp; Primary readiness</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Card Footer CTA -->
                    <div class="px-7 pb-7 sm:px-8 sm:pb-8 pt-2">
                        <button type="button" onclick="openLevelDetailFromCard('card-level-kindergarten')" class="w-full py-3.5 px-5 rounded-xl bg-jacos-blue hover:bg-jacos-indigo text-white font-heading font-extrabold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2 shadow-md">
                            <span>Explore Kindergarten Class</span>
                            <i class="ph-bold ph-arrow-right text-sm"></i>
                        </button>
                    </div>
                </article>

                <!-- ==============================================================
                     CARD 3: PRIMARY SCHOOL (COMING SOON)
                     (Ubah kata-kata langsung pada elemen di bawah ini)
                     ============================================================== -->
                <article id="card-level-primary" class="reveal-on-scroll reveal-delay-300 bg-gradient-to-b from-jacos-indigo via-jacos-indigo to-[#1E205E] text-white rounded-[2rem] shadow-editorial border-2 border-jacos-gold overflow-hidden flex flex-col justify-between group transition-all duration-500 hover:-translate-y-2 relative">
                    <div>
                        <!-- Top Image Header -->
                        <div class="relative h-64 overflow-hidden bg-slate-900">
                            <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=900&q=85" 
                                 alt="JACOS Primary School (Coming Soon)" 
                                 class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-110 opacity-85"
                                 onerror="this.src='https://placehold.co/800x500/2F3181/FFD225?text=Primary+School+(Coming+Soon)'">
                            <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo via-jacos-indigo/45 to-black/30"></div>

                            <!-- Top Status & Age Badges -->
                            <div class="absolute top-4 left-4 right-4 flex items-center justify-between gap-2">
                                <span data-modal-badge class="px-3.5 py-1 rounded-full bg-white/15 backdrop-blur-md text-white border border-white/25 font-heading font-extrabold text-[11px] uppercase tracking-wider">
                                    Ages 6 – 12 Years (Grades 1–6)
                                </span>
                                <span class="px-3.5 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[11px] uppercase tracking-wider shadow-gold-glow flex items-center gap-1.5">
                                    <i class="ph-fill ph-sparkle"></i>
                                    <span>Academic Year 2027/2028</span>
                                </span>
                            </div>

                            <!-- Bottom Subtitle inside Image -->
                            <div class="absolute bottom-4 left-6 right-6">
                                <span class="inline-block px-3 py-0.5 rounded bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[11px] uppercase tracking-widest">
                                    Grades 1 – 6 &bull; Elementary
                                </span>
                            </div>
                        </div>

                        <!-- Card Body Content (EDIT TEKS PRIMARY SCHOOL DI SINI) -->
                        <div class="p-7 sm:p-8">
                            <div class="flex items-center justify-between gap-2">
                                <h3 data-modal-title class="font-heading font-extrabold text-2xl sm:text-[26px] text-white leading-snug">
                                    Primary School Academic Year 2027/2028
                                </h3>
                            </div>
                            <p data-modal-subtitle class="font-heading font-bold text-xs uppercase tracking-widest text-jacos-gold mt-1">
                                World Class Islamic Elementary School
                            </p>

                            <p data-modal-desc class="font-body text-white/85 text-sm sm:text-[15px] leading-relaxed mt-4">
                                Expanding the JACOS vision into a full day elementary school integrating Qur'anic scholarship, advanced STEAM laboratories, and international Olympiad mentorship.
                            </p>

                            <!-- Future Highlights List -->
                            <ul data-modal-list class="mt-6 pt-5 border-t border-white/15 space-y-3 text-xs sm:text-sm text-white/90">
                                <li class="flex items-start gap-2.5">
                                    <i class="ph-fill ph-shield-star text-jacos-gold text-lg shrink-0 mt-0.5"></i>
                                    <span><strong>Character Community:</strong> Cross grade JACOS House System &amp; Leadership</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <i class="ph-fill ph-buildings text-jacos-gold text-lg shrink-0 mt-0.5"></i>
                                    <span><strong>Modern Campus:</strong> Dedicated Primary wing with Smart Classrooms &amp; Labs</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Card Footer CTA -->
                    <div class="px-7 pb-7 sm:px-8 sm:pb-8 pt-2">
                        <button type="button" onclick="openLevelDetailFromCard('card-level-primary')" class="w-full py-3.5 px-5 rounded-xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2 shadow-lg">
                            <span>Preview &amp; Join Waiting List</span>
                            <i class="ph-bold ph-bell-ringing text-sm"></i>
                        </button>
                    </div>
                </article>

            </div>
        </div>
    </section>


    <!-- ==========================================================================
         SECTION 4: WHAT WE OFFERS? (4 CARDS)
         1. International Curriculum
         2. Early Education Expert
         3. Play Based Facility
         4. Excellent Extracurricullar Program
         ========================================================================== -->
    <section id="what-we-offers" class="py-24 lg:py-32 nhs-watermark-bg border-t border-slate-200/80 relative overflow-hidden">
        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10">
            
            <!-- 4.1 Section Header -->
            <div class="reveal-on-scroll max-w-3xl mx-auto text-center mb-16 lg:mb-20">
                <div class="inline-flex justify-center mb-3">
                    <img src="Asset/LOGO-JACOS.png" alt="" class="w-16 h-16 object-contain transition-transform duration-300 group-hover:scale-105">
                </div>

                <div class="block">
                    <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-jacos-blue/10 text-jacos-blue font-heading font-extrabold text-xs uppercase tracking-[0.2em] mb-3">
                        The JACOS Advantage
                    </span>
                </div>

                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-jacos-indigo leading-tight">
                    What We <span class="text-jacos-blue">Offers?</span>
                </h2>
                <p class="font-body text-slate-600 text-base sm:text-lg leading-relaxed mt-4">
                    Every element of Jakarta Cosmopolite Islamic School is thoughtfully crafted to deliver a world class Islamic educational experience in a safe, joyful, and inspiring environment.
                </p>
            </div>

            <!-- 4.2 Four Feature Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-7 lg:gap-8">

                <!-- OFFER CARD 01: International Curriculum -->
                <article class="reveal-on-scroll reveal-delay-100 bg-white rounded-3xl p-7 sm:p-8 shadow-editorial border border-slate-100 hover:border-jacos-blue transition-all duration-500 flex flex-col justify-between group hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-jacos-blue to-jacos-indigo"></div>

                    <div>
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-14 h-14 rounded-2xl bg-jacos-blue/10 group-hover:bg-jacos-blue text-jacos-blue group-hover:text-white flex items-center justify-center transition-colors duration-300 shadow-sm">
                                <i class="ph-fill ph-globe-hemisphere-east text-3xl"></i>
                            </div>
                            <span class="font-heading font-extrabold text-2xl text-slate-200 group-hover:text-jacos-gold transition-colors">
                                01
                            </span>
                        </div>

                        <span class="text-[11px] font-heading font-bold uppercase tracking-widest text-jacos-blue">
                            Global &amp; Islamic Standard
                        </span>
                        <h3 class="font-heading font-extrabold text-xl text-jacos-indigo mt-1.5 leading-snug">
                            International Curriculum
                        </h3>

                        <p class="font-body text-slate-600 text-sm leading-relaxed mt-3.5">
                            A holistic synthesis of global STEAM standards, active trilingual immersion (English, Arabic &amp; Bahasa Indonesia), and authentic Islamic education rooted in the Qur'an and Sunnah.
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100">
                        <ul class="space-y-2 text-xs font-heading font-semibold text-jacos-indigoLight1">
                            <li class="flex items-center gap-2">
                                <i class="ph-bold ph-check text-jacos-blue"></i>
                                <span>Qur'an, Sunnah &amp; STEAM</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <i class="ph-bold ph-check text-jacos-blue"></i>
                                <span>Trilingual Daily Communication</span>
                            </li>
                        </ul>
                    </div>
                </article>

                <!-- OFFER CARD 02: Early Education Expert -->
                <article class="reveal-on-scroll reveal-delay-200 bg-white rounded-3xl p-7 sm:p-8 shadow-editorial border border-slate-100 hover:border-jacos-blue transition-all duration-500 flex flex-col justify-between group hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-jacos-indigo to-jacos-blue"></div>

                    <div>
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-14 h-14 rounded-2xl bg-jacos-indigo/10 group-hover:bg-jacos-indigo text-jacos-indigo group-hover:text-jacos-gold flex items-center justify-center transition-colors duration-300 shadow-sm">
                                <i class="ph-fill ph-chalkboard-teacher text-3xl"></i>
                            </div>
                            <span class="font-heading font-extrabold text-2xl text-slate-200 group-hover:text-jacos-gold transition-colors">
                                02
                            </span>
                        </div>

                        <span class="text-[11px] font-heading font-bold uppercase tracking-widest text-jacos-blue">
                            Mentorship &amp; Care
                        </span>
                        <h3 class="font-heading font-extrabold text-xl text-jacos-indigo mt-1.5 leading-snug">
                            Early Education Expert
                        </h3>

                        <p class="font-body text-slate-600 text-sm leading-relaxed mt-3.5">
                            Led by international curriculum architects, child psychologists, medical advisors, and compassionate educators who nurture each child's cognitive, emotional, and spiritual potential.
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100">
                        <ul class="space-y-2 text-xs font-heading font-semibold text-jacos-indigoLight1">
                            <li class="flex items-center gap-2">
                                <i class="ph-bold ph-check text-jacos-blue"></i>
                                <span>32+ Years Global Expertise</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <i class="ph-bold ph-check text-jacos-blue"></i>
                                <span>Mindful Parenting &amp; Psychology</span>
                            </li>
                        </ul>
                    </div>
                </article>

                <!-- OFFER CARD 03: Play Based Facility -->
                <article class="reveal-on-scroll reveal-delay-300 bg-white rounded-3xl p-7 sm:p-8 shadow-editorial border border-slate-100 hover:border-jacos-blue transition-all duration-500 flex flex-col justify-between group hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-jacos-blue to-jacos-gold"></div>

                    <div>
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-14 h-14 rounded-2xl bg-jacos-gold/25 group-hover:bg-jacos-gold text-jacos-indigo flex items-center justify-center transition-colors duration-300 shadow-sm">
                                <i class="ph-fill ph-puzzle-piece text-3xl"></i>
                            </div>
                            <span class="font-heading font-extrabold text-2xl text-slate-200 group-hover:text-jacos-gold transition-colors">
                                03
                            </span>
                        </div>

                        <span class="text-[11px] font-heading font-bold uppercase tracking-widest text-jacos-blue">
                            Safe "Second Home" Campus
                        </span>
                        <h3 class="font-heading font-extrabold text-xl text-jacos-indigo mt-1.5 leading-snug">
                            Play Based Facility
                        </h3>

                        <p class="font-body text-slate-600 text-sm leading-relaxed mt-3.5">
                            Purpose built indoor and outdoor playgrounds, sensory discovery zones, Little Gardeners green spaces, and interactive Smart Classrooms that turn everyday play into meaningful learning.
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100">
                        <ul class="space-y-2 text-xs font-heading font-semibold text-jacos-indigoLight1">
                            <li class="flex items-center gap-2">
                                <i class="ph-bold ph-check text-jacos-blue"></i>
                                <span>Smart Classrooms &amp; Green Area</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <i class="ph-bold ph-check text-jacos-blue"></i>
                                <span>Hygienic, Bullying Free &amp; Secure</span>
                            </li>
                        </ul>
                    </div>
                </article>

                <!-- OFFER CARD 04: Excellent Extracurricullar Program -->
                <article class="reveal-on-scroll reveal-delay-400 bg-white rounded-3xl p-7 sm:p-8 shadow-editorial border border-slate-100 hover:border-jacos-blue transition-all duration-500 flex flex-col justify-between group hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-jacos-gold to-jacos-indigo"></div>

                    <div>
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-14 h-14 rounded-2xl bg-jacos-blue/10 group-hover:bg-jacos-blue text-jacos-blue group-hover:text-white flex items-center justify-center transition-colors duration-300 shadow-sm">
                                <i class="ph-fill ph-trophy text-3xl"></i>
                            </div>
                            <span class="font-heading font-extrabold text-2xl text-slate-200 group-hover:text-jacos-gold transition-colors">
                                04
                            </span>
                        </div>

                        <span class="text-[11px] font-heading font-bold uppercase tracking-widest text-jacos-blue">
                            Talents &amp; Enrichment
                        </span>
                        <h3 class="font-heading font-extrabold text-xl text-jacos-indigo mt-1.5 leading-snug">
                            Excellent Extracurricullar Program
                        </h3>

                        <p class="font-body text-slate-600 text-sm leading-relaxed mt-3.5">
                            Diverse co-curricular clubs across arts, sports, Sunnah athletics (archery &amp; swimming), robotics, coding, and public speaking to discover and celebrate every student's unique gift.
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100">
                        <ul class="space-y-2 text-xs font-heading font-semibold text-jacos-indigoLight1">
                            <li class="flex items-center gap-2">
                                <i class="ph-bold ph-check text-jacos-blue"></i>
                                <span>Arts, Sports &amp; Sunnah Activities</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <i class="ph-bold ph-check text-jacos-blue"></i>
                                <span>Robotics, Science &amp; Storytelling</span>
                            </li>
                        </ul>
                    </div>
                </article>

            </div>

            <!-- 4.3 Interactive Extracurricular & Facility Highlights Banner -->
            <div class="reveal-on-scroll mt-14 rounded-3xl bg-white p-7 sm:p-10 shadow-editorial border border-slate-100 flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="flex items-start sm:items-center gap-5">
                    <div class="w-14 h-14 rounded-2xl bg-jacos-gold text-jacos-indigo flex items-center justify-center shrink-0 shadow">
                        <i class="ph-fill ph-calendar-check text-2xl"></i>
                    </div>
                    <div>
                        <span class="text-xs font-heading font-extrabold uppercase tracking-widest text-jacos-blue">
                            Experience Our Programs in Person
                        </span>
                        <h4 class="font-heading font-extrabold text-xl sm:text-2xl text-jacos-indigo mt-0.5">
                            Join a "Day in JACOS" Trial Class &amp; School Tour
                        </h4>
                        <p class="text-slate-600 text-sm mt-1">
                            Meet our Academic Director and teachers, explore our play based facilities, and find the ideal class for your child.
                        </p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-3.5 shrink-0 w-full lg:w-auto">
                    <a href="https://wa.me/6282140000477" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-jacos-indigo hover:bg-jacos-blue text-white font-heading font-extrabold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2 shadow-md">
                        <i class="ph-fill ph-whatsapp-logo text-lg text-jacos-gold"></i>
                        <span>Book Free Trial Class</span>
                    </a>
                </div>
            </div>

        </div>
    </section>


    <!-- ==========================================================================
         SECTION 5: EDUCATION LEVEL DETAIL MODAL
         - Sekarang otomatis mengambil teks langsung dari kartu HTML yang Anda ubah!
         ========================================================================== -->
    <div id="level-detail-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-jacos-indigo/75 backdrop-blur-sm p-4">
        <div class="bg-white rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl border-2 border-jacos-gold">
            <div class="bg-gradient-to-r from-jacos-indigo to-jacos-blue p-6 sm:p-8 text-white flex items-start justify-between gap-4">
                <div>
                    <span id="level-modal-badge" class="inline-block px-3 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[11px] uppercase tracking-wider"></span>
                    <h3 id="level-modal-title" class="font-heading font-extrabold text-2xl sm:text-3xl mt-2"></h3>
                    <p id="level-modal-subtitle" class="text-xs sm:text-sm text-jacos-goldLight1 font-heading font-semibold mt-1"></p>
                </div>
                <button type="button" onclick="closeLevelDetailModal()" class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center shrink-0">
                    <i class="ph-bold ph-x text-lg"></i>
                </button>
            </div>
            <div class="p-6 sm:p-8 space-y-5">
                <p id="level-modal-desc" class="text-slate-600 text-sm sm:text-base leading-relaxed"></p>
                <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100">
                    <h4 class="font-heading font-extrabold text-xs uppercase tracking-widest text-jacos-indigo mb-3">
                        Key Curriculum &amp; Daily Routine Highlights:
                    </h4>
                    <ul id="level-modal-list" class="space-y-2.5 text-xs sm:text-sm text-slate-700"></ul>
                </div>
                <div class="pt-3 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-slate-100">
                    <span id="level-modal-schedule" class="text-xs font-heading font-bold text-jacos-blue uppercase tracking-wider"></span>
                    <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                        <button type="button" onclick="closeLevelDetailModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-heading font-bold text-xs uppercase">
                            Close
                        </button>
                        <a href="https://wa.me/6282140000477" target="_blank" rel="noopener noreferrer" class="px-5 py-2.5 rounded-xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider flex items-center gap-1.5">
                            <span>Enquire Now</span>
                            <i class="ph-bold ph-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- ==========================================================================
         SECTION 6: OFFICIAL FOOTER (JACOS 2026 BRAND GUIDELINE COMPLIANT)
         ========================================================================== -->
    <footer id="footer-contact" class="bg-jacos-blue text-white pt-20 pb-12 border-t-4 border-jacos-gold">
        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16">
            
            <!-- Top CTA Strip Inside Footer -->
            <div class="rounded-3xl bg-jacos-indigo p-8 sm:p-10 mb-16 shadow-xl flex flex-col lg:flex-row items-center justify-between gap-6 border border-jacos-indigoLight3">
                <div>
                    <span class="px-3 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider">
                        Admissions 2026 / 2027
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
                    <a href="/" class="px-6 py-3.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-heading font-bold text-sm uppercase tracking-wider transition-all">
                        Back to Homepage
                    </a>
                </div>
            </div>

            <!-- 6.2 Main Footer Columns -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12 pb-14 border-b border-white/15">
                
                <!-- Column 1: Reversed White Logo & Mission (4 cols) -->
                <div class="lg:col-span-4 space-y-5">
                    <a href="/" class="logo-safe-zone inline-flex items-center gap-3.5">
                        <img src="Asset/LOGO-JACOS.png" alt="" class="w-16 h-16 object-contain transition-transform duration-300 group-hover:scale-105">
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
                        <a href="https://www.youtube.com/@jacos_id" class="w-10 h-10 rounded-xl bg-white/10 hover:bg-jacos-gold hover:text-jacos-indigo flex items-center justify-center transition-colors" title="YouTube JACOS">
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
                        <li><a href="/" class="hover:text-jacos-gold transition-colors">Home</a></li>
                        <li><a href="/programs" class="text-jacos-gold font-semibold">Programs</a></li>
                        <li><a href="/news" class="hover:text-jacos-gold transition-colors">News</a></li>
                        <li><a href="/career" class="hover:text-jacos-gold transition-colors">Career</a></li>
                        <li><a href="/admission" class="hover:text-jacos-gold transition-colors">Admission</a></li>
                    </ul>
                </div>

                <!-- Column 3: JACOS Education Levels (3 cols) -->
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="font-heading font-bold text-xs uppercase tracking-[0.2em] text-jacos-gold">Education Levels</h4>
                    <ul class="space-y-2.5 text-sm text-white/80">
                        <li><a href="#education-levels" onclick="openLevelDetailFromCard('card-level-preschool')" class="hover:text-jacos-gold transition-colors">Preschool (P1 &amp; P2) Class</a></li>
                        <li><a href="#education-levels" onclick="openLevelDetailFromCard('card-level-kindergarten')" class="hover:text-jacos-gold transition-colors">Kindergarten (K1 &amp; K2) Class</a></li>
                        <li><a href="#education-levels" onclick="openLevelDetailFromCard('card-level-primary')" class="hover:text-jacos-gold transition-colors">Primary School Academic Year 2027/2028</a></li>
                        <li><a href="#what-we-offers" class="hover:text-jacos-gold transition-colors">International Curriculum</a></li>
                        <li><a href="#what-we-offers" class="hover:text-jacos-gold transition-colors">Play Based Facility</a></li>
                    </ul>
                </div>

                <!-- Column 4: Official JACOS Contact Details (3 cols) -->
                <div class="lg:col-span-3 space-y-4">
                    <h4 class="font-heading font-bold text-xs uppercase tracking-[0.2em] text-jacos-gold">Contact Us</h4>
                    <ul class="space-y-3 text-sm text-white/85">
                        <li class="flex items-start gap-3">
                            <i class="ph-fill ph-map-pin text-jacos-gold text-lg shrink-0 mt-0.5"></i>
                            <span>Jl. Swadaya Raya No.2, RT.8/RW.1, Duren Sawit, Kec. Duren Sawit, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13440</span>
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

            <!-- 6.3 Bottom Copyright & 2026 Color Palette Proportion Indicator -->
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-white/60 gap-4">
                <p>© 2026 Jakarta Cosmopolite Islamic School (JACOS). All Rights Reserved.</p>
                <div class="flex items-center gap-2" title="JACOS 2026 Brand Guideline Color Proportions: 60% Blue, 25% White, 10% Indigo, 5% Gold">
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
         SECTION 7: JAVASCRIPT CONTROLLERS (TANPA HARDCODED TEKS)
         - Sekarang Modal membaca langsung dari teks di dalam kartu HTML (<article>)
         ========================================================================== -->
    <script>
        // ----------------------------------------------------------------------
        // 1. NAVBAR SCROLL BEHAVIOR (TRANSPARENT AT TOP -> SOLID WHITE ON SCROLL)
        // ----------------------------------------------------------------------
        const mainNavbar = document.getElementById('main-navbar');
        const navbarLogoText = document.getElementById('navbar-logo-text');
        const navItems = document.querySelectorAll('.nav-item');
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenuDrawer = document.getElementById('mobile-menu-drawer');

        function updateNavbarOnScroll() {
            if (window.scrollY > 40) {
                mainNavbar.classList.add('navbar-scrolled', 'bg-white', 'shadow-nav', 'py-3');
                mainNavbar.classList.remove('bg-gradient-to-b', 'from-black/80', 'via-black/40', 'to-transparent', 'py-4', 'lg:py-5');

                navbarLogoText.classList.remove('text-white');
                navbarLogoText.classList.add('text-jacos-blue');

                navItems.forEach(link => {
                    link.classList.remove('text-white', 'hover:text-jacos-gold');
                    link.classList.add('text-jacos-indigo', 'hover:text-jacos-blue');
                });

                mobileMenuBtn.classList.remove('text-white', 'hover:bg-white/15');
                mobileMenuBtn.classList.add('text-jacos-indigo', 'hover:bg-slate-100');
            } else {
                mainNavbar.classList.remove('navbar-scrolled', 'bg-white', 'shadow-nav', 'py-3');
                mainNavbar.classList.add('bg-gradient-to-b', 'from-black/80', 'via-black/40', 'to-transparent', 'py-4', 'lg:py-5');

                navbarLogoText.classList.add('text-white');
                navbarLogoText.classList.remove('text-jacos-blue');

                navItems.forEach(link => {
                    link.classList.add('text-white', 'hover:text-jacos-gold');
                    link.classList.remove('text-jacos-indigo', 'hover:text-jacos-blue');
                });

                mobileMenuBtn.classList.add('text-white', 'hover:bg-white/15');
                mobileMenuBtn.classList.remove('text-jacos-indigo', 'hover:bg-slate-100');
            }
        }

        window.addEventListener('scroll', updateNavbarOnScroll);
        window.addEventListener('load', updateNavbarOnScroll);

        mobileMenuBtn.addEventListener('click', () => {
            mobileMenuDrawer.classList.toggle('hidden');
        });
        document.querySelectorAll('.mobile-nav-link').forEach(link => {
            link.addEventListener('click', () => mobileMenuDrawer.classList.add('hidden'));
        });

        // ----------------------------------------------------------------------
        // 2. DYNAMIC MODAL CONTROLLER (MEMBACA LANGSUNG DARI KARTU HTML)
        //    Tidak ada lagi teks hardcoded di JavaScript. Apa pun yang Anda ubah
        //    di bagian HTML <article> kartu akan langsung tampil di modal!
        // ----------------------------------------------------------------------
        function openLevelDetailFromCard(cardElementId) {
            const cardEl = document.getElementById(cardElementId);
            if (!cardEl) return;

            const badgeText = cardEl.querySelector('[data-modal-badge]')?.textContent.trim() || '';
            const titleText = cardEl.querySelector('[data-modal-title]')?.textContent.trim() || '';
            const subtitleText = cardEl.querySelector('[data-modal-subtitle]')?.textContent.trim() || '';
            const descText = cardEl.querySelector('[data-modal-desc]')?.textContent.trim() || '';
            const scheduleText = cardEl.querySelector('[data-modal-schedule]')?.textContent.trim() || '';

            document.getElementById('level-modal-badge').textContent = badgeText;
            document.getElementById('level-modal-title').textContent = titleText;
            document.getElementById('level-modal-subtitle').textContent = subtitleText;
            document.getElementById('level-modal-desc').textContent = descText;
            document.getElementById('level-modal-schedule').textContent = scheduleText;

            const listItems = cardEl.querySelectorAll('[data-modal-list] li');
            const modalListEl = document.getElementById('level-modal-list');
            modalListEl.innerHTML = Array.from(listItems).map(li => `
                <li class="flex items-start gap-2.5">
                    <i class="ph-fill ph-check-circle text-jacos-blue text-lg shrink-0 mt-0.5"></i>
                    <span>${li.innerHTML}</span>
                </li>
            `).join('');

            const modal = document.getElementById('level-detail-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeLevelDetailModal() {
            const modal = document.getElementById('level-detail-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // ----------------------------------------------------------------------
        // 3. SMOOTH SCROLL-REVEAL ANIMATION CONTROLLER (INTERSECTION OBSERVER)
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
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -50px 0px'
            });

            revealElements.forEach(el => observer.observe(el));
        }

        window.addEventListener('DOMContentLoaded', () => {
            initSmoothScrollReveal();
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
</body>
</html>