@php
    $setting = $screeningSetting ?? \App\Models\ScreeningSetting::current();
    $boxDRules = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $setting->box_d_rules))));

    $levelOptions = [
        [
            'value'     => 'Preschool & Kindergarten',
            'quota'     => $setting->preschool_quota,
            'remaining' => $setting->preschool_remaining,
            'is_full'   => $setting->is_preschool_full,
        ],
        [
            'value'     => 'Primary School Grade 1',
            'quota'     => $setting->primary_quota,
            'remaining' => $setting->primary_remaining,
            'is_full'   => $setting->is_primary_full,
        ],
    ];

    $defaultLevel = collect($levelOptions)->firstWhere('is_full', false)['value'] ?? 'Preschool & Kindergarten';
    $isAllFull = $setting->is_quota_full;
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    @includeIf('partials.gtm-head')
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-TR3S39XZ"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
    </script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Kehadiran Observasi Kesiapan Belajar 2027/2028 | JACOS</title>
    <meta name="description" content="Formulir Konfirmasi Kehadiran Observasi Kesiapan Belajar Calon Murid Baru Preschool, Kindergarten, dan Primary School JACOS Tahun Ajaran 2027/2028.">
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
                            blueLight1: '#3D8EC5',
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
        };
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; color: #1E293B; background-color: #F4F5F8; }
        h1, h2, h3, h4, h5 { font-family: 'Montserrat', sans-serif; }
        .logo-safe-zone { padding: 0.35rem 0.5rem; }
        .nav-link-underlined { position: relative; padding-bottom: 6px; transition: color 0.3s ease; }
        .nav-link-underlined::after {
            content: ''; position: absolute; bottom: 0; left: 0; width: 100%; height: 1.5px;
            background-color: rgba(255, 255, 255, 0.55); transition: all 0.35s ease;
        }
        .nav-link-underlined:hover::after,
        .nav-link-underlined.active-nav::after {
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
        /* Hanya mengisi titik radio saat dipilih agar teks tidak ikut terblok biru */
        .peer:checked ~ .level-card .radio-dot {
            background-color: #0D72B5;
        }
    </style>
</head>
<body class="nhs-watermark-bg selection:bg-jacos-gold selection:text-jacos-indigo min-h-screen flex flex-col justify-between">
    @includeIf('partials.gtm-body')

    <!-- ==========================================================================
         SECTION 1: NAVBAR
         ========================================================================== -->
    <header id="main-navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-gradient-to-b from-black/80 via-black/40 to-transparent py-4 lg:py-5">
        <div class="relative w-full px-4 sm:px-8 lg:px-10 flex items-center justify-between">

            <!-- 1.1 Logo JACOS -->
            <a href="{{ url('/') }}" class="logo-safe-zone flex items-center gap-3.5 group focus:outline-none shrink-0 z-10" aria-label="Jakarta Cosmopolite Islamic School Home">
                <img src="{{ asset('Asset/LOGO-JACOS.png') }}" alt="Logo JACOS" class="w-14 h-14 sm:w-16 sm:h-16 object-contain transition-transform duration-300 group-hover:scale-105">
                <div id="navbar-logo-text" class="flex flex-col justify-center leading-[1.12] tracking-wide font-heading font-extrabold text-white transition-colors duration-300 text-xs sm:text-sm md:text-[15px]">
                    <span>JAKARTA</span>
                    <span>COSMOPOLITE</span>
                    <span>ISLAMIC SCHOOL</span>
                </div>
            </a>

            <!-- 1.2 Menu Navigasi Desktop -->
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

                <!-- Activity Dropdown (Aktif) -->
                <div class="relative group">
                    <a href="{{ url('/open-house') }}" class="nav-item nav-link-underlined active-nav text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors inline-flex items-center gap-1.5">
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
                                    <span data-i18n="nav.open_house_item" class="block font-heading font-extrabold text-xs text-jacos-indigo group-hover/item:text-jacos-blue transition-colors">1. Open House Registration</span>
                                    <span data-i18n="nav.open_house_sub" class="block font-body text-[11px] text-slate-500 mt-0.5">Campus Tour, Talkshow &amp; E-Ticket</span>
                                </div>
                            </a>
                            <a href="{{ url('/screening') }}" class="flex items-start gap-3 p-3 rounded-xl bg-slate-50/90 hover:bg-slate-100 transition-colors group/item">
                                <div class="w-9 h-9 rounded-xl bg-jacos-indigo text-jacos-gold flex items-center justify-center shrink-0 transition-colors mt-0.5">
                                    <i class="ph-fill ph-student text-lg"></i>
                                </div>
                                <div>
                                    <span data-i18n="nav.screening_title" class="block font-heading font-extrabold text-xs text-jacos-blue transition-colors">2. Screening Siswa (Observasi)</span>
                                    <span data-i18n="nav.screening_sub" class="block font-body text-[11px] text-slate-500 mt-0.5">Observasi Kesiapan Belajar 2027/2028</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <a href="{{ url('/merchandise') }}" data-i18n="nav.merchandise" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Merchandise
                </a>
            </nav>

            <!-- 1.3 Contact Us + Bahasa + Hamburger -->
            <div class="flex items-center justify-end space-x-4 shrink-0 z-10">
                <a href="https://wa.me/6282140000477" target="_blank" rel="noopener noreferrer" data-i18n="nav.contact" class="nav-item nav-link-underlined hidden lg:inline-block text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Contact Us
                </a>

                <div class="relative" id="lang-switcher-container">
                    <button type="button" id="lang-switcher-btn" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white/15 hover:bg-white/25 border border-white/30 text-white font-heading font-bold text-xs uppercase tracking-wider backdrop-blur-md transition-all focus:outline-none shadow-sm">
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
                    <button type="button" onclick="document.getElementById('mobile-programs-submenu').classList.toggle('hidden'); document.getElementById('mobile-programs-icon').classList.toggle('rotate-180');" class="w-full py-2 flex items-center justify-between text-left hover:text-jacos-blue focus:outline-none">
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
                    <button type="button" onclick="document.getElementById('mobile-openhouse-submenu').classList.toggle('hidden'); document.getElementById('mobile-openhouse-icon').classList.toggle('rotate-180');" class="w-full py-2 flex items-center justify-between text-left text-jacos-blue font-extrabold focus:outline-none">
                        <span data-i18n="nav.activity">Activity</span>
                        <i id="mobile-openhouse-icon" class="ph-bold ph-caret-down text-xs transition-transform duration-300"></i>
                    </button>
                    <div id="mobile-openhouse-submenu" class="pl-4 mt-2 mb-1 space-y-2.5 border-l-2 border-jacos-gold">
                        <a href="{{ url('/open-house') }}" data-i18n="nav.open_house_item" class="mobile-nav-link block py-1 text-xs font-semibold text-slate-600 hover:text-jacos-blue">1. Open House Registration</a>
                        <a href="{{ url('/screening') }}" data-i18n="nav.screening_title" class="mobile-nav-link block py-1 text-xs font-extrabold text-jacos-blue">2. Screening Siswa (Observasi)</a>
                    </div>
                </div>
                <a href="{{ url('/merchandise') }}" data-i18n="nav.merchandise" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Merchandise</a>
                <a href="https://wa.me/6282140000477" target="_blank" rel="noopener noreferrer" data-i18n="nav.contact" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Contact Us</a>
            </div>
        </div>
    </header>

    <!-- ==========================================================================
         SECTION 2: HERO HEADER — OBSERVASI KESIAPAN BELAJAR 2027/2028
         ========================================================================== -->
    <section class="relative w-full min-h-[460px] lg:min-h-[520px] pt-32 pb-16 lg:pt-40 lg:pb-20 bg-gradient-to-br from-[#1E205E] via-jacos-indigo to-jacos-blue text-white border-b-4 border-jacos-gold overflow-hidden flex items-center">
        <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-jacos-blue/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-jacos-gold/15 blur-3xl"></div>

        <div class="max-w-[1360px] w-full mx-auto px-6 sm:px-10 lg:px-16 relative z-10 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-widest mb-5 shadow-md">
                <i class="ph-fill ph-student text-sm"></i>
                <span>Tahun Ajaran 2027/2028</span>
            </span>

            <h1 class="font-heading font-extrabold text-2xl sm:text-4xl lg:text-5xl leading-tight tracking-tight uppercase max-w-4xl mx-auto">
                Konfirmasi Kehadiran Observasi Kesiapan Belajar Calon Murid Baru JACOS
            </h1>

            <p class="text-white/90 text-sm sm:text-base mt-4 leading-relaxed max-w-3xl mx-auto">
                Assalamu'alaikum warahmatullahi wabarakatuh. Dear Parents, Jakarta Cosmopolite Islamic School (JACOS) akan menyelenggarakan kegiatan Observasi Kesiapan Belajar bagi calon murid Preschool, Kindergarten, dan Primary School Tahun Ajaran 2027/2028. Kami mohon kesediaan Bapak/Ibu untuk membaca informasi berikut dan memberikan konfirmasi kehadiran melalui formulir ini.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4 mt-8">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 backdrop-blur-sm text-xs font-heading font-semibold">
                    <i class="ph-fill ph-calendar-check text-jacos-gold text-base"></i>
                    <span>Pelaksanaan: {{ $setting->event_date_text }}</span>
                </div>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 backdrop-blur-sm text-xs font-heading font-semibold">
                    <i class="ph-fill ph-map-pin text-jacos-gold text-base"></i>
                    <span>{{ $setting->location_text }}</span>
                </div>
                @if($setting->preschool_remaining !== null)
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full {{ $setting->is_preschool_full ? 'bg-rose-500 text-white' : 'bg-white/10 border border-white/20 text-white' }} backdrop-blur-sm text-xs font-heading font-semibold">
                        <i class="ph-fill ph-chair text-jacos-gold text-base"></i>
                        <span>Preschool &amp; Kindergarten: {{ $setting->is_preschool_full ? 'Penuh' : 'Limited Seats' }}</span>
                    </div>
                @endif
                @if($setting->primary_remaining !== null)
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full {{ $setting->is_primary_full ? 'bg-rose-500 text-white' : 'bg-white/10 border border-white/20 text-white' }} backdrop-blur-sm text-xs font-heading font-semibold">
                        <i class="ph-fill ph-chair text-jacos-gold text-base"></i>
                        <span>Primary School: {{ $setting->is_primary_full ? 'Penuh' : 'Limited Seats' }}</span>
                    </div>
                @endif
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-jacos-gold text-jacos-indigo text-xs font-heading font-extrabold shadow">
                    <i class="ph-fill ph-clock-countdown text-base"></i>
                    <span>Batas Konfirmasi: {{ $setting->deadline_short }}</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         SECTION 3: GRID BENTO
         ========================================================================== -->
    <main class="max-w-[1360px] w-full mx-auto px-6 sm:px-10 lg:px-16 py-12 lg:py-16 flex-1">

        <!-- BANNER KONFIRMASI BERHASIL -->
        @if(session('screening_success'))
            @php $conf = session('screening_success'); @endphp
            <div id="screening-success-banner" class="mb-10 bg-white rounded-[2.25rem] border-2 border-jacos-gold shadow-editorial overflow-hidden">
                <div class="bg-gradient-to-r from-jacos-indigo to-jacos-blue px-6 sm:px-10 py-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-white">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-jacos-gold text-jacos-indigo flex items-center justify-center shrink-0">
                            <i class="ph-fill ph-check-circle text-3xl"></i>
                        </div>
                        <div>
                            <span class="text-[11px] font-heading font-extrabold uppercase tracking-widest text-jacos-gold">Konfirmasi Berhasil Tersimpan</span>
                            <h2 class="font-heading font-extrabold text-xl sm:text-2xl text-white">
                                Terima Kasih, {{ $conf['parent_name'] }}!
                            </h2>
                            <p class="text-xs text-white/85 mt-0.5">
                                Bukti konfirmasi telah dikirim ke email <strong>{{ $conf['email'] }}</strong> dan tercatat di sistem Admin JACOS.
                            </p>
                        </div>
                    </div>
                    <div class="bg-white/15 border border-white/30 rounded-2xl px-4 py-2 text-center shrink-0">
                        <span class="block text-[10px] uppercase tracking-widest text-white/80">Kode Konfirmasi</span>
                        <strong class="font-heading font-extrabold text-lg text-jacos-gold tracking-wider">{{ $conf['confirmation_code'] }}</strong>
                    </div>
                </div>

                <div class="p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                    <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <span class="text-xs text-slate-400 font-heading font-bold uppercase">Calon Murid</span>
                            <p class="font-heading font-extrabold text-jacos-indigo mt-1">{{ $conf['student_name'] }}</p>
                            <p class="text-xs text-jacos-blue font-semibold mt-0.5">{{ $conf['target_level'] }}</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-jacos-gold/15 border border-jacos-gold">
                            <span class="text-xs text-jacos-indigo font-heading font-bold uppercase">Status Kehadiran</span>
                            <p class="font-heading font-extrabold text-lg text-jacos-indigo mt-1">{{ $conf['attendance_status'] }}</p>
                            <p class="text-xs text-slate-600 mt-0.5">{{ $setting->event_date_text }}</p>
                        </div>
                    </div>

                    @if(!empty($conf['whatsapp_url']))
                        <div class="lg:col-span-4 flex flex-col gap-2.5">
                            <a href="{{ $conf['whatsapp_url'] }}"
                               id="auto-wa-trigger"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="w-full py-3.5 px-5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-heading font-extrabold text-xs uppercase tracking-wider flex items-center justify-center gap-2 shadow-lg transition-all">
                                <i class="ph-fill ph-whatsapp-logo text-lg"></i>
                                <span>Kirim Konfirmasi via WhatsApp</span>
                            </a>
                            <span class="text-[11px] text-slate-500 text-center">
                                Jika WhatsApp belum terbuka otomatis, klik tombol hijau di atas.
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            @if(!empty($conf['whatsapp_url']))
                <script>
                    window.addEventListener('DOMContentLoaded', function () {
                        const waUrl = @json($conf['whatsapp_url']);
                        if (waUrl) {
                            setTimeout(() => window.open(waUrl, '_blank', 'noopener,noreferrer'), 600);
                        }
                    });
                </script>
            @endif
        @endif

        @if($errors->any())
            <div class="mb-8 p-5 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <div class="font-heading font-extrabold flex items-center gap-2 mb-1">
                    <i class="ph-fill ph-warning-circle text-lg"></i>
                    <span>Mohon periksa kembali isian formulir Anda:</span>
                </div>
                <ul class="list-disc list-inside space-y-1 text-xs">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- GRID UTAMA 2 KOLOM: [A | B], [C | D], DAN [F FULL-WIDTH] -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">

            <!-- KOTAK A: Tujuan dan Peran Hasil Observasi -->
            <section id="box-a" class="bg-white rounded-[2.25rem] p-7 sm:p-9 shadow-editorial border border-slate-100 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3.5 mb-5">
                        <span class="w-10 h-10 rounded-2xl bg-jacos-indigo text-jacos-gold font-heading font-extrabold text-base flex items-center justify-center shrink-0 shadow-sm">A</span>
                        <h2 class="font-heading font-extrabold text-lg sm:text-xl text-jacos-indigo uppercase">
                            Tujuan dan Peran Hasil Observasi
                        </h2>
                    </div>

                    <div class="space-y-3.5 text-sm text-slate-600 leading-relaxed">
                        <p>
                            Observasi kesiapan belajar dilaksanakan bersama tim psikolog profesional untuk memperoleh gambaran mengenai kesiapan anak dalam mengikuti proses pembelajaran pada jenjang yang dituju. Pengamatan mencakup berbagai aspek perkembangan dan kesiapan belajar sesuai usia anak.
                        </p>
                        <p>
                            Melalui kegiatan ini, tim psikolog akan memberikan catatan dan rekomendasi profesional mengenai apakah anak telah siap mengikuti pendidikan di JACOS pada jenjang yang dituju, atau memerlukan dukungan, penyesuaian pembelajaran, maupun tindak lanjut tertentu.
                        </p>
                        <p>
                            Hasil observasi dan rekomendasi tim psikolog menjadi salah satu bahan pertimbangan JACOS dalam proses penerimaan murid baru. Keputusan sekolah tidak didasarkan semata-mata pada satu sesi observasi. Apabila diperlukan, sekolah dapat melakukan tindak lanjut dan berdiskusi lebih lanjut dengan orang tua.
                        </p>
                    </div>
                </div>

                <div class="mt-6 p-4 rounded-2xl bg-jacos-blue/5 border border-jacos-blue/20 text-jacos-indigo text-xs sm:text-sm leading-relaxed">
                    Kegiatan ini bukan ujian akademik yang menuntut anak mempersiapkan materi atau mengejar nilai tertentu. Kami berharap setiap anak dapat mengikuti observasi secara alami dan nyaman, sesuai tahap perkembangannya. Informasi yang diperoleh dari kegiatan ini akan digunakan secara terbatas untuk keperluan observasi, pertimbangan penerimaan murid, dan perencanaan dukungan pembelajaran, dengan tetap memperhatikan kerahasiaan data anak.
                </div>
            </section>

            <!-- KOTAK B: Jadwal dan Lokasi Pelaksanaan (Dapat Diedit Admin) -->
            <section id="box-b" class="bg-white rounded-[2.25rem] p-7 sm:p-9 shadow-editorial border border-slate-100 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3.5 mb-5">
                        <span class="w-10 h-10 rounded-2xl bg-jacos-indigo text-jacos-gold font-heading font-extrabold text-base flex items-center justify-center shrink-0 shadow-sm">B</span>
                        <h2 class="font-heading font-extrabold text-lg sm:text-xl text-jacos-indigo uppercase">
                            Jadwal dan Lokasi Pelaksanaan
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-start gap-3">
                            <i class="ph-fill ph-calendar-blank text-2xl text-jacos-blue shrink-0 mt-0.5"></i>
                            <div>
                                <span class="text-[11px] font-heading font-bold uppercase tracking-wider text-slate-400 block">Hari / Tanggal</span>
                                <strong class="font-heading font-extrabold text-sm text-jacos-indigo">{{ $setting->event_date_text }}</strong>
                            </div>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-start gap-3">
                            <i class="ph-fill ph-map-pin text-2xl text-jacos-blue shrink-0 mt-0.5"></i>
                            <div>
                                <span class="text-[11px] font-heading font-bold uppercase tracking-wider text-slate-400 block">Lokasi Pelaksanaan</span>
                                <strong class="font-heading font-extrabold text-xs sm:text-sm text-jacos-indigo">{{ $setting->location_text }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="p-5 rounded-2xl border-2 border-jacos-indigo/15 bg-gradient-to-br from-white to-slate-50">
                            <span class="inline-block px-3 py-1 rounded-full bg-jacos-indigo text-jacos-gold font-heading font-extrabold text-[11px] uppercase tracking-wider">
                                PRIMARY SCHOOL (GRADE 1)
                            </span>
                            <div class="text-xs sm:text-sm text-slate-600 mt-2.5 whitespace-pre-line leading-relaxed">{{ $setting->box_b_primary_info }}</div>
                        </div>

                        <div class="p-5 rounded-2xl border-2 border-jacos-blue/20 bg-gradient-to-br from-white to-sky-50/40">
                            <span class="inline-block px-3 py-1 rounded-full bg-jacos-blue text-white font-heading font-extrabold text-[11px] uppercase tracking-wider">
                                PRESCHOOL &amp; KINDERGARTEN
                            </span>
                            <div class="text-xs sm:text-sm text-slate-600 mt-2.5 whitespace-pre-line leading-relaxed">{{ $setting->box_b_preschool_info }}</div>
                        </div>
                    </div>
                </div>

                @if(!empty($setting->box_b_important_note))
                    <div class="mt-5 p-4 rounded-2xl bg-jacos-gold/20 border border-jacos-gold text-xs sm:text-sm text-jacos-indigo leading-relaxed">
                        <strong>Penting:</strong> {{ $setting->box_b_important_note }}
                    </div>
                @endif
            </section>

            <!-- KOTAK C: Bentuk dan Estimasi Durasi Observasi (Tanpa Grade 4 & Tanpa Pilihan Jam) -->
            <section id="box-c" class="bg-white rounded-[2.25rem] p-7 sm:p-9 shadow-editorial border border-slate-100 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3.5 mb-5">
                        <span class="w-10 h-10 rounded-2xl bg-jacos-indigo text-jacos-gold font-heading font-extrabold text-base flex items-center justify-center shrink-0 shadow-sm">C</span>
                        <h2 class="font-heading font-extrabold text-lg sm:text-xl text-jacos-indigo uppercase">
                            Bentuk dan Estimasi Durasi Observasi
                        </h2>
                    </div>

                    <div class="space-y-4">
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80">
                            <span class="text-xs font-heading font-extrabold text-jacos-blue uppercase block">
                                1. Primary School Grade 1
                            </span>
                            <ul class="text-xs sm:text-sm text-slate-600 mt-2 space-y-1.5 leading-relaxed">
                                <li>&bull; Observasi dilaksanakan secara berkelompok (klasikal), dengan sekitar 10–15 anak per kelas.</li>
                                <li>&bull; Setiap kelas didampingi satu psikolog dan satu guru JACOS.</li>
                            </ul>
                            <div class="mt-3 pt-2.5 border-t border-slate-200/80 text-xs font-heading font-extrabold text-jacos-indigo">
                                Estimasi durasi: 90–120 menit
                            </div>
                        </div>

                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80">
                            <span class="text-xs font-heading font-extrabold text-jacos-blue uppercase block">
                                2. Preschool &amp; Kindergarten
                            </span>
                            <ul class="text-xs sm:text-sm text-slate-600 mt-2 space-y-1.5 leading-relaxed">
                                <li>&bull; Observasi dilaksanakan secara individual, dengan satu psikolog untuk setiap anak.</li>
                                <li>&bull; Orang tua diperbolehkan mendampingi anak sesuai arahan psikolog.</li>
                            </ul>
                            <div class="mt-3 pt-2.5 border-t border-slate-200/80 text-xs font-heading font-extrabold text-jacos-indigo">
                                Estimasi durasi: 15–20 menit per anak
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- KOTAK D & E: Ketentuan Peserta (Dapat Diedit Admin) & Batas Waktu -->
            <section id="box-d" class="bg-white rounded-[2.25rem] p-7 sm:p-9 shadow-editorial border border-slate-100 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3.5 mb-5">
                        <span class="w-10 h-10 rounded-2xl bg-jacos-indigo text-jacos-gold font-heading font-extrabold text-base flex items-center justify-center shrink-0 shadow-sm">D</span>
                        <h2 class="font-heading font-extrabold text-lg sm:text-xl text-jacos-indigo uppercase">
                            Ketentuan dan Persiapan Peserta
                        </h2>
                    </div>

                    <ol class="space-y-3 text-xs sm:text-sm text-slate-600 list-decimal list-inside leading-relaxed">
                        @foreach($boxDRules as $rule)
                            @php $parts = explode(':', $rule, 2); @endphp
                            <li>
                                @if(count($parts) === 2)
                                    <strong>{{ trim($parts[0]) }}:</strong> {{ trim($parts[1]) }}
                                @else
                                    {{ $rule }}
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </div>

                <!-- E. BATAS WAKTU KONFIRMASI -->
                <div class="mt-7 p-5 rounded-2xl bg-gradient-to-r from-jacos-indigo to-jacos-blue text-white">
                    <span class="text-[11px] font-heading font-extrabold uppercase tracking-widest text-jacos-gold block">
                        E. Batas Waktu Konfirmasi
                    </span>
                    <p class="font-heading font-extrabold text-base sm:text-lg mt-1">
                        {{ $setting->deadline_full }}
                    </p>
                    <p class="text-xs text-white/85 mt-1.5 leading-relaxed">
                        Konfirmasi diperlukan untuk membantu sekolah dan tim psikolog mempersiapkan pembagian kelompok, jadwal individual, dan kebutuhan teknis pelaksanaan observasi.
                    </p>
                </div>
            </section>

            <!-- KOTAK F & G: Formulir Konfirmasi Kehadiran -->
            <section id="box-f" class="lg:col-span-2 bg-white rounded-[2.25rem] p-7 sm:p-10 lg:p-12 shadow-editorial border-2 border-jacos-gold/80">

                <!-- Header Kotak F -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 pb-6 border-b border-slate-200/80">
                    <div class="flex items-center gap-3.5">
                        <span class="w-11 h-11 rounded-2xl bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-lg flex items-center justify-center shrink-0 shadow-sm">F</span>
                        <div>
                            <h2 class="font-heading font-extrabold text-xl sm:text-2xl text-jacos-indigo uppercase">
                                Formulir Konfirmasi Kehadiran
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                                Mohon lengkapi data di bawah ini dengan benar. Bukti konfirmasi akan dikirimkan otomatis ke Email &amp; WhatsApp.
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 self-start sm:self-center">
                        @if($setting->preschool_remaining !== null)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl {{ $setting->is_preschool_full ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-800' }} font-heading font-extrabold text-xs">
                                <i class="ph-fill ph-chair text-sm"></i>
                                <span>Preschool &amp; Kindergarten: {{ $setting->is_preschool_full ? 'Penuh' : 'Limited Seats' }}</span>
                            </span>
                        @endif
                        @if($setting->primary_remaining !== null)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl {{ $setting->is_primary_full ? 'bg-rose-100 text-rose-700' : 'bg-sky-100 text-sky-800' }} font-heading font-extrabold text-xs">
                                <i class="ph-fill ph-chair text-sm"></i>
                                <span>Primary School: {{ $setting->is_primary_full ? 'Penuh' : 'Limited Seats' }}</span>
                            </span>
                        @endif
                        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-xl bg-jacos-indigo/5 border border-jacos-indigo/15 text-jacos-indigo font-heading font-bold text-xs">
                            <i class="ph-fill ph-check-square-offset text-jacos-blue text-base"></i>
                            <span>Batas Pengisian: {{ $setting->deadline_short }}</span>
                        </span>
                    </div>
                </div>

                @if(!$setting->is_open || $isAllFull)
                    <div class="p-10 rounded-3xl bg-slate-50 border-2 border-dashed border-slate-200 text-center">
                        <i class="ph-duotone ph-lock-simple text-4xl text-jacos-indigo mb-3 inline-block"></i>
                        <h3 class="font-heading font-extrabold text-xl text-jacos-indigo">
                            {{ $isAllFull ? 'Kuota Seat Observasi Sudah Penuh' : 'Formulir Konfirmasi Sedang Ditutup' }}
                        </h3>
                        <p class="text-sm text-slate-500 mt-2 max-w-lg mx-auto">
                            Silakan hubungi WhatsApp Admisi JACOS untuk informasi jadwal observasi berikutnya.
                        </p>
                        <a href="https://wa.me/6282140000477" target="_blank" rel="noopener noreferrer"
                           class="mt-5 inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-heading font-extrabold text-xs uppercase tracking-wider shadow-md transition-all">
                            <i class="ph-fill ph-whatsapp-logo text-lg"></i>
                            <span>Hubungi WhatsApp Admisi</span>
                        </a>
                    </div>
                @else
                    <form action="{{ route('screening.confirm') }}" method="POST" class="space-y-8" id="screening-form">
                        @csrf
                        <input type="hidden" name="screening_setting_id" value="{{ $setting->id }}">
                        <input type="hidden" name="submission_token" value="{{ \Illuminate\Support\Str::uuid() }}">

                        <!-- BLOK 1: Identitas Calon Murid & Orang Tua (Poin 1 – 4) -->
                        <div class="p-6 sm:p-7 rounded-3xl bg-slate-50/80 border border-slate-200/80 space-y-6">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200/70">
                                <i class="ph-fill ph-identification-card text-jacos-blue text-xl"></i>
                                <h3 class="font-heading font-extrabold text-sm uppercase tracking-wider text-jacos-indigo">
                                    Data Calon Murid &amp; Orang Tua / Wali
                                </h3>
                            </div>

                            <!-- 1. Nama Lengkap Calon Murid -->
                            <div>
                                <label for="student_name" class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-2">
                                    1. Nama Lengkap Calon Murid <span class="text-rose-500">*</span>
                                </label>
                                <input id="student_name" type="text" name="student_name" value="{{ old('student_name') }}" required
                                       placeholder="Masukkan nama lengkap calon murid"
                                       class="w-full px-4 py-3.5 rounded-xl bg-white border border-slate-200 focus:border-jacos-blue focus:ring-2 focus:ring-jacos-blue/15 outline-none text-sm transition-all">
                            </div>

                            <!-- 2. Jenjang Pendidikan yang Dituju (Kuota Terpisah, Tanpa Text Blok) -->
                            <div>
                                <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-3">
                                    2. Jenjang Pendidikan yang Dituju (2027/2028) <span class="text-rose-500">*</span>
                                </label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach($levelOptions as $lvl)
                                        <label class="cursor-pointer select-none">
                                            <input type="radio" name="target_level" value="{{ $lvl['value'] }}"
                                                   data-is-full="{{ $lvl['is_full'] ? '1' : '0' }}"
                                                   onchange="handleAttendanceChange()"
                                                   class="peer sr-only"
                                                   {{ old('target_level', $defaultLevel) === $lvl['value'] ? 'checked' : '' }} required>
                                            <div class="level-card px-4 py-3.5 rounded-xl bg-white border-2 border-slate-200 peer-checked:border-jacos-blue peer-checked:bg-jacos-blue/10 hover:border-jacos-blue/50 text-xs sm:text-sm font-heading font-bold text-jacos-indigo transition-all flex items-center justify-between gap-3">
                                                <div class="flex items-center gap-3">
                                                    <span class="radio-dot w-3.5 h-3.5 rounded-full border-2 border-jacos-blue bg-white shrink-0 transition-colors"></span>
                                                    <span class="bg-transparent">{{ $lvl['value'] }}</span>
                                                </div>
                                                @if($lvl['remaining'] !== null)
                                                    <span class="px-2.5 py-1 rounded-lg text-[10px] font-heading font-extrabold uppercase shrink-0 {{ $lvl['is_full'] ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-800' }}">
                                                        {{ $lvl['is_full'] ? 'Penuh' : 'Limited Seats' }}
                                                    </span>
                                                @endif
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                <p id="level-full-warning" class="hidden mt-2.5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs font-heading font-bold text-rose-700">
                                    Kuota hadir untuk jenjang yang dipilih sudah penuh. Silakan pilih jenjang lain, konfirmasi "Tidak Hadir", atau hubungi WhatsApp Admisi JACOS.
                                </p>
                            </div>

                            <!-- 3. Nama Lengkap Orang Tua / Wali -->
                            <div>
                                <label for="parent_name" class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-2">
                                    3. Nama Lengkap Orang Tua / Wali <span class="text-rose-500">*</span>
                                </label>
                                <input id="parent_name" type="text" name="parent_name" value="{{ old('parent_name') }}" required
                                       placeholder="Nama lengkap Ayah / Bunda / Wali"
                                       class="w-full px-4 py-3.5 rounded-xl bg-white border border-slate-200 focus:border-jacos-blue focus:ring-2 focus:ring-jacos-blue/15 outline-none text-sm transition-all">
                            </div>

                            <!-- 4. Nomor WhatsApp & Email -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label for="whatsapp" class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-2">
                                        4. Nomor WhatsApp Aktif Orang Tua / Wali <span class="text-rose-500">*</span>
                                    </label>
                                    <input id="whatsapp" type="text" name="whatsapp" value="{{ old('whatsapp') }}" required
                                           placeholder="0812xxxxxxxx"
                                           class="w-full px-4 py-3.5 rounded-xl bg-white border border-slate-200 focus:border-jacos-blue focus:ring-2 focus:ring-jacos-blue/15 outline-none text-sm transition-all">
                                </div>

                                <div id="email-field-wrapper">
                                    <label for="email" class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-2">
                                        Alamat Email Aktif Orang Tua / Wali <span class="text-rose-500">*</span>
                                    </label>
                                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                           placeholder="orangtua@email.com"
                                           class="w-full px-4 py-3.5 rounded-xl bg-white border {{ $errors->has('email') ? 'border-rose-500 ring-2 ring-rose-500/20' : 'border-slate-200 focus:border-jacos-blue focus:ring-2 focus:ring-jacos-blue/15' }} outline-none text-sm transition-all">
                                    @error('email')
                                        <p class="mt-2 flex items-center gap-1.5 text-xs font-heading font-bold text-rose-600">
                                            <i class="ph-fill ph-warning-circle text-base shrink-0"></i>
                                            <span>{{ $message }}</span>
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- BLOK 2: Konfirmasi Kehadiran (Poin 5 — Tanpa Pilihan Jam) -->
                        <div class="p-6 sm:p-7 rounded-3xl bg-slate-50/80 border border-slate-200/80 space-y-6">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200/70">
                                <i class="ph-fill ph-calendar-check text-jacos-blue text-xl"></i>
                                <h3 class="font-heading font-extrabold text-sm uppercase tracking-wider text-jacos-indigo">
                                    Konfirmasi Kehadiran Observasi
                                </h3>
                            </div>

                            <div>
                                <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-3">
                                    5. Apakah anak akan hadir pada kegiatan Observasi Kesiapan Belajar, {{ $setting->event_date_text }}? <span class="text-rose-500">*</span>
                                </label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <label class="block cursor-pointer select-none">
                                        <input type="radio" name="attendance_status" value="Hadir"
                                               onchange="handleAttendanceChange()"
                                               class="peer sr-only"
                                               {{ old('attendance_status', 'Hadir') === 'Hadir' ? 'checked' : '' }} required>
                                        <div class="p-4 rounded-2xl bg-white border-2 border-slate-200 peer-checked:border-emerald-600 peer-checked:bg-emerald-50/80 transition-all flex items-center gap-3.5">
                                            <i class="ph-fill ph-check-circle text-emerald-600 text-2xl shrink-0"></i>
                                            <span class="text-xs sm:text-sm font-heading font-bold text-slate-800">
                                                Ya, anak kami akan hadir sesuai jadwal yang ditentukan.
                                            </span>
                                        </div>
                                    </label>

                                    <label class="block cursor-pointer select-none">
                                        <input type="radio" name="attendance_status" value="Tidak Hadir"
                                               onchange="handleAttendanceChange()"
                                               class="peer sr-only"
                                               {{ old('attendance_status') === 'Tidak Hadir' ? 'checked' : '' }}>
                                        <div class="p-4 rounded-2xl bg-white border-2 border-slate-200 peer-checked:border-rose-600 peer-checked:bg-rose-50/80 transition-all flex items-center gap-3.5">
                                            <i class="ph-fill ph-x-circle text-rose-600 text-2xl shrink-0"></i>
                                            <span class="text-xs sm:text-sm font-heading font-bold text-slate-800">
                                                Tidak, anak kami berhalangan hadir.
                                            </span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- BLOK 3: Informasi Tambahan & Persetujuan (Poin 6 – 9) -->
                        <div class="p-6 sm:p-7 rounded-3xl bg-slate-50/80 border border-slate-200/80 space-y-6">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200/70">
                                <i class="ph-fill ph-file-text text-jacos-blue text-xl"></i>
                                <h3 class="font-heading font-extrabold text-sm uppercase tracking-wider text-jacos-indigo">
                                    Catatan Observasi &amp; Pernyataan Persetujuan
                                </h3>
                            </div>

                            <!-- Khusus Peserta yang Hadir (Poin 6 & 7) -->
                            <div id="attending-fields-group" class="space-y-5">
                                <div>
                                    <label for="special_notes" class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-2">
                                        6. Apakah terdapat informasi khusus yang perlu diketahui tim psikolog atau panitia agar anak dapat mengikuti kegiatan dengan nyaman? (Opsional)
                                    </label>
                                    <textarea id="special_notes" name="special_notes" rows="3"
                                              placeholder="Tuliskan catatan atau informasi khusus anak (jika ada)..."
                                              class="w-full px-4 py-3.5 rounded-xl bg-white border border-slate-200 focus:border-jacos-blue outline-none text-xs sm:text-sm">{{ old('special_notes') }}</textarea>
                                </div>

                                <div class="p-5 rounded-2xl bg-jacos-gold/15 border-2 border-jacos-gold">
                                    <input type="hidden" name="observation_consent" value="1">
                                    <label class="flex items-start gap-3.5 cursor-pointer select-none">
                                        <input type="checkbox" id="observation-consent-checkbox" value="1"
                                               checked required
                                               class="mt-1 w-5 h-5 accent-jacos-indigo rounded shrink-0 cursor-pointer">
                                        <span class="text-xs sm:text-sm text-jacos-indigo leading-relaxed">
                                            <strong class="block mb-1">7. Persetujuan Observasi (Wajib bagi peserta yang hadir) <span class="text-rose-500">*</span></strong>
                                            Saya menyetujui anak saya mengikuti observasi oleh tim psikolog dan memahami bahwa catatan serta rekomendasi hasil observasi akan digunakan sebagai salah satu pertimbangan dalam proses penerimaan murid baru JACOS dan perencanaan dukungan belajar.
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <!-- Khusus Peserta yang Berhalangan Hadir (Poin 8) -->
                            <div id="absent-fields-group" class="hidden">
                                <label for="absence-reason-input" class="block font-heading font-bold text-xs uppercase tracking-wider text-rose-700 mb-2">
                                    8. Jika anak berhalangan hadir, mohon sampaikan alasannya <span class="text-rose-500">*</span>
                                </label>
                                <textarea name="absence_reason" id="absence-reason-input" rows="3"
                                          placeholder="Tuliskan alasan berhalangan hadir..."
                                          class="w-full px-4 py-3.5 rounded-xl bg-white border border-rose-200 focus:border-rose-500 outline-none text-xs sm:text-sm">{{ old('absence_reason') }}</textarea>
                            </div>

                            <!-- 9. Pernyataan Konfirmasi (Wajib Bagi Semua Responden) -->
                            <div class="p-5 rounded-2xl bg-jacos-gold/15 border-2 border-jacos-gold">
                                <input type="hidden" name="statement_confirmed" value="1">
                                <label class="flex items-start gap-3.5 cursor-pointer select-none">
                                    <input type="checkbox" id="statement-confirmed-checkbox" value="1"
                                           checked required
                                           class="mt-1 w-5 h-5 accent-jacos-indigo rounded shrink-0 cursor-pointer">
                                    <span class="text-xs sm:text-sm text-jacos-indigo leading-relaxed">
                                        <strong class="block mb-1">9. Pernyataan Konfirmasi (Wajib bagi semua responden) <span class="text-rose-500">*</span></strong>
                                        Saya telah membaca dan memahami informasi, jadwal, tujuan, serta ketentuan pelaksanaan Observasi Kesiapan Belajar JACOS.
                                    </span>
                                </label>
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <div class="pt-2">
                            <button type="submit" id="screening-submit-btn"
                                    class="w-full py-4 px-8 rounded-2xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-sm uppercase tracking-wider shadow-lg transition-all flex items-center justify-center gap-2.5 disabled:opacity-60 disabled:cursor-not-allowed">
                                <i id="screening-submit-icon" class="ph-bold ph-paper-plane-tilt text-lg"></i>
                                <span id="screening-submit-text">Kirim Konfirmasi Kehadiran</span>
                            </button>
                        </div>

                        <!-- G. Penutup -->
                        <div class="pt-6 border-t border-slate-200/80 text-xs sm:text-sm text-slate-600 leading-relaxed text-center max-w-3xl mx-auto space-y-1.5">
                            <p class="font-heading font-extrabold text-jacos-indigo uppercase tracking-wider">Penutup</p>
                            <p>
                                Terima kasih atas perhatian dan kerja sama Bapak/Ibu. Kami berharap kegiatan ini dapat membantu JACOS dan orang tua memperoleh pemahaman yang lebih baik mengenai kesiapan belajar serta kebutuhan perkembangan setiap anak. Informasi lanjutan, termasuk jadwal giliran observasi Preschool &amp; Kindergarten, akan disampaikan melalui kanal komunikasi resmi sekolah.
                            </p>
                            <p class="font-heading font-bold text-jacos-indigo pt-1">
                                Wassalamu'alaikum warahmatullahi wabarakatuh.<br>
                                Jakarta Cosmopolite Islamic School (JACOS)
                            </p>
                        </div>
                    </form>
                @endif
            </section>

        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#1E205E] text-white py-8 border-t-4 border-jacos-gold mt-12">
        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 flex flex-col sm:flex-row items-center justify-between text-xs text-white/70 gap-4">
            <p>© {{ date('Y') }} Jakarta Cosmopolite Islamic School (JACOS). All Rights Reserved.</p>
            <a href="{{ url('/') }}" class="text-jacos-gold hover:underline font-heading font-bold">Kembali ke Homepage</a>
        </div>
    </footer>

    <!-- Script Form Kehadiran, Kuota Per Jenjang, Anti Double-Submit & Navbar -->
    <script>
        let isSubmitting = false;

        function handleAttendanceChange() {
            const attendance = document.querySelector('input[name="attendance_status"]:checked')?.value || 'Hadir';
            const selectedLevel = document.querySelector('input[name="target_level"]:checked');
            const isSelectedLevelFull = selectedLevel?.dataset?.isFull === '1';

            const attendingGroup = document.getElementById('attending-fields-group');
            const absentGroup = document.getElementById('absent-fields-group');
            const consentCheckbox = document.getElementById('observation-consent-checkbox');
            const absenceInput = document.getElementById('absence-reason-input');
            const levelFullWarning = document.getElementById('level-full-warning');
            const submitBtn = document.getElementById('screening-submit-btn');

            if (!attendingGroup || !absentGroup) return;

            const isAttending = attendance === 'Hadir';
            attendingGroup.classList.toggle('hidden', !isAttending);
            absentGroup.classList.toggle('hidden', isAttending);
            if (consentCheckbox) consentCheckbox.required = isAttending;
            if (absenceInput) absenceInput.required = !isAttending;

            const blockSubmit = isAttending && isSelectedLevelFull;
            if (levelFullWarning) levelFullWarning.classList.toggle('hidden', !blockSubmit);
            if (!isSubmitting && submitBtn) submitBtn.disabled = blockSubmit;
        }

        window.addEventListener('DOMContentLoaded', () => {
            handleAttendanceChange();

            // Proteksi anti double-submit
            const form = document.getElementById('screening-form');
            const submitBtn = document.getElementById('screening-submit-btn');
            const submitIcon = document.getElementById('screening-submit-icon');
            const submitText = document.getElementById('screening-submit-text');

            if (form && submitBtn) {
                form.addEventListener('submit', (e) => {
                    if (isSubmitting || submitBtn.disabled) {
                        e.preventDefault();
                        return false;
                    }
                    if (!form.checkValidity()) return;

                    isSubmitting = true;
                    submitBtn.disabled = true;
                    if (submitIcon) submitIcon.className = 'ph-bold ph-spinner-gap text-lg animate-spin';
                    if (submitText) submitText.textContent = 'Mengirim Konfirmasi...';
                });

                window.addEventListener('pageshow', (event) => {
                    if (event.persisted) {
                        isSubmitting = false;
                        if (submitIcon) submitIcon.className = 'ph-bold ph-paper-plane-tilt text-lg';
                        if (submitText) submitText.textContent = 'Kirim Konfirmasi Kehadiran';
                        handleAttendanceChange();
                    }
                });
            }

            // Dropdown bahasa
            const langBtn = document.getElementById('lang-switcher-btn');
            const langMenu = document.getElementById('lang-dropdown-menu');
            const langContainer = document.getElementById('lang-switcher-container');

            if (langBtn && langMenu) {
                langBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    langMenu.classList.toggle('hidden');
                });
                document.addEventListener('click', (e) => {
                    if (langContainer && !langContainer.contains(e.target)) {
                        langMenu.classList.add('hidden');
                    }
                });
            }

            // Mobile menu drawer
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenuDrawer = document.getElementById('mobile-menu-drawer');
            if (mobileMenuBtn && mobileMenuDrawer) {
                mobileMenuBtn.addEventListener('click', () => mobileMenuDrawer.classList.toggle('hidden'));
            }

            // Navbar scroll state
            const mainNavbar = document.getElementById('main-navbar');
            const navbarLogoText = document.getElementById('navbar-logo-text');
            const navItems = document.querySelectorAll('.nav-item');

            const updateNavbar = () => {
                const scrolled = window.scrollY > 40;
                mainNavbar.classList.toggle('navbar-scrolled', scrolled);
                mainNavbar.classList.toggle('bg-white', scrolled);
                mainNavbar.classList.toggle('shadow-nav', scrolled);
                mainNavbar.classList.toggle('py-3', scrolled);
                mainNavbar.classList.toggle('bg-gradient-to-b', !scrolled);
                mainNavbar.classList.toggle('from-black/80', !scrolled);
                mainNavbar.classList.toggle('via-black/40', !scrolled);
                mainNavbar.classList.toggle('to-transparent', !scrolled);
                mainNavbar.classList.toggle('py-4', !scrolled);
                mainNavbar.classList.toggle('lg:py-5', !scrolled);

                if (navbarLogoText) {
                    navbarLogoText.classList.toggle('text-jacos-blue', scrolled);
                    navbarLogoText.classList.toggle('text-white', !scrolled);
                }
                if (mobileMenuBtn) {
                    mobileMenuBtn.classList.toggle('text-jacos-indigo', scrolled);
                    mobileMenuBtn.classList.toggle('text-white', !scrolled);
                }
                if (langBtn) {
                    langBtn.classList.toggle('bg-slate-100', scrolled);
                    langBtn.classList.toggle('text-jacos-indigo', scrolled);
                    langBtn.classList.toggle('border-slate-200', scrolled);
                    langBtn.classList.toggle('bg-white/15', !scrolled);
                    langBtn.classList.toggle('text-white', !scrolled);
                    langBtn.classList.toggle('border-white/30', !scrolled);
                }
                navItems.forEach((el) => {
                    el.classList.toggle('text-jacos-indigo', scrolled);
                    el.classList.toggle('hover:text-jacos-blue', scrolled);
                    el.classList.toggle('text-white', !scrolled);
                    el.classList.toggle('hover:text-jacos-gold', !scrolled);
                });
            };

            updateNavbar();
            window.addEventListener('scroll', updateNavbar, { passive: true });
        });
    </script>

    @includeIf('partials.trilingual')
@include('partials.wa-float')
</body>
</html>