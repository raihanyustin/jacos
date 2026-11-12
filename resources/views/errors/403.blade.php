<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    @includeIf('partials.gtm-head')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Access Forbidden — Jakarta Cosmopolite Islamic School (JACOS)</title>
    <link rel="icon" type="image/png" href="{{ asset('Asset/LOGO-JACOS.png') }}">

    <!-- Fonts: Montserrat, Inter & IBM Plex Sans Arabic -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Inter:wght@400;500;600&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Tailwind CSS -->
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
                        'editorial': '0 24px 48px -15px rgba(13, 114, 181, 0.16)',
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Inter', sans-serif; color: #1E293B; background-color: #F4F5F8; }
        h1, h2, h3, h4 { font-family: 'Montserrat', sans-serif; }
        .nhs-watermark-bg {
            background-color: #F4F5F8;
            background-image: url("data:image/svg+xml,%3Csvg width='84' height='84' viewBox='0 0 84 84' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%230D72B5' stroke-width='1.2' stroke-opacity='0.07'%3E%3Cpath d='M42 14L22 22v20c0 16 20 26 20 28 0-2 20-12 20-28V22L42 14z'/%3E%3Ccircle cx='42' cy='34' r='6'/%3E%3Cpath d='M30 48c8-6 16-6 24 0'/%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="nhs-watermark-bg min-h-screen flex flex-col justify-between selection:bg-jacos-gold selection:text-jacos-indigo">
    @includeIf('partials.gtm-body')

    <!-- 1. TOP BAR BRANDING -->
    <header class="w-full py-5 px-6 sm:px-10 lg:px-16 bg-gradient-to-r from-[#1E205E] via-jacos-indigo to-jacos-blue border-b-4 border-jacos-gold shadow-md">
        <div class="max-w-[1360px] mx-auto flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3.5 group">
                <img src="{{ asset('Asset/LOGO-JACOS.png') }}" alt="Logo JACOS" class="w-12 h-12 sm:w-14 sm:h-14 object-contain transition-transform duration-300 group-hover:scale-105">
                <div class="flex flex-col justify-center leading-[1.12] tracking-wide font-heading font-extrabold text-white text-xs sm:text-sm">
                    <span>JAKARTA</span>
                    <span>COSMOPOLITE</span>
                    <span>ISLAMIC SCHOOL</span>
                </div>
            </a>

            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/15 hover:bg-jacos-gold text-white hover:text-jacos-indigo border border-white/25 font-heading font-bold text-xs uppercase tracking-wider transition-all">
                <i class="ph-bold ph-house text-sm"></i>
                <span>Homepage</span>
            </a>
        </div>
    </header>

    <!-- 2. MAIN 403 FORBIDDEN CARD -->
    <main class="flex-1 flex items-center justify-center px-6 py-12">
        <div class="max-w-2xl w-full bg-white rounded-[2.25rem] shadow-editorial border-2 border-jacos-gold overflow-hidden relative">
            
            <!-- Top Accent Banner -->
            <div class="bg-gradient-to-br from-[#1E205E] via-jacos-indigo to-jacos-blue px-8 py-10 text-center text-white relative overflow-hidden">
                <div class="pointer-events-none absolute -top-16 -left-16 w-56 h-56 rounded-full bg-jacos-blue/30 blur-2xl"></div>
                <div class="pointer-events-none absolute -bottom-16 -right-16 w-56 h-56 rounded-full bg-jacos-gold/20 blur-2xl"></div>

                <!-- Icon Lock / Shield Warning -->
                <div class="w-20 h-20 rounded-3xl bg-jacos-gold text-jacos-indigo flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <i class="ph-fill ph-shield-warning text-5xl"></i>
                </div>

                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-white/15 border border-white/25 text-jacos-gold font-heading font-extrabold text-xs uppercase tracking-widest">
                    HTTP Error 403 &bull; Forbidden
                </span>

                <h1 class="font-heading font-extrabold text-2xl sm:text-4xl mt-3 uppercase tracking-tight">
                    Akses Dibatasi
                </h1>
                <p class="text-white/85 text-xs sm:text-sm mt-1.5 font-medium">
                    Access to this page or resource is restricted
                </p>
            </div>

            <!-- Card Body Content -->
            <div class="p-8 sm:p-10 text-center space-y-6">
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    Maaf, akun Anda saat ini tidak memiliki izin (*permission*) untuk mengakses halaman atau menu yang dituju.
                </p>

                <!-- Informasi Akun & Role Jika Sedang Login -->
                @auth
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/90 flex flex-col sm:flex-row items-center justify-between gap-3 text-left">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-jacos-indigo/10 text-jacos-indigo flex items-center justify-center shrink-0">
                                <i class="ph-fill ph-user-circle text-2xl"></i>
                            </div>
                            <div>
                                <span class="block text-[11px] font-heading font-bold uppercase tracking-wider text-slate-400">Login Sebagai</span>
                                <strong class="font-heading font-extrabold text-sm text-jacos-indigo">{{ auth()->user()->name }}</strong>
                                <span class="block text-xs text-slate-500">{{ auth()->user()->email }}</span>
                            </div>
                        </div>

                        <div class="px-3.5 py-1.5 rounded-xl bg-jacos-gold/25 border border-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider shrink-0">
                            Role: {{ ucwords(str_replace('_', ' ', auth()->user()->role ?? 'User')) }}
                        </div>
                    </div>
                @endauth

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3.5 pt-2">
                    <a href="javascript:history.back()"
                       class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider transition-all inline-flex items-center justify-center gap-2">
                        <i class="ph-bold ph-arrow-left text-base"></i>
                        <span>Halaman Sebelumnya</span>
                    </a>

                    @auth
                        <a href="{{ url('/admin') }}"
                           class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-jacos-indigo hover:bg-jacos-blue text-white font-heading font-extrabold text-xs uppercase tracking-wider shadow-md transition-all inline-flex items-center justify-center gap-2">
                            <i class="ph-bold ph-squares-four text-jacos-gold text-base"></i>
                            <span>Dashboard Admin</span>
                        </a>
                    @endauth

                    <a href="{{ url('/') }}"
                       class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider shadow-md transition-all inline-flex items-center justify-center gap-2">
                        <i class="ph-bold ph-house text-base"></i>
                        <span>Ke Beranda Utama</span>
                    </a>
                </div>

                <div class="pt-4 border-t border-slate-100 text-xs text-slate-400">
                    Jika Anda merasa seharusnya memiliki akses ke menu ini, silakan hubungi <strong>Super Admin IT JACOS</strong>.
                </div>
            </div>

        </div>
    </main>

    <!-- 3. FOOTER -->
    <footer class="bg-[#1E205E] text-white py-6 border-t-4 border-jacos-gold">
        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 flex flex-col sm:flex-row items-center justify-between text-xs text-white/70 gap-3">
            <p>© 2026 Jakarta Cosmopolite Islamic School (JACOS). All Rights Reserved.</p>
            <span>Security &amp; Role Access Control System</span>
        </div>
    </footer>

    @includeIf('partials.trilingual')
</body>
</html>