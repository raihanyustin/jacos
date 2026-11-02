<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All News Directory | Jakarta Cosmopolite Islamic School (JACOS)</title>
    <meta name="description" content="All JACOS Articles, News, and Academic Forums from Jakarta Cosmopolite Islamic School.">
    <link rel="icon" type="image/png" href="{{ asset('Asset/LOGO-JACOS.png') }}">

    <!-- ==========================================================================
         01. BRAND GUIDELINE TYPOGRAPHY (JACOS 2026)
         ========================================================================== -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Tailwind CSS CDN -->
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
        body { font-family: 'Inter', sans-serif; color: #1E293B; background-color: #FFFFFF; overflow-x: hidden; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Montserrat', sans-serif; }

        .logo-safe-zone { padding: 0.35rem 0.5rem; }

        /* Navbar Underline */
        .nav-link-underlined { position: relative; padding-bottom: 6px; transition: color 0.3s ease; }
        .nav-link-underlined::after {
            content: ''; position: absolute; bottom: 0; left: 0; width: 100%; height: 1.5px;
            background-color: rgba(255, 255, 255, 0.55); transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .nav-link-underlined:hover::after, .nav-link-underlined.active-nav::after { height: 2.5px; background-color: #FFD225; }
        header.navbar-scrolled .nav-link-underlined::after { background-color: rgba(13, 114, 181, 0.28); }
        header.navbar-scrolled .nav-link-underlined:hover::after, header.navbar-scrolled .nav-link-underlined.active-nav::after { height: 2.5px; background-color: #0D72B5; }

        /* NHS Background */
        .nhs-watermark-bg {
            background-color: #F4F5F8;
            background-image: url("data:image/svg+xml,%3Csvg width='84' height='84' viewBox='0 0 84 84' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%230D72B5' stroke-width='1.2' stroke-opacity='0.07'%3E%3Cpath d='M42 14L22 22v20c0 16 20 26 20 28 0-2 20-12 20-28V22L42 14z'/%3E%3Ccircle cx='42' cy='34' r='6'/%3E%3Cpath d='M30 48c8-6 16-6 24 0'/%3E%3C/g%3E%3C/svg%3E");
        }

        /* Filter Pill */
        .news-filter-btn.active {
            background-color: #2F3181;
            color: #FFD225;
            border-color: #2F3181;
            box-shadow: 0 10px 25px -5px rgba(47, 49, 129, 0.25);
        }
    </style>
</head>
<body class="selection:bg-jacos-gold selection:text-jacos-indigo">
    @include('partials.gtm-body')

    <!-- ==========================================================================
         SECTION 1: NAVBAR
         ========================================================================== -->
    <header id="main-navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-gradient-to-b from-black/80 via-black/40 to-transparent py-4 lg:py-5">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 flex items-center justify-between">

            <!-- 1.1 Left: Official JACOS Shield Logogram + 3-Line Logotype -->
            <a href="/" class="logo-safe-zone flex items-center gap-3.5 group focus:outline-none shrink-0" aria-label="Jakarta Cosmopolite Islamic School Home">
                <img src="Asset/LOGO-JACOS.png" alt="" class="w-16 h-16 object-contain transition-transform duration-300 group-hover:scale-105">

                <div id="navbar-logo-text" class="flex flex-col justify-center leading-[1.12] tracking-wide font-heading font-extrabold text-white transition-colors duration-300 text-xs sm:text-sm md:text-[15px]">
                    <span>JAKARTA</span>
                    <span>COSMOPOLITE</span>
                    <span>ISLAMIC SCHOOL</span>
                </div>
            </a>

            <!-- 1.2 Center: Main Navigation Menu (Centered) -->
            <nav class="hidden lg:flex flex-1 items-center justify-center px-8 space-x-8 xl:space-x-10" aria-label="Primary Navigation">
                <a href="/" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Home
                </a>

                <!-- Programs Menu with Hover Dropdown -->
                <div class="relative group">
                    <a href="#" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors inline-flex items-center gap-1.5">
                        <span>Programs</span>
                        <i class="ph-bold ph-caret-down text-xs transition-transform duration-300 group-hover:rotate-180"></i>
                    </a>

                    <!-- Dropdown Panel (Muncul saat Hover) -->
                    <div class="absolute left-1/2 -translate-x-1/2 top-full pt-4 w-72 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 z-50">
                        <div class="bg-white rounded-2xl shadow-editorial border border-slate-100 border-t-4 border-t-jacos-gold p-2.5 space-y-1">
                            
                            <!-- Option 1: Preschool & Kindergarten -->
                            <a href="/preschool-kindergarten" class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/item">
                                <div class="w-9 h-9 rounded-xl bg-jacos-blue/10 text-jacos-blue group-hover/item:bg-jacos-blue group-hover/item:text-white flex items-center justify-center shrink-0 transition-colors mt-0.5">
                                    <i class="ph-fill ph-backpack text-lg"></i>
                                </div>
                                <div>
                                    <span class="block font-heading font-extrabold text-xs text-jacos-indigo group-hover/item:text-jacos-blue transition-colors">
                                        1. Preschool &amp; Kindergarten
                                    </span>
                                    <span class="block font-body text-[11px] text-slate-500 mt-0.5">
                                        Ages 2.5 – 6 Years (P1–P2 &amp; K1–K2)
                                    </span>
                                </div>
                            </a>

                            <!-- Option 2: Primary School -->
                            <a href="/primary-school" class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/item">
                                <div class="w-9 h-9 rounded-xl bg-jacos-indigo/10 text-jacos-indigo group-hover/item:bg-jacos-indigo group-hover/item:text-jacos-gold flex items-center justify-center shrink-0 transition-colors mt-0.5">
                                    <i class="ph-fill ph-graduation-cap text-lg"></i>
                                </div>
                                <div>
                                    <span class="block font-heading font-extrabold text-xs text-jacos-indigo group-hover/item:text-jacos-blue transition-colors">
                                        2. Primary School
                                    </span>
                                    <span class="block font-body text-[11px] text-slate-500 mt-0.5">
                                        Ages 6 – 12 Years (Grades 1 – 6)
                                    </span>
                                </div>
                            </a>

                        </div>
                    </div>
                </div>

                <a href="/news" class="nav-item nav-link-underlined active-nav text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors inline-flex items-center gap-1.5">
                    News
                </a>
                <a href="/career" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Career
                </a>
                <a href="/admission" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Admission
                </a>
            </nav>

            <!-- 1.3 Right: Contact Us Link & Mobile Menu Button -->
            <div class="flex items-center justify-end space-x-5 shrink-0">
                <a href="https://wa.me/6282140000477" class="nav-item nav-link-underlined hidden lg:inline-block text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Contact Us
                </a>

                <button id="mobile-menu-btn" type="button" class="lg:hidden text-white p-2.5 rounded-xl hover:bg-white/15 focus:outline-none transition-colors" aria-label="Toggle Menu">
                    <i class="ph-bold ph-list text-2xl"></i>
                </button>
            </div>

        </div>

        <!-- 1.4 Responsive Mobile Dropdown Menu -->
        <div id="mobile-menu-drawer" class="hidden lg:hidden bg-white border-t border-slate-100 shadow-2xl px-6 py-6 mt-3">
            <div class="flex flex-col space-y-4 font-heading font-bold text-sm text-jacos-indigo">
                <a href="/" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Home</a>
                
                <!-- Mobile Programs Accordion (Tertutup dulu, muncul saat diklik) -->
                <div class="border-b border-slate-100 pb-2">
                    <button type="button" 
                            onclick="const sub = document.getElementById('mobile-programs-submenu'); const icon = document.getElementById('mobile-programs-icon'); sub.classList.toggle('hidden'); icon.classList.toggle('rotate-180');"
                            class="w-full py-2 flex items-center justify-between text-left hover:text-jacos-blue focus:outline-none">
                        <span>Programs</span>
                        <i id="mobile-programs-icon" class="ph-bold ph-caret-down text-xs transition-transform duration-300"></i>
                    </button>

                    <div id="mobile-programs-submenu" class="hidden pl-4 mt-2 mb-1 space-y-2.5 border-l-2 border-jacos-gold">
                        <a href="{{ route('programs.preschool') }}" class="mobile-nav-link block py-1 text-xs font-semibold text-slate-600 hover:text-jacos-blue">
                            1. Preschool &amp; Kindergarten
                        </a>
                        <a href="{{ route('programs.primary') }}" class="mobile-nav-link block py-1 text-xs font-semibold text-slate-600 hover:text-jacos-blue">
                            2. Primary School
                        </a>
                    </div>
                </div>

                <a href="/news" class="mobile-nav-link py-2 border-b border-slate-100 text-jacos-blue">News</a>
                <a href="/career" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Career</a>
                <a href="/admission" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Admission</a>
                <a href="https://wa.me/6282140000477" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Contact Us</a>
            </div>
        </div>
    </header>

    <!-- ==========================================================================
         SECTION 2: HEADER BANNER (Identik dengan News Hero)
         ========================================================================== -->
    <section class="relative w-full h-[50vh] min-h-[500px] flex flex-col justify-center overflow-hidden bg-slate-900">
        <div class="absolute inset-0 z-0">
            <img src="https://jacos.sch.id/wp-content/uploads/2026/02/DSC9686-1536x864.jpg" 
                 alt="News Directory Background" 
                 class="w-full h-full object-cover object-center scale-105 animate-[pulse_16s_ease-in-out_infinite]"
                 onerror="this.src='https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1920&q=85'">
            <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-jacos-indigo/70 to-jacos-indigo/95"></div>
        </div>

        <div class="h-16 relative z-10"></div>

        <div class="relative z-10 max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16 text-center text-white">
            <a href="{{ route('news') }}" class="inline-flex items-center gap-2 text-jacos-gold font-heading font-bold text-xs uppercase tracking-wider mb-6 hover:text-white transition-colors">
                <i class="ph-bold ph-arrow-left"></i>
                <span>Back to News Highlights</span>
            </a>
            <h1 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl leading-[1.12] tracking-tight">
                All JACOS <span class="text-jacos-gold">News Directory</span>
            </h1>
            <p class="font-body text-white/85 text-sm sm:text-base max-w-2xl mx-auto mt-4 leading-relaxed">
                Jelajahi seluruh arsip berita, konferensi akademik, dan artikel resmi dari Jakarta Cosmopolite Islamic School.
            </p>
        </div>
    </section>

    <!-- ==========================================================================
         SECTION 3: DIRECTORY LIST & FILTER (Desain Kartu 100% Identik dengan News)
         ========================================================================== -->
    <section class="py-20 lg:py-28 nhs-watermark-bg border-t border-slate-200/80 relative overflow-hidden">
        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10">

            <!-- Search & Filter Controls -->
            <div class="flex flex-col lg:flex-row items-center justify-between gap-6 mb-14 bg-white p-5 rounded-2xl shadow-sm border border-slate-100">
                
                <div class="relative w-full lg:w-96">
                    <i class="ph-bold ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input id="all-news-search" type="text" oninput="filterAllNews()" placeholder="Search JACOS articles..." 
                           class="w-full pl-11 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 focus:outline-none focus:border-jacos-blue shadow-sm">
                </div>

                <div class="flex flex-wrap items-center justify-center gap-2 w-full lg:w-auto">
                    <button type="button" onclick="setNewsCategory('all', this)" class="news-filter-btn active px-4 py-2.5 rounded-xl bg-white border border-slate-200 font-heading font-bold text-[11px] sm:text-xs uppercase tracking-wider text-slate-700 transition-all">
                        All News ({{ count($articles) }})
                    </button>
                    <button type="button" onclick="setNewsCategory('Summit', this)" class="news-filter-btn px-4 py-2.5 rounded-xl bg-white border border-slate-200 font-heading font-bold text-[11px] sm:text-xs uppercase tracking-wider text-slate-700 hover:border-jacos-blue transition-all">
                        Education Summit
                    </button>
                    <button type="button" onclick="setNewsCategory('Academic', this)" class="news-filter-btn px-4 py-2.5 rounded-xl bg-white border border-slate-200 font-heading font-bold text-[11px] sm:text-xs uppercase tracking-wider text-slate-700 hover:border-jacos-blue transition-all">
                        Academic
                    </button>
                    <button type="button" onclick="setNewsCategory('Islamic', this)" class="news-filter-btn px-4 py-2.5 rounded-xl bg-white border border-slate-200 font-heading font-bold text-[11px] sm:text-xs uppercase tracking-wider text-slate-700 hover:border-jacos-blue transition-all">
                        Islamic
                    </button>
                </div>
            </div>

            <!-- News Articles Grid (Identik dengan di file news) -->
            <div id="all-news-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">
                @foreach($articles as $article)
                    @php
                        $artImg = $article->image
                            ? (str_starts_with($article->image, 'http') || str_starts_with($article->image, 'Asset/') ? asset($article->image) : asset('storage/' . $article->image))
                            : 'https://jacos.sch.id/wp-content/uploads/2026/02/DSC9686-1024x576.jpg';
                        $artDate = $article->created_at
                            ? \Carbon\Carbon::parse($article->created_at)->format('F d, Y')
                            : 'February 21, 2026';
                        $badgeClass = ($article->category === 'Leadership')
                            ? 'bg-jacos-indigo text-jacos-gold border border-jacos-gold/40'
                            : 'bg-jacos-gold text-jacos-indigo';
                    @endphp
                    
                    <article data-category="{{ $article->category }}" data-search="{{ strtolower($article->title . ' ' . $article->excerpt . ' ' . ($article->publisher ?? '')) }}" class="news-card-item bg-white rounded-[2rem] shadow-editorial border border-slate-100 hover:border-jacos-blue/50 overflow-hidden flex flex-col justify-between group transition-all duration-500 hover:-translate-y-2">
                        <div>
                            <!-- Article Thumbnail -->
                            <div class="relative h-60 overflow-hidden bg-slate-900 cursor-pointer" onclick="openArticleReader({{ $article->id }})">
                                <img src="{{ $artImg }}" 
                                     alt="{{ $article->title }}" 
                                     class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-110"
                                     onerror="this.src='https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=900&q=80'">
                                <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo/85 via-transparent to-black/20"></div>

                                <!-- Category Tag -->
                                <div class="absolute top-4 left-4">
                                    <span class="px-3.5 py-1 rounded-full {{ $badgeClass }} font-heading font-extrabold text-[11px] uppercase tracking-wider shadow">
                                        {{ $article->category }}
                                    </span>
                                </div>
                                @if($article->is_featured)
                                    <div class="absolute top-4 right-4">
                                        <span class="px-3 py-1 rounded-full bg-emerald-500 text-white font-heading font-extrabold text-[10px] uppercase tracking-wider shadow flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-white animate-ping"></span> Featured
                                        </span>
                                    </div>
                                @endif

                                <!-- Date Badge Inside Image Bottom -->
                                <div class="absolute bottom-3.5 left-5 flex items-center gap-2 text-white text-xs font-heading font-semibold">
                                    <i class="ph-fill ph-calendar-blank text-jacos-gold"></i>
                                    <time datetime="{{ $article->created_at }}">{{ $artDate }}</time>
                                </div>
                            </div>

                            <!-- Article Card Content -->
                            <div class="p-7 sm:p-8 cursor-pointer" onclick="openArticleReader({{ $article->id }})">
                                <h3 class="font-heading font-extrabold text-xl text-jacos-indigo leading-snug group-hover:text-jacos-blue transition-colors line-clamp-3">
                                    {{ $article->title }}
                                </h3>
                                <p class="font-body text-slate-600 text-sm leading-relaxed mt-3.5 line-clamp-3">
                                    {{ $article->excerpt }}
                                </p>
                            </div>
                        </div>

                        <!-- Card Footer Action -->
                        <div class="px-7 pb-7 sm:px-8 sm:pb-8 pt-2 flex items-center justify-between border-t border-slate-100 mt-2">
                            <button type="button" onclick="openArticleReader({{ $article->id }})" class="font-heading font-extrabold text-xs uppercase tracking-wider text-jacos-blue hover:text-jacos-indigo flex items-center gap-1.5 py-2 transition-colors">
                                <span>Read More &raquo;</span>
                            </button>
                            <span class="w-9 h-9 rounded-xl bg-slate-100 text-slate-400 group-hover:bg-jacos-gold group-hover:text-jacos-indigo flex items-center justify-center transition-colors">
                                <i class="ph-bold ph-arrow-up-right"></i>
                            </span>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Empty Search State Message -->
            <div id="all-news-empty" class="hidden text-center py-16 bg-white rounded-3xl border border-slate-100 shadow-sm max-w-2xl mx-auto mt-8">
                <i class="ph-duotone ph-newspaper-clipping text-5xl text-jacos-blue mb-3 inline-block"></i>
                <h3 class="font-heading font-extrabold text-xl text-jacos-indigo">No Matching Articles Found</h3>
                <p class="text-slate-500 text-sm mt-1">Belum ada berita terbaru yang dipublikasikan atau sesuai dengan kata kunci pencarian Anda.</p>
            </div>

        </div>
    </section>

    <!-- ==========================================================================
         SECTION 4: FULL ARTICLE READER MODAL (Identik dengan News)
         ========================================================================== -->
    <div id="article-reader-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-jacos-indigo/80 backdrop-blur-sm p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl max-w-3xl w-full max-h-[90vh] flex flex-col overflow-hidden shadow-2xl border-2 border-jacos-gold my-auto relative">
            
            <div class="relative h-64 sm:h-72 bg-slate-900 shrink-0">
                <img id="reader-modal-image" src="" alt="Article Cover" class="w-full h-full object-cover object-center">
                <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo via-jacos-indigo/50 to-black/30"></div>

                <button type="button" onclick="closeArticleReader()" class="absolute top-4 right-4 w-10 h-10 rounded-full bg-black/50 hover:bg-jacos-gold text-white hover:text-jacos-indigo flex items-center justify-center transition-colors z-10">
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

            <div class="px-6 py-4 sm:px-9 bg-slate-50 border-t border-slate-200 flex items-center justify-between shrink-0">
                <span class="text-xs font-heading font-bold text-slate-400 uppercase tracking-wider">Official JACOS News</span>
                <button type="button" onclick="closeArticleReader()" class="px-5 py-2.5 rounded-xl bg-jacos-indigo hover:bg-jacos-blue text-white font-heading font-extrabold text-xs uppercase tracking-wider transition-colors">
                    Close Article
                </button>
            </div>
        </div>
    </div>


    <!-- ==========================================================================
         SECTION 5: FOOTER (Identik dengan News)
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
                    <a href="{{ url('/programs') }}" class="px-6 py-3.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-heading font-bold text-sm uppercase tracking-wider transition-all">
                        Explore Programs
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
                        <li><a href="{{ url('/programs') }}" class="hover:text-jacos-gold transition-colors">Programs</a></li>
                        <li><a href="{{ url('/news') }}" class="text-jacos-gold font-semibold">News</a></li>
                        <li><a href="{{ url('/career') }}" class="hover:text-jacos-gold transition-colors">Career</a></li>
                        <li><a href="{{ url('/admission') }}" class="hover:text-jacos-gold transition-colors">Admission</a></li>
                    </ul>
                </div>

                <!-- Column 3: Latest News Highlights (3 cols) -->
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="font-heading font-bold text-xs uppercase tracking-[0.2em] text-jacos-gold">Recent Articles</h4>
                    <ul class="space-y-2.5 text-sm text-white/80">
                        @if(isset($articles) && $articles->count() > 0)
                            @foreach($articles->take(4) as $recent)
                                <li>
                                    <a href="#updated-jacos-articles" onclick="openArticleReader('grid-article-{{ $recent->id }}')" class="hover:text-jacos-gold transition-colors line-clamp-1">
                                        {{ $recent->title }}
                                    </a>
                                </li>
                            @endforeach
                        @else
                            <li><a href="#updated-jacos-articles" onclick="openArticleReader('grid-article-1')" class="hover:text-jacos-gold transition-colors line-clamp-1">Jakarta Education Summit 2026</a></li>
                            <li><a href="#updated-jacos-articles" onclick="openArticleReader('grid-article-2')" class="hover:text-jacos-gold transition-colors line-clamp-1">JACOS Resmi Diperkenalkan di UI</a></li>
                            <li><a href="#updated-jacos-articles" onclick="openArticleReader('grid-article-3')" class="hover:text-jacos-gold transition-colors line-clamp-1">Dari Panggung Global ke Rumah Bangsa</a></li>
                            <li><a href="#updated-jacos-articles" onclick="openArticleReader('grid-article-5')" class="hover:text-jacos-gold transition-colors line-clamp-1">Jakarta Leadership Summit 2026</a></li>
                        @endif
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
         SECTION 6: JAVASCRIPT CONTROLLERS
         ========================================================================== -->
    @php
        $allArticlesForJs = collect($articles ?? [])->map(function ($a) {
            return [
                'id'        => $a->id,
                'title'     => $a->title,
                'category'  => $a->category,
                'date'      => $a->created_at ? $a->created_at->format('F d, Y') : '',
                'img'       => jacos_img($a->image, 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=900&q=80'),
                'content'   => $a->content ?? $a->body ?? $a->excerpt,
            ];
        })->values();
    @endphp

    <script>
        // 1. Navbar Scroll
        const mainNavbar = document.getElementById('main-navbar');
        const navbarLogoText = document.getElementById('navbar-logo-text');
        const navItems = document.querySelectorAll('.nav-item');
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenuDrawer = document.getElementById('mobile-menu-drawer');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 40) {
                mainNavbar.classList.add('navbar-scrolled', 'bg-white', 'shadow-nav', 'py-3');
                mainNavbar.classList.remove('bg-gradient-to-b', 'from-black/80', 'via-black/40', 'to-transparent', 'py-4', 'lg:py-5');
                navbarLogoText.classList.remove('text-white');
                navbarLogoText.classList.add('text-jacos-blue');
                navItems.forEach(l => { l.classList.remove('text-white'); l.classList.add('text-jacos-indigo'); });
            } else {
                mainNavbar.classList.remove('navbar-scrolled', 'bg-white', 'shadow-nav', 'py-3');
                mainNavbar.classList.add('bg-gradient-to-b', 'from-black/80', 'via-black/40', 'to-transparent', 'py-4', 'lg:py-5');
                navbarLogoText.classList.add('text-white');
                navbarLogoText.classList.remove('text-jacos-blue');
                navItems.forEach(l => { l.classList.add('text-white'); l.classList.remove('text-jacos-indigo'); });
            }
        });

        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', () => mobileMenuDrawer.classList.toggle('hidden'));
        }

        // 2. Filter News
        let currentCat = 'all';

        function setNewsCategory(cat, btn) {
            currentCat = cat;
            document.querySelectorAll('.news-filter-btn').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');
            filterAllNews();
        }

        function filterAllNews() {
            const q = (document.getElementById('all-news-search')?.value || '').toLowerCase().trim();
            const cards = document.querySelectorAll('.news-card-item');
            let visible = 0;

            cards.forEach(card => {
                const cat = card.getAttribute('data-category') || '';
                const text = card.getAttribute('data-search') || '';
                const matchCat = (currentCat === 'all') || (cat === currentCat);
                const matchText = !q || text.includes(q);

                if (matchCat && matchText) {
                    card.classList.remove('hidden');
                    visible++;
                } else {
                    card.classList.add('hidden');
                }
            });

            const emptyState = document.getElementById('all-news-empty');
            if (emptyState) emptyState.classList.toggle('hidden', visible > 0);
        }

        // 3. Article Reader Modal
        const articlesData = @json($allArticlesForJs);

        function openArticleReader(id) {
            const item = articlesData.find(a => a.id === id);
            if (!item) return;

            document.getElementById('reader-modal-image').src = item.img;
            document.getElementById('reader-modal-badge').textContent = item.category || 'News';
            document.getElementById('reader-modal-date').textContent = item.date;
            document.getElementById('reader-modal-title').textContent = item.title;
            document.getElementById('reader-modal-body').innerHTML = item.content;
            
            const modal = document.getElementById('article-reader-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeArticleReader() {
            const modal = document.getElementById('article-reader-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }
    </script>
</body>
</html>