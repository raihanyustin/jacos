<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Admission | Jakarta Cosmopolite Islamic School (JACOS)</title>
    <meta name="description" content="Jakarta Cosmopolite Islamic School (JACOS) is currently welcoming new students through our online portal. Follow our streamlined admission procedure.">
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
        // 1. Jika variabel $admission belum dikirim dari route, ambil otomatis data terbaru dari Model
        if (!isset($admission) || $admission === null) {
            if (class_exists('\App\Models\Admission')) {
                $admission = \App\Models\Admission::latest('id')->first();
            } elseif (class_exists('\App\Models\AdmissionSetting')) {
                $admission = \App\Models\AdmissionSetting::latest('id')->first();
            }
        }

        // 2. Normalisasi stages (mendukung tipe array maupun string JSON dari database)
        $rawStages = $admission->stages ?? null;
        if (is_string($rawStages)) {
            $rawStages = json_decode($rawStages, true);
        }

        // 3. Cek apakah data Admission tersedia dan aktif
        $isActiveFlag = isset($admission->is_active) ? (bool) $admission->is_active : (isset($admission->is_open) ? (bool) $admission->is_open : true);

        $isAdmissionOpen = isset($admission) && $admission !== null && $isActiveFlag && (
            !empty($admission->heading) ||
            !empty($admission->title) ||
            !empty($admission->eyebrow) ||
            !empty($admission->description) ||
            !empty($admission->content) ||
            (!empty($rawStages) && is_array($rawStages) && count($rawStages) > 0)
        );

        $eyebrowText = $isAdmissionOpen
            ? ($admission->eyebrow ?? $admission->subtitle ?? 'JACOS Admission 2027')
            : 'Status: Admission Closed • Stay Tuned';

        $headingText = $isAdmissionOpen
            ? ($admission->heading ?? $admission->title ?? 'ONLINE SCHOOL ADMISSION 2026/2027')
            : 'No Open Admissions at the Moment';

        $descText = $isAdmissionOpen
            ? ($admission->description ?? $admission->content ?? 'Jakarta Cosmopolite Islamic School (JACOS) is currently welcoming new students through our online portal. We offer year-round enrollment, with class placement determined by the student’s age and developmental stage. We invite you to follow our streamlined admission procedure to begin your child’s journey in nurturing faith, building character, and inspiring joyful learning.')
            : 'Jakarta Cosmopolite Islamic School (JACOS) sedang tidak membuka pendaftaran siswa baru saat ini. Nantikan informasi dan jadwal pembukaan gelombang pendaftaran berikutnya melalui kanal resmi kami.';

        $applyUrl = $admission->apply_url ?? $admission->registration_link ?? 'https://jacos.sch.id/connect/';
        $waNumber = $admission->contact_whatsapp ?? $admission->whatsapp ?? '6282140000477';
        $brochureUrl = ($admission && !empty($admission->brochure_file))
            ? (str_starts_with($admission->brochure_file, 'http') || str_starts_with($admission->brochure_file, 'Asset/') ? asset($admission->brochure_file) : asset('storage/' . $admission->brochure_file))
            : asset('Asset/Brosur-SD-TK.pdf');

        // 4. Default 3 Stages jika Admin belum mengisi detail stage secara spesifik
        $defaultStages = [
            [
                'number'      => '01',
                'title'       => 'Stage One: Application & Assessment',
                'description' => 'Complete the online registration form, submit required student documents, and schedule the initial developmental observation and readiness assessment with our Admissions Team.',
            ],
            [
                'number'      => '02',
                'title'       => 'Stage Two: Assessment Results & Policy Review',
                'description' => 'Receive the official observation and assessment results, attend the parent-school interview session, and review JACOS academic policies and financial guidelines.',
            ],
            [
                'number'      => '03',
                'title'       => 'Stage Three: Final Enrollment & Welcome',
                'description' => 'Complete the final enrollment administration, uniform measurement, and receive the official welcome package for the new academic year at Jakarta Cosmopolite Islamic School.',
            ],
        ];

        $stagesList = ($isAdmissionOpen)
            ? ((!empty($rawStages) && is_array($rawStages) && count($rawStages) > 0) ? $rawStages : $defaultStages)
            : [];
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
                <a href="{{ url('/admission') }}" data-i18n="nav.admission" class="nav-item nav-link-underlined active-nav text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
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
                <a href="{{ url('/news') }}" data-i18n="nav.news" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">News</a>
                <a href="{{ url('/career') }}" data-i18n="nav.career" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Career</a>
                <a href="{{ url('/admission') }}" data-i18n="nav.admission" class="mobile-nav-link py-2 border-b border-slate-100 text-jacos-blue font-extrabold">Admission</a>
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
         SECTION 2: ADMISSION HERO BANNER
         ========================================================================== -->
    <section id="admission-hero" class="relative w-full h-[60vh] min-h-[650px] max-h-[640px] flex flex-col justify-between overflow-hidden bg-slate-900">
        
        <!-- 2.1 Background Image & Editorial Gradient -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('Asset/Admission Background.jpeg') }}" 
                 alt="Admission Jakarta Cosmopolite Islamic School" 
                 class="w-full h-full object-cover object-center scale-100 animate-[pulse_16s_ease-in-out_infinite]"
                 onerror="this.src='https://placehold.co/1920x900/2F3181/FFD225?text=JACOS+Online+Admission'">
            <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-jacos-indigo/70 to-jacos-indigo/95"></div>
        </div>

        <!-- Top Spacer for Fixed Navbar -->
        <div class="h-24 relative z-10"></div>

        <!-- 2.2 Center Hero Heading -->
        <div class="relative z-10 max-w-4xl mx-auto px-6 text-center text-white my-auto">
            <h1 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl leading-[1.12] tracking-tight">
                Jakarta Cosmopolite <span class="text-jacos-gold">Islamic School</span>
            </h1>

            <p class="font-heading font-bold text-jacos-goldLight2 text-xs sm:text-sm md:text-base uppercase tracking-[0.16em] mt-4">
                Nurturing Faith &bull; Building Character &bull; Inspiring Joyful Learning
            </p>
        </div>
    </section>


    <!-- ==========================================================================
         SECTION 3: DYNAMIC ADMISSION CONTENT (AUTO-OPENS WHEN ADMIN ADDS INFO)
         ========================================================================== -->
    <section id="online-school-admission" class="py-20 lg:py-28 nhs-watermark-bg relative overflow-hidden">
        <!-- Decorative Brand Blurs -->
        <div class="absolute top-12 left-0 w-96 h-96 bg-jacos-blueLight3/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-12 right-0 w-96 h-96 bg-jacos-goldLight3/30 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-[1160px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10">

            @if($isAdmissionOpen)
                <!-- ==============================================================
                     KONDISI 1: ADMISI TERBUKA (SAAT ADMIN MENAMBAHKAN INFORMASI)
                     ============================================================== -->
                <!-- 3.1 Main Online School Admission Card -->
                <div class="reveal-on-scroll rounded-[2.25rem] bg-white shadow-editorial border border-slate-200/90 p-8 sm:p-12 lg:p-16 relative overflow-hidden">
                    
                    <div class="absolute -right-16 -top-16 w-80 h-80 rounded-3xl bg-gradient-to-br from-jacos-blue/10 via-jacos-indigo/5 to-transparent rotate-12 pointer-events-none"></div>
                    <div class="absolute right-10 -bottom-20 w-72 h-72 rounded-3xl bg-gradient-to-tr from-jacos-gold/15 via-jacos-blue/5 to-transparent -rotate-12 pointer-events-none"></div>
                    <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-jacos-indigo via-jacos-blue to-jacos-gold"></div>

                    <div class="relative z-10 max-w-4xl">
                        <span class="block font-heading font-bold text-base sm:text-xl text-jacos-blue tracking-wide mb-2">
                            {{ $eyebrowText }}
                        </span>

                        <h2 class="font-heading font-extrabold text-2xl sm:text-4xl lg:text-[42px] text-jacos-indigo leading-tight tracking-tight uppercase">
                            {{ $headingText }}
                        </h2>

                        <div class="font-body text-slate-600 text-sm sm:text-base lg:text-[17px] leading-relaxed mt-5 space-y-3">
                            {!! nl2br(e($descText)) !!}
                        </div>

                        <div class="mt-9 flex flex-wrap items-center gap-4">
                            <a href="{{ $applyUrl }}" target="_blank" rel="noopener noreferrer" class="px-8 py-3.5 rounded-full bg-jacos-indigo hover:bg-jacos-blue text-white font-heading font-bold text-sm tracking-wide shadow-lg transition-all duration-300 hover:-translate-y-0.5 inline-block">
                                Apply Now
                            </a>

                            <a href="https://wa.me/{{ $waNumber }}?text=Assalamu'alaikum%20Tim%20Admisi%20JACOS,%20saya%20ingin%20bertanya%20mengenai%20Online%20School%20Admission%202026/2027." 
                               target="_blank" rel="noopener noreferrer"
                               class="px-8 py-3.5 rounded-full bg-white hover:bg-jacos-blue hover:text-white text-jacos-indigo border-2 border-jacos-blue font-heading font-bold text-sm tracking-wide transition-all duration-300 flex items-center gap-2 group">
                                <span>Contact us</span>
                                <i class="ph-bold ph-arrow-right text-base group-hover:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- 3.2 Dynamic Admission Stages Section (Tepat di Atas Download Brochure) -->
                @if(count($stagesList) > 0)
                    <div id="admission-stages" class="mt-14 lg:mt-16 space-y-5">
                        @foreach($stagesList as $idx => $stage)
                            @php
                                $stageNum = $idx + 1;
                                $stageTitle = $stage['title'] ?? ('Stage ' . $stageNum);
                                $stageDesc = $stage['description'] ?? $stage['info'] ?? $stage['content'] ?? '';
                            @endphp
                            <div class="reveal-on-scroll reveal-delay-100 rounded-2xl bg-white border border-slate-200/90 hover:border-jacos-blue shadow-sm hover:shadow-editorial transition-all duration-300 overflow-hidden">
                                <button type="button" onclick="toggleStageAccordion({{ $stageNum }})" class="w-full px-6 py-6 sm:px-9 sm:py-7 text-left flex items-center justify-between gap-4 group">
                                    <h3 class="font-heading font-semibold text-xl sm:text-2xl text-slate-800 group-hover:text-jacos-blue transition-colors">
                                        {{ $stageTitle }}
                                    </h3>
                                    <span id="stage-icon-{{ $stageNum }}" class="w-9 h-9 rounded-full bg-slate-100 group-hover:bg-jacos-blue/10 text-jacos-indigo flex items-center justify-center shrink-0 transition-transform duration-300">
                                        <i class="ph-bold ph-caret-down text-lg"></i>
                                    </span>
                                </button>
                                @if(!empty($stageDesc))
                                    <div id="stage-content-{{ $stageNum }}" class="hidden px-6 pb-7 sm:px-9 sm:pb-8 pt-3 border-t border-slate-100 text-slate-600 text-sm sm:text-base leading-relaxed">
                                        <div class="space-y-2">
                                            {!! nl2br(e($stageDesc)) !!}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- 3.3 Download Brochure Button -->
                <div class="reveal-on-scroll mt-10">
                    <a href="{{ $brochureUrl }}" target="_blank" rel="noopener noreferrer" 
                       class="inline-flex items-center gap-2.5 px-8 py-3.5 rounded-full bg-white hover:bg-jacos-indigo text-jacos-blue hover:text-white border-2 border-jacos-blue hover:border-jacos-indigo font-heading font-bold text-sm tracking-wide shadow-sm transition-all duration-300 group">
                        <span>Download Brochure</span>
                        <i class="ph-bold ph-arrow-right text-base group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>

            @else
                <!-- ==============================================================
                     KONDISI 2: ADMISI DITUTUP / STAY TUNED (KOTAK BERGARIS PUTUS)
                     Otomatis tampil jika belum ada data di Filament
                     ============================================================== -->
                <div id="admission-stages" class="reveal-on-scroll rounded-[2.25rem] bg-gradient-to-b from-slate-50 to-white border-2 border-dashed border-jacos-blueLight2/70 p-8 sm:p-14 lg:p-16 text-center shadow-editorial max-w-4xl mx-auto relative overflow-hidden">
                    
                    <!-- Top Status Pill -->
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-100/90 border border-amber-300 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider mb-6">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                        <span>{{ $eyebrowText }}</span>
                    </div>

                    <!-- Center Illustration Icon -->
                    <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-jacos-indigo to-jacos-blue text-jacos-gold flex items-center justify-center mx-auto shadow-lg border-4 border-white mb-6">
                        <i class="ph-duotone ph-calendar-x text-5xl"></i>
                    </div>

                    <!-- Main Heading & Subtitle -->
                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-jacos-indigo leading-snug">
                        {{ $headingText }}
                    </h2>
                    <p class="font-heading font-bold text-sm sm:text-base text-jacos-blue mt-1.5">
                        (Saat Ini Belum Membuka Pendaftaran Siswa Baru - Stay Tuned untuk Update Selanjutnya!)
                    </p>

                    <!-- Detailed Explanation -->
                    <p class="font-body text-slate-600 text-sm sm:text-base leading-relaxed max-w-2xl mx-auto mt-5">
                        {{ $descText }}
                    </p>

                    <!-- Action Buttons Inside Dashed Box -->
                    <div class="mt-9 pt-8 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="https://wa.me/{{ $waNumber }}?text=Assalamu'alaikum%20Tim%20Admisi%20JACOS,%20saya%20ingin%20mendapatkan%20informasi%20jadwal%20pembukaan%20pendaftaran%20siswa%20baru%20selanjutnya." 
                           target="_blank" rel="noopener noreferrer"
                           class="w-full sm:w-auto px-7 py-4 rounded-xl bg-jacos-indigo hover:bg-jacos-blue text-white font-heading font-extrabold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2.5 shadow-lg">
                            <i class="ph-fill ph-whatsapp-logo text-jacos-gold text-lg"></i>
                            <span>Contact Admissions for Updates</span>
                        </a>

                        <a href="{{ $brochureUrl }}" target="_blank" rel="noopener noreferrer" 
                           class="w-full sm:w-auto px-7 py-4 rounded-xl bg-white hover:bg-slate-50 text-jacos-indigo border-2 border-jacos-blue/30 hover:border-jacos-blue font-heading font-bold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2 group">
                            <i class="ph-bold ph-file-pdf text-jacos-blue text-lg"></i>
                            <span>Download School Brochure</span>
                            <i class="ph-bold ph-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>

                </div>
            @endif

        </div>
    </section>


    <!-- ==========================================================================
         SECTION 4: MODAL ONLINE ADMISSION APPLICATION
         ========================================================================== -->
    <div id="admission-apply-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-jacos-indigo/80 backdrop-blur-sm p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl max-w-xl w-full overflow-hidden shadow-2xl border-2 border-jacos-gold my-auto">
            <!-- Modal Top Header -->
            <div class="bg-gradient-to-r from-jacos-indigo to-jacos-blue p-6 sm:p-8 text-white flex items-start justify-between gap-4">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[11px] uppercase tracking-wider">
                        {{ $eyebrowText }}
                    </span>
                    <h3 class="font-heading font-extrabold text-2xl sm:text-3xl mt-2">
                        Online School Admission
                    </h3>
                    <p class="text-xs sm:text-sm text-jacos-goldLight1 font-heading font-semibold mt-1">
                        Academic Year 2026 / 2027
                    </p>
                </div>
                <button type="button" onclick="closeAdmissionModal()" class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center shrink-0">
                    <i class="ph-bold ph-x text-lg"></i>
                </button>
            </div>

            <!-- Modal Form Body -->
            <form id="admission-application-form" onsubmit="submitAdmissionForm(event)" class="p-6 sm:p-8 space-y-4">
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed pb-2 border-b border-slate-100">
                    Complete the initial application details below to begin Stage One (Application &amp; Assessment) with our Admissions Team.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">Parent / Guardian Name *</label>
                        <input type="text" id="applicant-parent-name" required placeholder="e.g., Bapak/Ibu Ahmad" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-jacos-blue">
                    </div>
                    <div>
                        <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">WhatsApp Number *</label>
                        <input type="tel" id="applicant-phone" required placeholder="0812-xxxx-xxxx" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-jacos-blue">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">Child's Full Name *</label>
                        <input type="text" id="applicant-child-name" required placeholder="Child's Full Name" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-jacos-blue">
                    </div>
                    <div>
                        <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">Program / Level *</label>
                        <select id="apply-program-input" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-jacos-blue">
                            <option value="Preschool (P1 & P2)">Preschool (P1 &amp; P2)</option>
                            <option value="Kindergarten (K1 & K2)">Kindergarten (K1 &amp; K2)</option>
                            <option value="Primary School">Primary School</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">Child's Age *</label>
                        <input type="text" id="applicant-child-age" required placeholder="e.g., 4 Years Old" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-jacos-blue">
                    </div>
                    <div>
                        <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">Notes (Optional)</label>
                        <input type="text" id="applicant-notes" placeholder="Preferred observation schedule..." class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-jacos-blue">
                    </div>
                </div>

                <div class="pt-3 flex flex-col sm:flex-row items-center justify-end gap-3 border-t border-slate-100">
                    <button type="button" onclick="closeAdmissionModal()" class="w-full sm:w-auto px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-heading font-bold text-xs uppercase tracking-wider">
                        Cancel
                    </button>
                    <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider shadow-lg flex items-center justify-center gap-2">
                        <i class="ph-fill ph-whatsapp-logo text-base"></i>
                        <span>Submit Application</span>
                    </button>
                </div>
            </form>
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
                    <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="px-6 py-3.5 rounded-xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-sm uppercase tracking-wider shadow-lg transition-all flex items-center gap-2">
                        <i class="ph-fill ph-whatsapp-logo text-xl"></i>
                        <span>WhatsApp Admissions</span>
                    </a>
                    <a href="{{ url('/programs') }}" class="px-6 py-3.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-heading font-bold text-sm uppercase tracking-wider transition-all">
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
                        <li><a href="{{ url('/programs') }}" class="hover:text-jacos-gold transition-colors">Programs</a></li>
                        <li><a href="{{ url('/news') }}" class="hover:text-jacos-gold transition-colors">News</a></li>
                        <li><a href="{{ url('/career') }}" class="hover:text-jacos-gold transition-colors">Career</a></li>
                        <li><a href="{{ url('/admission') }}" class="text-jacos-gold font-semibold">Admission</a></li>
                    </ul>
                </div>

                <!-- Column 3: Admission Procedure Links (3 cols) -->
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="font-heading font-bold text-xs uppercase tracking-[0.2em] text-jacos-gold">Admission Procedure</h4>
                    <ul class="space-y-2.5 text-sm text-white/80">
                        <li><a href="#online-school-admission" class="hover:text-jacos-gold transition-colors">{{ $headingText }}</a></li>
                        @foreach($stagesList as $idx => $stage)
                            <li>
                                <a href="#admission-stages" onclick="toggleStageAccordion({{ $idx + 1 }})" class="hover:text-jacos-gold transition-colors line-clamp-1">
                                    {{ $stage['title'] ?? ('Stage ' . ($idx + 1)) }}
                                </a>
                            </li>
                        @endforeach
                        <li><a href="{{ $brochureUrl }}" target="_blank" rel="noopener noreferrer" class="hover:text-jacos-gold transition-colors">Download Brochure (PDF)</a></li>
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

            <!-- 5.3 Bottom Copyright & 2026 Color Palette Proportion Indicator -->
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
         SECTION 6: JAVASCRIPT CONTROLLERS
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
        // 2. ADMISSION STAGES ACCORDION CONTROLLER
        // ----------------------------------------------------------------------
        function toggleStageAccordion(stageNum) {
            const contentEl = document.getElementById(`stage-content-${stageNum}`);
            const iconEl = document.getElementById(`stage-icon-${stageNum}`);
            if (!contentEl) return;

            const isHidden = contentEl.classList.contains('hidden');
            if (isHidden) {
                contentEl.classList.remove('hidden');
                if (iconEl) iconEl.classList.add('rotate-180');
            } else {
                contentEl.classList.add('hidden');
                if (iconEl) iconEl.classList.remove('rotate-180');
            }
        }

        // ----------------------------------------------------------------------
        // 3. APPLY NOW MODAL CONTROLLER
        // ----------------------------------------------------------------------
        function openAdmissionModal() {
            const modal = document.getElementById('admission-apply-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeAdmissionModal() {
            const modal = document.getElementById('admission-apply-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function submitAdmissionForm(event) {
            event.preventDefault();
            const program = document.getElementById('apply-program-input').value;
            const parentName = document.getElementById('applicant-parent-name').value;
            const phone = document.getElementById('applicant-phone').value;
            const childName = document.getElementById('applicant-child-name').value;
            const childAge = document.getElementById('applicant-child-age').value;
            const notes = document.getElementById('applicant-notes').value;

            const waMessage = `Assalamu'alaikum Admissions Team JACOS,%0A%0ASaya ingin mendaftarkan putra/putri saya pada *Online School Admission 2026/2027*:%0A- *Program*: ${program}%0A- *Nama Orang Tua*: ${parentName}%0A- *No. WhatsApp*: ${phone}%0A- *Nama Anak*: ${childName}%0A- *Usia Anak*: ${childAge}${notes ? `%0A- *Catatan*: ${notes}` : ''}%0A%0AMohon informasi tahapan selanjutnya (Stage One: Application & Assessment). Terima kasih.`;

            window.open(`https://wa.me/{{ $waNumber }}?text=${waMessage}`, '_blank');
            closeAdmissionModal();
        }

        // ----------------------------------------------------------------------
        // 4. SMOOTH SCROLL-REVEAL ANIMATION CONTROLLER (INTERSECTION OBSERVER)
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