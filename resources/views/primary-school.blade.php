<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    @includeIf('partials.gtm-head')
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-TR3S39XZ"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Primary School | Jakarta Cosmopolite Islamic School (JACOS)</title>
    <meta name="description" content="JACOS Primary, Duren Sawit, East Jakarta. Primary Islamic school with an integrated national, Cambridge and Islamic curriculum. Admissions 2027/2028 now open.">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <link rel="icon" type="image/png" href="{{ asset('Asset/LOGO-JACOS.png') }}">

    <!-- ==========================================================================
         01. BRAND GUIDELINE TYPOGRAPHY (JACOS 2026)
         - Primary / Headings / Navigation / Buttons: Montserrat (500, 600, 700, 800)
         - Secondary / Body Copy / Descriptions: Inter (400, 500, 600)
         ========================================================================== -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:ital,wght@0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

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
                            blue: '#0D72B5',
                            blueLight1: '#3D8EC5',
                            blueLight2: '#6DAAD3',
                            blueLight3: '#9EC6E1',
                            indigo: '#2F3181',
                            indigoLight1: '#484A92',
                            indigoLight2: '#5E5FA0',
                            indigoLight3: '#7474AD',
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
         03. CUSTOM CSS (JACOS 2026 UNIFIED DESIGN SYSTEM FOR PRIMARY LANDING)
         ========================================================================== -->
    <style>
        :root {
            --blue: #0D72B5;
            --blue-soft: #3D8EC5;
            --navy: #2F3181;
            --navy-900: #1E205E;
            --yellow: #FFD225;
            --green: #059669;
            --text: #475569;
            --muted: #64748B;
            --line: #E2E8F0;
            --soft: #F4F5F8;
            --tint: #EFF6FF;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            color: #1E293B;
            background-color: #FFFFFF;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }
        img { display: block; max-width: 100%; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; cursor: pointer; border: 0; background: none; color: inherit; }
        h1, h2, h3, h4, h5, h6, .h2, .btn, .eyebrow, .tag, .pill-loc, .hero-badge, .video-meta {
            font-family: 'Montserrat', sans-serif;
        }
        h1, h2, h3 { color: var(--navy); line-height: 1.2; }

        /* A. NAVBAR & LOGO SAFE ZONE (STANDAR JACOS 2026) */
        .logo-safe-zone { padding: 0.35rem 0.5rem; }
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
        header.navbar-scrolled .nav-link-underlined::after {
            background-color: rgba(13, 114, 181, 0.28);
        }
        header.navbar-scrolled .nav-link-underlined:hover::after,
        header.navbar-scrolled .nav-link-underlined.active-nav::after {
            height: 2.5px;
            background-color: #0D72B5;
        }

        /* B. CONTAINERS & TYPOGRAPHY */
        .wrap { max-width: 1320px; margin: 0 auto; padding: 0 24px; }
        .wrap-n { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        .icon { width: 20px; height: 20px; flex: none; }
        .h2 {
            font-size: clamp(1.75rem, 3vw, 2.5rem);
            font-weight: 800;
            text-align: center;
            letter-spacing: -0.01em;
            color: var(--navy);
        }
        .h2.w7 { font-weight: 800; font-size: clamp(1.85rem, 3.2vw, 2.65rem); }
        .sub {
            font-family: 'Inter', sans-serif;
            font-size: 16px;
            line-height: 1.7;
            color: var(--text);
            text-align: center;
            margin: 14px auto 0;
            max-width: 720px;
        }

        /* C. BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            height: 48px;
            padding: 0 26px;
            border-radius: 0.9rem;
            font-weight: 800;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .btn:hover { transform: translateY(-3px); }
        .btn-yellow {
            background: var(--yellow);
            color: var(--navy);
            box-shadow: 0 10px 25px -5px rgba(255, 210, 37, 0.45);
        }
        .btn-yellow:hover { background: #FFDA50; }
        .btn-blue {
            background: var(--navy);
            color: #FFFFFF;
            border: 1.5px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 12px 24px -6px rgba(47, 49, 129, 0.35);
        }
        .btn-blue:hover { background: var(--blue); border-color: var(--yellow); }
        .btn-soft {
            background: rgba(255, 255, 255, 0.15);
            color: #FFFFFF;
            border: 1.5px solid rgba(255, 255, 255, 0.35);
            backdrop-filter: blur(8px);
        }
        .btn-soft:hover { background: #FFFFFF; color: var(--navy); }

        /* D. HERO SECTION */
        .hero {
            padding-top: 112px;
            padding-bottom: 44px;
            background: linear-gradient(180deg, #1E205E 0%, #2F3181 58%, #F4F5F8 100%);
            position: relative;
        }
        .hero-card {
            position: relative;
            height: 618px;
            border-radius: 2.25rem;
            overflow: hidden;
            box-shadow: 0 24px 48px -15px rgba(13, 114, 181, 0.28);
            border: 2px solid rgba(255, 210, 37, 0.65);
            display: flex;
            align-items: center;
            background: #1E205E;
        }
        .hero-card > img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .hero-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(30, 32, 94, 0.92) 0%, rgba(47, 49, 129, 0.72) 45%, rgba(13, 114, 181, 0.18) 78%, transparent 100%);
        }
        .hero-body {
            position: relative;
            z-index: 1;
            padding-left: 72px;
            padding-right: 32px;
            width: 100%;
            color: #FFFFFF;
        }
        .pill-loc {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 30px;
            padding: 0 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 210, 37, 0.45);
            backdrop-filter: blur(8px);
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
        }
        .pill-loc svg { width: 13px; height: 13px; color: var(--yellow); }
        .eyebrow {
            margin-top: 16px;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--yellow);
        }
        .hero h1 {
            margin-top: 8px;
            color: #FFFFFF;
            font-size: clamp(1.85rem, 3.3vw, 2.65rem);
            font-weight: 800;
            line-height: 1.18;
            text-transform: uppercase;
        }
        .hero p {
            margin-top: 20px;
            font-size: 15.5px;
            font-weight: 400;
            line-height: 1.65;
            max-width: 510px;
            color: rgba(255, 255, 255, 0.92);
        }
        .hero-cta { margin-top: 32px; display: flex; flex-wrap: wrap; gap: 14px; }
        .hero-badge {
            position: absolute;
            right: 30px;
            bottom: 30px;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 12px;
            height: 54px;
            padding: 0 22px 0 18px;
            border-radius: 999px;
            background: #FFFFFF;
            color: var(--navy);
            border: 2px solid var(--yellow);
            font-weight: 800;
            font-size: 12.5px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.22);
        }
        .hero-badge svg { width: 26px; height: 26px; }

        /* E. HIGHLIGHTS STRIP */
        .highlights {
            margin-top: 24px;
            background: linear-gradient(90deg, #2F3181 0%, #0D72B5 100%);
            border: 2px solid rgba(255, 210, 37, 0.6);
            border-radius: 1.75rem;
            padding: 22px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            box-shadow: 0 24px 48px -15px rgba(13, 114, 181, 0.22);
        }
        .hl {
            display: flex;
            align-items: center;
            gap: 16px;
            min-height: 108px;
            padding: 14px 18px;
            border-radius: 1.25rem;
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(6px);
            color: #FFFFFF;
            transition: transform 0.3s ease, background 0.3s ease;
        }
        .hl:hover { background: rgba(255, 255, 255, 0.16); transform: translateY(-2px); }
        .hl-ic {
            display: grid;
            place-items: center;
            width: 48px;
            height: 48px;
            border-radius: 0.9rem;
            background: var(--yellow);
            color: var(--navy);
            flex: none;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }
        .hl-ic .icon { width: 22px; height: 22px; }
        .hl small {
            display: block;
            font-family: 'Montserrat', sans-serif;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--yellow);
            line-height: 1.3;
        }
        .hl strong {
            display: block;
            font-family: 'Montserrat', sans-serif;
            font-size: 15px;
            font-weight: 800;
            line-height: 1.35;
            margin-top: 2px;
        }
        .hl em {
            display: block;
            font-style: normal;
            font-size: 11.5px;
            font-weight: 500;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.85);
        }

        /* F. GROWING SECTION */
        .growing { padding-top: 90px; }
        .grow {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 48px;
        }
        .grow-card {
            position: relative;
            overflow: hidden;
            border-radius: 1.75rem;
            height: 310px;
            padding: 32px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            box-shadow: 0 24px 48px -15px rgba(13, 114, 181, 0.12);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.35s ease, box-shadow 0.35s ease;
        }
        .grow-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 28px 54px -12px rgba(47, 49, 129, 0.18);
        }
        .grow-card img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .grow-card::after {
            content: "";
            position: absolute;
            inset: 0;
        }
        .grow-card:hover img { transform: scale(1.04); }
        .grow-card h3, .grow-card p { position: relative; z-index: 1; }
        .grow-card h3 { font-size: 24px; font-weight: 800; line-height: 1.25; color: var(--navy); max-width: 210px; }
        .grow-card p { width: 185px; font-size: 13.5px; font-weight: 500; line-height: 1.6; color: #334155; }
        .divider { max-width: 1240px; margin: 80px auto 0; border: 0; border-top: 1px solid #E2E8F0; }

        /* G. WHY JACOS & FACILITIES SECTION */
        .why-sec { padding-top: 80px; }
        .why {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 48px;
        }
        .why-card {
            border-radius: 1.75rem;
            padding: 30px;
            min-height: 275px;
            color: #FFFFFF;
            box-shadow: 0 24px 48px -15px rgba(13, 114, 181, 0.16);
            transition: transform 0.3s ease;
        }
        .why-card:hover { transform: translateY(-6px); }
        .why-card .ic {
            display: grid;
            place-items: center;
            width: 54px;
            height: 54px;
            border-radius: 1rem;
            background: rgba(255, 255, 255, 0.18);
            margin-bottom: 20px;
        }
        .why-card .ic .icon { width: 25px; height: 25px; }
        .why-card h3 { color: inherit; font-size: 19px; font-weight: 800; line-height: 1.35; }
        .why-card p { margin-top: 10px; font-size: 13.5px; line-height: 1.65; }
        .w-blue {
            background: linear-gradient(145deg, #2F3181 0%, #0D72B5 100%);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        .w-blue .ic { color: var(--yellow); }
        .w-blue p { color: rgba(255, 255, 255, 0.85); }
        .w-yellow {
            background: linear-gradient(145deg, #FFD225 0%, #FFDA50 100%);
            color: var(--navy);
            border: 2px solid #FFE47D;
        }
        .w-yellow .ic { background: var(--navy); color: var(--yellow); }
        .w-yellow p { color: #1E293B; font-weight: 500; }
        .w-green {
            background: linear-gradient(145deg, #064E3B 0%, #047857 100%);
            border: 1px solid rgba(110, 231, 183, 0.3);
        }
        .w-green p { font-size: 14px; line-height: 1.65; margin-top: 8px; color: rgba(255, 255, 255, 0.9); }

        .fac-title { margin-top: 64px; font-size: 28px; font-weight: 800; color: var(--navy); }
        .fac {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-top: 40px;
        }
        .fac-card {
            border-radius: 1.5rem;
            overflow: hidden;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            box-shadow: 0 20px 40px -15px rgba(13, 114, 181, 0.10);
            transition: all 0.3s ease;
        }
        .fac-card:hover {
            transform: translateY(-5px);
            border-color: var(--blue);
            box-shadow: 0 24px 48px -15px rgba(13, 114, 181, 0.20);
        }
        .fac-card img { height: 185px; width: 100%; object-fit: cover; }
        .fac-card h3 {
            height: 68px;
            display: flex;
            align-items: center;
            padding: 0 20px;
            font-size: 15px;
            font-weight: 800;
            color: var(--navy);
        }

        /* H. STRONG START BANNER */
        .strong { padding-top: 72px; padding-bottom: 56px; }
        .strong .sub { margin-top: 8px; max-width: 520px; }
        .strong-banner {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 1120px;
            max-width: 100%;
            min-height: 500px;
            margin: 34px auto 0;
            padding: 48px 56px;
            border-radius: 2rem;
            overflow: hidden;
            border: 2px solid var(--yellow);
            box-shadow: 0 24px 48px -15px rgba(47, 49, 129, 0.25);
            color: #FFFFFF;
        }
        .strong-banner img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* I. ADMISSION JOURNEY & WATERMARK PATTERN */
        .journey, .life, .parents, .articles {
            background-color: #F4F5F8;
            background-image: url("data:image/svg+xml,%3Csvg width='84' height='84' viewBox='0 0 84 84' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%230D72B5' stroke-width='1.2' stroke-opacity='0.07'%3E%3Cpath d='M42 14L22 22v20c0 16 20 26 20 28 0-2 20-12 20-28V22L42 14z'/%3E%3Ccircle cx='42' cy='34' r='6'/%3E%3Cpath d='M30 48c8-6 16-6 24 0'/%3E%3C/g%3E%3C/svg%3E");
        }
        .journey { padding: 84px 0 90px; border-top: 1px solid #E2E8F0; }
        .journey .sub { margin-top: 10px; font-size: 16px; }
        .steps {
            position: relative;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 24px;
            margin-top: 40px;
            align-items: start;
        }
        .steps-line { position: absolute; left: 0; top: 0; width: 100%; height: 200px; pointer-events: none; }
        .step { position: relative; display: flex; flex-direction: column; align-items: center; text-align: center; }
        .step-ic {
            position: relative;
            z-index: 1;
            display: grid;
            place-items: center;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--blue);
            color: #FFFFFF;
            box-shadow: 0 0 0 4px #FFFFFF, 0 10px 20px rgba(13, 114, 181, 0.28);
        }
        .step-ic .icon { width: 22px; height: 22px; }
        .step-ic b {
            position: absolute;
            top: -8px;
            right: -12px;
            min-width: 26px;
            height: 18px;
            line-height: 18px;
            text-align: center;
            background: var(--yellow);
            color: var(--navy);
            font-size: 10.5px;
            font-weight: 800;
            border-radius: 999px;
            padding: 0 6px;
        }
        .step-box {
            position: relative;
            z-index: 1;
            margin-top: 22px;
            background: #FFFFFF;
            border-radius: 1.25rem;
            border: 1px solid #E2E8F0;
            padding: 20px 16px;
            box-shadow: 0 16px 32px -12px rgba(13, 114, 181, 0.12);
            width: 100%;
        }
        .step-box h3 { font-size: 15.5px; font-weight: 800; line-height: 1.35; color: var(--navy); }
        .step-box p { margin-top: 8px; font-size: 12.8px; line-height: 1.6; color: var(--muted); }
        .step.key .step-ic { width: 62px; height: 62px; background: var(--navy); border: 2px solid var(--yellow); }
        .step.key .step-box {
            margin-top: 20px;
            border: 2px solid var(--blue);
            box-shadow: 0 20px 40px -12px rgba(47, 49, 129, 0.18);
        }
        .tag {
            display: inline-block;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--navy);
            background: var(--yellow);
            padding: 3px 10px;
            border-radius: 999px;
            margin-bottom: 6px;
        }
        .s1 { margin-top: 12.5px; }
        .s2 { margin-top: 65.5px; }
        .s3 { margin-top: 0; }
        .s4 { margin-top: 72.5px; }
        .s5 { margin-top: 27.5px; }

        /* J. WAVES & BLUE BANDS (TOUR & SPACES) */
        .wave { display: block; width: 100%; height: 56px; color: #0D72B5; }
        .wave path { fill: #0D72B5 !important; }
        .band {
            background: linear-gradient(180deg, #0D72B5 0%, #2F3181 50%, #0D72B5 100%);
            color: #FFFFFF;
        }
        .wave + .band, .band + .wave { margin-top: -1px; }
        .band h2 { color: #FFFFFF; }
        .band .sub { color: rgba(255, 255, 255, 0.88); }

        .tour { padding: 68px 0 94px; }
        .tour .h2 { font-size: clamp(1.85rem, 3vw, 2.5rem); font-weight: 800; text-transform: uppercase; }
        .tour .sub { margin-top: 12px; font-size: 16.5px; }
        .tour-grid {
            display: grid;
            grid-template-columns: repeat(2, 440px);
            justify-content: center;
            gap: 32px;
            margin-top: 48px;
        }
        .video-card {
            display: block;
            background: #FFFFFF;
            border-radius: 1.5rem;
            border: 2px solid rgba(255, 210, 37, 0.55);
            overflow: hidden;
            box-shadow: 0 24px 48px -12px rgba(0, 0, 0, 0.28);
            transition: transform 0.3s ease;
            cursor: pointer;
        }
        .video-card:hover { transform: translateY(-5px); }
        .video-thumb { position: relative; height: 248px; overflow: hidden; }
        .video-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .play {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            display: grid;
            place-items: center;
            width: 62px;
            height: 62px;
            border-radius: 50%;
            background: var(--yellow);
            color: var(--navy);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            transition: transform 0.25s ease;
        }
        .play .icon { width: 22px; height: 22px; }
        .video-card:hover .play, .featured-video:hover .play { transform: translate(-50%, -50%) scale(1.1); }
        [data-yt] { background: #000; }
        [data-yt] iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; z-index: 2; opacity: 0; transition: opacity 0.4s; }
        [data-yt].playing iframe { opacity: 1; }
        .video-meta {
            display: flex;
            align-items: center;
            gap: 14px;
            height: 76px;
            padding: 0 24px;
            color: var(--navy);
            font-weight: 800;
            font-size: 17px;
        }
        .video-meta i {
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(13, 114, 181, 0.12);
            color: var(--blue);
            flex: none;
        }
        .video-meta i .icon { width: 12px; height: 12px; }

        /* K. EXPLORE STUDENT LIFE CAROUSEL */
        .life { padding: 88px 0 0; }
        .life-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; }
        .life-head h2 { font-size: clamp(1.85rem, 3vw, 2.5rem); font-weight: 800; line-height: 1.2; color: var(--navy); }
        .life-head p { margin-top: 10px; max-width: 625px; font-size: 16px; line-height: 1.65; color: var(--text); }
        .arrows { display: flex; gap: 12px; margin-bottom: -4px; }
        .arrow {
            display: grid;
            place-items: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #FFFFFF;
            color: var(--navy);
            border: 1px solid #E2E8F0;
            box-shadow: 0 8px 20px rgba(47, 49, 129, 0.08);
            transition: all 0.25s ease;
        }
        .arrow .icon { width: 18px; height: 18px; }
        .arrow:hover { background: var(--navy); color: var(--yellow); border-color: var(--navy); }
        .carousel {
            display: grid;
            grid-auto-flow: column;
            grid-auto-columns: calc((100% - 48px) / 3);
            gap: 24px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scrollbar-width: none;
            margin-top: 42px;
            padding-bottom: 12px;
        }
        .carousel::-webkit-scrollbar { display: none; }
        .life-card {
            scroll-snap-align: start;
            background: #FFFFFF;
            border-radius: 1.5rem;
            border: 1px solid #E2E8F0;
            overflow: hidden;
            box-shadow: 0 20px 40px -15px rgba(13, 114, 181, 0.10);
            transition: transform 0.3s ease;
        }
        .life-card:hover { transform: translateY(-4px); border-color: var(--blue); }
        .life-card img { width: 100%; height: 254px; object-fit: cover; }
        .life-card div { padding: 24px; }
        .life-card h3 { font-size: 18.5px; font-weight: 800; line-height: 1.35; color: var(--navy); }
        .life-card p { margin-top: 8px; font-size: 13.5px; line-height: 1.65; color: var(--muted); }
        .dots { display: flex; justify-content: center; gap: 8px; padding: 32px 0 0; }
        .dots button { width: 10px; height: 10px; border-radius: 50%; background: #CBD5E1; transition: all 0.25s; }
        .dots button.on { width: 28px; border-radius: 999px; background: var(--blue); }
        .life-end { height: 96px; }

        /* L. SPACES / FILTERABLE GALLERY */
        .spaces { padding: 96px 0 110px; }
        .spaces-head { display: grid; grid-template-columns: 1.35fr 1fr; align-items: end; gap: 24px; }
        .spaces-head h2 { font-size: clamp(1.85rem, 3vw, 2.5rem); font-weight: 800; line-height: 1.2; max-width: 540px; }
        .spaces-head p { margin-top: 12px; max-width: 610px; font-size: 16px; line-height: 1.65; color: rgba(255, 255, 255, 0.88); }
        .filters { display: flex; flex-wrap: wrap; gap: 8px; justify-content: flex-end; }
        .filters button {
            height: 38px;
            padding: 0 18px;
            border-radius: 999px;
            font-family: 'Montserrat', sans-serif;
            font-size: 12.5px;
            font-weight: 700;
            color: #FFFFFF;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.28);
            transition: all 0.25s ease;
        }
        .filters button:hover { background: rgba(255, 255, 255, 0.22); }
        .filters button.on { background: var(--yellow); border-color: var(--yellow); color: var(--navy); font-weight: 800; }
        .gallery {
            display: grid;
            grid-template-columns: 1.85fr 1fr;
            grid-template-rows: 230px 230px;
            gap: 24px;
            margin-top: 40px;
        }
        .tile {
            position: relative;
            border-radius: 1.75rem;
            border: 1.5px solid rgba(255, 255, 255, 0.22);
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
            margin: 0;
        }
        .tile.big { grid-row: span 2; }
        .tile img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; }
        .tile:hover img { transform: scale(1.05); }
        .tile::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(30, 32, 94, 0.88), rgba(47, 49, 129, 0.28) 42%, transparent 65%);
        }
        .tile figcaption { position: absolute; left: 18px; right: 18px; bottom: 20px; z-index: 1; color: #FFFFFF; }
        .tile figcaption small {
            display: inline-block;
            font-family: 'Montserrat', sans-serif;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.08em;
            color: var(--navy);
            background: var(--yellow);
            padding: 2px 9px;
            border-radius: 999px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        .tile figcaption strong {
            display: block;
            font-family: 'Montserrat', sans-serif;
            font-size: 17px;
            font-weight: 800;
            line-height: 1.3;
        }
        .tile.big figcaption { left: 26px; bottom: 28px; }
        .tile.big figcaption strong { font-size: 26px; font-weight: 800; line-height: 1.25; max-width: 660px; }
        .tile.hide { display: none; }
        .gallery.filtered { grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); grid-template-rows: none; }
        .gallery.filtered .tile { grid-row: auto; height: 260px; }

        /* M. PARENTS TESTIMONIALS */
        .parents { padding: 88px 0 80px; }
        .featured {
            display: grid;
            grid-template-columns: 1.35fr 1fr;
            min-height: 350px;
            background: #FFFFFF;
            border-radius: 1.75rem;
            border: 1px solid #E2E8F0;
            overflow: hidden;
            box-shadow: 0 24px 48px -15px rgba(13, 114, 181, 0.14);
            margin-top: 42px;
        }
        .featured-video { position: relative; display: block; min-height: 280px; cursor: pointer; }
        .featured-video img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        .featured-body { padding: 34px 30px; display: flex; flex-direction: column; }
        .stars { display: flex; gap: 4px; color: #F59E0B; }
        .stars svg { width: 15px; height: 15px; }
        .featured-body .top { display: flex; align-items: center; gap: 10px; }
        .featured-body .tag { margin: 0; }
        .featured-body blockquote {
            margin-top: 16px;
            font-style: italic;
            color: #334155;
            font-size: 15px;
            line-height: 1.65;
            flex: 1;
        }
        .who { border-top: 1px solid var(--line); padding-top: 16px; }
        .who strong { display: block; font-family: 'Montserrat', sans-serif; color: var(--navy); font-size: 15px; font-weight: 800; }
        .who span { display: block; font-size: 12px; color: var(--muted); margin-top: 2px; }
        .reviews { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 26px; }
        .review {
            background: #FFFFFF;
            border-radius: 1.5rem;
            border: 1px solid #E2E8F0;
            padding: 26px;
            min-height: 270px;
            box-shadow: 0 18px 36px -15px rgba(13, 114, 181, 0.10);
            display: flex;
            flex-direction: column;
        }
        .review blockquote {
            margin-top: 14px;
            font-style: italic;
            font-size: 13.5px;
            line-height: 1.65;
            color: #475569;
            flex: 1;
            padding-bottom: 16px;
        }

        /* N. FAQ & STICKY CTA BOX */
        .faq { padding: 84px 0; background: #FFFFFF; border-top: 1px solid #E2E8F0; }
        .faq-grid {
            display: grid;
            grid-template-columns: 1.45fr 1fr;
            justify-content: space-between;
            align-items: start;
            gap: 40px;
            margin-top: 36px;
        }
        .faq-item {
            border: 1px solid #E2E8F0;
            background: #F8FAFC;
            border-radius: 1.25rem;
            margin-bottom: 16px;
            transition: all 0.25s ease;
        }
        .faq-item.open {
            background: #FFFFFF;
            border-color: var(--blue);
            box-shadow: 0 16px 32px -12px rgba(13, 114, 181, 0.14);
        }
        .faq-q {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            text-align: left;
            padding: 22px 24px;
            font-family: 'Montserrat', sans-serif;
            color: var(--navy);
            font-weight: 800;
            font-size: 16px;
            line-height: 1.45;
        }
        .faq-q i {
            display: grid;
            place-items: center;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            color: var(--blue);
            flex: none;
            transition: transform 0.3s ease, background 0.3s ease;
        }
        .faq-q i .icon { width: 14px; height: 14px; }
        .faq-item.open .faq-q { padding-bottom: 16px; color: var(--blue); }
        .faq-item.open .faq-q i { transform: rotate(180deg); background: var(--navy); color: var(--yellow); border-color: var(--navy); }
        .faq-a { display: grid; grid-template-rows: 0fr; transition: grid-template-rows 0.3s ease; }
        .faq-item.open .faq-a { grid-template-rows: 1fr; }
        .faq-a > div { overflow: hidden; }
        .faq-a p {
            margin: 0 24px 24px;
            padding-top: 16px;
            border-top: 1px solid var(--line);
            font-size: 14.5px;
            line-height: 1.65;
            color: var(--text);
        }
        .cta-box {
            position: sticky;
            top: 100px;
            background: linear-gradient(145deg, #2F3181 0%, #0D72B5 100%);
            border: 2px solid var(--yellow);
            border-radius: 2rem;
            padding: 36px 32px 42px;
            color: #FFFFFF;
            box-shadow: 0 24px 48px -15px rgba(47, 49, 129, 0.28);
            overflow: hidden;
        }
        .cta-box::before {
            content: "";
            position: absolute;
            right: 30px;
            top: 0;
            width: 110px;
            height: 150px;
            border-radius: 0 0 20px 20px;
            background: rgba(255, 255, 255, 0.05);
        }
        .cta-box .bar {
            display: block;
            width: 36px;
            height: 6px;
            border-radius: 999px;
            background: var(--yellow);
            margin-bottom: 22px;
        }
        .cta-box h3 { position: relative; color: #FFFFFF; font-size: 23px; font-weight: 800; line-height: 1.3; }
        .cta-box p { position: relative; margin: 12px 0 24px; font-size: 13.5px; line-height: 1.65; color: rgba(255, 255, 255, 0.88); }
        .cta-box .btn { width: 100%; height: 48px; }
        .cta-box .btn + .btn { margin-top: 12px; }

        /* O. ARTICLES SECTION */
        .articles { padding: 80px 0 90px; border-top: 1px solid #E2E8F0; }
        .articles .h2 { text-transform: uppercase; }
        .art-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; margin-top: 44px; }
        .art {
            display: flex;
            flex-direction: column;
            min-height: 490px;
            background: #FFFFFF;
            border-radius: 1.5rem;
            border: 1px solid #E2E8F0;
            overflow: hidden;
            box-shadow: 0 20px 40px -15px rgba(13, 114, 181, 0.10);
            transition: all 0.3s ease;
        }
        .art:hover { transform: translateY(-5px); border-color: var(--blue); }
        .art img { width: 100%; height: 210px; object-fit: cover; }
        .art div { padding: 24px; flex: 1; }
        .art h3 { font-size: 18px; font-weight: 800; line-height: 1.38; color: var(--navy); }
        .art p { margin-top: 12px; font-size: 13.5px; line-height: 1.65; color: var(--muted); }
        .art a.more {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 56px;
            border-top: 1px solid #F1F5F9;
            font-family: 'Montserrat', sans-serif;
            font-size: 12.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--blue);
            transition: background 0.25s, color 0.25s;
        }
        .art a.more:hover { background: var(--navy); color: var(--yellow); }

        /* P. FLOATING WHATSAPP ACTION BUTTON */
        .fab {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 60;
            display: grid;
            place-items: center;
            width: 92px;
            height: 92px;
            border-radius: 50%;
            background: #FFFFFF;
            border: 2px solid var(--yellow);
            box-shadow: 0 15px 35px rgba(47, 49, 129, 0.22);
            transition: transform 0.25s ease;
        }
        .fab:hover { transform: scale(1.06); }
        .fab i {
            display: grid;
            place-items: center;
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: var(--yellow);
            color: var(--navy);
            margin-top: -8px;
        }
        .fab i svg { width: 32px; height: 32px; }
        .fab span {
            position: absolute;
            bottom: 10px;
            font-family: 'Montserrat', sans-serif;
            font-size: 7.5px;
            font-weight: 800;
            color: var(--navy);
            white-space: nowrap;
        }

        /* Scroll Reveal Animation */
        .reveal { opacity: 0; transform: translateY(28px); transition: opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1), transform 0.75s cubic-bezier(0.22, 1, 0.36, 1); }
        .reveal.in { opacity: 1; transform: none; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: #F8FAFC; }
        ::-webkit-scrollbar-thumb { background: #0D72B5; border-radius: 5px; }
        ::-webkit-scrollbar-thumb:hover { background: #2F3181; }

        /* Responsive Adjustments */
        @media (max-width: 1180px) {
            .gallery { grid-template-columns: 1.5fr 1fr; }
            .spaces-head { grid-template-columns: 1.2fr 1fr; gap: 24px; }
            .featured { grid-template-columns: 1.2fr 1fr; }
            .faq-grid { grid-template-columns: 1.35fr 1fr; gap: 32px; }
            .tour-grid { grid-template-columns: repeat(2, minmax(0, 434px)); }
            .hero-card { height: auto; min-height: 520px; }
        }
        @media (max-width: 980px) {
            .hero-body { padding: 40px 32px; }
            .highlights, .why, .reviews, .art-grid, .grow { grid-template-columns: 1fr; }
            .fac { grid-template-columns: repeat(2, 1fr); }
            .steps { grid-template-columns: 1fr; max-width: 480px; margin-left: auto; margin-right: auto; gap: 18px; }
            .steps-line { display: none; }
            .step, .step[class*=" s"] { margin-top: 0; flex-direction: row; text-align: left; align-items: flex-start; gap: 18px; }
            .step-box, .step.key .step-box { margin-top: 0; }
            .carousel { grid-auto-columns: calc((100% - 24px) / 2); }
            .spaces-head, .faq-grid, .featured { grid-template-columns: 1fr; }
            .filters { justify-content: flex-start; margin-top: 12px; }
            .featured { height: auto; }
            .featured-video { min-height: 280px; }
            .cta-box { position: relative; top: 0; }
            .fab { width: 68px; height: 68px; }
            .fab i { width: 48px; height: 48px; margin-top: 0; }
            .fab i svg { width: 26px; height: 26px; }
            .fab span { display: none; }
        }
        @media (max-width: 640px) {
            .wrap, .wrap-n { padding: 0 16px; }
            .hero { padding-top: 96px; }
            .hero-card { flex-direction: column; align-items: stretch; background: #1E205E; }
            .hero-card > img { position: relative; height: 260px; object-position: 70% center; }
            .hero-card::after { background: linear-gradient(to bottom, transparent 140px, #1E205E 255px); }
            .hero-body { padding: 12px 22px 30px; }
            .hero h1 br { display: none; }
            .hero-cta .btn { flex: 1 1 100%; }
            .hero-badge { top: 16px; right: 16px; bottom: auto; height: 40px; font-size: 11.5px; padding: 0 14px 0 10px; }
            .tour-grid, .fac, .gallery, .gallery.filtered { grid-template-columns: 1fr; grid-template-rows: none; }
            .tile, .tile.big { grid-row: auto; height: 230px; }
            .life-head { flex-direction: column; align-items: flex-start; }
            .carousel { grid-auto-columns: 88%; }
            .strong-banner { padding: 32px 24px; flex-direction: column; text-align: center; gap: 20px; }
        }
    </style>
</head>
<body class="selection:bg-jacos-gold selection:text-jacos-indigo">
    @includeIf('partials.gtm-body')

    <!-- SVG ICON DEFINITIONS -->
    <svg width="0" height="0" style="position:absolute" aria-hidden="true">
        <defs>
            <symbol id="i-wa" viewBox="0 0 24 24"><path fill="currentColor" d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2Zm5.82 14.01c-.25.69-1.44 1.32-1.99 1.36-.51.05-.99.24-3.33-.69-2.82-1.11-4.6-3.99-4.74-4.18-.14-.18-1.13-1.5-1.13-2.86 0-1.36.71-2.03.97-2.31.25-.28.55-.35.74-.35l.53.01c.17.01.4-.06.62.48.25.6.83 2.06.9 2.21.07.15.12.32.02.51-.09.18-.14.3-.28.46-.14.16-.29.36-.42.48-.14.14-.28.29-.12.57.16.28.72 1.19 1.55 1.93 1.07.95 1.96 1.25 2.24 1.39.28.14.44.12.6-.07.16-.18.69-.81.88-1.09.18-.28.37-.23.62-.14.25.09 1.6.76 1.88.9.28.14.46.21.53.32.07.12.07.67-.18 1.36Z"/></symbol>
            <symbol id="i-pin" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></symbol>
            <symbol id="i-book" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2zM22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/></symbol>
            <symbol id="i-heart" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" d="M19.5 12.6 12 20l-7.5-7.4A5 5 0 1 1 12 6.1a5 5 0 1 1 7.5 6.5Z"/></symbol>
            <symbol id="i-globe" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/></g></symbol>
            <symbol id="i-users" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="7" r="3"/><circle cx="5" cy="10" r="2.2"/><circle cx="19" cy="10" r="2.2"/><path d="M6.5 20a5.5 5.5 0 0 1 11 0M1.5 19a3.6 3.6 0 0 1 5-3.3M22.5 19a3.6 3.6 0 0 0-5-3.3"/></g></symbol>
            <symbol id="i-building" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M12 6h.01M16 6h.01M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M16 14h.01"/></g></symbol>
            <symbol id="i-monstera" viewBox="0 0 24 24"><path fill="#2a8c47" d="M12 1.5C6.2 1.5 1.5 5.9 1.5 11.4c0 3.6 2 6.7 5 8.4L12 22.5l5.5-2.7c3-1.7 5-4.8 5-8.4 0-5.5-4.7-9.9-10.5-9.9Z"/><path fill="#5cbf6a" d="M12 3.5c-4.6 0-8.4 3.5-8.4 7.9 0 2.9 1.6 5.4 4 6.8L12 20.3V3.5Z"/><path stroke="#fff" stroke-width="1.4" stroke-linecap="round" fill="none" d="M12 21V5M12 8.5 6 5.8M12 12 3.6 10.8M12 15.5 5 16.8M12 8.5l6-2.7M12 12l8.4-1.2M12 15.5l7 1.3"/></symbol>
            <symbol id="i-chat" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 12a8.5 8.5 0 0 1-12.4 7.6L3 21l1.4-5.6A8.5 8.5 0 1 1 21 12Z"/><path d="M8 12h.01M12 12h.01M16 12h.01"/></g></symbol>
            <symbol id="i-file" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8M8 9h2"/></g></symbol>
            <symbol id="i-clip" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/></g></symbol>
            <symbol id="i-mail" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></g></symbol>
            <symbol id="i-cap" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></g></symbol>
            <symbol id="i-play" viewBox="0 0 24 24"><path fill="currentColor" d="M8 5.5v13a1 1 0 0 0 1.5.86l10.5-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5Z"/></symbol>
            <symbol id="i-star" viewBox="0 0 24 24"><path fill="currentColor" d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></symbol>
            <symbol id="i-down" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></symbol>
            <symbol id="i-left" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/></symbol>
            <symbol id="i-right" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></symbol>
            <symbol id="i-menu" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></symbol>
            <symbol id="i-yt" viewBox="0 0 24 24"><path fill="currentColor" d="M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .5 12 31 31 0 0 0 1 16.8a3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.8 31 31 0 0 0-.5-4.8ZM9.8 15.1V8.9l5.7 3.1-5.7 3.1Z"/></symbol>
            <symbol id="i-ig" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor"/></g></symbol>
            <symbol id="i-x" viewBox="0 0 24 24"><path fill="currentColor" d="M17.8 3h3.1l-6.8 7.7L22 21h-6.2l-4.9-6.3L5.3 21H2.2l7.2-8.3L1.8 3h6.4l4.4 5.8L17.8 3Zm-1.1 16.2h1.7L7.4 4.7H5.6l11.1 14.5Z"/></symbol>
            <symbol id="i-tt" viewBox="0 0 24 24"><path fill="currentColor" d="M16.6 2h-3.4v13.4a2.9 2.9 0 1 1-2.9-2.9c.3 0 .6 0 .9.1V9.2a6.3 6.3 0 1 0 5.4 6.2V8.7a8 8 0 0 0 4.7 1.5V6.8a4.7 4.7 0 0 1-4.7-4.8Z"/></symbol>
            <symbol id="i-school" viewBox="0 0 24 24"><path fill="currentColor" d="M12 3 1 9l11 6 9-4.9V17h2V9L12 3Zm-7 9.2V16l7 3.8 7-3.8v-3.8L12 16l-7-3.8Z"/></symbol>
            <symbol id="i-info" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 12a9 9 0 0 1-13.5 7.8L3 21l1.3-4.4A9 9 0 1 1 21 12Z"/><path d="M12 11v5M12 7.5h.01" stroke-width="2.6"/></g></symbol>
        </defs>
    </svg>

    <!-- ==========================================================================
         SECTION 1: NAVBAR (DENGAN DROPDOWN OPEN HOUSE & SCREENING SISWA)
         ========================================================================== -->
    <header id="main-navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-gradient-to-b from-black/80 via-black/40 to-transparent py-4 lg:py-5">
        <div class="relative w-full px-4 sm:px-8 lg:px-10 flex items-center justify-between">

            <!-- 1.1 Pojok Kiri: Logo JACOS -->
            <a href="{{ url('/') }}" class="logo-safe-zone flex items-center gap-3.5 group focus:outline-none shrink-0 z-10" aria-label="Jakarta Cosmopolite Islamic School Home">
                <img src="{{ asset('Asset/LOGO-JACOS.png') }}" alt="Logo JACOS" class="w-14 h-14 sm:w-16 sm:h-16 object-contain transition-transform duration-300 group-hover:scale-105">
                <div id="navbar-logo-text" class="flex flex-col justify-center leading-[1.12] tracking-wide font-heading font-extrabold text-white transition-colors duration-300 text-xs sm:text-sm md:text-[15px]">
                    <span>JAKARTA</span>
                    <span>COSMOPOLITE</span>
                    <span>ISLAMIC SCHOOL</span>
                </div>
            </a>

            <!-- 1.2 Tengah (Center): Menu Navigasi -->
            <nav class="hidden lg:flex items-center justify-center space-x-5 xl:space-x-7 lg:absolute lg:left-1/2 lg:-translate-x-1/2 z-10 whitespace-nowrap" aria-label="Primary Navigation">
                <a href="{{ url('/') }}" data-i18n="nav.home" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Home
                </a>

                <!-- Programs Dropdown (AKTIF) -->
                <div class="relative group">
                    <a href="{{ url('#') }}" class="nav-item nav-link-underlined active-nav text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors inline-flex items-center gap-1.5">
                        <span data-i18n="nav.programs">Programs</span>
                        <i class="ph-bold ph-caret-down text-xs transition-transform duration-300 group-hover:rotate-180"></i>
                    </a>
                    <div class="absolute left-1/2 -translate-x-1/2 top-full pt-4 w-72 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 z-50 whitespace-normal">
                        <div class="bg-white rounded-2xl shadow-editorial border border-slate-100 border-t-4 border-t-jacos-gold p-2.5 space-y-1 text-left">
                            <a href="{{ route('programs.preschool', [], false) }}" class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/item">
                                <div class="w-9 h-9 rounded-xl bg-jacos-blue/10 text-jacos-blue group-hover/item:bg-jacos-blue group-hover/item:text-white flex items-center justify-center shrink-0 transition-colors mt-0.5">
                                    <i class="ph-fill ph-backpack text-lg"></i>
                                </div>
                                <div>
                                    <span data-i18n="nav.preschool_title" class="block font-heading font-extrabold text-xs text-jacos-indigo group-hover/item:text-jacos-blue transition-colors">1. Preschool &amp; Kindergarten</span>
                                    <span data-i18n="nav.preschool_sub" class="block font-body text-[11px] text-slate-500 mt-0.5">Ages 2.5 – 6 Years (P1–P2 &amp; K1–K2)</span>
                                </div>
                            </a>
                            <a href="{{ route('programs.primary', [], false) }}" class="flex items-start gap-3 p-3 rounded-xl bg-slate-50/90 hover:bg-slate-100 transition-colors group/item">
                                <div class="w-9 h-9 rounded-xl bg-jacos-indigo text-jacos-gold flex items-center justify-center shrink-0 transition-colors mt-0.5">
                                    <i class="ph-fill ph-graduation-cap text-lg"></i>
                                </div>
                                <div>
                                    <span data-i18n="nav.primary_title" class="block font-heading font-extrabold text-xs text-jacos-blue transition-colors">2. Primary School</span>
                                    <span data-i18n="nav.primary_sub" class="block font-body text-[11px] text-slate-500 mt-0.5">Ages 6 – 12 Years (Grades 1 – 6)</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <a href="{{ url('/news') }}" data-i18n="nav.news" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    News
                </a>
                <a href="{{ url('/career') }}" data-i18n="nav.career" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Career
                </a>
                <a href="{{ url('/admission') }}" data-i18n="nav.admission" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Admission
                </a>

                <!-- Open House & Screening Siswa Dropdown -->
                <div class="relative group">
                    <a href="{{ url('/open-house') }}" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors inline-flex items-center gap-1.5">
                        <span data-i18n="nav.activity">Activity</span>
                        <i class="ph-bold ph-caret-down text-xs transition-transform duration-300 group-hover:rotate-180"></i>
                    </a>

                    <div class="absolute left-1/2 -translate-x-1/2 top-full pt-4 w-80 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 z-50 whitespace-normal">
                        <div class="bg-white rounded-2xl shadow-editorial border border-slate-100 border-t-4 border-t-jacos-gold p-2.5 space-y-1 text-left">
                            <a href="{{ url('/open-house') }}" class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/item">
                                <div class="w-9 h-9 rounded-xl bg-jacos-blue/10 text-jacos-blue group-hover/item:bg-jacos-blue group-hover/item:text-white flex items-center justify-center shrink-0 transition-colors mt-0.5">
                                    <i class="ph-fill ph-calendar-check text-lg"></i>
                                </div>
                                <div>
                                    <span data-i18n="nav.open_house_item" class="block font-heading font-extrabold text-xs text-jacos-indigo group-hover/item:text-jacos-blue transition-colors">
                                        1. Open House Registration
                                    </span>
                                    <span data-i18n="nav.open_house_sub" class="block font-body text-[11px] text-slate-500 mt-0.5">
                                        Campus Tour, Talkshow &amp; E-Ticket
                                    </span>
                                </div>
                            </a>

                            <a href="{{ url('/screening') }}" class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/item">
                                <div class="w-9 h-9 rounded-xl bg-jacos-indigo text-jacos-gold flex items-center justify-center shrink-0 transition-colors mt-0.5">
                                    <i class="ph-fill ph-student text-lg"></i>
                                </div>
                                <div>
                                    <span data-i18n="nav.screening_title" class="block font-heading font-extrabold text-xs text-jacos-indigo group-hover/item:text-jacos-blue transition-colors">
                                        2. Screening Siswa (Observasi)
                                    </span>
                                    <span data-i18n="nav.screening_sub" class="block font-body text-[11px] text-slate-500 mt-0.5">
                                        Observasi Kesiapan Belajar 2027/2028
                                    </span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <a href="{{ url('/merchandise') }}" data-i18n="nav.merchandise" class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Merchandise
                </a>
            </nav>

            <!-- 1.3 Pojok Kanan: Contact Us + Bahasa + Hamburger -->
            <div class="flex items-center justify-end space-x-4 shrink-0 z-10">
                <a href="https://wa.me/6282140000477" target="_blank" rel="noopener noreferrer" data-i18n="nav.contact" class="nav-item nav-link-underlined hidden lg:inline-block text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
                    Contact Us
                </a>

                <div class="relative" id="lang-switcher-container">
                    <button type="button" id="lang-switcher-btn" onclick="document.getElementById('lang-dropdown-menu').classList.toggle('hidden')" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white/15 hover:bg-white/25 border border-white/30 text-white font-heading font-bold text-xs uppercase tracking-wider backdrop-blur-md transition-all focus:outline-none shadow-sm">
                        <span id="current-lang-flag" class="w-5 h-3.5 rounded-[3px] overflow-hidden inline-flex shrink-0 shadow-sm"></span>
                        <span id="current-lang-code">EN</span>
                        <i class="ph-bold ph-caret-down text-[11px]"></i>
                    </button>
                    <div id="lang-dropdown-menu" class="hidden absolute right-0 mt-2.5 w-48 bg-white rounded-2xl shadow-editorial border border-slate-100 border-t-4 border-t-jacos-gold p-2 z-50 space-y-1 text-left">
                        <button type="button" onclick="setJacosLanguage('en')" class="lang-option w-full flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-slate-50 transition-colors text-xs font-heading font-bold text-jacos-indigo" data-lang-opt="en">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-5 h-3.5 rounded-[3px] shadow-sm shrink-0" viewBox="0 0 60 30"><path d="M0,0 v30 h60 v-30 z" fill="#012169"/><path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6"/><path d="M0,0 L60,30 M60,0 L0,30" stroke="#C8102E" stroke-width="4"/><path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10"/><path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6"/></svg>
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

                <button id="mobile-menu-btn" type="button" class="lg:hidden text-white p-2.5 rounded-xl hover:bg-white/15 focus:outline-none transition-colors" aria-label="Toggle Menu">
                    <i class="ph-bold ph-list text-2xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Drawer -->
        <div id="mobile-menu-drawer" class="hidden lg:hidden bg-white border-t border-slate-100 shadow-2xl px-6 py-6 mt-3">
            <div class="flex flex-col space-y-4 font-heading font-bold text-sm text-jacos-indigo">
                <a href="{{ url('/') }}" data-i18n="nav.home" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Home</a>
                <div class="border-b border-slate-100 pb-2">
                    <button type="button" onclick="const sub = document.getElementById('mobile-programs-submenu'); const icon = document.getElementById('mobile-programs-icon'); sub.classList.toggle('hidden'); icon.classList.toggle('rotate-180');" class="w-full py-2 flex items-center justify-between text-left text-jacos-blue font-extrabold focus:outline-none">
                        <span data-i18n="nav.programs">Programs</span>
                        <i id="mobile-programs-icon" class="ph-bold ph-caret-down text-xs transition-transform duration-300"></i>
                    </button>
                    <div id="mobile-programs-submenu" class="pl-4 mt-2 mb-1 space-y-2.5 border-l-2 border-jacos-gold">
                        <a href="{{ route('programs.preschool', [], false) }}" data-i18n="nav.preschool_title" class="mobile-nav-link block py-1 text-xs font-semibold text-slate-600 hover:text-jacos-blue">1. Preschool &amp; Kindergarten</a>
                        <a href="{{ route('programs.primary', [], false) }}" data-i18n="nav.primary_title" class="mobile-nav-link block py-1 text-xs font-extrabold text-jacos-blue">2. Primary School</a>
                    </div>
                </div>
                <a href="{{ url('/news') }}" data-i18n="nav.news" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">News</a>
                <a href="{{ url('/career') }}" data-i18n="nav.career" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Career</a>
                <a href="{{ url('/admission') }}" data-i18n="nav.admission" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Admission</a>
                <div class="border-b border-slate-100 pb-2">
                    <button type="button" onclick="const sub = document.getElementById('mobile-openhouse-submenu'); const icon = document.getElementById('mobile-openhouse-icon'); sub.classList.toggle('hidden'); icon.classList.toggle('rotate-180');" class="w-full py-2 flex items-center justify-between text-left hover:text-jacos-blue focus:outline-none">
                        <span data-i18n="nav.activity">Activity</span>
                        <i id="mobile-openhouse-icon" class="ph-bold ph-caret-down text-xs transition-transform duration-300"></i>
                    </button>
                    <div id="mobile-openhouse-submenu" class="hidden pl-4 mt-2 mb-1 space-y-2.5 border-l-2 border-jacos-gold">
                        <a href="{{ url('/open-house') }}" data-i18n="nav.open_house_item" class="mobile-nav-link block py-1 text-xs font-semibold text-slate-600 hover:text-jacos-blue">1. Open House Registration</a>
                        <a href="{{ url('/screening') }}" data-i18n="nav.screening_title" class="mobile-nav-link block py-1 text-xs font-semibold text-slate-600 hover:text-jacos-blue">2. Screening Siswa (Observasi)</a>
                    </div>
                </div>
                <a href="{{ url('/merchandise') }}" data-i18n="nav.merchandise" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Merchandise</a>
                <a href="https://wa.me/6282140000477" target="_blank" rel="noopener noreferrer" data-i18n="nav.contact" class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Contact Us</a>
            </div>
        </div>
    </header>

    <!-- ==========================================================================
         MAIN CONTENT: JACOS PRIMARY SCHOOL LANDING PAGE
         ========================================================================== -->
    <main>

        <!-- 2. HERO SECTION -->
        <!-- ==========================================================================
         SECTION 2: HERO SECTION & HIGHLIGHTS BAR
         ========================================================================== -->
    <section id="hero" class="relative w-full min-h-[680px] lg:min-h-[760px] pt-28 pb-12 lg:pt-36 lg:pb-16 flex flex-col justify-between overflow-hidden bg-slate-900">
        
        <!-- 2.1 Background Image from JACOS Summit & Editorial Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="Asset/Admission Background.jpeg" 
                 alt="News & Articles Jakarta Cosmopolite Islamic School" 
                 class="w-full h-full object-cover object-center scale-105 animate-[pulse_16s_ease-in-out_infinite]"
                 onerror="this.src='https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1920&q=85'">
            <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-jacos-indigo/75 to-jacos-indigo/95"></div>
        </div>

        <!-- 2.2 Main Hero Container -->
        <div class="relative z-10 max-w-[1320px] w-full mx-auto px-6 sm:px-10 lg:px-16 flex-1 flex flex-col justify-between gap-10">
            
            <!-- Top / Center Content: Hero Body & Admissions Badge -->
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 my-auto pt-4">
                
                <!-- Left: Title, Description & CTA Buttons -->
                <div class="hero-body !p-0 max-w-3xl text-white">
                    <span class="pill-loc">
                        <svg><use href="#i-pin"/></svg>
                        <span>Duren Sawit, East Jakarta</span>
                    </span>
                    
                    <div class="eyebrow mt-4">PRIMARY ADMISSIONS 2027/2028</div>
                    
                    <h1 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl text-white leading-[1.12] tracking-tight mt-2 uppercase">
                        PRIMARY ISLAMIC SCHOOL<br>WITH INTERNATIONAL<br>CURRICULUM
                    </h1>
                    
                    <p class="text-white/90 text-sm sm:text-base lg:text-lg leading-relaxed max-w-xl mt-5">
                        Discover joyful learning where Islamic values, character, and curiosity grow together - with English, Arabic, and Indonesian woven into the learning journey.
                    </p>
                    
                    <div class="hero-cta mt-8 flex flex-wrap gap-3.5">
                        <a class="btn btn-yellow" href="https://wa.me/6282140000477?text=Assalamu'alaikum%20JACOS,%20saya%20ingin%20mendaftar%20Book%20a%20Trial%20Class%20/%20School%20Tour%20untuk%20Primary%20School." target="_blank" rel="noopener">
                            <svg class="icon"><use href="#i-wa"/></svg>
                            <span>Chat With Admissions</span>
                        </a>
                        <a class="btn btn-blue" href="https://jacos.sch.id/primary-admissions/">
                            <svg class="icon"><use href="#i-file"/></svg>
                            <span>Apply Primary</span>
                        </a>
                    </div>
                </div>

                <!-- Right: Floating Admissions Status Badge -->
                <div class="hero-badge !static self-start lg:self-end shrink-0">
                    <svg><use href="#i-monstera"/></svg>
                    <span>Admissions 2027/2028 Open</span>
                </div>

            </div>

            <!-- 2.3 Bottom: 3 Key Highlights Bar -->
            <div class="highlights !mt-0">
                <div class="hl">
                    <div class="hl-ic">
                        <svg class="icon"><use href="#i-book"/></svg>
                    </div>
                    <div>
                        <small>ACADEMIC EXCELLENCE</small>
                        <strong>Integrated Curriculum</strong>
                        <em>Kurikulum Merdeka & Cambridge</em>
                    </div>
                </div>

                <div class="hl">
                    <div class="hl-ic">
                        <svg class="icon"><use href="#i-heart"/></svg>
                    </div>
                    <div>
                        <small>FAITH & VALUES</small>
                        <strong>Islamic Character Building</strong>
                        <em>Nurturing Faith, Adab & Compassion</em>
                    </div>
                </div>

                <div class="hl">
                    <div class="hl-ic">
                        <svg class="icon"><use href="#i-globe"/></svg>
                    </div>
                    <div>
                        <small>MULTILINGUAL EDGE</small>
                        <strong>Global Learning Perspective</strong>
                        <em>Communicating in English, Arabic &amp; Indonesian</em>
                    </div>
                </div>
            </div>

        </div>

    </section>

        <!-- 3. GROWING IN FAITH, CHARACTER & KNOWLEDGE -->
        <section class="growing reveal">
            <div class="wrap-n">
                <h2 class="h2">Growing with Purpose at JACOS Primary</h2>
                <p class="sub">
                    A learning journey that encourages children to think independently, express their ideas, and put Islamic values into practice.
                </p>

                <div class="grow">
                    <article class="grow-card">
                        <img src="Asset/Primary/Nuturing Faith.jpg" alt="Qur'anic & Noble Adab Foundation">
                        <h3>Nuturing Faith</h3>
                        <p>Connecting Islamic teachings with daily worship, adab, and responsible choices.</p>
                    </article>

                    <article class="grow-card">
                        <img src="Asset/Primary/Building Character.jpg" alt="Global STEAM & Cambridge">
                        <h3>Building Character</h3>
                        <p>Developing independence, taking responsibility, and learning to work with others.</p>
                    </article>

                    <article class="grow-card">
                        <img src="Asset/Primary/Inspiring Joyful Learning.jpg" alt="Cosmopolitan Leadership">
                        <h3>Inspiring Joyful Learning</h3>
                        <p>Asking questions, exploring ideas, and applying knowledge through meaningful activities.</p>
                    </article>
                </div>
            </div>
            <hr class="divider">
        </section>

        <!-- 4. WHY CHOOSE JACOS PRIMARY & SUPPORTING FACILITIES -->
        <section class="why-sec reveal">
            <div class="wrap-n">
                <h2 class="h2">Why Choose JACOS Primary?</h2>
                <p class="sub">
                    Explore the learning approach, everyday experiences, and values that shape your child’s next chapter.
                </p>

                <div class="why">
                    <div class="why-card w-blue">
                        <div class="ic"><svg class="icon"><use href="#i-cap"/></svg></div>
                        <h3>International Academic Standards</h3>
                        <p>A primary education that connects international academic expectations with a thoughtful understanding of how children learn and develop.</p>
                    </div>

                    <div class="why-card w-yellow">
                        <div class="ic"><svg class="icon"><use href="#i-users"/></svg></div>
                        <h3>A Supportive Learning Environment</h3>
                        <p>A place where children feel safe, understood, and encouraged to participate, embrace challenges, and grow in confidence.</p>
                    </div>

                    <div class="why-card w-green">
                        <div class="ic"><svg class="icon"><use href="#i-building"/></svg></div>
                        <h3>Modern Green Campus</h3>
                        <p>Modern classrooms and open green spaces that support learning, exploration, and everyday wellbeing.</p>
                    </div>
                </div>

                <h3 class="h2 fac-title">Our Facilities</h3>
                <div class="fac">
                    <article class="fac-card">
                        <img src="Asset/Primary/Elevator.jpg" alt="Interactive Smart Classrooms">
                        <h3>Elevator Acces</h3>
                    </article>
                    <article class="fac-card">
                        <img src="Asset/Primary/DigitalBoard.jpg" alt="STEAM, Coding & Science Lab">
                        <h3>Digital Board</h3>
                    </article>
                    <article class="fac-card">
                        <img src="Asset/Primary/SwimmingPool.jpg" alt="Cosmopolite Library & Reading Lounge">
                        <h3>Swimming Pool</h3>
                    </article>
                    <article class="fac-card">
                        <img src="Asset/Primary/TahfidzProgram.jpg" alt="Indoor & Outdoor Sports Arena">
                        <h3>Tahfidz Program</h3>
                    </article>
                </div>
            </div>
        </section>

        <!-- 5. STRONG START BANNER -->
        <section class="strong reveal">
            <div class="wrap-n">
                <h2 class="h2 w7">Give Them a Strong Start for a Bright Future</h2>
                <p class="sub">
                    Every small step taken today serves as a solid foundation for your child’s future leadership and achievements.
                </p>

                <div class="strong-banner reveal">.
                    <a href="https://wa.me/6282140000477?text=Assalamu%27alaikum%2C%20saya%20ingin%20mendaftar%20JACOS%20Primary%202027%2F2028">
                    <img src="Asset/Primary/AdmissionPrimaryBanner.jpg" alt="JACOS Primary Enrollment Banner">
                    </a>
                </div>
            </div>
        </section>

        <!-- 6. 5-STEP ADMISSION JOURNEY -->
        <section class="journey reveal">
            <div class="wrap-n">
                <h2 class="h2">Your Journey to JACOS Primary</h2>
                <p class="sub">
                    Explore the steps towards joining our school community.
                </p>

                <div class="steps">
                    <svg class="steps-line" viewBox="0 0 1100 200" fill="none" preserveAspectRatio="none">
                        <path d="M90 45 C 220 45, 220 100, 320 100 C 430 100, 440 35, 550 35 C 660 35, 670 105, 780 105 C 890 105, 900 60, 1010 60" stroke="#9EC6E1" stroke-width="3" stroke-dasharray="7 7"/>
                    </svg>

                    <div class="step s1">
                        <div class="step-ic">
                            <b>01</b>
                            <svg class="icon"><use href="#i-chat"/></svg>
                        </div>
                        <div class="step-box">
                            <h3>Connect with Admissions</h3>
                            <p>Ask about our Primary programme and entry requirements.</p>
                        </div>
                    </div>

                    <div class="step s2">
                        <div class="step-ic">
                            <b>02</b>
                            <svg class="icon"><use href="#i-file"/></svg>
                        </div>
                        <div class="step-box">
                            <h3>Submit Your Application</h3>
                            <p>Complete the application and provide the required documents.</p>
                        </div>
                    </div>

                    <div class="step s3 key">
                        <div class="step-ic">
                            <b>03</b>
                            <svg class="icon"><use href="#i-clip"/></svg>
                        </div>
                        <div class="step-box">
                            <span class="tag">KEY STAGE</span>
                            <h3>Join the Assessment</h3>
                            <p>Follow the assessment arranged by our admissions team.</p>
                        </div>
                    </div>

                    <div class="step s4">
                        <div class="step-ic">
                            <b>04</b>
                            <svg class="icon"><use href="#i-mail"/></svg>
                        </div>
                        <div class="step-box">
                            <h3>Receive Your Results</h3>
                            <p>Receive the outcome and review the school’s policies.</p>
                        </div>
                    </div>

                    <div class="step s5">
                        <div class="step-ic">
                            <b>05</b>
                            <svg class="icon"><use href="#i-cap"/></svg>
                        </div>
                        <div class="step-box">
                            <h3>Complete Enrolment</h3>
                            <p>Complete the final requirements to confirm your child’s place.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. VIRTUAL TOUR & VIDEO SHOWCASE -->
        <svg class="wave" viewBox="0 0 1440 56" preserveAspectRatio="none"><path d="M0,32 C360,64 1080,0 1440,32 L1440,56 L0,56 Z"/></svg>
        <section class="band tour reveal">
            <div class="wrap">
                <h2 class="h2">School Tour</h2>
                <p class="sub">
                    Take a closer look at our school and learning community.
                </p>

                <div class="tour-grid">
                    <!-- Video 1: School Tour Primary JACOS -->
                    <div class="video-card">
                        <div class="video-thumb">
                            <iframe class="w-full h-full border-0"
                                    src="https://www.youtube.com/embed/fvP7o8CZdZc?si=Qj0XnAEnpO7QO20W"
                                    title="School Tour Primary JACOS"
                                    loading="lazy"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen>
                            </iframe>
                        </div>
                        <div class="video-meta">
                            <i><svg class="icon"><use href="#i-play"/></svg></i>
                            <span>School Tour Primary JACOS</span>
                        </div>
                    </div>

                    <!-- Video 2: Learning Moments at JACOS -->
                    <div class="video-card">
                        <div class="video-thumb">
                            <iframe class="w-full h-full border-0"
                                    src="https://www.youtube.com/embed/sJkP8VOj70U?si=qLKnvDSS_RmB8s2n"
                                    title="Learning Moments at JACOS"
                                    loading="lazy"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen>
                            </iframe>
                        </div>
                        <div class="video-meta">
                            <i><svg class="icon"><use href="#i-play"/></svg></i>
                            <span>Learning Moments at JACOS</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <svg class="wave" viewBox="0 0 1440 56" preserveAspectRatio="none" style="transform: rotate(180deg);"><path d="M0,32 C360,64 1080,0 1440,32 L1440,56 L0,56 Z"/></svg>

        <!-- 8. EXPLORE STUDENT LIFE CAROUSEL -->
        <section class="life reveal">
            <div class="wrap-n">
                <div class="life-head">
                    <div>
                        <h2>Explore Life at JACOS</h2>
                        <p>Discover everyday learning, school activities, and special events that bring our community together.</p>
                    </div>
                    <div class="arrows">
                        <button type="button" class="arrow" id="lifePrev" aria-label="Previous Slide"><svg class="icon"><use href="#i-left"/></svg></button>
                        <button type="button" class="arrow" id="lifeNext" aria-label="Next Slide"><svg class="icon"><use href="#i-right"/></svg></button>
                    </div>
                </div>

                <div class="carousel" id="lifeCarousel">
                    <article class="life-card">
                        <img src="Asset/Primary/Explore1.jpg" alt="Robotics & Coding Club">
                        <div>
                            <h3>JEC Jakarta Education Summit 2026</h3>
                            <p>Developing computational thinking, engineering creativity, and problem-solving skills through hands-on experiments.</p>
                        </div>
                    </article>

                    <article class="life-card">
                        <img src="Asset/Primary/Explore2.jpg" alt="Tahfiz & Islamic Character">
                        <div>
                            <h3>Educating a Resilient Generation</h3>
                            <p>Exploring education in the digital age and the complexities of a globally connected world.</p>
                        </div>
                    </article>

                    <article class="life-card">
                        <img src="Asset/Primary/Explore3.jpg" alt="Public Speaking & Diplomacy">
                        <div>
                            <h3>Discover JACOS in East Jakarta</h3>
                            <p>Get to know our school community, where Islamic values meet a global learning perspective</p>
                        </div>
                    </article>
                </div>

                <div class="dots" id="lifeDots">
                    <button type="button" class="on" aria-label="Slide 1"></button>
                    <button type="button" aria-label="Slide 2"></button>
                </div>
                <div class="life-end"></div>
            </div>
        </section>

        <!-- 9. INSPIRING SPACES GALLERY -->
        <svg class="wave" viewBox="0 0 1440 56" preserveAspectRatio="none"><path d="M0,32 C360,64 1080,0 1440,32 L1440,56 L0,56 Z"/></svg>
        <section class="band spaces reveal">
            <div class="wrap">
                <div class="spaces-head">
                    <div>
                        <h2>Spaces to Learn, Create & Explore</h2>
                        <p>EDiscover modern learning spaces and green surroundings that support your child’s learning, creativity, and wellbeing.</p>
                    </div>
                    <div class="filters" id="spaceFilters">
                        <button type="button" class="on" data-filter="all">All Spaces</button>
                        <button type="button" data-filter="Learning">Learning</button>
                        <button type="button" data-filter="Reading">Reading</button>
                        <button type="button" data-filter="Activities">Activities</button>
                        <button type="button" data-filter="Outdoor">Outdoor</button>
                    </div>
                </div>

                <div class="gallery" id="spaceGallery">
                    <figure class="tile big" data-cat="Activities">
                        <img src="Asset/Primary/jacosbuilding.jpg" alt="Modern Primary Classrooms & STEAM Lab">
                        <figcaption>
                            <small>Academic Excellence</small>
                            <strong>Modern School Campus in the Heart of East Jakarta</strong>
                        </figcaption>
                    </figure>

                    <figure class="tile" data-cat="Learning">
                        <img src="Asset/Primary/Learning.jpg" alt="Prayer & Tahfiz Sanctuary">
                        <figcaption>
                            <small>Learning</small>
                            <strong>Modern Digital Learning Classroom</strong>
                        </figcaption>
                    </figure>

                    <figure class="tile" data-cat="Outdoor">
                        <img src="Asset/Primary/TahfidzProgram.jpg" alt="Safe Play & Sports Area">
                        <figcaption>
                            <small>Outdoor</small>
                            <strong>Green Eco-School Garden</strong>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>
        <svg class="wave" viewBox="0 0 1440 56" preserveAspectRatio="none" style="transform: rotate(180deg);"><path d="M0,32 C360,64 1080,0 1440,32 L1440,56 L0,56 Z"/></svg>

        <!-- 10. PARENTS TESTIMONIALS -->
        <section class="parents reveal">
            <div class="wrap-n">
                <h2 class="h2">Parents’ Stories & Experiences</h2>

                <div class="featured">
                    <div class="featured-video">
                        <iframe class="absolute inset-0 w-full h-full border-0"
                                style="position:absolute;inset:0;width:100%;height:100%;border:0;"
                                src="https://www.youtube.com/embed/TyG7ZQWyXwk?si=FRj8cVtnRp1mvrOF"
                                title="JACOS Parent Testimonial — When Parents & School Grow Together, Children Thrive"
                                loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen>
                        </iframe>
                    </div>
                    <div class="featured-body">
                        <div class="top">
                            <span class="tag">FEATURED STORY</span>
                            <div class="stars">
                                <svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg>
                            </div>
                        </div>
                        <blockquote>
                            “What matters most to us is knowing that our child feels safe, understood, and encouraged at school. At JACOS, we’ve seen our child become more confident in sharing ideas, more independent in daily routines, and more thoughtful towards others.”
                        </blockquote>
                        <div class="who">
                            <strong>Bunda Kyora</strong>
                            <span>Orang Tua Kyora Elea - Grade 3</span>
                        </div>
                    </div>
                </div>

                <div class="reviews">
                    <article class="review">
                        <div class="stars">
                            <svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg>
                        </div>
                        <blockquote>
                            “Perubahan yang paling kami rasakan adalah kemandirian dan rasa ingin tahu anak yang berkembang pesat. Nilai-nilai adab dan hafalan Qur'an tertanam dengan cara yang sangat membahagiakan tanpa paksaan.”
                        </blockquote>
                        <div class="who">
                            <strong>Bunda Rania</strong>
                            <span>Orang Tua Ananda Athar — Grade 2</span>
                        </div>
                    </article>

                    <article class="review">
                        <div class="stars">
                            <svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg>
                        </div>
                        <blockquote>
                           “Pendekatan trilingual (Inggris, Arab, Indonesia) diajarkan secara kontekstual dan natural. Guru-gurunya sangat atentif, komunikatif, dan selalu memeluk keunikan setiap anak.”
                        </blockquote>
                       <div class="who">
                            <strong>Ayah Dimas</strong>
                            <span>Orang Tua Ananda Malika — Grade 1</span>
                        </div>
                    </article>

                    <article class="review">
                        <div class="stars">
                            <svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg>
                        </div>
                        <blockquote>
                           “Kombinasi kurikulum modern dan pembiasaan adab Islami setiap hari terasa nyata hasilnya di rumah. Rayyan sangat senang bersekolah dan antusias belajar setiap paginya.”
                        </blockquote>
                       <div class="who">
                            <strong>Ayah Farhan</strong>
                            <span>Orang Tua Ananda Rayyan — Grade 3</span>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- 11. FREQUENTLY ASKED QUESTIONS (FAQ) -->
        <section class="faq reveal">
            <div class="wrap-n">
                <h2 class="h2">Q&amp;A</h2>

                <div class="faq-grid">
                    <div class="faq-list" id="faqList">
                        <div class="faq-item open">
                            <button type="button" class="faq-q">
                                <span>How does JACOS integrate the national curriculum with Cambridge and international learning approaches?</span>
                                <i><svg class="icon"><use href="#i-down"/></svg></i>
                            </button>
                            <div class="faq-a">
                                <div>
                                    <p>JACOS memadukan standar capaian kurikulum nasional, penguatan literasi &amp; numerasi Cambridge International, serta kurikulum kekhasan adab &amp; nilai-nilai Islam terpadu secara holistik.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button type="button" class="faq-q">
                                <span>Does my child need to read the Qur’an fluently and speak English before enrolling?</span>
                                <i><svg class="icon"><use href="#i-down"/></svg></i>
                            </button>
                            <div class="faq-a">
                                <div>
                                    <p>Tim admisi kami akan menjelaskan kesiapan yang dibutuhkan sesuai jenjang. Silakan hubungi kami untuk informasi lengkapnya.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button type="button" class="faq-q">
                                <span>What is the teacher-to-student ratio at JACOS Primary?</span>
                                <i><svg class="icon"><use href="#i-down"/></svg></i>
                            </button>
                            <div class="faq-a">
                                <div>
                                    <p>Informasi rasio guru dan siswa dapat ditanyakan langsung kepada tim admisi kami.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button type="button" class="faq-q">
                                <span>What does the observation and school readiness assessment process involve for new students?</span>
                                <i><svg class="icon"><use href="#i-down"/></svg></i>
                            </button>
                            <div class="faq-a">
                                <div>
                                    <p>Asesmen dijadwalkan oleh tim admisi setelah formulir pendaftaran dikirim. Detail prosesnya akan diinformasikan kepada orang tua.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <aside class="cta-box">
                        <span class="bar"></span>
                        <h3>Have More Questions About JACOS Primary?</h3>
                        <p>Our Admissions Team is ready to assist you with curriculum details, tuition fees, and scheduling your private school tour in Duren Sawit, East Jakarta.</p>
                        <a href="https://wa.me/6282140000477?text=Assalamu'alaikum%20Tim%20Admisi%20JACOS,%20saya%20ingin%20bertanya%20mengenai%20pendaftaran%20Primary%20School." target="_blank" rel="noopener" class="btn btn-yellow">
                            <svg class="icon"><use href="#i-wa"/></svg>
                            <span>Chat on WhatsApp</span>
                        </a>
                        <a href="{{ url('/admission') }}" class="btn btn-soft">
                            <svg class="icon"><use href="#i-info"/></svg>
                            <span>Online Admission Portal</span>
                        </a>
                    </aside>
                </div>
            </div>
        </section>

        <!-- 12. LATEST ARTICLES & NEWS -->
        <section class="articles reveal">
            <div class="wrap-n">
                <h2 class="h2">Article Primary</h2>

                <div class="art-grid">
                    <article class="art">
                        <img src="Asset/Primary/Artikel1.jpg" alt="Integrating STEAM and Islamic Values">
                        <div>
                            <h3 class="mt-2">Membangun Fondasi Karakter & Adab Anak Usia SD di Era Digital</h3>
                            <p>Panduan praktis menanamkan nilai adab, empati, dan batasan sehat penggunaan teknologi bagi anak sekolah dasar di lingkungan keluarga.</p>
                        </div>
                        <a href="{{ url('/news') }}" class="more">Read More &rarr;</a>
                    </article>

                    <article class="art">
                        <img src="Asset/Primary/Artikel2.jpg" alt="Trilingual Immersion Benefits">
                        <div>
                            <h3 class="mt-2">Kiat Efektif Mengembangkan Kemampuan Berbahasa Asing (Bilingual) secara Alami di Rumah</h3>
                            <p>Bagaimana bahasa Inggris dan Arab dapat dipraktikkan tanpa tekanan melalui rutinitas keseharian yang menyenangkan dan penuh afirmasi positif.</p>
                        </div>
                        <a href="{{ url('/news') }}" class="more">Read More &rarr;</a>
                    </article>

                    <article class="art">
                        <img src="Asset/Primary/Artikel3.jpg" alt="Mindful Parenting Harmony">
                        <div>
                            <h3 class="mt-2">Mengapa Joyful Learning Menghasilkan Pemahaman Konsep yang Lebih Mendalam?</h3>
                            <p>Riset neurosains pendidikan membuktikan bahwa emosi bahagia dan rasa ingin tahu memicu daya ingat jangka panjang pada anak usia dini.</p>
                        </div>
                        <a href="{{ url('/news') }}" class="more">Read More &rarr;</a>
                    </article>
                </div>
            </div>
        </section>

    </main>

    <!-- ==========================================================================
         SECTION 13: OFFICIAL FOOTER (JACOS 2026 BRAND GUIDELINE COMPLIANT)
         ========================================================================== -->
    <footer id="footer-contact" class="bg-jacos-blue text-white pt-20 pb-12 border-t-4 border-jacos-gold">
        <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16">
            
            <!-- Top CTA Strip Inside Footer -->
            <div class="rounded-3xl bg-jacos-indigo p-8 sm:p-10 mb-16 shadow-xl flex flex-col lg:flex-row items-center justify-between gap-6 border border-jacos-indigoLight3">
                <div>
                    <span class="px-3 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider">
                        Admissions 2026 / 2027
                    </span>
                    <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-white mt-3">
                        Ready to Experience JACOS Primary Firsthand?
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
                    <a href="{{ url('/admission') }}" class="px-6 py-3.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-heading font-bold text-sm uppercase tracking-wider transition-all">
                        Online Admission
                    </a>
                </div>
            </div>

            <!-- Main Footer Columns -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12 pb-14 border-b border-white/15">
                
                <!-- Column 1: Reversed White Logo & Mission (4 cols) -->
                <div class="lg:col-span-4 space-y-5">
                    <a href="{{ url('/') }}" class="logo-safe-zone inline-flex items-center gap-3.5">
                        <img src="{{ asset('Asset/LOGO-JACOS.png') }}" alt="Logo JACOS" class="w-16 h-16 object-contain">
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
                        <li><a href="{{ url('#') }}" class="hover:text-jacos-gold transition-colors">Programs</a></li>
                        <li><a href="{{ url('/news') }}" class="hover:text-jacos-gold transition-colors">News</a></li>
                        <li><a href="{{ url('/career') }}" class="hover:text-jacos-gold transition-colors">Career</a></li>
                        <li><a href="{{ url('/admission') }}" class="hover:text-jacos-gold transition-colors">Admission</a></li>
                    </ul>
                </div>

                <!-- Column 3: Academic Levels (3 cols) -->
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="font-heading font-bold text-xs uppercase tracking-[0.2em] text-jacos-gold">Educational Stages</h4>
                    <ul class="space-y-2.5 text-sm text-white/80">
                        <li><a href="{{ route('programs.preschool', [], false) }}" class="hover:text-jacos-gold transition-colors">Preschool P1 &amp; P2 (2.5 – 4 Years)</a></li>
                        <li><a href="{{ route('programs.preschool', [], false) }}" class="hover:text-jacos-gold transition-colors">Kindergarten K1 &amp; K2 (4 – 6 Years)</a></li>
                        <li><a href="{{ route('programs.primary', [], false) }}" class="text-jacos-gold font-semibold">Primary School (Grades 1 – 6)</a></li>
                        <li><a href="{{ url('/admission') }}" class="hover:text-jacos-gold transition-colors">Online School Admission</a></li>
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

            <!-- Bottom Copyright & 2026 Color Palette Proportion Indicator -->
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

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/6282140000477?text=Assalamu'alaikum%20JACOS,%20saya%20ingin%20bertanya%20mengenai%20Primary%20School." target="_blank" rel="noopener noreferrer" class="fab" aria-label="Chat via WhatsApp">
        <i><svg><use href="#i-wa"/></svg></i>
        <span>CHAT US</span>
    </a>

    <!-- ==========================================================================
         SECTION 14: JAVASCRIPT CONTROLLERS (NAVBAR, CAROUSEL, GALLERY, FAQ, ANALYTICS)
         ========================================================================== -->
    <script>
        // 1. NAVBAR SCROLL BEHAVIOR
        const mainNavbar = document.getElementById('main-navbar');
        const navbarLogoText = document.getElementById('navbar-logo-text');
        const navItems = document.querySelectorAll('.nav-item');
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenuDrawer = document.getElementById('mobile-menu-drawer');

        function updateNavbarOnScroll() {
            if (!mainNavbar) return;
            if (window.scrollY > 40) {
                mainNavbar.classList.add('navbar-scrolled', 'bg-white', 'shadow-nav', 'py-3');
                mainNavbar.classList.remove('bg-gradient-to-b', 'from-black/80', 'via-black/40', 'to-transparent', 'py-4', 'lg:py-5');

                if (navbarLogoText) {
                    navbarLogoText.classList.remove('text-white');
                    navbarLogoText.classList.add('text-jacos-blue');
                }
                navItems.forEach(link => {
                    link.classList.remove('text-white', 'hover:text-jacos-gold');
                    link.classList.add('text-jacos-indigo', 'hover:text-jacos-blue');
                });
                if (mobileMenuBtn) {
                    mobileMenuBtn.classList.remove('text-white', 'hover:bg-white/15');
                    mobileMenuBtn.classList.add('text-jacos-indigo', 'hover:bg-slate-100');
                }
            } else {
                mainNavbar.classList.remove('navbar-scrolled', 'bg-white', 'shadow-nav', 'py-3');
                mainNavbar.classList.add('bg-gradient-to-b', 'from-black/80', 'via-black/40', 'to-transparent', 'py-4', 'lg:py-5');

                if (navbarLogoText) {
                    navbarLogoText.classList.add('text-white');
                    navbarLogoText.classList.remove('text-jacos-blue');
                }
                navItems.forEach(link => {
                    link.classList.add('text-white', 'hover:text-jacos-gold');
                    link.classList.remove('text-jacos-indigo', 'hover:text-jacos-blue');
                });
                if (mobileMenuBtn) {
                    mobileMenuBtn.classList.add('text-white', 'hover:bg-white/15');
                    mobileMenuBtn.classList.remove('text-jacos-indigo', 'hover:bg-slate-100');
                }
            }
        }

        window.addEventListener('scroll', updateNavbarOnScroll);
        window.addEventListener('load', updateNavbarOnScroll);

        if (mobileMenuBtn && mobileMenuDrawer) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenuDrawer.classList.toggle('hidden');
            });
        }
        document.querySelectorAll('.mobile-nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (mobileMenuDrawer) mobileMenuDrawer.classList.add('hidden');
            });
        });

        // 2. STUDENT LIFE CAROUSEL CONTROLLER
        const lifeCarousel = document.getElementById('lifeCarousel');
        const lifePrev = document.getElementById('lifePrev');
        const lifeNext = document.getElementById('lifeNext');

        if (lifeCarousel && lifePrev && lifeNext) {
            lifePrev.addEventListener('click', () => {
                lifeCarousel.scrollBy({ left: -380, behavior: 'smooth' });
            });
            lifeNext.addEventListener('click', () => {
                lifeCarousel.scrollBy({ left: 380, behavior: 'smooth' });
            });
        }

        // 3. SPACES GALLERY FILTER CONTROLLER
        const spaceFilters = document.querySelectorAll('#spaceFilters button');
        const spaceGallery = document.getElementById('spaceGallery');
        const spaceTiles = document.querySelectorAll('#spaceGallery .tile');

        spaceFilters.forEach(btn => {
            btn.addEventListener('click', () => {
                spaceFilters.forEach(b => b.classList.remove('on'));
                btn.classList.add('on');

                const filter = btn.getAttribute('data-filter');
                if (spaceGallery) {
                    spaceGallery.classList.toggle('filtered', filter !== 'all');
                }

                spaceTiles.forEach(tile => {
                    const cat = tile.getAttribute('data-cat');
                    if (filter === 'all' || cat === filter) {
                        tile.classList.remove('hide');
                    } else {
                        tile.classList.add('hide');
                    }
                });
            });
        });

        // 4. FAQ ACCORDION CONTROLLER
        document.querySelectorAll('.faq-item .faq-q').forEach(btn => {
            btn.addEventListener('click', () => {
                const item = btn.closest('.faq-item');
                if (!item) return;
                const isOpen = item.classList.contains('open');
                document.querySelectorAll('.faq-item').forEach(el => el.classList.remove('open'));
                if (!isOpen) item.classList.add('open');
            });
        });

        // 5. SCROLL REVEAL ANIMATION
        const revealEls = document.querySelectorAll('.reveal');
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in');
                    }
                });
            }, { threshold: 0.1 });
            revealEls.forEach(el => io.observe(el));
        } else {
            revealEls.forEach(el => el.classList.add('in'));
        }

        // 6. CTA CLICK ANALYTICS TRACKING
        document.addEventListener('click', function (e) {
            const link = e.target.closest('a, button');
            if (!link) return;
            const text = (link.innerText || '').toLowerCase();
            const href = (link.getAttribute('href') || '').toLowerCase();

            let btnType = null;
            if (text.includes('apply') || text.includes('register') || href.includes('/admission')) {
                btnType = 'Apply Now';
            } else if (text.includes('contact') || text.includes('whatsapp') || text.includes('chat') || href.includes('wa.me')) {
                btnType = 'Contact Us';
            }

            if (btnType && navigator.sendBeacon) {
                const data = new FormData();
                data.append('_token', '{{ csrf_token() }}');
                data.append('button_name', btnType);
                data.append('page_path', window.location.pathname);
                navigator.sendBeacon('{{ route("track.analytic", [], false) }}', data);
            }
        });
    </script>
    @includeIf('partials.trilingual')
</body>
</html>