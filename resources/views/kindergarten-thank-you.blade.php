<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Google Tag Manager / Global Site Tag -->
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-TR3S39XZ"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    </script>
    <script>
      // Data pelanggan Meta (hash SHA-256) dari form admissions, dikirim sekali lalu dihapus.
      (function () {
        try {
          var m = document.cookie.match(/(?:^|; )jacos_meta_ud=([^;]*)/);
          if (!m) return;
          var domain = /(^|\.)jacos\.sch\.id$/.test(location.hostname) ? '; domain=.jacos.sch.id' : '';
          document.cookie = 'jacos_meta_ud=; path=/; max-age=0' + domain;
          window.dataLayer.push({ event: 'jacos_lead_userdata', meta_ud: JSON.parse(decodeURIComponent(m[1])) });
        } catch (e) {}
      })();
    </script>
    
    @include('partials.seo-meta', [
        'seoTitle' => 'Thank You — Preschool & Kindergarten Admissions | JACOS',
        'seoDescription' => 'Thank you for your interest in JACOS Preschool & Kindergarten. Our admissions team will contact you shortly.',
        'seoCanonical' => url('/kindergarten-thank-you'),
        'seoRobots' => 'noindex, nofollow',
    ])
    <link rel="icon" type="image/png" href="{{ asset('Asset/LOGO-JACOS.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; }
        #jacos-thankyou, #jacos-thankyou * { box-sizing: border-box; }
        #jacos-thankyou { font-family: 'Plus Jakarta Sans', sans-serif; color: #0b1c30; min-height: 100vh; min-height: 100svh; display: flex; flex-direction: column; position: relative; isolation: isolate; overflow: hidden; background: linear-gradient(180deg,#fff 0%,#eff4ff 55%,#f8f9ff 100%); line-height: 1.5; }
        #jacos-thankyou h1, #jacos-thankyou p { margin: 0; padding: 0; }
        #jacos-thankyou a { text-decoration: none !important; }
        #jacos-thankyou .jt-ambient { position: absolute; inset: 0; overflow: hidden; pointer-events: none; z-index: 0; }
        #jacos-thankyou .jt-blob { position: absolute; border-radius: 999px; filter: blur(65px); }
        #jacos-thankyou .jt-blob-one { top: -128px; left: 50%; transform: translateX(-50%); width: 720px; height: 340px; background: rgba(163,201,255,.2); }
        #jacos-thankyou .jt-blob-two { bottom: 40px; left: 40px; width: 384px; height: 384px; background: rgba(91,248,253,.1); }
        #jacos-thankyou .jt-blob-three { top: 33%; right: 16px; width: 320px; height: 320px; background: rgba(214,227,255,.25); }
        #jacos-thankyou .jt-main { position: relative; z-index: 1; flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 24px; width: 100%; }
        #jacos-thankyou .jt-container { width: 100%; max-width: 672px; margin: auto; }
        #jacos-thankyou .jt-card { position: relative; overflow: hidden; text-align: center; background: rgba(255,255,255,.98); border: 1px solid rgba(193,198,213,.5); border-radius: 24px; padding: 48px; box-shadow: 0 4px 20px -2px rgba(20,73,126,.06); transition: box-shadow .3s; }
        #jacos-thankyou .jt-card:hover { box-shadow: 0 12px 32px -4px rgba(5,107,210,.12); }
        #jacos-thankyou .jt-topline { position: absolute; top: 0; left: 0; right: 0; height: 6px; background: linear-gradient(90deg,#0d72b5,#38bdf8,#0d72b5); }
        #jacos-thankyou .jt-logo-wrap { display: flex; justify-content: center; margin: 8px 0 32px; }
        #jacos-thankyou .jt-logo { height: 130px !important; width: auto !important; max-width: 100%; object-fit: contain; transition: transform .2s; }
        @media (max-width: 1024px) { #jacos-thankyou .jt-logo { height: 110px !important; } }
        @media (max-width: 767px) { #jacos-thankyou .jt-logo { height: 90px !important; } }
        #jacos-thankyou .jt-logo:hover { transform: scale(1.02); }
        #jacos-thankyou .jt-check-wrap { position: relative; width: 96px; height: 96px; margin: 0 auto 24px; display: flex; align-items: center; justify-content: center; }
        #jacos-thankyou .jt-check-pulse { position: absolute; inset: 0; border-radius: 50%; background: rgba(13,114,181,.3); animation: jt-ping 2s cubic-bezier(0,0,.2,1) infinite; }
        #jacos-thankyou .jt-check-middle { position: absolute; inset: 4px; border-radius: 50%; background: #e5eeff; box-shadow: 0 0 35px rgba(5,107,210,.18); }
        #jacos-thankyou .jt-check-inner { position: relative; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: #fff; border: 2px solid #0d72b5; color: #0d72b5; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        #jacos-thankyou .jt-icon { font-family: 'Material Symbols Outlined' !important; font-weight: normal; font-style: normal; line-height: 1; display: inline-block; white-space: nowrap; letter-spacing: normal; text-transform: none; font-feature-settings: 'liga'; -webkit-font-smoothing: antialiased; }
        #jacos-thankyou .jt-check-inner .jt-icon { font-size: 40px; font-variation-settings: 'FILL' 1; }
        #jacos-thankyou .jt-badge { display: inline-flex; align-items: center; justify-content: center; gap: 6px; border-radius: 999px; padding: 4px 14px; margin-bottom: 16px; background: rgba(13,114,181,.08); border: 1px solid rgba(13,114,181,.35); color: #0d72b5; font-family: Inter,sans-serif; font-size: 12px; font-weight: 500; line-height: 18px; }
        #jacos-thankyou .jt-badge .jt-icon { font-size: 14px; }
        #jacos-thankyou h1.jt-heading { font-size: 32px; line-height: 40px; letter-spacing: -.015em; font-weight: 700; color: #1e293b; margin: 0 0 16px; }
        #jacos-thankyou p.jt-subtitle { font-size: 16px; line-height: 24px; font-weight: 400; color: #414753; margin: 0 auto 32px; max-width: 576px; }
        #jacos-thankyou .jt-actions { display: flex; align-items: center; justify-content: center; gap: 14px; }
        #jacos-thankyou a.jt-home { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 24px; border-radius: 999px; background: #ffd225; color: #1e293b !important; font-family: Inter,sans-serif; font-size: 14px; line-height: 20px; font-weight: 700; box-shadow: 0 1px 3px rgba(0,0,0,.1); transition: box-shadow .2s,opacity .2s,transform .2s; }
        #jacos-thankyou a.jt-home:hover { color: #1e293b !important; opacity: .95; box-shadow: 0 4px 8px rgba(0,0,0,.12); }
        #jacos-thankyou a.jt-home:active { transform: scale(.99); }
        #jacos-thankyou .jt-home .jt-icon { font-size: 18px; }
        #jacos-thankyou .jt-footer { position: relative; z-index: 1; width: 100%; margin-top: auto; text-align: center; padding: 40px 24px 32px; background: linear-gradient(180deg,#eef6ff,#e2efff); border-top: 1px solid rgba(193,198,213,.4); }
        #jacos-thankyou .jt-footer-inner { max-width: 896px; margin: 0 auto; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        #jacos-thankyou p.jt-school { font-size: 16px; line-height: 24px; font-weight: 700; color: #0d72b5; margin: 0 0 8px; }
        #jacos-thankyou .jt-links { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; column-gap: 16px; row-gap: 8px; margin: 0 0 12px; font-size: 12px; line-height: 18px; font-weight: 500; }
        #jacos-thankyou .jt-links a { color: #64748b !important; transition: color .2s; }
        #jacos-thankyou .jt-links a:hover { color: #0d72b5 !important; }
        #jacos-thankyou .jt-sep { color: rgba(193,198,213,.6); }
        #jacos-thankyou p.jt-address, #jacos-thankyou p.jt-copyright { font-size: 12px; line-height: 20px; font-weight: 400; color: #94a3b8; text-align: center; }
        #jacos-thankyou p.jt-address { margin-bottom: 4px; }
        @keyframes jt-ping { 75%,100% { transform: scale(1.5); opacity: 0; } }
        @media(max-width:767px) { #jacos-thankyou .jt-main { padding: 24px 16px; } #jacos-thankyou .jt-card { padding: 40px; } #jacos-thankyou .jt-logo-wrap { margin-bottom: 32px; } #jacos-thankyou h1.jt-heading { font-size: 26px; line-height: 34px; } #jacos-thankyou .jt-footer { padding: 40px 24px 32px; } }
        @media(max-width:639px) { #jacos-thankyou .jt-card { padding: 24px; } #jacos-thankyou .jt-logo { height: 64px; } #jacos-thankyou .jt-logo-wrap { margin-bottom: 28px; } #jacos-thankyou .jt-check-wrap { width: 80px; height: 80px; } #jacos-thankyou .jt-check-inner { width: 64px; height: 64px; } #jacos-thankyou .jt-check-inner .jt-icon { font-size: 32px; } #jacos-thankyou .jt-actions { flex-direction: column; } #jacos-thankyou a.jt-home { width: 100%; } #jacos-thankyou .jt-links { column-gap: 12px; } #jacos-thankyou p.jt-school { font-size: 14px; line-height: 20px; } }
        @media(prefers-reduced-motion:reduce) { #jacos-thankyou .jt-check-pulse { animation: none; } }
    </style>
</head>
<body>
<div id="jacos-thankyou">
    <div class="jt-ambient" aria-hidden="true">
        <div class="jt-blob jt-blob-one"></div>
        <div class="jt-blob jt-blob-two"></div>
        <div class="jt-blob jt-blob-three"></div>
    </div>
    <main class="jt-main">
        <div class="jt-container">
            <div class="jt-card">
                <div class="jt-topline"></div>
                <div class="jt-logo-wrap">
                    <img class="jt-logo" src="https://jacos.id/wp-content/uploads/2026/10/jacos-logo.webp" alt="JACOS Islamic School Logo">
                </div>
                <div class="jt-check-wrap" aria-hidden="true">
                    <div class="jt-check-pulse"></div>
                    <div class="jt-check-middle"></div>
                    <div class="jt-check-inner"><span class="jt-icon">check_circle</span></div>
                </div>
                <div class="jt-badge">
                    <span class="jt-icon" aria-hidden="true">school</span>
                    <span id="jacos-program-badge">Preschool &amp; Kindergarten Admissions</span>
                </div>
                <h1 class="jt-heading">Thank you for your interest in JACOS</h1>
                <p class="jt-subtitle">Our Admissions Team will contact you shortly.</p>
                <div class="jt-actions">
                    <a class="jt-home" href="{{ url('/') }}">
                        <span class="jt-icon" aria-hidden="true">home</span>
                        <span>Back to Home</span>
                    </a>
                </div>
            </div>
        </div>
    </main>
    <footer class="jt-footer">
        <div class="jt-footer-inner">
            <p class="jt-school">Jakarta Cosmopolite Islamic School</p>
            <nav class="jt-links" aria-label="Footer links">
                <a href="#">Privacy Policy</a>
                <span class="jt-sep">•</span>
                <a href="#">Admissions Terms &amp; Conditions</a>
                <span class="jt-sep">•</span>
                <a href="{{ url('/') }}">Official Website (jacos.sch.id)</a>
                <span class="jt-sep">•</span>
                <a href="#">Help &amp; FAQ</a>
            </nav>
            <p class="jt-address">Jl. Swadaya Raya RT 08/RW 01 No. 2, Duren Sawit, East Jakarta</p>
            <p class="jt-copyright">© 2026 Jakarta Cosmopolite Islamic School. All rights reserved.</p>
        </div>
    </footer>
</div>
<script>
    (function () {
        var badge = document.getElementById('jacos-program-badge');
        if (badge && new URLSearchParams(window.location.search).get('p') === 'sd') {
            badge.textContent = 'Primary School Admissions';
        }
    })();
</script>
@include('partials.wa-float')
</body>
</html>