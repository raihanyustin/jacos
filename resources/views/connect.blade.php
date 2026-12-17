<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-TR3S39XZ"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    </script>
    
    @include('partials.seo-meta', [
        'seoTitle' => 'Link Hub JACOS - Jakarta Cosmopolite Islamic School',
        'seoDescription' => 'Official links of Jakarta Cosmopolite Islamic School (JACOS): admissions, WhatsApp, brochure and social media in one place.',
        'seoCanonical' => url('/connect'),
    ])
    <style>body{margin:0}
/* ==========================================================
   JACOS LINK HUB - RESPONSIVE FINAL (DESKTOP / TABLET / MOBILE)
   Letakkan setelah seluruh CSS lama agar aturan ini diprioritaskan.
   ========================================================== */
#jacos-linkhub {width:100%;max-width:100%;overflow-x:clip}
#jacos-linkhub .jl-desktop,#jacos-linkhub .jl-mobile {width:100%;min-width:0}
#jacos-linkhub .jl-desktop {display:none}
#jacos-linkhub .jl-mobile {display:block}
#jacos-linkhub :is(main,header,section,article,nav,footer,div){min-width:0}
#jacos-linkhub :is(h1,h2,h3,h4,p,a,span){overflow-wrap:break-word}
#jacos-linkhub img,#jacos-linkhub iframe {max-width:100%}
#jacos-linkhub section[aria-label="Jenjang Pendidikan"] article img {aspect-ratio:4/3;object-fit:cover}
#jacos-linkhub :is(a,button){touch-action:manipulation}

/* MOBILE - hingga 767px */
@media screen and (max-width:767px){
  #jacos-linkhub .jl-desktop{display:none !important}
  #jacos-linkhub .jl-mobile{display:block !important}
  #jacos-linkhub .jl-mobile main{width:100% !important;max-width:560px !important;margin:0 auto !important;padding:24px 16px 30px !important}
  #jacos-linkhub .jl-mobile header{padding:12px 4px 14px !important;margin-bottom:22px !important}
  #jacos-linkhub .jl-mobile header h1{font-size:clamp(21px,5.3vw,29px) !important;line-height:1.3 !important}
  #jacos-linkhub .jl-mobile header p{font-size:clamp(12px,3.2vw,14px) !important;line-height:1.65 !important}
  #jacos-linkhub .jl-mobile section[aria-label="Program Registrasi"]{grid-template-columns:repeat(2,minmax(0,1fr)) !important;gap:12px !important;margin-bottom:22px !important}
  #jacos-linkhub .jl-mobile section[aria-label="Program Registrasi"] article{padding:12px !important;min-width:0}
  #jacos-linkhub .jl-mobile section[aria-label="Program Registrasi"] article img {
  width: 100% !important;
  height: 100% !important;
  object-fit: cover !important;
  object-position: center center !important;
}
  #jacos-linkhub .jl-mobile section[aria-label="Program Registrasi"] h2{font-size:clamp(1px,3.1vw,15px) !important;line-height:1.4 !important}
  #jacos-linkhub .jl-mobile section[aria-label="Program Registrasi"] h2 {
  font-size: 10px !important;
  line-height: 1.4 !important;
}
  #jacos-linkhub .jl-mobile section[aria-label="Program Registrasi"] article a{font-size:10px !important;min-height:42px}
  #jacos-linkhub .jl-mobile nav[data-purpose="link-hub-menu"]{width:100% !important;padding:10px !important;gap:8px !important;margin-bottom:22px !important}
  #jacos-linkhub .jl-mobile nav[data-purpose="link-hub-menu"] > a{min-width:0;min-height:60px !important;padding:12px !important;gap:8px}
  #jacos-linkhub .jl-mobile nav[data-purpose="link-hub-menu"] > a .text-xs{font-size:12px !important;line-height:1.5 !important}
  #jacos-linkhub .jl-mobile section[data-purpose="social-links-bar"]{margin-bottom:22px !important}
  #jacos-linkhub .jl-mobile section[data-purpose="social-links-bar"] > div:last-child{flex-wrap:wrap !important;gap:10px !important}
  #jacos-linkhub .jl-mobile footer{width:100%;padding:22px 0 28px !important;gap:14px !important}
  #jacos-linkhub .jl-mobile footer nav{flex-wrap:wrap !important;justify-content:center !important;gap:8px !important}
  #jacos-linkhub .jl-mobile footer p{white-space:normal !important;overflow-wrap:anywhere;font-size:11px !important;line-height:1.65 !important}
}
/* Extra small phones */
@media screen and (max-width:359px){
  #jacos-linkhub .jl-mobile main{padding-left:12px !important;padding-right:12px !important}
  #jacos-linkhub .jl-mobile section[aria-label="Program Registrasi"]{gap:8px !important}
  #jacos-linkhub .jl-mobile section[aria-label="Program Registrasi"] article{padding:9px !important}
}
/* TABLET portrait and landscape - 768-1023px */
@media screen and (min-width:768px) and (max-width:1023px){
  #jacos-linkhub .jl-desktop{display:flex !important;flex-direction:column}
  #jacos-linkhub .jl-mobile{display:none !important}
  #jacos-linkhub .jl-desktop main{width:100% !important;max-width:900px !important;padding:34px 28px 55px !important;margin:0 auto !important}
  #jacos-linkhub .jl-desktop header{margin-bottom:30px !important}
  #jacos-linkhub .jl-desktop header > div:first-child{width:110px !important;height:110px !important}
  #jacos-linkhub .jl-desktop header h1{font-size:clamp(27px,3.5vw,34px) !important;line-height:1.3 !important}
  #jacos-linkhub .jl-desktop header p{font-size:14px !important;line-height:1.6 !important}
  #jacos-linkhub .jl-desktop section[aria-label="Jenjang Pendidikan"]{width:100% !important;max-width:800px !important;margin:0 auto 34px !important}
  #jacos-linkhub .jl-desktop section[aria-label="Jenjang Pendidikan"] > .grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr)) !important;gap:18px !important}
  #jacos-linkhub .jl-desktop section[aria-label="Jenjang Pendidikan"] article{padding:16px !important}
  #jacos-linkhub .jl-desktop section[aria-label="Jenjang Pendidikan"] article img{width:100% !important;height:auto !important;aspect-ratio:4/3 !important}
  #jacos-linkhub .jl-desktop section[aria-label="Jenjang Pendidikan"] article p{font-size:14px !important;line-height:1.6 !important}
  #jacos-linkhub .jl-desktop section[aria-label="Menu Utama"]{width:100% !important;max-width:760px !important;margin:0 auto 36px !important;padding:20px !important}
  #jacos-linkhub .jl-desktop section[aria-label="Menu Utama"] > a{width:100% !important;min-height:68px !important;padding:14px 18px !important}
  #jacos-linkhub .jl-desktop section[aria-label="Menu Utama"] > a .text-base{font-size:16px !important}
  #jacos-linkhub .jl-desktop section[aria-label="Menu Utama"] > a .text-xs{font-size:13px !important}
  #jacos-linkhub .jl-desktop section[aria-label="Stay Connected"]{max-width:760px !important;margin:0 auto 36px !important}
  #jacos-linkhub .jl-desktop section[aria-label="Virtual School Tour & Suasana Belajar JACOS"],
  #jacos-linkhub .jl-desktop section[aria-label="Kunjungi JACOS"]{width:100% !important;max-width:800px !important;margin:0 auto 28px !important}
  #jacos-linkhub .jl-desktop footer{padding:26px 20px 35px !important}
}
/* DESKTOP - 1024px+ */
@media screen and (min-width:1024px){
  #jacos-linkhub .jl-desktop{display:flex !important;flex-direction:column}
  #jacos-linkhub .jl-mobile{display:none !important}
  #jacos-linkhub .jl-desktop main{width:100% !important;max-width:1200px !important;margin:0 auto !important;padding:45px 36px 70px !important}
  #jacos-linkhub .jl-desktop section[aria-label="Jenjang Pendidikan"]{width:100% !important;max-width:1100px !important;margin:0 auto 45px !important}
  #jacos-linkhub .jl-desktop section[aria-label="Jenjang Pendidikan"] > .grid{width:100% !important;max-width:1050px !important;grid-template-columns:repeat(2,minmax(0,1fr)) !important;margin:0 auto !important;gap:30px !important}
  #jacos-linkhub .jl-desktop section[aria-label="Menu Utama"]{width:100% !important;max-width:1050px !important;margin:0 auto 48px !important}
  #jacos-linkhub .jl-desktop section[aria-label="Stay Connected"]{width:100% !important;max-width:1050px !important;margin:0 auto 48px !important}
  #jacos-linkhub .jl-desktop section[aria-label="Virtual School Tour & Suasana Belajar JACOS"],
  #jacos-linkhub .jl-desktop section[aria-label="Kunjungi JACOS"]{width:100% !important;max-width:950px !important;margin-left:auto !important;margin-right:auto !important;margin-bottom:34px !important}
}
/* WordPress theme / Elementor isolation */
#jacos-linkhub .jl-desktop footer,#jacos-linkhub .jl-mobile footer {float:none !important}
#jacos-linkhub a:focus-visible{outline:3px solid #f59e0b;outline-offset:3px}
@media (prefers-reduced-motion:reduce){#jacos-linkhub *,#jacos-linkhub *::before,#jacos-linkhub *::after{animation-duration:.01ms !important;transition-duration:.01ms !important}}

</style>
</head>
<body>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>


/* =========================================
   JACOS - CONTACT, BROCHURE & SOCIAL MEDIA
   DESKTOP RESPONSIVE FIX
========================================= */

@media screen and (min-width: 1024px) {

  /* CONTAINER MENU UTAMA */
  #jacos-linkhub .jl-desktop section[aria-label="Menu Utama"] {
    width: 100% !important;
    max-width: 1050px !important;
    padding: 28px !important;
    margin-left: auto !important;
    margin-right: auto !important;
    margin-bottom: 48px !important;
    border-radius: 24px !important;
  }

  /* SEMUA TOMBOL MENU */
  #jacos-linkhub .jl-desktop section[aria-label="Menu Utama"] > a {
    width: 100% !important;
    min-height: 85px !important;
    padding: 18px 26px !important;
    border-radius: 16px !important;
    gap: 20px !important;
  }

  /* JUDUL MENU */
  #jacos-linkhub .jl-desktop section[aria-label="Menu Utama"] > a .text-base {
    font-size: 19px !important;
    line-height: 1.4 !important;
  }

  /* DESKRIPSI MENU */
  #jacos-linkhub .jl-desktop section[aria-label="Menu Utama"] > a .text-xs {
    font-size: 15px !important;
    line-height: 1.6 !important;
  }

  /* ICON MENU */
  #jacos-linkhub .jl-desktop section[aria-label="Menu Utama"] > a .w-12.h-12 {
    width: 58px !important;
    height: 58px !important;
  }

  /* ICON SVG */
  #jacos-linkhub .jl-desktop section[aria-label="Menu Utama"] > a svg {
    width: 27px !important;
    height: 27px !important;
  }

  /* JARAK ANTAR TOMBOL */
  #jacos-linkhub .jl-desktop section[aria-label="Menu Utama"] > a + a {
    margin-top: 16px !important;
  }

  /* STAY CONNECTED */
  #jacos-linkhub .jl-desktop section[aria-label="Stay Connected"] {
    width: 100% !important;
    max-width: 1050px !important;
    margin: 0 auto 48px !important;
  }

  /* JUDUL STAY CONNECTED */
  #jacos-linkhub .jl-desktop section[aria-label="Stay Connected"] h3 {
    font-size: 15px !important;
    letter-spacing: 0.15em !important;
  }

  /* TOMBOL SOCIAL MEDIA */
  #jacos-linkhub .jl-desktop section[aria-label="Stay Connected"] a {
    width: 56px !important;
    height: 56px !important;
    padding: 14px !important;
  }

  /* ICON SOCIAL MEDIA */
  #jacos-linkhub .jl-desktop section[aria-label="Stay Connected"] a svg {
    width: 26px !important;
    height: 26px !important;
  }
}

/* =====================================
   JACOS - PERBESAR TAMPILAN DESKTOP
   ===================================== */

@media screen and (min-width: 1024px) {

  /* 1. CONTAINER UTAMA */
  #jacos-linkhub .jl-desktop main {
    width: 100% !important;
    max-width: 1200px !important;
    padding: 45px 35px 80px !important;
    margin-left: auto !important;
    margin-right: auto !important;
  }

  /* 2. LOGO SEKOLAH */
  #jacos-linkhub .jl-desktop header > div:first-child {
    width: 145px !important;
    height: 145px !important;
  }

  /* 3. JUDUL SEKOLAH */
  #jacos-linkhub .jl-desktop header h1 {
    font-size: 38px !important;
    line-height: 1.3 !important;
  }

  /* 4. TAGLINE */
  #jacos-linkhub .jl-desktop header p {
    font-size: 17px !important;
    line-height: 1.7 !important;
  }

  /* 5. CONTAINER DUA KARTU */
  #jacos-linkhub .jl-desktop section[aria-label="Jenjang Pendidikan"] {
    width: 100% !important;
    max-width: 1100px !important;
  }

  #jacos-linkhub .jl-desktop section[aria-label="Jenjang Pendidikan"] > .grid {
    width: 100% !important;
    max-width: 1050px !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 30px !important;
  }

  /* 6. KARTU PROGRAM */
  #jacos-linkhub .jl-desktop section[aria-label="Jenjang Pendidikan"] article {
    padding: 22px !important;
    border-radius: 22px !important;
  }

  /* 7. GAMBAR PROGRAM */
  #jacos-linkhub .jl-desktop section[aria-label="Jenjang Pendidikan"] article img {
    width: 100% !important;
    height: 280px !important;
    object-fit: cover !important;
  }

  /* 8. FONT DALAM KARTU */
  #jacos-linkhub .jl-desktop section[aria-label="Jenjang Pendidikan"] article p {
    font-size: 17px !important;
    line-height: 1.65 !important;
  }

  /* 9. TOMBOL PENDAFTARAN */
  #jacos-linkhub .jl-desktop section[aria-label="Jenjang Pendidikan"] article a {
    font-size: 15px !important;
    min-height: 50px !important;
  }

  /* 10. JARAK ANTAR BAGIAN */
  #jacos-linkhub .jl-desktop header {
    margin-bottom: 42px !important;
  }

  #jacos-linkhub .jl-desktop section[aria-label="Jenjang Pendidikan"] {
    margin-bottom: 45px !important;
  }
}

/* DESKTOP: 1024px ke atas */
@media screen and (min-width: 1024px) {

  /* Container utama */
  .main-container {
    width: 100%;
    max-width: 1100px;
    margin: 0 auto;
    padding: 40px 32px;
  }

  /* Logo sekolah */
  .school-logo {
    width: 110px;
    height: auto;
  }

  /* Judul utama */
  .school-title {
    font-size: 34px;
    line-height: 1.3;
    font-weight: 800;
  }

  /* Deskripsi sekolah */
  .school-description {
    font-size: 17px;
    line-height: 1.7;
  }

  /* Container kartu program */
  .program-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 28px;
    width: 100%;
    max-width: 1000px;
    margin: 35px auto;
  }

  /* Kartu */
  .program-card {
    padding: 20px;
    border-radius: 20px;
  }

  /* Gambar kartu */
  .program-card img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    border-radius: 14px;
  }

  /* Judul kartu */
  .program-card h3 {
    font-size: 21px;
    line-height: 1.4;
  }

  /* Deskripsi kartu */
  .program-card p {
    font-size: 16px;
    line-height: 1.7;
  }

  /* Tombol */
  .program-card a,
  .program-card button {
    font-size: 15px;
    min-height: 48px;
  }

  /* Bagian link dan kontak */
  .links-container {
    width: 100%;
    max-width: 1000px;
    margin: 30px auto;
  }

  .links-container a {
    font-size: 16px;
    min-height: 65px;
  }
}


/* ====================================
   JACOS FOOTER RESPONSIVE
   ==================================== */

/* DESKTOP */
@media (min-width: 1025px) {
  footer {
    padding: 35px 24px 45px !important;
    text-align: center;
  }

  footer h2,
  footer h3,
  footer h4 {
    font-size: 18px !important;
    line-height: 1.5 !important;
  }

  footer p,
  footer a,
  footer span {
    font-size: 14px !important;
    line-height: 1.8 !important;
  }

  footer .text-xs,
  footer .text-\[10px\],
  footer .text-\[9px\],
  footer .text-\[8px\] {
    font-size: 13px !important;
    line-height: 1.8 !important;
  }
}

/* TABLET */
@media (min-width: 768px) and (max-width: 1024px) {
  footer {
    padding: 30px 22px 40px !important;
    text-align: center;
  }

  footer h2,
  footer h3,
  footer h4 {
    font-size: 16px !important;
  }

  footer p,
  footer a,
  footer span,
  footer .text-xs,
  footer .text-\[10px\],
  footer .text-\[9px\],
  footer .text-\[8px\] {
    font-size: 13px !important;
    line-height: 1.7 !important;
  }
}

/* MOBILE */
@media (max-width: 767px) {
  footer {
    padding: 25px 16px 35px !important;
    text-align: center;
  }

  footer h2,
  footer h3,
  footer h4 {
    font-size: 15px !important;
    line-height: 1.5 !important;
  }

  footer p,
  footer a,
  footer span,
  footer .text-xs,
  footer .text-\[10px\],
  footer .text-\[9px\],
  footer .text-\[8px\] {
    font-size: 12px !important;
    line-height: 1.8 !important;
  }

  footer nav,
  footer .flex {
    flex-wrap: wrap;
    justify-content: center;
    row-gap: 8px;
  }

  footer a {
    overflow-wrap: anywhere;
  }
}

#jacos-linkhub,#jacos-linkhub *,#jacos-linkhub ::before,#jacos-linkhub ::after{box-sizing:border-box;border-width:0;border-style:solid;border-color:#e5e7eb}
#jacos-linkhub{position:relative;width:100%;overflow:hidden;line-height:1.5;font-size:16px;text-align:left;-webkit-text-size-adjust:100%}
#jacos-linkhub h1,#jacos-linkhub h2,#jacos-linkhub h3,#jacos-linkhub h4,#jacos-linkhub h5,#jacos-linkhub h6{margin:0;padding:0;font-size:inherit;font-weight:inherit;font-family:inherit;line-height:inherit;letter-spacing:inherit;color:inherit;text-transform:none;border:0;background:none}
#jacos-linkhub p,#jacos-linkhub figure,#jacos-linkhub blockquote{margin:0;padding:0;font-size:inherit;line-height:inherit;font-family:inherit;color:inherit}
#jacos-linkhub header,#jacos-linkhub footer,#jacos-linkhub main,#jacos-linkhub nav,#jacos-linkhub section,#jacos-linkhub article,#jacos-linkhub aside{display:block;margin:0;padding:0;max-width:none;float:none;background:none;box-shadow:none;border-radius:0}
#jacos-linkhub a{color:inherit;text-decoration:inherit;box-shadow:none;outline-offset:2px}
#jacos-linkhub a:hover,#jacos-linkhub a:focus{text-decoration:inherit}
#jacos-linkhub b,#jacos-linkhub strong{font-weight:bolder}
#jacos-linkhub img,#jacos-linkhub svg,#jacos-linkhub video,#jacos-linkhub iframe{display:block;vertical-align:middle}
#jacos-linkhub img,#jacos-linkhub video{max-width:100%;height:auto;margin:0;border-radius:0;box-shadow:none}
#jacos-linkhub svg{max-width:none}
#jacos-linkhub .jl-desktop{font-family:'Nunito',sans-serif;-webkit-font-smoothing:antialiased;background-color:#FFFFFF;color:#003B75}
#jacos-linkhub .jl-mobile{font-family:'Plus Jakarta Sans',sans-serif;-webkit-tap-highlight-color:transparent;background-color:#F8FAFC}
#jacos-linkhub .blob-bg{filter:blur(48px);opacity:.65;z-index:0}
#jacos-linkhub .custom-gradient-bg{background:radial-gradient(circle at 90% 5%,rgba(254,240,138,.35) 0%,transparent 45%),radial-gradient(circle at 10% 8%,rgba(219,234,254,.45) 0%,transparent 40%),radial-gradient(circle at 95% 85%,rgba(209,250,229,.35) 0%,transparent 45%),linear-gradient(180deg,#F9FBFE 0%,#FFFFFF 100%)}
*,:after,:before{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgba(59,130,246,.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: ;--tw-contain-size: ;--tw-contain-layout: ;--tw-contain-paint: ;--tw-contain-style: }::backdrop{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgba(59,130,246,.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: ;--tw-contain-size: ;--tw-contain-layout: ;--tw-contain-paint: ;--tw-contain-style: }#jacos-linkhub .pointer-events-none{pointer-events:none}#jacos-linkhub .absolute{position:absolute}#jacos-linkhub .relative{position:relative}#jacos-linkhub .inset-0{inset:0}#jacos-linkhub .-bottom-10{bottom:-2.5rem}#jacos-linkhub .-bottom-full{bottom:-100%}#jacos-linkhub .-left-1{left:-.25rem}#jacos-linkhub .-left-10{left:-2.5rem}#jacos-linkhub .-left-20{left:-5rem}#jacos-linkhub .-left-32{left:-8rem}#jacos-linkhub .-right-10{right:-2.5rem}#jacos-linkhub .-right-16{right:-4rem}#jacos-linkhub .-right-20{right:-5rem}#jacos-linkhub .-right-6{right:-1.5rem}#jacos-linkhub .-top-10{top:-2.5rem}#jacos-linkhub .-top-16{top:-4rem}#jacos-linkhub .-top-6{top:-1.5rem}#jacos-linkhub .-top-full{top:-100%}#jacos-linkhub .bottom-0{bottom:0}#jacos-linkhub .bottom-2\.5{bottom:.625rem}#jacos-linkhub .bottom-24{bottom:6rem}#jacos-linkhub .bottom-3\.5{bottom:.875rem}#jacos-linkhub .left-1\/2{left:50%}#jacos-linkhub .left-1\/4{left:25%}#jacos-linkhub .left-3{left:.75rem}#jacos-linkhub .left-3\.5{left:.875rem}#jacos-linkhub .left-4{left:1rem}#jacos-linkhub .left-6{left:1.5rem}#jacos-linkhub .left-8{left:2rem}#jacos-linkhub .right-2{right:.5rem}#jacos-linkhub .right-3{right:.75rem}#jacos-linkhub .right-3\.5{right:.875rem}#jacos-linkhub .right-4{right:1rem}#jacos-linkhub .right-6{right:1.5rem}#jacos-linkhub .right-8{right:2rem}#jacos-linkhub .top-1\/2{top:50%}#jacos-linkhub .top-10{top:2.5rem}#jacos-linkhub .top-14{top:3.5rem}#jacos-linkhub .top-28{top:7rem}#jacos-linkhub .top-3\.5{top:.875rem}#jacos-linkhub .top-4{top:1rem}#jacos-linkhub .top-\[42\%\]{top:42%}#jacos-linkhub .top-\[48\%\]{top:48%}#jacos-linkhub .top-\[480px\]{top:480px}#jacos-linkhub .top-\[520px\]{top:520px}#jacos-linkhub .top-\[58\%\]{top:58%}#jacos-linkhub .-z-0,#jacos-linkhub .z-0{z-index:0}#jacos-linkhub .z-10{z-index:10}#jacos-linkhub .z-20{z-index:20}#jacos-linkhub .mx-auto{margin-left:auto;margin-right:auto}#jacos-linkhub .mb-10{margin-bottom:2.5rem}#jacos-linkhub .mb-12{margin-bottom:3rem}#jacos-linkhub .mb-2{margin-bottom:.5rem}#jacos-linkhub .mb-2\.5{margin-bottom:.625rem}#jacos-linkhub .mb-3{margin-bottom:.75rem}#jacos-linkhub .mb-4{margin-bottom:1rem}#jacos-linkhub .mb-5{margin-bottom:1.25rem}#jacos-linkhub .mb-6{margin-bottom:1.5rem}#jacos-linkhub .mb-8{margin-bottom:2rem}#jacos-linkhub .ml-0\.5{margin-left:.125rem}#jacos-linkhub .ml-1{margin-left:.25rem}#jacos-linkhub .ml-2{margin-left:.5rem}#jacos-linkhub .mt-1{margin-top:.25rem}#jacos-linkhub .mt-1\.5{margin-top:.375rem}#jacos-linkhub .mt-2{margin-top:.5rem}#jacos-linkhub .mt-2\.5{margin-top:.625rem}#jacos-linkhub .mt-3{margin-top:.75rem}#jacos-linkhub .mt-5{margin-top:1.25rem}#jacos-linkhub .mt-6{margin-top:1.5rem}#jacos-linkhub .block{display:block}#jacos-linkhub .flex{display:flex}#jacos-linkhub .inline-flex{display:inline-flex}#jacos-linkhub .grid{display:grid}#jacos-linkhub .hidden{display:none}#jacos-linkhub .aspect-\[4\/3\]{aspect-ratio:4/3}#jacos-linkhub .aspect-video{aspect-ratio:16/9}#jacos-linkhub .h-1\.5{height:.375rem}#jacos-linkhub .h-10{height:2.5rem}#jacos-linkhub .h-11{height:2.75rem}#jacos-linkhub .h-12{height:3rem}#jacos-linkhub .h-16{height:4rem}#jacos-linkhub .h-2{height:.5rem}#jacos-linkhub .h-20{height:5rem}#jacos-linkhub .h-28{height:7rem}#jacos-linkhub .h-36{height:9rem}#jacos-linkhub .h-4{height:1rem}#jacos-linkhub .h-40{height:10rem}#jacos-linkhub .h-5{height:1.25rem}#jacos-linkhub .h-6{height:1.5rem}#jacos-linkhub .h-7{height:1.75rem}#jacos-linkhub .h-72{height:18rem}#jacos-linkhub .h-80{height:20rem}#jacos-linkhub .h-96{height:24rem}#jacos-linkhub .h-\[300\%\]{height:300%}#jacos-linkhub .h-auto{height:auto}#jacos-linkhub .h-full{height:100%}#jacos-linkhub .h-px{height:1px}#jacos-linkhub .min-h-\[230px\]{min-height:230px}#jacos-linkhub .min-h-\[36px\]{min-height:36px}#jacos-linkhub .min-h-\[46px\]{min-height:46px}#jacos-linkhub .min-h-\[58px\]{min-height:58px}#jacos-linkhub .min-h-\[66px\]{min-height:66px}#jacos-linkhub .min-h-\[68px\]{min-height:68px}#jacos-linkhub .w-1\.5{width:.375rem}#jacos-linkhub .w-1\/2{width:50%}#jacos-linkhub .w-10{width:2.5rem}#jacos-linkhub .w-11{width:2.75rem}#jacos-linkhub .w-12{width:3rem}#jacos-linkhub .w-16{width:4rem}#jacos-linkhub .w-2{width:.5rem}#jacos-linkhub .w-20{width:5rem}#jacos-linkhub .w-24{width:6rem}#jacos-linkhub .w-28{width:7rem}#jacos-linkhub .w-36{width:9rem}#jacos-linkhub .w-4{width:1rem}#jacos-linkhub .w-5{width:1.25rem}#jacos-linkhub .w-6{width:1.5rem}#jacos-linkhub .w-7{width:1.75rem}#jacos-linkhub .w-72{width:18rem}#jacos-linkhub .w-80{width:20rem}#jacos-linkhub .w-96{width:24rem}#jacos-linkhub .w-full{width:100%}#jacos-linkhub .min-w-0{min-width:0}#jacos-linkhub .max-w-4xl{max-width:56rem}#jacos-linkhub .max-w-\[520px\]{max-width:520px}#jacos-linkhub .max-w-\[560px\]{max-width:560px}#jacos-linkhub .max-w-\[780px\]{max-width:780px}#jacos-linkhub .max-w-\[800px\]{max-width:800px}#jacos-linkhub .max-w-lg{max-width:32rem}#jacos-linkhub .max-w-md{max-width:28rem}#jacos-linkhub .max-w-xl{max-width:36rem}#jacos-linkhub .max-w-xs{max-width:20rem}#jacos-linkhub .flex-1{flex:1 1 0%}#jacos-linkhub .flex-shrink-0{flex-shrink:0}#jacos-linkhub .-translate-x-1\/2{--tw-translate-x:-50%}#jacos-linkhub .-translate-x-1\/2,#jacos-linkhub .-translate-y-1\/2{transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#jacos-linkhub .-translate-y-1\/2{--tw-translate-y:-50%}#jacos-linkhub .rotate-45{--tw-rotate:45deg}#jacos-linkhub .rotate-45,#jacos-linkhub .transform{transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}@keyframes bounce{0%,to{transform:translateY(-25%);animation-timing-function:cubic-bezier(.8,0,1,1)}50%{transform:none;animation-timing-function:cubic-bezier(0,0,.2,1)}}#jacos-linkhub .animate-bounce{animation:bounce 1s infinite}@keyframes floatMedium{0%,to{transform:translateY(0) rotate(0deg)}50%{transform:translateY(-10px) rotate(-4deg)}}#jacos-linkhub .animate-float-medium{animation:floatMedium 3.8s ease-in-out infinite}@keyframes floatSlow{0%,to{transform:translateY(0) rotate(0deg)}50%{transform:translateY(-8px) rotate(3deg)}}#jacos-linkhub .animate-float-slow{animation:floatSlow 4.5s ease-in-out infinite}#jacos-linkhub .cursor-pointer{cursor:pointer}#jacos-linkhub .select-none{-webkit-user-select:none;-moz-user-select:none;user-select:none}#jacos-linkhub .grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr))}#jacos-linkhub .grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}#jacos-linkhub .flex-col{flex-direction:column}#jacos-linkhub .flex-wrap{flex-wrap:wrap}#jacos-linkhub .items-start{align-items:flex-start}#jacos-linkhub .items-end{align-items:flex-end}#jacos-linkhub .items-center{align-items:center}#jacos-linkhub .justify-center{justify-content:center}#jacos-linkhub .justify-between{justify-content:space-between}#jacos-linkhub .gap-1{gap:.25rem}#jacos-linkhub .gap-1\.5{gap:.375rem}#jacos-linkhub .gap-2{gap:.5rem}#jacos-linkhub .gap-2\.5{gap:.625rem}#jacos-linkhub .gap-3{gap:.75rem}#jacos-linkhub .gap-3\.5{gap:.875rem}#jacos-linkhub .gap-4{gap:1rem}#jacos-linkhub .gap-6{gap:1.5rem}#jacos-linkhub .gap-x-2{-moz-column-gap:.5rem;column-gap:.5rem}#jacos-linkhub .gap-x-6{-moz-column-gap:1.5rem;column-gap:1.5rem}#jacos-linkhub .gap-y-1{row-gap:.25rem}#jacos-linkhub .gap-y-2{row-gap:.5rem}#jacos-linkhub :is(.space-y-1\.5>:not([hidden])~:not([hidden])){--tw-space-y-reverse:0;margin-top:calc(.375rem*(1 - var(--tw-space-y-reverse)));margin-bottom:calc(.375rem*var(--tw-space-y-reverse))}#jacos-linkhub :is(.space-y-3\.5>:not([hidden])~:not([hidden])){--tw-space-y-reverse:0;margin-top:calc(.875rem*(1 - var(--tw-space-y-reverse)));margin-bottom:calc(.875rem*var(--tw-space-y-reverse))}#jacos-linkhub .self-start{align-self:flex-start}#jacos-linkhub .overflow-hidden{overflow:hidden}#jacos-linkhub .truncate{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}#jacos-linkhub .whitespace-nowrap{white-space:nowrap}#jacos-linkhub .rounded-2xl{border-radius:1rem}#jacos-linkhub .rounded-3xl{border-radius:1.5rem}#jacos-linkhub .rounded-full{border-radius:9999px}#jacos-linkhub .rounded-lg{border-radius:.5rem}#jacos-linkhub .rounded-md{border-radius:.375rem}#jacos-linkhub .rounded-xl{border-radius:.75rem}#jacos-linkhub .border{border-width:1px}#jacos-linkhub .border-0{border-width:0}#jacos-linkhub .border-2{border-width:2px}#jacos-linkhub .border-b{border-bottom-width:1px}#jacos-linkhub .border-t{border-top-width:1px}#jacos-linkhub .border-\[\#DDF3FF\]{--tw-border-opacity:1;border-color:rgb(221 243 255/var(--tw-border-opacity,1))}#jacos-linkhub .border-\[\#FFE5D6\]{--tw-border-opacity:1;border-color:rgb(255 229 214/var(--tw-border-opacity,1))}#jacos-linkhub .border-amber-100\/70{border-color:hsla(48,96%,89%,.7)}#jacos-linkhub .border-blue-100{--tw-border-opacity:1;border-color:rgb(219 234 254/var(--tw-border-opacity,1))}#jacos-linkhub .border-blue-200\/70{border-color:rgba(191,219,254,.7)}#jacos-linkhub .border-blue-300\/40{border-color:rgba(147,197,253,.4)}#jacos-linkhub .border-blue-50{--tw-border-opacity:1;border-color:rgb(239 246 255/var(--tw-border-opacity,1))}#jacos-linkhub .border-sky-200\/60{border-color:rgba(186,230,253,.6)}#jacos-linkhub .border-slate-100{--tw-border-opacity:1;border-color:rgb(241 245 249/var(--tw-border-opacity,1))}#jacos-linkhub .border-slate-200{--tw-border-opacity:1;border-color:rgb(226 232 240/var(--tw-border-opacity,1))}#jacos-linkhub .border-slate-200\/80{border-color:rgba(226,232,240,.8)}#jacos-linkhub .border-white{--tw-border-opacity:1;border-color:rgb(255 255 255/var(--tw-border-opacity,1))}#jacos-linkhub .border-white\/20{border-color:hsla(0,0%,100%,.2)}#jacos-linkhub .border-white\/30{border-color:hsla(0,0%,100%,.3)}#jacos-linkhub .bg-\[\#0d72b5\]{--tw-bg-opacity:1;background-color:rgb(13 114 181/var(--tw-bg-opacity,1))}#jacos-linkhub .bg-\[\#10B981\]{--tw-bg-opacity:1;background-color:rgb(16 185 129/var(--tw-bg-opacity,1))}#jacos-linkhub .bg-\[\#DDF3FF\]{--tw-bg-opacity:1;background-color:rgb(221 243 255/var(--tw-bg-opacity,1))}#jacos-linkhub .bg-\[\#DDF3FF\]\/40{background-color:rgba(221,243,255,.4)}#jacos-linkhub .bg-\[\#DDF3FF\]\/50{background-color:rgba(221,243,255,.5)}#jacos-linkhub .bg-\[\#DDF5E8\]{--tw-bg-opacity:1;background-color:rgb(221 245 232/var(--tw-bg-opacity,1))}#jacos-linkhub .bg-\[\#DDF5E8\]\/60{background-color:rgba(221,245,232,.6)}#jacos-linkhub .bg-\[\#F59E0B\]{--tw-bg-opacity:1;background-color:rgb(245 158 11/var(--tw-bg-opacity,1))}#jacos-linkhub .bg-\[\#FFE5D6\]{--tw-bg-opacity:1;background-color:rgb(255 229 214/var(--tw-bg-opacity,1))}#jacos-linkhub .bg-\[\#FFE5D6\]\/40{background-color:rgba(255,229,214,.4)}#jacos-linkhub .bg-\[\#FFF0B3\]{--tw-bg-opacity:1;background-color:rgb(255 240 179/var(--tw-bg-opacity,1))}#jacos-linkhub .bg-\[\#FFF0B3\]\/50{background-color:rgba(255,240,179,.5)}#jacos-linkhub .bg-\[\#FFF0B3\]\/60{background-color:rgba(255,240,179,.6)}#jacos-linkhub .bg-amber-100\/80{background-color:hsla(48,96%,89%,.8)}#jacos-linkhub .bg-amber-400{--tw-bg-opacity:1;background-color:rgb(251 191 36/var(--tw-bg-opacity,1))}#jacos-linkhub .bg-amber-50{--tw-bg-opacity:1;background-color:rgb(255 251 235/var(--tw-bg-opacity,1))}#jacos-linkhub .bg-blue-100\/70{background-color:rgba(219,234,254,.7)}#jacos-linkhub .bg-blue-50{--tw-bg-opacity:1;background-color:rgb(239 246 255/var(--tw-bg-opacity,1))}#jacos-linkhub .bg-blue-50\/80{background-color:rgba(239,246,255,.8)}#jacos-linkhub .bg-blue-50\/90{background-color:rgba(239,246,255,.9)}#jacos-linkhub .bg-emerald-500{--tw-bg-opacity:1;background-color:rgb(16 185 129/var(--tw-bg-opacity,1))}#jacos-linkhub .bg-jacos-blue{--tw-bg-opacity:1;background-color:rgb(0 102 217/var(--tw-bg-opacity,1))}#jacos-linkhub .bg-jacos-orange{--tw-bg-opacity:1;background-color:rgb(243 105 26/var(--tw-bg-opacity,1))}#jacos-linkhub .bg-red-100{--tw-bg-opacity:1;background-color:rgb(254 226 226/var(--tw-bg-opacity,1))}#jacos-linkhub .bg-sky-50{--tw-bg-opacity:1;background-color:rgb(240 249 255/var(--tw-bg-opacity,1))}#jacos-linkhub .bg-slate-100{--tw-bg-opacity:1;background-color:rgb(241 245 249/var(--tw-bg-opacity,1))}#jacos-linkhub .bg-slate-200\/80{background-color:rgba(226,232,240,.8)}#jacos-linkhub .bg-slate-50\/70{background-color:rgba(248,250,252,.7)}#jacos-linkhub .bg-slate-900{--tw-bg-opacity:1;background-color:rgb(15 23 42/var(--tw-bg-opacity,1))}#jacos-linkhub .bg-teal-100\/70{background-color:rgba(204,251,241,.7)}#jacos-linkhub .bg-white{--tw-bg-opacity:1;background-color:rgb(255 255 255/var(--tw-bg-opacity,1))}#jacos-linkhub .bg-white\/20{background-color:hsla(0,0%,100%,.2)}#jacos-linkhub .bg-white\/90{background-color:hsla(0,0%,100%,.9)}#jacos-linkhub .bg-white\/95{background-color:hsla(0,0%,100%,.95)}#jacos-linkhub .bg-gradient-to-b{background-image:linear-gradient(to bottom,var(--tw-gradient-stops))}#jacos-linkhub .bg-gradient-to-br{background-image:linear-gradient(to bottom right,var(--tw-gradient-stops))}#jacos-linkhub .bg-gradient-to-r{background-image:linear-gradient(to right,var(--tw-gradient-stops))}#jacos-linkhub .bg-gradient-to-t{background-image:linear-gradient(to top,var(--tw-gradient-stops))}#jacos-linkhub .from-\[\#0b5f97\]{--tw-gradient-from:#0b5f97 var(--tw-gradient-from-position);--tw-gradient-to:rgba(11,95,151,0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),var(--tw-gradient-to)}#jacos-linkhub .from-\[\#F2F9FF\]{--tw-gradient-from:#f2f9ff var(--tw-gradient-from-position);--tw-gradient-to:rgba(242,249,255,0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),var(--tw-gradient-to)}#jacos-linkhub .from-\[\#FFF9EE\]{--tw-gradient-from:#fff9ee var(--tw-gradient-from-position);--tw-gradient-to:rgba(255,249,238,0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),var(--tw-gradient-to)}#jacos-linkhub .from-\[\#FFFDF9\]{--tw-gradient-from:#fffdf9 var(--tw-gradient-from-position);--tw-gradient-to:rgba(255,253,249,0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),var(--tw-gradient-to)}#jacos-linkhub .from-amber-50\/60{--tw-gradient-from:rgba(255,251,235,.6) var(--tw-gradient-from-position);--tw-gradient-to:rgba(255,251,235,0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),var(--tw-gradient-to)}#jacos-linkhub .from-black\/75{--tw-gradient-from:rgba(0,0,0,.75) var(--tw-gradient-from-position);--tw-gradient-to:transparent var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),var(--tw-gradient-to)}#jacos-linkhub .from-black\/80{--tw-gradient-from:rgba(0,0,0,.8) var(--tw-gradient-from-position);--tw-gradient-to:transparent var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),var(--tw-gradient-to)}#jacos-linkhub .from-transparent{--tw-gradient-from:transparent var(--tw-gradient-from-position);--tw-gradient-to:transparent var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),var(--tw-gradient-to)}#jacos-linkhub .from-white{--tw-gradient-from:#fff var(--tw-gradient-from-position);--tw-gradient-to:hsla(0,0%,100%,0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),var(--tw-gradient-to)}#jacos-linkhub .from-white\/90{--tw-gradient-from:hsla(0,0%,100%,.9) var(--tw-gradient-from-position);--tw-gradient-to:hsla(0,0%,100%,0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),var(--tw-gradient-to)}#jacos-linkhub .from-white\/95{--tw-gradient-from:hsla(0,0%,100%,.95) var(--tw-gradient-from-position);--tw-gradient-to:hsla(0,0%,100%,0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),var(--tw-gradient-to)}#jacos-linkhub .via-\[\#0d72b5\]{--tw-gradient-to:rgba(13,114,181,0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),#0d72b5 var(--tw-gradient-via-position),var(--tw-gradient-to)}#jacos-linkhub .via-\[\#F4F9FF\]\/80{--tw-gradient-to:rgba(244,249,255,0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),rgba(244,249,255,.8) var(--tw-gradient-via-position),var(--tw-gradient-to)}#jacos-linkhub .via-black\/30{--tw-gradient-to:transparent var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),rgba(0,0,0,.3) var(--tw-gradient-via-position),var(--tw-gradient-to)}#jacos-linkhub .via-white{--tw-gradient-to:hsla(0,0%,100%,0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),#fff var(--tw-gradient-via-position),var(--tw-gradient-to)}#jacos-linkhub .via-white\/40{--tw-gradient-to:hsla(0,0%,100%,0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),hsla(0,0%,100%,.4) var(--tw-gradient-via-position),var(--tw-gradient-to)}#jacos-linkhub .to-\[\#094d7b\]{--tw-gradient-to:#094d7b var(--tw-gradient-to-position)}#jacos-linkhub .to-\[\#F2F9FF\]{--tw-gradient-to:#f2f9ff var(--tw-gradient-to-position)}#jacos-linkhub .to-\[\#F7FAFE\]{--tw-gradient-to:#f7fafe var(--tw-gradient-to-position)}#jacos-linkhub .to-black\/15{--tw-gradient-to:rgba(0,0,0,.15) var(--tw-gradient-to-position)}#jacos-linkhub .to-black\/40{--tw-gradient-to:rgba(0,0,0,.4) var(--tw-gradient-to-position)}#jacos-linkhub .to-transparent{--tw-gradient-to:transparent var(--tw-gradient-to-position)}#jacos-linkhub .to-white{--tw-gradient-to:#fff var(--tw-gradient-to-position)}#jacos-linkhub .to-white\/95{--tw-gradient-to:hsla(0,0%,100%,.95) var(--tw-gradient-to-position)}#jacos-linkhub .fill-current{fill:currentColor}#jacos-linkhub .fill-none{fill:none}#jacos-linkhub .stroke-current{stroke:currentColor}#jacos-linkhub .stroke-2{stroke-width:2}#jacos-linkhub .object-contain{-o-object-fit:contain;object-fit:contain}#jacos-linkhub .object-cover{-o-object-fit:cover;object-fit:cover}#jacos-linkhub .object-center{-o-object-position:center;object-position:center}#jacos-linkhub .p-2{padding:.5rem}#jacos-linkhub .p-2\.5{padding:.625rem}#jacos-linkhub .p-3{padding:.75rem}#jacos-linkhub .p-3\.5{padding:.875rem}#jacos-linkhub .p-4{padding:1rem}#jacos-linkhub .p-5{padding:1.25rem}#jacos-linkhub .p-6{padding:1.5rem}#jacos-linkhub .px-1{padding-left:.25rem;padding-right:.25rem}#jacos-linkhub .px-2{padding-left:.5rem;padding-right:.5rem}#jacos-linkhub .px-3{padding-left:.75rem;padding-right:.75rem}#jacos-linkhub .px-3\.5{padding-left:.875rem;padding-right:.875rem}#jacos-linkhub .px-4{padding-left:1rem;padding-right:1rem}#jacos-linkhub .px-5{padding-left:1.25rem;padding-right:1.25rem}#jacos-linkhub .px-6{padding-left:1.5rem;padding-right:1.5rem}#jacos-linkhub .py-0\.5{padding-top:.125rem;padding-bottom:.125rem}#jacos-linkhub .py-1{padding-top:.25rem;padding-bottom:.25rem}#jacos-linkhub .py-1\.5{padding-top:.375rem;padding-bottom:.375rem}#jacos-linkhub .py-2{padding-top:.5rem;padding-bottom:.5rem}#jacos-linkhub .py-3{padding-top:.75rem;padding-bottom:.75rem}#jacos-linkhub .py-6{padding-top:1.5rem;padding-bottom:1.5rem}#jacos-linkhub .pb-1{padding-bottom:.25rem}#jacos-linkhub .pb-20{padding-bottom:5rem}#jacos-linkhub .pb-4{padding-bottom:1rem}#jacos-linkhub .pb-8{padding-bottom:2rem}#jacos-linkhub .pr-2{padding-right:.5rem}#jacos-linkhub .pt-10{padding-top:2.5rem}#jacos-linkhub .pt-2{padding-top:.5rem}#jacos-linkhub .pt-4{padding-top:1rem}#jacos-linkhub .pt-6{padding-top:1.5rem}#jacos-linkhub .text-left{text-align:left}#jacos-linkhub .text-center{text-align:center}#jacos-linkhub .text-2xl{font-size:1.5rem;line-height:2rem}#jacos-linkhub .text-\[10px\]{font-size:10px}#jacos-linkhub .text-\[11px\]{font-size:11px}#jacos-linkhub .text-\[12px\]{font-size:12px}#jacos-linkhub .text-\[13\.5px\]{font-size:13.5px}#jacos-linkhub .text-\[14px\]{font-size:14px}#jacos-linkhub .text-\[9px\]{font-size:9px}#jacos-linkhub .text-base{font-size:1rem;line-height:1.5rem}#jacos-linkhub .text-lg{font-size:1.125rem;line-height:1.75rem}#jacos-linkhub .text-sm{font-size:.875rem;line-height:1.25rem}#jacos-linkhub .text-xl{font-size:1.25rem;line-height:1.75rem}#jacos-linkhub .text-xs{font-size:.75rem;line-height:1rem}#jacos-linkhub .font-black{font-weight:900}#jacos-linkhub .font-bold{font-weight:700}#jacos-linkhub .font-extrabold{font-weight:800}#jacos-linkhub .font-medium{font-weight:500}#jacos-linkhub .font-normal{font-weight:400}#jacos-linkhub .font-semibold{font-weight:600}#jacos-linkhub .uppercase{text-transform:uppercase}#jacos-linkhub .leading-normal{line-height:1.5}#jacos-linkhub .leading-relaxed{line-height:1.625}#jacos-linkhub .leading-snug{line-height:1.375}#jacos-linkhub .leading-tight{line-height:1.25}#jacos-linkhub .tracking-\[0\.2em\]{letter-spacing:.2em}#jacos-linkhub .tracking-tight{letter-spacing:-.025em}#jacos-linkhub .tracking-wide{letter-spacing:.025em}#jacos-linkhub .tracking-wider{letter-spacing:.05em}#jacos-linkhub .tracking-widest{letter-spacing:.1em}#jacos-linkhub .text-\[\#003B75\]{--tw-text-opacity:1;color:rgb(0 59 117/var(--tw-text-opacity,1))}#jacos-linkhub .text-\[\#0284C7\]{--tw-text-opacity:1;color:rgb(2 132 199/var(--tw-text-opacity,1))}#jacos-linkhub .text-\[\#0d72b5\]{--tw-text-opacity:1;color:rgb(13 114 181/var(--tw-text-opacity,1))}#jacos-linkhub .text-\[\#B45309\]{--tw-text-opacity:1;color:rgb(180 83 9/var(--tw-text-opacity,1))}#jacos-linkhub .text-\[\#C2410C\]{--tw-text-opacity:1;color:rgb(194 65 12/var(--tw-text-opacity,1))}#jacos-linkhub .text-amber-400{--tw-text-opacity:1;color:rgb(251 191 36/var(--tw-text-opacity,1))}#jacos-linkhub .text-amber-500\/70{color:rgba(245,158,11,.7)}#jacos-linkhub .text-amber-700{--tw-text-opacity:1;color:rgb(180 83 9/var(--tw-text-opacity,1))}#jacos-linkhub .text-blue-100{--tw-text-opacity:1;color:rgb(219 234 254/var(--tw-text-opacity,1))}#jacos-linkhub .text-jacos-blue{--tw-text-opacity:1;color:rgb(0 102 217/var(--tw-text-opacity,1))}#jacos-linkhub .text-navy-900{--tw-text-opacity:1;color:rgb(0 59 117/var(--tw-text-opacity,1))}#jacos-linkhub .text-red-600{--tw-text-opacity:1;color:rgb(220 38 38/var(--tw-text-opacity,1))}#jacos-linkhub .text-sky-400{--tw-text-opacity:1;color:rgb(56 189 248/var(--tw-text-opacity,1))}#jacos-linkhub .text-slate-300{--tw-text-opacity:1;color:rgb(203 213 225/var(--tw-text-opacity,1))}#jacos-linkhub .text-slate-400{--tw-text-opacity:1;color:rgb(148 163 184/var(--tw-text-opacity,1))}#jacos-linkhub .text-slate-500{--tw-text-opacity:1;color:rgb(100 116 139/var(--tw-text-opacity,1))}#jacos-linkhub .text-slate-600{--tw-text-opacity:1;color:rgb(71 85 105/var(--tw-text-opacity,1))}#jacos-linkhub .text-slate-700{--tw-text-opacity:1;color:rgb(51 65 85/var(--tw-text-opacity,1))}#jacos-linkhub .text-slate-800{--tw-text-opacity:1;color:rgb(30 41 59/var(--tw-text-opacity,1))}#jacos-linkhub .text-teal-700{--tw-text-opacity:1;color:rgb(15 118 110/var(--tw-text-opacity,1))}#jacos-linkhub .text-white{--tw-text-opacity:1;color:rgb(255 255 255/var(--tw-text-opacity,1))}#jacos-linkhub .text-white\/50{color:hsla(0,0%,100%,.5)}#jacos-linkhub .text-white\/80{color:hsla(0,0%,100%,.8)}#jacos-linkhub .text-white\/90{color:hsla(0,0%,100%,.9)}#jacos-linkhub .text-white\/95{color:hsla(0,0%,100%,.95)}#jacos-linkhub .underline-offset-2{text-underline-offset:2px}#jacos-linkhub .antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}#jacos-linkhub .opacity-80{opacity:.8}#jacos-linkhub .opacity-85{opacity:.85}#jacos-linkhub .opacity-90{opacity:.9}#jacos-linkhub .shadow-\[0_8px_20px_rgba\(13\2c 114\2c 181\2c 0\.35\)\]{--tw-shadow:0 8px 20px rgba(13,114,181,.35);--tw-shadow-colored:0 8px 20px var(--tw-shadow-color)}#jacos-linkhub .shadow-\[0_8px_20px_rgba\(13\2c 114\2c 181\2c 0\.35\)\],#jacos-linkhub .shadow-card{box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#jacos-linkhub .shadow-card{--tw-shadow:0 8px 30px rgba(0,59,117,.06);--tw-shadow-colored:0 8px 30px var(--tw-shadow-color)}#jacos-linkhub .shadow-inner{--tw-shadow:inset 0 2px 4px 0 rgba(0,0,0,.05);--tw-shadow-colored:inset 0 2px 4px 0 var(--tw-shadow-color)}#jacos-linkhub .shadow-inner,#jacos-linkhub .shadow-lg{box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#jacos-linkhub .shadow-lg{--tw-shadow:0 10px 15px -3px rgba(0,0,0,.1),0 4px 6px -4px rgba(0,0,0,.1);--tw-shadow-colored:0 10px 15px -3px var(--tw-shadow-color),0 4px 6px -4px var(--tw-shadow-color)}#jacos-linkhub .shadow-md{--tw-shadow:0 4px 6px -1px rgba(0,0,0,.1),0 2px 4px -2px rgba(0,0,0,.1);--tw-shadow-colored:0 4px 6px -1px var(--tw-shadow-color),0 2px 4px -2px var(--tw-shadow-color)}#jacos-linkhub .shadow-md,#jacos-linkhub .shadow-sm{box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#jacos-linkhub .shadow-sm{--tw-shadow:0 1px 2px 0 rgba(0,0,0,.05);--tw-shadow-colored:0 1px 2px 0 var(--tw-shadow-color)}#jacos-linkhub .shadow-xl{--tw-shadow:0 20px 25px -5px rgba(0,0,0,.1),0 8px 10px -6px rgba(0,0,0,.1);--tw-shadow-colored:0 20px 25px -5px var(--tw-shadow-color),0 8px 10px -6px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#jacos-linkhub .ring-4{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(4px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow,0 0 #0000)}#jacos-linkhub .ring-\[\#DDF3FF\]{--tw-ring-opacity:1;--tw-ring-color:rgb(221 243 255/var(--tw-ring-opacity,1))}#jacos-linkhub .ring-white{--tw-ring-opacity:1;--tw-ring-color:rgb(255 255 255/var(--tw-ring-opacity,1))}#jacos-linkhub .ring-white\/90{--tw-ring-color:hsla(0,0%,100%,.9)}#jacos-linkhub .blur-xl{--tw-blur:blur(24px)}#jacos-linkhub .blur-xl,#jacos-linkhub .drop-shadow{filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}#jacos-linkhub .drop-shadow{--tw-drop-shadow:drop-shadow(0 1px 2px rgba(0,0,0,.1)) drop-shadow(0 1px 1px rgba(0,0,0,.06))}#jacos-linkhub .drop-shadow-md{--tw-drop-shadow:drop-shadow(0 4px 3px rgba(0,0,0,.07)) drop-shadow(0 2px 2px rgba(0,0,0,.06))}#jacos-linkhub .drop-shadow-md,#jacos-linkhub .drop-shadow-sm{filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}#jacos-linkhub .drop-shadow-sm{--tw-drop-shadow:drop-shadow(0 1px 1px rgba(0,0,0,.05))}#jacos-linkhub .filter{filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}#jacos-linkhub .backdrop-blur-sm{--tw-backdrop-blur:blur(4px);-webkit-backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia);backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia)}#jacos-linkhub .transition{transition-property:color,background-color,border-color,text-decoration-color,fill,stroke,opacity,box-shadow,transform,filter,-webkit-backdrop-filter;transition-property:color,background-color,border-color,text-decoration-color,fill,stroke,opacity,box-shadow,transform,filter,backdrop-filter;transition-property:color,background-color,border-color,text-decoration-color,fill,stroke,opacity,box-shadow,transform,filter,backdrop-filter,-webkit-backdrop-filter;transition-timing-function:cubic-bezier(.4,0,.2,1);transition-duration:.15s}#jacos-linkhub .transition-all{transition-property:all;transition-timing-function:cubic-bezier(.4,0,.2,1);transition-duration:.15s}#jacos-linkhub .transition-colors{transition-property:color,background-color,border-color,text-decoration-color,fill,stroke;transition-timing-function:cubic-bezier(.4,0,.2,1);transition-duration:.15s}#jacos-linkhub .transition-transform{transition-property:transform;transition-timing-function:cubic-bezier(.4,0,.2,1);transition-duration:.15s}#jacos-linkhub .duration-150{transition-duration:.15s}#jacos-linkhub .duration-200{transition-duration:.2s}#jacos-linkhub .duration-300{transition-duration:.3s}#jacos-linkhub .duration-500{transition-duration:.5s}#jacos-linkhub :is(.selection\:bg-\[\#FFF0B3\] *)::-moz-selection{--tw-bg-opacity:1;background-color:rgb(255 240 179/var(--tw-bg-opacity,1))}#jacos-linkhub :is(.selection\:bg-\[\#FFF0B3\] *)::selection{--tw-bg-opacity:1;background-color:rgb(255 240 179/var(--tw-bg-opacity,1))}#jacos-linkhub :is(.selection\:bg-blue-100 *)::-moz-selection{--tw-bg-opacity:1;background-color:rgb(219 234 254/var(--tw-bg-opacity,1))}#jacos-linkhub :is(.selection\:bg-blue-100 *)::selection{--tw-bg-opacity:1;background-color:rgb(219 234 254/var(--tw-bg-opacity,1))}#jacos-linkhub :is(.selection\:text-\[\#003B75\] *)::-moz-selection{--tw-text-opacity:1;color:rgb(0 59 117/var(--tw-text-opacity,1))}#jacos-linkhub :is(.selection\:text-\[\#003B75\] *)::selection{--tw-text-opacity:1;color:rgb(0 59 117/var(--tw-text-opacity,1))}#jacos-linkhub :is(.selection\:text-navy-900 *)::-moz-selection{--tw-text-opacity:1;color:rgb(0 59 117/var(--tw-text-opacity,1))}#jacos-linkhub :is(.selection\:text-navy-900 *)::selection{--tw-text-opacity:1;color:rgb(0 59 117/var(--tw-text-opacity,1))}#jacos-linkhub .selection\:bg-\[\#FFF0B3\]::-moz-selection{--tw-bg-opacity:1;background-color:rgb(255 240 179/var(--tw-bg-opacity,1))}#jacos-linkhub .selection\:bg-\[\#FFF0B3\]::selection{--tw-bg-opacity:1;background-color:rgb(255 240 179/var(--tw-bg-opacity,1))}#jacos-linkhub .selection\:bg-blue-100::-moz-selection{--tw-bg-opacity:1;background-color:rgb(219 234 254/var(--tw-bg-opacity,1))}#jacos-linkhub .selection\:bg-blue-100::selection{--tw-bg-opacity:1;background-color:rgb(219 234 254/var(--tw-bg-opacity,1))}#jacos-linkhub .selection\:text-\[\#003B75\]::-moz-selection{--tw-text-opacity:1;color:rgb(0 59 117/var(--tw-text-opacity,1))}#jacos-linkhub .selection\:text-\[\#003B75\]::selection{--tw-text-opacity:1;color:rgb(0 59 117/var(--tw-text-opacity,1))}#jacos-linkhub .selection\:text-navy-900::-moz-selection{--tw-text-opacity:1;color:rgb(0 59 117/var(--tw-text-opacity,1))}#jacos-linkhub .selection\:text-navy-900::selection{--tw-text-opacity:1;color:rgb(0 59 117/var(--tw-text-opacity,1))}#jacos-linkhub .hover\:-translate-y-0\.5:hover{--tw-translate-y:-0.125rem}#jacos-linkhub .hover\:-translate-y-0\.5:hover,#jacos-linkhub .hover\:-translate-y-1:hover{transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#jacos-linkhub .hover\:-translate-y-1:hover{--tw-translate-y:-0.25rem}#jacos-linkhub .hover\:scale-105:hover{--tw-scale-x:1.05;--tw-scale-y:1.05}#jacos-linkhub .hover\:scale-105:hover,#jacos-linkhub .hover\:scale-\[1\.015\]:hover{transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#jacos-linkhub .hover\:scale-\[1\.015\]:hover{--tw-scale-x:1.015;--tw-scale-y:1.015}#jacos-linkhub .hover\:border-\[\#0066D9\]:hover{--tw-border-opacity:1;border-color:rgb(0 102 217/var(--tw-border-opacity,1))}#jacos-linkhub .hover\:border-\[\#0284C7\]:hover{--tw-border-opacity:1;border-color:rgb(2 132 199/var(--tw-border-opacity,1))}#jacos-linkhub .hover\:border-\[\#67e8f9\]:hover{--tw-border-opacity:1;border-color:rgb(103 232 249/var(--tw-border-opacity,1))}#jacos-linkhub .hover\:border-\[\#DDF3FF\]:hover{--tw-border-opacity:1;border-color:rgb(221 243 255/var(--tw-border-opacity,1))}#jacos-linkhub .hover\:border-\[\#F59E0B\]:hover{--tw-border-opacity:1;border-color:rgb(245 158 11/var(--tw-border-opacity,1))}#jacos-linkhub .hover\:border-\[\#FDBA74\]:hover{--tw-border-opacity:1;border-color:rgb(253 186 116/var(--tw-border-opacity,1))}#jacos-linkhub .hover\:border-\[\#FFE5D6\]:hover{--tw-border-opacity:1;border-color:rgb(255 229 214/var(--tw-border-opacity,1))}#jacos-linkhub .hover\:border-\[\#FFF0B3\]:hover{--tw-border-opacity:1;border-color:rgb(255 240 179/var(--tw-border-opacity,1))}#jacos-linkhub .hover\:border-blue-200:hover{--tw-border-opacity:1;border-color:rgb(191 219 254/var(--tw-border-opacity,1))}#jacos-linkhub .hover\:border-pink-200:hover{--tw-border-opacity:1;border-color:rgb(251 207 232/var(--tw-border-opacity,1))}#jacos-linkhub .hover\:border-red-200:hover{--tw-border-opacity:1;border-color:rgb(254 202 202/var(--tw-border-opacity,1))}#jacos-linkhub .hover\:border-slate-400:hover{--tw-border-opacity:1;border-color:rgb(148 163 184/var(--tw-border-opacity,1))}#jacos-linkhub .hover\:bg-\[\#0b5f97\]:hover{--tw-bg-opacity:1;background-color:rgb(11 95 151/var(--tw-bg-opacity,1))}#jacos-linkhub .hover\:bg-\[\#F0F9FF\]:hover{--tw-bg-opacity:1;background-color:rgb(240 249 255/var(--tw-bg-opacity,1))}#jacos-linkhub .hover\:bg-\[\#FFF9EE\]:hover{--tw-bg-opacity:1;background-color:rgb(255 249 238/var(--tw-bg-opacity,1))}#jacos-linkhub .hover\:bg-\[\#FFFDF5\]:hover{--tw-bg-opacity:1;background-color:rgb(255 253 245/var(--tw-bg-opacity,1))}#jacos-linkhub .hover\:bg-slate-100\/80:hover{background-color:rgba(241,245,249,.8)}#jacos-linkhub .hover\:text-\[\#0066D9\]:hover{--tw-text-opacity:1;color:rgb(0 102 217/var(--tw-text-opacity,1))}#jacos-linkhub .hover\:text-\[\#C2410C\]:hover{--tw-text-opacity:1;color:rgb(194 65 12/var(--tw-text-opacity,1))}#jacos-linkhub .hover\:text-black:hover{--tw-text-opacity:1;color:rgb(0 0 0/var(--tw-text-opacity,1))}#jacos-linkhub .hover\:text-jacos-blue:hover{--tw-text-opacity:1;color:rgb(0 102 217/var(--tw-text-opacity,1))}#jacos-linkhub .hover\:text-pink-600:hover{--tw-text-opacity:1;color:rgb(219 39 119/var(--tw-text-opacity,1))}#jacos-linkhub .hover\:text-red-600:hover{--tw-text-opacity:1;color:rgb(220 38 38/var(--tw-text-opacity,1))}#jacos-linkhub .hover\:text-white:hover{--tw-text-opacity:1;color:rgb(255 255 255/var(--tw-text-opacity,1))}#jacos-linkhub .hover\:shadow-\[0_12px_28px_rgba\(13\2c 114\2c 181\2c 0\.5\)\]:hover{--tw-shadow:0 12px 28px rgba(13,114,181,.5);--tw-shadow-colored:0 12px 28px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#jacos-linkhub .hover\:shadow-lg:hover{--tw-shadow:0 10px 15px -3px rgba(0,0,0,.1),0 4px 6px -4px rgba(0,0,0,.1);--tw-shadow-colored:0 10px 15px -3px var(--tw-shadow-color),0 4px 6px -4px var(--tw-shadow-color)}#jacos-linkhub .hover\:shadow-lg:hover,#jacos-linkhub .hover\:shadow-md:hover{box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#jacos-linkhub .hover\:shadow-md:hover{--tw-shadow:0 4px 6px -1px rgba(0,0,0,.1),0 2px 4px -2px rgba(0,0,0,.1);--tw-shadow-colored:0 4px 6px -1px var(--tw-shadow-color),0 2px 4px -2px var(--tw-shadow-color)}#jacos-linkhub .hover\:shadow-xl:hover{--tw-shadow:0 20px 25px -5px rgba(0,0,0,.1),0 8px 10px -6px rgba(0,0,0,.1);--tw-shadow-colored:0 20px 25px -5px var(--tw-shadow-color),0 8px 10px -6px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#jacos-linkhub .hover\:brightness-95:hover{--tw-brightness:brightness(.95);filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}#jacos-linkhub .active\:scale-95:active{--tw-scale-x:.95;--tw-scale-y:.95}#jacos-linkhub .active\:scale-95:active,#jacos-linkhub .active\:scale-\[0\.99\]:active{transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#jacos-linkhub .active\:scale-\[0\.99\]:active{--tw-scale-x:0.99;--tw-scale-y:0.99}#jacos-linkhub .active\:bg-\[\#0052b0\]:active{--tw-bg-opacity:1;background-color:rgb(0 82 176/var(--tw-bg-opacity,1))}#jacos-linkhub .active\:bg-\[\#d8560d\]:active{--tw-bg-opacity:1;background-color:rgb(216 86 13/var(--tw-bg-opacity,1))}#jacos-linkhub :is(.group:hover .group-hover\:translate-x-0\.5){--tw-translate-x:0.125rem;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#jacos-linkhub :is(.group:hover .group-hover\:translate-x-1){--tw-translate-x:0.25rem;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#jacos-linkhub :is(.group:hover .group-hover\:scale-105){--tw-scale-x:1.05;--tw-scale-y:1.05;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#jacos-linkhub :is(.group:hover .group-hover\:scale-110){--tw-scale-x:1.1;--tw-scale-y:1.1;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#jacos-linkhub :is(.group:hover .group-hover\:bg-\[\#ba1a1a\]){--tw-bg-opacity:1;background-color:rgb(186 26 26/var(--tw-bg-opacity,1))}#jacos-linkhub :is(.group:hover .group-hover\:from-black\/85){--tw-gradient-from:rgba(0,0,0,.85) var(--tw-gradient-from-position);--tw-gradient-to:transparent var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),var(--tw-gradient-to)}#jacos-linkhub :is(.group:hover .group-hover\:text-\[\#0066D9\]){--tw-text-opacity:1;color:rgb(0 102 217/var(--tw-text-opacity,1))}#jacos-linkhub :is(.group:hover .group-hover\:text-white){--tw-text-opacity:1;color:rgb(255 255 255/var(--tw-text-opacity,1))}@media (min-width:640px){#jacos-linkhub .sm\:inline{display:inline}#jacos-linkhub .sm\:aspect-\[21\/9\]{aspect-ratio:21/9}#jacos-linkhub .sm\:h-20{height:5rem}#jacos-linkhub .sm\:h-32{height:8rem}#jacos-linkhub .sm\:h-8{height:2rem}#jacos-linkhub .sm\:w-20{width:5rem}#jacos-linkhub .sm\:w-32{width:8rem}#jacos-linkhub .sm\:w-8{width:2rem}#jacos-linkhub .sm\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}#jacos-linkhub .sm\:flex-row{flex-direction:row}#jacos-linkhub .sm\:items-center{align-items:center}#jacos-linkhub .sm\:gap-4{gap:1rem}#jacos-linkhub .sm\:p-5{padding:1.25rem}#jacos-linkhub .sm\:p-7{padding:1.75rem}#jacos-linkhub .sm\:p-8{padding:2rem}#jacos-linkhub .sm\:px-0{padding-left:0;padding-right:0}#jacos-linkhub .sm\:px-6{padding-left:1.5rem;padding-right:1.5rem}#jacos-linkhub .sm\:text-3xl{font-size:1.875rem;line-height:2.25rem}#jacos-linkhub .sm\:text-base{font-size:1rem;line-height:1.5rem}#jacos-linkhub .sm\:text-sm{font-size:.875rem;line-height:1.25rem}#jacos-linkhub .sm\:text-xl{font-size:1.25rem;line-height:1.75rem}#jacos-linkhub .sm\:text-xs{font-size:.75rem;line-height:1rem}}@media (min-width:768px){#jacos-linkhub .md\:col-span-6{grid-column:span 6/span 6}#jacos-linkhub .md\:block{display:block}#jacos-linkhub .md\:flex{display:flex}#jacos-linkhub .md\:hidden{display:none}#jacos-linkhub .md\:min-h-\[270px\]{min-height:270px}#jacos-linkhub .md\:grid-cols-12{grid-template-columns:repeat(12,minmax(0,1fr))}#jacos-linkhub .md\:border-b-0{border-bottom-width:0}#jacos-linkhub .md\:border-r{border-right-width:1px}#jacos-linkhub .md\:text-4xl{font-size:2.25rem;line-height:2.5rem}}@media (min-width:1024px){#jacos-linkhub .lg\:left-12{left:3rem}#jacos-linkhub .lg\:left-14{left:3.5rem}#jacos-linkhub .lg\:right-14{right:3.5rem}#jacos-linkhub .lg\:right-16{right:4rem}}
/* UKURAN JUDUL SEKOLAH - MOBILE */
@media screen and (max-width: 767px) {

  #jacos-linkhub .jl-mobile header h1 {
    font-size: 18px !important;
    line-height: 1.4 !important;
    font-weight: 800 !important;
    letter-spacing: -0.3px !important;
  }

}
/* TAGLINE SEKOLAH - MOBILE */
@media screen and (max-width: 767px) {

  #jacos-linkhub .jl-mobile header p {
    font-size: 9px !important;
    line-height: 1.5 !important;
    letter-spacing: 0 !important;
    white-space: normal !important;
    overflow-wrap: break-word !important;
    max-width: 100% !important;
    text-align: center !important;
  }

}
/* COPYRIGHT FOOTER - MOBILE */
@media screen and (max-width: 767px) {

  #jacos-linkhub .jl-mobile footer[data-purpose="link-hub-footer"] > div > p {
    font-size: 9px !important;
    line-height: 1.6 !important;
    font-weight: 600 !important;
    letter-spacing: 0 !important;
    white-space: normal !important;
    overflow-wrap: break-word !important;
    text-align: center !important;
    max-width: 100% !important;
  }

}
/* DESKTOP */
@media screen and (min-width: 1025px) {
  #jacos-linkhub .jl-desktop header > div:first-child {
    width: 145px !important;
    height: 145px !important;
  }
}

/* TABLET */
@media screen and (min-width: 768px) and (max-width: 1024px) {
  #jacos-linkhub .jl-desktop header > div:first-child {
    width: 120px !important;
    height: 120px !important;
  }
}

/* MOBILE */
@media screen and (max-width: 767px) {
  #jacos-linkhub .jl-mobile
  header[data-purpose="school-identity"] > img {
    width: 100px !important;
    height: auto !important;
  }
}
/* TOMBOL GET DIRECTIONS - DESKTOP */
@media (min-width: 1025px) {
  .jacos-page a[href*="maps"] {
    font-size: 16px !important;
    padding: 14px 28px !important;
    border-radius: 30px !important;
    min-height: 48px;
  }
}

/* UKURAN BUTTON GET DIRECTIONS - DESKTOP */
@media screen and (min-width: 1024px) {

  #jacos-linkhub .jl-desktop
  section[aria-label="Kunjungi JACOS"]
  a[href*="google.com/maps/place/"] {

    font-size: 15px !important;
    padding: 10px 10px !important;
    min-height: 5px !important;
    border-radius: 30px !important;
    gap: 10px !important;
    line-height: 1.4 !important;
  }

  /* Ukuran ikon */
  #jacos-linkhub .jl-desktop
  section[aria-label="Kunjungi JACOS"]
  a[href*="google.com/maps/place/"] svg {
    width: 20px !important;
    height: 20px !important;
  }

}

/* JACOS YOUTUBE CLICK-TO-PLAY */
#jacos-linkhub button[data-jacos-video-play] {
  display: block;
  width: 100%;
  padding: 0;
  border: 0;
  text-align: left;
  cursor: pointer;
  font: inherit;
  color: inherit;
}

#jacos-linkhub .jacos-video-active {
  position: relative;
  width: 100%;
  overflow: hidden;
  background: #000;
}

#jacos-linkhub .jacos-video-active iframe {
  position: absolute;
  inset: 0;
  display: block;
  width: 100% !important;
  height: 100% !important;
  border: 0 !important;
}

/* UKURAN DISPLAY VIDEO JACOS */

/* DESKTOP */
@media (min-width: 1024px) {
  #jacos-linkhub .jl-desktop
  [data-jacos-video-play],
  #jacos-linkhub .jl-desktop
  .jacos-video-active {
    width: 100% !important;
    max-width: 850px !important;
    aspect-ratio: 16 / 9 !important;
    height: auto !important;
    margin: 0 auto !important;
  }
}

/* TABLET */
@media (min-width: 768px) and (max-width: 1023px) {
  #jacos-linkhub .jl-desktop
  [data-jacos-video-play],
  #jacos-linkhub .jl-desktop
  .jacos-video-active {
    width: 100% !important;
    max-width: 700px !important;
    aspect-ratio: 16 / 9 !important;
    height: auto !important;
    margin: 0 auto !important;
  }
}

/* MOBILE */
@media (max-width: 767px) {
  #jacos-linkhub .jl-mobile
  [data-jacos-video-play],
  #jacos-linkhub .jl-mobile
  .jacos-video-active {
    width: 100% !important;
    max-width: 100% !important;
    aspect-ratio: 16 / 9 !important;
    height: auto !important;
    margin: 0 auto !important;
  }
}
/* =====================================
   JACOS - PANAH MENU SEJAJAR
   DESKTOP, TABLET & MOBILE
===================================== */

#jacos-linkhub .jl-desktop
section[aria-label="Menu Utama"] > a {
  position: relative !important;
  width: 100% !important;
  padding-right: 65px !important;
}

/* POSISI SEMUA PANAH */
#jacos-linkhub .jl-desktop
section[aria-label="Menu Utama"] > a > div:last-child {
  position: absolute !important;
  right: 25px !important;
  top: 50% !important;
  transform: translateY(-50%) !important;
  margin: 0 !important;
  flex-shrink: 0 !important;
}

/* UKURAN PANAH */
#jacos-linkhub .jl-desktop
section[aria-label="Menu Utama"] > a > div:last-child svg {
  width: 22px !important;
  height: 22px !important;
}

/* TABLET */
@media (min-width: 768px) and (max-width: 1024px) {
  #jacos-linkhub .jl-desktop
  section[aria-label="Menu Utama"] > a > div:last-child {
    right: 22px !important;
  }
}

/* MOBILE */
@media (max-width: 767px) {
  #jacos-linkhub .jl-mobile
  section[aria-label="Menu Utama"] > a {
    position: relative !important;
    padding-right: 55px !important;
  }

  #jacos-linkhub .jl-mobile
  section[aria-label="Menu Utama"] > a > div:last-child {
    position: absolute !important;
    right: 18px !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    margin: 0 !important;
  }
}
/* =====================================
   JACOS - UKURAN FOTO KARTU PROGRAM
===================================== */

/* CONTAINER FOTO */
#jacos-linkhub .jl-desktop
section[aria-label="Jenjang Pendidikan"] article
div.aspect-\[4\/3\] {
    width: 100% !important;
    height: 250px !important;
    aspect-ratio: auto !important;
    overflow: hidden !important;
    border-radius: 12px !important;
}

/* FOTO MENGIKUTI CONTAINER */
#jacos-linkhub .jl-desktop
section[aria-label="Jenjang Pendidikan"] article
div.aspect-\[4\/3\] img {
    display: block !important;
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    border-radius: 0 !important;
}

/* TABLET */
@media (min-width: 768px) and (max-width: 1023px) {
    #jacos-linkhub .jl-desktop
    section[aria-label="Jenjang Pendidikan"] article
    div.aspect-\[4\/3\] {
        height: 200px !important;
    }
}

/* MOBILE */
@media (max-width: 767px) {
    #jacos-linkhub .jl-mobile
    section[aria-label="Jenjang Pendidikan"] article img {
        width: 100% !important;
        height: 140px !important;
        object-fit: cover !important;
        border-radius: 10px !important;
    }
}
/* UKURAN GAMBAR KHUSUS MOBILE */
@media (max-width: 767px) {

  .jacos-page .mobile-image-card {
    width: 100% !important;
    height: 100px !important;
    object-fit: cover !important;
    border-radius: 10px !important;
  }

}
/* =====================================
   JACOS - PANAH MENU MOBILE SEJAJAR
===================================== */

@media screen and (max-width: 767px) {

  /* MENU UTAMA */
  #jacos-linkhub .jl-mobile
  nav[data-purpose="link-hub-menu"] > a {
    position: relative !important;
    width: 100% !important;
    padding-right: 40px !important;
  }

  /* SEMUA PANAH */
  #jacos-linkhub .jl-mobile
  nav[data-purpose="link-hub-menu"] > a > svg {
    position: absolute !important;
    right: 16px !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    width: 10px !important;
    height: 10px !important;
    margin: 0 !important;
    flex-shrink: 0 !important;
  }

}
/* UKURAN JUDUL PROGRAM - DESKTOP */
@media screen and (min-width: 1024px) {
  #jacos-linkhub .jl-desktop
  section[aria-label="Jenjang Pendidikan"] article h2 {
    font-size: 26px !important;
    line-height: 1.3 !important;
  }
}
/* UKURAN GAMBAR PROGRAM REGISTRASI */

/* DESKTOP & TABLET */
#jacos-linkhub .jl-desktop
section[aria-label="Jenjang Pendidikan"] article img {
    width: 648px !important;
    max-width: 100% !important;
    height: auto !important;
    aspect-ratio: 648 / 518 !important;
    object-fit: contain !important;
    object-position: center !important;
}

/* MOBILE */
@media screen and (max-width: 767px) {
    #jacos-linkhub .jl-mobile
    section[aria-label="Program Registrasi"] article img {
        width: 100% !important;
        height: auto !important;
        aspect-ratio: 648 / 518 !important;
        object-fit: contain !important;
        object-position: center !important;
    }
}
/* =====================================
   GAMBAR PROGRAM DESKTOP - 648 X 518
===================================== */

@media screen and (min-width: 1024px) {

  /* CONTAINER GAMBAR */
  #jacos-linkhub .jl-desktop
  section[aria-label="Jenjang Pendidikan"]
  article div.aspect-\[4\/3\] {
    width: 100% !important;
    max-width: 648px !important;
    height: auto !important;
    aspect-ratio: 648 / 518 !important;
    overflow: hidden !important;
    border-radius: 12px !important;
    margin-left: auto !important;
    margin-right: auto !important;
  }

  /* GAMBAR */
  #jacos-linkhub .jl-desktop
  section[aria-label="Jenjang Pendidikan"]
  article div.aspect-\[4\/3\] img {
    display: block !important;
    width: 100% !important;
    height: 100% !important;
    aspect-ratio: 648 / 518 !important;
    object-fit: contain !important;
    object-position: center center !important;
  }

}
/* =====================================
   GAMBAR PROGRAM - IPHONE 16
   RASIO 648 X 518 PX
===================================== */

@media screen and (min-width: 390px) and (max-width: 430px) {

  /* BINGKAI GAMBAR */
  #jacos-linkhub .jl-mobile
  section[aria-label="Program Registrasi"]
  article > div:has(> img) {
    width: 100% !important;
    height: auto !important;
    aspect-ratio: 648 / 518 !important;
    overflow: hidden !important;
  }

  /* GAMBAR PRESCHOOL & PRIMARY */
  #jacos-linkhub .jl-mobile
  section[aria-label="Program Registrasi"] article img {
    display: block !important;
    width: 100% !important;
    height: 100% !important;
    aspect-ratio: 648 / 518 !important;
    object-fit: contain !important;
    object-position: center center !important;
  }

}
/* ======================================
   JACOS - BINGKAI MENGIKUTI GAMBAR MOBILE
====================================== */

@media screen and (max-width: 767px) {

  /* Bingkai kedua gambar */
  #jacos-linkhub .jl-mobile
  section[aria-label="Program Registrasi"]
  article > div:has(> img) {
    width: 100% !important;
    height: auto !important;
    min-height: 0 !important;
    aspect-ratio: 648 / 518 !important;
    overflow: hidden !important;
    border-radius: 10px !important;
  }

  /* Gambar menyesuaikan bingkai */
  #jacos-linkhub .jl-mobile
  section[aria-label="Program Registrasi"]
  article > div > img {
    display: block !important;
    width: 100% !important;
    height: auto !important;
    aspect-ratio: 648 / 518 !important;
    object-fit: contain !important;
    object-position: center center !important;
  }

}

.jacos-visit {
  max-width: 1290px;
  margin: 40px auto;
  border: 2px solid #d9f1fc;
  border-radius: 36px;
  overflow: hidden;
  background: #f8faff;
  box-shadow: 0 8px 18px rgba(0, 55, 90, .08);
  font-family: inherit;
}

.visit-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 30px;
  padding: 50px 45px;
  background: #fff;
}

.visit-heading {
  display: flex;
  align-items: center;
  gap: 18px;
}

.visit-pin {
  width: 65px;
  height: 65px;
  border-radius: 22px;
  background: #def3ff;
  display: grid;
  place-items: center;
  font-size: 27px;
}

.visit-label {
  display: inline-block;
  background: #dff4ff;
  color: #1479b9;
  padding: 5px 16px;
  border-radius: 30px;
  font-size: 15px;
  font-weight: 700;
}

.visit-heading h2 {
  margin: 8px 0 0;
  font-size: 30px;
  line-height: 1.2;
  color: #073d70;
}

.visit-header > p {
  max-width: 480px;
  color: #728093;
  font-size: 17px;
  line-height: 1.6;
  text-align: right;
  margin: 0;
}

.visit-cards {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 38px;
  padding: 45px;
}

.visit-card {
  min-width: 0;
  background: #fff;
  border: 2px solid #e2f2fa;
  border-radius: 27px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  box-shadow: 0 3px 8px rgba(0,0,0,.04);
}

.visit-card.kindergarten {
  border-color: #ffe7d4;
}

.visit-map {
  height: 235px;
  position: relative;
  overflow: hidden;
  background: #edf3f6;
}

.visit-map iframe {
  width: 100%;
  height: 100%;
  border: 0;
  display: block;
}

.map-label {
  position: absolute;
  top: 22px;
  left: 20px;
  z-index: 2;
  padding: 10px 16px;
  border-radius: 25px;
  background: #fff0b4;
  color: #0b4674;
  font-weight: 700;
  font-size: 16px;
  pointer-events: none;
}

.primary .map-label {
  background: #dff3ff;
  color: #167bb8;
}

.visit-details {
  padding: 26px 28px;
  display: flex;
  flex-direction: column;
  flex: 1;
}

.visit-details h3 {
  margin: 0 0 12px;
  color: #073d70;
  font-size: 24px;
  line-height: 1.3;
}

.visit-details > p {
  color: #697588;
  font-size: 16px;
  line-height: 1.8;
  margin: 0 0 15px;
}

.visit-hours {
  display: flex;
  align-items: baseline;
  gap: 10px;
  font-weight: 600;
}

.status-dot {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background: #18b988;
  flex-shrink: 0;
}

.visit-footer {
  border-top: 1px solid #edf0f4;
  padding-top: 15px;
  margin-top: auto;
}

.directions-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 62px;
  width: 255px;
  max-width: 100%;
  border-radius: 19px;
  background: #fff0b4;
  color: #073d70 !important;
  text-decoration: none !important;
  font-size: 17px;
  font-weight: 700;
  transition: .2s ease;
}

.primary .directions-btn {
  background: #1178b8;
  color: #fff !important;
}

.directions-btn:hover {
  transform: translateY(-2px);
  filter: brightness(.96);
}

/* RESPONSIVE MOBILE */
@media (max-width: 767px) {
  .jacos-visit {
    margin: 20px 12px;
    border-radius: 22px;
  }

  .visit-header {
    flex-direction: column;
    align-items: flex-start;
    padding: 26px 20px;
    gap: 18px;
  }

  .visit-heading h2 {
    font-size: 24px;
  }

  .visit-header > p {
    text-align: left;
    font-size: 14px;
  }

  .visit-cards {
    grid-template-columns: 1fr;
    gap: 22px;
    padding: 20px 15px;
  }

  .visit-map {
    height: 200px;
  }

  .visit-details {
    padding: 22px 20px;
  }

  .visit-details h3 {
    font-size: 20px;
  }

  .visit-details > p {
    font-size: 14px;
  }

  .map-label {
    font-size: 13px;
    padding: 8px 12px;
  }

  .directions-btn {
    width: 100%;
    min-height: 54px;
    font-size: 15px;
  }
}


/* ===== JACOS VISIT - BORDER, ICON, DIVIDER & RESPONSIVE ===== */
#jacos-linkhub .jacos-visit {
  border: 2px solid #D9F1FC !important;
  border-radius: 36px !important;
  overflow: hidden !important;
  background: #F8FAFC !important;
  box-shadow: 0 5px 12px rgba(0,59,117,.10) !important;
}
#jacos-linkhub .visit-header {
  position: relative !important;
  background: #FFFFFF !important;
}
/* Garis melintang penuh antara VISIT JACOS dan kartu Maps */
#jacos-linkhub .visit-header::after {
  content: "";
  display: block !important;
  position: absolute !important;
  left: 0 !important;
  right: 0 !important;
  bottom: 0 !important;
  height: 2px !important;
  background: #DDF3FF !important;
  z-index: 2;
}
#jacos-linkhub .visit-pin {
  width: 65px;
  height: 65px;
  background: #DFF3FF !important;
  border-radius: 22px !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  flex-shrink: 0;
}
#jacos-linkhub .visit-pin svg {
  display: block !important;
  width: 27px !important;
  height: 27px !important;
}
#jacos-linkhub .visit-card.kindergarten {
  border: 2px solid #FFE5D6 !important;
  border-radius: 27px !important;
  overflow: hidden !important;
}
#jacos-linkhub .visit-card.primary {
  border: 2px solid #DDF3FF !important;
  border-radius: 27px !important;
  overflow: hidden !important;
}
/* Tampilan mobile */
@media screen and (max-width: 767px) {
  #jacos-linkhub .jl-mobile .jacos-visit {
    width: auto !important;
    max-width: 100% !important;
    margin: 20px 0 !important;
    border: 2px solid #D9F1FC !important;
    border-radius: 22px !important;
  }
  #jacos-linkhub .jl-mobile .visit-header {
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    gap: 16px !important;
    padding: 24px 18px !important;
  }
  #jacos-linkhub .jl-mobile .visit-heading {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
  }
  #jacos-linkhub .jl-mobile .visit-pin {
    width: 48px !important;
    height: 48px !important;
    border-radius: 16px !important;
  }
  #jacos-linkhub .jl-mobile .visit-pin svg {
    width: 23px !important;
    height: 23px !important;
  }
  #jacos-linkhub .jl-mobile .visit-heading h2 {
    font-size: 22px !important;
    line-height: 1.25 !important;
  }
  #jacos-linkhub .jl-mobile .visit-label {
    font-size: 11px !important;
    padding: 4px 12px !important;
  }
  #jacos-linkhub .jl-mobile .visit-header > p {
    font-size: 13px !important;
    line-height: 1.6 !important;
    text-align: left !important;
  }
  #jacos-linkhub .jl-mobile .visit-cards {
    display: grid !important;
    grid-template-columns: minmax(0,1fr) !important;
    gap: 18px !important;
    padding: 20px 14px !important;
  }
  #jacos-linkhub .jl-mobile .visit-card.kindergarten,
  #jacos-linkhub .jl-mobile .visit-card.primary {
    border-radius: 20px !important;
  }
  #jacos-linkhub .jl-mobile .visit-map {
    height: 190px !important;
    min-height: 0 !important;
  }
  #jacos-linkhub .jl-mobile .visit-details {
    padding: 18px 16px !important;
  }
  #jacos-linkhub .jl-mobile .visit-details h3 {
    font-size: 19px !important;
  }
  #jacos-linkhub .jl-mobile .visit-details > p {
    font-size: 13px !important;
    line-height: 1.65 !important;
  }
  #jacos-linkhub .jl-mobile .map-label {
    top: 12px !important;
    left: 12px !important;
    font-size: 12px !important;
    padding: 7px 11px !important;
  }
  #jacos-linkhub .jl-mobile .directions-btn {
    width: 100% !important;
    min-height: 48px !important;
    font-size: 14px !important;
  }
}


/* ======================================================
   DISCOVER JACOS — MOBILE MATCH DESKTOP CARD DESIGN
   Override khusus mobile, tidak mengubah desain desktop
   ====================================================== */
@media screen and (max-width: 767px) {
  #jacos-linkhub .jl-mobile .jacos-visit {
    box-sizing: border-box !important;
    width: 100% !important;
    max-width: 100% !important;
    margin: 24px auto !important;
    border: 2px solid #D9F1FC !important;
    border-radius: 23px !important;
    overflow: hidden !important;
    background: #F8FAFC !important;
    box-shadow: 0 6px 14px rgba(0, 59, 117, .10) !important;
  }

  #jacos-linkhub .jl-mobile .visit-header {
    display: flex !important;
    flex-direction: column !important;
    align-items: stretch !important;
    justify-content: flex-start !important;
    gap: 14px !important;
    padding: 22px 18px 24px !important;
    position: relative !important;
    background: #FFFFFF !important;
    border-bottom: 1px solid #DDF3FF !important;
  }

  #jacos-linkhub .jl-mobile .visit-header::after {
    content: "" !important;
    display: block !important;
    position: absolute !important;
    bottom: 0 !important;
    left: 0 !important;
    right: 0 !important;
    height: 1px !important;
    background: #DDF3FF !important;
  }

  #jacos-linkhub .jl-mobile .visit-heading {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    gap: 12px !important;
  }

  #jacos-linkhub .jl-mobile .visit-pin {
    width: 54px !important;
    height: 54px !important;
    border-radius: 17px !important;
    flex: 0 0 54px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    background: #DFF3FF !important;
  }
  #jacos-linkhub .jl-mobile .visit-pin svg {
    display: block !important;
    width: 25px !important;
    height: 25px !important;
  }

  #jacos-linkhub .jl-mobile .visit-label {
    display: inline-block !important;
    padding: 4px 12px !important;
    border-radius: 999px !important;
    color: #1479B9 !important;
    background: #DFF3FF !important;
    font-size: 10px !important;
    line-height: 1.4 !important;
    font-weight: 800 !important;
  }
  #jacos-linkhub .jl-mobile .visit-heading h2 {
    margin: 5px 0 0 !important;
    color: #073D70 !important;
    font-size: 20px !important;
    line-height: 1.25 !important;
    font-weight: 800 !important;
  }
  #jacos-linkhub .jl-mobile .visit-header > p {
    margin: 0 !important;
    max-width: 100% !important;
    text-align: left !important;
    color: #697588 !important;
    font-size: 12px !important;
    line-height: 1.65 !important;
    font-weight: 400 !important;
  }

  #jacos-linkhub .jl-mobile .visit-cards {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) !important;
    gap: 18px !important;
    padding: 20px 14px 24px !important;
    background: #F8FAFC !important;
  }
  #jacos-linkhub .jl-mobile .visit-card {
    min-width: 0 !important;
    display: flex !important;
    flex-direction: column !important;
    background: #FFFFFF !important;
    border-radius: 20px !important;
    overflow: hidden !important;
    box-shadow: 0 2px 7px rgba(0, 59, 117, .05) !important;
  }
  #jacos-linkhub .jl-mobile .visit-card.kindergarten {
    border: 2px solid #FFE5D6 !important;
  }
  #jacos-linkhub .jl-mobile .visit-card.primary {
    border: 2px solid #DDF3FF !important;
  }

  #jacos-linkhub .jl-mobile .visit-map {
    position: relative !important;
    height: 196px !important;
    min-height: 0 !important;
    overflow: hidden !important;
    background: #EDF3F6 !important;
  }
  #jacos-linkhub .jl-mobile .visit-map iframe {
    display: block !important;
    width: 100% !important;
    height: 100% !important;
    max-width: none !important;
    border: 0 !important;
  }
  #jacos-linkhub .jl-mobile .map-label {
    position: absolute !important;
    top: 14px !important;
    left: 12px !important;
    right: auto !important;
    z-index: 2 !important;
    max-width: calc(100% - 24px) !important;
    padding: 7px 11px !important;
    background: #FFF0B4 !important;
    color: #073D70 !important;
    border-radius: 20px !important;
    font-size: 12px !important;
    font-weight: 800 !important;
    line-height: 1.35 !important;
    pointer-events: none !important;
  }
  #jacos-linkhub .jl-mobile .primary .map-label {
    background: #DFF3FF !important;
    color: #1479B9 !important;
  }
  #jacos-linkhub .jl-mobile .visit-details {
    display: flex !important;
    flex-direction: column !important;
    flex: 1 1 auto !important;
    padding: 18px 17px 19px !important;
  }
  #jacos-linkhub .jl-mobile .visit-details h3 {
    margin: 0 0 7px !important;
    color: #073D70 !important;
    font-size: 18px !important;
    font-weight: 800 !important;
    line-height: 1.3 !important;
  }
  #jacos-linkhub .jl-mobile .visit-details > p {
    margin: 0 0 13px !important;
    color: #697588 !important;
    font-size: 12px !important;
    line-height: 1.65 !important;
    font-weight: 500 !important;
  }
  #jacos-linkhub .jl-mobile .visit-hours {
    display: flex !important;
    align-items: baseline !important;
    gap: 8px !important;
    font-weight: 700 !important;
  }
  #jacos-linkhub .jl-mobile .status-dot {
    width: 9px !important;
    height: 9px !important;
    flex: 0 0 9px !important;
    border-radius: 50% !important;
    background: #18B988 !important;
  }
  #jacos-linkhub .jl-mobile .visit-footer {
    margin-top: auto !important;
    padding-top: 14px !important;
    border-top: 1px solid #EDF0F4 !important;
  }
  #jacos-linkhub .jl-mobile .directions-btn {
    display: flex !important;
    width: 100% !important;
    min-height: 48px !important;
    align-items: center !important;
    justify-content: center !important;
    border-radius: 15px !important;
    font-size: 13px !important;
    font-weight: 800 !important;
    text-decoration: none !important;
    background: #FFF0B4 !important;
    color: #073D70 !important;
  }
  #jacos-linkhub .jl-mobile .primary .directions-btn {
    background: #1178B8 !important;
    color: #FFFFFF !important;
  }
}

@media screen and (max-width: 359px) {
  #jacos-linkhub .jl-mobile .visit-cards {
    padding-left: 10px !important;
    padding-right: 10px !important;
  }
  #jacos-linkhub .jl-mobile .visit-heading h2 {
    font-size: 18px !important;
  }
  #jacos-linkhub .jl-mobile .visit-map {
    height: 175px !important;
  }
}

</style>
<div id="jacos-linkhub">
    <!-- ===== TAMPILAN DESKTOP (layar >= 768px) ===== -->
    <div class="jl-desktop hidden md:flex bg-white text-[#003B75] antialiased relative flex flex-col justify-between selection:bg-[#FFF0B3] selection:text-[#003B75]">
<!-- BACKGROUND ORGANIC PASTEL BLOBS -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden select-none z-0">
        <div class="blob-bg absolute -top-16 -left-20 w-80 h-80 rounded-full bg-[#DDF3FF]"></div>
        <div class="blob-bg absolute top-28 -right-20 w-96 h-96 rounded-full bg-[#FFF0B3]"><svg class="w-6 h-6"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                    stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"></path>
            </svg></div>
        <div class="blob-bg absolute top-[48%] -left-32 w-88 h-88 rounded-full bg-[#FFE5D6]"></div>
        <div class="blob-bg absolute bottom-24 -right-16 w-80 h-80 rounded-full bg-[#DDF5E8]"></div>
        <div class="blob-bg absolute bottom-0 left-1/4 w-72 h-72 rounded-full bg-[#DDF3FF]"></div>
    </div>
    <!-- SUBTLE FLOATING DOODLES (OUTSIDE CONTENT) -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden z-10 hidden md:block">
        <!-- Friendly Smiling Sun (Top Right) -->
        <div class="absolute top-10 right-8 lg:right-16 animate-float-slow opacity-85">
            <svg fill="none" height="68" viewBox="0 0 100 100" width="68" xmlns="http://www.w3.org/2000/svg">
                <circle cx="50" cy="50" fill="#FDE047" r="24" stroke="#F59E0B" stroke-width="4"></circle>
                <!-- Sun Rays -->
                <path d="M50 14V22M50 78V86M14 50H22M78 50H86M24 24L30 30M70 70L76 76M24 76L30 70M70 30L76 24"
                    stroke="#F59E0B" stroke-linecap="round" stroke-width="4.5"></path>
                <!-- Smiling Face -->
                <circle cx="42" cy="46" fill="#003B75" r="3"></circle>
                <circle cx="58" cy="46" fill="#003B75" r="3"></circle>
                <path d="M43 56C47 60 53 60 57 56" stroke="#003B75" stroke-linecap="round" stroke-width="3"></path>
            </svg>
        </div>
        <!-- Soft Playful Cloud (Top Left) -->
        <div class="absolute top-14 left-8 lg:left-14 animate-float-medium opacity-80">
            <svg fill="none" height="46" viewBox="0 0 100 60" width="74" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M25 48H78C88 48 94 40 92 31C90 22 81 18 73 20C70 10 59 6 49 10C42 4 30 7 26 16C16 18 10 26 12 36C14 44 19 48 25 48Z"
                    fill="#DDF3FF" stroke="#38BDF8" stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5">
                </path>
                <circle cx="40" cy="28" fill="#0284C7" r="2.5"></circle>
                <circle cx="58" cy="28" fill="#0284C7" r="2.5"></circle>
                <path d="M46 34C48 37 50 37 52 34" stroke="#0284C7" stroke-linecap="round" stroke-width="2.5"></path>
            </svg>
        </div>
        <!-- Cheerful Little Star (Mid Right) -->
        <div class="absolute top-[42%] right-6 lg:right-14 animate-float-slow opacity-85">
            <svg fill="none" height="44" viewBox="0 0 60 60" width="44" xmlns="http://www.w3.org/2000/svg">
                <path d="M30 6L37 22L54 23L41 34L45 51L30 42L15 51L19 34L6 23L23 22L30 6Z" fill="#FFF0B3"
                    stroke="#F59E0B" stroke-linejoin="round" stroke-width="3"></path>
                <circle cx="26" cy="30" fill="#B45309" r="1.8"></circle>
                <circle cx="34" cy="30" fill="#B45309" r="1.8"></circle>
                <path d="M28 35C29.5 36.5 30.5 36.5 32 35" stroke="#B45309" stroke-linecap="round" stroke-width="1.8">
                </path>
            </svg>
        </div>
        <!-- Playful Little Pencil & Sparkles (Mid-Bottom Left) -->
        <div class="absolute top-[58%] left-6 lg:left-12 animate-float-medium opacity-80">
            <svg fill="none" height="52" viewBox="0 0 60 60" width="52" xmlns="http://www.w3.org/2000/svg">
                <g transform="rotate(35 30 30)">
                    <rect fill="#FFD2C0" height="32" rx="4" stroke="#F97316" stroke-width="3" width="14" x="18" y="10">
                    </rect>
                    <path d="M18 42L25 54L32 42H18Z" fill="#FED7AA" stroke="#F97316" stroke-linejoin="round"
                        stroke-width="3"></path>
                    <path d="M23 50L25 54L27 50H23Z" fill="#003B75"></path>
                    <rect fill="#F472B6" height="6" rx="2" stroke="#DB2777" stroke-width="2.5" width="14" x="18" y="6">
                    </rect>
                </g>
            </svg>
        </div>
    </div>
    <!-- Main Container -->
    <main class="w-full max-w-4xl mx-auto px-4 sm:px-6 pt-6 pb-20 relative z-20">
        <!-- 1. IDENTITAS DI TENGAH (Joyful Header) -->
        <header class="relative mb-10 pt-6 pb-4 flex flex-col items-center text-center">
            <!-- Logo JACOS -->
            <div
                class="mb-3 w-28 h-28 sm:w-32 sm:h-32 flex items-center justify-center p-2 rounded-3xl bg-white/90 shadow-md ring-4 ring-[#DDF3FF] transition-transform duration-300 hover:scale-105">
                <img alt="Logo JACOS Islamic School" class="w-full h-full object-contain filter drop-shadow-sm"
                    src="data:image/webp;base64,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">
            </div>
            <!-- Handle JACOS -->
            <!-- Nama Sekolah -->
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-[#003B75] tracking-tight mb-2">
                Jakarta Cosmopolite Islamic School
            </h1>
            <!-- Tagline -->
            <p
                class="text-xs sm:text-sm text-[#0d72b5] font-black tracking-wider mb-2.5 uppercase bg-blue-50/80 px-4 py-1 rounded-full border border-blue-100">
                Nurturing Faith • Building Character • Inspiring Joyful Learning</p>
            <!-- Deskripsi Pengantar -->
            <p class="max-w-xl text-center text-slate-600 text-sm sm:text-base font-medium leading-relaxed px-4"></p>
            <p class="">Joyful learning, growing confidence, and strong Islamic values.</p>
            <p class=""></p>
            <div class="">
                <p data-pm-slice="1 1 []" class="">Discover your child’s journey at JACOS.</p>
            </div>
            <p class=""></p>
        </header>
        <!-- 2. DUA PHOTO CARD UTAMA (Preschool & Kindergarten + Primary School) -->
        <section aria-label="Jenjang Pendidikan" class="max-w-4xl mx-auto mb-12 px-2 sm:px-0">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-[780px] mx-auto">
                <!-- Card 1: Preschool & Kindergarten (Soft Yellow & Peach Accent) -->
                <article
                    class="group flex flex-col bg-white rounded-3xl p-4 sm:p-5 border-2 border-[#FFE5D6] bg-gradient-to-b from-[#FFF9EE] via-white to-white hover:border-[#FDBA74] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 shadow-sm relative overflow-hidden"
                    style="border-color: rgb(255, 210, 37);">
                    <div class="absolute -top-6 -right-6 w-20 h-20 rounded-full bg-[#FFF0B3]/60 -z-0"></div>
                    <div
                        class="w-full aspect-[4/3] rounded-2xl overflow-hidden bg-[#FFE5D6]/40 mb-4 shadow-sm relative flex-shrink-0 z-10">
                        <img alt="Kegiatan Belajar Siswa Preschool &amp; Kindergarten JACOS"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                            src="https://jacos.id/wp-content/uploads/2026/10/kindergarten-mobile.webp">
                    </div>
                    <div class="flex flex-col flex-1 justify-between items-start w-full z-10">
                        <div class="w-full">
                            <h2
                                class="text-xl font-extrabold text-[#003B75] group-hover:text-[#0066D9] transition-colors leading-snug">
                                Preschool &amp; Kindergarten
                            </h2>
                            <p class="text-sm text-slate-600 mt-1.5 font-medium leading-relaxed"></p>
                            <p data-pm-slice="1 1 []" class=""></p>
                            <p data-pm-slice="1 1 []" class="">Joyful learning rooted in Islamic values, with
                                opportunities to develop language skills in English, Arabic, and Indonesian.</p>
                            <p class=""></p>
                            <p class=""></p>
                            <p class=""></p>
                        </div>
                        <a class="mt-5 w-full h-12 inline-flex items-center justify-center px-4 rounded-2xl text-sm font-extrabold tracking-wide text-[#003B75] shadow-md hover:shadow-lg hover:brightness-95 transition-all duration-200"
                            style="background-color: rgb(255, 210, 37);" href="{{ route('admission.kindergarten') }}">
                            <p class=""><strong>Apply for Preschool &amp; Kindergarten</strong></p>
                        </a>
                    </div>
                </article>
                <!-- Card 2: Primary School (Sky Blue & Mint Accent) -->
                <article
                    class="group flex flex-col bg-white rounded-3xl p-4 sm:p-5 border-2 border-[#DDF3FF] bg-gradient-to-b from-[#F2F9FF] via-white to-white hover:border-[#67e8f9] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 shadow-sm relative overflow-hidden">
                    <div class="absolute -top-6 -right-6 w-20 h-20 rounded-full bg-[#DDF5E8]/60 -z-0"></div>
                    <div
                        class="w-full aspect-[4/3] rounded-2xl overflow-hidden bg-[#DDF3FF]/40 mb-4 shadow-sm relative flex-shrink-0 z-10">
                        <img alt="Kegiatan Belajar Siswa Primary School JACOS"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                            src="Asset/jacos_primary_connect.jpg">
                    </div>
                    <div class="flex flex-col flex-1 justify-between items-start w-full z-10">
                        <div class="w-full">
                            <h2
                                class="text-xl font-extrabold text-[#003B75] group-hover:text-[#0066D9] transition-colors leading-snug">
                                Primary School
                            </h2>
                            <p class="text-sm text-slate-600 mt-1.5 font-medium leading-relaxed"></p>
                            <p data-pm-slice="1 1 []" class=""></p>
                            <p data-pm-slice="1 1 []" class="">Islamic values, STEAM learning, and language development
                                in English, Arabic, and Indonesian help prepare children for the future.</p>
                            <p class=""></p>
                            <p class=""></p>
                        </div>
                        <a class="mt-5 w-full h-12 inline-flex items-center justify-center px-4 rounded-2xl text-sm font-extrabold tracking-wide text-white bg-[#0d72b5] hover:bg-[#0b5f97] shadow-md hover:shadow-lg transition-all duration-200"
                            href="{{ route('admission.primary') }}">
                            <p data-pm-slice="1 1 []" class=""><strong>Apply for Primary School</strong></p>
                        </a>
                    </div>
                </article>
            </div>
        </section>
        <!-- 3. DERETAN 6 TOMBOL MENU (Joyful Rounded Style) -->
        <section aria-label="Menu Utama"
            class="max-w-[560px] w-full mx-auto space-y-3.5 mb-12 p-4 sm:p-5 rounded-3xl bg-gradient-to-b from-white/90 via-[#F4F9FF]/80 to-white/95 border-2 border-[#DDF3FF] shadow-lg backdrop-blur-sm relative overflow-hidden">
            <!-- 1. Contact JACOS Admissions (Primary Hero Button) -->
            <a class="group relative overflow-hidden flex items-center justify-between min-h-[68px] px-5 bg-gradient-to-r from-[#0b5f97] via-[#0d72b5] to-[#094d7b] text-white rounded-2xl shadow-[0_8px_20px_rgba(13,114,181,0.35)] hover:shadow-[0_12px_28px_rgba(13,114,181,0.5)] hover:-translate-y-0.5 hover:scale-[1.015] border border-blue-300/40 transition-all duration-300"
                href="https://wa.me/6282140000477" rel="noopener noreferrer" target="_blank">
                <!-- Shimmer Sweep Ribbon -->
                <div
                    class="shimmer-effect pointer-events-none absolute inset-0 -top-full -bottom-full w-1/2 h-[300%] bg-gradient-to-r from-transparent via-white/40 to-transparent animate-shimmer z-10">
                </div>
                <div class="flex items-center gap-3.5 min-w-0 relative z-20">
                    <div
                        class="w-12 h-12 rounded-2xl bg-white/20 border border-white/30 flex-shrink-0 flex items-center justify-center text-white shadow-inner backdrop-blur-sm">
                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.885-9.884 9.885m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.746.953 3.71 1.456 5.711 1.457h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.414z">
                            </path>
                        </svg>
                    </div>
                    <div class="text-left truncate">
                        <div class="text-base font-black text-white leading-snug tracking-wide">
                            <p data-pm-slice="1 1 []" class=""><strong>Contact JACOS Admissions</strong></p>
                        </div>
                        <div class="text-xs text-blue-100 font-medium">
                            <p data-pm-slice="1 1 []" class="">Chat with our admissions team on WhatsApp.</p>
                        </div>
                    </div>
                </div>
                <div
                    class="text-white/80 group-hover:text-white group-hover:translate-x-1 transition-all flex-shrink-0 ml-2 relative z-20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
                    </svg>
                </div>
            </a>
            <!-- 2. Primary School Brochure (Pastel Sky Blue Icon Box) -->
            <a class="group flex items-center justify-between min-h-[66px] px-5 bg-white rounded-2xl border-2 border-slate-100 hover:border-[#0066D9] hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 shadow-sm"
                href="https://jacos.id/wp-content/uploads/2026/10/Brosur-SD-TK-11.pdf" target="_blank" rel="noopener noreferrer">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div
                        class="w-12 h-12 rounded-2xl bg-[#DDF3FF] flex-shrink-0 flex items-center justify-center text-[#0d72b5]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"></path>
                        </svg></div>
                    <div class="text-left truncate">
                        <div
                            class="text-base font-extrabold text-[#003B75] group-hover:text-[#0066D9] transition-colors leading-snug">
                            <p data-pm-slice="1 1 []" class=""><strong>JACOS School Brochures</strong></p>
                        </div>
                        <div class="text-xs text-slate-500 font-medium">
                            <p data-pm-slice="1 1 []" class="">Explore our Preschool, Kindergarten, and Primary School programs..</p>
                        </div>
                    </div>
                </div>
                <div
                    class="text-slate-400 group-hover:text-[#0066D9] group-hover:translate-x-1 transition-all flex-shrink-0 ml-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
                    </svg>
                </div>
            </a>
            <!-- 3. Kindergarten Brochure (Pastel Soft Yellow Icon Box) -->
          <!--   <a class="group flex items-center justify-between min-h-[66px] px-5 bg-white rounded-2xl border-2 border-slate-100 hover:border-[#F59E0B] hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 shadow-sm"
                href="https://heyzine.com/flip-book/45f1162687.html" target="_blank" rel="noopener noreferrer">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div
                        class="w-12 h-12 rounded-2xl bg-[#FFF0B3] flex-shrink-0 flex items-center justify-center text-[#B45309]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"></path>
                        </svg></div>
                    <div class="text-left truncate">
                        <div
                            class="text-base font-extrabold text-[#003B75] group-hover:text-[#0066D9] transition-colors leading-snug">
                            <p data-pm-slice="1 1 []" class=""><strong>Preschool &amp; Kindergarten Brochure</strong>
                            </p>
                        </div>
                        <div class="text-xs text-slate-500 font-medium">
                            <p data-pm-slice="1 1 []" class="">Discover our preschool and kindergarten programs.</p>
                        </div>
                    </div>
                </div>
                <div
                    class="text-slate-400 group-hover:text-[#0066D9] group-hover:translate-x-1 transition-all flex-shrink-0 ml-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
                    </svg>
                </div>
            </a>   -->
            <!-- 4. Our Location (Pastel Mint Icon Box) -->
            <!-- 5. Admission 2026-2027 (Pastel Peach Icon Box) -->
            <!-- 6. Our Website (Pastel Sky Blue Icon Box) -->
            <a class="group flex items-center justify-between min-h-[66px] px-5 bg-white rounded-2xl border-2 border-slate-100 hover:border-[#0284C7] hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 shadow-sm"
                href="https://share.google/767ufMWqnFXPwb5Pu" rel="noopener noreferrer" target="_blank">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div
                        class="w-12 h-12 rounded-2xl bg-[#DDF3FF] flex-shrink-0 flex items-center justify-center text-[#0284C7]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"></path>
                        </svg>
                    </div>
                    <div class="text-left truncate">
                        <div
                            class="text-base font-extrabold text-[#003B75] group-hover:text-[#0066D9] transition-colors leading-snug">
                            Our Website
                        </div>
                        <div class="text-xs text-slate-500 font-medium">
                            <p data-pm-slice="1 1 []" class="">Visit our official website at salmon-cobra-820279.hostingersite.com.</p>
                        </div>
                    </div>
                </div>
                <div
                    class="text-slate-400 group-hover:text-[#0066D9] group-hover:translate-x-1 transition-all flex-shrink-0 ml-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
                    </svg>
                </div>
            </a>
        </section>
        <!-- 4. STAY CONNECTED -->
        <section aria-label="Stay Connected" class="max-w-[520px] mx-auto text-center mb-12">
            <div class="inline-flex items-center gap-2 mb-3">
                <span class="w-2 h-2 rounded-full bg-[#F59E0B]"></span>
                <h3 class="text-xs font-black tracking-[0.2em] text-slate-400 uppercase">
                    STAY CONNECTED
                </h3>
                <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
            </div>
            <div class="flex items-center justify-center gap-3 sm:gap-4 flex-wrap">
                <!-- Instagram -->
                <a aria-label="Instagram JACOS"
                    class="w-13 h-13 p-3 rounded-2xl border-2 border-slate-100 bg-white flex items-center justify-center text-[#003B75] hover:text-[#0066D9] hover:border-[#DDF3FF] hover:bg-[#F0F9FF] hover:shadow-md hover:-translate-y-1 transition-all duration-200"
                    href="https://www.instagram.com/jacos.school/" rel="noopener noreferrer" target="_blank" title="Instagram">
                    <svg class="w-6 h-6 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                        <rect height="20" rx="5" ry="5" width="20" x="2" y="2"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line>
                    </svg>
                </a>
                <!-- Threads -->
                <a aria-label="Threads JACOS"
                    class="w-13 h-13 p-3 rounded-2xl border-2 border-slate-100 bg-white flex items-center justify-center text-[#003B75] hover:text-[#0066D9] hover:border-[#DDF3FF] hover:bg-[#F0F9FF] hover:shadow-md hover:-translate-y-1 transition-all duration-200"
                    href="https://www.threads.com/@jacos.school" rel="noopener noreferrer" target="_blank" title="Threads"><svg
                        class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                        <path
                            d="M17.692 11.123a8.547 8.547 0 0 0-.315-.142c-.185-3.414-2.05-5.368-5.182-5.388h-.042c-1.874 0-3.431.8-4.39 2.255l1.722 1.181c.716-1.087 1.84-1.318 2.668-1.318h.029c1.031.006 1.81.306 2.313.89.367.426.612 1.015.733 1.757a13.165 13.165 0 0 0-2.96-.143c-2.977.172-4.89 1.908-4.762 4.32.065 1.223.674 2.275 1.716 2.964.88.582 2.016.866 3.196.802 1.556-.085 2.778-.68 3.63-1.765.648-.825 1.058-1.894 1.239-3.241.742.448 1.292 1.037 1.596 1.745.516 1.205.546 3.184-1.068 4.797-1.415 1.413-3.115 2.024-5.687 2.043-2.853-.021-5.01-.936-6.413-2.72-1.313-1.67-1.991-4.083-2.016-7.17.025-3.088.703-5.5 2.016-7.17 1.402-1.784 3.56-2.699 6.413-2.72 2.874.021 5.07.94 6.526 2.73.714.879 1.252 1.983 1.607 3.272l2.018-.538c-.43-1.587-1.106-2.954-2.026-4.087C18.37 1.226 15.666.06 12.19.035h-.014C8.708.059 6.034 1.229 4.226 3.51 2.618 5.54 1.788 8.366 1.76 11.912v.017c.028 3.546.858 6.372 2.466 8.402 1.808 2.281 4.482 3.451 7.95 3.475h.014c3.083-.021 5.256-.828 7.046-2.617 2.342-2.34 2.272-5.273 1.5-7.073-.553-1.29-1.608-2.338-3.045-3.023Zm-5.33 5.009c-1.29.073-2.63-.506-2.696-1.744-.049-.919.654-1.944 2.774-2.066.243-.014.481-.021.715-.021.77 0 1.49.075 2.146.218-.245 3.05-1.678 3.543-2.94 3.613Z">
                        </path>
                    </svg></a>
                <!-- TikTok -->
                <a aria-label="TikTok JACOS"
                    class="w-13 h-13 p-3 rounded-2xl border-2 border-slate-100 bg-white flex items-center justify-center text-[#003B75] hover:text-[#0066D9] hover:border-[#DDF3FF] hover:bg-[#F0F9FF] hover:shadow-md hover:-translate-y-1 transition-all duration-200"
                    href="https://www.tiktok.com/@jacos_id" rel="noopener noreferrer" target="_blank" title="TikTok">
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                        <path
                            d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.34 6.34 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.34a8.18 8.18 0 0 0 4.76 1.52v-3.4a4.85 4.85 0 0 1-1-.23z">
                        </path>
                    </svg>
                </a>
                <!-- YouTube -->
                <a aria-label="YouTube JACOS"
                    class="w-13 h-13 p-3 rounded-2xl border-2 border-slate-100 bg-white flex items-center justify-center text-[#003B75] hover:text-[#C2410C] hover:border-[#FFE5D6] hover:bg-[#FFF9EE] hover:shadow-md hover:-translate-y-1 transition-all duration-200"
                    href="https://www.youtube.com/@jacos_id" rel="noopener noreferrer" target="_blank" title="YouTube">
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                        <path
                            d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z">
                        </path>
                    </svg>
                </a>
                <!-- Website -->
                <a aria-label="Website JACOS"
                    class="w-13 h-13 p-3 rounded-2xl border-2 border-slate-100 bg-white flex items-center justify-center text-[#003B75] hover:text-[#0066D9] hover:border-[#FFF0B3] hover:bg-[#FFFDF5] hover:shadow-md hover:-translate-y-1 transition-all duration-200"
                    href="https://share.google/767ufMWqnFXPwb5Pu" rel="noopener noreferrer" target="_blank" title="Website">
                    <svg class="w-6 h-6 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="2" x2="22" y1="12" y2="12"></line>
                        <path
                            d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z">
                        </path>
                    </svg>
                </a>
            </div>
        </section>
        <!-- 5. LOKASI SEKOLAH (Panel Lebar Kunjungi JACOS) -->
        <section aria-label="Virtual School Tour &amp; Suasana Belajar JACOS"
            class="max-w-[800px] mx-auto rounded-3xl border-2 border-[#FFE5D6] bg-gradient-to-b from-[#FFFDF9] via-white to-[#F7FAFE] shadow-md hover:shadow-xl transition-all duration-300 mb-8 p-5 sm:p-7 relative overflow-hidden">
            <div
                class="absolute -top-10 -right-10 w-36 h-36 rounded-full bg-[#FFF0B3]/50 pointer-events-none -z-0 blur-xl">
            </div>
            <div
                class="absolute -bottom-10 -left-10 w-36 h-36 rounded-full bg-[#DDF3FF]/50 pointer-events-none -z-0 blur-xl">
            </div>
            <div class="relative z-10">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                    <div class="flex items-center gap-2.5">
                        <div
                            class="w-10 h-10 rounded-2xl bg-[#FFE5D6] flex items-center justify-center text-[#C2410C] shadow-sm flex-shrink-0">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z">
                                </path>
                            </svg></div>
                        <div>
                            <h3 class="text-lg sm:text-xl font-extrabold text-[#003B75] leading-snug">
                                <p data-pm-slice="1 1 []" class=""><strong>JACOS School Tour &amp; Learning
                                        Environment</strong></p>
                            </h3>
                        </div>
                    </div>
                </div>                <button type="button" data-jacos-video-play
                    class="group block relative w-full aspect-video sm:aspect-[21/9] rounded-2xl overflow-hidden shadow-md border-2 border-white hover:border-[#F59E0B] transition-all duration-300"><img
                        alt="School Tour dan Profil Gedung JACOS"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        src="https://i.ytimg.com/vi/sJkP8VOj70U/maxresdefault.jpg">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/30 to-black/15 group-hover:from-black/85 transition-colors">
                    </div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div
                            class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-[#0d72b5] text-white flex items-center justify-center shadow-xl ring-4 ring-white/90 group-hover:scale-110 group-hover:bg-[#ba1a1a] transition-all duration-300">
                            <svg class="w-7 h-7 sm:w-8 sm:h-8 fill-current ml-1" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"></path>
                            </svg></div>
                    </div>
                    <div class="absolute top-3.5 left-3.5"></div>
                    <div class="absolute top-3.5 right-3.5">
                    </div>
                    <div class="absolute bottom-3.5 left-3.5 right-3.5 flex items-end justify-between text-white">
                        <div class="min-w-0 pr-2">
                            <p class="text-sm sm:text-base font-extrabold text-white truncate drop-shadow">
                            <p data-pm-slice="1 1 []" class="">Watch Our School Profile &amp; Campus Tour on YouTube</p>
                            
                        </div>
                    </div>
                </button>
            </div>
        </section>
        
<section class="jacos-visit">
  <div class="visit-header">
    <div class="visit-heading">
      <div class="visit-pin" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 21s7-6.3 7-12a7 7 0 1 0-14 0c0 5.7 7 12 7 12Z" fill="#1479B9"/>
          <circle cx="12" cy="9" r="2.5" fill="#DFF3FF"/>
        </svg>
      </div>
      <div>
        <span class="visit-label">VISIT JACOS</span>
        <h2>Discover JACOS</h2>
      </div>
    </div>
    <p>Explore our learning spaces and discover how Islamic values, languages, and learning come together at JACOS.</p>
  </div>

  <div class="visit-cards">
    <!-- KINDERGARTEN -->
    <article class="visit-card kindergarten">
      <div class="visit-map">
       
<iframe
  title="Peta Lokasi Jakarta Cosmopolite Islamic School"
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.2383287455605!2d106.91456977591402!3d-6.232280861034663!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e698d2b104c1097%3A0xdbc42c75b9cdbd0c!2sJakarta%20Cosmopolite%20Islamic%20School!5e0!3m2!1sen!2sus!4v1792812418431!5m2!1sen!2sus"
  width="100%"
  height="100%"
  style="border:0;display:block;"
  allowfullscreen
  loading="lazy"
  referrerpolicy="strict-origin-when-cross-origin">
</iframe>

        <span class="map-label">Preschool &amp; Kindergarten</span>
      </div>
      <div class="visit-details">
        <h3>Preschool &amp; Kindergarten</h3>
        <p>Jl. Swadaya Raya No. 2, RT.8/RW.1, Duren Sawit, East Jakarta, DKI Jakarta 13440, Indonesia</p>
        <p class="visit-hours"><span class="status-dot"></span>Visiting Hours: Monday - Friday, 8:00 AM - 4:00 PM.</p>
        <div class="visit-footer">
          <a href="https://maps.app.goo.gl/a3Qh8wNr6U2Gjvuo7" target="_blank" rel="noopener noreferrer" class="directions-btn">Get Directions</a>
        </div>
      </div>
    </article>

    <!-- PRIMARY -->
    <article class="visit-card primary">
      <div class="visit-map">
        
<iframe
  title="Peta Lokasi Jakarta Cosmopolite Islamic School"
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.2383287455605!2d106.91456977591402!3d-6.232280861034663!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e698d2b104c1097%3A0xdbc42c75b9cdbd0c!2sJakarta%20Cosmopolite%20Islamic%20School!5e0!3m2!1sen!2sus!4v1792812418431!5m2!1sen!2sus"
  width="100%"
  height="100%"
  style="border:0;display:block;"
  allowfullscreen
  loading="lazy"
  referrerpolicy="strict-origin-when-cross-origin">
</iframe>

        <span class="map-label">Primary School</span>
      </div>
      <div class="visit-details">
        <h3>Primary School</h3>
        <p>Jl. Swadaya Raya No. 17, RT.8/RW.1, Duren Sawit, East Jakarta, DKI Jakarta 13440, Indonesia</p>
        <p class="visit-hours"><span class="status-dot"></span>Visiting Hours: Monday - Friday, 8:00 AM - 4:00 PM.</p>
        <div class="visit-footer">
          <a href="https://maps.app.goo.gl/a3Qh8wNr6U2Gjvuo7" target="_blank" rel="noopener noreferrer" class="directions-btn">Get Directions</a>
        </div>
      </div>
    </article>
  </div>
</section>

    </main>
    <!-- 6. FOOTER SEDERHANA & HANGAT -->
    <footer
        class="w-full border-t border-[#DDF3FF] pt-10 pb-8 bg-gradient-to-b from-white/95 to-[#F2F9FF] backdrop-blur-sm relative z-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 flex flex-col items-center text-center">
            <!-- 1. Trust Badges / Value Pills -->

            <!-- 2. Logo & School Brand -->

            <!-- 3. Navigation Links -->
            <div
                class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs font-bold text-slate-600 mb-6">
                <a href="#" class="hover:text-[#0066D9] transition-colors">Privacy Policy</a>
                <span class="text-slate-300 hidden sm:inline">•</span>
                <a href="#" class="hover:text-[#0066D9] transition-colors">Admissions Terms &amp; Conditions</a>
                <span class="text-slate-300 hidden sm:inline">•</span>
                <a href="https://share.google/767ufMWqnFXPwb5Pu" target="_blank" rel="noopener noreferrer"
                    class="hover:text-[#0066D9] transition-colors">Official Website (salmon-cobra-820279.hostingersite.com)</a>
                <span class="text-slate-300 hidden sm:inline">•</span>
                <a href="#" class="hover:text-[#0066D9] transition-colors">Help &amp; FAQ</a>
            </div>

            <!-- Divider -->
            <div class="w-full max-w-lg h-px bg-slate-200/80 mb-5"></div>

            <!-- 4. Location & Copyright -->
            <div class="space-y-1.5 text-slate-500 text-xs">
                <p class="font-medium text-[11px] sm:text-xs text-slate-500">Jl. Swadaya Raya Rt.08 Rw.01 No.2, Duren
                    Sawit Subdistrict, East Jakarta</p>
                <p class="text-xs font-bold text-[#003B75]">
                    © 2026 Jakarta Cosmopolite Islamic School. All Rights Reserved.
                </p>
                <p class="text-[11px] text-slate-400 font-medium tracking-wide">
                    Official Link Hub&nbsp;</p>
            </div>
        </div>
    </footer>
    </div>

    <!-- ===== TAMPILAN MOBILE (layar < 768px) ===== -->
    <div class="jl-mobile md:hidden custom-gradient-bg text-slate-800 antialiased relative selection:bg-blue-100 selection:text-navy-900" style="background: linear-gradient(rgb(240, 246, 255) 0%, rgb(216, 235, 255) 18%, rgb(168, 209, 252) 45%, rgb(58, 151, 222) 75%, rgb(13, 114, 181) 100%);">
<!-- BEGIN: DecorativeDoodles -->
    <!-- Cute Cloud Doodle Top-Left -->
    <div aria-hidden="true" class="absolute top-4 left-4 text-sky-400 opacity-80 pointer-events-none select-none z-0">
        <svg fill="none" height="28" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
            stroke-width="2" viewBox="0 0 24 24" width="42">
            <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"></path>
            <circle cx="11" cy="14" fill="currentColor" r="0.5"></circle>
            <circle cx="15" cy="14" fill="currentColor" r="0.5"></circle>
            <path d="M12 16c.5.5 1.5.5 2 0"></path>
        </svg>
    </div>
    <!-- Happy Sun Doodle Top-Right -->
    <div aria-hidden="true"
        class="absolute top-4 right-4 text-amber-400 opacity-90 pointer-events-none select-none z-0">
        <svg fill="none" height="38" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
            stroke-width="2" viewBox="0 0 24 24" width="38">
            <circle cx="12" cy="12" r="4"></circle>
            <path d="M12 2v2"></path>
            <path d="M12 20v2"></path>
            <path d="m4.93 4.93 1.41 1.41"></path>
            <path d="m17.66 17.66 1.41 1.41"></path>
            <path d="M2 12h2"></path>
            <path d="M20 12h2"></path>
            <path d="m6.34 17.66-1.41 1.41"></path>
            <path d="m19.07 4.93-1.41 1.41"></path>
            <circle cx="10.5" cy="11" fill="currentColor" r="0.6"></circle>
            <circle cx="13.5" cy="11" fill="currentColor" r="0.6"></circle>
            <path d="M11 13.5a1.5 1.5 0 0 0 2 0"></path>
        </svg>
    </div>
    <!-- Cute Pencil Doodle Mid-Left -->
    <div aria-hidden="true"
        class="absolute top-[480px] -left-1 text-amber-500/70 rotate-45 pointer-events-none select-none z-0">
        <svg fill="currentColor" height="24" viewBox="0 0 24 24" width="24">
            <path
                d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z">
            </path>
        </svg>
    </div>
    <!-- Sparkle Doodle Mid-Right -->
    <div aria-hidden="true" class="absolute top-[520px] right-2 text-amber-400 pointer-events-none select-none z-0">
        <svg fill="none" height="22" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
            stroke-width="2" viewBox="0 0 24 24" width="22">
            <polygon
                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
            </polygon>
        </svg>
    </div>
    <!-- END: DecorativeDoodles -->
    <!-- BEGIN: MainContainer -->
    <main class="relative z-10 max-w-md mx-auto px-4 py-6 flex flex-col gap-6" data-purpose="mobile-link-hub-container">
        <!-- BEGIN: HeaderSection -->
        <header class="flex flex-col items-center text-center pt-2 pb-1" data-purpose="school-identity">
            <!-- School Logo Shield Emblem -->
            <img alt="JACOS Islamic School Logo" class="w-24 h-auto object-contain mb-3 drop-shadow-sm rounded-2xl"
                src="data:image/webp;base64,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">
            <!-- Title -->
            <h1 class="text-lg font-extrabold text-navy-900 tracking-tight leading-tight px-1 whitespace-nowrap">
                Jakarta Cosmopolite Islamic School
            </h1>
            <!-- Value Proposition Pill -->
            <div class="mt-2.5 px-3 py-1.5 bg-blue-50/90 rounded-full border border-blue-200/70 shadow-sm w-full">
                <p class="font-bold text-jacos-blue uppercase leading-snug text-[9px] whitespace-nowrap"
                    style="color: rgb(13, 114, 181);">
                    NURTURING FAITH • BUILDING CHARACTER • INSPIRING JOYFUL LEARNING
                </p>
            </div>
            <!-- Subtitle Description -->
            <p class="text-xs text-slate-600 mt-2.5 px-2 font-medium leading-relaxed max-w-xs mx-auto text-center">
                Joyful learning, growing confidence, and strong Islamic values. Discover your child’s journey at JACOS.
            </p>
        </header>
        <!-- END: HeaderSection -->
        <!-- BEGIN: AdmissionRegistrationCards -->
        <section aria-label="Program Registrasi" class="grid grid-cols-2 gap-3" data-purpose="admission-cards-stack">
            <!-- Card 1: Preschool & Kindergarten -->
            <article
                class="bg-white rounded-2xl p-3 shadow-card border border-slate-100 flex flex-col h-full transition-all hover:shadow-lg">
                <div class="flex flex-col flex-1">
                    <div class="relative w-full rounded-xl overflow-hidden bg-amber-50"><img
                            alt="Preschool and Kindergarten students playing and learning"
                            class="w-full h-full object-cover" loading="lazy"
                            src="https://jacos.id/wp-content/uploads/2026/10/kindergarten-mobile.webp">
                    </div>
                    <div class="flex flex-col mt-2.5 flex-1">
                        <h2
                            class="text-xs font-bold text-navy-900 leading-snug tracking-tight min-h-[36px] flex items-center">
                            Preschool &amp; Kindergarten</h2>
                        <p class="text-[11px] text-slate-600 leading-relaxed font-normal mt-1.5">Joyful learning rooted
                            in Islamic values, with opportunities to develop language skills in English, Arabic, and
                            Indonesian.</p>
                    </div>
                </div><a
                    class="w-full text-center py-2 px-2 bg-jacos-orange active:bg-[#d8560d] text-white rounded-xl font-bold text-xs shadow-sm transition-colors duration-150 flex items-center justify-center mt-3"
                    data-purpose="cta-preschool" href="{{ route('admission.kindergarten') }}" role="button"
                    style="background-color: rgb(255, 210, 37); color: rgb(30, 41, 59);"><span class="">Apply</span></a>
            </article>
            <!-- Card 2: Primary School -->
            <article
                class="bg-white rounded-2xl p-3 shadow-card border border-slate-100 flex flex-col h-full transition-all hover:shadow-lg">
                <div class="flex flex-col flex-1">
                    <div class="relative w-full rounded-xl overflow-hidden bg-blue-50"><img
                            alt="Primary School students celebrating in front of school campus"
                            class="w-full h-full object-cover object-center" loading="lazy"
                            src="https://jacos.id/wp-content/uploads/2026/10/JACOS-CONNECT-648-X-518-1.webp">
                    </div>
                    <div class="flex flex-col mt-2.5 flex-1">
                        <h2
                            class="text-xs font-bold text-navy-900 leading-snug tracking-tight min-h-[36px] flex items-center">
                            Primary School</h2>
                        <p class="text-[11px] text-slate-600 leading-relaxed font-normal mt-1.5">Islamic values, STEAM
                            learning, and language development in English, Arabic, and Indonesian help prepare children
                            for the future.</p>
                    </div>
                </div><a
                    class="w-full text-center py-2 px-2 bg-jacos-blue active:bg-[#0052b0] text-white rounded-xl font-bold text-xs shadow-sm transition-colors duration-150 flex items-center justify-center mt-3"
                    data-purpose="cta-primary" href="{{ route('admission.primary') }}" role="button"
                    style="background-color: rgb(13, 114, 181);"><span class="text-white">Apply</span></a>
            </article>
        </section>
        <!-- END: AdmissionRegistrationCards -->
        <!-- BEGIN: QuickLinksMenu -->
        <nav aria-label="Akses Cepat &amp; Brosur"
            class="bg-white rounded-3xl p-2.5 shadow-card border border-slate-100 flex flex-col gap-1.5"
            data-purpose="link-hub-menu">
            <!-- Item 1: Hero Admissions Contact (Highlighted Blue) -->
            <a class="group flex items-center justify-between p-3.5 bg-jacos-blue text-white rounded-2xl shadow-sm transition-all active:scale-[0.99] min-h-[58px]"
                href="https://wa.me/6282140000477" rel="noopener noreferrer" target="_blank"
                style="background-color: rgb(13, 114, 181);">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0 text-white backdrop-blur-sm">
                        <!-- WhatsApp / Chat Bubble Icon -->
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path
                                d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 6.46 17.5 2 12.04 2M12.05 3.67C16.58 3.67 20.28 7.37 20.28 11.9C20.28 16.43 16.58 20.13 12.05 20.13C10.6 20.13 9.21 19.74 8 19.03L7.69 18.84L4.57 19.66L5.4 16.62L5.18 16.27C4.4 14.99 4 13.48 4 11.9C4 7.37 7.7 3.67 12.05 3.67M9.25 7.42C9.07 7.42 8.78 7.49 8.53 7.76C8.28 8.03 7.58 8.68 7.58 10.02C7.58 11.36 8.56 12.65 8.7 12.83C8.84 13.01 10.62 15.76 13.34 16.93C14 17.21 14.5 17.37 14.91 17.5C15.58 17.71 16.19 17.68 16.67 17.61C17.2 17.53 18.3 16.94 18.53 16.29C18.76 15.64 18.76 15.09 18.69 14.97C18.62 14.85 18.44 14.78 18.17 14.64C17.9 14.5 16.57 13.85 16.32 13.76C16.07 13.67 15.89 13.62 15.71 13.9C15.53 14.18 15.02 14.78 14.86 14.97C14.71 15.15 14.55 15.17 14.28 15.04C14.01 14.9 12.88 14.53 11.54 13.33C10.5 12.4 9.8 11.25 9.6 10.91C9.4 10.57 9.58 10.38 9.72 10.25C9.84 10.13 10 9.92 10.14 9.76C10.28 9.6 10.33 9.49 10.42 9.31C10.51 9.13 10.47 8.97 10.4 8.83C10.33 8.69 9.8 7.42 9.25 7.42Z">
                            </path>
                        </svg>
                    </div>
                    <div class="flex flex-col text-left">
                        <span class="font-bold text-[14px] leading-tight">
                            <p data-pm-slice="1 1 []" class=""><strong>Contact JACOS Admissions</strong></p>
                        </span>
                        <span class="text-[11px] text-blue-100 font-normal leading-normal">
                            <p data-pm-slice="1 1 []" class="">Chat with our admissions team on WhatsApp.</p>
                        </span>
                    </div>
                </div>
                <svg class="w-5 h-5 text-white/80 group-hover:translate-x-0.5 transition-transform" fill="none"
                    stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M8.25 4.5l7.5 7.5-7.5 7.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </a>
            <!-- Item 2: Primary School Brochure -->
            <a class="group flex items-center justify-between p-3 bg-slate-50/70 hover:bg-slate-100/80 rounded-2xl transition-all active:scale-[0.99] border border-slate-100 min-h-[58px]"
                href="https://jacos.id/wp-content/uploads/2026/10/Brosur-SD-TK-11.pdf" target="_blank" rel="noopener noreferrer">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-100/70 text-jacos-blue flex items-center justify-center flex-shrink-0"
                        style="color: rgb(13, 114, 181);">
                        <!-- Book Open Icon -->
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path
                                d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"
                                stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    <div class="flex flex-col text-left">
                        <span class="font-bold text-navy-900 text-[13.5px] leading-tight">
                            <p data-pm-slice="1 1 []" class=""><strong>JACOS School Brochures</strong></p>
                        </span>
                       <div class="flex flex-col text-left">
                        <span class="text-[11px] text-slate-500 font-normal leading-normal">
                            <p data-pm-slice="1 1 []" class="">Explore our Preschool, Kindergarten, and Primary School programs.</p>
                        </span>
                    </div>
                    </div>
                </div>
                <svg class="w-4 h-4 text-slate-400 group-hover:translate-x-0.5 transition-transform" fill="none"
                    stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M8.25 4.5l7.5 7.5-7.5 7.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </a>
           
            <!-- Item 4: Official Website -->
            <a class="group flex items-center justify-between p-3 bg-slate-50/70 hover:bg-slate-100/80 rounded-2xl transition-all active:scale-[0.99] border border-slate-100 min-h-[58px]"
                href="https://share.google/767ufMWqnFXPwb5Pu" rel="noopener noreferrer" target="_blank">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-teal-100/70 text-teal-700 flex items-center justify-center flex-shrink-0">
                        <!-- Globe Website Icon -->
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M3.6 9h16.8M3.6 15h16.8" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M11.5 3a17 17 0 0 0 0 18M12.5 3a17 17 0 0 1 0 18" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    <div class="flex flex-col text-left">
                        <span class="font-bold text-navy-900 text-[13.5px] leading-tight">Our Website</span>
                        <span class="text-[11px] text-slate-500 font-normal leading-normal">
                            <p data-pm-slice="1 1 []" class="">Visit our official website at salmon-cobra-820279.hostingersite.com.</p>
                        </span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-slate-400 group-hover:translate-x-0.5 transition-transform" fill="none"
                    stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M8.25 4.5l7.5 7.5-7.5 7.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </a>
            <!-- Item 5: JACOS Hub App -->

        </nav>
        <!-- END: QuickLinksMenu -->
        <!-- BEGIN: StayConnectedSocials -->
        <section aria-label="Social Media" class="flex flex-col items-center gap-3 pt-2"
            data-purpose="social-links-bar">
            <!-- Section Tag -->
            <div class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                <span class="text-[11px] font-extrabold text-white uppercase tracking-widest drop-shadow-sm">STAY
                    CONNECTED</span>
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            </div>
            <!-- Icon Buttons Row -->
            <div class="flex items-center justify-center gap-3 w-full">
                <!-- Instagram -->
                <a aria-label="JACOS on Instagram"
                    class="w-11 h-11 bg-white rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-center text-slate-700 hover:text-pink-600 hover:border-pink-200 active:scale-95 transition-all"
                    href="https://www.instagram.com/jacos.school/" rel="noopener noreferrer" target="_blank">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z">
                        </path>
                    </svg>
                </a>
                <!-- Threads -->
                <a aria-label="JACOS on Threads"
                    class="w-11 h-11 bg-white rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-center text-slate-700 hover:text-jacos-blue hover:border-blue-200 active:scale-95 transition-all"
                    href="https://www.threads.com/@jacos.school" rel="noopener noreferrer" target="_blank"><svg
                        class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                        <path
                            d="M17.692 11.123a8.547 8.547 0 0 0-.315-.142c-.185-3.414-2.05-5.368-5.182-5.388h-.042c-1.874 0-3.431.8-4.39 2.255l1.722 1.181c.716-1.087 1.84-1.318 2.668-1.318h.029c1.031.006 1.81.306 2.313.89.367.426.612 1.015.733 1.757a13.165 13.165 0 0 0-2.96-.143c-2.977.172-4.89 1.908-4.762 4.32.065 1.223.674 2.275 1.716 2.964.88.582 2.016.866 3.196.802 1.556-.085 2.778-.68 3.63-1.765.648-.825 1.058-1.894 1.239-3.241.742.448 1.292 1.037 1.596 1.745.516 1.205.546 3.184-1.068 4.797-1.415 1.413-3.115 2.024-5.687 2.043-2.853-.021-5.01-.936-6.413-2.72-1.313-1.67-1.991-4.083-2.016-7.17.025-3.088.703-5.5 2.016-7.17 1.402-1.784 3.56-2.699 6.413-2.72 2.874.021 5.07.94 6.526 2.73.714.879 1.252 1.983 1.607 3.272l2.018-.538c-.43-1.587-1.106-2.954-2.026-4.087C18.37 1.226 15.666.06 12.19.035h-.014C8.708.059 6.034 1.229 4.226 3.51 2.618 5.54 1.788 8.366 1.76 11.912v.017c.028 3.546.858 6.372 2.466 8.402 1.808 2.281 4.482 3.451 7.95 3.475h.014c3.083-.021 5.256-.828 7.046-2.617 2.342-2.34 2.272-5.273 1.5-7.073-.553-1.29-1.608-2.338-3.045-3.023Zm-5.33 5.009c-1.29.073-2.63-.506-2.696-1.744-.049-.919.654-1.944 2.774-2.066.243-.014.481-.021.715-.021.77 0 1.49.075 2.146.218-.245 3.05-1.678 3.543-2.94 3.613Z">
                        </path>
                    </svg></a>
                <!-- TikTok -->
                <a aria-label="JACOS TikTok"
                    class="w-11 h-11 bg-white rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-center text-slate-700 hover:text-black hover:border-slate-400 active:scale-95 transition-all"
                    href="https://www.tiktok.com/@jacos_id" rel="noopener noreferrer" target="_blank">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                        <path
                            d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z">
                        </path>
                    </svg>
                </a>
                <!-- YouTube -->
                <a aria-label="JACOS YouTube"
                    class="w-11 h-11 bg-white rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-center text-slate-700 hover:text-red-600 hover:border-red-200 active:scale-95 transition-all"
                    href="https://www.youtube.com/@jacos_id" rel="noopener noreferrer" target="_blank">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                        <path
                            d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z">
                        </path>
                    </svg>
                </a>
                <!-- Website Global -->
                <a aria-label="Portal Resmi JACOS"
                    class="w-11 h-11 bg-white rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-center text-slate-700 hover:text-jacos-blue hover:border-blue-200 active:scale-95 transition-all"
                    href="https://share.google/767ufMWqnFXPwb5Pu" rel="noopener noreferrer" target="_blank">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="2" x2="22" y1="12" y2="12"></line>
                        <path
                            d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z">
                        </path>
                    </svg>
                </a>
            </div>
        </section>
        <!-- END: StayConnectedSocials -->
        <!-- BEGIN: SchoolTourVideoCard -->
        <section
            class="bg-gradient-to-b from-amber-50/60 to-white rounded-3xl p-4 shadow-card border border-amber-100/70 flex flex-col gap-3"
            data-purpose="school-tour-preview">
            <!-- Section Header -->
            <div class="flex items-center gap-2 px-1">
                <div class="w-7 h-7 rounded-lg bg-red-100 text-red-600 flex items-center justify-center">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path
                            d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z">
                        </path>
                    </svg>
                </div>
                <h3 class="font-bold text-navy-900 text-[11px] tracking-tight whitespace-nowrap">
                    <p data-pm-slice="1 1 []" class=""><strong>JACOS School Tour &amp; Learning Environment</strong></p>
                </h3>
            </div>
            <!-- Video Card Preview -->
           <button type="button" data-jacos-video-play
                class="block relative w-full aspect-video rounded-2xl overflow-hidden shadow-inner group cursor-pointer bg-slate-900">
                <img alt="School Tour Jakarta Cosmopolite Islamic School Campus"
                    class="w-full h-full object-cover opacity-85 group-hover:scale-105 transition-transform duration-300"
                    loading="lazy"
                    src="https://i.ytimg.com/vi/sJkP8VOj70U/maxresdefault.jpg">
                <!-- Gradient Dark Overlay -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-black/40"></div>
                <!-- Center Watermark & Play Button -->
                <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">

                    <!-- Pulsing Play Button -->
                    <div class="w-12 h-12 rounded-full bg-jacos-blue text-white flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform"
                        style="background-color: rgb(13, 114, 181);">
                        <svg class="w-5 h-5 fill-current ml-0.5" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"></path>
                        </svg>
                    </div>
                </div>
                <!-- Bottom Overlay Description -->
                <div class="absolute bottom-2.5 left-3 right-3 text-left">
                    <p class="text-xs font-semibold text-white tracking-wide leading-tight drop-shadow-md">Watch Our
                        School Profile &amp; Campus Tour on YouTube</p>
                </div>
            </button>
        </section>
        <!-- END: SchoolTourVideoCard -->
        <!-- BEGIN: Discover JACOS Mobile -->
<section class="jacos-visit">
  <div class="visit-header">
    <div class="visit-heading">
      <div class="visit-pin" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 21s7-6.3 7-12a7 7 0 1 0-14 0c0 5.7 7 12 7 12Z" fill="#1479B9"/>
          <circle cx="12" cy="9" r="2.5" fill="#DFF3FF"/>
        </svg>
      </div>
      <div>
        <span class="visit-label">VISIT JACOS</span>
        <h2>Discover JACOS</h2>
      </div>
    </div>
    <p>Explore our learning spaces and discover how Islamic values, languages, and learning come together at JACOS.</p>
  </div>

  <div class="visit-cards">
    <!-- KINDERGARTEN -->
    <article class="visit-card kindergarten">
      <div class="visit-map">
       
<iframe
  title="Peta Lokasi Jakarta Cosmopolite Islamic School"
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.2383287455605!2d106.91456977591402!3d-6.232280861034663!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e698d2b104c1097%3A0xdbc42c75b9cdbd0c!2sJakarta%20Cosmopolite%20Islamic%20School!5e0!3m2!1sen!2sus!4v1792812418431!5m2!1sen!2sus"
  width="100%"
  height="100%"
  style="border:0;display:block;"
  allowfullscreen
  loading="lazy"
  referrerpolicy="strict-origin-when-cross-origin">
</iframe>

        <span class="map-label">Preschool &amp; Kindergarten</span>
      </div>
      <div class="visit-details">
        <h3>Preschool &amp; Kindergarten</h3>
        <p>Jl. Swadaya Raya No. 2, RT.8/RW.1, Duren Sawit, East Jakarta, DKI Jakarta 13440, Indonesia</p>
        <p class="visit-hours"><span class="status-dot"></span>Visiting Hours: Monday - Friday, 8:00 AM - 4:00 PM.</p>
        <div class="visit-footer">
          <a href="https://maps.app.goo.gl/a3Qh8wNr6U2Gjvuo7" target="_blank" rel="noopener noreferrer" class="directions-btn">Get Directions</a>
        </div>
      </div>
    </article>

    <!-- PRIMARY -->
    <article class="visit-card primary">
      <div class="visit-map">
        
<iframe
  title="Peta Lokasi Jakarta Cosmopolite Islamic School"
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.2383287455605!2d106.91456977591402!3d-6.232280861034663!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e698d2b104c1097%3A0xdbc42c75b9cdbd0c!2sJakarta%20Cosmopolite%20Islamic%20School!5e0!3m2!1sen!2sus!4v1792812418431!5m2!1sen!2sus"
  width="100%"
  height="100%"
  style="border:0;display:block;"
  allowfullscreen
  loading="lazy"
  referrerpolicy="strict-origin-when-cross-origin">
</iframe>

        <span class="map-label">Primary School</span>
      </div>
      <div class="visit-details">
        <h3>Primary School</h3>
        <p>Jl. Swadaya Raya No. 17, RT.8/RW.1, Duren Sawit, East Jakarta, DKI Jakarta 13440, Indonesia</p>
        <p class="visit-hours"><span class="status-dot"></span>Visiting Hours: Monday - Friday, 8:00 AM - 4:00 PM.</p>
        <div class="visit-footer">
          <a href="https://maps.app.goo.gl/a3Qh8wNr6U2Gjvuo7" target="_blank" rel="noopener noreferrer" class="directions-btn">Get Directions</a>
        </div>
      </div>
    </article>
  </div>
</section>
        <!-- END: Discover JACOS Mobile -->
        <!-- BEGIN: MainFooter -->
        <footer class="pt-4 pb-8 flex flex-col items-center text-center gap-4 border-t mt-2 border-white/20"
            data-purpose="link-hub-footer"><!-- Legal Links -->
            <nav aria-label="Footer Links"
                class="flex flex-wrap items-center justify-center gap-x-2 gap-y-1 text-xs font-medium text-white/90"><a
                    class="hover:text-white transition-colors underline-offset-2" href="#privacy">Privacy Policy</a>
                <span class="text-white/50">•</span>
                <a class="hover:text-white transition-colors underline-offset-2" href="#syarat">Admissions Terms &amp;
                    Conditions</a>
                <span class="text-white/50">•</span>
                <a class="hover:text-white transition-colors underline-offset-2" href="https://share.google/767ufMWqnFXPwb5Pu">Official
                    Website (salmon-cobra-820279.hostingersite.com)</a>
                <span class="text-white/50">•</span>
                <a class="hover:text-white transition-colors underline-offset-2" href="#faq">Help &amp; FAQ</a>
            </nav>
            <!-- Campus Address & Copyright -->
            <div class="flex flex-col gap-1 text-xs text-white/80 font-normal w-full px-2">
                <p class="font-semibold text-white/95 text-[11px] drop-shadow-sm whitespace-nowrap tracking-tight">
                    © 2026 Jakarta Cosmopolite Islamic School. All Rights Reserved.
                </p>

            </div>
        </footer>
        <!-- END: MainFooter -->
    </main>
    <!-- END: MainContainer -->
    </div>
</div>

<script>
document.addEventListener("click", function(event) {

  const button = event.target.closest(
    "#jacos-linkhub [data-jacos-video-play]"
  );

  if (!button) return;

  event.preventDefault();

  const videoId = "sJkP8VOj70U";

  // Pertahankan ukuran dan rasio thumbnail
  const player = document.createElement("div");
  player.className =
    button.className + " jacos-video-active";

  // Buat YouTube player
  const iframe = document.createElement("iframe");

  iframe.src =
    "https://www.youtube-nocookie.com/embed/" +
    videoId +
    "?autoplay=1&playsinline=1&rel=0";

  iframe.title =
    "JACOS School Tour & Learning Environment";

  iframe.allow =
    "accelerometer; autoplay; clipboard-write; " +
    "encrypted-media; gyroscope; " +
    "picture-in-picture; web-share";

  iframe.referrerPolicy =
    "strict-origin-when-cross-origin";

  iframe.allowFullscreen = true;

  // Ganti thumbnail dengan video
  player.appendChild(iframe);
  button.replaceWith(player);

});
</script>

@include('partials.wa-float')
</body>
</html>
