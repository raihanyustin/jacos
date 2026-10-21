<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News & Articles | Jakarta Cosmopolite Islamic School (JACOS)</title>
    <meta name="description" content="Updated JACOS Articles, News, and Academic Forums from Jakarta Cosmopolite Islamic School (jacos.sch.id/news/).">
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

        /* Filter Pill Active State */
        .news-filter-btn.active {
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

    <!-- ==========================================================================
         SECTION 1: NAVBAR (TRANSPARENT AT TOP -> SOLID WHITE ON SCROLL DOWN)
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
                <a href="/programs" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Programs
                </a>
                <a href="/news" class="nav-item nav-link-underlined active-nav text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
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
                <a href="/programs" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Programs</a>
                <a href="/news" class="mobile-nav-link py-2 border-b border-slate-100 text-jacos-blue">News</a>
                <a href="/career" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Career</a>
                <a href="/admission" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Admission</a>
                <a href="https://wa.me/6282140000477" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Contact Us</a>
            </div>
        </div>
    </header>


    <!-- ==========================================================================
         SECTION 2: NEWS & ARTICLES HERO BANNER (FOLLOWING jacos.sch.id/news/)
         - Heading: "News & Articles"
         - Subtitle: "Jakarta Cosmopolite Islamic School"
         ========================================================================== -->
    <section id="news-hero" class="relative w-full h-[60vh] min-h-[650px] max-h-[620px] flex flex-col justify-between overflow-hidden bg-slate-900">
        
        <!-- 2.1 Background Image from JACOS Summit & Editorial Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="https://jacos.sch.id/wp-content/uploads/2026/02/DSC9686-1536x864.jpg" 
                 alt="News & Articles Jakarta Cosmopolite Islamic School" 
                 class="w-full h-full object-cover object-center scale-105 animate-[pulse_16s_ease-in-out_infinite]"
                 onerror="this.src='https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1920&q=85'">
            <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-jacos-indigo/70 to-jacos-indigo/95"></div>
        </div>

        <!-- Top Spacer for Fixed Navbar -->
        <div class="h-24 relative z-10"></div>

        <!-- 2.2 Center Hero Title & Breadcrumb -->
        <div class="relative z-10 max-w-4xl mx-auto px-6 text-center text-white my-auto">
            <h1 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl leading-[1.12] tracking-tight">
                News &amp; <span class="text-jacos-gold">Articles</span>
            </h1>
            <p class="font-heading font-semibold text-jacos-goldLight2 text-base sm:text-xl tracking-wide mt-3">
                Jakarta Cosmopolite Islamic School
            </p>
            <p class="font-body text-white/85 text-sm sm:text-base max-w-2xl mx-auto mt-3 leading-relaxed">
                Latest academic forums, national leadership summits, official institutional milestones, and joyful campus stories from JACOS.
            </p>
        </div>

        <!-- 2.3 Bottom Quick Anchor Links -->
        <div class="relative z-10 w-full pb-8 pt-6 bg-gradient-to-t from-black/85 via-black/40 to-transparent">
            <div class="max-w-7xl mx-auto px-6 flex flex-wrap items-center justify-center gap-8 sm:gap-16">
                <a href="#featured-headline" class="hero-bottom-link text-white hover:text-jacos-gold font-heading font-semibold text-sm sm:text-base tracking-wide transition-colors flex items-center gap-2 group">
                    <span>Featured Headline</span>
                    <i class="ph-bold ph-arrow-down-right text-sm text-jacos-gold group-hover:translate-x-0.5 group-hover:translate-y-0.5 transition-transform"></i>
                </a>
                <a href="#updated-jacos-articles" class="hero-bottom-link text-white hover:text-jacos-gold font-heading font-semibold text-sm sm:text-base tracking-wide transition-colors flex items-center gap-2 group">
                    <span>Updated JACOS Articles</span>
                    <i class="ph-bold ph-arrow-down-right text-sm text-jacos-gold group-hover:translate-x-0.5 group-hover:translate-y-0.5 transition-transform"></i>
                </a>
            </div>
        </div>

    </section>


    <!-- ==========================================================================
         SECTION 3: FEATURED HEADLINE SPOTLIGHT (CONNECTED TO FILAMENT CMS)
         ========================================================================== -->
    <section id="featured-headline" class="py-16 lg:py-24 bg-white relative overflow-hidden">
        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10">
            
            @if(isset($featuredNews) && $featuredNews)
                @php
                    $featImg = $featuredNews->image
                        ? (str_starts_with($featuredNews->image, 'http') || str_starts_with($featuredNews->image, 'Asset/') ? asset($featuredNews->image) : asset('storage/' . $featuredNews->image))
                        : 'https://jacos.sch.id/wp-content/uploads/2026/02/DSC9686-1536x864.jpg';
                    $featDate = $featuredNews->published_at
                        ? \Carbon\Carbon::parse($featuredNews->published_at)->format('F d, Y')
                        : 'February 21, 2026';
                @endphp
                <!-- Dynamic Featured Story Card from Filament -->
                <article id="news-article-featured" data-category="{{ $featuredNews->category ?? 'summit' }}" class="reveal-on-scroll rounded-[2rem] bg-gradient-to-br from-jacos-indigo via-jacos-indigo to-jacos-blue text-white shadow-editorial border-2 border-jacos-gold overflow-hidden grid grid-cols-1 lg:grid-cols-12 group">
                    
                    <!-- Left Image Column (7 cols) -->
                    <div class="lg:col-span-7 relative min-h-[320px] sm:min-h-[420px] overflow-hidden bg-slate-900">
                        <img data-article-image src="{{ $featImg }}" 
                             alt="{{ $featuredNews->title }}" 
                             class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105"
                             onerror="this.src='https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=85'">
                        <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo/90 via-transparent to-black/30 lg:bg-gradient-to-r lg:from-transparent lg:to-jacos-indigo/90"></div>

                        <div class="absolute top-5 left-5 flex flex-wrap items-center gap-2">
                            <span data-article-badge class="px-3.5 py-1.5 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider shadow">
                                Featured Headline &bull; {{ $featuredNews->badge ?? 'Education Summit' }}
                            </span>
                        </div>
                    </div>

                    <!-- Right Editorial Content Column (5 cols) -->
                    <div class="lg:col-span-5 p-8 sm:p-10 lg:p-12 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2.5 text-jacos-gold font-heading font-bold text-xs uppercase tracking-widest mb-3">
                                <i class="ph-fill ph-calendar-blank text-base"></i>
                                <time data-article-date datetime="{{ $featuredNews->published_at }}">{{ $featDate }}</time>
                                @if(!empty($featuredNews->location))
                                    <span>&bull;</span>
                                    <span>{{ $featuredNews->location }}</span>
                                @endif
                            </div>

                            <h2 data-article-title class="font-heading font-extrabold text-2xl sm:text-3xl text-white leading-snug group-hover:text-jacos-gold transition-colors">
                                {{ $featuredNews->title }}
                            </h2>

                            <p data-article-excerpt class="font-body text-white/85 text-sm sm:text-base leading-relaxed mt-4">
                                {{ $featuredNews->excerpt }}
                            </p>

                            <!-- Full Article Content for Reader Modal -->
                            <div data-article-body class="hidden">
                                {!! $featuredNews->body !!}
                            </div>
                        </div>

                        <div class="mt-8 pt-6 border-t border-white/15 flex flex-wrap items-center justify-between gap-4">
                            <button type="button" onclick="openArticleReader('news-article-featured')" class="px-6 py-3.5 rounded-xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider transition-all flex items-center gap-2 shadow-lg">
                                <span>Read More &raquo;</span>
                                <i class="ph-bold ph-book-open-text text-base"></i>
                            </button>
                            @if(!empty($featuredNews->external_url))
                                <a data-article-url href="{{ $featuredNews->external_url }}" target="_blank" rel="noopener noreferrer" class="text-xs font-heading font-semibold text-white/75 hover:text-jacos-gold flex items-center gap-1 transition-colors">
                                    <span>Original Link</span>
                                    <i class="ph-bold ph-arrow-square-out"></i>
                                </a>
                            @endif
                        </div>
                    </div>

                </article>
            @else
                <!-- Fallback Default Featured Story Card (When DB is empty) -->
                <article id="news-article-1" data-category="summit" class="reveal-on-scroll rounded-[2rem] bg-gradient-to-br from-jacos-indigo via-jacos-indigo to-jacos-blue text-white shadow-editorial border-2 border-jacos-gold overflow-hidden grid grid-cols-1 lg:grid-cols-12 group">
                    
                    <div class="lg:col-span-7 relative min-h-[320px] sm:min-h-[420px] overflow-hidden bg-slate-900">
                        <img data-article-image src="https://jacos.sch.id/wp-content/uploads/2026/02/DSC9686-1536x864.jpg" 
                             alt="Jakarta Education Summit 2026 Perkuat Komitmen Indonesia sebagai Pusat Ilmu Pengetahuan, Pendidikan Karakter dan Sains Global" 
                             class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105"
                             onerror="this.src='https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=85'">
                        <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo/90 via-transparent to-black/30 lg:bg-gradient-to-r lg:from-transparent lg:to-jacos-indigo/90"></div>

                        <div class="absolute top-5 left-5 flex flex-wrap items-center gap-2">
                            <span data-article-badge class="px-3.5 py-1.5 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider shadow">
                                Featured Headline &bull; Education Summit
                            </span>
                        </div>
                    </div>

                    <div class="lg:col-span-5 p-8 sm:p-10 lg:p-12 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2.5 text-jacos-gold font-heading font-bold text-xs uppercase tracking-widest mb-3">
                                <i class="ph-fill ph-calendar-blank text-base"></i>
                                <time data-article-date datetime="2026-02-21">February 21, 2026</time>
                                <span>&bull;</span>
                                <span>UI Salemba Campus</span>
                            </div>

                            <h2 data-article-title class="font-heading font-extrabold text-2xl sm:text-3xl text-white leading-snug group-hover:text-jacos-gold transition-colors">
                                Jakarta Education Summit 2026 Perkuat Komitmen Indonesia sebagai Pusat Ilmu Pengetahuan, Pendidikan Karakter dan Sains Global
                            </h2>

                            <p data-article-excerpt class="font-body text-white/85 text-sm sm:text-base leading-relaxed mt-4">
                                Komitmen untuk memperkuat posisi Indonesia sebagai pusat ilmu pengetahuan, pendidikan karakter dan sains global ditegaskan dalam Jakarta Education Summit 2026 yang diselenggarakan di Kampus Universitas Indonesia (UI) Salemba hasil kolaborasi strategis IWK SPPB UI dan JACOS.
                            </p>

                            <div data-article-body class="hidden">
                                <p><strong>Jacos.id –</strong> Komitmen untuk memperkuat posisi Indonesia sebagai pusat ilmu pengetahuan, pendidikan karakter dan sains global ditegaskan dalam Jakarta Education Summit 2026 yang diselenggarakan pada 15 Februari 2026 di Kampus Universitas Indonesia (UI) Salemba.</p>
                                <p>Forum ini merupakan kolaborasi strategis antara Ikatan Wanita Keluarga Sekolah Pascasarjana Pembangunan Berkelanjutan Universitas Indonesia (IWK SPPB UI), Sekolah Pascasarjana Pembangunan Berkelanjutan Universitas Indonesia, dan Jakarta Cosmopolite Islamic School (JACOS). Kolaborasi lintas institusi ini menjadi simbol sinergi antara perguruan tinggi dan lembaga pendidikan dasar dalam merumuskan arah pendidikan nasional yang berkelanjutan.</p>
                                <p>Sebagai platform dialog akademik, konferensi ini menekankan urgensi integrasi antara pendidikan karakter dan kemajuan sains dalam menghadapi dinamika global serta percepatan transformasi digital. Para akademisi, pendidik, dan mahasiswa berdiskusi mengenai model pendidikan yang tidak hanya responsif terhadap perkembangan teknologi, tetapi juga berakar kuat pada nilai-nilai moral dan etika.</p>
                                <h4 class="font-heading font-bold text-jacos-indigo text-lg mt-4">Visi Pendiri: Membangun Generasi Berkarakter dan Berwawasan Global</h4>
                                <p>Pendiri Jakarta Cosmopolite Islamic School, Assoc. Prof. Dr. KH. Didi Supandi, M.Ag dan Hj. Ida Farida, SE., MM, turut hadir menyampaikan visi institusi yang mereka dirikan. Menurut mereka, JACOS lahir sebagai ikhtiar menghadirkan pendidikan yang memadukan keunggulan akademik dengan pembentukan karakter yang kokoh serta perspektif global.</p>
                                <blockquote class="p-4 rounded-2xl bg-jacos-blue/10 border-l-4 border-jacos-blue italic text-jacos-indigo">
                                    “Kami mendirikan sekolah ini sebagai ikhtiar untuk melahirkan generasi berkarakter mulia dan berwawasan global. Di tengah arus perubahan dunia yang begitu cepat, anak-anak perlu memiliki fondasi akhlak yang kuat agar mampu menjadi pemimpin yang membawa manfaat luas bagi masyarakat,” ujar KH. Didi.
                                </blockquote>
                                <p>Senada dengan hal tersebut, Prof. Dr. Bethania Kartika, BA (Hons), MA menyoroti tantangan era digital yang menuntut ketahanan moral generasi muda. Ia menegaskan bahwa pendidikan karakter berbasis Al-Qur’an menjadi fondasi penting dalam membangun ketangguhan intelektual sekaligus spiritual.</p>
                                <h4 class="font-heading font-bold text-jacos-indigo text-lg mt-4">Pendidikan Holistik sebagai Arah Baru</h4>
                                <p>Salah satu momentum penting dalam forum ini adalah pengenalan resmi Jakarta Cosmopolite Islamic School sebagai institusi pendidikan baru yang berkomitmen mengembangkan model pendidikan holistik, mengintegrasikan karakter, sains, dan wawasan global dalam satu kerangka pembelajaran yang komprehensif.</p>
                                <p>Jakarta Education Summit 2026 diharapkan menjadi agenda tahunan yang konsisten mempererat kemitraan lintas institusi serta mendorong Indonesia menjadi rujukan global dalam pendidikan berbasis karakter dan sains.</p>
                            </div>
                        </div>

                        <div class="mt-8 pt-6 border-t border-white/15 flex flex-wrap items-center justify-between gap-4">
                            <button type="button" onclick="openArticleReader('news-article-1')" class="px-6 py-3.5 rounded-xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider transition-all flex items-center gap-2 shadow-lg">
                                <span>Read More &raquo;</span>
                                <i class="ph-bold ph-book-open-text text-base"></i>
                            </button>
                        </div>
                    </div>

                </article>
            @endif

        </div>
    </section>


    <!-- ==========================================================================
         SECTION 4: UPDATED JACOS ARTICLES (CONNECTED TO FILAMENT CMS + FALLBACK)
         ========================================================================== -->
    <section id="updated-jacos-articles" class="py-20 lg:py-28 nhs-watermark-bg border-t border-slate-200/80 relative overflow-hidden">
        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10">
            
            <!-- 4.1 Section Header & Filter Controls -->
            <div class="reveal-on-scroll flex flex-col lg:flex-row lg:items-end justify-between gap-8 mb-14">
                <div>
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-jacos-blue/10 text-jacos-blue font-heading font-extrabold text-xs uppercase tracking-[0.2em] mb-3">
                        <span class="w-2 h-2 rounded-full bg-jacos-blue"></span>
                        <span>Official Press &amp; Publications</span>
                    </div>
                    <h2 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-jacos-indigo leading-tight">
                        Updated <span class="text-jacos-blue">JACOS Articles</span>
                    </h2>
                </div>

                <!-- Search & Category Filter Bar -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5">
                    <div class="relative">
                        <i class="ph-bold ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input id="news-search-input" type="text" oninput="filterNewsArticles()" placeholder="Search JACOS articles..." 
                               class="w-full sm:w-64 pl-11 pr-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm text-slate-700 focus:outline-none focus:border-jacos-blue shadow-sm">
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="setNewsCategory('all', this)" class="news-filter-btn active px-4 py-2.5 rounded-xl bg-white border border-slate-200 font-heading font-bold text-xs uppercase tracking-wider text-slate-700 transition-all">
                            All News ({{ isset($articles) && $articles->count() > 0 ? $articles->count() : 5 }})
                        </button>
                        <button type="button" onclick="setNewsCategory('summit', this)" class="news-filter-btn px-4 py-2.5 rounded-xl bg-white border border-slate-200 font-heading font-bold text-xs uppercase tracking-wider text-slate-700 hover:border-jacos-blue transition-all">
                            Education Summit
                        </button>
                        <button type="button" onclick="setNewsCategory('leadership', this)" class="news-filter-btn px-4 py-2.5 rounded-xl bg-white border border-slate-200 font-heading font-bold text-xs uppercase tracking-wider text-slate-700 hover:border-jacos-blue transition-all">
                            Leadership
                        </button>
                    </div>
                </div>
            </div>

            <!-- 4.2 News Articles Grid -->
            <div id="news-articles-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">

                @if(isset($articles) && $articles->count() > 0)
                    @foreach($articles as $article)
                        @php
                            $artImg = $article->image
                                ? (str_starts_with($article->image, 'http') || str_starts_with($article->image, 'Asset/') ? asset($article->image) : asset('storage/' . $article->image))
                                : 'https://jacos.sch.id/wp-content/uploads/2026/02/DSC9686-1024x576.jpg';
                            $artDate = $article->published_at
                                ? \Carbon\Carbon::parse($article->published_at)->format('F d, Y')
                                : 'February 21, 2026';
                            $badgeClass = ($article->category === 'leadership')
                                ? 'bg-jacos-indigo text-jacos-gold border border-jacos-gold/40'
                                : 'bg-jacos-gold text-jacos-indigo';
                        @endphp
                        <article id="grid-article-{{ $article->id }}" data-category="{{ $article->category ?? 'summit' }}" class="news-card-item reveal-on-scroll reveal-delay-100 bg-white rounded-[2rem] shadow-editorial border border-slate-100 hover:border-jacos-blue/50 overflow-hidden flex flex-col justify-between group transition-all duration-500 hover:-translate-y-2">
                            <div>
                                <!-- Article Thumbnail -->
                                <div class="relative h-60 overflow-hidden bg-slate-900">
                                    <img data-article-image src="{{ $artImg }}" 
                                         alt="{{ $article->title }}" 
                                         class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-110"
                                         onerror="this.src='https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=900&q=80'">
                                    <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo/85 via-transparent to-black/20"></div>

                                    <!-- Category Tag -->
                                    <div class="absolute top-4 left-4">
                                        <span data-article-badge class="px-3.5 py-1 rounded-full {{ $badgeClass }} font-heading font-extrabold text-[11px] uppercase tracking-wider shadow">
                                            {{ $article->badge ?? 'Education Summit' }}
                                        </span>
                                    </div>

                                    <!-- Date Badge Inside Image Bottom -->
                                    <div class="absolute bottom-3.5 left-5 flex items-center gap-2 text-white text-xs font-heading font-semibold">
                                        <i class="ph-fill ph-calendar-blank text-jacos-gold"></i>
                                        <time data-article-date datetime="{{ $article->published_at }}">{{ $artDate }}</time>
                                    </div>
                                </div>

                                <!-- Article Card Content -->
                                <div class="p-7 sm:p-8">
                                    <h3 data-article-title class="font-heading font-extrabold text-xl text-jacos-indigo leading-snug group-hover:text-jacos-blue transition-colors line-clamp-3">
                                        {{ $article->title }}
                                    </h3>

                                    <p data-article-excerpt class="font-body text-slate-600 text-sm leading-relaxed mt-3.5 line-clamp-3">
                                        {{ $article->excerpt }}
                                    </p>

                                    <!-- Full Content for Reader Modal -->
                                    <div data-article-body class="hidden">
                                        {!! $article->body !!}
                                    </div>
                                </div>
                            </div>

                            <!-- Card Footer Action -->
                            <div class="px-7 pb-7 sm:px-8 sm:pb-8 pt-2 flex items-center justify-between border-t border-slate-100 mt-2">
                                <button type="button" onclick="openArticleReader('grid-article-{{ $article->id }}')" class="font-heading font-extrabold text-xs uppercase tracking-wider text-jacos-blue hover:text-jacos-indigo flex items-center gap-1.5 py-2 transition-colors">
                                    <span>Read More &raquo;</span>
                                </button>
                                @if(!empty($article->external_url))
                                    <a data-article-url href="{{ $article->external_url }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-jacos-gold text-jacos-indigo flex items-center justify-center transition-colors" title="Open Official Article Link">
                                        <i class="ph-bold ph-arrow-up-right"></i>
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                @else
                    <!-- ==============================================================
                         FALLBACK DEFAULT 5 ARTICLES (WHEN DB IS EMPTY)
                         ============================================================== -->
                    <!-- ARTICLE CARD 01 -->
                    <article id="grid-article-1" data-category="summit" class="news-card-item reveal-on-scroll reveal-delay-100 bg-white rounded-[2rem] shadow-editorial border border-slate-100 hover:border-jacos-blue/50 overflow-hidden flex flex-col justify-between group transition-all duration-500 hover:-translate-y-2">
                        <div>
                            <div class="relative h-60 overflow-hidden bg-slate-900">
                                <img data-article-image src="https://jacos.sch.id/wp-content/uploads/2026/02/DSC9686-1024x576.jpg" 
                                     alt="Jakarta Education Summit 2026 Perkuat Komitmen Indonesia sebagai Pusat Ilmu Pengetahuan, Pendidikan Karakter dan Sains Global" 
                                     class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-110"
                                     onerror="this.src='https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=900&q=80'">
                                <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo/85 via-transparent to-black/20"></div>
                                <div class="absolute top-4 left-4">
                                    <span data-article-badge class="px-3.5 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[11px] uppercase tracking-wider shadow">
                                        Education Summit
                                    </span>
                                </div>
                                <div class="absolute bottom-3.5 left-5 flex items-center gap-2 text-white text-xs font-heading font-semibold">
                                    <i class="ph-fill ph-calendar-blank text-jacos-gold"></i>
                                    <time data-article-date datetime="2026-02-21">February 21, 2026</time>
                                </div>
                            </div>

                            <div class="p-7 sm:p-8">
                                <h3 data-article-title class="font-heading font-extrabold text-xl text-jacos-indigo leading-snug group-hover:text-jacos-blue transition-colors line-clamp-3">
                                    Jakarta Education Summit 2026 Perkuat Komitmen Indonesia sebagai Pusat Ilmu Pengetahuan, Pendidikan Karakter dan Sains Global
                                </h3>
                                <p data-article-excerpt class="font-body text-slate-600 text-sm leading-relaxed mt-3.5 line-clamp-3">
                                    Komitmen untuk memperkuat posisi Indonesia sebagai pusat ilmu pengetahuan, pendidikan karakter dan sains global ditegaskan dalam Jakarta Education Summit 2026 di Kampus UI Salemba.
                                </p>
                                <div data-article-body class="hidden">
                                    <p><strong>Jacos.id –</strong> Komitmen untuk memperkuat posisi Indonesia sebagai pusat ilmu pengetahuan, pendidikan karakter dan sains global ditegaskan dalam Jakarta Education Summit 2026 yang diselenggarakan pada 15 Februari 2026 di Kampus Universitas Indonesia (UI) Salemba.</p>
                                    <p>Forum ini merupakan kolaborasi strategis antara Ikatan Wanita Keluarga Sekolah Pascasarjana Pembangunan Berkelanjutan Universitas Indonesia (IWK SPPB UI), Sekolah Pascasarjana Pembangunan Berkelanjutan Universitas Indonesia, dan Jakarta Cosmopolite Islamic School (JACOS). Kolaborasi lintas institusi ini menjadi simbol sinergi antara perguruan tinggi dan lembaga pendidikan dasar dalam merumuskan arah pendidikan nasional yang berkelanjutan.</p>
                                    <p>Pendiri Jakarta Cosmopolite Islamic School, Assoc. Prof. Dr. KH. Didi Supandi, M.Ag dan Hj. Ida Farida, SE., MM, turut hadir menyampaikan visi institusi yang mereka dirikan. Menurut mereka, JACOS lahir sebagai ikhtiar menghadirkan pendidikan yang memadukan keunggulan akademik dengan pembentukan karakter yang kokoh serta perspektif global.</p>
                                    <blockquote class="p-4 rounded-2xl bg-jacos-blue/10 border-l-4 border-jacos-blue italic text-jacos-indigo">
                                        “Kami mendirikan sekolah ini sebagai ikhtiar untuk melahirkan generasi berkarakter mulia dan berwawasan global. Di tengah arus perubahan dunia yang begitu cepat, anak-anak perlu memiliki fondasi akhlak yang kuat agar mampu menjadi pemimpin yang membawa manfaat luas bagi masyarakat,” ujar KH. Didi.
                                    </blockquote>
                                    <p>Senada dengan hal tersebut, Prof. Dr. Bethania Kartika, BA (Hons), MA menyoroti tantangan era digital yang menuntut ketahanan moral generasi muda. Ia menegaskan bahwa pendidikan karakter berbasis Al-Qur’an menjadi fondasi penting dalam membangun ketangguhan intelektual sekaligus spiritual.</p>
                                </div>
                            </div>
                        </div>

                        <div class="px-7 pb-7 sm:px-8 sm:pb-8 pt-2 flex items-center justify-between border-t border-slate-100 mt-2">
                            <button type="button" onclick="openArticleReader('grid-article-1')" class="font-heading font-extrabold text-xs uppercase tracking-wider text-jacos-blue hover:text-jacos-indigo flex items-center gap-1.5 py-2 transition-colors">
                                <span>Read More &raquo;</span>
                            </button>
                            <a data-article-url href="https://jacos.sch.id/jakarta-education-summit-2026-perkuat-komitmen-indonesia-sebagai-pusat-ilmu-pengetahuan-pendidikan-karakter-dan-sains-global/" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-jacos-gold text-jacos-indigo flex items-center justify-center transition-colors" title="Open Official Article Link">
                                <i class="ph-bold ph-arrow-up-right"></i>
                            </a>
                        </div>
                    </article>

                    <!-- ARTICLE CARD 02 -->
                    <article id="grid-article-2" data-category="summit" class="news-card-item reveal-on-scroll reveal-delay-200 bg-white rounded-[2rem] shadow-editorial border border-slate-100 hover:border-jacos-blue/50 overflow-hidden flex flex-col justify-between group transition-all duration-500 hover:-translate-y-2">
                        <div>
                            <div class="relative h-60 overflow-hidden bg-slate-900">
                                <img data-article-image src="https://jacos.sch.id/wp-content/uploads/2026/02/Screenshot_2026-02-15_10-30-41-1024x576.jpg" 
                                     alt="JACOS Resmi Diperkenalkan di UI, Siap Cetak Generasi Berkarakter Global" 
                                     class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-110"
                                     onerror="this.src='https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=900&q=80'">
                                <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo/85 via-transparent to-black/20"></div>
                                <div class="absolute top-4 left-4">
                                    <span data-article-badge class="px-3.5 py-1 rounded-full bg-jacos-blue text-white font-heading font-extrabold text-[11px] uppercase tracking-wider shadow">
                                        Grand Introduction
                                    </span>
                                </div>
                                <div class="absolute bottom-3.5 left-5 flex items-center gap-2 text-white text-xs font-heading font-semibold">
                                    <i class="ph-fill ph-calendar-blank text-jacos-gold"></i>
                                    <time data-article-date datetime="2026-02-21">February 21, 2026</time>
                                </div>
                            </div>

                            <div class="p-7 sm:p-8">
                                <h3 data-article-title class="font-heading font-extrabold text-xl text-jacos-indigo leading-snug group-hover:text-jacos-blue transition-colors line-clamp-3">
                                    JACOS Resmi Diperkenalkan di UI, Siap Cetak Generasi Berkarakter Global
                                </h3>
                                <p data-article-excerpt class="font-body text-slate-600 text-sm leading-relaxed mt-3.5 line-clamp-3">
                                    Mengusung tagline “Nurturing Faith, Building Character, Inspiring Joyful Learning”, JACOS resmi diperkenalkan di Kampus UI Salemba untuk mengembangkan model pendidikan holistik.
                                </p>
                                <div data-article-body class="hidden">
                                    <p><strong>Jacos.id –</strong> Komitmen memperkuat posisi Indonesia sebagai pusat ilmu pengetahuan, pendidikan karakter, dan sains global ditegaskan dalam Jakarta Education Summit 2026 yang digelar pada 15 Februari 2026 di Kampus Universitas Indonesia (UI) Salemba.</p>
                                    <p>Forum ini merupakan kolaborasi antara Ikatan Wanita Keluarga Sekolah Pascasarjana Pembangunan Berkelanjutan UI (IWK SPPB UI) dan Jakarta Cosmopolite Islamic School (JACOS). Sinergi tersebut menjadi simbol kemitraan antara perguruan tinggi dan lembaga pendidikan dasar dalam merumuskan arah pendidikan nasional yang berkelanjutan.</p>
                                    <p>JACOS mengusung tagline <strong>“Nurturing Faith, Building Character, Inspiring Joyful Learning”</strong>, yang mencerminkan integrasi nilai akhlak, sains, dan pengalaman belajar yang menyenangkan dalam setiap proses pembelajaran.</p>
                                    <p>Academic Director JACOS, Prof. Madya Dr. Betania Kartika, B.A. (Hons), M.A., menyoroti tantangan era digital yang menuntut ketahanan moral generasi muda. Ia menekankan pentingnya pendidikan karakter berbasis Al-Qur’an sebagai fondasi ketangguhan intelektual dan spiritual.</p>
                                    <blockquote class="p-4 rounded-2xl bg-jacos-blue/10 border-l-4 border-jacos-blue italic text-jacos-indigo">
                                        “Perkembangan teknologi bergerak sangat cepat. Dengan Iqra, pendidikan karakter berbasis Al-Qur’an menjadi landasan utama agar anak-anak tumbuh dengan nilai yang kuat, mampu beradaptasi, dan tetap memiliki arah moral yang jelas. Dengan fondasi Al-Qur’an, seluruh proses dan tujuan pendidikan diarahkan untuk Allah Yang Maha Menciptakan,” jelasnya.
                                    </blockquote>
                                    <p>Dalam forum tersebut, JACOS diperkenalkan sebagai institusi pendidikan baru yang berkomitmen mengembangkan model pendidikan holistik—mengintegrasikan karakter, sains, dan wawasan global dalam satu kerangka pembelajaran yang komprehensif.</p>
                                </div>
                            </div>
                        </div>

                        <div class="px-7 pb-7 sm:px-8 sm:pb-8 pt-2 flex items-center justify-between border-t border-slate-100 mt-2">
                            <button type="button" onclick="openArticleReader('grid-article-2')" class="font-heading font-extrabold text-xs uppercase tracking-wider text-jacos-blue hover:text-jacos-indigo flex items-center gap-1.5 py-2 transition-colors">
                                <span>Read More &raquo;</span>
                            </button>
                            <a data-article-url href="https://jacos.sch.id/jacos-resmi-diperkenalkan-di-ui-siap-cetak-generasi-berkarakter-global/" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-jacos-gold text-jacos-indigo flex items-center justify-center transition-colors" title="Open Official Article Link">
                                <i class="ph-bold ph-arrow-up-right"></i>
                            </a>
                        </div>
                    </article>

                    <!-- ARTICLE CARD 03 -->
                    <article id="grid-article-3" data-category="leadership" class="news-card-item reveal-on-scroll reveal-delay-300 bg-white rounded-[2rem] shadow-editorial border border-slate-100 hover:border-jacos-blue/50 overflow-hidden flex flex-col justify-between group transition-all duration-500 hover:-translate-y-2">
                        <div>
                            <div class="relative h-60 overflow-hidden bg-slate-900">
                                <img data-article-image src="https://jacos.sch.id/wp-content/uploads/2026/02/IMG_8621.JPG-1024x576.jpeg" 
                                     alt="Dari Panggung Global ke Rumah Bangsa: KH Didi Supandi Tegaskan Kepemimpinan Berakar pada Nilai Indonesia" 
                                     class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-110"
                                     onerror="this.src='https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=900&q=80'">
                                <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo/85 via-transparent to-black/20"></div>
                                <div class="absolute top-4 left-4">
                                    <span data-article-badge class="px-3.5 py-1 rounded-full bg-jacos-indigo text-jacos-gold border border-jacos-gold/40 font-heading font-extrabold text-[11px] uppercase tracking-wider shadow">
                                        Leadership &amp; Values
                                    </span>
                                </div>
                                <div class="absolute bottom-3.5 left-5 flex items-center gap-2 text-white text-xs font-heading font-semibold">
                                    <i class="ph-fill ph-calendar-blank text-jacos-gold"></i>
                                    <time data-article-date datetime="2026-02-17">February 17, 2026</time>
                                </div>
                            </div>

                            <div class="p-7 sm:p-8">
                                <h3 data-article-title class="font-heading font-extrabold text-xl text-jacos-indigo leading-snug group-hover:text-jacos-blue transition-colors line-clamp-3">
                                    Dari Panggung Global ke Rumah Bangsa: KH Didi Supandi Tegaskan Kepemimpinan Berakar pada Nilai Indonesia
                                </h3>
                                <p data-article-excerpt class="font-body text-slate-600 text-sm leading-relaxed mt-3.5 line-clamp-3">
                                    Founder JACOS, Assoc. Prof. Dr. K.H. Didi Supandi, Lc., M.A., menegaskan bahwa pengalaman global harus memperkuat identitas kebangsaan, empati, dan nilai spiritual Indonesia.
                                </p>
                                <div data-article-body class="hidden">
                                    <p><strong>JAKARTA –</strong> Founder Jakarta Cosmopolite Islamic School (JACOS), Assoc. Prof. Dr. K.H. Didi Supandi, Lc., M.A., menjadi salah satu narasumber dalam ajang Jakarta Leadership &amp; Innovation Summit 2026 yang diselenggarakan oleh IWK SPPB Universitas Indonesia pada Sabtu, 14 Februari 2026, bertempat di IASTH Building, Lantai 5, Kampus UI Salemba, Jakarta.</p>
                                    <p>Dalam paparannya, KH Didi Supandi menekankan bahwa pengalaman global harus memperkuat, bukan mengikis, identitas kebangsaan. Sebagai figur yang telah berinteraksi dengan berbagai ekosistem pendidikan dan kepemimpinan di Eropa, Amerika, Asia, hingga Afrika, ia menegaskan bahwa Indonesia memiliki kekuatan khas yang tidak dimiliki bangsa lain.</p>
                                    <blockquote class="p-4 rounded-2xl bg-jacos-blue/10 border-l-4 border-jacos-blue italic text-jacos-indigo">
                                        “Saya telah melihat banyak model kepemimpinan di berbagai benua. Kita belajar tentang sistem, inovasi, dan tata kelola. Namun Indonesia tetap rumah terbaik—karena keramahan, empati, dan nilai spiritual masyarakatnya,” tegasnya.
                                    </blockquote>
                                    <h4 class="font-heading font-bold text-jacos-indigo text-lg mt-4">Inovasi Tanpa Nilai Adalah Rapuh</h4>
                                    <p>“Leadership without values is dangerous. Innovation without ethics is fragile. Kita harus melahirkan pemimpin yang bukan hanya cerdas, tetapi juga berintegritas,” ujarnya.</p>
                                    <p>Partisipasi JACOS dalam forum ini menjadi penegasan bahwa sekolah bukan hanya ruang akademik, melainkan pusat strategis pembentukan pemimpin masa depan.</p>
                                </div>
                            </div>
                        </div>

                        <div class="px-7 pb-7 sm:px-8 sm:pb-8 pt-2 flex items-center justify-between border-t border-slate-100 mt-2">
                            <button type="button" onclick="openArticleReader('grid-article-3')" class="font-heading font-extrabold text-xs uppercase tracking-wider text-jacos-blue hover:text-jacos-indigo flex items-center gap-1.5 py-2 transition-colors">
                                <span>Read More &raquo;</span>
                            </button>
                            <a data-article-url href="https://jacos.sch.id/dari-panggung-global-ke-rumah-bangsa-kh-didi-supandi-tegaskan-kepemimpinan-berakar-pada-nilai-indonesia/" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-jacos-gold text-jacos-indigo flex items-center justify-center transition-colors" title="Open Official Article Link">
                                <i class="ph-bold ph-arrow-up-right"></i>
                            </a>
                        </div>
                    </article>

                    <!-- ARTICLE CARD 04 -->
                    <article id="grid-article-4" data-category="summit" class="news-card-item reveal-on-scroll reveal-delay-100 bg-white rounded-[2rem] shadow-editorial border border-slate-100 hover:border-jacos-blue/50 overflow-hidden flex flex-col justify-between group transition-all duration-500 hover:-translate-y-2">
                        <div>
                            <div class="relative h-60 overflow-hidden bg-slate-900">
                                <img data-article-image src="https://jacos.sch.id/wp-content/uploads/2026/02/8-1024x576.png" 
                                     alt="Jakarta Education Summit 2026" 
                                     class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-110"
                                     onerror="this.src='https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=900&q=80'">
                                <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo/85 via-transparent to-black/20"></div>
                                <div class="absolute top-4 left-4">
                                    <span data-article-badge class="px-3.5 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[11px] uppercase tracking-wider shadow">
                                        Academic Conference
                                    </span>
                                </div>
                                <div class="absolute bottom-3.5 left-5 flex items-center gap-2 text-white text-xs font-heading font-semibold">
                                    <i class="ph-fill ph-calendar-blank text-jacos-gold"></i>
                                    <time data-article-date datetime="2026-02-17">February 17, 2026</time>
                                </div>
                            </div>

                            <div class="p-7 sm:p-8">
                                <h3 data-article-title class="font-heading font-extrabold text-xl text-jacos-indigo leading-snug group-hover:text-jacos-blue transition-colors line-clamp-3">
                                    Jakarta Education Summit 2026
                                </h3>
                                <p data-article-excerpt class="font-body text-slate-600 text-sm leading-relaxed mt-3.5 line-clamp-3">
                                    Kolaborasi strategis antara IWK SPPB Universitas Indonesia dan Jakarta Cosmopolite Islamic School (JACOS) dalam merumuskan arah pendidikan nasional yang berkelanjutan.
                                </p>
                                <div data-article-body class="hidden">
                                    <p><strong>JAKARTA –</strong> Komitmen untuk memperkuat posisi Indonesia sebagai pusat ilmu pengetahuan, pendidikan karakter dan sains global ditegaskan dalam Jakarta Education Summit 2026 yang diselenggarakan pada 15 Februari 2026 di Kampus Universitas Indonesia (UI) Salemba.</p>
                                    <p>Forum ini merupakan kolaborasi strategis antara Ikatan Wanita Keluarga Sekolah Pascasarjana Pembangunan Berkelanjutan Universitas Indonesia (IWK SPPB UI) dan Jakarta Cosmopolite Islamic School (JACOS). Kolaborasi lintas institusi ini menjadi simbol sinergi antara perguruan tinggi dan lembaga pendidikan dasar dalam merumuskan arah pendidikan nasional yang berkelanjutan.</p>
                                    <p>Sebagai platform dialog akademik, konferensi ini menekankan urgensi integrasi antara pendidikan karakter dan kemajuan sains dalam menghadapi dinamika global serta percepatan transformasi digital.</p>
                                    <p>Selain membahas pembangunan berkelanjutan dan transformasi pendidikan di era digital, forum ini memperkuat gagasan bahwa kolaborasi antara IWK SPPB UI dan JACOS merupakan bukti nyata dalam membangun sistem pendidikan nasional yang unggul dan bermartabat.</p>
                                </div>
                            </div>
                        </div>

                        <div class="px-7 pb-7 sm:px-8 sm:pb-8 pt-2 flex items-center justify-between border-t border-slate-100 mt-2">
                            <button type="button" onclick="openArticleReader('grid-article-4')" class="font-heading font-extrabold text-xs uppercase tracking-wider text-jacos-blue hover:text-jacos-indigo flex items-center gap-1.5 py-2 transition-colors">
                                <span>Read More &raquo;</span>
                            </button>
                            <a data-article-url href="https://jacos.sch.id/jakarta-education-summit-2026/" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-jacos-gold text-jacos-indigo flex items-center justify-center transition-colors" title="Open Official Article Link">
                                <i class="ph-bold ph-arrow-up-right"></i>
                            </a>
                        </div>
                    </article>

                    <!-- ARTICLE CARD 05 -->
                    <article id="grid-article-5" data-category="leadership" class="news-card-item reveal-on-scroll reveal-delay-200 bg-white rounded-[2rem] shadow-editorial border border-slate-100 hover:border-jacos-blue/50 overflow-hidden flex flex-col justify-between group transition-all duration-500 hover:-translate-y-2">
                        <div>
                            <div class="relative h-60 overflow-hidden bg-slate-900">
                                <img data-article-image src="https://jacos.sch.id/wp-content/uploads/2026/02/jakarta-summit.jpg" 
                                     alt="Jakarta Leadership Summit & Innovation 2026" 
                                     class="w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-110"
                                     onerror="this.src='https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=900&q=80'">
                                <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo/85 via-transparent to-black/20"></div>
                                <div class="absolute top-4 left-4">
                                    <span data-article-badge class="px-3.5 py-1 rounded-full bg-jacos-indigo text-jacos-gold border border-jacos-gold/40 font-heading font-extrabold text-[11px] uppercase tracking-wider shadow">
                                        Summit &amp; Innovation
                                    </span>
                                </div>
                                <div class="absolute bottom-3.5 left-5 flex items-center gap-2 text-white text-xs font-heading font-semibold">
                                    <i class="ph-fill ph-calendar-blank text-jacos-gold"></i>
                                    <time data-article-date datetime="2026-02-16">February 16, 2026</time>
                                </div>
                            </div>

                            <div class="p-7 sm:p-8">
                                <h3 data-article-title class="font-heading font-extrabold text-xl text-jacos-indigo leading-snug group-hover:text-jacos-blue transition-colors line-clamp-3">
                                    Jakarta Leadership Summit &amp; Innovation 2026
                                </h3>
                                <p data-article-excerpt class="font-body text-slate-600 text-sm leading-relaxed mt-3.5 line-clamp-3">
                                    Proud to see JACOS represented by our founder, Assoc. Prof. Dr. K.H. Didi Supandi, Lc., M.A. at the Jakarta Leadership &amp; Innovation Summit 2026, hosted by IWK SPPB Universitas Indonesia.
                                </p>
                                <div data-article-body class="hidden">
                                    <p>Proud to see JACOS represented by our founder, <strong>Assoc. Prof. Dr. K.H. Didi Supandi, Lc., M.A.</strong> at the <strong>Jakarta Leadership &amp; Innovation Summit 2026</strong>, hosted by IWK SPPB Universitas Indonesia at the IASTH Building, UI Salemba Campus.</p>
                                    <p>Together with national figures across leadership, public policy, and academic innovation, JACOS continues to champion a holistic educational ecosystem rooted in noble Islamic character (Akhlaqul Karimah), national identity, and global scientific excellence.</p>
                                    <div class="grid grid-cols-2 gap-3 mt-4">
                                        <img src="https://jacos.sch.id/wp-content/uploads/2026/02/Screenshot_2026-02-15_11-16-59-1024x576.jpg" alt="Summit Documentation 1" class="rounded-xl w-full h-36 object-cover" onerror="this.style.display='none'">
                                        <img src="https://jacos.sch.id/wp-content/uploads/2026/02/Screenshot_2026-02-15_10-56-40-1024x576.jpg" alt="Summit Documentation 2" class="rounded-xl w-full h-36 object-cover" onerror="this.style.display='none'">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="px-7 pb-7 sm:px-8 sm:pb-8 pt-2 flex items-center justify-between border-t border-slate-100 mt-2">
                            <button type="button" onclick="openArticleReader('grid-article-5')" class="font-heading font-extrabold text-xs uppercase tracking-wider text-jacos-blue hover:text-jacos-indigo flex items-center gap-1.5 py-2 transition-colors">
                                <span>Read More &raquo;</span>
                            </button>
                            <a data-article-url href="https://jacos.sch.id/jakarta-leadership-summit-innovation-2026/" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-jacos-gold text-jacos-indigo flex items-center justify-center transition-colors" title="Open Official Article Link">
                                <i class="ph-bold ph-arrow-up-right"></i>
                            </a>
                        </div>
                    </article>
                @endif

                <!-- ==============================================================
                     CARD 06: OFFICIAL INSTAGRAM & MEDIA FEED CARD (@jacos.school)
                     ============================================================== -->
                <article class="reveal-on-scroll reveal-delay-300 bg-gradient-to-br from-jacos-blue via-jacos-indigo to-[#1E205E] text-white rounded-[2rem] shadow-editorial border-2 border-jacos-gold/70 p-8 flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute -right-12 -bottom-12 w-56 h-56 rounded-full bg-white/5 blur-2xl pointer-events-none"></div>

                    <div>
                        <div class="flex items-center justify-between">
                            <span class="px-3.5 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[11px] uppercase tracking-wider">
                                Daily Campus Updates
                            </span>
                            <i class="ph-fill ph-instagram-logo text-2xl text-jacos-gold"></i>
                        </div>

                        <h3 class="font-heading font-extrabold text-2xl text-white mt-6 leading-snug">
                            Follow Daily Stories &amp; Reels at JACOS
                        </h3>

                        <p class="font-body text-white/85 text-sm leading-relaxed mt-3.5">
                            Stay connected with our daily classroom activities, <em>JACOS Green Project (Harvest Day With Little Gardeners)</em>, <em>Hari Batik Nasional</em>, and <em>Trial Class &amp; School Tour</em> highlights on our official social channels.
                        </p>

                        <ul class="space-y-2.5 mt-6 pt-5 border-t border-white/15 text-xs sm:text-sm text-white/90">
                            <li class="flex items-center gap-2.5">
                                <i class="ph-fill ph-check-circle text-jacos-gold text-base"></i>
                                <span>Instagram: <strong>@jacos.school</strong></span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <i class="ph-fill ph-check-circle text-jacos-gold text-base"></i>
                                <span>TikTok &amp; YouTube: <strong>@jacos_id</strong></span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <i class="ph-fill ph-check-circle text-jacos-gold text-base"></i>
                                <span>Official Portal: <strong>jacos.sch.id</strong></span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-8 pt-4 border-t border-white/15">
                        <a href="https://instagram.com/jacos.school" target="_blank" rel="noopener noreferrer" class="w-full py-3.5 px-5 rounded-xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2 shadow-lg">
                            <span>Visit @jacos.school</span>
                            <i class="ph-bold ph-arrow-up-right text-sm"></i>
                        </a>
                    </div>
                </article>

            </div>

            <!-- Empty Search State Message -->
            <div id="news-empty-state" class="hidden text-center py-16 bg-white rounded-3xl border border-slate-100 mt-8">
                <i class="ph-duotone ph-newspaper-clipping text-5xl text-jacos-blue mb-3 inline-block"></i>
                <h3 class="font-heading font-extrabold text-xl text-jacos-indigo">No Matching Articles Found</h3>
                <p class="text-slate-500 text-sm mt-1">Try resetting the search keyword or selecting "All News".</p>
            </div>

        </div>
    </section>


    <!-- ==========================================================================
         SECTION 5: FULL ARTICLE READER MODAL (READS DIRECTLY FROM HTML CARDS)
         ========================================================================== -->
    <div id="article-reader-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-jacos-indigo/80 backdrop-blur-sm p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl max-w-3xl w-full max-h-[90vh] flex flex-col overflow-hidden shadow-2xl border-2 border-jacos-gold my-auto">
            
            <!-- Modal Image & Header -->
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

            <!-- Modal Scrollable Article Body -->
            <div id="reader-modal-body" class="p-6 sm:p-9 overflow-y-auto space-y-4 text-slate-700 text-sm sm:text-base leading-relaxed">
            </div>

            <!-- Modal Footer Bar -->
            <div class="px-6 py-4 sm:px-9 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4 shrink-0">
                <a id="reader-modal-url" href="#" target="_blank" rel="noopener noreferrer" class="text-xs font-heading font-bold text-jacos-blue hover:text-jacos-indigo uppercase tracking-wider flex items-center gap-1.5">
                    <span>View on jacos.sch.id</span>
                    <i class="ph-bold ph-arrow-square-out text-sm"></i>
                </a>
                <button type="button" onclick="closeArticleReader()" class="px-5 py-2.5 rounded-xl bg-jacos-indigo hover:bg-jacos-blue text-white font-heading font-extrabold text-xs uppercase tracking-wider transition-colors">
                    Close Article
                </button>
            </div>

        </div>
    </div>


    <!-- ==========================================================================
         SECTION 6: OFFICIAL FOOTER (JACOS 2026 BRAND GUIDELINE COMPLIANT)
         ========================================================================== -->
    <footer id="footer-contact" class="bg-[#1E205E] text-white pt-20 pb-12 border-t-4 border-jacos-gold">
        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16">
            
            <!-- 6.1 Top CTA Strip Inside Footer -->
            <div class="reveal-on-scroll rounded-3xl bg-jacos-blue p-8 sm:p-10 mb-16 shadow-xl flex flex-col lg:flex-row items-center justify-between gap-6 border border-jacos-blueLight1">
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
        // 2. CATEGORY & LIVE KEYWORD FILTER FOR NEWS CARDS
        // ----------------------------------------------------------------------
        let currentNewsCategory = 'all';

        function setNewsCategory(category, btnEl) {
            currentNewsCategory = category;
            document.querySelectorAll('.news-filter-btn').forEach(btn => btn.classList.remove('active'));
            if (btnEl) btnEl.classList.add('active');
            filterNewsArticles();
        }

        function filterNewsArticles() {
            const query = (document.getElementById('news-search-input')?.value || '').toLowerCase().trim();
            const cards = document.querySelectorAll('.news-card-item');
            let visibleCount = 0;

            cards.forEach(card => {
                const cardCat = card.getAttribute('data-category') || '';
                const title = (card.querySelector('[data-article-title]')?.textContent || '').toLowerCase();
                const excerpt = (card.querySelector('[data-article-excerpt]')?.textContent || '').toLowerCase();

                const matchesCategory = (currentNewsCategory === 'all') || (cardCat === currentNewsCategory);
                const matchesSearch = !query || title.includes(query) || excerpt.includes(query);

                if (matchesCategory && matchesSearch) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            const emptyState = document.getElementById('news-empty-state');
            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }
        }

        // ----------------------------------------------------------------------
        // 3. DYNAMIC ARTICLE READER MODAL (READS DIRECTLY FROM HTML ELEMENTS)
        // ----------------------------------------------------------------------
        function openArticleReader(articleId) {
            const articleEl = document.getElementById(articleId);
            if (!articleEl) return;

            const imgSrc = articleEl.querySelector('[data-article-image]')?.getAttribute('src') || '';
            const badgeText = articleEl.querySelector('[data-article-badge]')?.textContent.trim() || 'News & Articles';
            const dateText = articleEl.querySelector('[data-article-date]')?.textContent.trim() || '';
            const titleText = articleEl.querySelector('[data-article-title]')?.textContent.trim() || '';
            const bodyHtml = articleEl.querySelector('[data-article-body]')?.innerHTML || '';
            const origUrl = articleEl.querySelector('[data-article-url]')?.getAttribute('href') || 'https://jacos.sch.id/news/';

            document.getElementById('reader-modal-image').src = imgSrc;
            document.getElementById('reader-modal-badge').textContent = badgeText;
            document.getElementById('reader-modal-date').textContent = dateText;
            document.getElementById('reader-modal-title').textContent = titleText;
            document.getElementById('reader-modal-body').innerHTML = bodyHtml;
            document.getElementById('reader-modal-url').href = origUrl;

            const modal = document.getElementById('article-reader-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeArticleReader() {
            const modal = document.getElementById('article-reader-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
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
</body>
</html>