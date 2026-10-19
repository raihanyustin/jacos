<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jakarta Cosmopolite Islamic School (JACOS) | World Class Islamic School</title>
    <meta name="description" content="Jakarta Cosmopolite Islamic School (JACOS) - Giving Birth to a Globally Competitive Islamic Generation. Preschool, Kindergarten, and Primary School in East Jakarta.">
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
           D. CELEBRATING INDIVIDUALITY (NOTTINGHAM HIGH SCHOOL EXACT LAYOUT)
           ---------------------------------------------------------------------- */
        .nhs-watermark-bg {
            background-color: #F4F5F8;
            background-image: url("data:image/svg+xml,%3Csvg width='84' height='84' viewBox='0 0 84 84' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%230D72B5' stroke-width='1.2' stroke-opacity='0.07'%3E%3Cpath d='M42 14L22 22v20c0 16 20 26 20 28 0-2 20-12 20-28V22L42 14z'/%3E%3Ccircle cx='42' cy='34' r='6'/%3E%3Cpath d='M30 48c8-6 16-6 24 0'/%3E%3C/g%3E%3C/svg%3E");
        }

        .indiv-vertical-tag {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            white-space: nowrap;
        }

        .indiv-carousel-track {
            transition: transform 0.65s cubic-bezier(0.25, 1, 0.35, 1);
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
    </style>
</head>
<body class="selection:bg-jacos-gold selection:text-jacos-indigo">

    <!-- ==========================================================================
         SECTION 1: NAVBAR (TRANSPARENT AT TOP -> SOLID WHITE ON SCROLL DOWN)
         ========================================================================== -->
    <header id="main-navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-gradient-to-b from-black/80 via-black/40 to-transparent py-4 lg:py-5">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 flex items-center justify-between">
            
            <!-- 1.1 Left: Official JACOS Shield Logogram + 3-Line Logotype -->
            <a href="#home" class="logo-safe-zone flex items-center gap-3.5 group focus:outline-none" aria-label="Jakarta Cosmopolite Islamic School Home">
                <!-- Reconstructed Official Vector Shield per Brand Guideline Pages 3-7 -->
                <img src="Asset/LOGO-JACOS.png" alt="" class="w-16 h-16 object-contain transition-transform duration-300 group-hover:scale-105">

                <!-- 3-Line Logotype (Montserrat ExtraBold) -->
                <div id="navbar-logo-text" class="flex flex-col justify-center leading-[1.12] tracking-wide font-heading font-extrabold text-white transition-colors duration-300 text-xs sm:text-sm md:text-[15px]">
                    <span>JAKARTA</span>
                    <span>COSMOPOLITE</span>
                    <span>ISLAMIC SCHOOL</span>
                </div>
            </a>

            <!-- 1.2 Center: Main Navigation Menu (Home, Programs, News, Career, Admission) -->
            <nav class="hidden lg:flex items-center space-x-8 xl:space-x-10" aria-label="Primary Navigation">
                <a href="#home" class="nav-item nav-link-underlined active-nav text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Home
                </a>
                <a href="Programs" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Programs
                </a>
                <a href="News" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    News
                </a>
                <a href="Career" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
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

                <!-- Mobile Drawer Toggle Button -->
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
                <a href="Career" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Career</a>
                <a href="Admission" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Admission</a>
                <a href="Contact" class="mobile-nav-link py-2 text-jacos-blue">Contact Us</a>
            </div>
        </div>
    </header>


    <!-- ==========================================================================
         SECTION 2: FULL-SCREEN HERO SECTION
         - Features Video/Gallery switcher icons in center
         - Bottom quick links: Preschool & Kindergarten | Primary School
         ========================================================================== -->
    <section id="home" class="relative w-full h-screen min-h-[680px] flex flex-col justify-between overflow-hidden bg-slate-900 select-none">
        
        <!-- 2.1 Background Media Layers (Video Mode vs Photo Gallery Mode) -->
        <div class="absolute inset-0 z-0">
            <!-- Layer A: Cinematic Video Showcase Loop (Default) -->
            <div id="hero-video-mode" class="relative w-full h-full transition-opacity duration-700 opacity-100">
                <video autoplay muted loop class="w-full h-full object-cover object-center scale-105">
                    <source src="Asset/NEW JACOS MARS.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                <!-- Top and Bottom Dark Gradients matching Reference Image -->
                <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-jacos-indigo/30 to-black/90"></div>
            </div>
        </div>

        <!-- Top Spacer for Fixed Navbar -->
        <div class="h-24 relative z-10"></div>

        <!-- 2.2 Bottom Pathway Quick Links (Preschool & Kindergarten | Primary School) -->
        <div class="relative z-10 w-full pb-9 pt-12 bg-gradient-to-t from-black/95 via-black/65 to-transparent">
            <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-center gap-8 sm:gap-16">
                <a href="#welcome-jacos" onclick="triggerPathwayFlip('preschool-flip-card', false)" class="hero-bottom-link text-white hover:text-jacos-gold font-heading font-semibold text-base sm:text-lg tracking-wide transition-colors flex items-center gap-2 group">
                    <span>Preschool &amp; Kindergarten</span>
                    <i class="ph-bold ph-arrow-down-right text-sm text-jacos-gold opacity-80 group-hover:translate-x-0.5 group-hover:translate-y-0.5 transition-transform"></i>
                </a>
                <a href="#welcome-jacos" onclick="triggerPathwayFlip('primary-flip-card', false)" class="hero-bottom-link text-white hover:text-jacos-gold font-heading font-semibold text-base sm:text-lg tracking-wide transition-colors flex items-center gap-2 group">
                    <span>Primary School</span>
                    <i class="ph-bold ph-arrow-down-right text-sm text-jacos-gold opacity-80 group-hover:translate-x-0.5 group-hover:translate-y-0.5 transition-transform"></i>
                </a>
            </div>
        </div>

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
            
            <!-- 3.1 Editorial "Welcome to JACOS" Header (Nottingham High School Centered Intro) -->
            <div class="reveal-on-scroll max-w-4xl mx-auto text-center mb-16 lg:mb-20">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-jacos-indigo text-jacos-gold font-heading font-extrabold text-xs uppercase tracking-[0.2em] mb-4">
                    <span class="w-2 h-2 rounded-full bg-jacos-gold"></span>
                    Welcome to JACOS
                </div>

                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-jacos-blue leading-[1.15]">
                    Jakarta Cosmopolite Islamic School
                </h2>

                <!-- Core Tagline Badge -->
                <p class="font-heading font-bold text-xs sm:text-sm uppercase tracking-widest text-jacos-indigoLight1 mt-4">
                    Nurturing Faith &bull; Building Character &bull; Inspiring Joyful Learning
                </p>

                <p class="font-body text-slate-600 text-base sm:text-lg leading-relaxed mt-6">
                    At <strong>Jakarta Cosmopolite Islamic School (JACOS)</strong>, we believe school should be a <em>"second home"</em> a safe, clean, and inspiring place for students to explore, ask questions, and learn to lead with kindness. Here, we develop a generation that is spiritually grounded, intellectually curious, creative, and ready to compete on the global stage.
                </p>
            </div>

            <!-- 3.2 Two Interactive 3D Flip Cards Grid (Left: Preschool & Kindergarten | Right: Primary School) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">

                <!-- ==============================================================
                     LEFT CARD: PRESCHOOL & KINDERGARTEN (3D FLIP ON CLICK)
                     ============================================================== -->
                <div id="preschool-flip-card" class="reveal-on-scroll reveal-delay-100 flip-card-perspective h-[560px] sm:h-[580px] cursor-pointer group" onclick="toggleFlipCard('preschool-flip-card')">
                    <div class="flip-card-inner shadow-editorial">
                        
                        <!-- FRONT OF LEFT CARD (Preschool & Kindergarten Cover) -->
                        <div class="flip-card-front bg-slate-900 border border-slate-200 flex flex-col justify-between">
                            <!-- Background Image -->
                            <img src="https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=1000&q=85" 
                                 alt="JACOS Preschool and Kindergarten" 
                                 class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105"
                                 onerror="this.src='https://placehold.co/800x600/0D72B5/FFFFFF?text=Preschool+%26+Kindergarten'">
                            <!-- Gradient Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo via-jacos-indigo/45 to-black/25"></div>

                            <!-- Top Bar on Front Card -->
                            <div class="relative z-10 p-7 sm:p-9 flex items-center justify-between">
                                <span class="px-4 py-1.5 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider shadow">
                                    Ages 2.5 – 6 Years
                                </span>
                                <span class="px-3.5 py-1.5 rounded-full bg-white/20 backdrop-blur-md text-white font-heading font-bold text-xs flex items-center gap-1.5 border border-white/30 group-hover:bg-jacos-gold group-hover:text-jacos-indigo transition-colors">
                                    <i class="ph-bold ph-arrows-clockwise text-sm"></i>
                                    <span>Learn more</span>
                                </span>
                            </div>

                            <!-- Bottom Content on Front Card -->
                            <div class="relative z-10 p-7 sm:p-9 text-white">
                                <span class="text-xs font-heading font-bold uppercase tracking-[0.2em] text-jacos-gold">
                                    Early Childhood Education
                                </span>
                                <h3 class="font-heading font-extrabold text-3xl sm:text-4xl mt-2 leading-tight">
                                    Preschool &amp; Kindergarten
                                </h3>
                                <p class="text-white/90 text-sm sm:text-base mt-3 leading-relaxed line-clamp-3">
                                    Building a joyful foundation of Islamic faith, noble manners (Adab), sensory discovery, and trilingual readiness in a warm, play based environment.
                                </p>
                                <div class="mt-6 pt-5 border-t border-white/20 flex items-center justify-between">
                                    <span class="font-heading font-bold text-xs uppercase tracking-widest text-jacos-goldLight1">
                                        Preschool (P1–P2) &bull; Kindergarten (K1–K2)
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- BACK OF LEFT CARD (Preschool & Kindergarten Detailed Information) -->
                        <div class="flip-card-back bg-gradient-to-br from-jacos-blue via-jacos-blue to-jacos-indigo text-white p-7 sm:p-10 flex flex-col justify-between border-4 border-jacos-gold">
                            <div>
                                <!-- Top Header Back -->
                                <div class="flex items-center justify-between border-b border-white/20 pb-4">
                                    <div>
                                        <span class="text-xs font-heading font-bold uppercase tracking-widest text-jacos-gold">Program Details</span>
                                        <h3 class="font-heading font-extrabold text-2xl sm:text-3xl mt-0.5">Preschool &amp; Kindergarten</h3>
                                    </div>
                                    <button type="button" class="px-3.5 py-1.5 rounded-full bg-white/15 hover:bg-white/25 text-white font-heading font-bold text-xs flex items-center gap-1.5 transition-colors">
                                        <i class="ph-bold ph-arrow-u-up-left"></i>
                                        <span>Back</span>
                                    </button>
                                </div>

                                <!-- Age Groups Breakdown from JACOS -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 my-5">
                                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-2xl border border-white/15">
                                        <span class="inline-block px-2.5 py-0.5 rounded bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[11px] uppercase">
                                            Preschool (P1 &amp; P2)
                                        </span>
                                        <p class="font-heading font-bold text-sm mt-2">Ages 2.5 – 4 Years</p>
                                        <p class="text-xs text-white/80 mt-1">Mon–Fri (08:00 – 11:00 WIB). Sensory exploration, motor skills &amp; socialization.</p>
                                    </div>
                                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-2xl border border-white/15">
                                        <span class="inline-block px-2.5 py-0.5 rounded bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[11px] uppercase">
                                            Kindergarten (K1 &amp; K2)
                                        </span>
                                        <p class="font-heading font-bold text-sm mt-2">Ages 4 – 6 Years</p>
                                        <p class="text-xs text-white/80 mt-1">Mon–Fri (07:30 – 12:15 WIB). Phonics, numeracy, Tahfiz &amp; primary readiness.</p>
                                    </div>
                                </div>

                                <!-- Key Highlights List -->
                                <h4 class="font-heading font-bold text-xs uppercase tracking-widest text-jacos-gold mb-3">What Your Child Will Experience:</h4>
                                <ul class="space-y-2.5 text-xs sm:text-sm text-white/95">
                                    <li class="flex items-start gap-2.5">
                                        <i class="ph-fill ph-check-circle text-jacos-gold text-lg shrink-0 mt-0.5"></i>
                                        <span><strong>Islamic Habit &amp; Daily Du'a:</strong> Joyful introduction to Juz 30 short Surahs, Prophetic stories, and noble daily etiquette.</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <i class="ph-fill ph-check-circle text-jacos-gold text-lg shrink-0 mt-0.5"></i>
                                        <span><strong>Trilingual Exposure:</strong> Natural daily communication in English, Arabic, and Bahasa Indonesia.</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <i class="ph-fill ph-check-circle text-jacos-gold text-lg shrink-0 mt-0.5"></i>
                                        <span><strong>Play Based &amp; Sensory Spaces:</strong> Smart classrooms, indoor/outdoor playgrounds, and Little Gardeners Green Project.</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- Bottom Action Bar Back -->
                            <div class="pt-4 border-t border-white/20 flex items-center justify-between">
                                <span class="text-xs text-white/80">Duren Sawit Campus, East Jakarta</span>
                                <a href="#footer-contact" onclick="event.stopPropagation();" class="px-5 py-2.5 rounded-xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider shadow-lg transition-all flex items-center gap-1.5">
                                    <span>Book Trial Class</span>
                                    <i class="ph-bold ph-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ==============================================================
                     RIGHT CARD: PRIMARY SCHOOL (3D FLIP ON CLICK)
                     ============================================================== -->
                <div id="primary-flip-card" class="reveal-on-scroll reveal-delay-200 flip-card-perspective h-[560px] sm:h-[580px] cursor-pointer group" onclick="toggleFlipCard('primary-flip-card')">
                    <div class="flip-card-inner shadow-editorial">
                        
                        <!-- FRONT OF RIGHT CARD (Primary School Cover) -->
                        <div class="flip-card-front bg-slate-900 border border-slate-200 flex flex-col justify-between">
                            <!-- Background Image -->
                            <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1000&q=85" 
                                 alt="JACOS Primary School" 
                                 class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105"
                                 onerror="this.src='https://placehold.co/800x600/2F3181/FFFFFF?text=JACOS+Primary+School'">
                            <!-- Gradient Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo via-jacos-blue/45 to-black/25"></div>

                            <!-- Top Bar on Front Card -->
                            <div class="relative z-10 p-7 sm:p-9 flex items-center justify-between">
                                <span class="px-4 py-1.5 rounded-full bg-jacos-indigo text-jacos-gold border border-jacos-gold/50 font-heading font-extrabold text-xs uppercase tracking-wider shadow">
                                    Ages 6 – 12 Years (Grades 1–6)
                                </span>
                                <span class="px-3.5 py-1.5 rounded-full bg-white/20 backdrop-blur-md text-white font-heading font-bold text-xs flex items-center gap-1.5 border border-white/30 group-hover:bg-jacos-gold group-hover:text-jacos-indigo transition-colors">
                                    <i class="ph-bold ph-arrows-clockwise text-sm"></i>
                                    <span>Learn more</span>
                                </span>
                            </div>

                            <!-- Bottom Content on Front Card -->
                            <div class="relative z-10 p-7 sm:p-9 text-white">
                                <span class="text-xs font-heading font-bold uppercase tracking-[0.2em] text-jacos-gold">
                                    World Class Islamic Elementary
                                </span>
                                <h3 class="font-heading font-extrabold text-3xl sm:text-4xl mt-2 leading-tight">
                                    Primary School
                                </h3>
                                <p class="text-white/90 text-sm sm:text-base mt-3 leading-relaxed line-clamp-3">
                                    Empowering young Muslim scholars with an Islamic Integrated Curriculum, STEAM innovation, international Olympiad coaching, and confident global communication.
                                </p>
                                <div class="mt-6 pt-5 border-t border-white/20 flex items-center justify-between">
                                    <span class="font-heading font-bold text-xs uppercase tracking-widest text-jacos-goldLight1">
                                        STEAM &bull; Tahfiz &bull; Global Olympiad
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- BACK OF RIGHT CARD (Primary School Detailed Information) -->
                        <div class="flip-card-back bg-gradient-to-br from-jacos-indigo via-jacos-indigoLight1 to-jacos-blue text-white p-7 sm:p-10 flex flex-col justify-between border-4 border-jacos-gold">
                            <div>
                                <!-- Top Header Back -->
                                <div class="flex items-center justify-between border-b border-white/20 pb-4">
                                    <div>
                                        <span class="text-xs font-heading font-bold uppercase tracking-widest text-jacos-gold">Program Details</span>
                                        <h3 class="font-heading font-extrabold text-2xl sm:text-3xl mt-0.5">JACOS Primary School</h3>
                                    </div>
                                    <button type="button" class="px-3.5 py-1.5 rounded-full bg-white/15 hover:bg-white/25 text-white font-heading font-bold text-xs flex items-center gap-1.5 transition-colors">
                                        <i class="ph-bold ph-arrow-u-up-left"></i>
                                        <span>Back</span>
                                    </button>
                                </div>

                                <!-- Core Pillars Grid Back -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 my-5">
                                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-2xl border border-white/15">
                                        <span class="inline-block px-2.5 py-0.5 rounded bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[11px] uppercase">
                                            STEAM &amp; Global Partner
                                        </span>
                                        <p class="text-xs text-white/80 mt-1">Intensive preparation for International Science, Math &amp; English Olympiads.</p>
                                    </div>
                                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-2xl border border-white/15">
                                        <span class="inline-block px-2.5 py-0.5 rounded bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[11px] uppercase">
                                            Character &amp; Community
                                        </span>
                                        <p class="font-heading font-bold text-sm mt-2">JACOS House System</p>
                                        <p class="text-xs text-white/80 mt-1">Cross-grade mentorship, teamwork, healthy competition &amp; Islamic leadership.</p>
                                    </div>
                                </div>

                                <!-- Key Highlights List -->
                                <h4 class="font-heading font-bold text-xs uppercase tracking-widest text-jacos-gold mb-3">Primary School Excellence:</h4>
                                <ul class="space-y-2.5 text-xs sm:text-sm text-white/95">
                                    <li class="flex items-start gap-2.5">
                                        <i class="ph-fill ph-check-circle text-jacos-gold text-lg shrink-0 mt-0.5"></i>
                                        <span><strong>Qur'anic &amp; Akhlaq Foundation:</strong> Structured Tahfiz progression, Fiqh of daily life, and Islamic civilization studies.</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <i class="ph-fill ph-check-circle text-jacos-gold text-lg shrink-0 mt-0.5"></i>
                                        <span><strong>STEAM &amp; Smart Classrooms:</strong> Hands-on Science, Technology, Engineering, Arts, and Mathematics in modern labs.</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <i class="ph-fill ph-check-circle text-jacos-gold text-lg shrink-0 mt-0.5"></i>
                                        <span><strong>Trilingual Proficiency:</strong> Active mastery of English, Arabic, and Bahasa Indonesia for global presentations.</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- Bottom Action Bar Back -->
                            <div class="pt-4 border-t border-white/20 flex items-center justify-between">
                                <span class="text-xs text-white/80">Grades 1 – 6 • Full Day Program</span>
                                <a href="#footer-contact" onclick="event.stopPropagation();" class="px-5 py-2.5 rounded-xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider shadow-lg transition-all flex items-center gap-1.5">
                                    <span>Enquire Admission</span>
                                    <i class="ph-bold ph-arrow-right"></i>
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
         - Placed right after Welcome to JACOS per user instruction
         - Contains the 5 Visionaries with exact biographies & bullet points
         - Followed by JACOS Official Vision & Mission block
         ========================================================================== -->
    <section id="visionaries" class="py-24 lg:py-32 bg-slate-50 border-t border-slate-200/80 relative overflow-hidden">
        <!-- Decorative Background Elements -->
        <div class="absolute top-0 right-0 w-[28rem] h-[28rem] bg-jacos-blue/5 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[28rem] h-[28rem] bg-jacos-indigo/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10">
            
            <!-- 4.1 Section Header: Meet Our Visionaries -->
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

            <!-- 4.2 Top Row: Founder & Co-Founder (2 Featured Editorial Cards) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10 mb-8 lg:mb-10">
                
                <!-- 1. Assoc. Prof. Dr. KH. Didi Supandi, Lc., M.A. (Founder) -->
                <article class="reveal-on-scroll reveal-delay-100 bg-white rounded-3xl p-7 sm:p-9 shadow-editorial border border-slate-100 hover:border-jacos-blue/40 transition-all duration-500 flex flex-col justify-between group">
                    <div>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-5 pb-6 border-b border-slate-100">
                            <div class="relative w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden bg-jacos-indigo shrink-0 border-2 border-jacos-gold shadow-md">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80" 
                                     alt="Assoc. Prof. Dr. KH. Didi Supandi, Lc., M.A." 
                                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                                     onerror="this.src='https://placehold.co/200x200/2F3181/FFD225?text=DS'">
                            </div>
                            <div>
                                <span class="inline-block px-3.5 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider mb-2">
                                    Founder
                                </span>
                                <h3 class="font-heading font-extrabold text-xl sm:text-2xl text-jacos-indigo leading-snug">
                                    Assoc. Prof. Dr. KH. Didi Supandi, Lc., M.A.
                                </h3>
                            </div>
                        </div>

                        <ul class="space-y-4 mt-6 text-slate-600 text-sm sm:text-[15px] leading-relaxed">
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-jacos-blue mt-2 shrink-0"></span>
                                <span>Jakarta Cosmopolite Islamic School is the realization of Dr. KH. Didi Supandi’s vision. He established this school with a humble and sincere mission to provide the best future for our children.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-jacos-blue mt-2 shrink-0"></span>
                                <span>We led by a scholar from Al-Azhar University, Egypt. He also a doctoral mastery at the International Islamic University Malaysia (IIUM), Dr. KH. Didi Supandi embodies the “Cosmopolite” spirit of our school.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-heading font-bold text-jacos-blue uppercase tracking-wider">
                        <span>Al-Azhar University &bull; IIUM Malaysia</span>
                        <i class="ph-fill ph-seal-check text-lg text-jacos-gold"></i>
                    </div>
                </article>

                <!-- 2. Hj. Ida Farida,. S.E,. M.M (Co-Founder) -->
                <article class="reveal-on-scroll reveal-delay-200 bg-white rounded-3xl p-7 sm:p-9 shadow-editorial border border-slate-100 hover:border-jacos-blue/40 transition-all duration-500 flex flex-col justify-between group">
                    <div>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-5 pb-6 border-b border-slate-100">
                            <div class="relative w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden bg-jacos-blue shrink-0 border-2 border-jacos-gold shadow-md">
                                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=400&q=80" 
                                     alt="Hj. Ida Farida,. S.E,. M.M" 
                                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                                     onerror="this.src='https://placehold.co/200x200/0D72B5/FFD225?text=IF'">
                            </div>
                            <div>
                                <span class="inline-block px-3.5 py-1 rounded-full bg-jacos-blue text-white font-heading font-extrabold text-xs uppercase tracking-wider mb-2">
                                    Co-Founder
                                </span>
                                <h3 class="font-heading font-extrabold text-xl sm:text-2xl text-jacos-indigo leading-snug">
                                    Hj. Ida Farida,. S.E,. M.M
                                </h3>
                            </div>
                        </div>

                        <ul class="space-y-4 mt-6 text-slate-600 text-sm sm:text-[15px] leading-relaxed">
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-jacos-blue mt-2 shrink-0"></span>
                                <span>As an entrepreneur, she stands for the belief that women must be strong, independent, and influential. She masterfully blends professional excellence with Islamic values, dedicating herself to defending women’s rights and helping families across Jakarta achieve financial independence and better education.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-jacos-blue mt-2 shrink-0"></span>
                                <span>She personally funds these efforts by dedicating her business profits to help those in need, including providing full educational support for “yatim” and “dhuafa”.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-heading font-bold text-jacos-blue uppercase tracking-wider">
                        <span>Women Empowerment &bull; Educational Philanthropy</span>
                        <i class="ph-fill ph-heart text-lg text-jacos-gold"></i>
                    </div>
                </article>

            </div>

            <!-- 4.3 Bottom Row: 3 Executive & Academic Advisors -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- 3. Dr. Nawar Ariffin (Executive Advisor for Medical Affairs) -->
                <article class="reveal-on-scroll reveal-delay-100 bg-white rounded-3xl p-7 shadow-editorial border border-slate-100 hover:border-jacos-blue/40 transition-all duration-500 flex flex-col justify-between group">
                    <div>
                        <div class="flex items-center gap-4 pb-5 border-b border-slate-100">
                            <div class="w-16 h-16 rounded-2xl overflow-hidden bg-jacos-indigo shrink-0 border-2 border-jacos-blueLight2">
                                <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=400&q=80" 
                                     alt="Dr. Nawar Ariffin" 
                                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                                     onerror="this.src='https://placehold.co/200x200/2F3181/FFFFFF?text=NA'">
                            </div>
                            <div>
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-jacos-blue/10 text-jacos-blue font-heading font-extrabold text-[11px] uppercase tracking-wider">
                                    Executive Advisor for Medical Affairs
                                </span>
                                <h3 class="font-heading font-extrabold text-lg sm:text-xl text-jacos-indigo mt-1">
                                    Dr. Nawar Ariffin
                                </h3>
                            </div>
                        </div>

                        <ul class="space-y-3.5 mt-5 text-slate-600 text-sm leading-relaxed">
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-jacos-blue mt-2 shrink-0"></span>
                                <span>He is a graduate of the University of Malaya and currently a practicing Consultant Paediatric Orthopaedic Surgeon.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-jacos-blue mt-2 shrink-0"></span>
                                <span>He believes that optimal child growth physically, mentally, and spiritually can only be achieved through a holistic learning ecosystem. This vision aligns with our school, where education goes beyond academics to nurture healthy and globally minded children.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-[11px] font-heading font-bold text-jacos-indigoLight1 uppercase tracking-wider">
                        <span>University of Malaya</span>
                        <i class="ph-fill ph-first-aid text-base text-jacos-blue"></i>
                    </div>
                </article>

                <!-- 4. Prof. Madya Dr. Hj. Betania Kartika, B.A.(Hons) M.A., (Academic Director) -->
                <article class="reveal-on-scroll reveal-delay-200 bg-white rounded-3xl p-7 shadow-editorial border border-slate-100 hover:border-jacos-blue/40 transition-all duration-500 flex flex-col justify-between group">
                    <div>
                        <div class="flex items-center gap-4 pb-5 border-b border-slate-100">
                            <div class="w-16 h-16 rounded-2xl overflow-hidden bg-jacos-blue shrink-0 border-2 border-jacos-gold">
                                <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=400&q=80" 
                                     alt="Prof. Madya Dr. Hj. Betania Kartika, B.A.(Hons) M.A.," 
                                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                                     onerror="this.src='https://placehold.co/200x200/0D72B5/FFFFFF?text=BK'">
                            </div>
                            <div>
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-jacos-gold/30 text-jacos-indigo font-heading font-extrabold text-[11px] uppercase tracking-wider">
                                    Academic Director
                                </span>
                                <h3 class="font-heading font-extrabold text-lg sm:text-xl text-jacos-indigo mt-1 leading-snug">
                                    Prof. Madya Dr. Hj. Betania Kartika, B.A.(Hons) M.A.,
                                </h3>
                            </div>
                        </div>

                        <ul class="space-y-3.5 mt-5 text-slate-600 text-sm leading-relaxed">
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-jacos-blue mt-2 shrink-0"></span>
                                <span>From Los Angeles to Kuala Lumpur, Prof. Betania’s journey in education brings a world class perspective to our school. From the Bureau of Islamic and Arabic Education (BIAE) in California, to UM and IIUM in Malaysia, she dedicates her life to enhancing how children learn.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-jacos-blue mt-2 shrink-0"></span>
                                <span>Her teaching and academic experiences across the continents of America, Australia, Europe, Africa and Asia for the past 32 years, play a pivotal role in designing the curriculum of Jakarta Cosmopolite Islamic School.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-[11px] font-heading font-bold text-jacos-indigoLight1 uppercase tracking-wider">
                        <span>32+ Years Global Curriculum</span>
                        <i class="ph-fill ph-graduation-cap text-base text-jacos-blue"></i>
                    </div>
                </article>

                <!-- 5. Elly Risman Musa (Executive Advisor for Psychology & Parenting) -->
                <article class="reveal-on-scroll reveal-delay-300 bg-white rounded-3xl p-7 shadow-editorial border border-slate-100 hover:border-jacos-blue/40 transition-all duration-500 flex flex-col justify-between group">
                    <div>
                        <div class="flex items-center gap-4 pb-5 border-b border-slate-100">
                            <div class="w-16 h-16 rounded-2xl overflow-hidden bg-jacos-indigo shrink-0 border-2 border-jacos-blueLight2">
                                <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=400&q=80" 
                                     alt="Elly Risman Musa" 
                                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                                     onerror="this.src='https://placehold.co/200x200/2F3181/FFD225?text=ER'">
                            </div>
                            <div>
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-jacos-blue/10 text-jacos-blue font-heading font-extrabold text-[11px] uppercase tracking-wider">
                                    Executive Advisor for Psychology &amp; Parenting
                                </span>
                                <h3 class="font-heading font-extrabold text-lg sm:text-xl text-jacos-indigo mt-1">
                                    Elly Risman Musa
                                </h3>
                            </div>
                        </div>

                        <ul class="space-y-3.5 mt-5 text-slate-600 text-sm leading-relaxed">
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-jacos-blue mt-2 shrink-0"></span>
                                <span>A graduate of the University of Indonesia with specialized parenting training from Florida State University, USA, Mrs. Elly ensures that our school remains a safe haven for emotional growth. She guides our community in implementing mindful parenting and psychological care, creating a perfect harmony between school and home.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-jacos-blue mt-2 shrink-0"></span>
                                <span>We believe that a child’s success goes far beyond academics. It is deeply rooted in their mental well being and the support they receive at home.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-[11px] font-heading font-bold text-jacos-indigoLight1 uppercase tracking-wider">
                        <span>UI &bull; Florida State University</span>
                        <i class="ph-fill ph-users-three text-base text-jacos-blue"></i>
                    </div>
                </article>

            </div>

            <!-- ==============================================================
                 4.4 VISION & MISSION (VISI & MISI JACOS) SUB-SECTION
                 - Placed right after the 5 Visionaries per user request
                 ============================================================== -->
            <div class="reveal-on-scroll mt-16 lg:mt-20 rounded-[2rem] bg-gradient-to-br from-jacos-indigo via-jacos-indigo to-jacos-blue p-8 sm:p-12 lg:p-14 text-white shadow-editorial border-2 border-jacos-gold/60 relative overflow-hidden">
                <!-- Subtle Decorative Crest Pattern -->
                <div class="absolute -right-16 -bottom-16 w-80 h-80 rounded-full bg-white/5 blur-2xl pointer-events-none"></div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center relative z-10">
                    
                    <!-- Left Column: Our Vision -->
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

                    <!-- Right Column: Our Mission -->
                    <div class="lg:col-span-7 space-y-5">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 text-jacos-gold font-heading font-extrabold text-xs uppercase tracking-widest">
                            <i class="ph-fill ph-compass text-sm"></i>
                            <span>Our Mission</span>
                        </div>
                        <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-white">
                            How We Realize the JACOS Vision Every Day
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                            <div class="bg-white/10 rounded-2xl p-4.5 p-5 border border-white/15 hover:bg-white/15 transition-colors">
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
         SECTION 5: PROGRAMS FOR OUTSTANDING GENERATIONS (5 EXPANDING CARDS)
         - Updated with exact heading & description text requested by the user
         - 5 side-by-side cards that expand wide when clicked to show full details
         ========================================================================== -->
    <section id="outstanding-programs" class="py-24 lg:py-32 bg-white border-t border-slate-200/80 relative">
        <div class="max-w-[1400px] mx-auto px-6 sm:px-10 lg:px-16">
            
            <!-- 5.1 Section Title & Description (Exact Text Provided by User) -->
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

            <!-- 5.2 Five Horizontal Expanding Cards Container (Fixed Collapsed Text State) -->
            <div class="reveal-on-scroll reveal-delay-100 program-expand-container">

                <!-- CARD 01: Islamic Integrated Curriculum (Default Expanded) -->
                <div class="program-expand-card active shadow-editorial group" onclick="activateProgramCard(this)">
                    <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1000&q=80" 
                         alt="Islamic Integrated Curriculum" 
                         class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-jacos-indigo via-jacos-indigo/80 to-jacos-blue/45"></div>

                    <!-- Card Inner Content -->
                    <div class="relative z-10 h-full p-6 sm:p-8 flex flex-col justify-between text-white">
                        <!-- Top Number Badge & Category Pill -->
                        <div class="pillar-top-bar flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="w-11 h-11 rounded-2xl bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-base flex items-center justify-center shadow-md shrink-0">
                                    01
                                </span>
                                <!-- Mobile Collapsed Title -->
                                <span class="collapsed-mobile-title lg:hidden font-heading font-bold text-base text-white">
                                    Islamic &amp; STEAM Curriculum
                                </span>
                            </div>
                            <span class="pillar-category-pill px-3.5 py-1 rounded-full bg-white/15 backdrop-blur-md text-[11px] font-heading font-bold uppercase tracking-wider text-jacos-gold border border-white/20 whitespace-nowrap">
                                Core Curriculum
                            </span>
                        </div>

                        <!-- Collapsed Vertical Label (Cleanly centered when card is narrow on desktop) -->
                        <div class="collapsed-vertical-wrapper hidden lg:flex flex-1 items-center justify-center py-6">
                            <span class="collapsed-vertical-label font-heading font-extrabold text-sm xl:text-base uppercase text-white/95">
                                Islamic &amp; STEAM Curriculum
                            </span>
                        </div>

                        <!-- Expanded Full Information Panel (Only visible when card is active) -->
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

                <!-- CARD 02: Trilingual Mastery -->
                <div class="program-expand-card shadow-editorial group" onclick="activateProgramCard(this)">
                    <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1000&q=80" 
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

                <!-- CARD 03: Character Education & Play-Based Learning -->
                <div class="program-expand-card shadow-editorial group" onclick="activateProgramCard(this)">
                    <img src="https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=1000&q=80" 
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

                <!-- CARD 04: Social-Emotional Intelligent Development -->
                <div class="program-expand-card shadow-editorial group" onclick="activateProgramCard(this)">
                    <img src="https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=1000&q=80" 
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

                <!-- CARD 05: Family Program Enrichment -->
                <div class="program-expand-card shadow-editorial group" onclick="activateProgramCard(this)">
                    <img src="https://images.unsplash.com/photo-1540479859555-17af45c78602?auto=format&fit=crop&w=1000&q=80" 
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
         SECTION 6: CELEBRATING INDIVIDUALITY (EXACT NOTTINGHAM HIGH SCHOOL DESIGN)
         - Patterned watermark background, centered crest, alternating Portrait &
           Square framed cards, vertical top-left tag, faded outer cards,
           "View all profiles" link & bottom-right navigation arrows
         ========================================================================== -->
    <section id="celebrating-individuality" class="py-24 lg:py-28 nhs-watermark-bg relative overflow-hidden select-none border-t border-slate-200/80">
        
        <!-- 6.1 Top Centered Crest, Title & Subtitle (Matching Screenshot 3) -->
        <div class="reveal-on-scroll max-w-3xl mx-auto px-6 text-center mb-14 lg:mb-16 relative z-10">
            <!-- Small Centered JACOS Shield Crest -->
            <div class="inline-flex justify-center mb-4">
                <img src="Asset/LOGO-JACOS.png" alt="" class="w-16 h-16 object-contain transition-transform duration-300 group-hover:scale-105">
            </div>

            <h2 class="font-heading font-extrabold text-3xl sm:text-5xl text-jacos-indigo tracking-tight">
                Celebrating Individuality
            </h2>

            <p class="font-body text-slate-700 text-sm sm:text-base leading-relaxed mt-4 max-w-2xl mx-auto">
                We value and celebrate the unique potential of every individual at Jakarta Cosmopolite Islamic School. We are a community that embraces our differences and collectively nurtures each other.
            </p>
        </div>

        <!-- 6.2 Alternating Portrait & Square Framed Cards Carousel (Matching Screenshot 3) -->
        <div class="reveal-on-scroll reveal-delay-100 relative w-full overflow-hidden py-4">
            <div id="indiv-carousel-Viewport" class="w-full flex justify-center items-center">
                <div id="indiv-cards-track" class="indiv-carousel-track flex items-center justify-center gap-5 sm:gap-7 px-4">
                    <!-- Populated dynamically via JS for interactive shifting & modal preview -->
                </div>
            </div>
        </div>

        <!-- 6.3 Bottom Bar: Centered "View all profiles" + Right Arrow Controls -->
        <div class="reveal-on-scroll reveal-delay-200 max-w-[1280px] mx-auto px-6 sm:px-12 mt-12 relative flex items-center justify-center">
            <!-- Centered "View all profiles" with wide bottom underline -->
            <button type="button" onclick="openIndividualityModal(activeCenterProfileIndex)" class="group flex flex-col items-center focus:outline-none">
                <span class="font-heading font-semibold text-sm sm:text-base text-jacos-indigo group-hover:text-jacos-blue transition-colors pb-3 px-8">
                    View all profiles
                </span>
                <span class="w-44 sm:w-52 h-[2px] bg-jacos-blue group-hover:bg-jacos-gold transition-colors"></span>
            </button>

            <!-- Right Navigation Arrows (← →) matching Screenshot 3 -->
            <div class="absolute right-6 sm:right-12 flex items-center gap-5">
                <button type="button" onclick="shiftIndividualityCarousel(-1)" class="p-2 text-jacos-indigo hover:text-jacos-blue transition-transform hover:-translate-x-1 focus:outline-none" aria-label="Previous Profile">
                    <i class="ph-bold ph-arrow-left text-xl"></i>
                </button>
                <button type="button" onclick="shiftIndividualityCarousel(1)" class="p-2 text-jacos-indigo hover:text-jacos-blue transition-transform hover:translate-x-1 focus:outline-none" aria-label="Next Profile">
                    <i class="ph-bold ph-arrow-right text-xl"></i>
                </button>
            </div>
        </div>

        <!-- 6.4 Student Profile Detail Modal (Opens when clicking a student card or "View all profiles") -->
        <div id="indiv-profile-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-jacos-indigo/75 backdrop-blur-sm p-4">
            <div class="bg-white rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl border-2 border-jacos-gold animate-[fadeIn_0.25s_ease-out]">
                <div class="grid grid-cols-1 sm:grid-cols-12">
                    <div class="sm:col-span-5 h-64 sm:h-auto relative bg-slate-900">
                        <img id="modal-student-img" src="" alt="JACOS Student" class="w-full h-full object-cover">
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
         SECTION 7: OFFICIAL FOOTER (JACOS 2026 BRAND GUIDELINE COMPLIANT)
         - Uses Reversed White/Gold Logo on Dark Indigo Background (Page 7)
         - Includes official JACOS East Jakarta address, phone, email, and links
         ========================================================================== -->
    <footer id="footer-contact" class="bg-[#1E205E] text-white pt-20 pb-12 border-t-4 border-jacos-gold">
        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16">
            
            <!-- 7.1 Top CTA Strip Inside Footer -->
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
                        <!-- Reversed White/Gold Shield Logo per Page 7 Brand Guideline -->
                        <img src="Asset/LOGO-JACOS.png" alt="" class="w-16 h-16 object-contain transition-transform duration-300 group-hover:scale-105">
                        <div class="flex flex-col justify-center leading-[1.12] font-heading font-extrabold text-white text-sm tracking-wide">
                            <span>JAKARTA</span>
                            <span>COSMOPOLITE</span>
                            <span>ISLAMIC SCHOOL</span>
                        </div>
                    </a>

                    <p class="text-white/80 text-sm leading-relaxed">
                        <strong>World Class Islamic School</strong> — Nurturing Faith, Building Character, and Inspiring Joyful Learning. Progressive • Islamic • International • Academic • Clean.
                    </p>

                    <!-- Social Media Icons -->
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
                            <a href="#welcome-jacos" onclick="triggerPathwayFlip('preschool-flip-card', true)" class="hover:text-jacos-gold transition-colors">
                                Preschool P1 &amp; P2 (2.5 – 4 Years)
                            </a>
                        </li>
                        <li>
                            <a href="#welcome-jacos" onclick="triggerPathwayFlip('preschool-flip-card', true)" class="hover:text-jacos-gold transition-colors">
                                Kindergarten K1 &amp; K2 (4 – 6 Years)
                            </a>
                        </li>
                        <li>
                            <a href="#welcome-jacos" onclick="triggerPathwayFlip('primary-flip-card', true)" class="hover:text-jacos-gold transition-colors">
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
         SECTION 8: JAVASCRIPT CONTROLLERS
         1. Navbar Scroll Transition (Transparent at Top -> White on Scroll Down)
         2. Hero Media Switcher (Video Mode vs Photo Gallery Mode)
         3. 2 Interactive 3D Flip Cards (Preschool & Kindergarten | Primary School)
         4. 5 Horizontal Expanding Accordion Cards (Programs for Outstanding Generation)
         5. Celebrating Individuality Interactive Spotlight Tabs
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
                // Scrolled Down: Solid White Background (#FFFFFF), Shadow, Dark Text
                mainNavbar.classList.add('navbar-scrolled', 'bg-white', 'shadow-nav', 'py-3');
                mainNavbar.classList.remove('bg-gradient-to-b', 'from-black/80', 'via-black/40', 'to-transparent', 'py-4', 'lg:py-5');

                // Logo Text -> JACOS Core Blue (#0D72B5) per Page 7 Full Color Guideline
                navbarLogoText.classList.remove('text-white');
                navbarLogoText.classList.add('text-jacos-blue');

                // Nav Links -> JACOS Core Indigo (#2F3181)
                navItems.forEach(link => {
                    link.classList.remove('text-white', 'hover:text-jacos-gold');
                    link.classList.add('text-jacos-indigo', 'hover:text-jacos-blue');
                });

                // Mobile Button -> JACOS Core Indigo
                mobileMenuBtn.classList.remove('text-white', 'hover:bg-white/15');
                mobileMenuBtn.classList.add('text-jacos-indigo', 'hover:bg-slate-100');
            } else {
                // At Very Top: Transparent Background with subtle top gradient, White Text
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

        // Mobile Drawer Toggle
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenuDrawer.classList.toggle('hidden');
        });
        document.querySelectorAll('.mobile-nav-link').forEach(link => {
            link.addEventListener('click', () => mobileMenuDrawer.classList.add('hidden'));
        });


        // ----------------------------------------------------------------------
        // 2. HERO VIDEO / PHOTO GALLERY SWITCHER (CENTER WIREFRAME ICONS)
        // ----------------------------------------------------------------------
        const heroVideoMode = document.getElementById('hero-video-mode');
        const heroPhotoMode = document.getElementById('hero-photo-mode');
        const heroSliderImage = document.getElementById('hero-slider-image');
        const heroBtnVideo = document.getElementById('hero-btn-video');
        const heroBtnPhoto = document.getElementById('hero-btn-photo');

        const jacosCampusGallery = [
            'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1920&q=85',
            'https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=1920&q=85',
            'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1920&q=85'
        ];
        let galleryIdx = 0;

        function setHeroMedia(mode) {
            if (mode === 'video') {
                heroVideoMode.classList.remove('opacity-0', 'pointer-events-none');
                heroVideoMode.classList.add('opacity-100');
                heroPhotoMode.classList.remove('opacity-100');
                heroPhotoMode.classList.add('opacity-0', 'pointer-events-none');

                heroBtnVideo.className = 'p-2 rounded-full bg-jacos-gold text-jacos-indigo transition-all duration-300 hover:scale-105';
                heroBtnPhoto.className = 'p-2 rounded-full text-white hover:bg-white/20 transition-all duration-300 hover:scale-105';
            } else {
                galleryIdx = (galleryIdx + 1) % jacosCampusGallery.length;
                heroSliderImage.src = jacosCampusGallery[galleryIdx];

                heroPhotoMode.classList.remove('opacity-0', 'pointer-events-none');
                heroPhotoMode.classList.add('opacity-100');
                heroVideoMode.classList.remove('opacity-100');
                heroVideoMode.classList.add('opacity-0', 'pointer-events-none');

                heroBtnPhoto.className = 'p-2 rounded-full bg-jacos-gold text-jacos-indigo transition-all duration-300 hover:scale-105';
                heroBtnVideo.className = 'p-2 rounded-full text-white hover:bg-white/20 transition-all duration-300 hover:scale-105';
            }
        }


        // ----------------------------------------------------------------------
        // 3. INTERACTIVE 3D FLIP CARDS (PRESCHOOL LEFT & PRIMARY SCHOOL RIGHT)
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
        // 4. 5 EXPANDING HORIZONTAL CARDS (PROGRAMS FOR OUTSTANDING GENERATIONS)
        // ----------------------------------------------------------------------
        function activateProgramCard(clickedCard) {
            const allProgramCards = document.querySelectorAll('.program-expand-card');
            allProgramCards.forEach(card => {
                card.classList.remove('active');
            });
            clickedCard.classList.add('active');
        }


        // ----------------------------------------------------------------------
        // 5. CELEBRATING INDIVIDUALITY INTERACTIVE SPOTLIGHT DATA & SWITCHER
        // ----------------------------------------------------------------------
        // 5. CELEBRATING INDIVIDUALITY CAROUSEL (NOTTINGHAM HIGH SCHOOL LAYOUT)
        //    - Alternating Portrait (tall) & Square cards
        //    - Faded edge cards, top-left vertical ribbon, bottom centered name
        // ----------------------------------------------------------------------
        const jacosIndividualityProfiles = [
            {
                name: "Aisyah Humaira",
                tag: "14/08/2026",
                shape: "square",
                grade: "Kindergarten K2 • Little Gardener",
                img: "https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=700&q=80",
                story: "Aisyah discovered her love for nature and environmental stewardship during the JACOS Green Project Harvest Day, leading her classmates in caring for organic plants."
            },
            {
                name: "Rayyan Al-Fatih",
                tag: "18/09/2026",
                shape: "portrait",
                grade: "Primary Grade 4 • STEAM Science Gold",
                img: "https://images.unsplash.com/photo-1544717302-de2939b7ef71?auto=format&fit=crop&w=700&q=80",
                story: "Guided by JACOS's STEAM laboratory, Rayyan represented Indonesia in the Junior Mathematics & Science Olympiad while completing Juz 29."
            },
            {
                name: "Maryam Azzahra",
                tag: "Tahfiz Al-Qur'an 2026",
                shape: "square",
                grade: "Primary Grade 3 • Young Hafizhah",
                img: "https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=700&q=80",
                story: "Through joyful, melody-based Tahfiz mentoring, Maryam blossomed from a shy listener into a confident reciter of Juz 30 and daily Prophetic Du'a."
            },
            {
                name: "Zayd & House Team",
                tag: "JACOS House Cup (JHC)",
                shape: "portrait",
                grade: "Primary School • Leadership & Adab",
                img: "https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=700&q=80",
                story: "Our cross-grade House System celebrates collaboration, sportsmanship, and noble Akhlaq—empowering older students to mentor younger peers like brothers and sisters."
            },
            {
                name: "Khansa Nadira",
                tag: "2025 – 2026",
                shape: "square",
                grade: "Primary Grade 5 • Trilingual Storyteller",
                img: "https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=700&q=80",
                story: "Fluent in English, Arabic, and Bahasa Indonesia, Khansa inspires her peers during morning assembly with captivating stories of Islamic civilization."
            },
            {
                name: "Ibrahim Khalil",
                tag: "2025 – 2026",
                shape: "portrait",
                grade: "Primary Grade 6 • Independence Day Cup",
                img: "https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=700&q=80",
                story: "Winner of the JACOS Independence Day Festival Trophy, Ibrahim combines artistic creativity with robotic coding to design assistive tools for the community."
            },
            {
                name: "Safiya & Family",
                tag: "02/10/2026",
                shape: "square",
                grade: "Preschool P2 • National Batik Day",
                img: "https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=700&q=80",
                story: "Celebrating Indonesian heritage during Hari Batik Nasional ('Learning With Culture'), Safiya expressed her creativity through traditional Nusantara batik patterns."
            }
        ];

        let activeCenterProfileIndex = 3; // Starts centered on "Zayd & House Team" (4th item out of 7)

        function renderIndividualityCarousel() {
            const track = document.getElementById('indiv-cards-track');
            if (!track) return;

            const total = jacosIndividualityProfiles.length;
            // Render 7 visible slots (-3, -2, -1, 0, +1, +2, +3 relative to activeCenterProfileIndex)
            const offsets = [-3, -2, -1, 0, 1, 2, 3];

            track.innerHTML = offsets.map(offset => {
                const itemIdx = (activeCenterProfileIndex + offset + total * 10) % total;
                const profile = jacosIndividualityProfiles[itemIdx];

                // Alternating Portrait & Square pattern based on slot position (exact Screenshot 3 rhythm)
                // Center (0), -2, +2 are Tall Portrait; -1, +1, -3, +3 are Smaller Square
                const isPortraitSlot = Math.abs(offset) % 2 === 0;
                const isEdgeFaded = Math.abs(offset) >= 3;
                const isSubtleDimmed = Math.abs(offset) === 1 && !isPortraitSlot;

                // Dimensions matching Screenshot 3
                const sizeClasses = isPortraitSlot
                    ? "w-[230px] sm:w-[265px] h-[340px] sm:h-[385px]"
                    : "w-[185px] sm:w-[215px] h-[205px] sm:h-[235px]";

                // Frame & Fade styling matching Screenshot 3
                const edgeOpacityClass = isEdgeFaded
                    ? "opacity-35 hover:opacity-75 scale-95"
                    : "opacity-100 hover:-translate-y-1.5 shadow-xl";

                // Border frame color in JACOS palette (Blue/Indigo/Gold accent frame)
                const frameBgClass = isEdgeFaded
                    ? "bg-[#9EC6E1]/60 border-[#6DAAD3]/50"
                    : "bg-[#0D72B5] border-[#2F3181]";

                return `
                    <article onclick="handleIndividualityCardClick(${offset}, ${itemIdx})" 
                             class="relative shrink-0 ${sizeClasses} ${edgeOpacityClass} ${frameBgClass} p-[7px] border transition-all duration-500 cursor-pointer group">
                        
                        <!-- Inner Image Container -->
                        <div class="relative w-full h-full overflow-hidden bg-jacos-indigo">
                            <img src="${profile.img}" 
                                 alt="${profile.name}" 
                                 class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105">
                            
                            <!-- Subtle Dark/Blue Tint on Square Cards or Bottom Gradient on Portrait Cards -->
                            <div class="absolute inset-0 ${isSubtleDimmed ? 'bg-jacos-indigo/45 group-hover:bg-jacos-indigo/20' : 'bg-gradient-to-t from-black/80 via-black/15 to-transparent'} transition-colors duration-300"></div>

                            <!-- Top-Left Vertical Ribbon Tag (Exact Screenshot 3 placement) -->
                            <div class="absolute top-0 left-0 bg-[#0D72B5]/95 text-white px-1.5 py-2.5 shadow-md">
                                <span class="indiv-vertical-tag block font-heading font-bold text-[10px] sm:text-[11px] tracking-wider uppercase text-jacos-gold">
                                    ${profile.tag}
                                </span>
                            </div>

                            <!-- Student Name Centered at Bottom -->
                            <div class="absolute bottom-4 left-3 right-3 text-center">
                                <h3 class="font-heading font-bold text-white text-sm sm:text-base tracking-wide drop-shadow">
                                    ${profile.name}
                                </h3>
                            </div>
                        </div>
                    </article>
                `;
            }).join('');
        }

        function shiftIndividualityCarousel(step) {
            const total = jacosIndividualityProfiles.length;
            activeCenterProfileIndex = (activeCenterProfileIndex + step + total) % total;
            renderIndividualityCarousel();
        }

        function handleIndividualityCardClick(offset, itemIdx) {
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
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeIndividualityModal() {
            const modal = document.getElementById('indiv-profile-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function modalStepProfile(step) {
            const total = jacosIndividualityProfiles.length;
            const nextIndex = (activeCenterProfileIndex + step + total) % total;
            openIndividualityModal(nextIndex);
            renderIndividualityCarousel();
        }

        // ----------------------------------------------------------------------
        // 6. SMOOTH SCROLL-REVEAL ANIMATION CONTROLLER (INTERSECTION OBSERVER)
        //    - Animates elements with `.reveal-on-scroll` smoothly on scroll down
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

        // Initialize Carousel & Scroll-Reveal Animations on Page Load
        window.addEventListener('DOMContentLoaded', () => {
            renderIndividualityCarousel();
            initSmoothScrollReveal();
        });
    </script>
</body>
</html>