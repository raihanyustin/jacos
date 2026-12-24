<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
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
    @php
        $published = $news->published_at ?? $news->created_at;
        $modified  = $news->updated_at ?? $published;
    @endphp
    @include('partials.seo-meta', [
        'seoTitle'       => $news->seo_title,
        'seoDescription' => $news->seo_description,
        'seoCanonical'   => $news->page_url,
        'seoType'        => 'article',
        'seoImage'       => $news->image_url,
        'seoImageAlt'    => $news->image_alt_text,
        'seoKeywords'    => $news->keywords_list,
        'ogTitle'        => $news->social_title,
        'ogDescription'  => $news->social_description,
        'twTitle'        => $news->twitter_card_title,
        'twDescription'  => $news->twitter_card_description,
        'seoPublished'   => $published,
        'seoModified'    => $modified,
        'seoSection'     => $news->category,
        'seoTags'        => $news->tags_list,
    ])
    @include('partials.news-jsonld', ['news' => $news])
    <link rel="icon" type="image/png" href="{{ asset('Asset/LOGO-JACOS.png') }}">

    <!-- 01. BRAND GUIDELINE TYPOGRAPHY (JACOS 2026) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Inter:wght@400;500;600&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Phosphor Icons Library -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- 02. TAILWIND CSS CONFIGURATION -->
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
                            indigoLight2: '#5E5FA0',
                            indigoLight3: '#7474AD',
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

    <!-- 03. CUSTOM CSS -->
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

        .nhs-watermark-bg {
            background-color: #F4F5F8;
            background-image: url("data:image/svg+xml,%3Csvg width='84' height='84' viewBox='0 0 84 84' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%230D72B5' stroke-width='1.2' stroke-opacity='0.07'%3E%3Cpath d='M42 14L22 22v20c0 16 20 26 20 28 0-2 20-12 20-28V22L42 14z'/%3E%3Ccircle cx='42' cy='34' r='6'/%3E%3Cpath d='M30 48c8-6 16-6 24 0'/%3E%3C/g%3E%3C/svg%3E");
        }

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

        .news-filter-btn.active {
            background-color: #2F3181;
            color: #FFD225;
            border-color: #2F3181;
            box-shadow: 0 10px 25px -5px rgba(47, 49, 129, 0.25);
        }

        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: #F8FAFC; }
        ::-webkit-scrollbar-thumb { background: #0D72B5; border-radius: 5px; }
        ::-webkit-scrollbar-thumb:hover { background: #2F3181; }
    
        /* ---- Tipografi isi artikel (hasil RichEditor) ---- */
        .article-prose { font-family: 'Inter', sans-serif; color: #334155; font-size: 1.0625rem; line-height: 1.85; overflow-wrap: anywhere; }
        .article-prose > * + * { margin-top: 1.25rem; }
        .article-prose h2, .article-prose h3, .article-prose h4 { font-family: 'Montserrat', sans-serif; color: #2F3181; font-weight: 800; line-height: 1.3; }
        .article-prose h2 { font-size: 1.5rem; margin-top: 2.5rem; }
        .article-prose h3 { font-size: 1.25rem; margin-top: 2rem; }
        .article-prose h4 { font-size: 1.0625rem; margin-top: 1.75rem; }
        .article-prose a { color: #0D72B5; text-decoration: underline; text-underline-offset: 3px; }
        .article-prose a:hover { color: #2F3181; }
        .article-prose ul { list-style: disc; padding-left: 1.5rem; }
        .article-prose ol { list-style: decimal; padding-left: 1.5rem; }
        .article-prose li + li { margin-top: .4rem; }
        .article-prose blockquote { border-left: 4px solid #FFD225; padding: .25rem 0 .25rem 1.1rem; color: #475569; font-style: italic; }
        .article-prose img { max-width: 100%; height: auto; border-radius: 1rem; }
        .article-prose figure { margin-top: 1.75rem; }
        .article-prose figcaption { font-size: .875rem; color: #64748b; font-style: italic; margin-top: .5rem; }
        .article-prose table { display: block; width: 100%; overflow-x: auto; border-collapse: collapse; font-size: .95rem; }
        .article-prose th, .article-prose td { border: 1px solid #e2e8f0; padding: .5rem .75rem; text-align: left; }
        .article-prose pre { overflow-x: auto; background: #f1f5f9; padding: 1rem; border-radius: .75rem; font-size: .9rem; }
    </style>
</head>
<body class="selection:bg-jacos-gold selection:text-jacos-indigo">
    @includeIf('partials.gtm-body')
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TR3S39XZ"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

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
                <a href="{{ url('/connect') }}" data-i18n="nav.contact" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Connect</a>
            </div>
        </div>
    </header>

    <main>
        <!-- ==========================================================================
             HEADER ARTIKEL: breadcrumb, kategori, H1, tanggal & waktu baca
             ========================================================================== -->
        <section class="relative w-full pt-32 pb-28 lg:pt-40 lg:pb-32 bg-gradient-to-br from-[#1E205E] via-jacos-indigo to-jacos-blue text-white border-b-4 border-jacos-gold">
            <div class="max-w-3xl mx-auto px-6 sm:px-8">
                <nav aria-label="Breadcrumb" class="text-xs font-heading font-semibold text-white/70">
                    <ol class="flex flex-wrap items-center gap-x-2 gap-y-1">
                        <li><a href="{{ url('/') }}" class="hover:text-jacos-gold transition-colors">Home</a></li>
                        <li aria-hidden="true">/</li>
                        <li><a href="{{ url('/news') }}" class="hover:text-jacos-gold transition-colors">News</a></li>
                        <li aria-hidden="true">/</li>
                        <li aria-current="page" class="text-white/90">{{ \Illuminate\Support\Str::limit($news->title, 56) }}</li>
                    </ol>
                </nav>

                @if(!empty($news->badge) || !empty($news->category))
                    <a href="{{ url('/news/all') }}" class="inline-block mt-6 px-3.5 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[11px] uppercase tracking-wider">
                        {{ $news->badge ?? $news->category }}
                    </a>
                @endif

                <h1 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-[2.75rem] leading-[1.15] tracking-tight mt-4">
                    {{ $news->title }}
                </h1>

                <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-1.5 text-sm font-heading font-semibold text-white/80">
                    <span class="inline-flex items-center gap-1.5">
                        <i class="ph-fill ph-calendar-blank text-jacos-gold"></i>
                        <time datetime="{{ $published->toIso8601String() }}">{{ $published->translatedFormat('d F Y') }}</time>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <i class="ph-fill ph-clock text-jacos-gold"></i>
                        {{ $news->reading_time_label }}
                    </span>
                    @if(!empty($news->publisher))
                        <span class="inline-flex items-center gap-1.5">
                            <i class="ph-fill ph-user-circle text-jacos-gold"></i>
                            {{ $news->publisher }}
                        </span>
                    @endif
                    @if($modified && $modified->gt($published->copy()->addDay()))
                        <span class="inline-flex items-center gap-1.5">
                            <i class="ph-fill ph-arrows-clockwise text-jacos-gold"></i>
                            Diperbarui <time datetime="{{ $modified->toIso8601String() }}">{{ $modified->translatedFormat('d F Y') }}</time>
                        </span>
                    @endif
                </div>
            </div>
        </section>

        <!-- ==========================================================================
             ISI ARTIKEL
             ========================================================================== -->
        <article class="bg-white pb-16 lg:pb-20">
            <div class="max-w-3xl mx-auto px-6 sm:px-8 {{ $news->image_url ? '-mt-16' : 'pt-12' }}">

                @if($news->image_url)
                    <figure class="rounded-3xl overflow-hidden bg-slate-100 border border-slate-200 shadow-editorial">
                        <img src="{{ $news->image_url }}"
                             alt="{{ $news->image_alt_text }}"
                             fetchpriority="high" decoding="async"
                             class="w-full aspect-[16/9] object-cover object-center">
                        @if(!empty($news->image_caption))
                            <figcaption class="px-5 py-3 bg-white text-xs sm:text-sm text-slate-500 italic">
                                {{ $news->image_caption }}
                            </figcaption>
                        @endif
                    </figure>
                @endif

                <div class="article-prose mt-10">
                    {!! $news->body_html !!}
                </div>

                @if(count($news->tags_list) > 0)
                    <div class="mt-12 pt-6 border-t border-slate-200 flex flex-wrap items-center gap-2">
                        <span class="text-sm font-heading font-bold text-jacos-indigo mr-1">Tag:</span>
                        @foreach($news->tags_list as $tag)
                            <a href="{{ url('/news/all') }}?q={{ urlencode($tag) }}" rel="tag"
                               class="px-3.5 py-1.5 rounded-full bg-jacos-blue/10 hover:bg-jacos-blue hover:text-white text-jacos-blue font-heading font-bold text-xs transition-colors">
                                #{{ $tag }}
                            </a>
                        @endforeach
                    </div>
                @endif

                @if(count($news->faqs_list) > 0)
                    <section class="mt-12 p-5 sm:p-7 rounded-2xl bg-slate-50 border border-slate-200/80" aria-labelledby="faq-heading">
                        <h2 id="faq-heading" class="font-heading font-extrabold text-lg sm:text-xl text-jacos-indigo mb-4 flex items-center gap-2">
                            <i class="ph-fill ph-question text-jacos-blue text-xl"></i>
                            <span>Frequently Asked Questions (FAQ)</span>
                        </h2>
                        <div class="space-y-2.5">
                            @foreach($news->faqs_list as $faq)
                                <details class="group bg-white rounded-xl border border-slate-200 px-4 py-3 shadow-sm">
                                    <summary class="flex items-center justify-between cursor-pointer list-none font-heading font-bold text-sm text-jacos-indigo">
                                        <span>{{ $faq['question'] }}</span>
                                        <i class="ph-bold ph-caret-down text-jacos-blue transition-transform duration-300 group-open:rotate-180 shrink-0 ml-3"></i>
                                    </summary>
                                    <div class="mt-2.5 pt-2.5 border-t border-slate-100 text-sm text-slate-600 leading-relaxed">
                                        {!! nl2br(e($faq['answer'])) !!}
                                    </div>
                                </details>
                            @endforeach
                        </div>
                    </section>
                @endif

                <div class="mt-12">
                    <a href="{{ url('/news') }}" class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-2xl bg-white hover:bg-jacos-indigo text-jacos-indigo hover:text-white border border-slate-200 font-heading font-extrabold text-xs uppercase tracking-wider shadow-sm transition-all">
                        <i class="ph-bold ph-arrow-left text-base"></i>
                        <span>Kembali ke News</span>
                    </a>
                </div>
            </div>
        </article>

        <!-- ==========================================================================
             ARTIKEL TERKAIT (internal linking)
             ========================================================================== -->
        @if(isset($related) && $related->count() > 0)
            <section class="py-16 lg:py-20 bg-[#F4F5F8] border-t border-slate-200/80" aria-labelledby="related-heading">
                <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16">
                    <h2 id="related-heading" class="font-heading font-extrabold text-2xl sm:text-3xl text-jacos-indigo">Artikel Terkait</h2>

                    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                        @foreach($related as $item)
                            @php $itemRedirect = $item->has_redirect; $itemDate = $item->published_at ?? $item->created_at; @endphp
                            <article class="relative bg-white rounded-2xl border border-slate-200 hover:border-jacos-blue overflow-hidden flex flex-col transition-colors">
                                <div class="aspect-[16/9] bg-slate-100 overflow-hidden">
                                    <img src="{{ $item->image_url ?: asset('Asset/LOGO-JACOS.png') }}"
                                         alt="{{ $item->image_alt_text }}"
                                         loading="lazy" decoding="async"
                                         class="w-full h-full {{ $item->image_url ? 'object-cover' : 'object-contain p-8' }}">
                                </div>
                                <div class="p-5 flex flex-col flex-1">
                                    <span class="text-xs font-heading font-semibold text-slate-500">
                                        {{ $item->badge ?? $item->category }}
                                        @if($itemDate) &middot; <time datetime="{{ $itemDate->toIso8601String() }}">{{ $itemDate->translatedFormat('d F Y') }}</time>@endif
                                    </span>
                                    <h3 class="mt-2 font-heading font-extrabold text-base text-jacos-indigo leading-snug line-clamp-3">
                                        <a href="{{ $item->link_url }}" @if($itemRedirect) target="_blank" rel="noopener noreferrer" @endif
                                           class="after:absolute after:inset-0 hover:text-jacos-blue transition-colors">{{ $item->title }}</a>
                                    </h3>
                                    @if(!empty($item->excerpt))
                                        <p class="mt-2 text-sm text-slate-600 leading-relaxed line-clamp-2">{{ $item->excerpt }}</p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </main>

    <footer id="footer-contact" class="bg-jacos-blue text-white pt-20 pb-12 border-t-4 border-jacos-gold">
        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16">
            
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

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12 pb-14 border-b border-white/15">
                <div class="lg:col-span-4 space-y-5">
                    <a href="{{ url('/') }}" class="logo-safe-zone inline-flex items-center gap-3.5">
                        <img src="{{ asset('Asset/LOGO-JACOS.png') }}" alt="Logo JACOS" class="w-16 h-16 object-contain">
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
                        <a href="https://jacos.sch.id" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-white/10 hover:bg-jacos-gold hover:text-jacos-indigo flex items-center justify-center transition-colors">
                            <i class="ph-bold ph-globe text-lg"></i>
                        </a>
                        <a href="https://instagram.com/jacos.school" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-white/10 hover:bg-jacos-gold hover:text-jacos-indigo flex items-center justify-center transition-colors">
                            <i class="ph-bold ph-instagram-logo text-lg"></i>
                        </a>
                        <a href="https://www.youtube.com/@jacos_id" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-white/10 hover:bg-jacos-gold hover:text-jacos-indigo flex items-center justify-center transition-colors">
                            <i class="ph-bold ph-youtube-logo text-lg"></i>
                        </a>
                        <a href="https://www.tiktok.com/@jacos_id" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-white/10 hover:bg-jacos-gold hover:text-jacos-indigo flex items-center justify-center transition-colors">
                            <i class="ph-bold ph-tiktok-logo text-lg"></i>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-3">
                    <h4 class="font-heading font-bold text-xs uppercase tracking-[0.2em] text-jacos-gold">Navigation</h4>
                    <ul class="space-y-2.5 text-sm text-white/80">
                        <li><a href="{{ url('/') }}" class="hover:text-jacos-gold transition-colors">Home</a></li>
                        <li><a href="{{ url('#') }}" class="hover:text-jacos-gold transition-colors">Programs</a></li>
                        <li><a href="{{ url('/news') }}" class="text-jacos-gold font-semibold">News</a></li>
                        <li><a href="{{ url('/news/all') }}" class="hover:text-jacos-gold transition-colors">All News</a></li>
                        <li><a href="{{ url('/career') }}" class="hover:text-jacos-gold transition-colors">Career</a></li>
                        <li><a href="{{ url('/admission') }}" class="hover:text-jacos-gold transition-colors">Admission</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-3 space-y-3">
                    <h4 class="font-heading font-bold text-xs uppercase tracking-[0.2em] text-jacos-gold">Recent Articles</h4>
                    <ul class="space-y-2.5 text-sm text-white/80">
                        @if(isset($latestNews) && $latestNews->count() > 0)
                            @foreach($latestNews->take(4) as $recent)
                                <li>
                                    @php $recentLink = $recent->link_url; @endphp
                                    <a href="{{ $recentLink }}" @if($recent->has_redirect) target="_blank" rel="noopener noreferrer" @endif class="hover:text-jacos-gold transition-colors line-clamp-1">
                                        {{ $recent->title }}
                                    </a>
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </div>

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
                    </ul>
                </div>
            </div>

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

    <script>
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
    </script>
    @includeIf('partials.trilingual')
@include('partials.wa-float')
</body>
</html>
