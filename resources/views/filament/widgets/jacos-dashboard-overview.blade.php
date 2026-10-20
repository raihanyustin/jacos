<x-filament-widgets::widget>
    <div class="space-y-8">

        <!-- 1. WELCOME BANNER (PERSIS DASHBOARD.HTML) -->
        <div class="rounded-[2rem] p-7 sm:p-10 text-white shadow-xl flex flex-col lg:flex-row lg:items-center justify-between gap-6"
             style="background: linear-gradient(90deg, #2F3181 0%, #2F3181 45%, #0D72B5 100%); border: 2px solid #FFD225;">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full font-extrabold text-[11px] uppercase tracking-wider mb-3"
                      style="background-color: #FFD225; color: #2F3181; font-family: 'Montserrat', sans-serif;">
                    <i class="ph-fill ph-sparkle"></i>
                    <span>Academic Year 2026 / 2027</span>
                </span>
                <h2 class="font-extrabold text-2xl sm:text-3xl leading-tight text-white" style="font-family: 'Montserrat', sans-serif;">
                    Welcome to Jakarta Cosmopolite Islamic School CMS
                </h2>
                <p class="text-white/85 text-sm sm:text-base mt-2 leading-relaxed">
                    Manage Celebrating Individuality profiles, academic programs, official news &amp; summit articles, educator job vacancies, and online student admission stages from one unified dashboard.
                </p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="{{ url('/admin/news/create') }}"
                   class="px-5 py-3.5 rounded-xl font-extrabold text-xs uppercase tracking-wider shadow-lg transition-all flex items-center gap-2"
                   style="background-color: #FFD225; color: #2F3181; font-family: 'Montserrat', sans-serif;">
                    <i class="ph-bold ph-plus-circle text-base"></i>
                    <span>New Article</span>
                </a>
                <a href="{{ url('/admin/vacancies') }}"
                   class="px-5 py-3.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold text-xs uppercase tracking-wider transition-all"
                   style="font-family: 'Montserrat', sans-serif;">
                    Manage Vacancies
                </a>
            </div>
        </div>

        <!-- 2. EMPAT KARTU KPI SUMMARY (PERSIS DASHBOARD.HTML) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- KPI 1: Programs -->
            <a href="{{ url('/admin/programs') }}" class="bg-white rounded-3xl p-6 shadow-md border border-slate-100 hover:border-[#0D72B5] transition-all group block">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-colors"
                         style="background-color: rgba(13, 114, 181, 0.1); color: #0D72B5;">
                        <i class="ph-fill ph-graduation-cap text-2xl"></i>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[11px]" style="font-family: 'Montserrat', sans-serif;">
                        + {{ $individualityCount }} Profiles
                    </span>
                </div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400" style="font-family: 'Montserrat', sans-serif;">Education Levels</span>
                <div class="flex items-baseline justify-between mt-1">
                    <h3 class="font-extrabold text-3xl" style="color: #2F3181; font-family: 'Montserrat', sans-serif;">{{ $programsCount }}</h3>
                    <span class="text-xs font-bold group-hover:underline" style="color: #0D72B5; font-family: 'Montserrat', sans-serif;">Manage &rarr;</span>
                </div>
            </a>

            <!-- KPI 2: News & Articles -->
            <a href="{{ url('/admin/news') }}" class="bg-white rounded-3xl p-6 shadow-md border border-slate-100 hover:border-[#0D72B5] transition-all group block">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-colors"
                         style="background-color: rgba(47, 49, 129, 0.1); color: #2F3181;">
                        <i class="ph-fill ph-newspaper-clipping text-2xl"></i>
                    </div>
                    <span class="px-2.5 py-1 rounded-full font-bold text-[11px]"
                          style="background-color: rgba(255, 210, 37, 0.35); color: #2F3181; font-family: 'Montserrat', sans-serif;">
                        {{ $featuredNewsCount }} Featured
                    </span>
                </div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400" style="font-family: 'Montserrat', sans-serif;">Published News</span>
                <div class="flex items-baseline justify-between mt-1">
                    <h3 class="font-extrabold text-3xl" style="color: #2F3181; font-family: 'Montserrat', sans-serif;">{{ $newsCount }}</h3>
                    <span class="text-xs font-bold group-hover:underline" style="color: #0D72B5; font-family: 'Montserrat', sans-serif;">Manage &rarr;</span>
                </div>
            </a>

            <!-- KPI 3: Career Vacancies -->
            <a href="{{ url('/admin/vacancies') }}" class="bg-white rounded-3xl p-6 shadow-md border border-slate-100 hover:border-[#0D72B5] transition-all group block">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center transition-colors">
                        <i class="ph-fill ph-briefcase text-2xl"></i>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[11px]" style="font-family: 'Montserrat', sans-serif;">
                        Open Vacancy
                    </span>
                </div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400" style="font-family: 'Montserrat', sans-serif;">Active Job Openings</span>
                <div class="flex items-baseline justify-between mt-1">
                    <h3 class="font-extrabold text-3xl" style="color: #2F3181; font-family: 'Montserrat', sans-serif;">{{ $vacanciesCount }}</h3>
                    <span class="text-xs font-bold group-hover:underline" style="color: #0D72B5; font-family: 'Montserrat', sans-serif;">Manage &rarr;</span>
                </div>
            </a>

            <!-- KPI 4: Admission Applicants -->
            <a href="{{ url('/admin/admission-settings') }}" class="bg-white rounded-3xl p-6 shadow-md border border-slate-100 hover:border-[#0D72B5] transition-all group block">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-colors"
                         style="background-color: rgba(255, 210, 37, 0.3); color: #2F3181;">
                        <i class="ph-fill ph-user-plus text-2xl"></i>
                    </div>
                    <span class="px-2.5 py-1 rounded-full font-bold text-[11px]"
                          style="background-color: rgba(13, 114, 181, 0.1); color: #0D72B5; font-family: 'Montserrat', sans-serif;">
                        Intake 2026/2027
                    </span>
                </div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400" style="font-family: 'Montserrat', sans-serif;">Admission Leads</span>
                <div class="flex items-baseline justify-between mt-1">
                    <h3 class="font-extrabold text-3xl" style="color: #2F3181; font-family: 'Montserrat', sans-serif;">{{ $applicantsCount }}</h3>
                    <span class="text-xs font-bold group-hover:underline" style="color: #0D72B5; font-family: 'Montserrat', sans-serif;">Manage &rarr;</span>
                </div>
            </a>

        </div>

        <!-- 3. BOTTOM GRID: RECENT ADMISSIONS & STANDARD FRAME DIMENSIONS -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <!-- Kiri: Recent Admission Inquiries (7 Kolom) -->
            <div class="lg:col-span-7 bg-white rounded-3xl p-7 shadow-md border border-slate-100 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-5 border-b border-slate-100">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-widest" style="color: #0D72B5; font-family: 'Montserrat', sans-serif;">Online Portal</span>
                            <h3 class="font-extrabold text-lg" style="color: #2F3181; font-family: 'Montserrat', sans-serif;">Recent Admission Inquiries</h3>
                        </div>
                        <a href="{{ url('/admin/applicants') }}" class="text-xs font-bold hover:underline" style="color: #0D72B5; font-family: 'Montserrat', sans-serif;">
                            View All &rarr;
                        </a>
                    </div>

                    <div class="divide-y divide-slate-100 mt-2">
                        @forelse($recentApplicants as $app)
                            <div class="py-3.5 flex items-center justify-between gap-4">
                                <div>
                                    <p class="font-bold text-sm" style="color: #2F3181; font-family: 'Montserrat', sans-serif;">
                                        {{ $app->child_name }} <span class="text-xs font-normal text-slate-400">({{ $app->child_age }})</span>
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        Parent: {{ $app->parent_name }} &bull; <strong style="color: #0D72B5;">{{ $app->program_level }}</strong>
                                    </p>
                                </div>
                                <span class="px-3 py-1 rounded-full font-bold text-[11px] shrink-0"
                                      style="background-color: rgba(255, 210, 37, 0.25); color: #2F3181; font-family: 'Montserrat', sans-serif;">
                                    {{ explode(':', $app->stage)[0] ?? 'Stage One' }}
                                </span>
                            </div>
                        @empty
                            <div class="py-8 text-center text-xs text-slate-400">
                                Belum ada pendaftar siswa baru yang tercatat.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span>Connected to WhatsApp Hotline: <strong>+62 821-4000-0477</strong></span>
                    <span class="font-bold text-emerald-600 flex items-center gap-1.5" style="font-family: 'Montserrat', sans-serif;">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Online
                    </span>
                </div>
            </div>

            <!-- Kanan: Standard Frame Dimensions Guide (5 Kolom) -->
            <div class="lg:col-span-5 bg-white rounded-3xl p-7 shadow-md border border-slate-100">
                <div class="flex items-center justify-between pb-5 border-b border-slate-100">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-widest" style="color: #0D72B5; font-family: 'Montserrat', sans-serif;">Asset Guideline</span>
                        <h3 class="font-extrabold text-lg" style="color: #2F3181; font-family: 'Montserrat', sans-serif;">Standard Frame Dimensions</h3>
                    </div>
                    <i class="ph-fill ph-image-square text-2xl" style="color: #FFD225;"></i>
                </div>

                <ul class="space-y-3 mt-5 text-xs">
                    <li class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="font-bold" style="color: #2F3181; font-family: 'Montserrat', sans-serif;">Hero Inner Pages (Programs/Career/Admission)</span>
                        <span class="px-2.5 py-1 rounded font-mono font-bold" style="background-color: rgba(13, 114, 181, 0.1); color: #0D72B5;">1920x900 px</span>
                    </li>
                    <li class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="font-bold" style="color: #2F3181; font-family: 'Montserrat', sans-serif;">Education Levels Card Thumbnail</span>
                        <span class="px-2.5 py-1 rounded font-mono font-bold" style="background-color: rgba(13, 114, 181, 0.1); color: #0D72B5;">800x500 px</span>
                    </li>
                    <li class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="font-bold" style="color: #2F3181; font-family: 'Montserrat', sans-serif;">Featured Headline News Image</span>
                        <span class="px-2.5 py-1 rounded font-mono font-bold" style="background-color: rgba(13, 114, 181, 0.1); color: #0D72B5;">1536x864 px</span>
                    </li>
                    <li class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="font-bold" style="color: #2F3181; font-family: 'Montserrat', sans-serif;">News Article Grid Card</span>
                        <span class="px-2.5 py-1 rounded font-mono font-bold" style="background-color: rgba(13, 114, 181, 0.1); color: #0D72B5;">1024x576 px</span>
                    </li>
                    <li class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="font-bold" style="color: #2F3181; font-family: 'Montserrat', sans-serif;">Celebrating Individuality Profile</span>
                        <span class="px-2.5 py-1 rounded font-mono font-bold" style="background-color: rgba(13, 114, 181, 0.1); color: #0D72B5;">700x900 px</span>
                    </li>
                </ul>
            </div>

        </div>

    </div>
</x-filament-widgets::widget>