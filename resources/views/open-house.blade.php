<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    @includeIf('partials.gtm-head')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Open House Registration — Jakarta Cosmopolite Islamic School (JACOS)</title>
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
        .nhs-watermark-bg {
            background-color: #F4F5F8;
            background-image: url("data:image/svg+xml,%3Csvg width='84' height='84' viewBox='0 0 84 84' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%230D72B5' stroke-width='1.2' stroke-opacity='0.07'%3E%3Cpath d='M42 14L22 22v20c0 16 20 26 20 28 0-2 20-12 20-28V22L42 14z'/%3E%3Ccircle cx='42' cy='34' r='6'/%3E%3Cpath d='M30 48c8-6 16-6 24 0'/%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="nhs-watermark-bg selection:bg-jacos-gold selection:text-jacos-indigo min-h-screen flex flex-col justify-between">
    @includeIf('partials.gtm-body')

    <!-- 1. HERO HEADER -->
    <section class="relative w-full pt-12 pb-16 lg:pt-16 lg:pb-20 bg-gradient-to-br from-[#1E205E] via-jacos-indigo to-jacos-blue text-white border-b-4 border-jacos-gold">
        <div class="max-w-[1320px] mx-auto px-6 sm:px-10 lg:px-16">
            <div class="flex items-center justify-between mb-10">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3.5">
                    <img src="{{ asset('Asset/LOGO-JACOS.png') }}" alt="Logo JACOS" class="w-14 h-14 object-contain">
                    <div class="font-heading font-extrabold text-xs sm:text-sm leading-tight">
                        <span>JAKARTA</span><br><span>COSMOPOLITE</span><br><span>ISLAMIC SCHOOL</span>
                    </div>
                </a>

                <div class="flex items-center gap-3">
                    <!-- Trilingual Language Switcher Dropdown -->
                    <div class="relative" id="lang-switcher-container">
                        <button type="button"
                                id="lang-switcher-btn"
                                onclick="document.getElementById('lang-dropdown-menu').classList.toggle('hidden')"
                                class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/30 text-white font-heading font-bold text-xs uppercase tracking-wider backdrop-blur-md transition-all focus:outline-none shadow-sm"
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

                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white/15 hover:bg-white hover:text-jacos-indigo text-white border border-white/30 font-heading font-bold text-xs uppercase tracking-wider transition-all">
                        <i class="ph-bold ph-arrow-left text-base"></i>
                        <span>Kembali ke Homepage</span>
                    </a>
                </div>
            </div>

            <div class="text-center max-w-2xl mx-auto">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-widest mb-4">
                    <i class="ph-fill ph-calendar-check"></i>
                    <span>Official Open House Reservation</span>
                </span>
                <h1 class="font-heading font-extrabold text-3xl sm:text-5xl leading-tight uppercase">
                    JACOS Open House
                </h1>
                <p class="text-white/85 text-sm sm:text-base mt-3 leading-relaxed">
                    Pilih jadwal sesi Open House dan jumlah kehadiran (1 Orang atau 2 Orang). E-Ticket konfirmasi akan langsung dikirimkan otomatis ke alamat email Anda.
                </p>
            </div>
        </div>
    </section>

    <!-- 2. MAIN CONTENT -->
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
                            <a href="{{ route('open-house.ticket.pdf', $ticket['booking_code']) }}" class="w-full py-3.5 px-5 rounded-2xl bg-jacos-indigo hover:bg-jacos-blue text-white font-heading font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 transition-all shadow-md">
                                <i class="ph-bold ph-download-simple text-lg"></i>
                                <span>Download PDF E-Ticket</span>
                            </a>
                        </div>
                    </div>
                    <div class="bg-white/15 border border-white/30 rounded-2xl px-4 py-2 text-center">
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
            <form action="{{ route('open-house.book') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                @csrf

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
                                                    Tersedia {{ $s->remaining_seats }} Kursi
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

                        <button type="submit"
                                class="w-full py-4 px-6 rounded-2xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-sm uppercase tracking-wider shadow-lg transition-all flex items-center justify-center gap-2">
                            <i class="ph-bold ph-paper-plane-tilt text-lg"></i>
                            <span>Konfirmasi &amp; Kirim E-Ticket ke Email</span>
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

    @includeIf('partials.trilingual')
</body>
</html>