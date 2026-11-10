<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scheduled System Maintenance | Jakarta Cosmopolite Islamic School (JACOS)</title>
    <meta name="description" content="Jakarta Cosmopolite Islamic School (JACOS) official website is currently undergoing scheduled maintenance to serve you better.">
    <link rel="icon" type="image/png" href="{{ asset('Asset/LOGO-JACOS.png') }}">

    <!-- ==========================================================================
         01. BRAND GUIDELINE TYPOGRAPHY (JACOS 2026)
         ========================================================================== -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Phosphor Icons Library -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- ==========================================================================
         02. TAILWIND CSS CONFIGURATION & JACOS 2026 COLOR PALETTE
         ========================================================================== -->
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
                        'editorial': '0 24px 48px -15px rgba(13, 114, 181, 0.18)',
                        'gold-glow': '0 10px 25px -5px rgba(255, 210, 37, 0.4)',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #1E293B;
            overflow-x: hidden;
        }
        h1, h2, h3, h4, .font-montserrat {
            font-family: 'Montserrat', sans-serif;
        }
        .nhs-watermark-bg {
            background-color: #F4F5F8;
            background-image: url("data:image/svg+xml,%3Csvg width='84' height='84' viewBox='0 0 84 84' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%230D72B5' stroke-width='1.2' stroke-opacity='0.07'%3E%3Cpath d='M42 14L22 22v20c0 16 20 26 20 28 0-2 20-12 20-28V22L42 14z'/%3E%3Ccircle cx='42' cy='34' r='6'/%3E%3Cpath d='M30 48c8-6 16-6 24 0'/%3E%3C/g%3E%3C/svg%3E");
        }
        @keyframes spin-slow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-spin-slow {
            animation: spin-slow 12s linear infinite;
        }
    </style>
</head>
<body class="nhs-watermark-bg min-h-screen flex flex-col justify-between selection:bg-jacos-gold selection:text-jacos-indigo relative">

    <!-- Decorative Background Blurs -->
    <div class="fixed top-0 left-0 w-96 h-96 bg-jacos-blue/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="fixed bottom-0 right-0 w-96 h-96 bg-jacos-gold/20 rounded-full blur-3xl pointer-events-none"></div>

    <!-- ==========================================================================
         TOP BAR: OFFICIAL JACOS SHIELD LOGO
         ========================================================================== -->
    <header class="w-full py-6 px-6 sm:px-12 relative z-10">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3.5">
                <img src="{{ asset('Asset/LOGO-JACOS.png') }}" alt="Logo JACOS" class="w-14 h-14 sm:w-16 sm:h-16 object-contain">
                <div class="flex flex-col justify-center leading-[1.12] tracking-wide font-heading font-extrabold text-jacos-blue text-xs sm:text-sm">
                    <span>JAKARTA</span>
                    <span>COSMOPOLITE</span>
                    <span>ISLAMIC SCHOOL</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-jacos-indigo text-jacos-gold font-heading font-extrabold text-[11px] uppercase tracking-wider shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-jacos-gold animate-ping"></span>
                    <span>Maintenance in Progress</span>
                </span>

                <!-- Trilingual Language Switcher Dropdown -->
                <div class="relative" id="lang-switcher-container">
                    <button type="button"
                            id="lang-switcher-btn"
                            onclick="document.getElementById('lang-dropdown-menu').classList.toggle('hidden')"
                            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-jacos-indigo hover:bg-jacos-blue text-white font-heading font-bold text-xs uppercase tracking-wider transition-all focus:outline-none shadow-sm"
                            aria-label="Select Language">
                        <span id="current-lang-flag" class="w-5 h-3.5 rounded-[3px] overflow-hidden inline-flex shrink-0 shadow-sm"></span>
                        <span id="current-lang-code">EN</span>
                        <i class="ph-bold ph-caret-down text-[11px]"></i>
                    </button>

                    <div id="lang-dropdown-menu" class="hidden absolute right-0 mt-2.5 w-48 bg-white rounded-2xl shadow-editorial border border-slate-100 border-t-4 border-t-jacos-gold p-2 z-50 space-y-1 text-left">
                        <button type="button" onclick="setJacosLanguage('en')" class="lang-option w-full flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-slate-50 transition-colors text-xs font-heading font-bold text-jacos-indigo" data-lang-opt="en">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-5 h-3.5 rounded-[3px] shadow-sm shrink-0" viewBox="0 0 60 30"><clipPath id="s"><path d="M0,0 v30 h60 v-30 z"/></clipPath><g clip-path="url(#s)"><path d="M0,0 v30 h60 v-30 z" fill="#012169"/><path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6"/><path d="M0,0 L60,30 M60,0 L0,30" stroke="#C8102E" stroke-width="4"/><path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10"/><path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6"/></g></svg>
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
            </div>
        </div>
    </header>

    <!-- ==========================================================================
         MAIN CONTENT: MAINTENANCE CARD
         ========================================================================== -->
    <main class="flex-1 flex items-center justify-center px-6 py-8 relative z-10">
        <div class="max-w-3xl w-full rounded-[2.5rem] bg-white border-2 border-jacos-blue/25 shadow-editorial overflow-hidden">

            <!-- Top Gradient Banner -->
            <div class="bg-gradient-to-r from-jacos-indigo via-jacos-indigo to-jacos-blue px-8 py-10 sm:px-12 sm:py-12 text-center text-white border-b-4 border-jacos-gold relative overflow-hidden">
                <div class="absolute -right-12 -top-12 w-56 h-56 rounded-full bg-white/5 blur-2xl pointer-events-none"></div>

                <!-- Animated Maintenance Icon -->
                <div class="w-20 h-20 rounded-3xl bg-white/10 backdrop-blur-md border-2 border-jacos-gold text-jacos-gold flex items-center justify-center mx-auto mb-6 shadow-lg">
                    <i class="ph-duotone ph-gear-six text-5xl animate-spin-slow"></i>
                </div>

                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-[11px] uppercase tracking-widest mb-4">
                    <i class="ph-bold ph-wrench"></i>
                    <span>Scheduled Maintenance</span>
                </div>

                <h1 class="font-heading font-extrabold text-2xl sm:text-4xl lg:text-[40px] leading-tight tracking-tight">
                    We Are Enhancing Your <span class="text-jacos-gold">Digital Experience</span>
                </h1>

                <p class="font-heading font-semibold text-jacos-gold/90 text-xs sm:text-sm uppercase tracking-widest mt-3">
                    Under Maintenance &amp; System Upgrades
                </p>
            </div>

            <!-- Card Body: Bilingual Message & Direct Contacts -->
            <div class="p-8 sm:p-12 space-y-8">
                
                <div class="text-center space-y-3 max-w-2xl mx-auto">
                    <p class="font-body text-slate-700 text-sm sm:text-base leading-relaxed">
                        Assalamu’alaikum Warahmatullahi Wabarakatuh. Thank you for visiting the official website of <strong>Jakarta Cosmopolite Islamic School (JACOS)</strong>. Our website is currently undergoing scheduled maintenance and security updates to serve our students, parents, and educators better.
                    </p>
                    <p class="font-body text-slate-500 text-xs sm:text-sm leading-relaxed">
                        We are currently performing routine maintenance on our school website system. Our services will be back to normal shortly. For inquiries regarding new student admissions (<strong>Admission</strong>), academic programs, or career opportunities (<strong>HRD</strong>), please contact our team directly through the official channels listed below:
                    </p>
                </div>

                <!-- Direct Contact Cards Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    
                    <!-- Contact 1: WhatsApp Admissions -->
                    <a href="https://wa.me/6282140000477?text=Assalamu'alaikum%20Tim%20JACOS,%20saya%20ingin%20bertanya%20mengenai%20informasi%20sekolah%20dan%20pendaftaran%20siswa%20baru."
                       target="_blank" rel="noopener noreferrer"
                       class="p-5 rounded-2xl bg-slate-50 hover:bg-jacos-indigo border-2 border-slate-200/80 hover:border-jacos-indigo transition-all duration-300 flex items-center gap-4 group">
                        <div class="w-12 h-12 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-md">
                            <i class="ph-fill ph-whatsapp-logo text-2xl"></i>
                        </div>
                        <div>
                            <span class="block font-heading font-bold text-[10px] uppercase tracking-widest text-jacos-blue group-hover:text-jacos-gold">
                                Admissions &amp; Inquiries
                            </span>
                            <span class="block font-heading font-extrabold text-sm sm:text-base text-jacos-indigo group-hover:text-white mt-0.5">
                                +62 821-4000-0477
                            </span>
                            <span class="block text-xs text-slate-500 group-hover:text-white/80">
                                Chat via WhatsApp &rarr;
                            </span>
                        </div>
                    </a>

                    <!-- Contact 2: Official Email -->
                    <a href="mailto:admission@jacos.id"
                       class="p-5 rounded-2xl bg-slate-50 hover:bg-jacos-blue border-2 border-slate-200/80 hover:border-jacos-blue transition-all duration-300 flex items-center gap-4 group">
                        <div class="w-12 h-12 rounded-xl bg-jacos-gold text-jacos-indigo flex items-center justify-center shrink-0 shadow-md">
                            <i class="ph-fill ph-envelope-simple text-2xl"></i>
                        </div>
                        <div class="overflow-hidden">
                            <span class="block font-heading font-bold text-[10px] uppercase tracking-widest text-jacos-blue group-hover:text-jacos-gold">
                                Official Email Desk
                            </span>
                            <span class="block font-heading font-extrabold text-sm sm:text-base text-jacos-indigo group-hover:text-white mt-0.5 truncate">
                                admission@jacos.id
                            </span>
                            <span class="block text-xs text-slate-500 group-hover:text-white/80 truncate">
                                Career: career@jacos.sch.id
                            </span>
                        </div>
                    </a>

                </div>

                <!-- School Address & Social Media Strip -->
                <div class="pt-6 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                    <div class="flex items-center gap-2 text-center sm:text-left">
                        <i class="ph-fill ph-map-pin text-jacos-blue text-base shrink-0"></i>
                        <span>Jl. Swadaya Raya No.2, Duren Sawit, Jakarta Timur 13440</span>
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0">
                        <button type="button" onclick="window.location.reload()" class="px-4 py-2 rounded-xl bg-jacos-blue/10 hover:bg-jacos-blue text-jacos-blue hover:text-white font-heading font-bold text-xs transition-colors flex items-center gap-1.5">
                            <i class="ph-bold ph-arrows-clockwise"></i>
                            <span>Refresh Status</span>
                        </button>
                        <a href="https://instagram.com/jacos.school" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-jacos-gold text-jacos-indigo flex items-center justify-center transition-colors" title="Instagram @jacos.school">
                            <i class="ph-bold ph-instagram-logo text-base"></i>
                        </a>
                        <a href="https://www.youtube.com/@jacos_id" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-jacos-gold text-jacos-indigo flex items-center justify-center transition-colors" title="YouTube @jacos_id">
                            <i class="ph-bold ph-youtube-logo text-base"></i>
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </main>

    <!-- ==========================================================================
         FOOTER COPYRIGHT
         ========================================================================== -->
    <footer class="w-full py-5 px-6 text-center text-xs text-slate-500 relative z-10">
        <p>© 2026 Jakarta Cosmopolite Islamic School (JACOS). Nurturing Faith &bull; Building Character &bull; Inspiring Joyful Learning.</p>
    </footer>

    @includeIf('partials.trilingual')
</body>
</html>