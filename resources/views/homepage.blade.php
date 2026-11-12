<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jakarta Cosmopolite Islamic School (JACOS) | World Class Islamic School</title>
    <meta name="description" content="Jakarta Cosmopolite Islamic School (JACOS) - Giving Birth to a Globally Competitive Islamic Generation. Preschool, Kindergarten, and Primary School in East Jakarta.">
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
         03. CUSTOM CSS (NAVBAR STATES, 3D FLIP CARDS, 5 EXPANDING CARDS, NHS STYLE)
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

        /* Bottom Hero Links (Preschool & Kindergarten | Primary School) */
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
           B. 3D FLIP CARD MECHANISM (WELCOME TO JACOS - PRESCHOOL & PRIMARY)
           ---------------------------------------------------------------------- */
        .flip-card-perspective {
            perspective: 1600px;
        }
        .flip-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transition: transform 0.85s cubic-bezier(0.34, 1.45, 0.64, 1);
            transform-style: preserve-3d;
        }
        .flip-card-perspective.is-flipped .flip-card-inner {
            transform: rotateY(180deg);
        }
        .flip-card-front,
        .flip-card-back {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            border-radius: 1.75rem;
            overflow: hidden;
        }
        .flip-card-back {
            transform: rotateY(180deg);
        }

        /* ----------------------------------------------------------------------
           D. EDUCATION LEVEL CARDS (LEARN MORE BUTTON CONTROLS THE FLIP)
           ---------------------------------------------------------------------- */
        .jacos-stage-perspective {
            perspective: 1400px;
        }
        .jacos-stage-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transition: transform 0.75s cubic-bezier(0.4, 0.2, 0.2, 1);
            transform-style: preserve-3d;
        }
        .jacos-stage-card.is-flipped .jacos-stage-inner {
            transform: rotateY(180deg);
        }
        .jacos-stage-face {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            border-radius: 2.25rem;
            overflow: hidden;
        }
        .jacos-stage-front {
            z-index: 2;
            pointer-events: auto;
        }
        .jacos-stage-back {
            transform: rotateY(180deg);
            z-index: 1;
            pointer-events: none;
        }
        .jacos-stage-card.is-flipped .jacos-stage-front {
            pointer-events: none !important;
            z-index: 1;
        }
        .jacos-stage-card.is-flipped .jacos-stage-back {
            pointer-events: auto !important;
            z-index: 30;
        }


        /* ----------------------------------------------------------------------
           C. 5 HORIZONTAL EXPANDING ACCORDION CARDS (OUTSTANDING GENERATIONS)
           - Fixed so collapsed cards never have overlapping or messy text
           ---------------------------------------------------------------------- */
        .program-expand-container {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        @media (min-width: 1024px) {
            .program-expand-container {
                flex-direction: row;
                height: 540px;
                gap: 1.15rem;
            }
        }
        .program-expand-card {
            position: relative;
            overflow: hidden;
            border-radius: 1.5rem;
            cursor: pointer;
            transition: flex 0.65s cubic-bezier(0.25, 1, 0.35, 1), box-shadow 0.4s ease;
            flex: 1;
            min-height: 110px;
        }
        @media (min-width: 1024px) {
            .program-expand-card {
                min-height: 100%;
            }
            .program-expand-card.active {
                flex: 3.8;
            }
        }
        @media (max-width: 1023px) {
            .program-expand-card {
                min-height: 96px;
                transition: all 0.5s ease;
            }
            .program-expand-card.active {
                min-height: 440px;
            }
        }

        /* Expanded Content State: Hidden completely when card is collapsed */
        .program-expand-card .expanded-content-panel {
            opacity: 0;
            visibility: hidden;
            max-height: 0;
            overflow: hidden;
            transform: translateY(16px);
            transition: opacity 0.35s ease, transform 0.4s ease, visibility 0.35s;
            pointer-events: none;
        }
        .program-expand-card.active .expanded-content-panel {
            opacity: 1;
            visibility: visible;
            max-height: 500px;
            transform: translateY(0);
            transition: opacity 0.45s ease 0.2s, transform 0.45s ease 0.2s, visibility 0s;
            pointer-events: auto;
        }

        /* Top-Right Category Pill: Only visible when card is active */
        .program-expand-card .pillar-category-pill {
            opacity: 0;
            visibility: hidden;
            transform: scale(0.9);
            transition: all 0.25s ease;
        }
        .program-expand-card.active .pillar-category-pill {
            opacity: 1;
            visibility: visible;
            transform: scale(1);
            transition: all 0.4s ease 0.2s;
        }

        /* Top Bar alignment when collapsed vs active on Desktop */
        @media (min-width: 1024px) {
            .program-expand-card:not(.active) .pillar-top-bar {
                justify-content: center;
            }
            .program-expand-card:not(.active) .pillar-category-pill {
                display: none;
            }
        }

        /* Vertical Title on Collapsed Cards (Desktop) */
        .collapsed-vertical-label {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            white-space: nowrap;
            letter-spacing: 0.14em;
            transition: opacity 0.3s ease;
        }
        .program-expand-card.active .collapsed-vertical-wrapper {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            height: 0;
        }
        @media (max-width: 1023px) {
            .program-expand-card.active .collapsed-mobile-title {
                display: none;
            }
        }

        /* ----------------------------------------------------------------------
           D. CELEBRATING INDIVIDUALITY (STEPPED PORTRAIT CAROUSEL LAYOUT)
           ---------------------------------------------------------------------- */
        .nhs-watermark-bg {
            position: relative;
            isolation: isolate;
            background-color: #F4F5F8;
        }

        .nhs-watermark-bg::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;

            background-image: url("/Asset/watermark-jacos.svg");
            background-repeat: repeat;
            background-position: center;
            background-size: 80px 80px;

            opacity: 0.045;
        }

        .indiv-vertical-tag {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            white-space: nowrap;
        }

        #indiv-carousel-Viewport {
            position: relative;
            width: 100%;
            height: 410px;
            overflow: hidden;
        }

        #indiv-cards-track {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .indiv-portrait-card {
            position: absolute;
            left: 50%;
            top: 50%;
            border-radius: 2rem;
            transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                        width 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                        height 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                        opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                        filter 0.65s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform, width, height, opacity, filter;
        }

        @media (max-width: 767px) {
            #indiv-carousel-Viewport {
                height: 310px;
            }
        }

        /* ----------------------------------------------------------------------
           E. SMOOTH SCROLL-REVEAL ANIMATIONS (INTERSECTION OBSERVER)
           - Smoothly animates sections and cards into view while scrolling down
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
        .reveal-delay-500 { transition-delay: 500ms; }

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

        @keyframes jacosMarquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .jacos-marquee-track {
            display: flex;
            width: max-content;
            animation: jacosMarquee 32s linear infinite;
        }
        .jacos-marquee-track:hover {
            animation-play-state: paused;
        }
    </style>
    @includeIf('partials.trilingual-support')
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
                <a href="https://wa.me/6282140000477" target="_blank" rel="noopener noreferrer" data-i18n="nav.contact" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Contact Us</a>
            </div>
        </div>
    </header>


    <!-- ==========================================================================
         SECTION 2: FULL-SCREEN HERO SECTION
         - Features Video/Gallery switcher icons in center
         - Bottom quick links: Preschool & Kindergarten | Primary School
         ========================================================================== -->
    <section id="home" class="relative w-full h-screen min-h-[680px] flex flex-col justify-between overflow-hidden bg-slate-900 select-none">
        
        <!-- 2.1 Background Media Layers -->
        <div class="absolute inset-0 z-0">
            <div id="hero-video-mode" class="relative w-full h-full transition-opacity duration-700 opacity-100">
                <video autoplay muted loop playsinline class="w-full h-full object-cover object-center scale-105">
                    <source src="{{ asset('Asset/NEW JACOS MARS.mp4') }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-jacos-indigo/30 to-black/90"></div>
            </div>
        </div>

        <!-- Top Spacer for Fixed Navbar -->
        <div class="h-24 relative z-10"></div>
    </section>


    <!-- ==========================================================================
         SECTION 3: WELCOME TO JACOS + 2 INTERACTIVE 3D FLIP CARDS
         - Left Card: Preschool & Kindergarten (Flips on click to reveal details)
         - Right Card: Primary School (Flips on click to reveal details)
         ========================================================================== -->
    <section id="welcome-jacos" class="py-24 lg:py-32 bg-white relative overflow-hidden">
        <!-- Decorative Brand Blurs -->
        <div class="absolute top-12 left-0 w-96 h-96 bg-jacos-blueLight3/20 rounded-full blur-3xl -z-0 pointer-events-none"></div>
        <div class="absolute bottom-12 right-0 w-96 h-96 bg-jacos-goldLight3/30 rounded-full blur-3xl -z-0 pointer-events-none"></div>

        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10">
            
            <!-- 3.1 Editorial "Welcome to JACOS" Header -->
            <div class="reveal-on-scroll max-w-4xl mx-auto text-center mb-16 lg:mb-20">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-jacos-indigo text-jacos-gold font-heading font-extrabold text-xs uppercase tracking-[0.2em] mb-4">
                    <span class="w-2 h-2 rounded-full bg-jacos-gold"></span>
                    Welcome to JACOS
                </div>

                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-jacos-blue leading-[1.15]">
                    Jakarta Cosmopolite Islamic School
                </h2>

                <p class="font-heading font-bold text-xs sm:text-sm uppercase tracking-widest text-jacos-indigoLight1 mt-4">
                    Nurturing Faith &bull; Building Character &bull; Inspiring Joyful Learning
                </p>

                <p class="font-body text-slate-600 text-base sm:text-lg leading-relaxed mt-6">
                    At <strong>Jakarta Cosmopolite Islamic School (JACOS)</strong>, we believe school should be a <em>"second home"</em> a safe, clean, and inspiring place for students to explore, ask questions, and learn to lead with kindness. Here, we develop a generation that is spiritually grounded, intellectually curious, creative, and ready to compete on the global stage.
                </p>
            </div>

            <!-- 3.2 Two Interactive 3D Flip Cards Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10">

    <!-- CARD 1: PRESCHOOL & KINDERGARTEN -->
    <div id="stage-card-early" class="jacos-stage-card jacos-stage-perspective reveal-on-scroll reveal-delay-100 h-[500px] sm:h-[540px]">
        <div class="jacos-stage-inner shadow-editorial rounded-[2.25rem]">

            <!-- SISI DEPAN: hanya tombol Learn More yang membalik kartu -->
            <div class="jacos-stage-face jacos-stage-front bg-slate-900 flex flex-col justify-between p-7 sm:p-10 text-white">
                <img src="Asset/Homepage/Preschool_Kindergarten.png"
                     alt="Preschool & Kindergarten"
                     class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo via-jacos-indigo/55 to-black/30"></div>

                <div class="relative z-10 flex items-center justify-between gap-4">
                    <span class="px-4 py-2 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider shadow">
                        AGES 2.5 – 6 YEARS
                    </span>
                    <button type="button"
                            onclick="document.getElementById('stage-card-early').classList.add('is-flipped')"
                            class="px-5 py-2.5 rounded-full bg-white/20 hover:bg-jacos-gold hover:text-jacos-indigo backdrop-blur-md border border-white/40 text-white font-heading font-bold text-xs sm:text-sm inline-flex items-center gap-2 transition-all cursor-pointer shadow-lg">
                        <i class="ph-bold ph-arrows-clockwise text-base"></i>
                        <span>Learn more</span>
                    </button>
                </div>

                <div class="relative z-10 mt-auto">
                    <span class="text-jacos-gold font-heading font-extrabold text-xs uppercase tracking-[0.16em]">
                        EARLY CHILDHOOD EDUCATION
                    </span>
                    <h3 class="font-heading font-extrabold text-3xl sm:text-4xl text-white mt-1.5">
                        Preschool &amp; Kindergarten
                    </h3>
                    <p class="text-white/90 text-sm sm:text-base leading-relaxed mt-3">
                        Building a joyful foundation of Islamic faith, noble manners (Adab), sensory discovery, and trilingual readiness in a warm, play based environment.
                    </p>
                    <div class="mt-6 pt-4 border-t border-white/20 text-jacos-gold font-heading font-extrabold text-xs uppercase tracking-widest">
                        PRESCHOOL (P1–P2) &bull; KINDERGARTEN (K1–K2)
                    </div>
                </div>
            </div>

            <!-- SISI BELAKANG -->
            <div class="jacos-stage-face jacos-stage-back bg-gradient-to-br from-jacos-indigo via-jacos-indigo to-jacos-blue p-7 sm:p-10 text-white border-2 border-jacos-gold flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-4 pb-4 border-b border-white/15">
                        <span class="px-3.5 py-1.5 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider">
                            Preschool &amp; Kindergarten
                        </span>
                        <button type="button"
                                onclick="document.getElementById('stage-card-early').classList.remove('is-flipped')"
                                class="px-4 py-2 rounded-full bg-white/15 hover:bg-white/25 text-white font-heading font-bold text-xs inline-flex items-center gap-1.5 cursor-pointer">
                            <i class="ph-bold ph-arrow-u-up-left"></i>
                            <span>Back</span>
                        </button>
                    </div>

                    <h4 class="font-heading font-extrabold text-2xl sm:text-3xl text-jacos-gold mt-5">
                        Key Learning Pillars
                    </h4>
                    <p class="text-white/85 text-sm mt-2 leading-relaxed">
                        Dirancang khusus untuk menumbuhkan rasa ingin tahu, kemandirian, dan kecintaan anak pada Al-Qur'an sejak usia dini.
                    </p>

                    <ul class="mt-5 space-y-3 text-sm text-white/95">
                        <li class="flex items-center gap-3">
                            <i class="ph-fill ph-check-circle text-jacos-gold text-lg shrink-0"></i>
                            <span>Islamic Habit, Daily Du'a &amp; Juz 30 Tahfiz Foundation</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="ph-fill ph-check-circle text-jacos-gold text-lg shrink-0"></i>
                            <span>Montessori-Inspired Sensory &amp; Motoric Play</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="ph-fill ph-check-circle text-jacos-gold text-lg shrink-0"></i>
                            <span>Trilingual Immersion (English, Arabic &amp; Bahasa Indonesia)</span>
                        </li>
                    </ul>
                </div>

                <div class="pt-5 border-t border-white/15 flex flex-wrap items-center gap-3">
                    <a href="https://wa.me/6282140000477?text=Assalamu'alaikum%20JACOS,%20saya%20ingin%20mendaftar%20Book%20a%20Trial%20Class%20untuk%20Preschool/Kindergarten."
                       target="_blank"
                       rel="noopener noreferrer"
                       class="flex-1 py-3.5 px-5 rounded-xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider text-center inline-flex items-center justify-center gap-2 shadow-lg transition-all">
                        <span>Book a Trial Class</span>
                        <i class="ph-bold ph-whatsapp-logo text-base"></i>
                    </a>
                    <a href="{{ url('/admission') }}"
                       class="flex-1 py-3.5 px-5 rounded-xl bg-white/15 hover:bg-white hover:text-jacos-indigo text-white border border-white/30 font-heading font-extrabold text-xs uppercase tracking-wider text-center inline-flex items-center justify-center gap-2 transition-all">
                        <span>Enquire Admission</span>
                        <i class="ph-bold ph-arrow-right text-base"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- CARD 2: PRIMARY SCHOOL -->
    <div id="stage-card-primary" class="jacos-stage-card jacos-stage-perspective reveal-on-scroll reveal-delay-200 h-[500px] sm:h-[540px]">
        <div class="jacos-stage-inner shadow-editorial rounded-[2.25rem]">

            <!-- SISI DEPAN: hanya tombol Learn More yang membalik kartu -->
            <div class="jacos-stage-face jacos-stage-front bg-slate-900 flex flex-col justify-between p-7 sm:p-10 text-white">
                <img src="Asset/Homepage/Primary_School.png"
                     alt="Primary School"
                     class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo via-jacos-indigo/55 to-black/30"></div>

                <div class="relative z-10 flex items-center justify-between gap-4">
                    <span class="px-4 py-2 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider shadow">
                        AGES 6 – 12 YEARS
                    </span>
                    <button type="button"
                            onclick="document.getElementById('stage-card-primary').classList.add('is-flipped')"
                            class="px-5 py-2.5 rounded-full bg-white/20 hover:bg-jacos-gold hover:text-jacos-indigo backdrop-blur-md border border-white/40 text-white font-heading font-bold text-xs sm:text-sm inline-flex items-center gap-2 transition-all cursor-pointer shadow-lg">
                        <i class="ph-bold ph-arrows-clockwise text-base"></i>
                        <span>Learn more</span>
                    </button>
                </div>

                <div class="relative z-10 mt-auto">
                    <span class="text-jacos-gold font-heading font-extrabold text-xs uppercase tracking-[0.16em]">
                        GLOBAL ELEMENTARY EDUCATION
                    </span>
                    <h3 class="font-heading font-extrabold text-3xl sm:text-4xl text-white mt-1.5">
                        Primary School
                    </h3>
                    <p class="text-white/90 text-sm sm:text-base leading-relaxed mt-3">
                        Empowering future Muslim leaders through rigorous international STEAM academics, Qur'anic Tahfiz, and personalized talent incubation.
                    </p>
                    <div class="mt-6 pt-4 border-t border-white/20 text-jacos-gold font-heading font-extrabold text-xs uppercase tracking-widest">
                        PRIMARY GRADES 1 – 6 &bull; CAMBRIDGE &amp; NATIONAL CURRICULUM
                    </div>
                </div>
            </div>

            <!-- SISI BELAKANG -->
            <div class="jacos-stage-face jacos-stage-back bg-gradient-to-br from-jacos-indigo via-jacos-indigo to-jacos-blue p-7 sm:p-10 text-white border-2 border-jacos-gold flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-4 pb-4 border-b border-white/15">
                        <span class="px-3.5 py-1.5 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider">
                            Primary School (Grades 1–6)
                        </span>
                        <button type="button"
                                onclick="document.getElementById('stage-card-primary').classList.remove('is-flipped')"
                                class="px-4 py-2 rounded-full bg-white/15 hover:bg-white/25 text-white font-heading font-bold text-xs inline-flex items-center gap-1.5 cursor-pointer">
                            <i class="ph-bold ph-arrow-u-up-left"></i>
                            <span>Back</span>
                        </button>
                    </div>

                    <h4 class="font-heading font-extrabold text-2xl sm:text-3xl text-jacos-gold mt-5">
                        Primary Excellence Highlights
                    </h4>
                    <p class="text-white/85 text-sm mt-2 leading-relaxed">
                        Memadukan kurikulum akademik berstandar global dengan pembinaan kepemimpinan Islam dan penguasaan teknologi masa depan.
                    </p>

                    <ul class="mt-5 space-y-3 text-sm text-white/95">
                        <li class="flex items-center gap-3">
                            <i class="ph-fill ph-check-circle text-jacos-gold text-lg shrink-0"></i>
                            <span>Integrated Global STEAM, Coding &amp; Robotics Lab</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="ph-fill ph-check-circle text-jacos-gold text-lg shrink-0"></i>
                            <span>Structured Tahfiz Al-Qur'an &amp; Islamic Character Building</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="ph-fill ph-check-circle text-jacos-gold text-lg shrink-0"></i>
                            <span>Public Speaking, Entrepreneurship &amp; Global Diplomacy</span>
                        </li>
                    </ul>
                </div>

                <div class="pt-5 border-t border-white/15 flex flex-wrap items-center gap-3">
                    <a href="https://wa.me/6282140000477?text=Assalamu'alaikum%20JACOS,%20saya%20ingin%20mendaftar%20Book%20a%20Trial%20Class%20untuk%20Primary%20School."
                       target="_blank"
                       rel="noopener noreferrer"
                       class="flex-1 py-3.5 px-5 rounded-xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider text-center inline-flex items-center justify-center gap-2 shadow-lg transition-all">
                        <span>Book a Trial Class</span>
                        <i class="ph-bold ph-whatsapp-logo text-base"></i>
                    </a>
                    <a href="{{ url('/admission') }}"
                       class="flex-1 py-3.5 px-5 rounded-xl bg-white/15 hover:bg-white hover:text-jacos-indigo text-white border border-white/30 font-heading font-extrabold text-xs uppercase tracking-wider text-center inline-flex items-center justify-center gap-2 transition-all">
                        <span>Enquire Admission</span>
                        <i class="ph-bold ph-arrow-right text-base"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
        </div>
    </section>


    <!-- ==========================================================================
         SECTION 4: MEET OUR VISIONARIES + VISION & MISSION (VISI & MISI)
         ========================================================================== -->
    <section id="visionaries" class="py-24 lg:py-32 bg-slate-50 border-t border-slate-200/80 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-[28rem] h-[28rem] bg-jacos-blue/5 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[28rem] h-[28rem] bg-jacos-indigo/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-[1560px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10">
            
            <!-- 4.1 Section Header -->
            <div class="reveal-on-scroll max-w-3xl mx-auto text-center mb-16 lg:mb-20">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-jacos-indigo/10 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-[0.2em] mb-4">
                    <span class="w-2 h-2 rounded-full bg-jacos-gold"></span>
                    Leadership &amp; Board of Experts
                </div>
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-jacos-indigo leading-tight">
                    Meet Our <span class="text-jacos-blue">Visionaries</span>
                </h2>
                <p class="font-body text-slate-600 text-base sm:text-lg leading-relaxed mt-4">
                    Guided by internationally respected scholars, philanthropists, medical specialists, curriculum architects, and parenting psychologists dedicated to nurturing a world class Islamic generation.
                </p>
            </div>

            <!-- 4.2 Top Row: Founder & Co-Founder -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6 mb-8 lg:mb-10">

    <!-- 1. UJUNG KIRI: Dr. Nawar Ariffin (Executive Advisor) -->
    <article class="reveal-on-scroll reveal-delay-100 bg-white rounded-3xl p-6 shadow-editorial border border-slate-100 hover:border-jacos-blue/40 transition-all duration-500 flex flex-col h-full group">
        <div class="flex flex-col items-center text-center pb-5 border-b border-slate-100">
            <div class="w-20 h-20 rounded-2xl overflow-hidden bg-jacos-indigo shrink-0 border-2 border-jacos-blueLight2 shadow-md mb-4">
                <img src="Asset/Petinggi/Dr. Nawar Ariffin.jpg" 
                     alt="Dr. Nawar Ariffin" 
                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                     onerror="this.src='https://placehold.co/200x200/2F3181/FFFFFF?text=NA'">
            </div>
            <span class="inline-block px-3 py-1 rounded-full bg-jacos-blue/10 text-jacos-blue font-heading font-extrabold text-[9px] uppercase tracking-wider mb-2">
                Executive Advisor
            </span>
            <h3 class="font-heading font-extrabold text-[15px] text-jacos-indigo leading-snug">
                Dr. Nawar Ariffin
            </h3>
        </div>

        <ul class="space-y-3 mt-5 text-slate-600 text-xs leading-relaxed flex-1">
            <li class="flex items-start gap-2.5">
                <span class="w-1.5 h-1.5 rounded-full bg-jacos-blue mt-1.5 shrink-0"></span>
                <span>He is a graduate of the University of Malaya and currently a practicing Consultant Paediatric Orthopaedic Surgeon.</span>
            </li>
            <li class="flex items-start gap-2.5">
                <span class="w-1.5 h-1.5 rounded-full bg-jacos-blue mt-1.5 shrink-0"></span>
                <span>He believes that optimal child growth physically, mentally, and spiritually can only be achieved through a holistic learning ecosystem.</span>
            </li>
        </ul>

        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-[9px] font-heading font-bold text-jacos-indigoLight1 uppercase tracking-wider">
            <span>University of Malaya</span>
            <i class="ph-fill ph-first-aid text-base text-jacos-blue"></i>
        </div>
    </article>

    <!-- 2. KIRI: Prof. Madya Dr. Hj. Betania Kartika (Academic Director) -->
    <article class="reveal-on-scroll reveal-delay-200 bg-white rounded-3xl p-6 shadow-editorial border border-slate-100 hover:border-jacos-blue/40 transition-all duration-500 flex flex-col h-full group">
        <div class="flex flex-col items-center text-center pb-5 border-b border-slate-100">
            <div class="w-20 h-20 rounded-2xl overflow-hidden bg-jacos-blue shrink-0 border-2 border-jacos-gold shadow-md mb-4">
                <img src="Asset/Petinggi/Prof Beta.png" 
                     alt="Prof. Madya Dr. Hj. Betania Kartika" 
                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                     onerror="this.src='https://placehold.co/200x200/0D72B5/FFFFFF?text=BK'">
            </div>
            <span class="inline-block px-3 py-1 rounded-full bg-jacos-gold/30 text-jacos-indigo font-heading font-extrabold text-[9px] uppercase tracking-wider mb-2">
                Academic Director
            </span>
            <h3 class="font-heading font-extrabold text-[15px] text-jacos-indigo leading-snug">
                Prof. Madya Dr. Hj. Betania Kartika, M.A.
            </h3>
        </div>

        <ul class="space-y-3 mt-5 text-slate-600 text-xs leading-relaxed flex-1">
            <li class="flex items-start gap-2.5">
                <span class="w-1.5 h-1.5 rounded-full bg-jacos-blue mt-1.5 shrink-0"></span>
                <span>From Los Angeles to Kuala Lumpur, Prof. Betania’s journey in education brings a world-class perspective to our school.</span>
            </li>
            <li class="flex items-start gap-2.5">
                <span class="w-1.5 h-1.5 rounded-full bg-jacos-blue mt-1.5 shrink-0"></span>
                <span>Her teaching experiences across America, Australia, Europe, Africa, and Asia play a pivotal role in designing the curriculum of JACOS.</span>
            </li>
        </ul>

        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-[9px] font-heading font-bold text-jacos-indigoLight1 uppercase tracking-wider">
            <span>32+ Yrs Curriculum</span>
            <i class="ph-fill ph-graduation-cap text-base text-jacos-blue"></i>
        </div>
    </article>

    <!-- 3. TENGAH: Assoc. Prof. Dr. KH. Didi Supandi (Founder) -->
    <article class="reveal-on-scroll reveal-delay-300 bg-white rounded-3xl p-6 shadow-editorial border border-jacos-gold hover:border-jacos-blue transition-all duration-500 flex flex-col h-full group relative overflow-hidden">
        <!-- Highlight gradient background for Founder -->
        <div class="absolute inset-0 bg-gradient-to-b from-jacos-gold/5 to-transparent pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col items-center text-center pb-5 border-b border-slate-100">
            <div class="w-24 h-24 rounded-2xl overflow-hidden bg-jacos-indigo shrink-0 border-2 border-jacos-gold shadow-md mb-4">
                <img src="Asset/Petinggi/Dr. Didi Supandi, M.A.jpg"
                     alt="Assoc. Prof. Dr. KH. Didi Supandi" 
                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                     onerror="this.src='https://placehold.co/200x200/2F3181/FFD225?text=DS'">
            </div>
            <span class="inline-block px-3 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[10px] uppercase tracking-wider mb-2 shadow-sm">
                Founder
            </span>
            <h3 class="font-heading font-extrabold text-base text-jacos-indigo leading-snug">
                Assoc. Prof. Dr. KH. Didi Supandi, Lc., M.A.
            </h3>
        </div>

        <ul class="relative z-10 space-y-3 mt-5 text-slate-600 text-xs leading-relaxed flex-1">
            <li class="flex items-start gap-2.5">
                <span class="w-1.5 h-1.5 rounded-full bg-jacos-gold mt-1.5 shrink-0"></span>
                <span>Jakarta Cosmopolite Islamic School is the realization of his vision. He established this school with a humble and sincere mission to provide the best future for our children.</span>
            </li>
            <li class="flex items-start gap-2.5">
                <span class="w-1.5 h-1.5 rounded-full bg-jacos-gold mt-1.5 shrink-0"></span>
                <span>Led by a scholar from Al-Azhar University & IIUM Malaysia, he embodies the “Cosmopolite” spirit of our school.</span>
            </li>
        </ul>

        <div class="relative z-10 mt-5 pt-4 border-t border-slate-100 flex flex-col items-center gap-1.5 text-[9px] font-heading font-bold text-jacos-blue uppercase tracking-wider text-center">
            <i class="ph-fill ph-seal-check text-lg text-jacos-gold"></i>
            <span>Al-Azhar University &bull; IIUM Malaysia</span>
        </div>
    </article>

    <!-- 4. KANAN: Hj. Ida Farida (Co-Founder) -->
    <article class="reveal-on-scroll reveal-delay-400 bg-white rounded-3xl p-6 shadow-editorial border border-slate-100 hover:border-jacos-blue/40 transition-all duration-500 flex flex-col h-full group">
        <div class="flex flex-col items-center text-center pb-5 border-b border-slate-100">
            <div class="w-20 h-20 rounded-2xl overflow-hidden bg-jacos-blue shrink-0 border-2 border-jacos-gold shadow-md mb-4">
                <img src="Asset/Petinggi/Hj Ida Farida.png" 
                     alt="Hj. Ida Farida" 
                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                     onerror="this.src='https://placehold.co/200x200/0D72B5/FFD225?text=IF'">
            </div>
            <span class="inline-block px-3 py-1 rounded-full bg-jacos-blue text-white font-heading font-extrabold text-[9px] uppercase tracking-wider mb-2 shadow-sm">
                Co-Founder
            </span>
            <h3 class="font-heading font-extrabold text-[15px] text-jacos-indigo leading-snug">
                Hj. Ida Farida, S.E., M.M.
            </h3>
        </div>

        <ul class="space-y-3 mt-5 text-slate-600 text-xs leading-relaxed flex-1">
            <li class="flex items-start gap-2.5">
                <span class="w-1.5 h-1.5 rounded-full bg-jacos-blue mt-1.5 shrink-0"></span>
                <span>As an entrepreneur, she believes that women must be strong and independent. She masterfully blends professional excellence with Islamic values.</span>
            </li>
            <li class="flex items-start gap-2.5">
                <span class="w-1.5 h-1.5 rounded-full bg-jacos-blue mt-1.5 shrink-0"></span>
                <span>She personally dedicates her business profits to help those in need, including providing full educational support for "yatim" and "dhuafa".</span>
            </li>
        </ul>

        <div class="mt-5 pt-4 border-t border-slate-100 flex flex-col items-center gap-1.5 text-[9px] font-heading font-bold text-jacos-blue uppercase tracking-wider text-center">
            <i class="ph-fill ph-heart text-lg text-jacos-gold"></i>
            <span>Women Empowerment &bull; Philanthropy</span>
        </div>
    </article>

    <!-- 5. UJUNG KANAN: Elly Risman Musa (Executive Advisor) -->
    <article class="reveal-on-scroll reveal-delay-500 bg-white rounded-3xl p-6 shadow-editorial border border-slate-100 hover:border-jacos-blue/40 transition-all duration-500 flex flex-col h-full group">
        <div class="flex flex-col items-center text-center pb-5 border-b border-slate-100">
            <div class="w-20 h-20 rounded-2xl overflow-hidden bg-jacos-indigo shrink-0 border-2 border-jacos-blueLight2 shadow-md mb-4">
                <img src="Asset/Petinggi/Elly Risman.jpg" 
                     alt="Elly Risman Musa" 
                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                     onerror="this.src='https://placehold.co/200x200/2F3181/FFD225?text=ER'">
            </div>
            <span class="inline-block px-3 py-1 rounded-full bg-jacos-blue/10 text-jacos-blue font-heading font-extrabold text-[9px] uppercase tracking-wider mb-2">
                Executive Advisor
            </span>
            <h3 class="font-heading font-extrabold text-[15px] text-jacos-indigo leading-snug">
                Elly Risman Musa
            </h3>
        </div>

        <ul class="space-y-3 mt-5 text-slate-600 text-xs leading-relaxed flex-1">
            <li class="flex items-start gap-2.5">
                <span class="w-1.5 h-1.5 rounded-full bg-jacos-blue mt-1.5 shrink-0"></span>
                <span>With specialized parenting training from Florida State University, Mrs. Elly ensures that our school remains a safe haven for emotional growth.</span>
            </li>
            <li class="flex items-start gap-2.5">
                <span class="w-1.5 h-1.5 rounded-full bg-jacos-blue mt-1.5 shrink-0"></span>
                <span>We believe that a child’s success goes far beyond academics. It is deeply rooted in their mental well-being and the support they receive at home.</span>
            </li>
        </ul>

        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-[9px] font-heading font-bold text-jacos-indigoLight1 uppercase tracking-wider">
            <span>UI &bull; Florida State Univ</span>
            <i class="ph-fill ph-users-three text-base text-jacos-blue"></i>
        </div>
    </article>

</div>

            <!-- 4.4 VISION & MISSION SUB-SECTION -->
            <div class="reveal-on-scroll mt-16 lg:mt-20 rounded-[2rem] bg-gradient-to-br from-jacos-indigo via-jacos-indigo to-jacos-blue p-8 sm:p-12 lg:p-14 text-white shadow-editorial border-2 border-jacos-gold/60 relative overflow-hidden">
                <div class="absolute -right-16 -bottom-16 w-80 h-80 rounded-full bg-white/5 blur-2xl pointer-events-none"></div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center relative z-10">
                    
                    <div class="lg:col-span-5 bg-white/10 backdrop-blur-md rounded-3xl p-7 sm:p-9 border border-white/20">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-widest mb-4">
                            <i class="ph-fill ph-eye text-sm"></i>
                            <span>Our Vision</span>
                        </div>
                        <h3 class="font-heading font-extrabold text-2xl sm:text-3xl leading-snug text-white">
                            Giving Birth to a Globally Competitive Islamic Generation
                        </h3>
                        <p class="text-white/90 text-sm sm:text-base leading-relaxed mt-4">
                            To become a world class Islamic educational institution that nurtures noble character (<em>Akhlaqul Karimah</em>), spiritual depth rooted in the Qur'an and Sunnah, academic and STEAM excellence, and cosmopolitan leadership.
                        </p>
                        <div class="mt-6 pt-5 border-t border-white/15 flex items-center gap-3 text-xs font-heading font-bold uppercase tracking-widest text-jacos-goldLight1">
                            <span>Progressive</span>
                            <span>&bull;</span>
                            <span>Islamic</span>
                            <span>&bull;</span>
                            <span>International</span>
                        </div>
                    </div>

                    <div class="lg:col-span-7 space-y-5">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 text-jacos-gold font-heading font-extrabold text-xs uppercase tracking-widest">
                            <i class="ph-fill ph-compass text-sm"></i>
                            <span>Our Mission</span>
                        </div>
                        <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-white">
                            How We Realize the JACOS Vision Every Day
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                            <div class="bg-white/10 rounded-2xl p-5 border border-white/15 hover:bg-white/15 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs flex items-center justify-center mb-3">01</div>
                                <h4 class="font-heading font-bold text-sm sm:text-base text-white">Qur'anic &amp; Sunnah Integration</h4>
                                <p class="text-xs sm:text-sm text-white/80 mt-1.5 leading-relaxed">
                                    Instill authentic Islamic faith, Tahfiz Al-Qur'an, and noble daily etiquette across every aspect of learning.
                                </p>
                            </div>

                            <div class="bg-white/10 rounded-2xl p-5 border border-white/15 hover:bg-white/15 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs flex items-center justify-center mb-3">02</div>
                                <h4 class="font-heading font-bold text-sm sm:text-base text-white">Holistic STEAM &amp; Trilingual Mastery</h4>
                                <p class="text-xs sm:text-sm text-white/80 mt-1.5 leading-relaxed">
                                    Equip students with future ready STEAM skills and active proficiency in English, Arabic, and Bahasa Indonesia.
                                </p>
                            </div>

                            <div class="bg-white/10 rounded-2xl p-5 border border-white/15 hover:bg-white/15 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs flex items-center justify-center mb-3">03</div>
                                <h4 class="font-heading font-bold text-sm sm:text-base text-white">Safe, Joyful "Second Home" Ecosystem</h4>
                                <p class="text-xs sm:text-sm text-white/80 mt-1.5 leading-relaxed">
                                    Foster physical, mental, and social emotional well being through play based discovery and compassionate guidance.
                                </p>
                            </div>

                            <div class="bg-white/10 rounded-2xl p-5 border border-white/15 hover:bg-white/15 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs flex items-center justify-center mb-3">04</div>
                                <h4 class="font-heading font-bold text-sm sm:text-base text-white">School &amp; Family Synergy</h4>
                                <p class="text-xs sm:text-sm text-white/80 mt-1.5 leading-relaxed">
                                    Partner closely with parents through mindful parenting enrichment to build a harmonious foundation at school and home.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>


<!-- ==========================================================================
     SECTION 4.5: MASCOTS & HOUSES (AFTER VISION & MISSION)
     ========================================================================== -->
<section class="py-20 lg:py-28 bg-white relative overflow-hidden">
    <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16">

        <div class="reveal-on-scroll text-center max-w-3xl mx-auto mb-14">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-jacos-gold/30 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-widest mb-3">
                <i class="ph-fill ph-shield-star text-jacos-blue"></i>
                <span>JACOS Spirit &amp; House Guardians</span>
            </span>
            <h2 class="font-heading font-extrabold text-3xl sm:text-5xl text-jacos-indigo">
                Meet Our <span class="text-jacos-blue">Mascots &amp; Houses</span>
            </h2>
            <p class="text-slate-600 text-sm sm:text-base mt-3">
                Setiap karakter mencerminkan nilai keunggulan, keberanian, kebijaksanaan, dan semangat persaudaraan siswa Jakarta Cosmopolite Islamic School.
            </p>
        </div>

        <!-- 1. CARD BESAR / LEBAR DI ATAS: JEBEE & JEBOO -->
        <div class="reveal-on-scroll reveal-delay-100 rounded-[2.5rem] bg-gradient-to-r from-jacos-indigo via-jacos-indigo to-jacos-blue p-8 sm:p-12 lg:p-14 text-white border-2 border-jacos-gold shadow-editorial mb-8 relative overflow-hidden group">
            <div class="absolute -right-20 -top-20 w-80 h-80 rounded-full bg-jacos-gold/10 blur-2xl pointer-events-none"></div>
            <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-8 relative z-10">
                <div class="lg:col-span-4 flex justify-center">
                    <div class="w-48 h-48 sm:w-56 sm:h-56 rounded-full bg-white/10 backdrop-blur-md border-4 border-jacos-gold p-5 flex items-center justify-center shadow-2xl group-hover:scale-105 transition-transform duration-500">
                        <img src="{{ asset('Asset/Mascot/Jebee&Jeboo.png') }}"
                             onerror="this.src='{{ asset('Asset/LOGO-JACOS.png') }}'"
                             alt="Jebee & Jeboo"
                             class="w-full h-full object-contain drop-shadow-xl">
                    </div>
                </div>
                <div class="lg:col-span-8 text-center lg:text-left">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-widest mb-4">
                        <i class="ph-fill ph-crown"></i>
                        <span>Official School Mascots</span>
                    </span>
                    <h3 class="font-heading font-extrabold text-3xl sm:text-5xl text-white tracking-tight">
                        Jebee &amp; <span class="text-jacos-gold">Jeboo</span>
                    </h3>
                    <p class="text-white/85 text-sm sm:text-base leading-relaxed mt-4 max-w-2xl">
                        Simbol utama keceriaan, adab Islami, dan semangat eksplorasi tanpa batas di Jakarta Cosmopolite Islamic School. Jebee &amp; Jeboo menyambut setiap siswa untuk tumbuh menjadi pemimpin dunia yang berakhlak mulia.
                    </p>
                    <div class="mt-6 flex flex-wrap items-center justify-center lg:justify-start gap-3">
                        <span class="px-4 py-2 rounded-xl bg-white/10 border border-white/20 font-heading font-bold text-xs text-jacos-gold">
                            &bull; Noble Adab &amp; Faith
                        </span>
                        <span class="px-4 py-2 rounded-xl bg-white/10 border border-white/20 font-heading font-bold text-xs text-jacos-gold">
                            &bull; Joyful Discovery
                        </span>
                        <span class="px-4 py-2 rounded-xl bg-white/10 border border-white/20 font-heading font-bold text-xs text-jacos-gold">
                            &bull; Global Brotherhood
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. EMPAT CARD DI BAWAHNYA: BEARIE, GLEE, FOPPY, ROARIE -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">

            <!-- Card 1: Bearie (Jade Grizzly) -->
            <div class="reveal-on-scroll reveal-delay-200 rounded-[2rem] bg-gradient-to-b from-[#064E3B] to-[#047857] p-7 text-white border-2 border-emerald-400/40 shadow-editorial flex flex-col justify-between group hover:-translate-y-2 transition-all duration-300">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <span class="px-3.5 py-1 rounded-full bg-emerald-300 text-emerald-950 font-heading font-extrabold text-[10px] uppercase tracking-wider">
                            Jade Grizzly
                        </span>
                        <i class="ph-fill ph-tree-evergreen text-emerald-300 text-2xl"></i>
                    </div>
                    <div class="w-28 h-28 mx-auto rounded-full bg-white/10 border-2 border-emerald-300 p-3 flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <img src="{{ asset('Asset/Mascot/Bearie.png') }}"
                             onerror="this.src='{{ asset('Asset/LOGO-JACOS.png') }}'"
                             alt="Bearie - Jade Grizzly"
                             class="w-full h-full object-contain">
                    </div>
                    <h4 class="font-heading font-extrabold text-2xl text-center text-white">
                        Bearie
                    </h4>
                    <p class="text-center text-emerald-200 font-heading font-bold text-xs uppercase tracking-widest mt-1">
                        Jade Grizzly
                    </p>
                    <p class="text-white/85 text-xs sm:text-sm text-center leading-relaxed mt-3">
                        Melambangkan ketangguhan, kepedulian terhadap sesama, serta keteguhan hati dalam menjaga nilai-nilai kebaikan.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-white/15 text-center font-heading font-bold text-[11px] uppercase tracking-widest text-emerald-300">
                    Resilience &amp; Empathy
                </div>
            </div>

            <!-- Card 2: Glee (Strom Eagle) -->
            <div class="reveal-on-scroll reveal-delay-300 rounded-[2rem] bg-gradient-to-b from-[#1E3A8A] to-[#0D72B5] p-7 text-white border-2 border-sky-300/40 shadow-editorial flex flex-col justify-between group hover:-translate-y-2 transition-all duration-300">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <span class="px-3.5 py-1 rounded-full bg-sky-300 text-slate-950 font-heading font-extrabold text-[10px] uppercase tracking-wider">
                            Strom Eagle
                        </span>
                        <i class="ph-fill ph-wind text-sky-300 text-2xl"></i>
                    </div>
                    <div class="w-28 h-28 mx-auto rounded-full bg-white/10 border-2 border-sky-300 p-3 flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <img src="{{ asset('Asset/Mascot/Glee.png') }}"
                             onerror="this.src='{{ asset('Asset/LOGO-JACOS.png') }}'"
                             alt="Glee - Strom Eagle"
                             class="w-full h-full object-contain">
                    </div>
                    <h4 class="font-heading font-extrabold text-2xl text-center text-white">
                        Glee
                    </h4>
                    <p class="text-center text-sky-200 font-heading font-bold text-xs uppercase tracking-widest mt-1">
                        Strom Eagle
                    </p>
                    <p class="text-white/85 text-xs sm:text-sm text-center leading-relaxed mt-3">
                        Melambangkan visi jauh ke depan, ketajaman berpikir kritis, dan semangat terbang tinggi meraih ilmu pengetahuan.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-white/15 text-center font-heading font-bold text-[11px] uppercase tracking-widest text-sky-300">
                    Vision &amp; Wisdom
                </div>
            </div>

            <!-- Card 3: Foppy (Cinder Hollow) -->
            <div class="reveal-on-scroll reveal-delay-400 rounded-[2rem] bg-gradient-to-b from-[#B45309] to-[#D97706] p-7 text-white border-2 border-amber-300/50 shadow-editorial flex flex-col justify-between group hover:-translate-y-2 transition-all duration-300">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <span class="px-3.5 py-1 rounded-full bg-amber-200 text-amber-950 font-heading font-extrabold text-[10px] uppercase tracking-wider">
                            Cinder Hollow
                        </span>
                        <i class="ph-fill ph-fire text-amber-200 text-2xl"></i>
                    </div>
                    <div class="w-28 h-28 mx-auto rounded-full bg-white/10 border-2 border-amber-200 p-3 flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <img src="{{ asset('Asset/Mascot/Foppy.png') }}"
                             onerror="this.src='{{ asset('Asset/LOGO-JACOS.png') }}'"
                             alt="Foppy - Cinder Hollow"
                             class="w-full h-full object-contain">
                    </div>
                    <h4 class="font-heading font-extrabold text-2xl text-center text-white">
                        Foppy
                    </h4>
                    <p class="text-center text-amber-100 font-heading font-bold text-xs uppercase tracking-widest mt-1">
                        Cinder Hollow
                    </p>
                    <p class="text-white/85 text-xs sm:text-sm text-center leading-relaxed mt-3">
                        Melambangkan kecerdikan, kreativitas inovatif, serta kemampuan beradaptasi dan memecahkan masalah dengan cerdas.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-white/15 text-center font-heading font-bold text-[11px] uppercase tracking-widest text-amber-200">
                    Creativity &amp; Agility
                </div>
            </div>

            <!-- Card 4: Roarie (Thunder Roar) -->
            <div class="reveal-on-scroll reveal-delay-500 rounded-[2rem] bg-gradient-to-b from-[#991B1B] to-[#DC2626] p-7 text-white border-2 border-jacos-gold/60 shadow-editorial flex flex-col justify-between group hover:-translate-y-2 transition-all duration-300">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <span class="px-3.5 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[10px] uppercase tracking-wider">
                            Thunder Roar
                        </span>
                        <i class="ph-fill ph-lightning text-jacos-gold text-2xl"></i>
                    </div>
                    <div class="w-28 h-28 mx-auto rounded-full bg-white/10 border-2 border-jacos-gold p-3 flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <img src="{{ asset('Asset/Mascot/Roarie.png') }}"
                             onerror="this.src='{{ asset('Asset/LOGO-JACOS.png') }}'"
                             alt="Roarie - Thunder Roar"
                             class="w-full h-full object-contain">
                    </div>
                    <h4 class="font-heading font-extrabold text-2xl text-center text-white">
                        Roarie
                    </h4>
                    <p class="text-center text-jacos-gold font-heading font-bold text-xs uppercase tracking-widest mt-1">
                        Thunder Roar
                    </p>
                    <p class="text-white/85 text-xs sm:text-sm text-center leading-relaxed mt-3">
                        Melambangkan keberanian memimpin di garis depan, kepercayaan diri yang kuat, dan semangat membela kebenaran.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-white/15 text-center font-heading font-bold text-[11px] uppercase tracking-widest text-jacos-gold">
                    Courage &amp; Leadership
                </div>
            </div>

        </div>

    </div>
</section>


    <!-- ==========================================================================
         SECTION 5: PROGRAMS FOR OUTSTANDING GENERATIONS (5 EXPANDING CARDS)
         ========================================================================== -->
    <section id="outstanding-programs" class="py-24 lg:py-32 bg-white border-t border-slate-200/80 relative">
        <div class="max-w-[1400px] mx-auto px-6 sm:px-10 lg:px-16">
            
            <div class="reveal-on-scroll max-w-4xl mx-auto text-center mb-14 lg:mb-16">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-jacos-blue/10 text-jacos-blue font-heading font-extrabold text-xs uppercase tracking-[0.2em] mb-4">
                    <span class="w-2 h-2 rounded-full bg-jacos-blue"></span>
                    Holistic Curriculum &amp; Co-Curricular
                </div>

                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-jacos-indigo leading-tight">
                    Programs for <span class="text-jacos-blue">Outstanding Generations</span>
                </h2>

                <p class="font-body text-slate-600 text-base sm:text-lg leading-relaxed mt-5">
                    We offer a variety of educational programs designed to meet the needs of students in the modern era.
                </p>
                <p class="font-body text-slate-600 text-base sm:text-lg leading-relaxed mt-3">
                    Our curriculum integrates religious education with STEAM subjects, equipping students with the skills necessary for future success. In addition, we also provide extracurricular activities that support the development of students’ interests and talents, including arts, sports, and technology.
                </p>
            </div>

            <div class="reveal-on-scroll reveal-delay-100 program-expand-container">

                <!-- CARD 01 -->
                <div class="program-expand-card active shadow-editorial group" onclick="activateProgramCard(this)">
                    <img src="Asset/Homepage/Core_Curriculum.JPG" 
                         alt="Islamic Integrated Curriculum" 
                         class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo via-jacos-indigo/80 to-jacos-blue/45"></div>

                    <div class="relative z-10 h-full p-6 sm:p-8 flex flex-col justify-between text-white">
                        <div class="pillar-top-bar flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="w-11 h-11 rounded-2xl bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-base flex items-center justify-center shadow-md shrink-0">
                                    01
                                </span>
                                <span class="collapsed-mobile-title lg:hidden font-heading font-bold text-base text-white">
                                    Islamic &amp; STEAM Curriculum
                                </span>
                            </div>
                            <span class="pillar-category-pill px-3.5 py-1 rounded-full bg-white/15 backdrop-blur-md text-[11px] font-heading font-bold uppercase tracking-wider text-jacos-gold border border-white/20 whitespace-nowrap">
                                Core Curriculum
                            </span>
                        </div>

                        <div class="collapsed-vertical-wrapper hidden lg:flex flex-1 items-center justify-center py-6">
                            <span class="collapsed-vertical-label font-heading font-extrabold text-sm xl:text-base uppercase text-white/95">
                                Islamic &amp; STEAM Curriculum
                            </span>
                        </div>

                        <div class="expanded-content-panel">
                            <h3 class="font-heading font-extrabold text-xl sm:text-2xl lg:text-3xl leading-snug text-white">
                                Islamic Integrated Curriculum Based on Qur'an &amp; Hadist
                            </h3>
                            <p class="text-white/90 text-sm sm:text-base leading-relaxed mt-3">
                                We seamlessly weave Qur'anic values, authentic Sunnah, Tahfiz, and daily Du'a into modern <strong>STEAM (Science, Technology, Engineering, Arts, and Mathematics)</strong> lessons—showing students that scientific discovery and Islamic faith go hand in hand.
                            </p>
                            <div class="flex flex-wrap gap-2 pt-4">
                                <span class="px-3 py-1.5 rounded-lg bg-white/15 text-xs font-heading font-semibold border border-white/10">Qur'an &amp; Tahfiz</span>
                                <span class="px-3 py-1.5 rounded-lg bg-white/15 text-xs font-heading font-semibold border border-white/10">STEAM Integration</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD 02 -->
                <div class="program-expand-card shadow-editorial group" onclick="activateProgramCard(this)">
                    <img src="Asset/Homepage/Global_Communication.jpg" 
                         alt="Trilingual Mastery at JACOS" 
                         class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-jacos-blue via-jacos-blue/80 to-jacos-indigo/55"></div>

                    <div class="relative z-10 h-full p-6 sm:p-8 flex flex-col justify-between text-white">
                        <div class="pillar-top-bar flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="w-11 h-11 rounded-2xl bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-base flex items-center justify-center shadow-md shrink-0">
                                    02
                                </span>
                                <span class="collapsed-mobile-title lg:hidden font-heading font-bold text-base text-white">
                                    Trilingual Language Mastery
                                </span>
                            </div>
                            <span class="pillar-category-pill px-3.5 py-1 rounded-full bg-white/15 backdrop-blur-md text-[11px] font-heading font-bold uppercase tracking-wider text-jacos-gold border border-white/20 whitespace-nowrap">
                                Global Communication
                            </span>
                        </div>

                        <div class="collapsed-vertical-wrapper hidden lg:flex flex-1 items-center justify-center py-6">
                            <span class="collapsed-vertical-label font-heading font-extrabold text-sm xl:text-base uppercase text-white/95">
                                Trilingual Mastery
                            </span>
                        </div>

                        <div class="expanded-content-panel">
                            <h3 class="font-heading font-extrabold text-xl sm:text-2xl lg:text-3xl leading-snug text-white">
                                Trilingual Language Mastery
                            </h3>
                            <p class="text-white/90 text-sm sm:text-base leading-relaxed mt-3">
                                Language is the bridge to the world. JACOS immerses students daily in <strong>English</strong> for international science and global discourse, <strong>Arabic</strong> to understand the Qur'an and Islamic scholarship, and <strong>Bahasa Indonesia</strong> to honor national identity.
                            </p>
                            <div class="flex flex-wrap gap-2 pt-4">
                                <span class="px-3 py-1.5 rounded-lg bg-white/15 text-xs font-heading font-semibold border border-white/10">English Immersion</span>
                                <span class="px-3 py-1.5 rounded-lg bg-white/15 text-xs font-heading font-semibold border border-white/10">Active Arabic</span>
                                <span class="px-3 py-1.5 rounded-lg bg-white/15 text-xs font-heading font-semibold border border-white/10">Bahasa Indonesia</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD 03 -->
                <div class="program-expand-card shadow-editorial group" onclick="activateProgramCard(this)">
                    <img src="Asset/Homepage/Noble_Akhlaq.jpg" 
                         alt="Character Education and Play-Based Learning" 
                         class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo via-jacos-indigo/80 to-jacos-blue/45"></div>

                    <div class="relative z-10 h-full p-6 sm:p-8 flex flex-col justify-between text-white">
                        <div class="pillar-top-bar flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="w-11 h-11 rounded-2xl bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-base flex items-center justify-center shadow-md shrink-0">
                                    03
                                </span>
                                <span class="collapsed-mobile-title lg:hidden font-heading font-bold text-base text-white">
                                    Character &amp; Play Based Learning
                                </span>
                            </div>
                            <span class="pillar-category-pill px-3.5 py-1 rounded-full bg-white/15 backdrop-blur-md text-[11px] font-heading font-bold uppercase tracking-wider text-jacos-gold border border-white/20 whitespace-nowrap">
                                Noble Akhlaq
                            </span>
                        </div>

                        <div class="collapsed-vertical-wrapper hidden lg:flex flex-1 items-center justify-center py-6">
                            <span class="collapsed-vertical-label font-heading font-extrabold text-sm xl:text-base uppercase text-white/95">
                                Character &amp; Play Based
                            </span>
                        </div>

                        <div class="expanded-content-panel">
                            <h3 class="font-heading font-extrabold text-xl sm:text-2xl lg:text-3xl leading-snug text-white">
                                Character Education &amp; Play Based Learning
                            </h3>
                            <p class="text-white/90 text-sm sm:text-base leading-relaxed mt-3">
                                True knowledge begins with <em>Adab</em> (noble character). Through active, child-centered play, sensory exploration, and real-world projects, children cultivate honesty, responsibility, curiosity, and leadership naturally without pressure.
                            </p>
                            <div class="flex flex-wrap gap-2 pt-4">
                                <span class="px-3 py-1.5 rounded-lg bg-white/15 text-xs font-heading font-semibold border border-white/10">Adab Before Knowledge</span>
                                <span class="px-3 py-1.5 rounded-lg bg-white/15 text-xs font-heading font-semibold border border-white/10">Joyful Discovery</span>
                                <span class="px-3 py-1.5 rounded-lg bg-white/15 text-xs font-heading font-semibold border border-white/10">House System</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD 04 -->
                <div class="program-expand-card shadow-editorial group" onclick="activateProgramCard(this)">
                    <img src="Asset/Homepage/Well_Being.jpg" 
                         alt="Social-Emotional Intelligent Development" 
                         class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-jacos-blue via-jacos-blue/80 to-jacos-indigo/55"></div>

                    <div class="relative z-10 h-full p-6 sm:p-8 flex flex-col justify-between text-white">
                        <div class="pillar-top-bar flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="w-11 h-11 rounded-2xl bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-base flex items-center justify-center shadow-md shrink-0">
                                    04
                                </span>
                                <span class="collapsed-mobile-title lg:hidden font-heading font-bold text-base text-white">
                                    Social Emotional Intelligence
                                </span>
                            </div>
                            <span class="pillar-category-pill px-3.5 py-1 rounded-full bg-white/15 backdrop-blur-md text-[11px] font-heading font-bold uppercase tracking-wider text-jacos-gold border border-white/20 whitespace-nowrap">
                                Well Being
                            </span>
                        </div>

                        <div class="collapsed-vertical-wrapper hidden lg:flex flex-1 items-center justify-center py-6">
                            <span class="collapsed-vertical-label font-heading font-extrabold text-sm xl:text-base uppercase text-white/95">
                                Social-Emotional Intelligence
                            </span>
                        </div>

                        <div class="expanded-content-panel">
                            <h3 class="font-heading font-extrabold text-xl sm:text-2xl lg:text-3xl leading-snug text-white">
                                Social-Emotional Intelligent Development
                            </h3>
                            <p class="text-white/90 text-sm sm:text-base leading-relaxed mt-3">
                                Designed as a loving and bullying-free <em>"second home"</em>, JACOS nurtures self-awareness, empathy, emotional regulation, and compassionate peer relationships so every child feels valued, confident, and emotionally secure.
                            </p>
                            <div class="flex flex-wrap gap-2 pt-4">
                                <span class="px-3 py-1.5 rounded-lg bg-white/15 text-xs font-heading font-semibold border border-white/10">Empathy &amp; Kindness</span>
                                <span class="px-3 py-1.5 rounded-lg bg-white/15 text-xs font-heading font-semibold border border-white/10">Psychological Safety</span>
                                <span class="px-3 py-1.5 rounded-lg bg-white/15 text-xs font-heading font-semibold border border-white/10">Resilience</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD 05 -->
                <div class="program-expand-card shadow-editorial group" onclick="activateProgramCard(this)">
                    <img src="Asset/Homepage/Home_Synergy.jpg" 
                         alt="Family Program Enrichment" 
                         class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo via-jacos-indigo/80 to-jacos-blue/45"></div>

                    <div class="relative z-10 h-full p-6 sm:p-8 flex flex-col justify-between text-white">
                        <div class="pillar-top-bar flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="w-11 h-11 rounded-2xl bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-base flex items-center justify-center shadow-md shrink-0">
                                    05
                                </span>
                                <span class="collapsed-mobile-title lg:hidden font-heading font-bold text-base text-white">
                                    Family Program Enrichment
                                </span>
                            </div>
                            <span class="pillar-category-pill px-3.5 py-1 rounded-full bg-white/15 backdrop-blur-md text-[11px] font-heading font-bold uppercase tracking-wider text-jacos-gold border border-white/20 whitespace-nowrap">
                                Home Synergy
                            </span>
                        </div>

                        <div class="collapsed-vertical-wrapper hidden lg:flex flex-1 items-center justify-center py-6">
                            <span class="collapsed-vertical-label font-heading font-extrabold text-sm xl:text-base uppercase text-white/95">
                                Family Program Enrichment
                            </span>
                        </div>

                        <div class="expanded-content-panel">
                            <h3 class="font-heading font-extrabold text-xl sm:text-2xl lg:text-3xl leading-snug text-white">
                                Family Program Enrichment
                            </h3>
                            <p class="text-white/90 text-sm sm:text-base leading-relaxed mt-3">
                                Education thrives when school and home walk together. Guided by national parenting experts, JACOS hosts regular <strong>Mindful Parenting Seminars</strong>, family counseling, and collaborative events to harmonize values at school and at home.
                            </p>
                            <div class="flex flex-wrap gap-2 pt-4">
                                <span class="px-3 py-1.5 rounded-lg bg-white/15 text-xs font-heading font-semibold border border-white/10">Mindful Parenting</span>
                                <span class="px-3 py-1.5 rounded-lg bg-white/15 text-xs font-heading font-semibold border border-white/10">Parent-School Synergy</span>
                                <span class="px-3 py-1.5 rounded-lg bg-white/15 text-xs font-heading font-semibold border border-white/10">Family Consultations</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ==========================================================================
         SECTION 6: CELEBRATING INDIVIDUALITY (DYNAMICALLY LINKED TO FILAMENT CMS)
         ========================================================================== -->
    <section id="celebrating-individuality" class="py-24 lg:py-28 nhs-watermark-bg relative overflow-hidden select-none border-t border-slate-200/80">
        
        <!-- 6.1 Top Centered Crest, Title & Subtitle -->
        <div class="reveal-on-scroll max-w-3xl mx-auto px-6 text-center mb-10 relative z-10">
            <div class="inline-flex justify-center mb-4">
                <img src="{{ asset('Asset/LOGO-JACOS.png') }}" alt="Logo JACOS" class="w-16 h-16 object-contain transition-transform duration-300 group-hover:scale-105">
            </div>
            <h2 class="font-heading font-extrabold text-3xl sm:text-5xl text-jacos-indigo tracking-tight">
                Celebrating Individuality
            </h2>
            <p class="font-body text-slate-700 text-sm sm:text-base leading-relaxed mt-4 max-w-2xl mx-auto">
                We value and celebrate the unique potential of every individual at Jakarta Cosmopolite Islamic School. We are a community that embraces our differences and collectively nurtures each other.
            </p>
        </div>

        <!-- 6.2 Stepped Portrait Framed Cards Carousel (Connected to CSS & JS) -->
        <div class="reveal-on-scroll reveal-delay-100 relative w-full overflow-hidden py-4 z-10">
            <div id="indiv-carousel-Viewport">
                <div id="indiv-cards-track">
                    <!-- Populated dynamically via JS renderIndividualityCarousel() -->
                </div>
            </div>
        </div>

        <!-- 6.3 Bottom Bar: Centered "See More" Redirect + Right Arrow Controls -->
        <div class="reveal-on-scroll reveal-delay-200 max-w-[1280px] mx-auto px-6 sm:px-12 mt-8 relative flex items-center justify-center z-10">
            <a href="{{ route('individuality') }}" class="group flex flex-col items-center focus:outline-none">
                <span class="font-heading font-extrabold text-sm sm:text-base text-jacos-indigo group-hover:text-jacos-blue transition-colors pb-3 px-8 flex items-center gap-2">
                    <span>See More</span>
                    <i class="ph-bold ph-arrow-right text-sm text-jacos-blue group-hover:translate-x-1 transition-transform"></i>
                </span>
                <span class="w-44 sm:w-52 h-[2px] bg-jacos-blue group-hover:bg-jacos-gold transition-colors"></span>
            </a>

            @if(!empty($profiles) && count($profiles) > 1)
                <div class="absolute right-6 sm:right-12 flex items-center gap-5">
                    <button type="button" onclick="shiftIndividualityCarousel(-1)" class="p-2 text-jacos-indigo hover:text-jacos-blue transition-transform hover:-translate-x-1 focus:outline-none" aria-label="Previous Profile">
                        <i class="ph-bold ph-arrow-left text-xl"></i>
                    </button>
                    <button type="button" onclick="shiftIndividualityCarousel(1)" class="p-2 text-jacos-indigo hover:text-jacos-blue transition-transform hover:translate-x-1 focus:outline-none" aria-label="Next Profile">
                        <i class="ph-bold ph-arrow-right text-xl"></i>
                    </button>
                </div>
            @endif
        </div>

        <!-- 6.4 Student / Teacher Profile Detail Modal -->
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
                                <span class="text-xs font-heading font-bold uppercase tracking-widest text-jacos-blue">Celebrating Individuality</span>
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

    </section>

<!-- ==========================================================================
         SECTION: JACOS OFFICIAL MERCHANDISE — RUNNING ETALASE (LIFO & 1:1 SQUARE)
         ========================================================================== -->

    @php
        $etalaseItems = \Illuminate\Support\Facades\Schema::hasTable('merchandises')
            ? \App\Models\Merchandise::where('is_active', true)->latest()->orderByDesc('id')->get()
            : collect();
    @endphp

    <section id="merchandise-etalase" class="py-20 lg:py-24 bg-gradient-to-b from-white via-[#F4F5F8] to-white border-t border-slate-200/80 overflow-hidden">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 mb-12">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-jacos-gold/25 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-widest mb-3">
                        <i class="ph-fill ph-shopping-bag-open text-jacos-blue text-sm"></i>
                        <span>Official School Store</span>
                    </div>
                    <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-jacos-indigo tracking-tight">
                        JACOS Official Merchandise Etalase
                    </h2>
                    <p class="text-slate-600 text-sm sm:text-base mt-2 max-w-2xl">
                        Explore our exclusive collection of T-Shirts, Hoodies, Sweaters, Caps, and Stickers. Click any item to purchase directly via our official E-Commerce store.
                    </p>
                </div>

                <a href="{{ url('/merchandise') }}" class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-jacos-indigo hover:bg-jacos-blue text-white font-heading font-extrabold text-xs uppercase tracking-wider shadow-lg transition-all shrink-0 self-start md:self-end">
                    <span>View Full Catalog</span>
                    <i class="ph-bold ph-arrow-right text-base text-jacos-gold"></i>
                </a>
            </div>
        </div>

        @if ($etalaseItems->isEmpty())
            <!-- Keterangan Jika Belum Ada Produk yang Dijual -->
            <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16">
                <div class="bg-white rounded-3xl border-2 border-dashed border-slate-200 p-12 text-center shadow-sm">
                    <div class="w-16 h-16 rounded-2xl bg-jacos-blue/10 text-jacos-blue flex items-center justify-center mx-auto mb-4">
                        <i class="ph-duotone ph-shopping-bag-open text-3xl"></i>
                    </div>
                    <h3 class="font-heading font-extrabold text-xl text-jacos-indigo">
                        Belum ada yang dijual
                    </h3>
                    <p class="text-slate-500 text-sm mt-1">
                        Katalog merchandise resmi JACOS akan segera hadir.
                    </p>
                </div>
            </div>
        @else
            <!-- Running Etalase Container (Infinite Auto-Scrolling) -->
            <div class="relative w-full">
                <div class="pointer-events-none absolute inset-y-0 left-0 w-16 sm:w-32 bg-gradient-to-r from-white to-transparent z-10"></div>
                <div class="pointer-events-none absolute inset-y-0 right-0 w-16 sm:w-32 bg-gradient-to-l from-white to-transparent z-10"></div>

                <div class="jacos-marquee-track gap-6 px-3 py-4">
                    @for ($loopSet = 0; $loopSet < 2; $loopSet++)
                        @foreach ($etalaseItems as $item)
                            <a href="{{ $item->ecommerce_url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="w-[280px] sm:w-[300px] shrink-0 bg-white rounded-3xl border border-slate-200/90 hover:border-jacos-blue shadow-editorial p-4 flex flex-col justify-between group transition-all duration-300 hover:-translate-y-2">
                                
                                <div>
                                    <!-- Product Image Frame (Wajib 1:1 Square) -->
                                    <div class="relative w-full aspect-square rounded-2xl overflow-hidden bg-slate-100 mb-4">
                                        <img src="{{ $item->image_url }}"
                                             alt="{{ $item->name }}"
                                             class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                                        
                                        <!-- Category Pill -->
                                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-jacos-indigo/90 backdrop-blur-md text-jacos-gold font-heading font-extrabold text-[10px] uppercase tracking-wider">
                                            {{ $item->category }}
                                        </span>

                                        <!-- Badge (Hanya tampil jika bukan 'No Label') -->
                                        @if(!empty($item->badge) && $item->badge !== 'No Label')
                                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[10px] uppercase tracking-wider shadow-sm">
                                                {{ $item->badge }}
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Product Title & Description -->
                                    <div class="px-1">
                                        <h3 class="font-heading font-extrabold text-base text-jacos-indigo group-hover:text-jacos-blue transition-colors line-clamp-1">
                                            {{ $item->name }}
                                        </h3>
                                        <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                                            {{ $item->description }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Price & Direct E-Commerce CTA -->
                                <div class="mt-4 pt-3.5 border-t border-slate-100 px-1 flex items-center justify-between">
                                    <div>
                                        <span class="block text-[10px] font-heading font-bold uppercase tracking-wider text-slate-400">Price</span>
                                        <span class="font-heading font-extrabold text-base text-jacos-indigo">
                                            Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-jacos-gold group-hover:bg-jacos-blue text-jacos-indigo group-hover:text-white font-heading font-extrabold text-[11px] uppercase tracking-wider transition-colors shadow-sm">
                                        <span>Buy Now</span>
                                        <i class="ph-bold ph-arrow-up-right text-xs"></i>
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    @endfor
                </div>
            </div>
        @endif
    </section>


    <!-- ==========================================================================
         SECTION 7: OFFICIAL FOOTER (JACOS 2026 BRAND GUIDELINE COMPLIANT)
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
                    <a href="#welcome-jacos" class="px-6 py-3.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-heading font-bold text-sm uppercase tracking-wider transition-all">
                        Explore Programs
                    </a>
                </div>
            </div>

            <!-- 7.2 Main Footer Columns -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12 pb-14 border-b border-white/15">
                
                <!-- Column 1: Reversed White Logo & Mission (4 cols) -->
                <div class="lg:col-span-4 space-y-5">
                    <a href="#home" class="logo-safe-zone inline-flex items-center gap-3.5">
                        <img src="{{ asset('Asset/LOGO-JACOS.png') }}" alt="Logo JACOS" class="w-16 h-16 object-contain transition-transform duration-300 group-hover:scale-105">
                        <div class="flex flex-col justify-center leading-[1.12] font-heading font-extrabold text-white text-sm tracking-wide">
                            <span>JAKARTA</span>
                            <span>COSMOPOLITE</span>
                            <span>ISLAMIC SCHOOL</span>
                        </div>
                    </a>

                    <p class="text-white/80 text-sm leading-relaxed">
                        <strong>World Class Islamic School</strong> — Nurturing Faith, Building Character, and Inspiring Joyful Learning. Progressive • Islamic • International • Academic • Clean.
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

                <!-- Column 2: Homepage Sections Directory (2 cols) -->
                <div class="lg:col-span-2 space-y-3">
                    <h4 class="font-heading font-bold text-xs uppercase tracking-[0.2em] text-jacos-gold">Homepage</h4>
                    <ul class="space-y-2.5 text-sm text-white/80">
                        <li><a href="#home" class="hover:text-jacos-gold transition-colors">Home Showcase</a></li>
                        <li><a href="#welcome-jacos" class="hover:text-jacos-gold transition-colors">Welcome to JACOS</a></li>
                        <li><a href="#outstanding-programs" class="hover:text-jacos-gold transition-colors">5 Core Programs</a></li>
                        <li><a href="#visionaries" class="hover:text-jacos-gold transition-colors">Our Visionaries</a></li>
                        <li><a href="#celebrating-individuality" class="hover:text-jacos-gold transition-colors">Individuality</a></li>
                    </ul>
                </div>

                <!-- Column 3: Academic Levels (3 cols) -->
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="font-heading font-bold text-xs uppercase tracking-[0.2em] text-jacos-gold">Educational Stages</h4>
                    <ul class="space-y-2.5 text-sm text-white/80">
                        <li>
                            <a href="#welcome-jacos" class="hover:text-jacos-gold transition-colors">
                                Preschool P1 &amp; P2 (2.5 – 4 Years)
                            </a>
                        </li>
                        <li>
                            <a href="#welcome-jacos" class="hover:text-jacos-gold transition-colors">
                                Kindergarten K1 &amp; K2 (4 – 6 Years)
                            </a>
                        </li>
                        <li>
                            <a href="#welcome-jacos" class="hover:text-jacos-gold transition-colors">
                                Primary School (Grades 1 – 6)
                            </a>
                        </li>
                        <li>
                            <a href="#outstanding-programs" class="hover:text-jacos-gold transition-colors">
                                Family Program Enrichment
                            </a>
                        </li>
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

            <!-- 7.3 Bottom Copyright & 2026 Color Palette Proportion Indicator -->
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
         SECTION 8: JAVASCRIPT CONTROLLERS (CLEAN & FIXED)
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
        // 2. INTERACTIVE 3D FLIP CARDS (PRESCHOOL LEFT & PRIMARY SCHOOL RIGHT)
        // ----------------------------------------------------------------------
        function toggleFlipCard(cardId) {
            const cardElement = document.getElementById(cardId);
            if (cardElement) {
                cardElement.classList.toggle('is-flipped');
            }
        }

        function triggerPathwayFlip(cardId, forceFlipOpen) {
            const cardElement = document.getElementById(cardId);
            if (!cardElement) return;
            if (forceFlipOpen) {
                cardElement.classList.add('is-flipped');
            } else {
                setTimeout(() => {
                    cardElement.classList.add('is-flipped');
                }, 600);
            }
        }

        // ----------------------------------------------------------------------
        // 3. 5 EXPANDING HORIZONTAL CARDS (PROGRAMS FOR OUTSTANDING GENERATIONS)
        // ----------------------------------------------------------------------
        function activateProgramCard(clickedCard) {
            const allProgramCards = document.querySelectorAll('.program-expand-card');
            allProgramCards.forEach(card => {
                card.classList.remove('active');
            });
            clickedCard.classList.add('active');
        }

        // ----------------------------------------------------------------------
        // 4. CELEBRATING INDIVIDUALITY CAROUSEL (MURNI DATA DARI ADMIN FILAMENT)
        // ----------------------------------------------------------------------
        const jacosIndividualityProfiles = @json($profiles ?? []);
        let activeCenterProfileIndex = 0;
        let isAnimating = false;

        // Konfigurasi ukuran & posisi berjenjang (Tengah paling besar -> Kanan & Kiri mengecil bertahap)
        function getSlotGeometry(offset) {
            const isMobile = window.innerWidth < 768;
            const abs = Math.abs(offset);
            const dir = offset < 0 ? -1 : (offset > 0 ? 1 : 0);

            const desktopSlots = {
                0: { x: 0,   w: 270, h: 390, opacity: 1,    blur: 0,   z: 40 },
                1: { x: 269, w: 220, h: 330, opacity: 0.92, blur: 0,   z: 30 },
                2: { x: 485, w: 164, h: 270, opacity: 0.72, blur: 0.5, z: 20 },
                3: { x: 653, w: 124, h: 210, opacity: 0.42, blur: 1.5, z: 10 },
            };

            const mobileSlots = {
                0: { x: 0,   w: 190, h: 280, opacity: 1,    blur: 0,   z: 40 },
                1: { x: 182, w: 150, h: 235, opacity: 0.90, blur: 0,   z: 30 },
                2: { x: 326, w: 114, h: 190, opacity: 0.68, blur: 0.5, z: 20 },
                3: { x: 438, w: 86,  h: 145, opacity: 0.38, blur: 1.5, z: 10 },
            };

            const table = isMobile ? mobileSlots : desktopSlots;
            const slot = table[abs] || {
                x: isMobile ? 540 : 810,
                w: isMobile ? 70 : 100,
                h: isMobile ? 120 : 170,
                opacity: 0,
                blur: 3,
                z: 1,
            };

            return {
                x: dir * slot.x,
                w: slot.w,
                h: slot.h,
                opacity: slot.opacity,
                blur: slot.blur,
                z: slot.z,
                pointerEvents: abs <= 3 ? 'auto' : 'none',
            };
        }

        function applyCardGeometry(card, offset) {
            const g = getSlotGeometry(offset);
            card.style.width = `${g.w}px`;
            card.style.height = `${g.h}px`;
            card.style.transform = `translate3d(calc(-50% + ${g.x}px), -50%, 0)`;
            card.style.opacity = String(g.opacity);
            card.style.filter = g.blur > 0 ? `blur(${g.blur}px)` : 'none';
            card.style.zIndex = String(g.z);
            card.style.pointerEvents = g.pointerEvents;
        }

        function getCircularOffset(itemIndex, activeIndex, total) {
            if (total <= 1) return 0;
            let diff = itemIndex - activeIndex;
            const half = Math.floor(total / 2);
            while (diff > half) diff -= total;
            while (diff < -half) diff += total;
            // Jika jumlah data genap, pastikan sisi kanan-kiri konsisten
            if (total % 2 === 0 && diff === -half) {
                diff = half;
            }
            return diff;
        }

        function renderIndividualityCarousel(step = 0) {
            const track = document.getElementById('indiv-cards-track');
            if (!track) return;

            const total = jacosIndividualityProfiles.length;

            // Jika belum ada data dari Admin, tampilkan pesan kosong
            if (total === 0) {
                track.innerHTML = `
                    <div class="h-full flex items-center justify-center px-4">
                        <div class="py-12 px-8 text-center bg-white/80 rounded-3xl border border-dashed border-jacos-blue/40 max-w-md mx-auto">
                            <p class="font-heading font-bold text-sm text-jacos-indigo">Belum ada data profil prestasi yang ditambahkan dari Admin.</p>
                        </div>
                    </div>
                `;
                return;
            }

            // Buat elemen kartu hanya sesuai jumlah data asli (tidak diduplikasi)
            if (track.querySelectorAll('.indiv-portrait-card').length !== total) {
                track.innerHTML = jacosIndividualityProfiles.map((profile, idx) => `
                    <article data-card-index="${idx}"
                             onclick="handleIndividualityCardClick(${idx})"
                             class="indiv-portrait-card bg-[#0D72B5] border-[#2F3181] p-[6px] sm:p-[7px] border shadow-xl cursor-pointer group">
                        <div class="relative w-full h-full overflow-hidden rounded-[1.6rem] bg-jacos-indigo">
                            <img src="${profile.img}"
                                 alt="${profile.name}"
                                 class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105">

                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/15 to-transparent transition-colors duration-300"></div>

                            <div class="absolute top-0 left-0 bg-[#0D72B5]/95 text-white px-1.5 py-2.5 shadow-md rounded-br-xl">
                                <span class="indiv-vertical-tag block font-heading font-bold text-[10px] sm:text-[11px] tracking-wider uppercase text-jacos-gold">
                                    ${profile.tag}
                                </span>
                            </div>

                            <div class="absolute bottom-4 left-3 right-3 text-center">
                                <h3 class="font-heading font-bold text-white text-xs sm:text-base tracking-wide drop-shadow truncate">
                                    ${profile.name}
                                </h3>
                            </div>
                        </div>
                    </article>
                `).join('');
            }

            const cards = track.querySelectorAll('.indiv-portrait-card');

            cards.forEach((card, idx) => {
                const newOffset = getCircularOffset(idx, activeCenterProfileIndex, total);
                const prevOffsetAttr = card.getAttribute('data-offset');
                const prevOffset = prevOffsetAttr !== null ? parseInt(prevOffsetAttr, 10) : newOffset;

                card.setAttribute('data-offset', String(newOffset));

                // Jika kartu berputar dari ujung kiri ke ujung kanan (atau sebaliknya),
                // masukkan secara halus dari sisi luar agar tidak melintas di depan kartu tengah
                const isWrapping = (step > 0 && newOffset > prevOffset) || (step < 0 && newOffset < prevOffset);

                if (isWrapping && total > 2) {
                    const entryOffset = step > 0 ? newOffset + 1 : newOffset - 1;
                    card.style.transition = 'none';
                    applyCardGeometry(card, entryOffset);
                    card.style.opacity = '0';
                    void card.offsetWidth; // paksa reflow sebelum animasi masuk
                    card.style.transition = '';
                    applyCardGeometry(card, newOffset);
                } else {
                    card.style.transition = '';
                    applyCardGeometry(card, newOffset);
                }
            });

            setTimeout(() => {
                isAnimating = false;
            }, 450);
        }

        function shiftIndividualityCarousel(step) {
            const total = jacosIndividualityProfiles.length;
            if (total <= 1 || isAnimating) return;
            isAnimating = true;

            activeCenterProfileIndex = (activeCenterProfileIndex + step + total) % total;
            renderIndividualityCarousel(step);
        }

        function handleIndividualityCardClick(itemIdx) {
            const total = jacosIndividualityProfiles.length;
            const offset = getCircularOffset(itemIdx, activeCenterProfileIndex, total);
            if (offset === 0) {
                openIndividualityModal(itemIdx);
            } else {
                shiftIndividualityCarousel(offset);
            }
        }

        function openIndividualityModal(index) {
            const profile = jacosIndividualityProfiles[index];
            if (!profile) return;
            activeCenterProfileIndex = index;
            document.getElementById('modal-student-img').src = profile.img;
            document.getElementById('modal-student-tag').textContent = profile.tag;
            document.getElementById('modal-student-name').textContent = profile.name;
            document.getElementById('modal-student-grade').textContent = profile.grade;
            document.getElementById('modal-student-story').textContent = profile.story;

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
            const total = jacosIndividualityProfiles.length;
            if (total === 0) return;
            const nextIndex = (activeCenterProfileIndex + step + total) % total;
            openIndividualityModal(nextIndex);
            renderIndividualityCarousel(step);
        }

        window.addEventListener('resize', () => renderIndividualityCarousel(0));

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
            renderIndividualityCarousel();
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
    @include('partials.trilingual')
</body>
</html>