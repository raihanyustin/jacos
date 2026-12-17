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
        'seoTitle' => 'Open House Registration | Jakarta Cosmopolite Islamic School (JACOS)',
        'seoDescription' => 'Book a session at the JACOS Open House in Duren Sawit, East Jakarta. Tour the campus, meet our teachers and learn about Preschool, Kindergarten and Primary School admissions.',
        'seoCanonical' => url('/open-house'),
    ])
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
<body class="nhs-watermark-bg selection:bg-jacos-gold selection:text-jacos-indigo min-h-screen flex flex-col justify-between">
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

                <!-- Open House & Screening Siswa Dropdown (AKTIF) -->
                <div class="relative group">
                    <a href="{{ url('/open-house') }}" class="nav-item nav-link-underlined active-nav text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors inline-flex items-center gap-1.5">
                        <span data-i18n="nav.activity">Activity</span>
                        <i class="ph-bold ph-caret-down text-xs transition-transform duration-300 group-hover:rotate-180"></i>
                    </a>

                    <div class="absolute left-1/2 -translate-x-1/2 top-full pt-4 w-80 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 z-50 whitespace-normal">
                        <div class="bg-white rounded-2xl shadow-editorial border border-slate-100 border-t-4 border-t-jacos-gold p-2.5 space-y-1 text-left">
                            <a href="{{ url('/open-house') }}" class="flex items-start gap-3 p-3 rounded-xl bg-slate-50/90 hover:bg-slate-100 transition-colors group/item">
                                <div class="w-9 h-9 rounded-xl bg-jacos-blue/10 text-jacos-blue group-hover/item:bg-jacos-blue group-hover/item:text-white flex items-center justify-center shrink-0 transition-colors mt-0.5">
                                    <i class="ph-fill ph-calendar-check text-lg"></i>
                                </div>
                                <div>
                                    <span data-i18n="nav.open_house_item" class="block font-heading font-extrabold text-xs text-jacos-blue transition-colors">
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
                <a href="{{ url('/admission') }}" data-i18n="nav.admission" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Admission</a>
                <div class="border-b border-slate-100 pb-2">
                    <button type="button" onclick="const sub = document.getElementById('mobile-openhouse-submenu'); const icon = document.getElementById('mobile-openhouse-icon'); sub.classList.toggle('hidden'); icon.classList.toggle('rotate-180');" class="w-full py-2 flex items-center justify-between text-left text-jacos-blue font-extrabold focus:outline-none">
                        <span data-i18n="nav.activity">Activity</span>
                        <i id="mobile-openhouse-icon" class="ph-bold ph-caret-down text-xs transition-transform duration-300"></i>
                    </button>
                    <div id="mobile-openhouse-submenu" class="pl-4 mt-2 mb-1 space-y-2.5 border-l-2 border-jacos-gold">
                        <a href="{{ url('/open-house') }}" data-i18n="nav.open_house_item" class="mobile-nav-link block py-1 text-xs font-extrabold text-jacos-blue">1. Open House Registration</a>
                        <a href="{{ url('/screening') }}" data-i18n="nav.screening_title" class="mobile-nav-link block py-1 text-xs font-semibold text-slate-600 hover:text-jacos-blue">2. Screening Siswa (Observasi)</a>
                    </div>
                </div>
                <a href="{{ url('/merchandise') }}" data-i18n="nav.merchandise" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Merchandise</a>
                <a href="https://wa.me/6282140000477" target="_blank" rel="noopener noreferrer" data-i18n="nav.contact" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Contact Us</a>
            </div>
        </div>
    </header>

    <!-- ==========================================================================
         SECTION 2: HERO HEADER OPEN HOUSE
         ========================================================================== -->
    <section class="relative w-full min-h-[480px] lg:min-h-[540px] pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-[#1E205E] via-jacos-indigo to-jacos-blue text-white border-b-4 border-jacos-gold overflow-hidden flex items-center">
        
        <!-- Dekorasi Ambient Glow -->
        <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-jacos-blue/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-jacos-gold/15 blur-3xl"></div>

        <div class="max-w-[1320px] w-full mx-auto px-6 sm:px-10 lg:px-16 relative z-10">
            <div class="text-center max-w-3xl mx-auto">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-widest mb-5 shadow-md">
                    <i class="ph-fill ph-calendar-check text-sm"></i>
                    <span>Official Open House Reservation</span>
                </span>

                <h1 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl leading-tight tracking-tight uppercase">
                    JACOS Open House
                </h1>

                <p class="text-white/85 text-sm sm:text-lg mt-4 leading-relaxed max-w-2xl mx-auto">
                    Pilih jadwal sesi Open House dan jumlah kehadiran (1 Orang atau 2 Orang). E-Ticket konfirmasi akan langsung dikirimkan otomatis ke alamat email Anda.
                </p>

                <!-- 3 Info Highlight Pills -->
                <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4 mt-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 backdrop-blur-sm text-xs font-heading font-semibold">
                        <i class="ph-fill ph-presentation-chart text-jacos-gold text-base"></i>
                        <span>Curriculum &amp; Founder Talkshow</span>
                    </div>
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 backdrop-blur-sm text-xs font-heading font-semibold">
                        <i class="ph-fill ph-buildings text-jacos-gold text-base"></i>
                        <span>Exclusive Campus Tour</span>
                    </div>
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 backdrop-blur-sm text-xs font-heading font-semibold">
                        <i class="ph-fill ph-envelope-simple-open text-jacos-gold text-base"></i>
                        <span>Instant PDF E-Ticket via Email</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         SECTION 3: MAIN CONTENT
         ========================================================================== -->
    <main class="max-w-[1200px] w-full mx-auto px-6 sm:px-10 py-12 lg:py-16 flex-1">

        <!-- E-TICKET KONFIRMASI SETELAH SUBMIT -->
        @if(session('booking_success'))
            @php $ticket = session('booking_success'); @endphp
            <div class="mb-10 bg-white rounded-3xl border-2 border-jacos-gold shadow-editorial overflow-hidden">
                <div class="bg-gradient-to-r from-jacos-indigo to-jacos-blue px-6 sm:px-10 py-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-white">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-jacos-gold text-jacos-indigo flex items-center justify-center shrink-0">
                            <i class="ph-fill ph-check-circle text-3xl"></i>
                        </div>
                        <div>
                            <span class="text-[11px] font-heading font-extrabold uppercase tracking-widest text-jacos-gold">Reservasi Berhasil Dikonfirmasi</span>
                            <h2 class="font-heading font-extrabold text-xl sm:text-2xl text-white">
                                E-Ticket Telah Dikirim ke {{ $ticket['email'] }}
                            </h2>
                            <a href="{{ route('open-house.ticket.pdf', $ticket['booking_code']) }}" class="mt-3 inline-flex py-2.5 px-5 rounded-xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider items-center justify-center gap-2 transition-all shadow-md">
                                <i class="ph-bold ph-download-simple text-base"></i>
                                <span>Download PDF E-Ticket</span>
                            </a>
                        </div>
                    </div>
                    <div class="bg-white/15 border border-white/30 rounded-2xl px-4 py-2 text-center shrink-0">
                        <span class="block text-[10px] uppercase tracking-widest text-white/80">Kode Booking</span>
                        <strong class="font-heading font-extrabold text-lg text-jacos-gold tracking-wider">{{ $ticket['booking_code'] }}</strong>
                    </div>
                </div>

                <div class="p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-xs text-slate-400 font-heading font-bold uppercase">Sesi &amp; Jadwal</span>
                        <p class="font-heading font-extrabold text-jacos-indigo mt-1">{{ $ticket['session_name'] }}</p>
                        <p class="text-xs text-slate-600 mt-1">{{ $ticket['event_date'] }} &bull; {{ $ticket['event_time'] }}</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-jacos-gold/15 border border-jacos-gold">
                        <span class="text-xs text-jacos-indigo font-heading font-bold uppercase">Jumlah Kehadiran</span>
                        <p class="font-heading font-extrabold text-2xl text-jacos-indigo mt-1">{{ $ticket['seats_count'] }} Orang</p>
                        <p class="text-xs text-slate-600 mt-0.5">Terdaftar Resmi</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-xs text-slate-400 font-heading font-bold uppercase">Orang Tua &amp; Siswa</span>
                        <p class="font-heading font-bold text-jacos-indigo mt-1">{{ $ticket['parent_name'] }}</p>
                        <p class="text-xs text-slate-600 mt-0.5">Ananda: {{ $ticket['student_name'] }} ({{ $ticket['target_level'] }})</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-xs text-slate-400 font-heading font-bold uppercase">Lokasi Acara</span>
                        <p class="font-heading font-bold text-jacos-indigo mt-1">{{ $ticket['location'] }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-8 p-5 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(!isset($sessions) || $sessions->isEmpty())
            <div class="bg-white rounded-3xl border-2 border-dashed border-slate-200 p-14 text-center max-w-xl mx-auto my-8">
                <i class="ph-duotone ph-calendar-x text-4xl text-jacos-blue mb-3 inline-block"></i>
                <h2 class="font-heading font-extrabold text-2xl text-jacos-indigo">Belum Ada Jadwal Open House</h2>
                <p class="text-slate-500 text-sm mt-2">Silakan hubungi WhatsApp Admisi kami untuk menjadwalkan kunjungan sekolah.</p>
            </div>
        @else
            <form id="open-house-form" action="{{ route('open-house.book') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                @csrf
                <input type="hidden" name="submission_token" value="{{ \Illuminate\Support\Str::uuid() }}">
                <!-- KOLOM KIRI (6 KOLOM): PILIH JADWAL SESI & JUMLAH KEHADIRAN (1 ATAU 2 ORANG) -->
                <div class="lg:col-span-6 space-y-8">
                    
                    <!-- 1. Pilih Sesi Open House -->
                    <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-editorial border border-slate-100">
                        <div class="flex items-center gap-3 mb-5">
                            <span class="w-8 h-8 rounded-xl bg-jacos-indigo text-jacos-gold font-heading font-extrabold text-sm flex items-center justify-center">1</span>
                            <h2 class="font-heading font-extrabold text-lg sm:text-xl text-jacos-indigo">Pilih Sesi Open House</h2>
                        </div>

                        <div class="space-y-4">
                            @foreach($sessions as $idx => $s)
                                @php $isFull = $s->remaining_seats <= 0; @endphp
                                <label class="block cursor-pointer">
                                    <input type="radio" name="open_house_session_id" value="{{ $s->id }}"
                                           class="peer sr-only"
                                           {{ $idx === 0 && !$isFull ? 'checked' : '' }}
                                           {{ $isFull ? 'disabled' : '' }} required>
                                    <div class="p-5 rounded-2xl border-2 border-slate-200 peer-checked:border-jacos-blue peer-checked:bg-jacos-blue/5 hover:border-jacos-blue/50 transition-all">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="px-2.5 py-0.5 rounded-full bg-jacos-indigo text-jacos-gold font-heading font-extrabold text-[10px] uppercase">
                                                {{ $s->level }}
                                            </span>
                                            @if($isFull)
                                                <span class="px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 font-heading font-bold text-xs">Kuota Penuh</span>
                                            @else
                                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-heading font-bold text-xs">
                                                    Limited Seats
                                                </span>
                                            @endif
                                        </div>
                                        <h3 class="font-heading font-extrabold text-base sm:text-lg text-jacos-indigo mt-2">{{ $s->title }}</h3>
                                        <p class="text-xs text-slate-600 mt-1">
                                            <i class="ph-fill ph-calendar-blank text-jacos-blue"></i> {{ $s->event_date->translatedFormat('l, d F Y') }} &bull; {{ $s->event_time }}
                                        </p>
                                        <p class="text-xs text-slate-500 mt-1">
                                            <i class="ph-fill ph-map-pin text-jacos-blue"></i> {{ $s->location }}
                                        </p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- 2. Pilih Jumlah Kehadiran: Cukup 1 Orang atau 2 Orang -->
                    <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-editorial border border-slate-100">
                        <div class="flex items-center gap-3 mb-5">
                            <span class="w-8 h-8 rounded-xl bg-jacos-indigo text-jacos-gold font-heading font-extrabold text-sm flex items-center justify-center">2</span>
                            <div>
                                <h2 class="font-heading font-extrabold text-lg sm:text-xl text-jacos-indigo">Jumlah Kehadiran</h2>
                                <p class="text-xs text-slate-500">Pilih kuota kursi kehadiran untuk keluarga Anda.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <!-- Pilihan 1 Orang -->
                            <label class="cursor-pointer">
                                <input type="radio" name="seats_count" value="1" class="peer sr-only" checked required>
                                <div class="p-5 rounded-2xl border-2 border-slate-200 peer-checked:border-jacos-indigo peer-checked:bg-jacos-gold/20 hover:border-jacos-blue transition-all text-center">
                                    <div class="w-12 h-12 rounded-2xl bg-jacos-indigo/10 text-jacos-indigo flex items-center justify-center mx-auto mb-3">
                                        <i class="ph-fill ph-user text-2xl"></i>
                                    </div>
                                    <strong class="block font-heading font-extrabold text-lg text-jacos-indigo">1 Orang</strong>
                                    <span class="block text-xs text-slate-500 mt-0.5">1 Kursi Peserta</span>
                                </div>
                            </label>

                            <!-- Pilihan 2 Orang -->
                            <label class="cursor-pointer">
                                <input type="radio" name="seats_count" value="2" class="peer sr-only">
                                <div class="p-5 rounded-2xl border-2 border-slate-200 peer-checked:border-jacos-indigo peer-checked:bg-jacos-gold/20 hover:border-jacos-blue transition-all text-center">
                                    <div class="w-12 h-12 rounded-2xl bg-jacos-indigo/10 text-jacos-indigo flex items-center justify-center mx-auto mb-3">
                                        <i class="ph-fill ph-users text-2xl"></i>
                                    </div>
                                    <strong class="block font-heading font-extrabold text-lg text-jacos-indigo">2 Orang</strong>
                                    <span class="block text-xs text-slate-500 mt-0.5">2 Kursi (Ayah &amp; Bunda)</span>
                                </div>
                            </label>
                        </div>
                    </div>

                </div>

                <!-- KOLOM KANAN (6 KOLOM): DATA RESERVASI & EMAIL OTOMATIS -->
                <div class="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-8 shadow-editorial border border-slate-100">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="w-8 h-8 rounded-xl bg-jacos-indigo text-jacos-gold font-heading font-extrabold text-sm flex items-center justify-center">3</span>
                        <div>
                            <h2 class="font-heading font-extrabold text-lg sm:text-xl text-jacos-indigo">Data Diri &amp; Email Konfirmasi</h2>
                            <p class="text-xs text-slate-500">E-Ticket akan otomatis dikirimkan ke alamat email di bawah ini.</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">
                                Nama Lengkap Orang Tua (Ayah / Bunda) *
                            </label>
                            <input type="text" name="parent_name" value="{{ old('parent_name') }}" required
                                   placeholder="Contoh: Bunda Sarah / Bapak Pratama"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-jacos-blue outline-none text-sm">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">
                                    Nomor WhatsApp Aktif *
                                </label>
                                <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" required
                                       placeholder="0812xxxxxxxx"
                                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-jacos-blue outline-none text-sm">
                            </div>

                            <div>
                                <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">
                                    Alamat Email (Wajib untuk E-Ticket) *
                                </label>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                       placeholder="orangtua@email.com"
                                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-jacos-blue outline-none text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">
                                Nama Lengkap Calon Siswa *
                            </label>
                            <input type="text" name="student_name" value="{{ old('student_name') }}" required
                                   placeholder="Nama lengkap anak"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-jacos-blue outline-none text-sm">
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">
                                    Child's Date of Birth *
                                </label>
                                <input type="date" name="child_dob" value="{{ old('child_dob') }}" required
                                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-jacos-blue outline-none text-sm bg-white">
                            </div>

                            <div>
                                <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">
                                    School *
                                </label>
                                <input type="text" name="school" value="{{ old('school') }}" required
                                       placeholder="Asal sekolah (isi '-' jika belum sekolah)"
                                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-jacos-blue outline-none text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">
                                Domicile *
                            </label>
                            <input type="text" name="domicile" value="{{ old('domicile') }}" required
                                   placeholder="Contoh: Duren Sawit, Jakarta Timur"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-jacos-blue outline-none text-sm">
                        </div>

                        <div>
                            <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">
                                Jenjang yang Dituju *
                            </label>
                            <select name="target_level" required
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-jacos-blue outline-none text-sm bg-white">
                                <option value="Preschool (P1 - P2)">Preschool (P1 – P2 | Usia 2.5 – 4 Tahun)</option>
                                <option value="Kindergarten (K1 - K2)">Kindergarten (K1 – K2 | Usia 4 – 6 Tahun)</option>
                                <option value="Primary School (SD)" selected>Primary School (SD Kelas 1 – 6)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-heading font-bold text-xs uppercase tracking-wider text-jacos-indigo mb-1.5">
                                Pertanyaan / Catatan Tambahan (Opsional)
                            </label>
                            <textarea name="notes" rows="2"
                                      placeholder="Pertanyaan yang ingin diajukan saat sesi Open House..."
                                      class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-jacos-blue outline-none text-sm">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit" id="submit-booking-btn"
                                class="w-full py-4 px-6 rounded-2xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-sm uppercase tracking-wider shadow-lg transition-all flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed">
                            <i id="submit-btn-icon" class="ph-bold ph-paper-plane-tilt text-lg"></i>
                            <span id="submit-btn-text">Konfirmasi &amp; Kirim E-Ticket ke Email</span>
                        </button>
                    </div>
                </div>

            </form>
        @endif

    </main>

    <footer class="bg-[#1E205E] text-white py-8 border-t-4 border-jacos-gold">
        <div class="max-w-[1320px] mx-auto px-6 sm:px-10 flex flex-col sm:flex-row items-center justify-between text-xs text-white/70 gap-4">
            <p>© 2026 Jakarta Cosmopolite Islamic School (JACOS). All Rights Reserved.</p>
            <a href="{{ url('/') }}" class="text-jacos-gold hover:underline font-heading font-bold">Kembali ke Homepage</a>
        </div>
    </footer>

    <!-- Script Navbar Scroll & Mobile Drawer -->
    <script>
        const mainNavbar = document.getElementById('main-navbar');
        const navbarLogoText = document.getElementById('navbar-logo-text');
        const navItems = document.querySelectorAll('.nav-item');
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenuDrawer = document.getElementById('mobile-menu-drawer');
        const langSwitcherBtn = document.getElementById('lang-switcher-btn');

        if (mobileMenuBtn && mobileMenuDrawer) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenuDrawer.classList.toggle('hidden');
            });
        }

        window.addEventListener('scroll', () => {
            if (window.scrollY > 40) {
                mainNavbar.classList.add('navbar-scrolled', 'bg-white', 'shadow-nav', 'py-3');
                mainNavbar.classList.remove('bg-gradient-to-b', 'from-black/80', 'via-black/40', 'to-transparent', 'py-4', 'lg:py-5');
                navbarLogoText.classList.replace('text-white', 'text-jacos-blue');
                if (mobileMenuBtn) mobileMenuBtn.classList.replace('text-white', 'text-jacos-indigo');
                if (langSwitcherBtn) {
                    langSwitcherBtn.classList.remove('bg-white/15', 'text-white', 'border-white/30');
                    langSwitcherBtn.classList.add('bg-slate-100', 'text-jacos-indigo', 'border-slate-200');
                }
                navItems.forEach(el => {
                    el.classList.remove('text-white', 'hover:text-jacos-gold');
                    el.classList.add('text-jacos-indigo', 'hover:text-jacos-blue');
                });
            } else {
                mainNavbar.classList.remove('navbar-scrolled', 'bg-white', 'shadow-nav', 'py-3');
                mainNavbar.classList.add('bg-gradient-to-b', 'from-black/80', 'via-black/40', 'to-transparent', 'py-4', 'lg:py-5');
                navbarLogoText.classList.replace('text-jacos-blue', 'text-white');
                if (mobileMenuBtn) mobileMenuBtn.classList.replace('text-jacos-indigo', 'text-white');
                if (langSwitcherBtn) {
                    langSwitcherBtn.classList.add('bg-white/15', 'text-white', 'border-white/30');
                    langSwitcherBtn.classList.remove('bg-slate-100', 'text-jacos-indigo', 'border-slate-200');
                }
                navItems.forEach(el => {
                    el.classList.add('text-white', 'hover:text-jacos-gold');
                    el.classList.remove('text-jacos-indigo', 'hover:text-jacos-blue');
                });
            }
        });
    </script>
    <script>
    const bookingForm = document.getElementById('open-house-form');
    const submitBtn = document.getElementById('submit-booking-btn');
    const submitBtnText = document.getElementById('submit-btn-text');
    const submitBtnIcon = document.getElementById('submit-btn-icon');
    let isSubmitting = false;

    if (bookingForm && submitBtn) {
        bookingForm.addEventListener('submit', function (e) {
            if (isSubmitting) {
                e.preventDefault();
                return false;
            }
            if (!bookingForm.checkValidity()) {
                return;
            }
            isSubmitting = true;
            submitBtn.disabled = true;
            submitBtnIcon.className = 'ph-bold ph-spinner-gap text-lg animate-spin';
            submitBtnText.textContent = 'Memproses Pendaftaran...';
        });

        // Reset tombol jika user menekan tombol Back di browser
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                isSubmitting = false;
                submitBtn.disabled = false;
                submitBtnIcon.className = 'ph-bold ph-paper-plane-tilt text-lg';
                submitBtnText.textContent = 'Konfirmasi & Kirim E-Ticket ke Email';
            }
        });
    }
</script>

    @includeIf('partials.trilingual')
@include('partials.wa-float', ['waText' => "Assalamu'alaikum JACOS, saya ingin bertanya mengenai Open House."])
</body>
</html>