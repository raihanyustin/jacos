<x-filament-widgets::widget>
    <style>
        /* CSS Grid Eksplisit untuk Filament Dashboard agar tidak menumpuk ke bawah */
        .jacos-dash-wrapper {
            display: flex;
            flex-direction: column;
            gap: 1.75rem;
            font-family: 'Inter', sans-serif;
        }

        /* Grid 4 Kartu Berjejer */
        .jacos-kpi-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 1.25rem;
        }
        @media (min-width: 640px) {
            .jacos-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (min-width: 1024px) {
            .jacos-kpi-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        /* Desain Kartu KPI yang Clean & Modern */
        .jacos-kpi-card {
            background-color: #FFFFFF;
            border-radius: 1.25rem;
            padding: 1.35rem 1.5rem;
            border: 1px solid #E2E8F0;
            box-shadow: 0 10px 25px -5px rgba(13, 114, 181, 0.06);
            transition: all 0.25s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-decoration: none !important;
        }
        .jacos-kpi-card:hover {
            border-color: #0D72B5;
            transform: translateY(-3px);
            box-shadow: 0 18px 35px -10px rgba(13, 114, 181, 0.14);
        }

        /* Grid Bawah (Recent Inquiries 7 Kolom & Asset Guideline 5 Kolom) */
        .jacos-bottom-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 1.5rem;
        }
        @media (min-width: 1024px) {
            .jacos-bottom-grid {
                grid-template-columns: repeat(12, minmax(0, 1fr));
            }
            .jacos-col-7 {
                grid-column: span 7 / span 7;
            }
            .jacos-col-5 {
                grid-column: span 5 / span 5;
            }
        }

        .jacos-panel-card {
            background-color: #FFFFFF;
            border-radius: 1.5rem;
            padding: 1.75rem;
            border: 1px solid #E2E8F0;
            box-shadow: 0 10px 25px -5px rgba(13, 114, 181, 0.06);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
    </style>

    <div class="jacos-dash-wrapper">

        <!-- 1. WELCOME BANNER -->
        <div style="background: linear-gradient(90deg, #2F3181 0%, #2F3181 45%, #0D72B5 100%); border: 2px solid #FFD225; border-radius: 1.5rem; padding: 2rem; color: #FFFFFF; box-shadow: 0 20px 40px -15px rgba(47, 49, 129, 0.25); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1.5rem;">
            <div style="max-width: 42rem;">
                <span style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.25rem 0.85rem; border-radius: 9999px; background-color: #FFD225; color: #2F3181; font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: 11px; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 0.75rem;">
                    <i class="ph-fill ph-sparkle"></i>
                    <span>Academic Year 2026 / 2027</span>
                </span>
                <h2 style="font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: 1.65rem; line-height: 1.25; color: #FFFFFF; margin: 0;">
                    Welcome to Jakarta Cosmopolite Islamic School CMS
                </h2>
                <p style="color: rgba(255, 255, 255, 0.85); font-size: 0.9rem; margin-top: 0.5rem; line-height: 1.6;">
                    Manage Celebrating Individuality profiles, academic programs, official news &amp; summit articles, educator job vacancies, and online student admission stages from one unified dashboard.
                </p>
            </div>
            <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                <a href="{{ url('/admin/news/create') }}"
                   style="padding: 0.8rem 1.25rem; border-radius: 0.75rem; background-color: #FFD225; color: #2F3181; font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none; box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.2);">
                    <i class="ph-bold ph-plus-circle" style="font-size: 16px;"></i>
                    <span>New Article</span>
                </a>
                <a href="{{ url('/admin/vacancies') }}"
                   style="padding: 0.8rem 1.25rem; border-radius: 0.75rem; background-color: rgba(255, 255, 255, 0.15); border: 1px solid rgba(255, 255, 255, 0.25); color: #FFFFFF; font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; display: inline-flex; align-items: center; text-decoration: none;">
                    Manage Vacancies
                </a>
            </div>
        </div>

        <!-- 2. EMPAT KARTU KPI BERJEJER (4 COLUMNS HORIZONTAL) -->
        <div class="jacos-kpi-grid">

            <!-- KPI 1: Education Levels -->
            <a href="{{ url('/admin/programs') }}" class="jacos-kpi-card">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.15rem;">
                    <div style="width: 2.75rem; height: 2.75rem; border-radius: 0.85rem; background-color: rgba(13, 114, 181, 0.1); color: #0D72B5; display: flex; align-items: center; justify-content: center;">
                        <i class="ph-fill ph-graduation-cap" style="font-size: 1.4rem;"></i>
                    </div>
                    <span style="padding: 0.25rem 0.75rem; border-radius: 9999px; background-color: #ECFDF5; color: #047857; font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 11px;">
                        + {{ $individualityCount }} Profiles
                    </span>
                </div>
                <div>
                    <span style="display: block; font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 0.06em; color: #64748B;">
                        Education Levels
                    </span>
                    <div style="display: flex; align-items: baseline; justify-content: space-between; margin-top: 0.35rem;">
                        <h3 style="font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: 1.85rem; color: #2F3181; margin: 0;">
                            {{ $programsCount }}
                        </h3>
                        <span style="font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 12px; color: #0D72B5;">
                            Manage &rarr;
                        </span>
                    </div>
                </div>
            </a>

            <!-- KPI 2: Published News -->
            <a href="{{ url('/admin/news') }}" class="jacos-kpi-card">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.15rem;">
                    <div style="width: 2.75rem; height: 2.75rem; border-radius: 0.85rem; background-color: rgba(47, 49, 129, 0.1); color: #2F3181; display: flex; align-items: center; justify-content: center;">
                        <i class="ph-fill ph-newspaper-clipping" style="font-size: 1.4rem;"></i>
                    </div>
                    <span style="padding: 0.25rem 0.75rem; border-radius: 9999px; background-color: rgba(255, 210, 37, 0.3); color: #2F3181; font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 11px;">
                        {{ $featuredNewsCount }} Featured
                    </span>
                </div>
                <div>
                    <span style="display: block; font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 0.06em; color: #64748B;">
                        Published News
                    </span>
                    <div style="display: flex; align-items: baseline; justify-content: space-between; margin-top: 0.35rem;">
                        <h3 style="font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: 1.85rem; color: #2F3181; margin: 0;">
                            {{ $newsCount }}
                        </h3>
                        <span style="font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 12px; color: #0D72B5;">
                            Manage &rarr;
                        </span>
                    </div>
                </div>
            </a>

            <!-- KPI 3: Active Job Openings -->
            <a href="{{ url('/admin/vacancies') }}" class="jacos-kpi-card">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.15rem;">
                    <div style="width: 2.75rem; height: 2.75rem; border-radius: 0.85rem; background-color: #ECFDF5; color: #059669; display: flex; align-items: center; justify-content: center;">
                        <i class="ph-fill ph-briefcase" style="font-size: 1.4rem;"></i>
                    </div>
                    <span style="padding: 0.25rem 0.75rem; border-radius: 9999px; background-color: #D1FAE5; color: #065F46; font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 11px;">
                        Open Vacancy
                    </span>
                </div>
                <div>
                    <span style="display: block; font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 0.06em; color: #64748B;">
                        Active Job Openings
                    </span>
                    <div style="display: flex; align-items: baseline; justify-content: space-between; margin-top: 0.35rem;">
                        <h3 style="font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: 1.85rem; color: #2F3181; margin: 0;">
                            {{ $vacanciesCount }}
                        </h3>
                        <span style="font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 12px; color: #0D72B5;">
                            Manage &rarr;
                        </span>
                    </div>
                </div>
            </a>

            <!-- KPI 4: Admission Leads -->
            <a href="{{ url('/admin/admission-settings') }}" class="jacos-kpi-card">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.15rem;">
                    <div style="width: 2.75rem; height: 2.75rem; border-radius: 0.85rem; background-color: rgba(255, 210, 37, 0.28); color: #2F3181; display: flex; align-items: center; justify-content: center;">
                        <i class="ph-fill ph-user-plus" style="font-size: 1.4rem;"></i>
                    </div>
                    <span style="padding: 0.25rem 0.75rem; border-radius: 9999px; background-color: rgba(13, 114, 181, 0.1); color: #0D72B5; font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 11px;">
                        Intake 2026/2027
                    </span>
                </div>
                <div>
                    <span style="display: block; font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 0.06em; color: #64748B;">
                        Admission Leads
                    </span>
                    <div style="display: flex; align-items: baseline; justify-content: space-between; margin-top: 0.35rem;">
                        <h3 style="font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: 1.85rem; color: #2F3181; margin: 0;">
                            {{ $applicantsCount }}
                        </h3>
                        <span style="font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 12px; color: #0D72B5;">
                            Manage &rarr;
                        </span>
                    </div>
                </div>
            </a>

        </div>

        <!-- 3. BOTTOM GRID: RECENT ADMISSIONS & STANDARD FRAME DIMENSIONS -->
        <div class="jacos-bottom-grid">

            <!-- Kiri: Recent Admission Inquiries (7 Kolom) -->
            <div class="jacos-col-7 jacos-panel-card">
                <div>
                    <div style="display: flex; align-items: center; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #F1F5F9;">
                        <div>
                            <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #0D72B5; font-family: 'Montserrat', sans-serif;">
                                Online Portal
                            </span>
                            <h3 style="font-weight: 800; font-size: 1.1rem; color: #2F3181; font-family: 'Montserrat', sans-serif; margin: 0.15rem 0 0 0;">
                                Recent Admission Inquiries
                            </h3>
                        </div>
                        <a href="{{ url('/admin/applicants') }}" style="font-size: 12px; font-weight: 700; color: #0D72B5; font-family: 'Montserrat', sans-serif; text-decoration: none;">
                            View All &rarr;
                        </a>
                    </div>

                    <div style="margin-top: 0.5rem;">
                        @forelse($recentApplicants as $app)
                            <div style="padding: 0.85rem 0; border-bottom: 1px solid #F8FAFC; display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                                <div>
                                    <p style="font-weight: 700; font-size: 0.875rem; color: #2F3181; font-family: 'Montserrat', sans-serif; margin: 0;">
                                        {{ $app->child_name }} <span style="font-size: 0.75rem; font-weight: 400; color: #94A3B8;">({{ $app->child_age }})</span>
                                    </p>
                                    <p style="font-size: 0.75rem; color: #64748B; margin: 0.2rem 0 0 0;">
                                        Parent: {{ $app->parent_name }} &bull; <strong style="color: #0D72B5;">{{ $app->program_level }}</strong>
                                    </p>
                                </div>
                                <span style="padding: 0.25rem 0.75rem; border-radius: 9999px; background-color: rgba(255, 210, 37, 0.25); color: #2F3181; font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 11px; white-space: nowrap;">
                                    {{ explode(':', $app->stage)[0] ?? 'Stage One' }}
                                </span>
                            </div>
                        @empty
                            <div style="padding: 2.5rem 1rem; text-align: center; font-size: 0.8rem; color: #94A3B8;">
                                Belum ada pendaftar siswa baru yang tercatat.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; font-size: 0.75rem; color: #64748B;">
                    <span>Connected to WhatsApp Hotline: <strong style="color: #2F3181;">+62 821-4000-0477</strong></span>
                    <span style="font-weight: 700; color: #059669; display: inline-flex; align-items: center; gap: 0.35rem; font-family: 'Montserrat', sans-serif;">
                        <span style="width: 8px; height: 8px; border-radius: 9999px; background-color: #10B981; display: inline-block;"></span> Online
                    </span>
                </div>
            </div>

            <!-- Kanan: Standard Frame Dimensions Guide (5 Kolom) -->
            <div class="jacos-col-5 jacos-panel-card">
                <div>
                    <div style="display: flex; align-items: center; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #F1F5F9;">
                        <div>
                            <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #0D72B5; font-family: 'Montserrat', sans-serif;">
                                Asset Guideline
                            </span>
                            <h3 style="font-weight: 800; font-size: 1.1rem; color: #2F3181; font-family: 'Montserrat', sans-serif; margin: 0.15rem 0 0 0;">
                                Standard Frame Dimensions
                            </h3>
                        </div>
                        <i class="ph-fill ph-image-square" style="font-size: 1.5rem; color: #FFD225;"></i>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 0.65rem; margin-top: 1rem; font-size: 0.75rem;">
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.65rem 0.85rem; border-radius: 0.75rem; background-color: #F8FAFC; border: 1px solid #F1F5F9;">
                            <span style="font-weight: 700; color: #2F3181; font-family: 'Montserrat', sans-serif;">Hero Inner Pages</span>
                            <span style="padding: 0.2rem 0.55rem; border-radius: 0.375rem; background-color: rgba(13, 114, 181, 0.1); color: #0D72B5; font-family: monospace; font-weight: 700;">1920x900 px</span>
                        </div>
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.65rem 0.85rem; border-radius: 0.75rem; background-color: #F8FAFC; border: 1px solid #F1F5F9;">
                            <span style="font-weight: 700; color: #2F3181; font-family: 'Montserrat', sans-serif;">Education Levels Card</span>
                            <span style="padding: 0.2rem 0.55rem; border-radius: 0.375rem; background-color: rgba(13, 114, 181, 0.1); color: #0D72B5; font-family: monospace; font-weight: 700;">800x500 px</span>
                        </div>
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.65rem 0.85rem; border-radius: 0.75rem; background-color: #F8FAFC; border: 1px solid #F1F5F9;">
                            <span style="font-weight: 700; color: #2F3181; font-family: 'Montserrat', sans-serif;">Featured Headline News</span>
                            <span style="padding: 0.2rem 0.55rem; border-radius: 0.375rem; background-color: rgba(13, 114, 181, 0.1); color: #0D72B5; font-family: monospace; font-weight: 700;">1536x864 px</span>
                        </div>
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.65rem 0.85rem; border-radius: 0.75rem; background-color: #F8FAFC; border: 1px solid #F1F5F9;">
                            <span style="font-weight: 700; color: #2F3181; font-family: 'Montserrat', sans-serif;">News Article Grid Card</span>
                            <span style="padding: 0.2rem 0.55rem; border-radius: 0.375rem; background-color: rgba(13, 114, 181, 0.1); color: #0D72B5; font-family: monospace; font-weight: 700;">1024x576 px</span>
                        </div>
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.65rem 0.85rem; border-radius: 0.75rem; background-color: #F8FAFC; border: 1px solid #F1F5F9;">
                            <span style="font-weight: 700; color: #2F3181; font-family: 'Montserrat', sans-serif;">Individuality Profile</span>
                            <span style="padding: 0.2rem 0.55rem; border-radius: 0.375rem; background-color: rgba(13, 114, 181, 0.1); color: #0D72B5; font-family: monospace; font-weight: 700;">700x900 px</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</x-filament-widgets::widget>