<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career & Opportunities | Jakarta Cosmopolite Islamic School (JACOS)</title>
    <meta name="description" content="Join our visionary team of educators and professionals at Jakarta Cosmopolite Islamic School (JACOS). We're hiring Primary Teacher and accepting Talent Pool applications.">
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

    <!-- ==========================================================================
         SECTION 1: NAVBAR (TRANSPARENT AT TOP -> SOLID WHITE ON SCROLL DOWN)
         ========================================================================== -->
    <header id="main-navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-gradient-to-b from-black/80 via-black/40 to-transparent py-4 lg:py-5">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 flex items-center justify-between">
            
            <!-- 1.1 Left: Official JACOS Shield Logogram + 3-Line Logotype -->
            <a href="Homepage" class="logo-safe-zone flex items-center gap-3.5 group focus:outline-none" aria-label="Jakarta Cosmopolite Islamic School Home">
                <img src="Asset/LOGO-JACOS.png" alt="" class="w-16 h-16 object-contain transition-transform duration-300 group-hover:scale-105">

                <div id="navbar-logo-text" class="flex flex-col justify-center leading-[1.12] tracking-wide font-heading font-extrabold text-white transition-colors duration-300 text-xs sm:text-sm md:text-[15px]">
                    <span>JAKARTA</span>
                    <span>COSMOPOLITE</span>
                    <span>ISLAMIC SCHOOL</span>
                </div>
            </a>

            <!-- 1.2 Center: Main Navigation Menu (Career is Active on this Page) -->
            <nav class="hidden lg:flex items-center space-x-8 xl:space-x-10" aria-label="Primary Navigation">
                <a href="Homepage" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Home
                </a>
                <a href="Programs" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Programs
                </a>
                <a href="News" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    News
                </a>
                <a href="Career" class="nav-item nav-link-underlined active-nav text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Career
                </a>
                <a href="Admission" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Admission
                </a>
            </nav>

            <!-- 1.3 Right: Contact Us Link & Mobile Menu Button -->
            <div class="flex items-center space-x-5">
                <a href="https://wa.me/6282140000477"" class="nav-item nav-link-underlined hidden sm:inline-block text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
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
                <a href="Homepage" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Home</a>
                <a href="Programs" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Programs</a>
                <a href="News" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">News</a>
                <a href="Career" class="mobile-nav-link py-2 border-b border-slate-100 text-jacos-blue">Career</a>
                <a href="Admission" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Admission</a>
                <a href="#footer-contact" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Contact Us</a>
            </div>
        </div>
    </header>


    <!-- ==========================================================================
         SECTION 2: CAREER HERO BANNER (NOTTINGHAM HIGH SCHOOL INNER PAGE STYLE)
         ========================================================================== -->
    <section id="career-hero" class="relative w-full h-[60vh] min-h-[650px] max-h-[620px] flex flex-col justify-between overflow-hidden bg-slate-900">
        
        <!-- 2.1 Background Image & Editorial Gradient -->
        <div class="absolute inset-0 z-0">
            <img src="Asset/Career Background.png" 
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

        <!-- 2.3 Bottom Quick Section Anchors -->
        <div class="relative z-10 w-full pb-8 pt-6 bg-gradient-to-t from-black/85 via-black/40 to-transparent">
            <div class="max-w-7xl mx-auto px-6 flex flex-wrap items-center justify-center gap-8 sm:gap-16">
                <a href="#current-openings" class="hero-bottom-link text-white hover:text-jacos-gold font-heading font-semibold text-sm sm:text-base tracking-wide transition-colors flex items-center gap-2 group">
                    <span>Current Job Openings (1)</span>
                    <i class="ph-bold ph-arrow-down-right text-sm text-jacos-gold group-hover:translate-x-0.5 group-hover:translate-y-0.5 transition-transform"></i>
                </a>
                <a href="#why-work-at-jacos" class="hero-bottom-link text-white hover:text-jacos-gold font-heading font-semibold text-sm sm:text-base tracking-wide transition-colors flex items-center gap-2 group">
                    <span>Why Join JACOS?</span>
                    <i class="ph-bold ph-arrow-down-right text-sm text-jacos-gold group-hover:translate-x-0.5 group-hover:translate-y-0.5 transition-transform"></i>
                </a>
                <a href="#talent-pool-section" class="hero-bottom-link text-white hover:text-jacos-gold font-heading font-semibold text-sm sm:text-base tracking-wide transition-colors flex items-center gap-2 group">
                    <span>Talent Pool &amp; CV Drop</span>
                    <i class="ph-bold ph-arrow-down-right text-sm text-jacos-gold group-hover:translate-x-0.5 group-hover:translate-y-0.5 transition-transform"></i>
                </a>
            </div>
        </div>

    </section>


    <!-- ==========================================================================
         SECTION 3: CURRENT JOB OPENINGS (FEATURING "WE'RE HIRING PRIMARY TEACHER!")
         - Displays active job opening card for Primary School
         - Automatically toggles Empty State if a department with 0 openings is selected
         - Ready for Laravel Blade @forelse($vacancies as $job) ... @empty ... @endforelse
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

            <!-- 3.2 Department Filter Bar (All Departments & Primary School show 1 Active Opening) -->
            <div class="reveal-on-scroll reveal-delay-100 flex flex-wrap items-center justify-center gap-2.5 sm:gap-3 mb-12">
                <button type="button" onclick="selectDepartmentFilter(this, 'all', 'All Departments')" class="dept-filter-btn active px-5 py-2.5 rounded-xl border border-slate-200 font-heading font-bold text-xs uppercase tracking-wider transition-all flex items-center gap-2">
                    <span>All Departments</span>
                    <span class="px-2 py-0.5 rounded-full bg-jacos-gold text-jacos-indigo font-extrabold text-[10px]">1</span>
                </button>
                <button type="button" onclick="selectDepartmentFilter(this, 'preschool', 'Preschool & Kindergarten')" class="dept-filter-btn px-5 py-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 font-heading font-bold text-xs uppercase tracking-wider text-slate-700 transition-all flex items-center gap-2">
                    <span>Preschool &amp; Kindergarten</span>
                    <span class="px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 text-[10px]">0</span>
                </button>
                <button type="button" onclick="selectDepartmentFilter(this, 'primary', 'Primary School')" class="dept-filter-btn px-5 py-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 font-heading font-bold text-xs uppercase tracking-wider text-slate-700 transition-all flex items-center gap-2">
                    <span>Primary School</span>
                    <span class="px-2 py-0.5 rounded-full bg-emerald-500 text-white font-extrabold text-[10px]">1</span>
                </button>
                <button type="button" onclick="selectDepartmentFilter(this, 'islamic', 'Islamic & Qur\'anic Studies')" class="dept-filter-btn px-5 py-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 font-heading font-bold text-xs uppercase tracking-wider text-slate-700 transition-all flex items-center gap-2">
                    <span>Islamic &amp; Qur'anic Studies</span>
                    <span class="px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 text-[10px]">0</span>
                </button>
                <button type="button" onclick="selectDepartmentFilter(this, 'admin', 'Administration & Support')" class="dept-filter-btn px-5 py-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 font-heading font-bold text-xs uppercase tracking-wider text-slate-700 transition-all flex items-center gap-2">
                    <span>Administration &amp; Support</span>
                    <span class="px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 text-[10px]">0</span>
                </button>
            </div>

            <!-- ==============================================================
                 3.3 ACTIVE JOB VACANCY CARD: WE'RE HIRING PRIMARY TEACHER!
                 - Semua teks lowongan berada langsung di dalam HTML di bawah ini
                 ============================================================== -->
            <div id="active-vacancies-list" class="space-y-8 max-w-5xl mx-auto">
                
                <article id="job-primary-teacher" data-dept="primary" class="vacancy-card-item reveal-on-scroll reveal-delay-200 rounded-[2.25rem] bg-white border-2 border-jacos-blue/30 hover:border-jacos-blue shadow-editorial overflow-hidden transition-all duration-500">
                    
                    <!-- Top Banner Strip Inside Job Card -->
                    <div class="bg-gradient-to-r from-jacos-indigo via-jacos-indigo to-jacos-blue px-7 py-6 sm:px-10 sm:py-8 text-white flex flex-col lg:flex-row lg:items-center justify-between gap-6 border-b-4 border-jacos-gold">
                        <div>
                            <div class="flex flex-wrap items-center gap-2.5 mb-3">
                                <span class="px-3.5 py-1 rounded-full bg-emerald-500 text-white font-heading font-extrabold text-[11px] uppercase tracking-wider flex items-center gap-1.5 shadow">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-ping"></span>
                                    <span>Open Vacancy</span>
                                </span>
                                <span class="px-3.5 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[11px] uppercase tracking-wider">
                                    Primary School Department
                                </span>
                                <span class="px-3.5 py-1 rounded-full bg-white/15 text-white font-heading font-semibold text-[11px] uppercase tracking-wider">
                                    Duren Sawit, East Jakarta
                                </span>
                            </div>

                            <h3 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-white leading-tight">
                                We’re Hiring <span class="text-jacos-gold">Primary Teacher!</span>
                            </h3>
                            <p class="font-body text-white/90 text-sm sm:text-base mt-2 max-w-2xl leading-relaxed">
                                Jakarta Cosmopolite Islamic School (JACOS) is looking for passionate and dedicated educators to join our growing team.
                            </p>
                        </div>

                        <!-- Quick Apply CTA in Header -->
                        <div class="shrink-0 flex flex-wrap gap-3">
                            <a href="mailto:career@jacos.sch.id?subject=Application%20for%20Primary%20Teacher%20-%20%5BYour%20Full%20Name%5D" 
                               class="px-6 py-3.5 rounded-xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider shadow-gold-glow transition-all flex items-center gap-2">
                                <i class="ph-bold ph-paper-plane-tilt text-base"></i>
                                <span>Apply Now via Email</span>
                            </a>
                        </div>
                    </div>

                    <!-- Main Body of Job Card: Qualifications & How to Apply -->
                    <div class="p-7 sm:p-10 lg:p-12 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                        
                        <!-- Left Column: Qualifications & Requirements (7 cols) -->
                        <div class="lg:col-span-7 space-y-5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-jacos-blue/10 text-jacos-blue flex items-center justify-center shrink-0">
                                    <i class="ph-fill ph-student text-2xl"></i>
                                </div>
                                <div>
                                    <span class="block text-[11px] font-heading font-bold uppercase tracking-widest text-jacos-blue">Candidate Profile</span>
                                    <h4 class="font-heading font-extrabold text-xl text-jacos-indigo">
                                        Qualifications &amp; Requirements:
                                    </h4>
                                </div>
                            </div>

                            <ul class="space-y-3.5 pt-2 text-sm sm:text-[15px] text-slate-700 leading-relaxed">
                                <li class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                                    <i class="ph-fill ph-check-circle text-jacos-blue text-xl shrink-0 mt-0.5"></i>
                                    <span>Bachelor’s degree in <strong>Primary Education (PGSD)</strong>.</span>
                                </li>
                                <li class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                                    <i class="ph-fill ph-check-circle text-jacos-blue text-xl shrink-0 mt-0.5"></i>
                                    <span>Minimum <strong>GPA of 3.25</strong>.</span>
                                </li>
                                <li class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                                    <i class="ph-fill ph-check-circle text-jacos-blue text-xl shrink-0 mt-0.5"></i>
                                    <span>At least <strong>2 years</strong> of teaching experience.</span>
                                </li>
                                <li class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                                    <i class="ph-fill ph-check-circle text-jacos-blue text-xl shrink-0 mt-0.5"></i>
                                    <span>English proficiency certificate (minimum <strong>TOEFL 500</strong> or <strong>TOEIC 750</strong>).</span>
                                </li>
                                <li class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                                    <i class="ph-fill ph-check-circle text-jacos-blue text-xl shrink-0 mt-0.5"></i>
                                    <span><strong>Teaching portfolio</strong>.</span>
                                </li>
                                <li class="flex items-start gap-3 p-3.5 rounded-2xl bg-jacos-blue/5 border border-jacos-blue/20">
                                    <i class="ph-fill ph-video-camera text-jacos-indigo text-xl shrink-0 mt-0.5"></i>
                                    <span>A <strong>short teaching demonstration video</strong> (approximately 5 minutes), conducted entirely in English, showcasing your teaching skills and instructional delivery.</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Right Column: How to Apply Box (5 cols) -->
                        <div class="lg:col-span-5 bg-gradient-to-b from-slate-50 to-jacos-blue/5 rounded-3xl p-6 sm:p-8 border-2 border-jacos-blue/20 flex flex-col justify-between space-y-6">
                            <div class="space-y-4">
                                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-jacos-indigo text-jacos-gold font-heading font-extrabold text-[11px] uppercase tracking-wider">
                                    <i class="ph-fill ph-envelope-open"></i>
                                    <span>Application Submission</span>
                                </div>

                                <h4 class="font-heading font-extrabold text-xl sm:text-2xl text-jacos-indigo">
                                    How to Apply:
                                </h4>

                                <p class="font-body text-slate-600 text-sm sm:text-[15px] leading-relaxed">
                                    Send your <strong>CV</strong>, <strong>supporting documents</strong>, <strong>teaching portfolio</strong>, and <strong>teaching demonstration video</strong> to:
                                </p>

                                <!-- Official Career Email Highlight Box -->
                                <div class="p-4 rounded-2xl bg-white border-2 border-jacos-blue/30 shadow-sm flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 overflow-hidden">
                                        <div class="w-10 h-10 rounded-xl bg-jacos-gold text-jacos-indigo flex items-center justify-center shrink-0">
                                            <i class="ph-bold ph-at text-xl"></i>
                                        </div>
                                        <div class="truncate">
                                            <span class="block text-[10px] font-heading font-bold uppercase tracking-widest text-slate-400">Official Recruitment Email</span>
                                            <a href="mailto:career@jacos.sch.id?subject=Application%20for%20Primary%20Teacher%20-%20%5BYour%20Full%20Name%5D" class="font-heading font-extrabold text-sm sm:text-base text-jacos-blue hover:text-jacos-indigo underline truncate block">
                                                career@jacos.sch.id
                                            </a>
                                        </div>
                                    </div>
                                    <button type="button" onclick="copyCareerEmail()" id="copy-email-btn" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-jacos-indigo hover:text-white text-slate-700 font-heading font-bold text-[11px] uppercase tracking-wider transition-colors shrink-0" title="Copy Email Address">
                                        Copy
                                    </button>
                                </div>

                                <!-- Application Checklist Reminder -->
                                <div class="p-4 rounded-2xl bg-amber-50/90 border border-amber-200 text-xs text-slate-700 space-y-1.5">
                                    <p class="font-heading font-extrabold text-jacos-indigo uppercase tracking-wider flex items-center gap-1.5">
                                        <i class="ph-fill ph-check-square-offset text-amber-600 text-base"></i>
                                        <span>Document Checklist Before Sending:</span>
                                    </p>
                                    <p class="text-slate-600 leading-relaxed">
                                        1. Updated CV &amp; S1 PGSD Transcript (GPA &ge; 3.25)<br>
                                        2. TOEFL ITP (&ge; 500) or TOEIC (&ge; 750) Certificate<br>
                                        3. Teaching Portfolio<br>
                                        4. 5-Minute English Teaching Demo Video (File/Link)
                                    </p>
                                </div>
                            </div>

                            <!-- Closing Callout & Action Buttons -->
                            <div class="pt-4 border-t border-slate-200/80 space-y-4">
                                <p class="font-heading font-bold text-xs sm:text-sm text-jacos-indigo italic text-center">
                                    "Join the JACOS family and be part of an inspiring learning journey!"
                                </p>

                                <a href="mailto:career@jacos.sch.id?subject=Application%20for%20Primary%20Teacher%20-%20%5BYour%20Full%20Name%5D&body=Assalamu'alaikum%20HR%20%26%20Recruitment%20Team%20JACOS%2C%0A%0APlease%20find%20attached%20my%20application%20for%20the%20Primary%20Teacher%20position%3A%0A1.%20Curriculum%20Vitae%20(CV)%0A2.%20Supporting%20Documents%20(PGSD%20Degree%2C%20Transcript%2C%20TOEFL%2FTOEIC)%0A3.%20Teaching%20Portfolio%0A4.%205-Minute%20English%20Teaching%20Demonstration%20Video%20Link%3A%20%5BInsert%20Link%5D%0A%0AThank%20you%20for%20your%20time%20and%20consideration." 
                                   class="w-full py-4 px-6 rounded-xl bg-jacos-indigo hover:bg-jacos-blue text-white font-heading font-extrabold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2 shadow-lg">
                                    <i class="ph-bold ph-envelope-simple text-jacos-gold text-base"></i>
                                    <span>Send Application to career@jacos.sch.id</span>
                                </a>
                            </div>
                        </div>

                    </div>

                </article>

            </div>

            <!-- ==============================================================
                 3.4 EMPTY VACANCY STATE CARD (SHOWN WHEN FILTERING 0-OPENING DEPTS)
                 - Automatically appears when clicking Preschool, Islamic Studies, or Admin
                 ============================================================== -->
            <div id="empty-vacancy-card" class="hidden rounded-[2.25rem] bg-gradient-to-b from-slate-50 to-white border-2 border-dashed border-jacos-blueLight2/70 p-8 sm:p-14 lg:p-16 text-center shadow-editorial max-w-4xl mx-auto relative overflow-hidden">
                
                <!-- Top Right Status Pill -->
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-100/90 border border-amber-300 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider mb-6">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span id="empty-state-dept-label">Status: 0 Active Vacancies in This Department</span>
                </div>

                <!-- Center Illustration Icon -->
                <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-jacos-indigo to-jacos-blue text-jacos-gold flex items-center justify-center mx-auto shadow-lg border-4 border-white mb-6">
                    <i class="ph-duotone ph-briefcase text-5xl"></i>
                </div>

                <!-- Main Empty State Heading -->
                <h3 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-jacos-indigo leading-snug">
                    No Open Vacancies in This Department
                </h3>
                <p class="font-heading font-bold text-sm sm:text-base text-jacos-blue mt-1.5">
                    (Saat Ini Belum Ada Lowongan pada Departemen Ini)
                </p>

                <!-- Detailed Explanation -->
                <p class="font-body text-slate-600 text-sm sm:text-base leading-relaxed max-w-2xl mx-auto mt-5">
                    Currently, our active recruitment is focused on <strong>Primary Teacher (Primary School Department)</strong>. However, we warmly welcome passionate educators and staff from other departments to submit their CV to our <strong>Talent Pool</strong> below or view all active openings.
                </p>

                <!-- Action Buttons Inside Empty State -->
                <div class="mt-9 pt-8 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-center gap-4">
                    <button type="button" onclick="resetToAllDepartments()" class="w-full sm:w-auto px-7 py-4 rounded-xl bg-jacos-blue hover:bg-jacos-indigo text-white font-heading font-extrabold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2.5 shadow-lg">
                        <i class="ph-bold ph-briefcase text-jacos-gold text-base"></i>
                        <span>View Primary Teacher Vacancy (1)</span>
                    </button>
                    <a href="#talent-pool-section" class="w-full sm:w-auto px-7 py-4 rounded-xl bg-white hover:bg-slate-50 text-jacos-indigo border border-slate-200 font-heading font-bold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2">
                        <i class="ph-bold ph-paper-plane-tilt text-jacos-blue text-base"></i>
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
                    <img src="Asset/LOGO-JACOS.png" alt="" class="w-16 h-16 object-contain transition-transform duration-300 group-hover:scale-105">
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
         - Allows candidates for other roles or Primary Teacher to submit details
         - Ready to connect to a Laravel Controller (`CareerApplicationController@store`)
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
                            Applying for <strong>Primary Teacher</strong> or registering interest for future roles? Send your complete application package directly to <strong>career@jacos.sch.id</strong> or leave your profile below.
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
                                        <option value="Primary Teacher (Open Vacancy)">Primary Teacher (Open Vacancy - PGSD)</option>
                                        <option value="Preschool & Kindergarten Teacher">Preschool &amp; Kindergarten Teacher (Talent Pool)</option>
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
                        Looking for Student Admissions Instead?
                    </h3>
                    <p class="text-white/90 text-sm sm:text-base mt-1">
                        Schedule a Private School Tour or Free Trial Class for Preschool, Kindergarten, or Primary School.
                    </p>
                </div>
                <div class="flex flex-wrap gap-4 shrink-0">
                    <a href="Admission" class="px-6 py-3.5 rounded-xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-sm uppercase tracking-wider shadow-lg transition-all flex items-center gap-2">
                        <span>Go to Admissions</span>
                        <i class="ph-bold ph-arrow-right"></i>
                    </a>
                    <a href="Homepage" class="px-6 py-3.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-heading font-bold text-sm uppercase tracking-wider transition-all">
                        Back to Homepage
                    </a>
                </div>
            </div>

            <!-- 6.2 Main Footer Columns -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12 pb-14 border-b border-white/15">
                
                <!-- Column 1: Reversed White Logo & Mission (4 cols) -->
                <div class="lg:col-span-4 space-y-5">
                    <a href="Homepage" class="logo-safe-zone inline-flex items-center gap-3.5">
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
                        <li><a href="Homepage" class="hover:text-jacos-gold transition-colors">Home</a></li>
                        <li><a href="Programs" class="hover:text-jacos-gold transition-colors">Programs</a></li>
                        <li><a href="News" class="hover:text-jacos-gold transition-colors">News</a></li>
                        <li><a href="Career" class="text-jacos-gold font-semibold">Career</a></li>
                        <li><a href="Admission" class="hover:text-jacos-gold transition-colors">Admission</a></li>
                    </ul>
                </div>

                <!-- Column 3: Career Quick Links (3 cols) -->
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="font-heading font-bold text-xs uppercase tracking-[0.2em] text-jacos-gold">Career &amp; HRD</h4>
                    <ul class="space-y-2.5 text-sm text-white/80">
                        <li><a href="#current-openings" onclick="resetToAllDepartments()" class="hover:text-jacos-gold transition-colors">Hiring: Primary Teacher (1)</a></li>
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
                            <span>Jl. Swadaya Raya No.2, RT.8/RW.1, Duren Sawit, Kec. Duren Sawit, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13440</span>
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
         1. Navbar Scroll Transition (Transparent at Top -> White on Scroll Down)
         2. Department Filter Interaction (Filters Active Vacancy vs Empty State)
         3. Copy Official Recruitment Email Helper
         4. Talent Pool Form Submission Preview
         5. Smooth Scroll-Reveal Animation Controller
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
        // 2. DEPARTMENT FILTER INTERACTION (SHOWS PRIMARY TEACHER OR EMPTY STATE)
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
        // 3. COPY RECRUITMENT EMAIL HELPER
        // ----------------------------------------------------------------------
        function copyCareerEmail() {
            navigator.clipboard.writeText('career@jacos.sch.id');
            const btn = document.getElementById('copy-email-btn');
            if (btn) {
                btn.textContent = 'Copied!';
                btn.classList.add('bg-emerald-600', 'text-white');
                setTimeout(() => {
                    btn.textContent = 'Copy';
                    btn.classList.remove('bg-emerald-600', 'text-white');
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
    </script>
</body>
</html>