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
        'seoTitle' => 'Career & Opportunities | Jakarta Cosmopolite Islamic School (JACOS)',
        'seoDescription' => 'Join our visionary team of educators and professionals at Jakarta Cosmopolite Islamic School (JACOS). We\'re hiring Primary Teacher and accepting Talent Pool applications.',
        'seoCanonical' => url('/career'),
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

        /* Department Filter Pill Active State */
        .dept-filter-btn.active {
            background-color: #2F3181;
            color: #FFD225;
            border-color: #2F3181;
            box-shadow: 0 10px 25px -5px rgba(47, 49, 129, 0.25);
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

    @php
        $vacancyList = isset($vacancies) ? $vacancies : collect();
        $totalOpenings = $vacancyList->count();
        $preschoolCount = $vacancyList->where('department', 'preschool')->count();
        $primaryCount = $vacancyList->where('department', 'primary')->count();
        $islamicCount = $vacancyList->where('department', 'islamic')->count();
        $adminCount = $vacancyList->where('department', 'admin')->count();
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
                <a href="{{ url('/career') }}" data-i18n="nav.career" class="nav-item nav-link-underlined active-nav text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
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
                <a href="{{ url('/career') }}" data-i18n="nav.career" class="mobile-nav-link py-2 border-b border-slate-100 text-jacos-blue font-extrabold">Career</a>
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
         SECTION 2: CAREER HERO BANNER (NOTTINGHAM HIGH SCHOOL INNER PAGE STYLE)
         ========================================================================== -->
    <section id="career-hero" class="relative w-full h-[60vh] min-h-[650px] max-h-[620px] flex flex-col justify-between overflow-hidden bg-slate-900">
        
        <!-- 2.1 Background Image & Editorial Gradient -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('Asset/Career Background.png') }}" 
                 alt="Career at Jakarta Cosmopolite Islamic School" 
                 class="w-full h-full object-cover object-bottom scale-100 animate-[pulse_16s_ease-in-out_infinite]"
                 onerror="this.src='https://placehold.co/1920x900/2F3181/FFD225?text=Career+at+JACOS'">
            <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-jacos-indigo/70 to-jacos-indigo/95"></div>
        </div>

        <!-- Top Spacer for Fixed Navbar -->
        <div class="h-24 relative z-10"></div>

        <!-- 2.2 Center Hero Heading & Breadcrumb -->
        <div class="relative z-10 max-w-4xl mx-auto px-6 text-center text-white my-auto">
            <h1 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl leading-[1.12] tracking-tight">
                Shape the Future <span class="text-jacos-gold">With Us</span>
            </h1>
            <p class="font-heading font-semibold text-jacos-goldLight2 text-base sm:text-xl tracking-wide mt-3">
                Career &amp; Educator Opportunities at JACOS
            </p>
            <p class="font-body text-white/85 text-sm sm:text-base max-w-2xl mx-auto mt-3 leading-relaxed">
                Join the JACOS family and be part of an inspiring learning journey! We are looking for passionate and dedicated educators to join our growing team.
            </p>
        </div>
    </section>


    <!-- ==========================================================================
         SECTION 3: CURRENT JOB OPENINGS (CONNECTED TO FILAMENT CMS)
         ========================================================================== -->
    <section id="current-openings" class="py-24 lg:py-32 bg-white relative overflow-hidden">
        <!-- Decorative Brand Blurs -->
        <div class="absolute top-16 left-0 w-96 h-96 bg-jacos-blueLight3/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-16 right-0 w-96 h-96 bg-jacos-goldLight3/30 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-[1280px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10">
            
            <!-- 3.1 Section Header -->
            <div class="reveal-on-scroll max-w-3xl mx-auto text-center mb-12 lg:mb-14">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-jacos-indigo text-jacos-gold font-heading font-extrabold text-xs uppercase tracking-[0.2em] mb-4">
                    <span class="w-2 h-2 rounded-full bg-jacos-gold"></span>
                    <span>Recruitment Portal</span>
                </div>
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-jacos-indigo leading-tight">
                    Current <span class="text-jacos-blue">Job Openings</span>
                </h2>
                <p class="font-body text-slate-600 text-base sm:text-lg leading-relaxed mt-4">
                    Explore teaching, academic support, and administrative career opportunities at Jakarta Cosmopolite Islamic School.
                </p>
            </div>

            <!-- 3.2 Department Filter Bar (Dynamic Counts from Filament) -->
            <div class="reveal-on-scroll reveal-delay-100 flex flex-wrap items-center justify-center gap-2.5 sm:gap-3 mb-12">
                <button type="button" onclick="selectDepartmentFilter(this, 'all', 'All Departments')" class="dept-filter-btn active px-5 py-2.5 rounded-xl border border-slate-200 font-heading font-bold text-xs uppercase tracking-wider transition-all flex items-center gap-2">
                    <span>All Departments</span>
                    <span class="px-2 py-0.5 rounded-full bg-jacos-gold text-jacos-indigo font-extrabold text-[10px]">{{ $totalOpenings }}</span>
                </button>
                <button type="button" onclick="selectDepartmentFilter(this, 'preschool', 'Preschool & Kindergarten')" class="dept-filter-btn px-5 py-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 font-heading font-bold text-xs uppercase tracking-wider text-slate-700 transition-all flex items-center gap-2">
                    <span>Preschool &amp; Kindergarten</span>
                    <span class="px-2 py-0.5 rounded-full {{ $preschoolCount > 0 ? 'bg-emerald-500 text-white font-extrabold' : 'bg-slate-200 text-slate-600' }} text-[10px]">{{ $preschoolCount }}</span>
                </button>
                <button type="button" onclick="selectDepartmentFilter(this, 'primary', 'Primary School')" class="dept-filter-btn px-5 py-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 font-heading font-bold text-xs uppercase tracking-wider text-slate-700 transition-all flex items-center gap-2">
                    <span>Primary School</span>
                    <span class="px-2 py-0.5 rounded-full {{ $primaryCount > 0 ? 'bg-emerald-500 text-white font-extrabold' : 'bg-slate-200 text-slate-600' }} text-[10px]">{{ $primaryCount }}</span>
                </button>
                <button type="button" onclick="selectDepartmentFilter(this, 'islamic', 'Islamic & Qur\'anic Studies')" class="dept-filter-btn px-5 py-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 font-heading font-bold text-xs uppercase tracking-wider text-slate-700 transition-all flex items-center gap-2">
                    <span>Islamic &amp; Qur'anic Studies</span>
                    <span class="px-2 py-0.5 rounded-full {{ $islamicCount > 0 ? 'bg-emerald-500 text-white font-extrabold' : 'bg-slate-200 text-slate-600' }} text-[10px]">{{ $islamicCount }}</span>
                </button>
                <button type="button" onclick="selectDepartmentFilter(this, 'admin', 'Administration & Support')" class="dept-filter-btn px-5 py-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 font-heading font-bold text-xs uppercase tracking-wider text-slate-700 transition-all flex items-center gap-2">
                    <span>Administration &amp; Support</span>
                    <span class="px-2 py-0.5 rounded-full {{ $adminCount > 0 ? 'bg-emerald-500 text-white font-extrabold' : 'bg-slate-200 text-slate-600' }} text-[10px]">{{ $adminCount }}</span>
                </button>
            </div>

            <!-- ==============================================================
                 3.3 ACTIVE JOB VACANCY CARDS LIST (3 CARDS PER ROW + CLICK POP-UP)
                 ============================================================== -->
            <div id="active-vacancies-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($vacancyList as $job)
                    @php
                        $jobEmail = $job->recruitment_email ?? 'career@jacos.sch.id';
                        $reqs = is_array($job->requirements) ? $job->requirements : [];

                        $departmentLabels = [
                            'preschool' => 'Preschool & Kindergarten',
                            'primary'   => 'Primary School',
                            'islamic'   => "Islamic & Qur'anic Studies",
                            'admin'     => 'Administration & Support',
                        ];

                        $departmentLabel = $departmentLabels[$job->department ?? '']
                            ?? ($job->department ?? 'Other Department');
                    @endphp

                    <!-- COMPACT VACANCY CARD (1 OF 3 PER ROW) -->
                    <article id="job-{{ $job->id }}"
                             data-dept="{{ $job->department ?? 'primary' }}"
                             onclick="openVacancyModal({{ $job->id }})"
                             class="vacancy-card-item reveal-on-scroll reveal-delay-200 rounded-[2rem] bg-white border-2 border-jacos-blue/25 hover:border-jacos-blue shadow-editorial overflow-hidden transition-all duration-500 flex flex-col justify-between cursor-pointer group hover:-translate-y-2">

                        <div>
                            <!-- Top Card Strip -->
                            <div class="bg-gradient-to-r from-jacos-indigo via-jacos-indigo to-jacos-blue p-6 text-white border-b-4 border-jacos-gold">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                    <span class="px-3 py-1 rounded-full bg-emerald-500 text-white font-heading font-extrabold text-[10px] uppercase tracking-wider flex items-center gap-1.5 shadow">
                                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-ping"></span>
                                        <span>Open Vacancy</span>
                                    </span>
                                    <span class="px-3 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[10px] uppercase tracking-wider">
                                        {{ $departmentLabel }}
                                    </span>
                                </div>

                                <h3 class="font-heading font-extrabold text-xl sm:text-2xl text-white leading-snug group-hover:text-jacos-gold transition-colors line-clamp-2">
                                    {{ $job->title }}
                                </h3>

                                <div class="flex items-center gap-1.5 text-white/80 text-xs mt-2.5">
                                    <i class="ph-fill ph-map-pin text-jacos-gold"></i>
                                    <span>{{ $job->location ?? 'Duren Sawit, East Jakarta' }}</span>
                                </div>
                            </div>

                            <!-- Card Body Summary -->
                            <div class="p-6">
                                <p class="font-body text-slate-600 text-sm leading-relaxed line-clamp-3">
                                    {{ $job->intro_description ?? $job->description }}
                                </p>

                                @if(count($reqs) > 0)
                                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center gap-2 text-xs font-heading font-bold text-jacos-indigo">
                                        <i class="ph-fill ph-check-circle text-jacos-blue text-base"></i>
                                        <span>{{ count($reqs) }} Qualifications &amp; Requirements</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Card Footer Action -->
                        <div class="px-6 pb-6 pt-3 border-t border-slate-100 flex items-center justify-between">
                            <span class="font-heading font-extrabold text-xs uppercase tracking-wider text-jacos-blue group-hover:text-jacos-indigo transition-colors">
                                View Details &amp; Apply &rarr;
                            </span>
                            <span class="w-9 h-9 rounded-xl bg-jacos-gold/25 group-hover:bg-jacos-gold text-jacos-indigo flex items-center justify-center transition-colors">
                                <i class="ph-bold ph-arrow-up-right text-base"></i>
                            </span>
                        </div>
                    </article>

                    <!-- POP-UP MODAL DETAIL FOR THIS VACANCY (COMPACT VERSION) -->
                @endforeach
            </div>

            <!-- ==============================================================
                 3.4 EMPTY VACANCY STATE CARD
                 - Automatically visible if 0 vacancies are active in Filament
                   or when filtering a department with 0 openings
                 ============================================================== -->
            <div id="empty-vacancy-card" class="{{ $totalOpenings === 0 ? '' : 'hidden' }} rounded-[2.25rem] bg-gradient-to-b from-slate-50 to-white border-2 border-dashed border-jacos-blueLight2/70 p-8 sm:p-14 lg:p-16 text-center shadow-editorial max-w-4xl mx-auto relative overflow-hidden">
                
                <!-- Top Right Status Pill -->
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-100/90 border border-amber-300 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider mb-6">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span id="empty-state-dept-label">Status: 0 Active Vacancies</span>
                </div>

                <!-- Center Illustration Icon -->
                <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-jacos-indigo to-jacos-blue text-jacos-gold flex items-center justify-center mx-auto shadow-lg border-4 border-white mb-6">
                    <i class="ph-duotone ph-briefcase text-5xl"></i>
                </div>

                <!-- Main Empty State Heading -->
                <h3 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-jacos-indigo leading-snug">
                    No Open Vacancies at the Moment
                </h3>
                <p class="font-heading font-bold text-sm sm:text-base text-jacos-blue mt-1.5">
                    (Saat Ini Belum Ada Lowongan Pekerjaan yang Tersedia)
                </p>

                <!-- Detailed Explanation -->
                <p class="font-body text-slate-600 text-sm sm:text-base leading-relaxed max-w-2xl mx-auto mt-5">
                    Thank you for your interest in becoming part of <strong>Jakarta Cosmopolite Islamic School (JACOS)</strong>. We warmly welcome passionate educators and staff to submit their CV and portfolio to our <strong>Talent Pool</strong> below for upcoming academic intakes.
                </p>

                <!-- Action Buttons Inside Empty State -->
                <div class="mt-9 pt-8 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-center gap-4">
                    @if($totalOpenings > 0)
                        <button type="button" onclick="resetToAllDepartments()" class="w-full sm:w-auto px-7 py-4 rounded-xl bg-jacos-blue hover:bg-jacos-indigo text-white font-heading font-extrabold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2.5 shadow-lg">
                            <i class="ph-bold ph-briefcase text-jacos-gold text-base"></i>
                            <span>View All Active Vacancies ({{ $totalOpenings }})</span>
                        </button>
                    @endif
                    <a href="#talent-pool-section" class="w-full sm:w-auto px-7 py-4 rounded-xl bg-jacos-indigo hover:bg-jacos-blue text-white font-heading font-bold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2 shadow-lg">
                        <i class="ph-bold ph-paper-plane-tilt text-jacos-gold text-base"></i>
                        <span>Submit CV to Talent Pool</span>
                    </a>
                </div>

            </div>

        </div>
    </section>


    <!-- ==========================================================================
         SECTION 4: WHY WORK AT JACOS? (CULTURE & VALUES - NOTTINGHAM STYLE)
         ========================================================================== -->
    <section id="why-work-at-jacos" class="py-24 lg:py-28 nhs-watermark-bg border-t border-slate-200/80 relative overflow-hidden">
        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10">
            
            <!-- 4.1 Section Header -->
            <div class="reveal-on-scroll max-w-3xl mx-auto text-center mb-16">
                <div class="inline-flex justify-center mb-3">
                    <img src="{{ asset('Asset/LOGO-JACOS.png') }}" alt="Logo JACOS" class="w-16 h-16 object-contain transition-transform duration-300 group-hover:scale-105">
                </div>
                <span class="block text-xs font-heading font-extrabold uppercase tracking-[0.2em] text-jacos-blue mb-2">
                    Life &amp; Culture at JACOS
                </span>
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-jacos-indigo leading-tight">
                    Why Educators Love <span class="text-jacos-blue">Growing With Us</span>
                </h2>
                <p class="font-body text-slate-600 text-base sm:text-lg leading-relaxed mt-4">
                    At JACOS, teaching is more than a profession it is an <em>amanah</em> (trust) and a collaborative journey alongside global scholars and compassionate mentors.
                </p>
            </div>

            <!-- 4.2 Four Culture Pillars Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-7">

                <!-- Pillar 1 -->
                <article class="reveal-on-scroll reveal-delay-100 bg-white rounded-3xl p-7 shadow-editorial border border-slate-100 hover:border-jacos-blue transition-all duration-500 group hover:-translate-y-1.5">
                    <div class="w-12 h-12 rounded-2xl bg-jacos-blue/10 group-hover:bg-jacos-blue text-jacos-blue group-hover:text-white flex items-center justify-center transition-colors mb-5">
                        <i class="ph-fill ph-book-open-text text-2xl"></i>
                    </div>
                    <h3 class="font-heading font-extrabold text-lg text-jacos-indigo">
                        Islamic &amp; Global Mentorship
                    </h3>
                    <p class="font-body text-slate-600 text-sm leading-relaxed mt-2.5">
                        Work directly under the guidance of international curriculum experts, Al-Azhar &amp; IIUM scholars, and national child psychologists.
                    </p>
                </article>

                <!-- Pillar 2 -->
                <article class="reveal-on-scroll reveal-delay-200 bg-white rounded-3xl p-7 shadow-editorial border border-slate-100 hover:border-jacos-blue transition-all duration-500 group hover:-translate-y-1.5">
                    <div class="w-12 h-12 rounded-2xl bg-jacos-indigo/10 group-hover:bg-jacos-indigo text-jacos-indigo group-hover:text-jacos-gold flex items-center justify-center transition-colors mb-5">
                        <i class="ph-fill ph-translate text-2xl"></i>
                    </div>
                    <h3 class="font-heading font-extrabold text-lg text-jacos-indigo">
                        Trilingual Ecosystem
                    </h3>
                    <p class="font-body text-slate-600 text-sm leading-relaxed mt-2.5">
                        Sharpen your professional communication in an active English, Arabic, and Bahasa Indonesia academic environment.
                    </p>
                </article>

                <!-- Pillar 3 -->
                <article class="reveal-on-scroll reveal-delay-300 bg-white rounded-3xl p-7 shadow-editorial border border-slate-100 hover:border-jacos-blue transition-all duration-500 group hover:-translate-y-1.5">
                    <div class="w-12 h-12 rounded-2xl bg-jacos-gold/25 group-hover:bg-jacos-gold text-jacos-indigo flex items-center justify-center transition-colors mb-5">
                        <i class="ph-fill ph-heart-straight text-2xl"></i>
                    </div>
                    <h3 class="font-heading font-extrabold text-lg text-jacos-indigo">
                        Warm "Second Home" Culture
                    </h3>
                    <p class="font-body text-slate-600 text-sm leading-relaxed mt-2.5">
                        A respectful, supportive, and bullying free workplace that values teacher well being, creativity, and work-life harmony.
                    </p>
                </article>

                <!-- Pillar 4 -->
                <article class="reveal-on-scroll reveal-delay-400 bg-white rounded-3xl p-7 shadow-editorial border border-slate-100 hover:border-jacos-blue transition-all duration-500 group hover:-translate-y-1.5">
                    <div class="w-12 h-12 rounded-2xl bg-jacos-blue/10 group-hover:bg-jacos-blue text-jacos-blue group-hover:text-white flex items-center justify-center transition-colors mb-5">
                        <i class="ph-fill ph-trend-up text-2xl"></i>
                    </div>
                    <h3 class="font-heading font-extrabold text-lg text-jacos-indigo">
                        Continuous Training
                    </h3>
                    <p class="font-body text-slate-600 text-sm leading-relaxed mt-2.5">
                        Regular workshops on STEAM pedagogy, early childhood psychology, and Qur'anic character education.
                    </p>
                </article>

            </div>

        </div>
    </section>


    <!-- ==========================================================================
         SECTION 5: TALENT POOL / SPECULATIVE APPLICATION FORM
         ========================================================================== -->
    <section id="talent-pool-section" class="py-24 lg:py-32 bg-white border-t border-slate-200/80 relative">
        <div class="max-w-[1160px] mx-auto px-6 sm:px-10 lg:px-16">
            
            <div class="reveal-on-scroll rounded-[2.25rem] bg-gradient-to-br from-jacos-indigo via-jacos-indigo to-jacos-blue p-8 sm:p-12 lg:p-14 text-white shadow-editorial border-2 border-jacos-gold">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                    
                    <!-- Left Column: Info & HR Notice (5 cols) -->
                    <div class="lg:col-span-5 space-y-5">
                        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-widest">
                            <i class="ph-fill ph-identification-badge"></i>
                            <span>JACOS Talent Pool</span>
                        </span>
                        <h3 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl leading-tight">
                            Apply Online or Join Our Educator Talent Pool
                        </h3>
                        <p class="font-body text-white/85 text-sm sm:text-base leading-relaxed">
                            Applying for an open position or registering interest for future roles? Send your complete application package directly to <strong>career@jacos.sch.id</strong> or leave your profile below.
                        </p>

                        <div class="pt-4 border-t border-white/15 space-y-3 text-xs sm:text-sm text-white/90">
                            <div class="flex items-start gap-3">
                                <i class="ph-fill ph-envelope-simple text-jacos-gold text-lg shrink-0 mt-0.5"></i>
                                <span><strong>Official Recruitment Email:</strong> <a href="mailto:career@jacos.sch.id" class="underline hover:text-jacos-gold">career@jacos.sch.id</a></span>
                            </div>
                            <div class="flex items-start gap-3">
                                <i class="ph-fill ph-check-circle text-jacos-gold text-lg shrink-0 mt-0.5"></i>
                                <span><strong>Data Privacy:</strong> Your CV, portfolio, and teaching demo video are kept strictly confidential by JACOS HRD.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Speculative & Vacancy Application Form (7 cols) -->
                    <div class="lg:col-span-7 bg-white text-slate-800 rounded-3xl p-6 sm:p-9 shadow-2xl">
                        <h4 class="font-heading font-extrabold text-lg sm:text-xl text-jacos-indigo mb-1">
                            Quick Candidate Registration &amp; CV Drop
                        </h4>
                        <p class="text-xs text-slate-500 mb-6">
                            Fill out the form below or email your full bundle to <strong class="text-jacos-blue">career@jacos.sch.id</strong>.
                        </p>

                        <form id="talent-pool-form" onsubmit="handleTalentPoolSubmit(event)" class="space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">Full Name &amp; Title *</label>
                                    <input type="text" required placeholder="e.g., Siti Rahmah, S.Pd." class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-jacos-blue">
                                </div>
                                <div>
                                    <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">Email Address *</label>
                                    <input type="email" required placeholder="name@email.com" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-jacos-blue">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">WhatsApp Number *</label>
                                    <input type="tel" required placeholder="+62 812-xxxx-xxxx" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-jacos-blue">
                                </div>
                                <div>
                                    <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">Position Applied For *</label>
                                    <select required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-jacos-blue">
                                        <option value="Primary Teacher (Open Vacancy)">Primary Teacher (PGSD)</option>
                                        <option value="Preschool & Kindergarten Teacher">Preschool &amp; Kindergarten Teacher</option>
                                        <option value="Qur'an / Tahfiz & Islamic Studies Teacher">Qur'an / Tahfiz &amp; Islamic Studies Teacher</option>
                                        <option value="English / Arabic Language Specialist">English / Arabic Language Specialist</option>
                                        <option value="School Counselor / Psychologist">School Counselor / Psychologist</option>
                                        <option value="Administration & Operations">Administration &amp; Operations</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">Upload CV &amp; Portfolio (PDF)</label>
                                    <input type="file" accept=".pdf,.doc,.docx" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:font-heading file:font-bold file:text-xs file:bg-jacos-blue/10 file:text-jacos-blue hover:file:bg-jacos-blue/20">
                                </div>
                                <div>
                                    <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">5-Min English Demo Video Link</label>
                                    <input type="url" placeholder="https://drive.google.com/..." class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-jacos-blue">
                                </div>
                            </div>

                            <div>
                                <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">Summary of Qualifications (GPA, TOEFL/TOEIC Score &amp; Experience)</label>
                                <textarea rows="2" placeholder="e.g., S1 PGSD GPA 3.65, 3 years teaching experience, TOEFL ITP 530 / TOEIC 785..." class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-jacos-blue"></textarea>
                            </div>

                            <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider shadow-lg transition-all flex items-center justify-center gap-2">
                                <span>Submit Application Profile</span>
                                <i class="ph-bold ph-paper-plane-right text-sm"></i>
                            </button>

                            <!-- Confirmation Feedback Banner -->
                            <div id="talent-pool-success" class="hidden p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-2.5">
                                <i class="ph-fill ph-check-circle text-emerald-600 text-lg shrink-0"></i>
                                <span>Thank you! Your profile has been recorded. Please also ensure your full CV, portfolio, and 5-minute teaching demonstration video are emailed to <strong>career@jacos.sch.id</strong>.</span>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </section>


    <!-- ==========================================================================
         SECTION 6: OFFICIAL FOOTER (JACOS 2026 BRAND GUIDELINE COMPLIANT) VACANCY MODALS (DIPISAH KE ROOT AGAR TAMPIL DI DEPAN NAVBAR)
         ========================================================================== -->
    @foreach($vacancyList as $job)
        @php
            $jobEmail = $job->recruitment_email ?? 'career@jacos.sch.id';
            $reqs = is_array($job->requirements) ? $job->requirements : [];
            $departmentLabels = [
                'preschool' => 'Preschool & Kindergarten',
                'primary'   => 'Primary School',
                'islamic'   => "Islamic & Qur'anic Studies",
                'admin'     => 'Administration & Support',
            ];
            $departmentLabel = $departmentLabels[$job->department ?? ''] ?? ($job->department ?? 'Other Department');
        @endphp

        <!-- POP-UP MODAL DETAIL FOR THIS VACANCY (COMPACT & FIXED OVERFLOW) -->
        <div id="vacancy-modal-{{ $job->id }}"
             onclick="if(event.target === this) closeVacancyModal({{ $job->id }})"
             class="fixed inset-0 z-[9999] hidden items-center justify-center bg-jacos-indigo/80 backdrop-blur-sm p-4 sm:p-6">

            <!-- Inner Modal Container (Strict Max Height) -->
            <div class="relative w-full max-w-2xl bg-white rounded-3xl border-2 border-jacos-gold shadow-2xl flex flex-col overflow-hidden max-h-[90vh] sm:max-h-[85vh]">

                <!-- Top Banner Strip Inside Modal (Compact & Fixed at Top) -->
                <div class="shrink-0 bg-gradient-to-r from-jacos-indigo via-jacos-indigo to-jacos-blue px-5 py-4 sm:px-6 sm:py-5 text-white flex items-start justify-between gap-4 border-b-4 border-jacos-gold">
                    <div>
                        <div class="flex flex-wrap items-center gap-1.5 mb-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-500 text-white font-heading font-extrabold text-[10px] uppercase tracking-wider flex items-center gap-1 shadow">
                                <span class="w-1.5 h-1.5 rounded-full bg-white animate-ping"></span>
                                <span>Open Vacancy</span>
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[10px] uppercase tracking-wider">
                                {{ $departmentLabel }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white/15 text-white font-heading font-semibold text-[10px] uppercase tracking-wider">
                                {{ $job->location ?? 'Duren Sawit, East Jakarta' }}
                            </span>
                        </div>

                        <h3 class="font-heading font-extrabold text-lg sm:text-2xl text-white leading-snug">
                            {{ $job->title }}
                        </h3>
                        <p class="font-body text-white/85 text-xs sm:text-sm mt-1 leading-relaxed">
                            {{ $job->intro_description ?? $job->description }}
                        </p>
                    </div>

                    <!-- Close Button -->
                    <button type="button"
                            onclick="closeVacancyModal({{ $job->id }})"
                            class="w-9 h-9 rounded-xl bg-white/15 hover:bg-white/30 text-white flex items-center justify-center transition-colors shrink-0"
                            aria-label="Close Modal">
                        <i class="ph-bold ph-x text-lg"></i>
                    </button>
                </div>

                <!-- Scrollable Main Body of Modal (Scroll only happens here) -->
                <div class="flex-1 overflow-y-auto p-5 sm:p-6 space-y-6 bg-white">
                    
                    <!-- 1. Qualifications & Requirements -->
                    <div class="space-y-3">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-jacos-blue/10 text-jacos-blue flex items-center justify-center shrink-0">
                                <i class="ph-fill ph-student text-lg"></i>
                            </div>
                            <div>
                                <span class="block text-[10px] font-heading font-bold uppercase tracking-widest text-jacos-blue">Candidate Profile</span>
                                <h4 class="font-heading font-extrabold text-base sm:text-lg text-jacos-indigo">
                                    Qualifications &amp; Requirements:
                                </h4>
                            </div>
                        </div>

                        <ul class="space-y-2 text-xs sm:text-sm text-slate-700 leading-relaxed">
                            @foreach($reqs as $reqItem)
                                @php
                                    $reqText = is_array($reqItem) ? ($reqItem['item'] ?? '') : $reqItem;
                                    $isVideoReq = stripos($reqText, 'video') !== false;
                                @endphp
                                <li class="flex items-start gap-2.5 p-2.5 rounded-xl {{ $isVideoReq ? 'bg-jacos-blue/5 border border-jacos-blue/20' : 'bg-slate-50 border border-slate-100' }}">
                                    <i class="ph-fill {{ $isVideoReq ? 'ph-video-camera text-jacos-indigo' : 'ph-check-circle text-jacos-blue' }} text-base shrink-0 mt-0.5"></i>
                                    <span>{{ $reqText }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- 2. How to Apply Box -->
                        <div class="bg-gradient-to-b from-slate-50 to-jacos-blue/5 rounded-2xl p-4 sm:p-5 border border-jacos-blue/20 space-y-4">
                            <!-- Action Button -->
                            <div class="pt-2 flex flex-col sm:flex-row gap-2.5">
                                <a href="https://career.jacos.id/masuk" 
                                   class="w-full py-3 px-5 rounded-xl bg-jacos-indigo hover:bg-jacos-blue text-white font-heading font-extrabold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2 shadow-md">
                                    <i class="ph-bold ph-envelope-simple text-jacos-gold text-base"></i>
                                    <span>Submit an Application</span>
                                </a>
                            </div>
                        </div>
                </div>
                
            </div>
        </div>
    @endforeach
    <footer id="footer-contact" class="bg-jacos-blue text-white pt-20 pb-12 border-t-4 border-jacos-gold">
        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16">
            
            <!-- Top CTA Strip Inside Footer -->
            <div class="rounded-3xl bg-jacos-indigo p-8 sm:p-10 mb-16 shadow-xl flex flex-col lg:flex-row items-center justify-between gap-6 border border-jacos-indigoLight3">
                <div>
                    <span class="px-3 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider">
                        Admissions 2027/2028
                    </span>
                    <h3 class="font-heading font-extrabold text-2xl sm:text-3xl mt-3">
                        Looking for Student Admissions Instead?
                    </h3>
                    <p class="text-white/90 text-sm sm:text-base mt-1">
                        Schedule a Private School Tour or Free Trial Class for Preschool, Kindergarten, or Primary School.
                    </p>
                </div>
                <div class="flex flex-wrap gap-4 shrink-0">
                    <a href="{{ url('/admission') }}" class="px-6 py-3.5 rounded-xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-sm uppercase tracking-wider shadow-lg transition-all flex items-center gap-2">
                        <span>Go to Admissions</span>
                        <i class="ph-bold ph-arrow-right"></i>
                    </a>
                    <a href="{{ url('/') }}" class="px-6 py-3.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-heading font-bold text-sm uppercase tracking-wider transition-all">
                        Back to Homepage
                    </a>
                </div>
            </div>

            <!-- 6.2 Main Footer Columns -->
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
                        <li><a href="{{ url('/career') }}" class="text-jacos-gold font-semibold">Career</a></li>
                        <li><a href="{{ url('/admission') }}" class="hover:text-jacos-gold transition-colors">Admission</a></li>
                    </ul>
                </div>

                <!-- Column 3: Career Quick Links (3 cols) -->
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="font-heading font-bold text-xs uppercase tracking-[0.2em] text-jacos-gold">Career &amp; HRD</h4>
                    <ul class="space-y-2.5 text-sm text-white/80">
                        <li><a href="#current-openings" onclick="resetToAllDepartments()" class="hover:text-jacos-gold transition-colors">Current Job Openings ({{ $totalOpenings }})</a></li>
                        <li><a href="#why-work-at-jacos" class="hover:text-jacos-gold transition-colors">Life &amp; Culture at JACOS</a></li>
                        <li><a href="#talent-pool-section" class="hover:text-jacos-gold transition-colors">Submit CV to Talent Pool</a></li>
                        <li><a href="mailto:career@jacos.sch.id" class="hover:text-jacos-gold transition-colors">career@jacos.sch.id</a></li>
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
                            <span>career@jacos.sch.id / admission@jacos.id</span>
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
         SECTION 7: JAVASCRIPT CONTROLLERS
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
        // 2. DEPARTMENT FILTER INTERACTION (SHOWS VACANCIES OR EMPTY STATE)
        // ----------------------------------------------------------------------
        function selectDepartmentFilter(btnEl, deptKey, deptLabel) {
            document.querySelectorAll('.dept-filter-btn').forEach(btn => btn.classList.remove('active'));
            if (btnEl) btnEl.classList.add('active');

            const vacancyCards = document.querySelectorAll('.vacancy-card-item');
            const emptyCard = document.getElementById('empty-vacancy-card');
            const emptyLabel = document.getElementById('empty-state-dept-label');
            let visibleCount = 0;

            vacancyCards.forEach(card => {
                const cardDept = card.getAttribute('data-dept');
                if (deptKey === 'all' || cardDept === deptKey) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            if (visibleCount === 0) {
                emptyCard.classList.remove('hidden');
                if (emptyLabel) {
                    emptyLabel.textContent = `${deptLabel}: 0 Active Vacancies`;
                }
            } else {
                emptyCard.classList.add('hidden');
            }
        }

        function resetToAllDepartments() {
            const firstFilterBtn = document.querySelector('.dept-filter-btn');
            selectDepartmentFilter(firstFilterBtn, 'all', 'All Departments');
        }

        // ----------------------------------------------------------------------
        // 2B. VACANCY DETAIL POP-UP MODAL HANDLERS
        // ----------------------------------------------------------------------
        function openVacancyModal(jobId) {
            const modal = document.getElementById('vacancy-modal-' + jobId);
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeVacancyModal(jobId) {
            const modal = document.getElementById('vacancy-modal-' + jobId);
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('[id^="vacancy-modal-"]').forEach(modal => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                });
                document.body.style.overflow = '';
            }
        });

        // ----------------------------------------------------------------------
        // 3. COPY RECRUITMENT EMAIL HELPER
        // ----------------------------------------------------------------------
        function copyCareerEmail(emailText, btnEl) {
            navigator.clipboard.writeText(emailText || 'career@jacos.sch.id');
            if (btnEl) {
                btnEl.textContent = 'Copied!';
                btnEl.classList.add('bg-emerald-600', 'text-white');
                setTimeout(() => {
                    btnEl.textContent = 'Copy';
                    btnEl.classList.remove('bg-emerald-600', 'text-white');
                }, 2000);
            }
        }

        // ----------------------------------------------------------------------
        // 4. TALENT POOL SPECULATIVE FORM HANDLER
        // ----------------------------------------------------------------------
        function handleTalentPoolSubmit(event) {
            event.preventDefault();
            const form = document.getElementById('talent-pool-form');
            const successBanner = document.getElementById('talent-pool-success');
            if (successBanner) {
                successBanner.classList.remove('hidden');
                form.reset();
            }
        }

        // ----------------------------------------------------------------------
        // 5. SMOOTH SCROLL-REVEAL ANIMATION CONTROLLER (INTERSECTION OBSERVER)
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
@include('partials.wa-float', ['waText' => "Assalamu'alaikum JACOS, saya ingin bertanya mengenai karier di JACOS."])
</body>
</html>