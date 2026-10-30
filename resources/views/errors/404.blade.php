<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Halaman Tidak Ditemukan | Jakarta Cosmopolite Islamic School (JACOS)</title>
    <link rel="icon" type="image/png" href="{{ asset('Asset/LOGO-JACOS.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@600;700;800;900&display=swap" rel="stylesheet">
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
                            goldLight: '#FFDA50',
                        }
                    },
                    fontFamily: {
                        heading: ['Montserrat', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F4F5F8;
            background-image: url("data:image/svg+xml,%3Csvg width='84' height='84' viewBox='0 0 84 84' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%230D72B5' stroke-width='1.2' stroke-opacity='0.07'%3E%3Cpath d='M42 14L22 22v20c0 16 20 26 20 28 0-2 20-12 20-28V22L42 14z'/%3E%3Ccircle cx='42' cy='34' r='6'/%3E%3Cpath d='M30 48c8-6 16-6 24 0'/%3E%3C/g%3E%3C/svg%3E");
        }
        h1, h2, h3, h4 {
            font-family: 'Montserrat', sans-serif;
        }
        @keyframes floatMascot {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .mascot-float {
            animation: floatMascot 3.2s ease-in-out infinite;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6 selection:bg-jacos-gold selection:text-jacos-indigo">

    <div class="max-w-2xl w-full bg-white rounded-[2.5rem] border-2 border-slate-100 shadow-[0_25px_60px_-15px_rgba(47,49,129,0.16)] overflow-hidden text-center relative">
        <!-- Garis Aksen Atas JACOS -->
        <div class="h-3 w-full bg-gradient-to-r from-jacos-indigo via-jacos-blue to-jacos-gold"></div>

        <div class="p-8 sm:p-14">
            <!-- Logo / Maskot JACOS -->
            <div class="mascot-float w-28 h-28 sm:w-32 sm:h-32 mx-auto rounded-full bg-gradient-to-br from-jacos-indigo to-jacos-blue p-1.5 shadow-xl mb-6">
                <div class="w-full h-full rounded-full bg-white flex items-center justify-center p-3 border-2 border-jacos-gold">
                    <img src="{{ asset('Asset/LOGO-JACOS.png') }}"
                         alt="JACOS Logo"
                         class="w-full h-full object-contain"
                         onerror="this.src='https://placehold.co/160x160/2F3181/FFD225?text=JACOS'">
                </div>
            </div>

            <!-- Badge 404 -->
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-jacos-gold/25 text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-widest mb-3">
                <i class="ph-fill ph-warning-circle text-jacos-blue text-base"></i>
                <span>Error 404 &bull; Page Not Found</span>
            </span>

            <!-- Angka 404 Besar -->
            <h1 class="font-heading font-black text-6xl sm:text-8xl tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-jacos-indigo via-jacos-blue to-jacos-indigo leading-none my-2">
                404
            </h1>

            <!-- Judul & Penjelasan -->
            <h2 class="font-heading font-extrabold text-xl sm:text-2xl text-jacos-indigo mt-3">
                Halaman Tidak Ditemukan
            </h2>
            <p class="text-slate-500 text-sm sm:text-base max-w-md mx-auto mt-3 leading-relaxed">
                Maaf, halaman yang Anda tuju tidak tersedia, telah dipindahkan, atau alamat URL yang dimasukkan tidak tepat.
            </p>

            <!-- Tombol Navigasi -->
            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3.5">
                <a href="{{ url('/') }}"
                   class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-jacos-indigo hover:bg-jacos-blue text-jacos-gold font-heading font-extrabold text-xs uppercase tracking-wider transition-all inline-flex items-center justify-center gap-2 shadow-lg">
                    <i class="ph-bold ph-house text-base"></i>
                    <span>Kembali ke Homepage</span>
                </a>

                <button type="button"
                        onclick="window.history.length > 1 ? window.history.back() : window.location.href='{{ url('/') }}'"
                        class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-jacos-indigo font-heading font-bold text-xs uppercase tracking-wider transition-all inline-flex items-center justify-center gap-2">
                    <i class="ph-bold ph-arrow-left text-base"></i>
                    <span>Halaman Sebelumnya</span>
                </button>
            </div>
        </div>

        <!-- Footer Kecil -->
        <div class="bg-slate-50 px-8 py-4 border-t border-slate-100 text-xs text-slate-400 font-heading font-semibold">
            Jakarta Cosmopolite Islamic School (JACOS)
        </div>
    </div>

</body>
</html>