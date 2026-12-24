<!DOCTYPE html>
<html lang="en">

<head>
  @includeIf('partials.gtm-head')
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.seo-meta', [
        'seoTitle' => 'Preschool & Kindergarten | Jakarta Cosmopolite Islamic School (JACOS)',
        'seoDescription' => 'JACOS Preschool & Kindergarten, Duren Sawit, East Jakarta. Joyful Islamic early childhood education for ages 2.5 to 6, with trilingual learning in English, Arabic and Indonesian. Admissions 2027/2028 now open.',
        'seoCanonical' => url('/preschool-kindergarten'),
    ])
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Inter:wght@400;500;600&display=swap"
    rel="stylesheet">
  <style>
    /* Palet diambil dari situs jacos.sch.id */
    :root {
      --navy: #2F3181;
      --navy-gelap: #1E205E;
      --biru: #0D72B5;
      --biru-muda: #9EC6E1;
      --kuning: #FFD225;
      --kuning-muda: #FFE47D;
      --merah: #C8102E;
      --hijau: #006C35;
      --teks: #1E293B;
      --teks-2: #475569;
      --garis: #E2E8F0;
      --latar: #F8FAFC;
      --latar-2: #F4F5F8;
      --putih: #FFFFFF;
      --judul: 'Montserrat', 'Segoe UI', system-ui, sans-serif;
      --badan: 'Inter', system-ui, -apple-system, sans-serif;
    }

    * {
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      margin: 0;
      font-family: var(--badan);
      color: var(--teks);
      background: var(--putih);
      line-height: 1.65;
    }

    h1,
    h2,
    h3,
    h4 {
      font-family: var(--judul);
      line-height: 1.2;
      color: var(--navy-gelap);
    }

    a {
      color: inherit;
    }

    .wadah {
      max-width: 1160px;
      margin: 0 auto;
      padding-inline: 20px;
    }

    section {
      padding-block: 48px;
    }

    /* jarak antar-section: compact & konsisten */
    .banner-section {
      padding-block: 0 48px;
      background: var(--latar);
    }

    .label {
      display: inline-block;
      font-family: var(--judul);
      font-weight: 700;
      font-size: 0.78rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--biru);
      margin-bottom: 10px;
    }

    /* Judul section: area judul selebar konten, paragraf tetap ramping */
    .kepala {
      text-align: center;
      max-width: 1120px;
      margin: 0 auto 36px;
    }

    .kepala h2 {
      font-size: clamp(1.6rem, 3.2vw, 2.15rem);
      margin: 0 0 12px;
    }

    .kepala p {
      color: var(--teks-2);
      margin: 0 auto;
      max-width: 680px;
    }

    /* Desktop: semua judul section satu baris (dikecilkan otomatis oleh skrip bila perlu) */
    @media (min-width: 861px) {
      section h2.satu-baris {
        white-space: nowrap;
      }
    }

    /* Kolom tidak boleh melebar karena judul satu baris */
    .keluarga-grid>*,
    .hari-wrap>*,
    .kontak-grid>*,
    .kontak-info>*,
    .maskot-wrap>*,
    .banner>* {
      min-width: 0;
    }

    /* ---------- Tombol ---------- */
    .tombol {
      position: relative;
      overflow: hidden;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-family: var(--judul);
      font-weight: 700;
      font-size: 0.95rem;
      padding: 14px 26px;
      border-radius: 999px;
      border: 2px solid transparent;
      text-decoration: none;
      cursor: pointer;
      transition: transform 0.25s, box-shadow 0.25s, background 0.25s, color 0.25s;
    }

    .tombol::after {
      /* kilau yang lewat */
      content: "";
      position: absolute;
      top: 0;
      left: -80%;
      width: 50%;
      height: 100%;
      background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.55), transparent);
      transform: skewX(-20deg);
      animation: kilau 3.5s ease-in-out infinite;
    }

    .tombol:hover {
      transform: translateY(-3px);
    }

    .tombol:active {
      transform: translateY(1px) scale(0.98);
    }

    .tombol .panah {
      transition: transform 0.25s;
    }

    .tombol:hover .panah {
      transform: translateX(4px);
    }

    .tombol-kuning {
      background: var(--kuning);
      color: var(--navy-gelap);
      box-shadow: 0 8px 20px rgba(255, 210, 37, 0.35);
    }

    .tombol-kuning:hover {
      box-shadow: 0 12px 28px rgba(255, 210, 37, 0.5);
    }

    .tombol-garis {
      border-color: rgba(255, 255, 255, 0.7);
      color: #fff;
    }

    .tombol-garis::after {
      display: none;
    }

    .tombol-garis:hover {
      background: #fff;
      color: var(--navy);
    }

    .tombol-navy {
      background: var(--navy);
      color: #fff;
      box-shadow: 0 8px 20px rgba(47, 49, 129, 0.25);
    }

    .tombol-navy:hover {
      background: var(--biru);
    }

    .denyut {
      animation: denyut 2.6s ease-in-out infinite;
    }

    /* ---------- Navigasi ---------- */
    .pita {
      background: var(--navy-gelap);
      color: #fff;
      font-size: 0.82rem;
      text-align: center;
      padding: 8px 16px;
    }

    .pita b {
      color: var(--kuning);
    }

    nav#nav {
      position: sticky;
      top: env(safe-area-inset-top, 0px);
      z-index: 20;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(8px);
      border-bottom: 1px solid var(--garis);
    }

    nav#nav .wadah {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      padding-block: 12px;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
    }

    .logo-ikon {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      background: var(--navy);
      color: var(--kuning);
      display: grid;
      place-items: center;
      font-family: var(--judul);
      font-weight: 800;
      font-size: 1.1rem;
    }

    .logo-teks {
      font-family: var(--judul);
      font-weight: 800;
      color: var(--navy);
      line-height: 1.1;
    }

    .logo-teks small {
      display: block;
      font-weight: 600;
      font-size: 0.62rem;
      letter-spacing: 0.08em;
      color: var(--teks-2);
    }

    .menu {
      display: flex;
      gap: 4px;
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .menu a {
      display: block;
      padding: 8px 14px;
      border-radius: 999px;
      text-decoration: none;
      font-weight: 500;
      font-size: 0.92rem;
      color: var(--teks);
      transition: background 0.2s, color 0.2s;
    }

    .menu a:hover {
      background: var(--latar-2);
      color: var(--navy);
    }

    .nav-cta {
      padding: 10px 20px;
      font-size: 0.85rem;
    }

    .burger {
      display: none;
      background: none;
      border: 0;
      font-size: 1.6rem;
      cursor: pointer;
      color: var(--navy);
    }

    /* ---------- Hero: satu foto penuh seperti halaman Primary ---------- */
    .hero {
      position: relative;
      overflow: hidden;
      color: #fff;
      background: var(--navy-gelap);
      min-height: 600px;
      display: flex;
      align-items: center;
      padding-block: 80px 120px;
    }

    /* Foto memenuhi sisi kanan hingga tepi layar; rasio dekat persegi agar foto tidak banyak terpotong */
    .hero-bg {
      position: absolute;
      top: 0;
      right: 0;
      bottom: 0;
      width: 100%;
      overflow: hidden;
      /* area navy sudah ada di sisi kiri foto, jadi tidak perlu efek pudar */
    }

    .hero-bg img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: right center;
      animation: perlahan 18s ease-in-out infinite alternate;
    }

    /* Gradasi dari kiri agar teks terbaca dan foto menyatu dengan latar */
    .hero::before {
      content: "";
      position: absolute;
      inset: 0;
      z-index: 1;
      background: linear-gradient(90deg,
          var(--navy-gelap) 0%, var(--navy-gelap) 38%,
          rgba(30, 32, 94, 0.75) 50%, rgba(30, 32, 94, 0.15) 72%, rgba(30, 32, 94, 0) 100%);
    }

    .hero .wadah {
      position: relative;
      z-index: 2;
      width: 100%;
    }

    .hero-teks {
      max-width: 540px;
    }

    .lencana {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(255, 255, 255, 0.12);
      border: 1px solid rgba(255, 255, 255, 0.25);
      padding: 6px 14px;
      border-radius: 999px;
      font-size: 0.8rem;
      font-weight: 600;
      margin-bottom: 18px;
    }

    .lencana i {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--kuning);
      animation: kedip 1.6s ease-in-out infinite;
    }

    .hero-kecil {
      font-family: var(--judul);
      font-weight: 700;
      letter-spacing: 0.12em;
      font-size: 0.78rem;
      color: var(--kuning);
      margin: 0 0 10px;
    }

    .hero h1 {
      color: #fff;
      font-size: clamp(1.75rem, 3.4vw, 2.6rem);
      line-height: 1.25;
      margin: 0 0 16px;
    }

    .hero h1 .kata {
      display: inline-block;
      opacity: 0;
      transform: translateY(20px);
      animation: naik 0.7s cubic-bezier(.2, .8, .2, 1) forwards;
    }

    .hero h1 .sorot {
      color: var(--kuning);
    }

    .hero p.lead {
      font-size: 1rem;
      color: rgba(255, 255, 255, 0.85);
      margin: 0 0 26px;
      opacity: 0;
      animation: muncul 0.8s ease-out 1.1s forwards;
    }

    /* CTA hero: dua tombol sejajar, lebar & tinggi sama */
    .hero-aksi {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      width: 100%;
      max-width: 440px;
      opacity: 0;
      animation: muncul 0.8s ease-out 1.3s forwards;
    }

    .hero-aksi .tombol {
      justify-content: center;
      text-align: center;
      min-height: 46px;
      padding: 8px 14px;
      font-size: 0.84rem;
      line-height: 1.25;
      border-radius: 12px;
      border: 2px solid transparent;
    }

    .hero-aksi .tombol-kuning {
      background: var(--kuning);
      border-color: var(--kuning);
      color: var(--navy-gelap);
    }

    .hero-aksi .tombol-garis {
      background: transparent;
      border-color: #fff;
      color: #fff;
    }

    .hero-aksi .tombol-garis:hover {
      background: #fff;
      color: var(--navy);
    }

    @media (max-width: 560px) {
      .hero-aksi {
        max-width: none;
      }

      .hero-aksi .tombol {
        padding: 8px 12px;
      }
    }

    /* Label kegiatan yang melayang di atas foto */
    .hero-label {
      position: absolute;
      inset: 0;
      z-index: 2;
      pointer-events: none;
    }

    .hero-label .gelembung {
      position: absolute;
      background: #fff;
      color: var(--navy-gelap);
      border-radius: 999px;
      padding: 6px 16px 6px 6px;
      font-size: 0.82rem;
      font-weight: 700;
      font-family: var(--judul);
      box-shadow: 0 10px 24px rgba(0, 0, 0, 0.2);
      display: flex;
      align-items: center;
      gap: 8px;
      animation: melayang 5s ease-in-out infinite;
    }

    .hero-label .gelembung span {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      font-size: 1rem;
      background: var(--bg-ikon);
    }

    .hero-label .g1 {
      top: 16%;
      left: 54%;
    }

    .hero-label .g2 {
      top: 24%;
      right: 3%;
      animation-delay: 1.2s;
    }

    .hero-label .g3 {
      bottom: 13%;
      left: 50%;
      animation-delay: 2.4s;
    }

    @keyframes perlahan {
      from {
        transform: scale(1);
      }

      to {
        transform: scale(1.04);
      }
    }

    @media (max-width: 860px) {
      .hero {
        min-height: 0;
        padding-block: 64px 110px;
      }

      .hero-bg {
        width: 100%;
        -webkit-mask-image: none;
        mask-image: none;
      }

      .hero-label {
        display: none;
      }

      .hero::before {
        background: linear-gradient(180deg, rgba(30, 32, 94, 0.55) 0%, rgba(30, 32, 94, 0.88) 60%, var(--navy-gelap) 100%);
      }
    }

    /* ---------- Tiga pilar ---------- */
    .pilar {
      margin-top: -70px;
      position: relative;
      z-index: 2;
      padding-block: 0 40px;
    }

    .pilar-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 0;
      background: #fff;
      border-radius: 24px;
      box-shadow: 0 20px 50px rgba(30, 32, 94, 0.12);
      overflow: hidden;
    }

    .pilar-grid {
      grid-template-columns: repeat(5, 1fr);
    }

    .pilar-item {
      padding: 26px 20px;
      display: flex;
      flex-direction: column;
      gap: 12px;
      align-items: flex-start;
    }

    .pilar-item+.pilar-item {
      border-left: 1px solid var(--garis);
    }

    .pilar-ikon {
      flex: none;
      width: 52px;
      height: 52px;
      border-radius: 14px;
      display: grid;
      place-items: center;
      font-size: 1.6rem;
      background: var(--latar-2);
    }

    .pilar-item h3 {
      margin: 0 0 4px;
      font-size: 1.02rem;
    }

    .pilar-item p {
      margin: 0;
      font-size: 0.9rem;
      color: var(--teks-2);
    }

    /* ---------- Jenjang ---------- */
    .jenjang-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 24px;
    }

    .jenjang {
      border-radius: 24px;
      padding: 34px;
      background: var(--latar);
      border: 1px solid var(--garis);
      position: relative;
      overflow: hidden;
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .jenjang:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 40px rgba(30, 32, 94, 0.1);
    }

    .jenjang::before {
      content: "";
      position: absolute;
      right: -50px;
      top: -50px;
      width: 160px;
      height: 160px;
      border-radius: 50%;
      background: var(--aksen);
      opacity: 0.18;
    }

    .jenjang .usia {
      display: inline-block;
      font-family: var(--judul);
      font-weight: 700;
      font-size: 0.8rem;
      padding: 5px 12px;
      border-radius: 999px;
      background: var(--aksen);
      color: var(--aksen-teks);
    }

    .jenjang h3 {
      font-size: 1.6rem;
      margin: 14px 0 8px;
    }

    .jenjang>p {
      color: var(--teks-2);
      margin: 0 0 18px;
    }

    .kelas {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin-bottom: 18px;
    }

    .kelas div {
      background: #fff;
      border-radius: 14px;
      padding: 14px;
      border: 1px solid var(--garis);
    }

    .kelas b {
      font-family: var(--judul);
      color: var(--navy);
      display: block;
    }

    .kelas small {
      color: var(--teks-2);
      display: block;
    }

    .jadwal-kelas {
      display: block;
      margin-top: 8px;
      font-size: 0.8rem;
      line-height: 1.45;
      color: var(--teks);
    }

    .jadwal-kelas em {
      font-style: normal;
      color: var(--teks-2);
    }

    /* ---------- Filosofi ---------- */
    .filosofi .kepala {
      text-align: left;
      margin: 0 0 20px;
    }

    .filosofi .kepala p,
    .hari-wrap .kepala p,
    .keluarga-grid .kepala p,
    .kontak-info .kepala p {
      margin-left: 0;
    }

    .filosofi p {
      color: var(--teks-2);
      margin: 0 0 14px;
    }

    .filosofi p b {
      color: var(--navy-gelap);
    }

    .filosofi .foto-bingkai {
      margin-top: 0;
    }

    /* ---------- Flip cards ---------- */
    .flip-section {
      padding-top: 40px;
    }

    .flip-section .kepala {
      max-width: 720px;
      margin-bottom: 32px;
    }

    .flip-section .kepala .flip-keterangan {
      font-size: 1rem;
      line-height: 1.7;
      color: var(--teks-2);
      margin: 0;
    }

    /* Tiga kartu foto: satu baris di tengah, jarak 24 px, miring simetris (−4° · 0° · +4°) */
    .flip-grid {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 24px;
      padding-block: 28px;
      /* ruang untuk sudut miring & efek naik saat hover */
    }

    .foto-kartu {
      --miring: 0deg;
      --w: 280px;
      --h: 350px;
      position: relative;
      flex: none;
      width: var(--w);
      height: var(--h);
      border-radius: 22px;
      overflow: hidden;
      background: var(--latar-2);
      box-shadow: 0 18px 40px rgba(30, 32, 94, 0.18);
      transform: rotate(var(--miring));
      transition: transform 0.45s cubic-bezier(.2, .8, .2, 1), box-shadow 0.45s, filter 0.35s, opacity 0.6s;
    }

    .foto-kartu:nth-child(1) {
      --miring: -4deg;
    }

    .foto-kartu:nth-child(3) {
      --miring: 4deg;
    }

    .foto-kartu img {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.6s cubic-bezier(.2, .8, .2, 1);
    }

    /* Kilau yang menyapu foto saat hover */
    .foto-kartu::after {
      content: "";
      position: absolute;
      inset: 0;
      z-index: 1;
      pointer-events: none;
      background: linear-gradient(115deg, transparent 35%, rgba(255, 255, 255, 0.35) 50%, transparent 65%);
      transform: translateX(-120%);
      transition: transform 0.8s ease;
    }

    /* Masuk berurutan saat section terlihat */
    .flip-grid.reveal {
      opacity: 1;
      transform: none;
    }

    .flip-grid.reveal:not(.tampil) .foto-kartu {
      opacity: 0;
      transform: translateY(40px) rotate(0deg);
    }

    .flip-grid .foto-kartu:nth-child(2) {
      transition-delay: 0s, 0s, 0s, 0.1s;
    }

    .flip-grid .foto-kartu:nth-child(3) {
      transition-delay: 0s, 0s, 0s, 0.2s;
    }

    @media (hover: hover) {
      .foto-kartu:hover {
        transform: rotate(0deg) translateY(-12px) scale(1.03);
        z-index: 2;
        box-shadow: 0 28px 56px rgba(30, 32, 94, 0.28);
      }

      .foto-kartu:hover img {
        transform: scale(1.06);
      }

      .foto-kartu:hover::after {
        transform: translateX(120%);
      }

      .flip-grid:hover .foto-kartu:not(:hover) {
        filter: brightness(0.92) saturate(0.9);
      }

      .foto-kartu:hover .foto-ikon {
        transform: scale(1.12);
      }
    }

    .foto-pemicu {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      padding: 0;
      border: 0;
      background: transparent;
      cursor: pointer;
      border-radius: inherit;
    }

    .foto-pemicu:focus-visible {
      outline: 3px solid var(--kuning);
      outline-offset: -6px;
    }

    .foto-ikon {
      position: absolute;
      right: 16px;
      bottom: 16px;
      z-index: 3;
      width: 42px;
      height: 42px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      background: #fff;
      color: var(--navy);
      font-family: var(--judul);
      font-weight: 700;
      font-size: 1.5rem;
      line-height: 1;
      box-shadow: 0 6px 16px rgba(30, 32, 94, 0.3);
      transition: background 0.3s, color 0.3s, transform 0.35s cubic-bezier(.2, .8, .2, 1);
    }

    /* Denyut halus pada tombol + agar terlihat bisa diklik */
    .foto-ikon::before {
      content: "";
      position: absolute;
      inset: 0;
      border-radius: 50%;
      box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7);
      animation: denyut-ikon 2.2s ease-out infinite;
    }

    @keyframes denyut-ikon {
      0% {
        box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7);
      }

      100% {
        box-shadow: 0 0 0 14px rgba(255, 255, 255, 0);
      }
    }

    .foto-kartu.terbuka .foto-ikon {
      background: var(--kuning);
      color: var(--navy-gelap);
      transform: rotate(180deg);
    }

    .foto-kartu.terbuka .foto-ikon::before {
      animation: none;
    }

    .foto-kartu.terbuka {
      box-shadow: 0 0 0 4px var(--kuning), 0 24px 50px rgba(30, 32, 94, 0.25);
    }

    .foto-panel {
      position: absolute;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 2;
      max-height: 62%;
      overflow: auto;
      padding: 20px 20px 70px;
      background: var(--navy);
      color: #fff;
      transform: translateY(100%);
      visibility: hidden;
      pointer-events: none;
      transition: transform 0.5s cubic-bezier(.2, .8, .2, 1), visibility 0s linear 0.5s;
    }

    .foto-kartu.terbuka .foto-panel {
      transform: translateY(0);
      visibility: visible;
      transition: transform 0.5s cubic-bezier(.2, .8, .2, 1), visibility 0s;
    }

    .foto-panel h3 {
      margin: 0 0 6px;
      font-size: 1.15rem;
      line-height: 1.25;
      color: #fff;
    }

    .foto-panel p {
      margin: 0;
      font-size: 0.9rem;
      line-height: 1.55;
      color: rgba(255, 255, 255, 0.9);
    }

    /* Isi panel muncul sedikit terlambat dari panelnya */
    .foto-panel h3,
    .foto-panel p {
      opacity: 0;
      transform: translateY(10px);
      transition: opacity 0.35s, transform 0.35s;
    }

    .foto-kartu.terbuka .foto-panel h3,
    .foto-kartu.terbuka .foto-panel p {
      opacity: 1;
      transform: none;
      transition-delay: 0.18s;
    }

    .foto-kartu.terbuka .foto-panel p {
      transition-delay: 0.26s;
    }

    @media (prefers-reduced-motion: reduce) {

      .foto-kartu,
      .foto-kartu img,
      .foto-kartu::after,
      .foto-panel,
      .foto-panel h3,
      .foto-panel p,
      .foto-ikon {
        transition: none !important;
      }

      .foto-ikon::before {
        animation: none !important;
      }

      .foto-kartu:hover {
        transform: rotate(var(--miring)) !important;
      }

      .foto-kartu:hover img,
      .foto-kartu.terbuka .foto-ikon {
        transform: none !important;
      }

      .flip-grid.reveal:not(.tampil) .foto-kartu {
        opacity: 1;
        transform: rotate(var(--miring));
      }
    }

    @media (max-width: 960px) {
      .foto-kartu {
        --w: 220px;
        --h: 275px;
      }

      .foto-panel {
        padding: 16px 16px 62px;
        max-height: 72%;
      }

      .foto-panel h3 {
        font-size: 1rem;
      }

      .foto-panel p {
        font-size: 0.82rem;
      }
    }

    @media (max-width: 700px) {
      .flip-grid {
        flex-direction: column;
        gap: 32px;
      }

      .foto-kartu {
        --w: min(300px, 84vw);
        --h: calc(var(--w) * 1.25);
      }

      .foto-panel {
        padding: 20px 20px 70px;
      }

      .foto-panel h3 {
        font-size: 1.15rem;
      }

      .foto-panel p {
        font-size: 0.9rem;
      }
    }

    /* ---------- Articles (from jacos.sch.id): one row + arrow to the article page ---------- */
    .artikel {
      background: var(--latar-2);
    }

    .artikel .kepala {
      margin-bottom: 36px;
    }

    .artikel-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr)) 88px;
      gap: 20px;
      align-items: stretch;
    }

    .artikel-kartu {
      display: flex;
      flex-direction: column;
      min-width: 0;
      background: #fff;
      border-radius: 22px;
      overflow: hidden;
      box-shadow: 0 10px 28px rgba(30, 32, 94, 0.08);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .artikel-foto {
      aspect-ratio: 3 / 2;
      overflow: hidden;
      background: var(--garis);
    }

    .artikel-foto img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.6s ease;
    }

    .artikel-isi {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 8px;
      padding: 18px 20px 22px;
    }

    .artikel-isi h3 {
      margin: 0;
      font-size: 1rem;
      line-height: 1.4;
      color: var(--navy-gelap);
    }

    .artikel-isi p {
      margin: 0;
      color: var(--teks-2);
      font-size: 0.86rem;
      line-height: 1.55;
    }

    .artikel-baca {
      margin-top: auto;
      align-self: center;
      /* centred, at the bottom of every card */
      display: inline-block;
      padding: 9px 22px;
      border-radius: 999px;
      border: 2px solid var(--navy);
      color: var(--navy);
      background: #fff;
      font-family: var(--judul);
      font-weight: 700;
      font-size: 0.85rem;
      text-decoration: none;
      transition: background 0.25s, color 0.25s;
    }

    .artikel-isi p+.artikel-baca {
      margin-top: auto;
    }

    .artikel-isi>p {
      margin-bottom: 8px;
    }

    .artikel-baca:hover {
      background: var(--navy);
      color: #fff;
    }

    .artikel-baca:focus-visible,
    .artikel-lagi:focus-visible {
      outline: 3px solid var(--biru);
      outline-offset: 3px;
    }

    /* Arrow tile: opens the full article listing */
    .artikel-lagi {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 10px;
      border-radius: 22px;
      background: var(--navy);
      color: #fff;
      text-decoration: none;
      transition: background 0.25s, transform 0.25s;
    }

    .artikel-lagi-panah {
      width: 52px;
      height: 52px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      background: var(--kuning);
      color: var(--navy-gelap);
      font-size: 1.5rem;
      font-weight: 700;
      transition: transform 0.25s;
    }

    .artikel-lagi-teks {
      font-family: var(--judul);
      font-weight: 700;
      font-size: 0.72rem;
      text-align: center;
      line-height: 1.3;
      padding-inline: 6px;
    }

    .artikel-lagi:hover {
      background: var(--navy-gelap);
    }

    .artikel-lagi:hover .artikel-lagi-panah {
      transform: translateX(4px);
    }

    .sr-only {
      position: absolute;
      width: 1px;
      height: 1px;
      padding: 0;
      margin: -1px;
      overflow: hidden;
      clip: rect(0 0 0 0);
      white-space: nowrap;
      border: 0;
    }

    @media (hover: hover) {
      .artikel-kartu:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(30, 32, 94, 0.14);
      }

      .artikel-kartu:hover .artikel-foto img {
        transform: scale(1.04);
      }
    }

    @media (prefers-reduced-motion: reduce) {

      .artikel-kartu,
      .artikel-foto img,
      .artikel-lagi,
      .artikel-lagi-panah {
        transition: none !important;
      }

      .artikel-kartu:hover,
      .artikel-kartu:hover .artikel-foto img,
      .artikel-lagi:hover .artikel-lagi-panah {
        transform: none !important;
      }
    }

    /* Tablet & mobile: keep one row, swipe sideways */
    @media (max-width: 1000px) {
      .artikel-grid {
        display: flex;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        gap: 16px;
        padding-bottom: 12px;
        margin-inline: -20px;
        padding-inline: 20px;
        scroll-padding-inline: 20px;
        scrollbar-width: none;
      }

      .artikel-grid::-webkit-scrollbar {
        display: none;
      }

      .artikel-kartu {
        flex: 0 0 min(300px, 78vw);
        scroll-snap-align: start;
      }

      .artikel-lagi {
        flex: 0 0 120px;
        scroll-snap-align: start;
      }
    }

    /* ---------- Tim pendamping ---------- */
    .tim {
      background: var(--latar);
    }

    .tim-grid {
      display: grid;
      grid-template-columns: repeat(6, 1fr);
      gap: 20px;
    }

    .tim-kartu {
      grid-column: span 2;
      background: #fff;
      border: 1px solid var(--garis);
      border-radius: 20px;
      padding: 26px 22px;
      text-align: center;
    }

    .tim-kartu:nth-child(4) {
      grid-column: 2 / span 2;
    }

    .tim-kartu img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      display: block;
      margin: 0 auto 14px;
      box-shadow: 0 0 0 5px var(--kuning);
    }

    .tim-kartu h3 {
      font-size: 1rem;
      margin: 0 0 6px;
    }

    .tim-kartu .peran {
      display: inline-block;
      font-size: 0.75rem;
      font-weight: 700;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      color: var(--biru);
      margin-bottom: 10px;
    }

    .tim-kartu p {
      margin: 0;
      font-size: 0.88rem;
      color: var(--teks-2);
    }

    .ceklis {
      list-style: none;
      padding: 0;
      margin: 0;
      display: grid;
      gap: 8px;
    }

    .ceklis li {
      padding-left: 28px;
      position: relative;
      font-size: 0.95rem;
    }

    .ceklis li::before {
      content: "✓";
      position: absolute;
      left: 0;
      top: 1px;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background: var(--navy);
      color: #fff;
      font-size: 0.7rem;
      display: grid;
      place-items: center;
      font-weight: 700;
    }

    /* ---------- Growing with purpose ---------- */
    .tujuan {
      background: var(--latar-2);
    }

    .tujuan-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }

    .tujuan-kartu {
      background: #fff;
      border-radius: 24px;
      padding: 32px 28px;
      border-bottom: 5px solid var(--aksen);
      transition: transform 0.3s;
    }

    .tujuan-kartu:hover {
      transform: translateY(-6px);
    }

    .tujuan-kartu .nomor {
      font-family: var(--judul);
      font-weight: 800;
      font-size: 2.6rem;
      line-height: 1;
      color: var(--aksen);
      opacity: 0.9;
    }

    .tujuan-kartu h3 {
      margin: 14px 0 4px;
      font-size: 1.2rem;
    }

    .tujuan-kartu em {
      display: block;
      font-style: normal;
      font-size: 0.85rem;
      color: var(--biru);
      font-weight: 600;
      margin-bottom: 10px;
    }

    .tujuan-kartu p {
      margin: 0;
      color: var(--teks-2);
      font-size: 0.95rem;
    }

    /* ---------- Our Programs: carousel horizontal ---------- */
    .program-kita {
      background: var(--latar-2);
    }

    .program-kepala {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      gap: 24px;
      margin-bottom: 32px;
    }

    .program-kepala .kepala {
      text-align: left;
      margin: 0;
      max-width: 660px;
      min-width: 0;
    }

    .program-kepala .kepala p {
      margin-left: 0;
    }

    .karosel-tombol {
      display: flex;
      gap: 10px;
      flex: none;
    }

    .karosel-nav {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      cursor: pointer;
      border: 2px solid var(--navy);
      background: #fff;
      color: var(--navy);
      font-size: 1.25rem;
      font-weight: 700;
      line-height: 1;
      display: grid;
      place-items: center;
      transition: background 0.25s, color 0.25s, opacity 0.25s, transform 0.25s;
    }

    .karosel-nav:hover:not(:disabled) {
      background: var(--navy);
      color: #fff;
      transform: translateY(-2px);
    }

    .karosel-nav:focus-visible {
      outline: 3px solid var(--kuning);
      outline-offset: 3px;
    }

    .karosel-nav:disabled {
      opacity: 0.35;
      cursor: default;
    }

    .karosel-luar {
      --tepi: max(20px, calc((100vw - 1160px) / 2 + 20px));
    }

    .karosel {
      list-style: none;
      margin: 0;
      display: flex;
      gap: 24px;
      overflow-x: auto;
      overscroll-behavior-x: contain;
      scroll-snap-type: x mandatory;
      scroll-padding-inline: var(--tepi);
      padding: 8px var(--tepi) 32px;
      scrollbar-width: none;
    }

    .karosel::-webkit-scrollbar {
      display: none;
    }

    .karosel:focus-visible {
      outline: 3px solid var(--kuning);
      outline-offset: -3px;
    }

    .program-kartu {
      /* Desktop: 2 kartu penuh + sebagian kartu berikutnya */
      flex: 0 0 calc((min(1160px, 100vw) - 40px - 24px) / 2.3);
      scroll-snap-align: start;
      display: flex;
      flex-direction: column;
      background: #fff;
      border-radius: 28px;
      overflow: hidden;
      box-shadow: 0 14px 34px rgba(30, 32, 94, 0.10);
      transition: transform 0.35s ease, box-shadow 0.35s ease;
    }

    .program-foto {
      aspect-ratio: 16 / 10;
      overflow: hidden;
      background: var(--garis);
    }

    .program-foto img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.6s ease;
    }

    @media (hover: hover) {
      .program-kartu:hover {
        transform: translateY(-6px);
        box-shadow: 0 22px 44px rgba(30, 32, 94, 0.16);
      }

      .program-kartu:hover .program-foto img {
        transform: scale(1.04);
      }
    }

    .program-isi {
      padding: 24px 28px 30px;
    }

    .program-isi h3 {
      margin: 0 0 8px;
      font-size: 1.3rem;
    }

    .program-isi p {
      margin: 0;
      color: var(--teks-2);
      font-size: 0.98rem;
      line-height: 1.6;
    }

    @media (prefers-reduced-motion: reduce) {

      .program-kartu,
      .program-foto img,
      .karosel-nav {
        transition: none !important;
      }

      .program-kartu:hover,
      .program-kartu:hover .program-foto img {
        transform: none !important;
      }
    }

    @media (max-width: 700px) {
      .program-kepala {
        flex-direction: column;
        align-items: flex-start;
      }

      .karosel {
        gap: 16px;
      }

      /* Mobile: 1 kartu penuh + sebagian kartu berikutnya */
      .program-kartu {
        flex-basis: calc((100vw - 40px) / 1.18);
        border-radius: 22px;
      }

      .program-isi {
        padding: 20px 22px 24px;
      }

      .program-isi h3 {
        font-size: 1.15rem;
      }
    }

    /* ---------- Program unggulan ---------- */
    .program-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }

    .program {
      border: 1px solid var(--garis);
      border-radius: 20px;
      padding: 26px;
      transition: border-color 0.3s, transform 0.3s, box-shadow 0.3s;
    }

    .program:hover {
      border-color: var(--biru-muda);
      transform: translateY(-4px);
      box-shadow: 0 14px 30px rgba(13, 114, 181, 0.1);
    }

    .program .ikon {
      font-size: 2rem;
      display: inline-block;
      transition: transform 0.4s;
    }

    .program:hover .ikon {
      transform: rotate(-10deg) scale(1.15);
    }

    .program h3 {
      font-size: 1.05rem;
      margin: 12px 0 6px;
    }

    .program p {
      margin: 0;
      font-size: 0.92rem;
      color: var(--teks-2);
    }

    /* ---------- Bahasa (Multilingual Edge): ringkas, warna solid JACOS ---------- */
    .bahasa {
      background: #fff;
    }

    .bahasa .kepala {
      margin-bottom: 32px;
    }

    .bahasa .label {
      background: var(--kuning);
      color: var(--navy-gelap);
      padding: 6px 14px;
      border-radius: 999px;
      margin-bottom: 12px;
    }

    .bahasa .kepala h2 {
      color: var(--navy-gelap);
    }

    .bahasa .kepala p {
      color: var(--teks-2);
      max-width: 620px;
    }

    .bahasa-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 20px;
    }

    .bahasa-kartu {
      --kartu-bg: var(--biru);
      --kartu-teks: #fff;
      --kartu-sub: rgba(255, 255, 255, 0.85);
      --kartu-label: var(--kuning);
      background: var(--kartu-bg);
      color: var(--kartu-teks);
      border-radius: 24px;
      padding: 22px 22px 24px;
      box-shadow: 0 10px 24px -16px rgba(30, 32, 94, 0.45);
      display: grid;
      grid-template-columns: 76px minmax(0, 1fr);
      gap: 4px 16px;
      align-items: start;
    }

    /* warna solid dari palet JACOS */
    .bahasa-kartu.kartu-en {
      --kartu-bg: var(--biru);
    }

    .bahasa-kartu.kartu-ar {
      --kartu-bg: var(--navy);
    }

    .bahasa-kartu.kartu-id {
      --kartu-bg: var(--kuning);
      --kartu-teks: var(--navy-gelap);
      --kartu-sub: rgba(30, 32, 94, 0.8);
      --kartu-label: var(--navy);
    }

    .bahasa-grid .bahasa-kartu.tampil {
      transition: transform 0.28s ease, box-shadow 0.28s ease, opacity 0.7s ease;
    }

    @media (hover: hover) {
      .bahasa-grid .bahasa-kartu.tampil:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 30px -16px rgba(30, 32, 94, 0.55);
      }
    }

    .bahasa-ilustrasi {
      grid-row: 1 / span 3;
      width: 76px;
      height: 76px;
      border-radius: 50%;
      background: #fff;
      display: grid;
      place-items: center;
      padding: 10px;
    }

    .bahasa-ilustrasi svg {
      width: 100%;
      height: auto;
      display: block;
    }

    .bahasa-kartu .sapa {
      font-family: var(--judul);
      font-weight: 800;
      font-size: 1.3rem;
      line-height: 1.25;
      color: var(--kartu-teks);
      margin: 2px 0 0;
    }

    .bahasa-kartu .sapa.arab {
      text-align: left;
      font-family: 'IBM Plex Sans Arabic', 'Geeza Pro', 'Arial', sans-serif;
      font-size: 1.4rem;
    }

    .bahasa-kartu h3 {
      font-size: 0.74rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      font-weight: 700;
      color: var(--kartu-label);
      margin: 0 0 4px;
    }

    .bahasa-kartu .bahasa-teks {
      margin: 0;
      color: var(--kartu-sub);
      font-size: 0.9rem;
      line-height: 1.55;
    }

    @media (max-width: 1000px) {
      .bahasa-grid {
        grid-template-columns: 1fr;
        max-width: 560px;
        margin-inline: auto;
        gap: 14px;
      }
    }

    @media (max-width: 640px) {
      .bahasa .kepala {
        margin-bottom: 24px;
      }

      .bahasa-kartu {
        grid-template-columns: 60px minmax(0, 1fr);
        padding: 18px;
        border-radius: 20px;
      }

      .bahasa-ilustrasi {
        width: 60px;
        height: 60px;
        padding: 8px;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      .bahasa-grid .bahasa-kartu.tampil {
        transition: none;
      }

      .bahasa-grid .bahasa-kartu.tampil:hover {
        transform: none;
      }
    }

    /* ---------- Sehari di JACOS ---------- */
    .hari-wrap {
      display: grid;
      grid-template-columns: 0.9fr 1.1fr;
      gap: 48px;
      align-items: start;
    }

    .hari-wrap .kepala {
      text-align: left;
      margin: 0;
    }

    .tab-jenjang {
      display: inline-flex;
      background: var(--latar-2);
      border-radius: 999px;
      padding: 4px;
      margin-top: 22px;
    }

    .tab-jenjang button {
      border: 0;
      background: none;
      cursor: pointer;
      font-family: var(--judul);
      font-weight: 700;
      font-size: 0.85rem;
      padding: 10px 18px;
      border-radius: 999px;
      color: var(--teks-2);
      transition: background 0.25s, color 0.25s;
    }

    .tab-jenjang button.aktif {
      background: var(--navy);
      color: #fff;
    }

    /* Foto kegiatan terpilih (rasio tetap, tanpa geser tata letak) */
    .hari-foto {
      margin: 28px 0 0;
    }

    .hari-foto-bingkai {
      position: relative;
      aspect-ratio: 4 / 3;
      border-radius: 24px;
      overflow: hidden;
      background: var(--latar-2);
      box-shadow: 0 20px 40px rgba(30, 32, 94, 0.12);
    }

    .hari-foto-bingkai::after {
      content: "";
      position: absolute;
      inset: 0;
      border-radius: inherit;
      box-shadow: inset 0 0 0 6px rgba(255, 210, 37, 0.9);
      pointer-events: none;
    }

    .hari-foto-bingkai img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: opacity 0.3s ease;
    }

    .hari-foto-bingkai img.memudar {
      opacity: 0;
    }

    .hari-foto figcaption {
      margin-top: 14px;
      display: flex;
      flex-wrap: wrap;
      align-items: baseline;
      gap: 4px 10px;
      min-height: 3.2em;
    }

    .hari-jam {
      font-family: var(--judul);
      font-weight: 800;
      color: var(--biru);
      font-size: 0.95rem;
    }

    .hari-judul {
      font-family: var(--judul);
      font-weight: 700;
      color: var(--navy-gelap);
      font-size: 1.05rem;
    }

    .hari-umum {
      flex-basis: 100%;
      font-size: 0.85rem;
      color: var(--teks-2);
      font-style: italic;
    }

    .hari-umum[hidden] {
      display: none;
    }

    /* Linimasa berkelok: kolom jalur sempit · kolom jam · kolom teks */
    .linimasa-wrap {
      position: relative;
      --kolom-jalur: 44px;
      --ayun: 9px;
    }

    .linimasa {
      list-style: none;
      margin: 0;
      padding: 0;
      display: grid;
      gap: 6px;
    }

    .linimasa li {
      animation: pudar-masuk 0.45s ease-out both;
    }

    /* fade only, so rows never shift away from their markers */
    @keyframes pudar-masuk {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
    }

    .aktivitas {
      width: 100%;
      display: grid;
      grid-template-columns: var(--kolom-jalur) 52px 1fr;
      column-gap: 12px;
      align-items: start;
      padding: 12px 14px 12px 0;
      border: 0;
      border-radius: 16px;
      background: transparent;
      font: inherit;
      color: inherit;
      text-align: left;
      cursor: pointer;
      transition: background 0.25s;
    }

    .aktivitas:hover {
      background: rgba(158, 198, 225, 0.18);
    }

    .aktivitas[aria-pressed="true"] {
      background: #E6F1FA;
    }

    .aktivitas:focus-visible {
      outline: 3px solid var(--biru);
      outline-offset: 2px;
    }

    .penanda {
      grid-column: 1;
      height: 1px;
    }

    /* kolom jalur; titik digambar di SVG */
    .aktivitas time {
      grid-column: 2;
      font-family: var(--judul);
      font-weight: 700;
      color: var(--navy);
      font-size: 0.9rem;
      padding-top: 2px;
    }

    .aktivitas .teks {
      grid-column: 3;
      min-width: 0;
    }

    .aktivitas b {
      display: block;
    }

    .aktivitas .ket {
      display: block;
      color: var(--teks-2);
      font-size: 0.9rem;
    }

    .linimasa-jalur {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      overflow: visible;
      pointer-events: none;
    }

    .linimasa-jalur path {
      fill: none;
      stroke: var(--biru-muda);
      stroke-width: 2.5;
      stroke-dasharray: 6 6;
      stroke-linecap: round;
    }

    .linimasa-jalur circle {
      fill: #fff;
      stroke: var(--navy);
      stroke-width: 2.5;
      transition: fill 0.25s, r 0.25s;
    }

    .linimasa-jalur circle.aktif {
      fill: var(--kuning);
      stroke: var(--navy-gelap);
    }

    @media (max-width: 860px) {
      .linimasa-wrap {
        --kolom-jalur: 36px;
        --ayun: 5px;
        margin-top: 8px;
      }

      /* lengkung lebih landai */
    }

    @media (prefers-reduced-motion: reduce) {

      .hari-foto-bingkai img,
      .aktivitas,
      .linimasa-jalur circle {
        transition: none !important;
      }

      .linimasa li {
        animation: none !important;
      }
    }

    /* ---------- Mengapa ---------- */
    .mengapa {
      background: var(--latar);
    }

    .mengapa-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      align-items: stretch;
    }

    /* Kartu tanpa ikon; tiap kartu punya warna solid dari palet JACOS */
    .mengapa-kartu {
      --kartu-bg: #fff;
      --kartu-teks: var(--navy-gelap);
      --kartu-isi: var(--navy-gelap);
      background: var(--kartu-bg);
      color: var(--kartu-isi);
      border-radius: 20px;
      padding: 28px 26px;
      min-width: 0;
    }

    .mengapa-kartu:nth-child(1) {
      --kartu-bg: #FFF3C4;
    }

    /* soft yellow (tint of --kuning) */
    .mengapa-kartu:nth-child(2) {
      --kartu-bg: #DCEBF6;
    }

    /* light blue (tint of --biru-muda) */
    .mengapa-kartu:nth-child(3) {
      --kartu-bg: var(--navy);
      --kartu-teks: #fff;
      --kartu-isi: rgba(255, 255, 255, 0.92);
    }

    /* JACOS navy */
    .mengapa-kartu:nth-child(4) {
      --kartu-bg: #E3E4F6;
    }

    /* soft indigo (tint of --navy) */
    .mengapa-kartu h3 {
      font-size: 1.05rem;
      margin: 0 0 10px;
      color: var(--kartu-teks);
    }

    .mengapa-kartu p {
      margin: 0;
      font-size: 0.92rem;
      line-height: 1.6;
      color: var(--kartu-isi);
    }

    @media (max-width: 640px) {
      .mengapa .mengapa-grid {
        grid-template-columns: 1fr;
      }
    }

    /* ---------- Maskot ---------- */
    .maskot-wrap {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
      align-items: center;
      background: linear-gradient(135deg, #FFF8DB, var(--kuning-muda));
      border-radius: 28px;
      padding: 48px;
    }

    .maskot-wrap h2 {
      font-size: clamp(1.6rem, 3.5vw, 2.2rem);
      margin: 0 0 12px;
    }

    .maskot-wrap p {
      color: var(--teks);
      margin: 0 0 14px;
    }

    .maskot-figur {
      display: flex;
      justify-content: center;
      gap: 24px;
    }

    .maskot {
      width: 150px;
      text-align: center;
    }

    .maskot .badan {
      width: 130px;
      height: 130px;
      margin: 0 auto 10px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      font-size: 4rem;
      background: #fff;
      box-shadow: 0 14px 30px rgba(30, 32, 94, 0.15);
      animation: melayang 4.5s ease-in-out infinite;
    }

    .maskot:nth-child(2) .badan {
      animation-delay: 1.5s;
    }

    .maskot b {
      font-family: var(--judul);
      color: var(--navy);
    }

    /* ---------- Banner ---------- */
    .banner {
      background: linear-gradient(120deg, var(--navy) 0%, var(--biru) 100%);
      border-radius: 28px;
      padding: 48px;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
      flex-wrap: wrap;
      position: relative;
      overflow: hidden;
    }

    .banner::after {
      content: "⭐";
      position: absolute;
      right: 30%;
      top: -10px;
      font-size: 5rem;
      opacity: 0.12;
      animation: putar 20s linear infinite;
    }

    .banner h2 {
      color: #fff;
      margin: 0 0 6px;
      font-size: clamp(1.4rem, 3vw, 2rem);
    }

    .banner p {
      margin: 0;
      color: rgba(255, 255, 255, 0.85);
    }

    /* ---------- Alur pendaftaran ---------- */
    /* Alur pendaftaran: jalur berkelok (1·3·5 di atas, 2·4 turun 56 px) */
    .alur {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 16px;
      counter-reset: langkah;
      position: relative;
    }

    .alur-jalur {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      overflow: visible;
      pointer-events: none;
      z-index: 0;
    }

    .alur-jalur path {
      fill: none;
      stroke: var(--biru-muda);
      stroke-width: 2.5;
      stroke-dasharray: 7 7;
      stroke-linecap: round;
    }

    .langkah {
      text-align: center;
      position: relative;
      padding: 0 6px;
      z-index: 1;
    }

    .langkah:nth-of-type(even) {
      padding-top: 56px;
    }

    .langkah .bulat {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      margin: 0 auto 16px;
      background: #fff;
      border: 3px solid var(--navy);
      display: grid;
      place-items: center;
      font-family: var(--judul);
      font-weight: 800;
      font-size: 1.3rem;
      color: var(--navy);
      position: relative;
      z-index: 1;
      transition: background 0.3s, color 0.3s, transform 0.3s;
    }

    .langkah:hover .bulat {
      background: var(--kuning);
      transform: scale(1.08);
    }

    .langkah h3 {
      font-size: 0.98rem;
      margin: 0 0 6px;
    }

    .langkah p {
      font-size: 0.85rem;
      color: var(--teks-2);
      margin: 0;
    }

    /* Mobile: langkah 1–5 bertumpuk, lingkaran & jalur di kiri, teks di kanan */
    @media (max-width: 860px) {
      .alur {
        grid-template-columns: 1fr;
        gap: 28px;
        max-width: 520px;
        margin-inline: auto;
      }

      .langkah,
      .langkah:nth-of-type(even) {
        display: grid;
        grid-template-columns: 64px 1fr;
        column-gap: 18px;
        align-items: start;
        text-align: left;
        padding: 0;
      }

      .langkah .bulat {
        grid-row: span 2;
        margin: 0;
      }

      .langkah h3 {
        margin-top: 10px;
      }
    }

    /* ---------- Ruang belajar ---------- */
    .filter {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 8px;
      margin-bottom: 30px;
    }

    .filter button {
      border: 1px solid var(--garis);
      background: #fff;
      cursor: pointer;
      font-family: var(--judul);
      font-weight: 600;
      font-size: 0.85rem;
      padding: 9px 18px;
      border-radius: 999px;
      color: var(--teks-2);
      transition: all 0.25s;
    }

    .filter button:hover {
      border-color: var(--navy);
      color: var(--navy);
    }

    .filter button.aktif {
      background: var(--navy);
      border-color: var(--navy);
      color: #fff;
    }

    .ruang-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }

    .ruang {
      border-radius: 20px;
      overflow: hidden;
      background: #fff;
      border: 1px solid var(--garis);
      transition: transform 0.3s, opacity 0.3s;
    }

    .ruang:hover {
      transform: translateY(-4px);
    }

    .ruang .gambar {
      aspect-ratio: 16 / 10;
      display: grid;
      place-items: center;
      font-size: 3.4rem;
      background: var(--g);
    }

    /* foto memenuhi kartu (tanpa ruang kosong atas-bawah) */
    .ruang .gambar.penuh {
      overflow: hidden;
    }

    .ruang .gambar.penuh img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .ruang .isi {
      padding: 18px 20px;
    }

    .ruang .tag {
      font-size: 0.72rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--biru);
    }

    .ruang h3 {
      font-size: 1rem;
      margin: 4px 0 4px;
    }

    .ruang p {
      margin: 0;
      font-size: 0.88rem;
      color: var(--teks-2);
    }

    /* ---------- Testimoni ---------- */
    .testi {
      background: var(--latar-2);
    }

    /* Parent Stories ringkas: video + 2 testimoni berdampingan */
    .testi .kepala {
      margin-bottom: 28px;
    }

    .testi-isi {
      display: grid;
      grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr);
      gap: 20px;
      max-width: 1040px;
      margin: 0 auto;
      align-items: stretch;
    }

    .testi-video .pemutar {
      border-radius: 20px;
      box-shadow: 0 16px 32px rgba(30, 32, 94, 0.14);
    }

    .testi-video-judul {
      font-family: var(--judul);
      font-weight: 700;
      color: var(--navy-gelap);
      margin: 10px 0 0;
      font-size: 0.9rem;
    }

    .testi-grid {
      display: grid;
      grid-template-rows: 1fr 1fr;
      gap: 14px;
    }

    .testi-kartu {
      background: #fff;
      border-radius: 18px;
      padding: 18px 20px;
      position: relative;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .testi-kartu::before {
      content: "\201C";
      font-family: Georgia, serif;
      font-size: 2.6rem;
      line-height: 1;
      color: var(--kuning);
      position: absolute;
      top: 8px;
      right: 16px;
    }

    .testi-kartu p {
      margin: 0 0 12px;
      font-size: 0.88rem;
      line-height: 1.55;
      padding-right: 18px;
    }

    .testi .catatan {
      margin-top: 14px;
    }

    @media (max-width: 860px) {
      .testi-isi {
        grid-template-columns: 1fr;
        max-width: 620px;
      }

      .testi-grid {
        grid-template-rows: none;
      }
    }

    .testi-kartu .ortu {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .testi-kartu .avatar {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: var(--navy);
      color: #fff;
      display: grid;
      place-items: center;
      font-family: var(--judul);
      font-weight: 700;
    }

    .testi-kartu b {
      display: block;
      font-size: 0.9rem;
    }

    .testi-kartu small {
      color: var(--teks-2);
    }

    .catatan {
      text-align: center;
      font-size: 0.8rem;
      color: var(--teks-2);
      margin-top: 18px;
    }

    /* ---------- Keluarga ---------- */
    .keluarga-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 48px;
      align-items: center;
    }

    .keluarga-grid .kepala {
      text-align: left;
      margin: 0 0 20px;
    }

    .keluarga-list {
      display: grid;
      gap: 14px;
    }

    .keluarga-item {
      display: flex;
      gap: 16px;
      padding: 18px;
      border-radius: 16px;
      border: 1px solid var(--garis);
      background: #fff;
    }

    .keluarga-item span {
      font-size: 1.6rem;
    }

    .keluarga-item h3 {
      margin: 0 0 2px;
      font-size: 1rem;
    }

    .keluarga-item p {
      margin: 0;
      font-size: 0.9rem;
      color: var(--teks-2);
    }

    .kutipan {
      background: var(--navy);
      color: #fff;
      border-radius: 24px;
      padding: 36px;
      font-family: var(--judul);
      font-size: 1.25rem;
      font-weight: 600;
      line-height: 1.5;
    }

    .kutipan small {
      display: block;
      margin-top: 16px;
      font-family: var(--badan);
      font-size: 0.85rem;
      font-weight: 400;
      color: var(--kuning);
    }

    /* ---------- FAQ ---------- */
    /* FAQ ringkas: judul di kiri, daftar pertanyaan di kanan, semua tertutup */
    .faq-wrap {
      display: grid;
      grid-template-columns: minmax(0, 0.8fr) minmax(0, 1.5fr);
      gap: 40px;
      align-items: start;
    }

    .faq-wrap .kepala {
      text-align: left;
      margin: 0;
    }

    .faq-wrap .kepala p {
      margin: 0;
      font-size: 0.92rem;
    }

    .faq-wrap .kepala a {
      color: var(--biru);
      font-weight: 600;
    }

    .faq {
      display: grid;
      gap: 8px;
    }

    .faq details {
      border: 1px solid var(--garis);
      border-radius: 12px;
      background: #fff;
      overflow: hidden;
    }

    .faq summary {
      list-style: none;
      cursor: pointer;
      padding: 12px 18px;
      font-family: var(--judul);
      font-weight: 700;
      font-size: 0.92rem;
      color: var(--navy-gelap);
      display: flex;
      justify-content: space-between;
      gap: 16px;
      align-items: center;
    }

    .faq summary::-webkit-details-marker {
      display: none;
    }

    .faq summary::after {
      content: "+";
      font-size: 1.2rem;
      line-height: 1;
      color: var(--biru);
      transition: transform 0.3s;
    }

    .faq details[open] summary::after {
      transform: rotate(45deg);
    }

    .faq details p {
      margin: 0;
      padding: 0 18px 14px;
      color: var(--teks-2);
      font-size: 0.9rem;
    }

    @media (max-width: 860px) {
      .faq-wrap {
        grid-template-columns: 1fr;
        gap: 20px;
      }

      .faq-wrap .kepala {
        text-align: center;
      }
    }

    /* ---------- Kontak ---------- */
    .kontak {
      background: var(--latar);
    }

    .kontak-grid {
      display: grid;
      grid-template-columns: 0.9fr 1.1fr;
      gap: 40px;
    }

    .kontak-info {
      display: grid;
      gap: 14px;
      align-content: start;
    }

    .kontak-info .kepala {
      text-align: left;
      margin: 0 0 10px;
    }

    .info-baris {
      display: flex;
      gap: 14px;
      align-items: flex-start;
    }

    .info-baris span {
      width: 40px;
      height: 40px;
      flex: none;
      border-radius: 12px;
      background: var(--navy);
      color: #fff;
      display: grid;
      place-items: center;
    }

    .info-baris b {
      display: block;
      font-size: 0.9rem;
    }

    .info-baris p {
      margin: 0;
      color: var(--teks-2);
      font-size: 0.92rem;
    }

    form {
      background: #fff;
      border-radius: 24px;
      padding: 32px;
      border: 1px solid var(--garis);
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    form h3 {
      grid-column: 1 / -1;
      margin: 0;
    }

    .lebar {
      grid-column: 1 / -1;
    }

    label {
      display: grid;
      gap: 6px;
      font-size: 0.86rem;
      font-weight: 600;
      color: var(--teks);
    }

    input,
    select,
    textarea {
      font: inherit;
      font-weight: 400;
      width: 100%;
      padding: 12px 14px;
      border: 1px solid #CBD5E1;
      border-radius: 12px;
      background: #fff;
      color: var(--teks);
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    input:focus,
    select:focus,
    textarea:focus {
      outline: none;
      border-color: var(--biru);
      box-shadow: 0 0 0 3px rgba(13, 114, 181, 0.15);
    }

    .hasil {
      grid-column: 1 / -1;
      background: #ECFDF3;
      border: 1px solid #A7E3BF;
      color: var(--hijau);
      border-radius: 12px;
      padding: 14px;
      animation: muncul 0.4s ease-out;
    }

    /* ---------- Footer ---------- */
    footer.footer-lama {
      background: var(--navy-gelap);
      color: rgba(255, 255, 255, 0.75);
      padding-block: 56px 28px;
      font-size: 0.9rem;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 1.4fr 1fr 1fr 1.2fr;
      gap: 32px;
    }

    footer.footer-lama h4 {
      color: #fff;
      margin: 0 0 14px;
      font-size: 0.95rem;
    }

    footer.footer-lama ul {
      list-style: none;
      margin: 0;
      padding: 0;
      display: grid;
      gap: 8px;
    }

    footer.footer-lama a {
      text-decoration: none;
      transition: color 0.2s;
    }

    footer.footer-lama a:hover {
      color: var(--kuning);
    }

    .footer-bawah {
      border-top: 1px solid rgba(255, 255, 255, 0.12);
      margin-top: 40px;
      padding-top: 20px;
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
      font-size: 0.82rem;
    }

    .footer-logo .logo-teks {
      color: #fff;
    }

    .footer-logo .logo-teks small {
      color: rgba(255, 255, 255, 0.6);
    }

    /* ================= VISUAL FOTO ================= */
    .logo img {
      height: 46px;
      width: auto;
      display: block;
    }

    .footer-logo .logo img {
      background: #fff;
      border-radius: 12px;
      padding: 6px 10px;
      height: 54px;
    }

    /* Zoom hanya saat kursor mengarah ke foto */
    .zoom img,
    .pita-foto img,
    .tujuan-kartu .foto img,
    .ruang .gambar img {
      transition: transform 0.6s cubic-bezier(.2, .8, .2, 1);
    }

    .zoom:hover img,
    .pita-foto figure:hover img,
    .tujuan-kartu .foto:hover img,
    .ruang .gambar:hover img {
      transform: scale(1.05);
    }

    /* Foto utuh: seluruh foto terlihat, sisa ruang diisi versi blur dari foto yang sama */
    .utuh {
      position: relative;
      overflow: hidden;
      background: var(--latar-2);
    }

    .utuh::before {
      content: "";
      position: absolute;
      inset: -30px;
      background: var(--bg) center / cover no-repeat;
      filter: blur(22px) brightness(0.95) saturate(1.1);
    }

    .utuh img {
      position: relative;
      z-index: 1;
      width: 100%;
      height: 100%;
      object-fit: contain !important;
    }

    /* Foto di kartu tujuan */
    .tujuan-kartu {
      padding: 0;
      overflow: hidden;
    }

    .tujuan-kartu .foto {
      aspect-ratio: 4 / 3;
      overflow: hidden;
      position: relative;
    }

    .tujuan-kartu .foto img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      position: relative;
      z-index: 1;
    }

    .tujuan-kartu .nomor {
      position: absolute;
      left: 18px;
      bottom: 16px;
      z-index: 1;
      width: 56px;
      height: 56px;
      border-radius: 16px;
      background: var(--aksen);
      color: #fff;
      font-size: 1.3rem;
      display: grid;
      place-items: center;
      box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
    }

    .tujuan-kartu .badan-kartu {
      padding: 36px 28px 30px;
    }

    .tujuan-kartu h3 {
      margin-top: 0;
    }

    /* Galeri berjalan */
    .momen {
      padding-block: 0 48px;
      overflow: hidden;
    }

    .pita-foto {
      display: flex;
      gap: 18px;
      width: max-content;
      animation: geser 40s linear infinite;
    }

    .pita-foto:hover {
      animation-play-state: paused;
    }

    .pita-foto figure {
      margin: 0;
      height: 220px;
      border-radius: 24px;
      overflow: hidden;
      position: relative;
      flex: none;
    }

    .pita-foto figure:nth-child(even) {
      transform: translateY(26px);
    }

    .pita-foto img {
      height: 100%;
      width: auto;
      display: block;
    }

    /* lebar mengikuti rasio asli foto */
    .pita-foto figcaption {
      position: absolute;
      left: 12px;
      right: 12px;
      bottom: 12px;
      background: rgba(255, 255, 255, 0.92);
      color: var(--navy-gelap);
      font-size: 0.8rem;
      font-weight: 600;
      padding: 8px 12px;
      border-radius: 12px;
    }

    /* Video school tour */
    .video {
      background: linear-gradient(180deg, var(--navy-gelap), var(--navy));
      color: #fff;
      position: relative;
      overflow: hidden;
    }

    .video .kepala h2 {
      color: #fff;
    }

    .video .kepala p {
      color: rgba(255, 255, 255, 0.78);
    }

    .video .label {
      color: var(--kuning);
    }

    /* School Tour: dua kartu video berdampingan, diputar langsung (tanpa autoplay) */
    .video-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 24px;
      align-items: start;
    }

    .video-kartu {
      background: rgba(255, 255, 255, 0.06);
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 24px;
      padding: 10px;
      display: flex;
      flex-direction: column;
    }

    .pemutar {
      position: relative;
      aspect-ratio: 16 / 9;
      border-radius: 18px;
      overflow: hidden;
      background: #000;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    }

    .pemutar iframe {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      border: 0;
    }

    .video-info {
      padding: 14px 10px 6px;
      display: flex;
      flex-wrap: wrap;
      align-items: baseline;
      justify-content: space-between;
      gap: 6px 16px;
    }

    .judul-video {
      font-family: var(--judul);
      font-weight: 700;
      font-size: 1rem;
      color: #fff;
      margin: 0;
      line-height: 1.35;
    }

    .catatan-file {
      margin-top: 18px;
      padding: 14px 16px;
      border-radius: 14px;
      background: rgba(255, 210, 37, 0.12);
      border: 1px solid rgba(255, 210, 37, 0.4);
      font-size: 0.85rem;
      color: rgba(255, 255, 255, 0.9);
    }

    .catatan-file code {
      background: rgba(0, 0, 0, 0.3);
      padding: 2px 6px;
      border-radius: 6px;
      color: var(--kuning);
    }

    .link-yt {
      display: inline-flex;
      gap: 6px;
      color: var(--kuning);
      font-weight: 600;
      font-size: 0.88rem;
      text-decoration: none;
      white-space: nowrap;
    }

    .link-yt:hover {
      text-decoration: underline;
    }

    @media (max-width: 760px) {
      .video-grid {
        grid-template-columns: 1fr;
        gap: 18px;
      }
    }

    /* Maskot foto */
    .maskot-gambar {
      justify-self: center;
      width: min(320px, 80%);
    }

    .maskot-gambar img {
      width: 100%;
      display: block;
      filter: drop-shadow(0 18px 30px rgba(30, 32, 94, 0.25));
      animation: melayang 4.5s ease-in-out infinite;
    }

    /* Ruang dengan foto */
    .ruang .gambar {
      aspect-ratio: 4 / 3;
    }

    /* Foto di bagian jadwal & keluarga */
    .foto-bingkai {
      margin-top: 28px;
      border-radius: 24px;
      aspect-ratio: 4 / 3;
      box-shadow: 0 20px 40px rgba(30, 32, 94, 0.12);
    }

    .foto-bingkai::after {
      content: "";
      position: absolute;
      inset: 0;
      z-index: 2;
      border-radius: inherit;
      box-shadow: inset 0 0 0 6px rgba(255, 210, 37, 0.9);
      pointer-events: none;
    }

    @keyframes morf {

      0%,
      100% {
        border-radius: 46% 54% 42% 58% / 55% 45% 55% 45%;
      }

      50% {
        border-radius: 58% 42% 55% 45% / 45% 58% 42% 55%;
      }
    }

    @keyframes geser {
      to {
        transform: translateX(-50%);
      }
    }

    @keyframes gelang {
      0% {
        box-shadow: 0 0 0 0 rgba(255, 210, 37, 0.6);
      }

      100% {
        box-shadow: 0 0 0 26px rgba(255, 210, 37, 0);
      }
    }

    @media (max-width: 860px) {
      .pita-foto figure {
        height: 210px;
      }
    }

    /* Muncul saat discroll */
    .reveal {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }

    .reveal.tampil {
      opacity: 1;
      transform: none;
    }

    /* ---------- Keyframes ---------- */
    @keyframes naik {
      to {
        opacity: 1;
        transform: none;
      }
    }

    @keyframes muncul {
      from {
        opacity: 0;
        transform: translateY(14px);
      }

      to {
        opacity: 1;
        transform: none;
      }
    }

    @keyframes garis {
      to {
        transform: scaleX(1);
      }
    }

    @keyframes kilau {
      0% {
        left: -80%;
      }

      60%,
      100% {
        left: 130%;
      }
    }

    @keyframes denyut {

      0%,
      100% {
        transform: scale(1);
      }

      50% {
        transform: scale(1.045);
      }
    }

    @keyframes kedip {

      0%,
      100% {
        opacity: 1;
      }

      50% {
        opacity: 0.3;
      }
    }

    @keyframes melayang {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-12px);
      }
    }

    @keyframes putar {
      to {
        transform: rotate(360deg);
      }
    }

    @media (prefers-reduced-motion: reduce) {

      *,
      *::before,
      *::after {
        animation: none !important;
        transition: none !important;
      }

      .reveal,
      .hero h1 .kata,
      .hero p.lead,
      .hero-aksi {
        opacity: 1 !important;
        transform: none !important;
      }

      .hero h1 .sorot::after {
        transform: scaleX(1);
      }
    }

    /* ---------- Responsif ---------- */
    @media (max-width: 1000px) {
      .pilar-grid {
        grid-template-columns: 1fr;
      }

      .pilar-item {
        flex-direction: row;
        gap: 16px;
        padding: 18px 22px;
      }

      .pilar-item+.pilar-item {
        border-left: 0;
        border-top: 1px solid var(--garis);
      }

      .tim-grid {
        grid-template-columns: 1fr 1fr;
      }

      .tim-kartu,
      .tim-kartu:nth-child(4) {
        grid-column: auto;
      }

      .mengapa-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .footer-grid {
        grid-template-columns: 1fr 1fr;
      }
    }

    @media (max-width: 860px) {

      .menu,
      .nav-cta {
        display: none;
      }

      .burger {
        display: block;
      }

      nav#nav.buka .menu {
        display: grid;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #fff;
        padding: 12px 20px 20px;
        border-bottom: 1px solid var(--garis);
      }

      .hero .wadah,
      .hari-wrap,
      .keluarga-grid,
      .kontak-grid,
      .maskot-wrap {
        grid-template-columns: 1fr;
      }

      .ilustrasi {
        max-width: 320px;
      }

      .pilar-grid,
      .tujuan-grid,
      .program-grid,
      .ruang-grid,
      .jenjang-grid {
        grid-template-columns: 1fr;
      }

      .pilar-item+.pilar-item {
        border-left: 0;
        border-top: 1px solid var(--garis);
      }

      .maskot-wrap,
      .banner {
        padding: 32px 24px;
      }

      section {
        padding-block: 36px;
      }

      .banner-section {
        padding-block: 0 36px;
      }

      .kepala {
        margin-bottom: 28px;
      }

      .momen {
        padding-bottom: 36px;
      }
    }

    @media (max-width: 560px) {
      form {
        grid-template-columns: 1fr;
        padding: 24px;
      }

      .footer-grid {
        grid-template-columns: 1fr;
      }

      .kelas {
        grid-template-columns: 1fr;
      }

      .tim-grid {
        grid-template-columns: 1fr;
      }

      .g2 {
        right: -2%;
      }
    }
  </style>

  <!-- ===== jacos.sch.id navbar & footer dependencies ===== -->
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap"
    rel="stylesheet">
  <script src="https://unpkg.com/@phosphor-icons/web"></script>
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
    tailwind.config.corePlugins = { preflight: false };
  </script>
  <style>
    /* Tailwind preflight, scoped to the jacos.sch.id navbar & footer (zero specificity so utilities win) */
    #main-navbar,
    #kontak {
      line-height: 1.5;
      font-family: 'Inter', sans-serif;
    }

    :where(#main-navbar, #kontak) *,
    :where(#main-navbar, #kontak) ::before,
    :where(#main-navbar, #kontak) ::after {
      border-width: 0;
      border-style: solid;
      border-color: #e5e7eb;
    }

    :where(#main-navbar, #kontak) :is(h1, h2, h3, h4, p) {
      margin: 0;
      font-size: inherit;
      font-weight: inherit;
      color: inherit;
      line-height: inherit;
      font-family: inherit;
    }

    :where(#main-navbar, #kontak) ul {
      list-style: none;
      margin: 0;
      padding: 0;
    }

    :where(#main-navbar, #kontak) a {
      color: inherit;
      text-decoration: inherit;
    }

    :where(#main-navbar, #kontak) :is(img, svg) {
      display: block;
      vertical-align: middle;
    }

    :where(#main-navbar, #kontak) img {
      max-width: 100%;
      height: auto;
    }

    :where(#main-navbar) button {
      font-family: inherit;
      font-size: 100%;
      line-height: inherit;
      margin: 0;
      padding: 0;
      background-color: transparent;
      background-image: none;
      cursor: pointer;
      color: inherit;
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

    .lang-option.active-lang {
      background-color: rgba(13, 114, 181, 0.08);
      color: #0D72B5;
    }


    /* Arabic: IBM Plex Sans Arabic, layout unchanged (as on jacos.sch.id) */
    html[lang="ar"] :is(body, p, h1, h2, h3, h4, h5, span, a, li, button, label, input, select, textarea, th, td, div, b, strong, figcaption, time) {
      font-family: 'IBM Plex Sans Arabic', sans-serif !important;
    }
    html[lang="ar"] :is(p, h1, h2, h3, h4, h5, li, label) { unicode-bidi: plaintext; }
    html[lang="ar"] :is(#navbar-logo-text, #navbar-logo-text *, .logo-safe-zone, .logo-safe-zone *) {
      font-family: 'Montserrat', sans-serif !important;
    }

    /* Custom Scrollbar (same as jacos.sch.id) */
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

    /* Fixed transparent navbar sits over the hero, like on jacos.sch.id */
    html {
      scroll-padding-top: 90px;
    }

    .hero {
      padding-top: 190px !important;
    }

    @media (max-width: 860px) {
      .hero {
        padding-top: 160px !important;
      }
    }

    .flip-titik {
      display: none;
    }

    /* =====================================================================
       REVISI 1 (25 Nov 2026)
       A. Desktop: skala & lebar disamakan dengan halaman Primary School
          (container lebih lebar, judul & teks lebih besar, jarak section lebih lega)
       B. Mobile: section tetap kiri-kanan / slider supaya tidak banyak scroll
       ===================================================================== */

    /* ---------- A. DESKTOP ---------- */
    @media (min-width: 861px) {
      .wadah {
        max-width: 1288px;
        padding-inline: 24px;
      }

      .kepala {
        max-width: 1240px;
      }

      section {
        padding-block: 72px;
      }

      .banner-section {
        padding-block: 0 72px;
      }

      .pilar {
        padding-block: 0 48px;
      }

      .flip-section {
        padding-top: 48px;
      }

      .kepala {
        margin-bottom: 44px;
      }

      .kepala h2 {
        font-size: clamp(1.75rem, 3vw, 2.5rem);
        font-weight: 800;
        letter-spacing: -0.01em;
      }

      .kepala p {
        font-size: 1.0625rem;
        max-width: 720px;
      }

      .label {
        font-size: 0.82rem;
      }

      /* Hero */
      .hero {
        min-height: 680px;
      }

      .hero-teks {
        max-width: 620px;
      }

      .hero h1 {
        font-size: clamp(2.2rem, 3.8vw, 3.25rem);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.01em;
      }

      .hero p.lead {
        font-size: 1.125rem;
        line-height: 1.7;
      }

      .hero-kecil {
        font-size: 0.85rem;
      }

      .hero-aksi {
        max-width: 480px;
      }

      /* Lima pilar */
      .pilar-item {
        padding: 28px 22px;
      }

      .pilar-item h3 {
        font-size: 1.1rem;
      }

      .pilar-item p {
        font-size: 0.95rem;
      }

      /* Flip cards */
      .flip-section .kepala .flip-keterangan {
        font-size: 1.0625rem;
      }

      .foto-kartu {
        --w: 320px;
        --h: 400px;
      }

      /* Filosofi */
      .filosofi p {
        font-size: 1.0625rem;
      }

      .keluarga-grid {
        gap: 64px;
      }

      /* Jenjang */
      .jenjang {
        padding: 40px;
      }

      .jenjang h3 {
        font-size: 1.85rem;
      }

      .jenjang>p {
        font-size: 1.0625rem;
      }

      .kelas b {
        font-size: 1.05rem;
      }

      .jadwal-kelas {
        font-size: 0.86rem;
      }

      .ceklis li {
        font-size: 1rem;
      }

      /* Program unggulan */
      .program-grid {
        gap: 24px;
      }

      .program {
        padding: 30px;
      }

      .program h3 {
        font-size: 1.18rem;
      }

      .program p {
        font-size: 1rem;
      }

      /* Bahasa */
      .bahasa-grid {
        gap: 24px;
      }

      .bahasa-kartu {
        padding: 26px 26px 28px;
      }

      .bahasa-kartu .sapa {
        font-size: 1.45rem;
      }

      .bahasa-kartu .bahasa-teks {
        font-size: 0.98rem;
      }

      /* Sehari di JACOS */
      .hari-wrap {
        gap: 64px;
      }

      .aktivitas b {
        font-size: 1.05rem;
      }

      .aktivitas .ket {
        font-size: 0.95rem;
      }

      /* Mengapa */
      .mengapa-grid {
        gap: 24px;
      }

      .mengapa-kartu {
        padding: 32px 28px;
      }

      .mengapa-kartu h3 {
        font-size: 1.18rem;
      }

      .mengapa-kartu p {
        font-size: 1rem;
      }
      /* Carousel Our Programs: ikut lebar container baru */
      .karosel-luar {
        --tepi: max(24px, calc((100vw - 1288px) / 2 + 24px));
      }

      .program-kartu {
        flex-basis: calc((min(1288px, 100vw) - 48px - 24px) / 2.3);
      }
    }


    /* Revisi: baris di kartu Preschool & Kindergarten sejajar (judul, kotak kelas, bullet) */
    @supports (grid-template-rows: subgrid) {
      .jenjang-grid {
        row-gap: 0;
      }

      .jenjang {
        display: grid;
        grid-template-rows: subgrid;
        grid-row: span 5;
        align-content: start;
      }

      .jenjang>* {
        min-width: 0;
      }

      .jenjang .usia {
        justify-self: start;
        align-self: start;
      }

      .jenjang h3 {
        align-self: start;
      }

      .jenjang .ceklis {
        display: contents;
      }

      .jenjang .ceklis li {
        margin-bottom: 8px;
      }
    }

    @supports (grid-template-rows: subgrid) {
      @media (min-width: 861px) {
        .jenjang {
          grid-row: span 9;
        }
      }
    }

    /* Revisi: isi kartu Facilities sejajar (label, judul, deskripsi) */
    @supports (grid-template-rows: subgrid) {
      .ruang-grid {
        row-gap: 0 !important;
        align-items: stretch;
      }

      .ruang {
        display: grid;
        grid-template-rows: subgrid;
        grid-row: span 4;
        margin-bottom: 20px;
      }

      .ruang .isi {
        display: contents;
      }

      .ruang .isi>* {
        padding-inline: 20px;
      }

      .ruang .tag {
        padding-top: 18px;
      }

      .ruang h3 {
        margin: 0;
        padding-top: 4px;
        padding-bottom: 4px;
      }

      .ruang p {
        padding-bottom: 18px;
      }

      @media (max-width: 860px) {
        .ruang {
          margin-bottom: 10px;
        }

        .ruang .isi>* {
          padding-inline: 12px;
        }

        .ruang .tag {
          padding-top: 10px;
        }

        .ruang p {
          padding-bottom: 14px;
        }
      }
    }

    /* Revisi: kartu School Tour sejajar (judul sejajar, link YouTube sejajar di bawah) */
    @media (max-width: 860px) {
      .video-grid {
        align-items: stretch;
      }

      .video-kartu .video-info {
        flex: 1;
        flex-wrap: nowrap;
        justify-content: flex-start;
      }

      .video-kartu .link-yt {
        margin-top: auto;
        padding-top: 4px;
      }
    }

    /* Halaman tidak boleh ketarik ke kiri-kanan di HP */
    .artikel-grid,
    .karosel,
    .flip-grid,
    .alur,
    .filter {
      position: relative;
    }

    html,
    body {
      max-width: 100%;
      overflow-x: hidden;
    }

    @supports (overflow-x: clip) {

      html,
      body {
        overflow-x: clip;
      }
    }

    /* ---------- B. MOBILE & TABLET KECIL ---------- */
    @media (max-width: 860px) {

      /* 2. Flip cards: slider, kartu sebelah tetap mengintip */
      .flip-grid {
        flex-direction: row;
        justify-content: flex-start;
        align-items: center;
        gap: 16px;
        margin-inline: -20px;
        padding: 26px 20px 30px;
        scroll-padding-inline: 20px;
        overflow-x: auto;
        overscroll-behavior-x: contain;
        scroll-snap-type: x mandatory;
        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
      }

      .flip-grid::-webkit-scrollbar {
        display: none;
      }

      .foto-kartu {
        --w: 70vw;
        --h: calc(var(--w) * 1.25);
        scroll-snap-align: start;
      }

      .foto-kartu:nth-child(1) {
        --miring: -3deg;
      }

      .foto-kartu:nth-child(3) {
        --miring: 3deg;
      }

      .flip-titik {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 4px;
      }

      .flip-titik span {
        width: 8px;
        height: 8px;
        border-radius: 999px;
        background: var(--garis);
        transition: width 0.3s, background 0.3s;
      }

      .flip-titik span.aktif {
        width: 22px;
        background: var(--navy);
      }

      /* 3. Filosofi: judul, foto di atas, deskripsi di bawah */
      .filosofi .keluarga-grid {
        grid-template-columns: 1fr;
        gap: 0;
      }

      .filosofi .keluarga-grid>div:first-child {
        display: contents;
      }

      .filosofi .kepala {
        grid-row: 1;
        margin-bottom: 16px;
      }

      .filosofi .foto-bingkai {
        grid-row: 2;
        margin: 0 0 20px;
      }

      /* 4. Jenjang (Programmes): Preschool kiri, Kindergarten kanan */
      .jenjang-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
      }

      .jenjang {
        padding: 16px 12px;
        border-radius: 18px;
        grid-row: span 10;
      }

      .jenjang .kelas,
      .jenjang .ceklis {
        display: contents;
      }

      .jenjang .kelas div {
        margin-bottom: 8px;
      }

      .jenjang .kelas div:last-child {
        margin-bottom: 14px;
      }

      .jenjang .ceklis li {
        margin-bottom: 7px;
      }

      .jenjang::before {
        width: 90px;
        height: 90px;
        right: -34px;
        top: -34px;
      }

      .jenjang .usia {
        font-size: 0.68rem;
        padding: 4px 9px;
      }

      .jenjang h3 {
        font-size: 1.1rem;
        margin: 10px 0 6px;
      }

      .jenjang>p {
        font-size: 0.78rem;
        line-height: 1.5;
        margin-bottom: 12px;
      }

      .kelas {
        grid-template-columns: 1fr;
        gap: 8px;
        margin-bottom: 12px;
      }

      .kelas div {
        padding: 9px 10px;
        border-radius: 12px;
      }

      .kelas b {
        font-size: 0.78rem;
        line-height: 1.3;
      }

      .kelas small {
        font-size: 0.72rem;
      }

      .jadwal-kelas {
        font-size: 0.68rem;
        margin-top: 4px;
      }

      .jenjang .ceklis li {
        font-size: 0.76rem;
        line-height: 1.45;
      }

      .jenjang .ceklis li {
        padding-left: 20px;
      }

      .jenjang .ceklis li::before {
        width: 14px;
        height: 14px;
        font-size: 0.52rem;
        top: 2px;
      }

      /* 5. Program unggulan: 2 kolom */
      .program-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
      }

      .program {
        padding: 16px 14px;
        border-radius: 16px;
      }

      .program .ikon {
        font-size: 1.5rem;
      }

      .program h3 {
        font-size: 0.9rem;
        margin: 8px 0 4px;
      }

      .program p {
        font-size: 0.78rem;
        line-height: 1.5;
      }

      /* 6. Bahasa: tiga kartu sejajar */
      .bahasa-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        max-width: none;
        gap: 8px;
      }

      .bahasa-kartu {
        grid-template-columns: 1fr;
        justify-items: center;
        text-align: center;
        gap: 2px;
        padding: 14px 8px 16px;
        border-radius: 16px;
      }

      .bahasa-ilustrasi {
        grid-row: auto;
        width: 52px;
        height: 52px;
        padding: 7px;
        margin-bottom: 6px;
      }

      .bahasa-kartu .sapa {
        font-size: 0.88rem;
      }

      .bahasa-kartu .sapa.arab {
        text-align: center;
        font-size: 1rem;
      }

      .bahasa-kartu h3 {
        font-size: 0.6rem;
        letter-spacing: 0.06em;
        margin-bottom: 6px;
      }

      .bahasa-kartu .bahasa-teks {
        font-size: 0.72rem;
        line-height: 1.45;
      }

      /* 7. Sehari di JACOS: foto di atas, jadwal di bawah */
      .tab-jenjang button {
        font-size: 0.8rem;
        padding: 8px 14px;
      }

      .hari-foto {
        margin-top: 18px;
      }

      /* 8. Mengapa: 2 × 2 */
      .mengapa-grid,
      .mengapa .mengapa-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
      }

      .mengapa-kartu {
        padding: 16px 14px;
        border-radius: 16px;
      }

      .mengapa-kartu h3 {
        font-size: 0.9rem;
        margin-bottom: 6px;
      }

      .mengapa-kartu p {
        font-size: 0.78rem;
        line-height: 1.5;
      }
      /* 9. Fasilitas: 2 kolom, filter satu baris digeser */
      .filter {
        flex-wrap: nowrap;
        justify-content: flex-start;
        overflow-x: auto;
        scrollbar-width: none;
        margin: 0 -20px 20px;
        padding: 2px 20px;
        gap: 6px;
      }

      .filter::-webkit-scrollbar {
        display: none;
      }

      .filter button {
        flex: none;
        font-size: 0.78rem;
        padding: 7px 14px;
      }

      .ruang-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
      }

      .ruang {
        border-radius: 16px;
      }

      .ruang .isi {
        padding: 10px 12px 14px;
      }

      .ruang .tag {
        font-size: 0.6rem;
      }

      .ruang h3 {
        font-size: 0.86rem;
        line-height: 1.3;
      }

      .ruang p {
        font-size: 0.74rem;
        line-height: 1.45;
      }
      /* 10. School Tour: dua video kiri-kanan */
      .video-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
      }

      .video-kartu {
        padding: 6px;
        border-radius: 16px;
      }

      .video-kartu .pemutar {
        border-radius: 12px;
      }

      .video-info {
        padding: 8px 4px 4px;
        gap: 4px;
        flex-direction: column;
        align-items: flex-start;
      }

      .judul-video {
        font-size: 0.78rem;
      }

      .link-yt {
        font-size: 0.72rem;
      }

      /* 11. Admissions: 5 langkah tetap berjajar seperti desktop, digeser */
      #pendaftaran {
        padding-top: 32px !important;
      }

      .alur {
        grid-template-columns: repeat(5, 128px);
        gap: 6px;
        max-width: none;
        margin-inline: -20px;
        padding: 4px 20px 8px;
        overflow-x: auto;
        overscroll-behavior-x: contain;
        scroll-snap-type: x proximity;
        scrollbar-width: none;
      }

      .alur::-webkit-scrollbar {
        display: none;
      }

      .langkah,
      .langkah:nth-of-type(even) {
        display: block;
        text-align: center;
        padding: 0 4px;
        scroll-snap-align: start;
      }

      .langkah:nth-of-type(even) {
        padding-top: 40px;
      }

      .langkah .bulat {
        width: 50px;
        height: 50px;
        margin: 0 auto 10px;
        font-size: 1.1rem;
      }

      .langkah h3 {
        margin: 0 0 4px;
        font-size: 0.84rem;
      }

      .langkah p {
        font-size: 0.74rem;
        line-height: 1.45;
      }

      /* 12. Testimoni: video di atas, dua cerita orang tua kiri-kanan */
      .testi-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
      }

      .testi-kartu {
        padding: 14px 12px;
        border-radius: 16px;
        justify-content: space-between;
      }

      .testi-kartu::before {
        font-size: 2rem;
        top: 4px;
        right: 10px;
      }

      .testi-kartu p {
        font-size: 0.78rem;
        line-height: 1.5;
        padding-right: 10px;
        margin-bottom: 10px;
      }

      .testi-kartu .ortu {
        gap: 8px;
      }

      .testi-kartu .avatar {
        width: 32px;
        height: 32px;
        flex: none;
        font-size: 0.85rem;
      }

      .testi-kartu b {
        font-size: 0.78rem;
      }

      .testi-kartu small {
        font-size: 0.68rem;
        line-height: 1.3;
        display: block;
      }
    }
  </style>
</head>

<body>
  @includeIf('partials.gtm-body')


  <header id="main-navbar"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-gradient-to-b from-black/80 via-black/40 to-transparent py-4 lg:py-5">
    <div class="relative w-full px-4 sm:px-8 lg:px-10 flex items-center justify-between">

      <!-- 1.1 Pojok Kiri: Logo JACOS -->
      <a href="https://jacos.sch.id"
        class="logo-safe-zone flex items-center gap-3.5 group focus:outline-none shrink-0 z-10"
        aria-label="Jakarta Cosmopolite Islamic School Home">
        <img fetchpriority="high" src="https://jacos.sch.id/Asset/LOGO-JACOS.png" alt="Logo JACOS"
          class="w-14 h-14 sm:w-16 sm:h-16 object-contain transition-transform duration-300 group-hover:scale-105">
        <div id="navbar-logo-text"
          class="flex flex-col justify-center leading-[1.12] tracking-wide font-heading font-extrabold text-white transition-colors duration-300 text-xs sm:text-sm md:text-[15px]">
          <span>JAKARTA</span>
          <span>COSMOPOLITE</span>
          <span>ISLAMIC SCHOOL</span>
        </div>
      </a>

      <!-- 1.2 Tengah (Center): Menu Navigasi -->
      <nav
        class="hidden lg:flex items-center justify-center space-x-5 xl:space-x-7 lg:absolute lg:left-1/2 lg:-translate-x-1/2 z-10 whitespace-nowrap"
        aria-label="Primary Navigation">
        <a href="https://jacos.sch.id" data-i18n="nav.home"
          class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
          Home
        </a>

        <!-- Programs Dropdown -->
        <div class="relative group">
          <a href="https://jacos.sch.id/programs"
            class="nav-item nav-link-underlined active-nav text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors inline-flex items-center gap-1.5">
            <span data-i18n="nav.programs">Programs</span>
            <i class="ph-bold ph-caret-down text-xs transition-transform duration-300 group-hover:rotate-180"></i>
          </a>
          <div
            class="absolute left-1/2 -translate-x-1/2 top-full pt-4 w-72 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 z-50 whitespace-normal">
            <div
              class="bg-white rounded-2xl shadow-editorial border border-slate-100 border-t-4 border-t-jacos-gold p-2.5 space-y-1 text-left">
              <a href="https://jacos.sch.id/preschool-kindergarten"
                class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/item">
                <div
                  class="w-9 h-9 rounded-xl bg-jacos-blue/10 text-jacos-blue group-hover/item:bg-jacos-blue group-hover/item:text-white flex items-center justify-center shrink-0 transition-colors mt-0.5">
                  <i class="ph-fill ph-backpack text-lg"></i>
                </div>
                <div>
                  <span data-i18n="nav.preschool_title"
                    class="block font-heading font-extrabold text-xs text-jacos-indigo group-hover/item:text-jacos-blue transition-colors">1.
                    Preschool &amp; Kindergarten</span>
                  <span data-i18n="nav.preschool_sub" class="block font-body text-[11px] text-slate-500 mt-0.5">Ages 2.5
                    – 6 Years (P1–P2 &amp; K1–K2)</span>
                </div>
              </a>
              <a href="https://jacos.sch.id/primary-school"
                class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/item">
                <div
                  class="w-9 h-9 rounded-xl bg-jacos-indigo text-jacos-gold flex items-center justify-center shrink-0 transition-colors mt-0.5">
                  <i class="ph-fill ph-graduation-cap text-lg"></i>
                </div>
                <div>
                  <span data-i18n="nav.primary_title"
                    class="block font-heading font-extrabold text-xs text-jacos-indigo group-hover/item:text-jacos-blue transition-colors">2.
                    Primary School</span>
                  <span data-i18n="nav.primary_sub" class="block font-body text-[11px] text-slate-500 mt-0.5">Ages 6 –
                    12 Years (Grades 1 – 6)</span>
                </div>
              </a>
            </div>
          </div>
        </div>

        <a href="https://jacos.sch.id/news" data-i18n="nav.news"
          class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
          News
        </a>
        <a href="https://jacos.sch.id/career" data-i18n="nav.career"
          class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
          Career
        </a>
        <a href="https://jacos.sch.id/admission" data-i18n="nav.admission"
          class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
          Admission
        </a>

        <!-- Open House & Screening Siswa Dropdown -->
        <div class="relative group">
          <a href="https://jacos.sch.id/open-house"
            class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors inline-flex items-center gap-1.5">
            <span data-i18n="nav.activity">Activity</span>
            <i class="ph-bold ph-caret-down text-xs transition-transform duration-300 group-hover:rotate-180"></i>
          </a>

          <div
            class="absolute left-1/2 -translate-x-1/2 top-full pt-4 w-80 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 z-50 whitespace-normal">
            <div
              class="bg-white rounded-2xl shadow-editorial border border-slate-100 border-t-4 border-t-jacos-gold p-2.5 space-y-1 text-left">
              <a href="https://jacos.sch.id/open-house"
                class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/item">
                <div
                  class="w-9 h-9 rounded-xl bg-jacos-blue/10 text-jacos-blue group-hover/item:bg-jacos-blue group-hover/item:text-white flex items-center justify-center shrink-0 transition-colors mt-0.5">
                  <i class="ph-fill ph-calendar-check text-lg"></i>
                </div>
                <div>
                  <span data-i18n="nav.open_house_item"
                    class="block font-heading font-extrabold text-xs text-jacos-indigo group-hover/item:text-jacos-blue transition-colors">
                    1. Open House Registration
                  </span>
                  <span data-i18n="nav.open_house_sub" class="block font-body text-[11px] text-slate-500 mt-0.5">
                    Campus Tour, Talkshow &amp; E-Ticket
                  </span>
                </div>
              </a>

              <a href="https://jacos.sch.id/screening"
                class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group/item">
                <div
                  class="w-9 h-9 rounded-xl bg-jacos-indigo text-jacos-gold flex items-center justify-center shrink-0 transition-colors mt-0.5">
                  <i class="ph-fill ph-student text-lg"></i>
                </div>
                <div>
                  <span data-i18n="nav.screening_title"
                    class="block font-heading font-extrabold text-xs text-jacos-indigo group-hover/item:text-jacos-blue transition-colors">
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

        <a href="https://jacos.sch.id/merchandise" data-i18n="nav.merchandise"
          class="nav-item nav-link-underlined text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
          Merchandise
        </a>
      </nav>

      <!-- 1.3 Pojok Kanan: Contact Us + Bahasa + Hamburger -->
      <div class="flex items-center justify-end space-x-4 shrink-0 z-10">
        <a href="{{ url('/connect') }}" data-i18n="nav.contact"
          class="nav-item nav-link-underlined hidden lg:inline-block text-white font-heading font-semibold text-sm tracking-wide hover:text-jacos-gold transition-colors">
          Connect
        </a>

        <div class="relative" id="lang-switcher-container">
          <button type="button" id="lang-switcher-btn"
            onclick="document.getElementById('lang-dropdown-menu').classList.toggle('hidden')"
            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white/15 hover:bg-white/25 border border-white/30 text-white font-heading font-bold text-xs uppercase tracking-wider backdrop-blur-md transition-all focus:outline-none shadow-sm">
            <span id="current-lang-flag"
              class="w-5 h-3.5 rounded-[3px] overflow-hidden inline-flex shrink-0 shadow-sm"></span>
            <span id="current-lang-code">EN</span>
            <i class="ph-bold ph-caret-down text-[11px]"></i>
          </button>
          <div id="lang-dropdown-menu"
            class="hidden absolute right-0 mt-2.5 w-48 bg-white rounded-2xl shadow-editorial border border-slate-100 border-t-4 border-t-jacos-gold p-2 z-50 space-y-1 text-left">
            <button type="button" onclick="setJacosLanguage('en')"
              class="lang-option w-full flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-slate-50 transition-colors text-xs font-heading font-bold text-jacos-indigo"
              data-lang-opt="en">
              <span class="flex items-center gap-2.5">
                <svg class="w-5 h-3.5 rounded-[3px] shadow-sm shrink-0" viewBox="0 0 60 30">
                  <path d="M0,0 v30 h60 v-30 z" fill="#012169" />
                  <path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6" />
                  <path d="M0,0 L60,30 M60,0 L0,30" stroke="#C8102E" stroke-width="4" />
                  <path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10" />
                  <path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6" />
                </svg>
                <span>English</span>
              </span>
              <span class="text-[10px] font-extrabold text-jacos-blue">EN</span>
            </button>
            <button type="button" onclick="setJacosLanguage('id')"
              class="lang-option w-full flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-slate-50 transition-colors text-xs font-heading font-bold text-jacos-indigo"
              data-lang-opt="id">
              <span class="flex items-center gap-2.5">
                <svg class="w-5 h-3.5 rounded-[3px] shadow-sm border border-slate-200 shrink-0" viewBox="0 0 3 2">
                  <rect width="3" height="1" fill="#E70011" />
                  <rect y="1" width="3" height="1" fill="#FFFFFF" />
                </svg>
                <span>Indonesia</span>
              </span>
              <span class="text-[10px] font-extrabold text-jacos-blue">ID</span>
            </button>
            <button type="button" onclick="setJacosLanguage('ar')"
              class="lang-option w-full flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-slate-50 transition-colors text-xs font-bold text-jacos-indigo"
              style="font-family: 'IBM Plex Sans Arabic', sans-serif;" data-lang-opt="ar">
              <span class="flex items-center gap-2.5">
                <svg class="w-5 h-3.5 rounded-[3px] shadow-sm shrink-0" viewBox="0 0 30 20">
                  <rect width="30" height="20" fill="#006C35" />
                  <rect x="6" y="6" width="18" height="4" rx="1" fill="#FFFFFF" opacity="0.9" />
                  <rect x="8" y="12" width="14" height="1.8" rx="0.9" fill="#FFFFFF" />
                </svg>
                <span>العربية</span>
              </span>
              <span class="text-[10px] font-heading font-extrabold text-jacos-blue">AR</span>
            </button>
          </div>
        </div>

        <button id="mobile-menu-btn" type="button"
          class="lg:hidden text-white p-2.5 rounded-xl hover:bg-white/15 focus:outline-none transition-colors"
          aria-label="Toggle Menu">
          <i class="ph-bold ph-list text-2xl"></i>
        </button>
      </div>
    </div>

    <!-- Mobile Menu Drawer -->
    <div id="mobile-menu-drawer" class="hidden lg:hidden bg-white border-t border-slate-100 shadow-2xl px-6 py-6 mt-3">
      <div class="flex flex-col space-y-4 font-heading font-bold text-sm text-jacos-indigo">
        <a href="https://jacos.sch.id" data-i18n="nav.home"
          class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Home</a>
        <div class="border-b border-slate-100 pb-2">
          <button type="button"
            onclick="const sub = document.getElementById('mobile-programs-submenu'); const icon = document.getElementById('mobile-programs-icon'); sub.classList.toggle('hidden'); icon.classList.toggle('rotate-180');"
            class="w-full py-2 flex items-center justify-between text-left hover:text-jacos-blue focus:outline-none">
            <span data-i18n="nav.programs">Programs</span>
            <i id="mobile-programs-icon" class="ph-bold ph-caret-down text-xs transition-transform duration-300"></i>
          </button>
          <div id="mobile-programs-submenu" class="hidden pl-4 mt-2 mb-1 space-y-2.5 border-l-2 border-jacos-gold">
            <a href="https://jacos.sch.id/preschool-kindergarten" data-i18n="nav.preschool_title"
              class="mobile-nav-link block py-1 text-xs font-semibold text-slate-600 hover:text-jacos-blue">1. Preschool
              &amp; Kindergarten</a>
            <a href="https://jacos.sch.id/primary-school" data-i18n="nav.primary_title"
              class="mobile-nav-link block py-1 text-xs font-semibold text-slate-600 hover:text-jacos-blue">2. Primary
              School</a>
          </div>
        </div>
        <a href="https://jacos.sch.id/news" data-i18n="nav.news"
          class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">News</a>
        <a href="https://jacos.sch.id/career" data-i18n="nav.career"
          class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Career</a>
        <a href="https://jacos.sch.id/admission" data-i18n="nav.admission"
          class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Admission</a>
        <div class="border-b border-slate-100 pb-2">
          <button type="button"
            onclick="const sub = document.getElementById('mobile-openhouse-submenu'); const icon = document.getElementById('mobile-openhouse-icon'); sub.classList.toggle('hidden'); icon.classList.toggle('rotate-180');"
            class="w-full py-2 flex items-center justify-between text-left hover:text-jacos-blue focus:outline-none">
            <span data-i18n="nav.activity">Activity</span>
            <i id="mobile-openhouse-icon" class="ph-bold ph-caret-down text-xs transition-transform duration-300"></i>
          </button>
          <div id="mobile-openhouse-submenu" class="hidden pl-4 mt-2 mb-1 space-y-2.5 border-l-2 border-jacos-gold">
            <a href="https://jacos.sch.id/open-house" data-i18n="nav.open_house_item"
              class="mobile-nav-link block py-1 text-xs font-semibold text-slate-600 hover:text-jacos-blue">1. Open
              House Registration</a>
            <a href="https://jacos.sch.id/screening" data-i18n="nav.screening_title"
              class="mobile-nav-link block py-1 text-xs font-semibold text-slate-600 hover:text-jacos-blue">2. Screening
              Siswa (Observasi)</a>
          </div>
        </div>
        <a href="https://jacos.sch.id/merchandise" data-i18n="nav.merchandise"
          class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Merchandise</a>
        <a href="{{ url('/connect') }}" data-i18n="nav.contact"
          class="mobile-nav-link py-2 border-b border-slate-100 hover:text-jacos-blue">Connect</a>
      </div>
    </div>
  </header>

  <!-- HERO -->
  <header class="hero" id="beranda">
    <div class="hero-bg"><img loading="lazy" decoding="async"
        src="{{ asset('Asset/Preschool/pk-3aabd306f9.webp') }}"
        alt="A JACOS teacher guiding children through a colourful science experiment in lab coats and safety goggles"
        width="2360" height="1120" fetchpriority="high"></div>
    <div class="hero-label" aria-hidden="true">
      <div class="gelembung g1" style="--bg-ikon:#FFF1B8"><span>📖</span> Qur'an &amp; Hadith</div>
      <div class="gelembung g2" style="--bg-ikon:#D6ECFF"><span>🧩</span> Play-Based Learning</div>
      <div class="gelembung g3" style="--bg-ikon:#D3F9D8"><span>🌍</span> Trilingual Exposure</div>
    </div>
    <div class="wadah">
      <div class="hero-teks">
        <div class="lencana"><i></i> Open Admissions 2027/2028 · Duren Sawit, East Jakarta</div>
        <p class="hero-kecil">PRESCHOOL &amp; KINDERGARTEN</p>
        <h1 id="judul-hero">A Second Home for <span class="sorot">Little Learners</span></h1>
        <p class="lead">At JACOS Preschool &amp; Kindergarten, children learn through play in a warm, safe environment
          where they feel comfortable exploring and trying new things.</p>
        <div class="hero-aksi">
          <a class="tombol tombol-kuning" href="https://jacos.sch.id/kindergarten-admissions" target="_blank"
            rel="noopener">Apply for Preschool &amp; Kindergarten</a>
          <a class="tombol tombol-garis" href="https://wa.me/6282140000477" target="_blank" rel="noopener">Chat with
            Admissions</a>
        </div>
      </div>
    </div>
  </header>

  <!-- FIVE PILLARS (from the brochure) -->
  <section class="pilar">
    <div class="wadah">
      <div class="pilar-grid reveal">
        <div class="pilar-item">
          <div class="pilar-ikon">🕌</div>
          <div>
            <h3>Islamic Integrated Curriculum</h3>
            <p>Based on the Qur'an and Hadith.</p>
          </div>
        </div>
        <div class="pilar-item">
          <div class="pilar-ikon">🧸</div>
          <div>
            <h3>Character Education &amp; Play-Based Learning</h3>
            <p>Developing good habits through meaningful play.</p>
          </div>
        </div>
        <div class="pilar-item">
          <div class="pilar-ikon">🌍</div>
          <div>
            <h3>Trilingual Exposure</h3>
            <p>English, Arabic, and Indonesian.</p>
          </div>
        </div>
        <div class="pilar-item">
          <div class="pilar-ikon">💛</div>
          <div>
            <h3>Social-Emotional Development</h3>
            <p>Nurturing confidence, kindness, and independence.</p>
          </div>
        </div>
        <div class="pilar-item">
          <div class="pilar-ikon">🤝</div>
          <div>
            <h3>Family Program Enrichment</h3>
            <p>Working closely with parents for a consistent upbringing.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FLIP CARDS: Safe · Caring · Playful -->
  <section class="flip-section">
    <div class="wadah">
      <div class="kepala reveal">
        <p class="flip-keterangan">At JACOS Preschool &amp; Kindergarten, children are encouraged to explore, learn, and
          grow at their own pace. Familiar routines and caring teachers help them feel safe and comfortable as they
          settle into school.</p>
      </div>
      <div class="flip-grid reveal">
        <article class="foto-kartu">
          <img
            src="{{ asset('Asset/Preschool/pk-1d54d8c13e.webp') }}"
            alt="Children cutting and crafting at a table with their teacher in a bright JACOS classroom" loading="lazy"
            style="object-position: 50% 50%">
          <button type="button" class="foto-pemicu" aria-expanded="false" aria-controls="panel-safe"
            aria-label="Safe Environment: show details"><span class="foto-ikon" aria-hidden="true">+</span></button>
          <div class="foto-panel" id="panel-safe">
            <h3>Safe Environment</h3>
            <p>A secure and nurturing space where children feel comfortable and protected.</p>
          </div>
        </article>
        <article class="foto-kartu">
          <img
            src="{{ asset('Asset/Preschool/pk-7ec58770e4.webp') }}"
            alt="A JACOS teacher playing with two young children on a seesaw in the playground" loading="lazy"
            style="object-position: 50% 45%">
          <button type="button" class="foto-pemicu" aria-expanded="false" aria-controls="panel-caring"
            aria-label="Caring Attention: show details"><span class="foto-ikon" aria-hidden="true">+</span></button>
          <div class="foto-panel" id="panel-caring">
            <h3>Caring Attention</h3>
            <p>Every child is seen, supported, and cared for with patience and warmth throughout their day.</p>
          </div>
        </article>
        <article class="foto-kartu">
          <img
            src="{{ asset('Asset/Preschool/pk-b1795ab43e.webp') }}"
            alt="Laughing JACOS children jumping and playing together outdoors" loading="lazy"
            style="object-position: 50% 35%">
          <button type="button" class="foto-pemicu" aria-expanded="false" aria-controls="panel-playful"
            aria-label="Playful Learning: show details"><span class="foto-ikon" aria-hidden="true">+</span></button>
          <div class="foto-panel" id="panel-playful">
            <h3>Playful Learning</h3>
            <p>Learning happens naturally through play, exploration, and everyday experiences.</p>
          </div>
        </article>
      </div>
      <div class="flip-titik" aria-hidden="true"><span class="aktif"></span><span></span><span></span></div>
    </div>
  </section>

  <!-- EDUCATIONAL PHILOSOPHY (from the brochure) -->
  <section class="filosofi">
    <div class="wadah keluarga-grid">
      <div>
        <div class="kepala reveal">
          <span class="label">Our Educational Philosophy</span>
          <h2>Our Philosophy for Preschool &amp; Kindergarten</h2>
        </div>
        <p class="reveal">At JACOS Preschool &amp; Kindergarten, we believe that early childhood is a precious stage for
          building <b>faith, character, confidence, and a love for learning</b>.</p>
        <p class="reveal">Our approach is designed to nurture the whole child through a joyful, safe, and meaningful
          environment where children can explore, ask questions, play, and grow. We combine Islamic values with
          developmentally appropriate learning experiences that support children spiritually, socially, emotionally,
          cognitively, and physically.</p>
        <p class="reveal">Through <i>play-based learning</i> and close partnership with families, we help children build
          strong foundations for lifelong learning.</p>
      </div>
      <div class="foto-bingkai utuh zoom reveal"
        style="--bg: url('{{ asset('Asset/Preschool/pk-7044020c0b.webp') }}')">
        <img
          src="{{ asset('Asset/Preschool/pk-7044020c0b.webp') }}"
          alt="JACOS children eagerly raising their hands in class" loading="lazy">
      </div>
    </div>
  </section>

  <!-- PROGRAMMES -->
  <section id="jenjang">
    <div class="wadah">
      <div class="kepala reveal">
        <span class="label">Our Early Years Programme</span>
        <h2>Two Stages, One Journey of Growth</h2>
        <p>Each level is tailored to your child's stage of development, from discovering the world through the senses to
          being ready for Primary School.</p>
      </div>
      <div class="jenjang-grid">
        <article class="jenjang reveal" style="--aksen: var(--kuning); --aksen-teks: var(--navy-gelap)">
          <span class="usia">Ages 2.5 – 4</span>
          <h3>Preschool</h3>
          <p>The golden years for feeling safe, discovering who they are, and exploring the world around them.</p>
          <div class="kelas">
            <div><b>Preschool 1 (P1)</b><small>Ages 2.5 – 3</small><span class="jadwal-kelas">📅 Monday, Wednesday &amp;
                Friday <em>or</em> Tuesday, Thursday &amp; Friday</span></div>
            <div><b>Preschool 2 (P2)</b><small>Ages 3 – 4</small><span class="jadwal-kelas">📅 Monday – Friday</span>
            </div>
          </div>
          <ul class="ceklis">
            <li>Gentle settling-in and routines that help children feel at ease</li>
            <li>Sensory exploration: textures, colours, sounds, and movement</li>
            <li>Daily du'a, short surahs, and good manners at mealtimes</li>
            <li>Fine &amp; gross motor skills through guided play</li>
            <li>First words in three languages</li>
          </ul>
        </article>
        <article class="jenjang reveal" style="--aksen: var(--biru); --aksen-teks: #fff">
          <span class="usia">Ages 4 – 6</span>
          <h3>Kindergarten</h3>
          <p>Building independence, confidence, and readiness for Primary School.</p>
          <div class="kelas">
            <div><b>Kindergarten 1 (K1)</b><small>Ages 4 – 5</small><span class="jadwal-kelas">📅 Monday – Friday</span>
            </div>
            <div><b>Kindergarten 2 (K2)</b><small>Ages 5 – 6</small><span class="jadwal-kelas">📅 Monday – Friday</span>
            </div>
          </div>
          <ul class="ceklis">
            <li>Foundations of Juz 30 memorisation and the Hijaiyah letters</li>
            <li>Joyful pre-literacy &amp; pre-numeracy</li>
            <li>Mini STEAM: experimenting, building, and asking questions</li>
            <li>Confidence to share stories and speak in front of friends</li>
            <li>Transition programme for Primary School readiness</li>
          </ul>
        </article>
      </div>
    </div>
  </section>

  <!-- OUR PROGRAMS (carousel) -->
  <section class="program-kita" id="our-programs">
    <div class="wadah">
      <div class="program-kepala">
        <div class="kepala reveal">
          <h2>Our Programs</h2>
          <p>Designed for children ages 18 months to 5 years, our programs support each stage of development through
            play, exploration, and familiar daily routines.</p>
        </div>
        <div class="karosel-tombol">
          <button type="button" class="karosel-nav" data-arah="-1" aria-label="Previous program"
            aria-controls="karosel-program">←</button>
          <button type="button" class="karosel-nav" data-arah="1" aria-label="Next program"
            aria-controls="karosel-program">→</button>
        </div>
      </div>
    </div>
    <div class="karosel-luar">
      <ul class="karosel reveal" id="karosel-program" tabindex="0" role="region"
        aria-label="Our Programs, scroll sideways to see more">
        <li class="program-kartu">
          <div class="program-foto"><img
              src="{{ asset('Asset/Preschool/pk-1eb1df55ec.webp') }}"
              alt="JACOS children in costumes sitting together at a storytelling event with their teachers"
              loading="lazy" style="object-position: 50% 40%"></div>
          <div class="program-isi">
            <h3>Confident Starters</h3>
            <p>Children practise making choices and doing things for themselves as they prepare for their next stage of
              learning.</p>
          </div>
        </li>
        <li class="program-kartu">
          <div class="program-foto"><img
              src="{{ asset('Asset/Preschool/pk-2bc1d8e5c3.webp') }}"
              alt="A young girl stacking colourful rings at a play table in a JACOS classroom" loading="lazy"
              style="object-position: 45% 50%"></div>
          <div class="program-isi">
            <h3>Creative Moments</h3>
            <p>Children express their ideas through art, music, storytelling, and pretend play.</p>
          </div>
        </li>
        <li class="program-kartu">
          <div class="program-foto"><img
              src="{{ asset('Asset/Preschool/pk-8a753403a0.webp') }}"
              alt="JACOS children enjoying snack time together with their teacher" loading="lazy"
              style="object-position: 40% 60%"></div>
          <div class="program-isi">
            <h3>Daily Care</h3>
            <p>Familiar routines and time to rest help children feel comfortable throughout the day.</p>
          </div>
        </li>
        <li class="program-kartu">
          <div class="program-foto"><img
              src="{{ asset('Asset/Preschool/pk-354d16827c.webp') }}"
              alt="Children taking part in a hands-on activity with their teacher in class" loading="lazy"
              style="object-position: 50% 45%"></div>
          <div class="program-isi">
            <h3>Growing Minds</h3>
            <p>Children build language and social skills as they talk, listen, and solve simple problems together.</p>
          </div>
        </li>
        <li class="program-kartu">
          <div class="program-foto"><img
              src="{{ asset('Asset/Preschool/pk-6172329559.webp') }}"
              alt="A young girl in safety goggles holding up a flask of red liquid during a science experiment"
              loading="lazy" style="object-position: 50% 40%"></div>
          <div class="program-isi">
            <h3>Little Explorers</h3>
            <p>Children follow their curiosity by exploring materials, noticing what changes, and asking questions.</p>
          </div>
        </li>
        <li class="program-kartu">
          <div class="program-foto"><img
              src="{{ asset('Asset/Preschool/pk-bd03cc3315.webp') }}"
              alt="A teacher supporting a toddler on the climbing frame at the JACOS playground" loading="lazy"
              style="object-position: 50% 30%"></div>
          <div class="program-isi">
            <h3>Play &amp; Discover</h3>
            <p>Toddlers explore movement, textures, and sounds through hands-on play.</p>
          </div>
        </li>
      </ul>
    </div>
  </section>

  <!-- SIGNATURE PROGRAMMES -->
  <section id="program">
    <div class="wadah">
      <div class="kepala reveal">
        <span class="label">Signature Programmes</span>
        <h2>Programmes for a Generation of Achievers</h2>
        <p>An Islamic integrated curriculum that blends the values of the Qur'an and Sunnah with age-appropriate STEAM
          learning.</p>
      </div>
      <div class="program-grid">
        <div class="program reveal"><span class="ikon">📖</span>
          <h3>Juz 30 Tahfiz Foundations</h3>
          <p>Memorising short surahs step by step, in a joyful way that matches each child's ability.</p>
        </div>
        <div class="program reveal"><span class="ikon">🤲</span>
          <h3>Adab &amp; Akhlaqul Karimah</h3>
          <p>Good manners in eating, speaking, playing, and worship, built into the daily routine.</p>
        </div>
        <div class="program reveal"><span class="ikon">🧩</span>
          <h3>Montessori-Inspired Play</h3>
          <p>Structured materials that build focus, independence, and practical life skills.</p>
        </div>
        <div class="program reveal"><span class="ikon">🖐️</span>
          <h3>Sensory Discovery</h3>
          <p>Playing with sand, water, colours, and natural materials to stimulate brain and sensory development.</p>
        </div>
        <div class="program reveal"><span class="ikon">🔬</span>
          <h3>Little STEAM Explorer</h3>
          <p>Simple experiments, block building, and nature exploration as the foundation of scientific thinking.</p>
        </div>
        <div class="program reveal"><span class="ikon">🎨</span>
          <h3>Art, Movement &amp; Sport</h3>
          <p>Painting, crafts, Islamic songs, gymnastics, and water play for healthy, creative growth.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- LEARNING MOMENTS (scrolling gallery) -->
  <section class="momen" aria-label="Learning moments at JACOS">
    <div class="pita-foto" id="pita-foto"></div>
  </section>

  <!-- TRILINGUAL -->
  <section class="bahasa" id="bahasa">
    <div class="wadah">
      <div class="kepala reveal">
        <span class="label">Multilingual Edge</span>
        <h2>Three Languages, Introduced Naturally</h2>
        <p>Languages come alive through songs, stories, games, and everyday conversation, supporting each child
          according to their individual stage of language development.</p>
      </div>
      <div class="bahasa-grid">
        <article class="bahasa-kartu kartu-en reveal">
          <div class="bahasa-ilustrasi" aria-hidden="true">
            <svg viewBox="28 0 146 146" role="presentation">
              <defs>
                <linearGradient id="enB1" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0" stop-color="#9EC6E1" />
                  <stop offset="1" stop-color="#0D72B5" />
                </linearGradient>
                <linearGradient id="enB2" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0" stop-color="#FFE27A" />
                  <stop offset="1" stop-color="#FFD225" />
                </linearGradient>
                <linearGradient id="enB3" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0" stop-color="#8F91D6" />
                  <stop offset="1" stop-color="#2F3181" />
                </linearGradient>
                <radialGradient id="enGlobe" cx="0.35" cy="0.3" r="0.8">
                  <stop offset="0" stop-color="#DCEBF6" />
                  <stop offset="0.6" stop-color="#9EC6E1" />
                  <stop offset="1" stop-color="#0D72B5" />
                </radialGradient>
              </defs>
              <ellipse cx="100" cy="138" rx="72" ry="8" fill="#2F3181" fill-opacity="0.08" />
              <!-- buku bawah -->
              <rect x="34" y="106" width="132" height="28" rx="7" fill="url(#enB1)" />
              <rect x="42" y="110" width="116" height="6" rx="3" fill="#fff" fill-opacity="0.85" />
              <text x="100" y="130" text-anchor="middle" font-family="Montserrat, sans-serif" font-weight="800"
                font-size="11" fill="#fff" letter-spacing="2">ABC</text>
              <!-- buku tengah -->
              <rect x="44" y="80" width="112" height="27" rx="7" fill="url(#enB2)" />
              <rect x="52" y="84" width="96" height="5" rx="2.5" fill="#fff" fill-opacity="0.85" />
              <circle cx="64" cy="98" r="4" fill="#fff" fill-opacity="0.7" />
              <!-- buku atas -->
              <rect x="52" y="56" width="98" height="25" rx="7" fill="url(#enB3)" />
              <rect x="60" y="60" width="82" height="5" rx="2.5" fill="#fff" fill-opacity="0.85" />
              <!-- globe -->
              <rect x="113" y="50" width="20" height="7" rx="3" fill="#2F3181" fill-opacity="0.85" />
              <rect x="121" y="40" width="4" height="12" fill="#2F3181" fill-opacity="0.85" />
              <circle cx="123" cy="27" r="20" fill="url(#enGlobe)" />
              <path d="M111 20c6 2 8 7 5 11-2 3 1 7 5 6M128 10c-3 4 0 7 4 7s5 5 2 9" fill="none" stroke="#FFE27A"
                stroke-width="5" stroke-linecap="round" />
              <path d="M101 27a22 22 0 0 0 44 0" fill="none" stroke="#2F3181" stroke-width="2.5" stroke-linecap="round"
                stroke-opacity="0.8" />
              <ellipse cx="116" cy="19" rx="5" ry="3" fill="#fff" fill-opacity="0.6" />
            </svg>
          </div>
          <p class="sapa" lang="en">Good Morning!</p>
          <h3>English</h3>
          <p class="bahasa-teks">Daily expressions, songs, and simple conversations in real-life situations.</p>
        </article>
        <article class="bahasa-kartu kartu-ar reveal">
          <div class="bahasa-ilustrasi" aria-hidden="true">
            <svg viewBox="18 2 168 146" role="presentation">
              <defs>
                <linearGradient id="arCov" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0" stop-color="#FFE27A" />
                  <stop offset="1" stop-color="#F2C230" />
                </linearGradient>
                <linearGradient id="arPg" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0" stop-color="#FFFFFF" />
                  <stop offset="1" stop-color="#FFF8DD" />
                </linearGradient>
                <linearGradient id="arMoon" x1="0" y1="0" x2="1" y2="1">
                  <stop offset="0" stop-color="#FFE68A" />
                  <stop offset="1" stop-color="#FFD225" />
                </linearGradient>
              </defs>
              <ellipse cx="100" cy="138" rx="72" ry="8" fill="#2F3181" fill-opacity="0.08" />
              <!-- penyangga (rehal) -->
              <path d="M58 132 L100 104 L142 132" fill="none" stroke="#2F3181" stroke-width="7" stroke-linecap="round"
                stroke-linejoin="round" />
              <!-- sampul -->
              <path d="M26 112 Q100 96 174 112 L170 60 Q100 44 30 60 Z" fill="url(#arCov)" />
              <!-- halaman kiri & kanan -->
              <path d="M36 104 Q68 96 100 104 L100 52 Q68 44 38 54 Z" fill="url(#arPg)" />
              <path d="M164 104 Q132 96 100 104 L100 52 Q132 44 162 54 Z" fill="url(#arPg)" />
              <path d="M100 52 L100 104" stroke="#E8D9A0" stroke-width="2" />
              <!-- huruf hijaiyah -->
              <text x="69" y="86" text-anchor="middle" font-family="'Geeza Pro','IBM Plex Sans Arabic',Arial,sans-serif"
                font-weight="700" font-size="24" fill="#2F3181">أ ب</text>
              <text x="131" y="86" text-anchor="middle"
                font-family="'Geeza Pro','IBM Plex Sans Arabic',Arial,sans-serif" font-weight="700" font-size="24"
                fill="#0D72B5">ت ث</text>
              <!-- bulan sabit & bintang -->
              <path d="M150 14a16 16 0 1 0 14 24a13 13 0 1 1 -14 -24z" fill="url(#arMoon)" />
              <path d="M174 18l2.2 4.6 5 .7-3.6 3.5.9 5-4.5-2.4-4.5 2.4.9-5-3.6-3.5 5-.7z" fill="#FFD225" />
            </svg>
          </div>
          <p class="sapa arab" lang="ar" dir="rtl">صَبَاحُ الْخَيْرِ</p>
          <h3>Arabic</h3>
          <p class="bahasa-teks">Everyday greetings, simple vocabulary, and daily du’a.</p>
        </article>
        <article class="bahasa-kartu kartu-id reveal">
          <div class="bahasa-ilustrasi" aria-hidden="true">
            <svg viewBox="34 26 156 118" role="presentation">
              <defs>
                <linearGradient id="idCov" x1="0" y1="0" x2="1" y2="1">
                  <stop offset="0" stop-color="#A9ABE6" />
                  <stop offset="1" stop-color="#5B5EC0" />
                </linearGradient>
                <linearGradient id="idPg" x1="0" y1="0" x2="1" y2="0">
                  <stop offset="0" stop-color="#FFFFFF" />
                  <stop offset="1" stop-color="#EEEFFB" />
                </linearGradient>
                <radialGradient id="idSun" cx="0.4" cy="0.35" r="0.7">
                  <stop offset="0" stop-color="#FFF0A8" />
                  <stop offset="1" stop-color="#FFD225" />
                </radialGradient>
              </defs>
              <ellipse cx="96" cy="138" rx="72" ry="8" fill="#2F3181" fill-opacity="0.08" />
              <!-- buku cerita berdiri miring -->
              <g transform="rotate(-8 90 90)">
                <rect x="44" y="40" width="92" height="96" rx="10" fill="#2F3181" />
                <rect x="50" y="38" width="88" height="94" rx="9" fill="url(#idPg)" />
                <rect x="40" y="36" width="90" height="96" rx="10" fill="url(#idCov)" />
                <rect x="40" y="36" width="12" height="96" rx="6" fill="#4A4DA8" />
                <circle cx="92" cy="70" r="15" fill="url(#idSun)" />
                <path d="M60 118 Q80 98 98 112 Q112 100 126 112 L126 122 L60 122 Z" fill="#fff" fill-opacity="0.75" />
                <rect x="62" y="44" width="50" height="6" rx="3" fill="#fff" fill-opacity="0.8" />
              </g>
              <!-- bendera merah putih -->
              <rect x="148" y="34" width="4" height="102" rx="2" fill="#9AA3B5" />
              <circle cx="150" cy="33" r="4" fill="#FFD225" />
              <path d="M152 40 Q166 36 182 42 L182 56 Q166 50 152 54 Z" fill="#EE5A52" />
              <path d="M152 54 Q166 50 182 56 L182 70 Q166 64 152 68 Z" fill="#FFFFFF" stroke="#E6E8EF"
                stroke-width="1" />
            </svg>
          </div>
          <p class="sapa" lang="id">Selamat Pagi!</p>
          <h3>Bahasa Indonesia</h3>
          <p class="bahasa-teks">Daily greetings, storytelling, and expressing feelings and ideas.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- A DAY AT JACOS -->
  <section id="sehari">
    <div class="wadah hari-wrap">
      <div class="kepala reveal">
        <span class="label">A Day at JACOS</span>
        <h2>A Day with Your Little One at JACOS</h2>
        <p>A consistent routine helps children feel safe. Choose a level to see a sample daily schedule.</p>
        <div class="tab-jenjang" role="tablist">
          <button class="aktif" data-jadwal="preschool" role="tab" aria-selected="true">Preschool</button>
          <button data-jadwal="kindergarten" role="tab" aria-selected="false">Kindergarten</button>
        </div>
        <figure class="hari-foto">
          <div class="hari-foto-bingkai"><img id="hari-img"
              src="{{ asset('Asset/Preschool/pk-f94ff0757f.webp') }}"
              alt="Smiling Preschool children and their teachers at a snack table in class" loading="lazy"
              style="object-position: 50% 50%"></div>
        </figure>
      </div>
      <div class="linimasa-wrap reveal">
        <ol class="linimasa" id="linimasa" aria-label="Daily schedule: select an activity to see its photo"></ol>
        <svg class="linimasa-jalur" aria-hidden="true" focusable="false">
          <path id="linimasa-path" d="" />
          <g id="linimasa-titik"></g>
        </svg>
      </div>
    </div>
  </section>

  <!-- WHY JACOS -->
  <section class="mengapa">
    <div class="wadah">
      <div class="kepala reveal">
        <span class="label">Why JACOS</span>
        <h2>Why Choose JACOS Preschool &amp; Kindergarten?</h2>
      </div>
      <div class="mengapa-grid">
        <div class="mengapa-kartu reveal">
          <h3>A Safe Second Home</h3>
          <p>A warm, bully-free environment that cares for every child's emotional wellbeing.</p>
        </div>
        <div class="mengapa-kartu reveal">
          <h3>A Continuous Learning Journey</h3>
          <p>From Preschool to Primary in one school. JACOS Primary is aligning its curriculum with the Cambridge
            framework.</p>
        </div>
        <div class="mengapa-kartu reveal">
          <h3>Safe &amp; Comfortable All Day</h3>
          <p>Fully air-conditioned learning spaces, 24-hour CCTV across the school, and a Health Care Centre staffed by
            nurses.</p>
        </div>
        <div class="mengapa-kartu reveal">
          <h3>Parents as Partners</h3>
          <p>Regular parenting workshops, family enrichment programmes, and open communication between school and home.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- BANNER -->
  <section class="banner-section">
    <div class="wadah">
      <div class="banner reveal">
        <div>
          <h2>Give Your Child the Best Start for a Bright Future</h2>
          <p>Experience learning at JACOS first-hand with a free trial class or a school tour.</p>
        </div>
        <a class="tombol tombol-kuning denyut" href="https://jacos.sch.id/kindergarten-admissions" target="_blank"
          rel="noopener">Apply Now</a>
      </div>
    </div>
  </section>

  <!-- VIDEO SCHOOL TOUR -->
  <section class="video" id="tour">
    <div class="wadah">
      <div class="kepala reveal">
        <span class="label">School Tour</span>
        <h2>Take a Peek Inside JACOS</h2>
        <p>See our campus, activities, and the spirit of the JACOS family in Duren Sawit, East Jakarta.</p>
      </div>
      <div class="video-grid reveal">
        <article class="video-kartu">
          <div class="pemutar"><iframe src="https://www.youtube.com/embed/xgvuN6-6Cv4?rel=0&amp;playsinline=1"
              title="Dr. Aisah Salsabila, BA (Hons), M.Sc." loading="lazy"
              allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div>
          <div class="video-info">
            <h3 class="judul-video">Dr. Aisah Salsabila, BA (Hons), M.Sc.</h3>
            <a class="link-yt" href="https://www.youtube.com/watch?v=xgvuN6-6Cv4" target="_blank" rel="noopener">Watch
              on YouTube ↗</a>
          </div>
        </article>
        <article class="video-kartu">
          <div class="pemutar"><iframe src="https://www.youtube.com/embed/sJkP8VOj70U?rel=0&amp;playsinline=1"
              title="MARS JACOS — Growing Together, Learning with Joy!" loading="lazy"
              allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div>
          <div class="video-info">
            <h3 class="judul-video">MARS JACOS — Growing Together, Learning with Joy!</h3>
            <a class="link-yt" href="https://www.youtube.com/watch?v=sJkP8VOj70U" target="_blank" rel="noopener">Watch
              on YouTube ↗</a>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- ADMISSIONS JOURNEY -->
  <section id="pendaftaran" style="padding-top: 0">
    <div class="wadah">
      <div class="kepala reveal">
        <span class="label">Admissions Process</span>
        <h2>Your Journey to JACOS</h2>
        <p>Five simple steps to join the JACOS family.</p>
      </div>
      <div class="alur">
        <svg class="alur-jalur" aria-hidden="true" focusable="false">
          <path id="alur-path" d="" />
        </svg>
        <div class="langkah reveal">
          <div class="bulat">1</div>
          <h3>Contact Admissions</h3>
          <p>Talk to us on WhatsApp or visit the school.</p>
        </div>
        <div class="langkah reveal">
          <div class="bulat">2</div>
          <h3>Trial Class / Tour</h3>
          <p>Your child tries a class while you tour the campus.</p>
        </div>
        <div class="langkah reveal">
          <div class="bulat">3</div>
          <h3>Complete the Form</h3>
          <p>Submit the registration details and supporting documents.</p>
        </div>
        <div class="langkah reveal">
          <div class="bulat">4</div>
          <h3>Readiness Observation</h3>
          <p>A relaxed observation to understand your child's needs.</p>
        </div>
        <div class="langkah reveal">
          <div class="bulat">5</div>
          <h3>Welcome Aboard!</h3>
          <p>Receive confirmation and complete re-registration.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- TESTIMONIALS -->
  <section class="testi">
    <div class="wadah">
      <div class="kepala reveal">
        <span class="label">Parent Stories</span>
        <h2>What JACOS Families Say</h2>
      </div>
      <div class="testi-isi">
        <div class="testi-video reveal">
          <div class="pemutar"><iframe
              src="https://www.youtube.com/embed/5IK_Dov5Z90?start=2&amp;rel=0&amp;playsinline=1"
              title="When Parents &amp; School Grow Together, Children Thrive | JACOS" loading="lazy"
              allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div>
          <p class="testi-video-judul">When Parents &amp; School Grow Together, Children Thrive</p>
        </div>
        <div class="testi-grid">
          <div class="testi-kartu reveal">
            <p>At first my child found it hard to say goodbye. Now they can't wait to go to school to see their teachers
              and friends.</p>
            <div class="ortu"><span class="avatar">A</span>
              <div><b>Mother of A.</b><small>Parent of a P2 student</small></div>
            </div>
          </div>
          <div class="testi-kartu reveal">
            <p>At home they now pray before eating and tidy up their toys on their own. Their manners have really grown.
            </p>
            <div class="ortu"><span class="avatar">R</span>
              <div><b>Father of R.</b><small>Parent of a K1 student</small></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FACILITIES -->
  <section style="background: var(--latar)">
    <div class="wadah">
      <div class="kepala reveal">
        <span class="label">Facilities</span>
        <h2>Spaces to Learn, Create &amp; Explore</h2>
        <p>Every space at JACOS is designed with intention to inspire learning, nurture wellbeing, and give every child
          the environment they truly deserve.</p>
      </div>
      <div class="filter" id="filter">
        <button class="aktif" data-f="semua">All</button>
        <button data-f="belajar">Learning</button>
        <button data-f="membaca">Reading</button>
        <button data-f="aktivitas">Activities</button>
        <button data-f="outdoor">Outdoor</button>
        <button data-f="keamanan">Safety</button>
      </div>
      <div class="ruang-grid" id="ruang-grid"></div>
    </div>
  </section>

  <!-- FAQ -->
  <section id="faq" style="background: var(--latar-2)">
    <div class="wadah faq-wrap">
      <div class="kepala reveal">
        <span class="label">FAQ</span>
        <h2>Frequently Asked Questions</h2>
        <p>Can't find your answer? <a href="https://wa.me/6282140000477" target="_blank" rel="noopener">Chat with
            Admissions</a></p>
      </div>
      <div class="faq reveal">
        <details>
          <summary>What is the minimum age to join Preschool?</summary>
          <p>Preschool welcomes children from 2.5 years old (P1). Placement in P1, P2, K1, or K2 depends on your child's
            age and the readiness observation.</p>
        </details>
        <details>
          <summary>Does my child need to read the Qur'an or speak English already?</summary>
          <p>Not at all. Everything is introduced step by step according to age. What matters most is that your child
            comes with curiosity, and we will guide them along the way.</p>
        </details>
        <details>
          <summary>What if my child still finds it hard to separate from me?</summary>
          <p>We offer a gradual settling-in period. Teachers work closely with parents so your child feels safe and
            comfortable during the first weeks.</p>
        </details>
        <details>
          <summary>What is observed during the readiness observation?</summary>
          <p>The observation is relaxed and play-based, covering independence, communication, and social interaction. It
            is not a test, but our way of understanding your child's needs.</p>
        </details>
        <details>
          <summary>What is the teacher-to-student ratio?</summary>
          <p>Please contact our admissions team for the latest information on teacher ratios, class sizes, and tuition
            fees.</p>
        </details>
      </div>
    </div>
  </section>

  <!-- ARTICLES (published articles from jacos.sch.id/news) -->
  <section class="artikel" id="articles">
    <div class="wadah">
      <div class="kepala reveal">
        <h2>Articles</h2>
      </div>
      <div class="artikel-grid">
        <article class="artikel-kartu reveal">
          <div class="artikel-foto"><img
              src="https://jacos.sch.id/storage/news/nN5FBkBZzAbPzTxqmshCh8eta09ypRH62MHFtxri.png" alt=""
              loading="lazy"></div>
          <div class="artikel-isi">
            <h3 lang="en">Looking for an Islamic School in Jakarta? Here's What International Families Should Know</h3>
            <p lang="en">Finding the right school in a new city is an important decision for every family.</p>
            <a class="artikel-baca"
              href="https://jacos.sch.id/news/looking-for-an-islamic-school-in-jakarta-heres-what-international-families-should-know"
              target="_blank" rel="noopener">Read More<span class="sr-only">: Looking for an Islamic School in
                Jakarta?</span></a>
          </div>
        </article>
        <article class="artikel-kartu reveal">
          <div class="artikel-foto"><img
              src="https://jacos.sch.id/storage/news/QyunwRjCU7ndoZoJnEhMtqmTC7VwfgoMDb8HLybq.webp" alt=""
              loading="lazy"></div>
          <div class="artikel-isi">
            <h3 lang="en">English, Arabic and Indonesian Understanding a Trilingual School Day</h3>
            <p lang="en">Your child explains a discovery in English, recognises an Arabic expression, then shares a
              story with family in Indonesian.</p>
            <a class="artikel-baca"
              href="https://jacos.sch.id/news/english-arabic-and-indonesian-understanding-a-trilingual-school-day"
              target="_blank" rel="noopener">Read More<span class="sr-only">: Understanding a Trilingual School
                Day</span></a>
          </div>
        </article>
        <article class="artikel-kartu reveal">
          <div class="artikel-foto"><img
              src="https://jacos.sch.id/storage/news/a6ba15P8XEx8zU79ARoZVEbccFFJUo33QTrU8d9u.webp" alt=""
              loading="lazy"></div>
          <div class="artikel-isi">
            <h3 lang="en">Moving to Jakarta with Kids? How to Help Your Child Feel at Home in a New School</h3>
            <p lang="en">Moving to a new country can be an exciting adventure for the whole family. But for children,
              starting over in a new school can feel overwhelming.</p>
            <a class="artikel-baca"
              href="https://jacos.sch.id/news/moving-to-jakarta-with-kids-how-to-help-your-child-feel-at-home-in-a-new-school"
              target="_blank" rel="noopener">Read More<span class="sr-only">: How to Help Your Child Feel at Home in a
                New School</span></a>
          </div>
        </article>
        <article class="artikel-kartu reveal">
          <div class="artikel-foto"><img
              src="https://jacos.sch.id/storage/news/Olhe8ByMk3Oimi9nHCGHgcu05kcPxFNKPYs8bfV9.webp" alt=""
              loading="lazy"></div>
          <div class="artikel-isi">
            <h3 lang="id">Cari TK Islam di Duren Sawit? Ini 7 Hal yang Perlu Mommy &amp; Daddy Perhatikan</h3>
            <p lang="id">Memilih TK untuk si kecil sering kali membuat Mommy &amp; Daddy punya banyak pertanyaan.</p>
            <a class="artikel-baca"
              href="https://jacos.sch.id/news/cari-tk-islam-di-duren-sawit-ini-7-hal-yang-perlu-mommy-daddy-perhatikan"
              target="_blank" rel="noopener">Read More<span class="sr-only">: Cari TK Islam di Duren Sawit?</span></a>
          </div>
        </article>
        <a class="artikel-lagi" href="https://jacos.sch.id/news" target="_blank" rel="noopener"
          aria-label="View all articles"><span class="artikel-lagi-panah" aria-hidden="true">→</span><span
            class="artikel-lagi-teks">More articles</span></a>
      </div>
    </div>
  </section>

  <footer id="kontak" class="bg-jacos-blue text-white pt-20 pb-12 border-t-4 border-jacos-gold">
    <div class="max-w-[1360px] mx-auto px-6 sm:px-10 lg:px-16">

      <!-- Top CTA Strip Inside Footer -->
      <div
        class="rounded-3xl bg-jacos-indigo p-8 sm:p-10 mb-16 shadow-xl flex flex-col lg:flex-row items-center justify-between gap-6 border border-jacos-indigoLight3">
        <div>
          <span
            class="px-3 py-1 rounded-full bg-jacos-gold text-jacos-indigo font-heading font-extrabold text-xs uppercase tracking-wider">
            Admissions 2027/2028
          </span>
          <h3 class="font-heading font-extrabold text-2xl sm:text-3xl mt-3">
            Ready to Experience JACOS Firsthand?
          </h3>
          <p class="text-white/90 text-sm sm:text-base mt-1">
            Schedule a Private School Tour or Free Trial Class for Preschool, Kindergarten, or Primary School.
          </p>
        </div>
        <div class="flex flex-wrap gap-4 shrink-0">
          <a href="https://wa.me/6282140000477" target="_blank" rel="noopener noreferrer"
            class="px-6 py-3.5 rounded-xl bg-jacos-gold hover:bg-jacos-goldLight1 text-jacos-indigo font-heading font-extrabold text-sm uppercase tracking-wider shadow-lg transition-all flex items-center gap-2">
            <i class="ph-fill ph-whatsapp-logo text-xl"></i>
            <span>WhatsApp Admissions</span>
          </a>
          <a href="https://jacos.sch.id/#welcome-jacos"
            class="px-6 py-3.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-heading font-bold text-sm uppercase tracking-wider transition-all">
            Explore Programs
          </a>
        </div>
      </div>

      <!-- 7.2 Main Footer Columns -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12 pb-14 border-b border-white/15">

        <!-- Column 1: Reversed White Logo & Mission (4 cols) -->
        <div class="lg:col-span-4 space-y-5">
          <a href="https://jacos.sch.id/#home" class="logo-safe-zone inline-flex items-center gap-3.5">
            <img loading="lazy" decoding="async" src="https://jacos.sch.id/Asset/LOGO-JACOS.png" alt="Logo JACOS"
              class="w-16 h-16 object-contain transition-transform duration-300 group-hover:scale-105">
            <div
              class="flex flex-col justify-center leading-[1.12] font-heading font-extrabold text-white text-sm tracking-wide">
              <span>JAKARTA</span>
              <span>COSMOPOLITE</span>
              <span>ISLAMIC SCHOOL</span>
            </div>
          </a>

          <p class="text-white/80 text-sm leading-relaxed">
            <strong>World Class Islamic School</strong> — Nurturing Faith, Building Character, and Inspiring Joyful
            Learning. Progressive • Islamic • International • Academic • Clean.
          </p>

          <div class="flex items-center gap-3 pt-1">
            <a href="https://jacos.sch.id" target="_blank" rel="noopener noreferrer"
              class="w-10 h-10 rounded-xl bg-white/10 hover:bg-jacos-gold hover:text-jacos-indigo flex items-center justify-center transition-colors"
              title="Official Website jacos.sch.id">
              <i class="ph-bold ph-globe text-lg"></i>
            </a>
            <a href="https://instagram.com/jacos.school" target="_blank" rel="noopener noreferrer"
              class="w-10 h-10 rounded-xl bg-white/10 hover:bg-jacos-gold hover:text-jacos-indigo flex items-center justify-center transition-colors"
              title="Instagram @jacos.school">
              <i class="ph-bold ph-instagram-logo text-lg"></i>
            </a>
            <a href="https://www.youtube.com/@jacos_id" target="_blank" rel="noopener noreferrer"
              class="w-10 h-10 rounded-xl bg-white/10 hover:bg-jacos-gold hover:text-jacos-indigo flex items-center justify-center transition-colors"
              title="YouTube JACOS">
              <i class="ph-bold ph-youtube-logo text-lg"></i>
            </a>
            <a href="https://www.tiktok.com/@jacos_id" target="_blank" rel="noopener noreferrer"
              class="w-10 h-10 rounded-xl bg-white/10 hover:bg-jacos-gold hover:text-jacos-indigo flex items-center justify-center transition-colors"
              title="TikTok @jacos_id">
              <i class="ph-bold ph-tiktok-logo text-lg"></i>
            </a>
          </div>
        </div>

        <!-- Column 2: Homepage Sections Directory (2 cols) -->
        <div class="lg:col-span-2 space-y-3">
          <h4 class="font-heading font-bold text-xs uppercase tracking-[0.2em] text-jacos-gold">Homepage</h4>
          <ul class="space-y-2.5 text-sm text-white/80">
            <li><a href="https://jacos.sch.id/#home" class="hover:text-jacos-gold transition-colors">Home Showcase</a>
            </li>
            <li><a href="https://jacos.sch.id/#welcome-jacos" class="hover:text-jacos-gold transition-colors">Welcome to
                JACOS</a></li>
            <li><a href="https://jacos.sch.id/#outstanding-programs" class="hover:text-jacos-gold transition-colors">5
                Core Programs</a></li>
            <li><a href="https://jacos.sch.id/#visionaries" class="hover:text-jacos-gold transition-colors">Our
                Visionaries</a></li>
            <li><a href="https://jacos.sch.id/#celebrating-individuality"
                class="hover:text-jacos-gold transition-colors">Individuality</a></li>
          </ul>
        </div>

        <!-- Column 3: Academic Levels (3 cols) -->
        <div class="lg:col-span-3 space-y-3">
          <h4 class="font-heading font-bold text-xs uppercase tracking-[0.2em] text-jacos-gold">Educational Stages</h4>
          <ul class="space-y-2.5 text-sm text-white/80">
            <li>
              <a href="https://jacos.sch.id/#welcome-jacos" class="hover:text-jacos-gold transition-colors">
                Preschool P1 &amp; P2 (2.5 – 4 Years)
              </a>
            </li>
            <li>
              <a href="https://jacos.sch.id/#welcome-jacos" class="hover:text-jacos-gold transition-colors">
                Kindergarten K1 &amp; K2 (4 – 6 Years)
              </a>
            </li>
            <li>
              <a href="https://jacos.sch.id/#welcome-jacos" class="hover:text-jacos-gold transition-colors">
                Primary School (Grades 1 – 6)
              </a>
            </li>
            <li>
              <a href="https://jacos.sch.id/#outstanding-programs" class="hover:text-jacos-gold transition-colors">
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
              <span><strong class="block font-semibold text-white">Preschool &amp; Kindergarten</strong>Jl. Swadaya Raya No.2, RT.8/RW.1, Duren Sawit, Kec. Duren Sawit, Kota Jakarta Timur, Daerah Khusus
                Ibukota Jakarta 13440</span>
            </li>
            <li class="flex items-start gap-3">
              <i class="ph-fill ph-map-pin text-jacos-gold text-lg shrink-0 mt-0.5"></i>
              <span><strong class="block font-semibold text-white">Primary School</strong>Jl. Swadaya Raya No.17, RT.8/RW.1, Duren Sawit, Kec. Duren Sawit, Kota Jakarta Timur, Daerah Khusus
                Ibukota Jakarta 13440</span>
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
        <div class="flex items-center gap-2"
          title="JACOS 2026 Brand Guideline Color Proportions: 60% Blue, 25% White, 10% Indigo, 5% Gold">
          <span>JACOS 2026 Identity System:</span>
          <span class="w-8 h-2.5 rounded-full bg-jacos-blue inline-block"></span>
          <span class="w-5 h-2.5 rounded-full bg-white inline-block"></span>
          <span class="w-3 h-2.5 rounded-full bg-jacos-indigoLight1 border border-white/30 inline-block"></span>
          <span class="w-2 h-2.5 rounded-full bg-jacos-gold inline-block"></span>
        </div>
      </div>

    </div>
  </footer>


  <script>
    // 1. Hero headline animation: each word rises in turn
    (function () {
      const h1 = document.getElementById('judul-hero');
      window.JUDUL_HERO_EN = h1.innerHTML;
      let jeda = 0;
      const bungkus = (node) => {
        const frag = document.createDocumentFragment();
        node.textContent.split(/(\s+)/).forEach((bagian) => {
          if (!bagian) return;
          if (/^\s+$/.test(bagian)) { frag.appendChild(document.createTextNode(' ')); return; }
          const s = document.createElement('span');
          s.className = 'kata';
          s.textContent = bagian;
          s.style.animationDelay = (0.15 + jeda * 0.08) + 's';
          jeda++;
          frag.appendChild(s);
        });
        return frag;
      };
      [...h1.childNodes].forEach((n) => {
        if (n.nodeType === 3) h1.replaceChild(bungkus(n), n);
        else if (n.classList && n.classList.contains('warna-warni')) {
          const teks = n.textContent;
          n.textContent = '';
          for (const ch of teks) {
            const s = document.createElement('span');
            s.className = 'kata';
            s.textContent = ch === ' ' ? ' ' : ch;
            s.style.animationDelay = (0.15 + jeda * 0.05) + 's';
            jeda++;
            n.appendChild(s);
          }
        }
        else if (n.classList && n.classList.contains('sorot')) {
          const isi = bungkus(n);
          n.textContent = '';
          n.appendChild(isi);
        }
      });
    })();

    // 2. Navbar (from jacos.sch.id): transparent at top -> solid white on scroll, mobile drawer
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

    // Language switcher (EN / ID / AR) — translates the navbar
    const JACOS_FLAGS = {
      en: `<svg class="w-5 h-3.5 rounded-[3px] shadow-sm shrink-0" viewBox="0 0 60 30"><clipPath id="s-nav"><path d="M0,0 v30 h60 v-30 z"/></clipPath><g clip-path="url(#s-nav)"><path d="M0,0 v30 h60 v-30 z" fill="#012169"/><path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6"/><path d="M0,0 L60,30 M60,0 L0,30" stroke="#C8102E" stroke-width="4"/><path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10"/><path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6"/></g></svg>`,
      id: `<svg class="w-5 h-3.5 rounded-[3px] shadow-sm border border-slate-200 shrink-0" viewBox="0 0 3 2"><rect width="3" height="1" fill="#E70011"/><rect y="1" width="3" height="1" fill="#FFFFFF"/></svg>`,
      ar: `<svg class="w-5 h-3.5 rounded-[3px] shadow-sm shrink-0" viewBox="0 0 30 20"><rect width="30" height="20" fill="#006C35"/><rect x="6" y="6" width="18" height="4" rx="1" fill="#FFFFFF" opacity="0.9"/><rect x="8" y="12" width="14" height="1.8" rx="0.9" fill="#FFFFFF"/></svg>`
    };
    const JACOS_I18N_KEYS = {
    "nav.home": {
        "en": "Home",
        "id": "Beranda",
        "ar": "الرئيسية"
    },
    "nav.programs": {
        "en": "Programs",
        "id": "Program",
        "ar": "البرامج"
    },
    "nav.preschool_title": {
        "en": "1. Preschool & Kindergarten",
        "id": "1. Prasekolah & TK",
        "ar": "1. التمهيدي ورياض الأطفال"
    },
    "nav.preschool_sub": {
        "en": "Ages 2.5 – 6 Years (P1–P2 & K1–K2)",
        "id": "Usia 2.5 – 6 Tahun (P1–P2 & K1–K2)",
        "ar": "الأعمار 2.5 – 6 سنوات (P1–P2 و K1–K2)"
    },
    "nav.primary_title": {
        "en": "2. Primary School",
        "id": "2. Sekolah Dasar (SD)",
        "ar": "2. المرحلة الابتدائية"
    },
    "nav.primary_sub": {
        "en": "Ages 6 – 12 Years (Grades 1 – 6)",
        "id": "Usia 6 – 12 Tahun (Kelas 1 – 6 SD)",
        "ar": "الأعمار 6 – 12 سنة (الصفوف 1 – 6)"
    },
    "nav.news": {
        "en": "News",
        "id": "Berita",
        "ar": "الأخبار"
    },
    "nav.career": {
        "en": "Career",
        "id": "Karier",
        "ar": "الوظائف"
    },
    "nav.admission": {
        "en": "Admission",
        "id": "Pendaftaran",
        "ar": "القبول والتسجيل"
    },
    "nav.merchandise": {
        "en": "Merchandise",
        "id": "Merchandise",
        "ar": "المتجر الرسمي"
    },
    "nav.open-house": {
        "en": "Open House",
        "id": "Open House",
        "ar": "اليوم المفتوح"
    },
    "nav.open_house": {
        "en": "Open House",
        "id": "Open House",
        "ar": "اليوم المفتوح"
    },
    "nav.activity": {
        "en": "Activity",
        "id": "Kegiatan",
        "ar": "الفعاليات"
    },
    "nav.open_house_item": {
        "en": "1. Open House Registration",
        "id": "1. Registrasi Open House",
        "ar": "1. التسجيل في اليوم المفتوح"
    },
    "nav.open_house_sub": {
        "en": "Campus Tour, Talkshow & E-Ticket",
        "id": "Tur Kampus, Talkshow & E-Ticket",
        "ar": "جولة بالحرم المدرسي، ندوة حوارية وتذكرة إلكترونية"
    },
    "nav.screening_title": {
        "en": "2. Student Screening (Observation)",
        "id": "2. Screening Siswa (Observasi)",
        "ar": "2. ملاحظة وتقييم الطلاب"
    },
    "nav.screening_sub": {
        "en": "Learning Readiness Observation 2027/2028",
        "id": "Observasi Kesiapan Belajar 2027/2028",
        "ar": "ملاحظة الاستعداد للتعلم 2027/2028"
    },
    "nav.contact": {
        "en": "Connect",
        "id": "Connect",
        "ar": "تواصل"
    }
};
    // Translations for the brochure content (EN source text -> ID / AR); navbar uses JACOS_I18N_KEYS
    const JACOS_PAGE_DICT = {
 "Qur'an & Hadith": {
  "id": "Al-Qur'an & Hadis",
  "ar": "القرآن والحديث"
 },
 "Play-Based Learning": {
  "id": "Belajar Sambil Bermain",
  "ar": "التعلّم باللعب"
 },
 "Trilingual Exposure": {
  "id": "Pengenalan Tiga Bahasa",
  "ar": "التعرّف على ثلاث لغات"
 },
 "Open Admissions 2027/2028 · Duren Sawit, East Jakarta": {
  "id": "Pendaftaran Dibuka 2027/2028 · Duren Sawit, Jakarta Timur",
  "ar": "القبول مفتوح 2027/2028 · دورين ساويت، جاكرتا الشرقية"
 },
 "PRESCHOOL & KINDERGARTEN": {
  "id": "PRASEKOLAH & TK",
  "ar": "التمهيدي ورياض الأطفال"
 },
 "At JACOS Preschool & Kindergarten, children learn through play in a warm, safe environment where they feel comfortable exploring and trying new things.": {
  "id": "Di Prasekolah & TK JACOS, anak-anak belajar sambil bermain dalam lingkungan yang hangat dan aman, tempat mereka merasa nyaman untuk bereksplorasi dan mencoba hal-hal baru.",
  "ar": "في مرحلة التمهيدي ورياض الأطفال بمدرسة جاكوس، يتعلّم الأطفال من خلال اللعب في بيئة دافئة وآمنة يشعرون فيها بالراحة لاستكشاف الأشياء الجديدة وتجربتها."
 },
 "Apply for Preschool & Kindergarten": {
  "id": "Daftar Prasekolah & TK",
  "ar": "سجّل في التمهيدي ورياض الأطفال"
 },
 "Chat with Admissions": {
  "id": "Chat dengan Tim Admisi",
  "ar": "تواصل مع قسم القبول"
 },
 "Islamic Integrated Curriculum": {
  "id": "Kurikulum Islam Terpadu",
  "ar": "منهج إسلامي متكامل"
 },
 "Based on the Qur'an and Hadith.": {
  "id": "Berlandaskan Al-Qur'an dan Hadis.",
  "ar": "قائم على القرآن الكريم والحديث الشريف."
 },
 "Character Education & Play-Based Learning": {
  "id": "Pendidikan Karakter & Belajar Sambil Bermain",
  "ar": "التربية الخُلقية والتعلّم باللعب"
 },
 "Developing good habits through meaningful play.": {
  "id": "Menumbuhkan kebiasaan baik melalui permainan yang bermakna.",
  "ar": "تنمية العادات الحسنة من خلال اللعب الهادف."
 },
 "English, Arabic, and Indonesian.": {
  "id": "Bahasa Inggris, Arab, dan Indonesia.",
  "ar": "الإنجليزية والعربية والإندونيسية."
 },
 "Social-Emotional Development": {
  "id": "Perkembangan Sosial-Emosional",
  "ar": "النمو الاجتماعي والعاطفي"
 },
 "Nurturing confidence, kindness, and independence.": {
  "id": "Menumbuhkan rasa percaya diri, kebaikan hati, dan kemandirian.",
  "ar": "تنمية الثقة بالنفس واللطف والاستقلالية."
 },
 "Family Program Enrichment": {
  "id": "Pengayaan Program Keluarga",
  "ar": "إثراء البرامج الأسرية"
 },
 "Working closely with parents for a consistent upbringing.": {
  "id": "Bekerja sama erat dengan orang tua demi pengasuhan yang selaras.",
  "ar": "تعاون وثيق مع أولياء الأمور من أجل تربية متّسقة."
 },
 "At JACOS Preschool & Kindergarten, children are encouraged to explore, learn, and grow at their own pace. Familiar routines and caring teachers help them feel safe and comfortable as they settle into school.": {
  "id": "Di Prasekolah & TK JACOS, anak-anak didorong untuk bereksplorasi, belajar, dan tumbuh sesuai ritme mereka sendiri. Rutinitas yang familiar dan guru yang penuh perhatian membantu mereka merasa aman dan nyaman saat beradaptasi di sekolah.",
  "ar": "في مرحلة التمهيدي ورياض الأطفال بمدرسة جاكوس، نشجّع الأطفال على الاستكشاف والتعلّم والنمو وفق إيقاعهم الخاص. وتساعدهم الروتينات المألوفة والمعلّمون المهتمّون على الشعور بالأمان والراحة أثناء تأقلمهم مع المدرسة."
 },
 "Safe Environment": {
  "id": "Lingkungan yang Aman",
  "ar": "بيئة آمنة"
 },
 "A secure and nurturing space where children feel comfortable and protected.": {
  "id": "Ruang yang aman dan mengayomi, tempat anak merasa nyaman dan terlindungi.",
  "ar": "مساحة آمنة وراعية يشعر فيها الأطفال بالراحة والحماية."
 },
 "Caring Attention": {
  "id": "Perhatian Penuh Kasih",
  "ar": "رعاية واهتمام"
 },
 "Every child is seen, supported, and cared for with patience and warmth throughout their day.": {
  "id": "Setiap anak diperhatikan, didukung, dan dirawat dengan sabar dan hangat sepanjang hari.",
  "ar": "كل طفل يحظى بالاهتمام والدعم والرعاية بصبر ودفء طوال يومه."
 },
 "Playful Learning": {
  "id": "Belajar dengan Gembira",
  "ar": "تعلّم ممتع"
 },
 "Learning happens naturally through play, exploration, and everyday experiences.": {
  "id": "Belajar terjadi secara alami melalui bermain, bereksplorasi, dan pengalaman sehari-hari.",
  "ar": "يحدث التعلّم بشكل طبيعي من خلال اللعب والاستكشاف والتجارب اليومية."
 },
 "Our Educational Philosophy": {
  "id": "Filosofi Pendidikan Kami",
  "ar": "فلسفتنا التربوية"
 },
 "Our Philosophy for Preschool & Kindergarten": {
  "id": "Filosofi Kami untuk Prasekolah & TK",
  "ar": "فلسفتنا في التمهيدي ورياض الأطفال"
 },
 "At JACOS Preschool & Kindergarten, we believe that early childhood is a precious stage for building": {
  "id": "Di Prasekolah & TK JACOS, kami meyakini bahwa masa anak usia dini adalah tahap berharga untuk membangun",
  "ar": "في مرحلة التمهيدي ورياض الأطفال بمدرسة جاكوس، نؤمن بأن الطفولة المبكرة مرحلة ثمينة لبناء"
 },
 "faith, character, confidence, and a love for learning": {
  "id": "iman, karakter, rasa percaya diri, dan kecintaan pada belajar",
  "ar": "الإيمان والأخلاق والثقة بالنفس وحبّ التعلّم"
 },
 "Our approach is designed to nurture the whole child through a joyful, safe, and meaningful environment where children can explore, ask questions, play, and grow. We combine Islamic values with developmentally appropriate learning experiences that support children spiritually, socially, emotionally, cognitively, and physically.": {
  "id": "Pendekatan kami dirancang untuk mengembangkan seluruh aspek diri anak melalui lingkungan yang menyenangkan, aman, dan bermakna, tempat anak dapat bereksplorasi, bertanya, bermain, dan bertumbuh. Kami memadukan nilai-nilai Islam dengan pengalaman belajar yang sesuai tahap perkembangan untuk mendukung anak secara spiritual, sosial, emosional, kognitif, dan fisik.",
  "ar": "صُمّم نهجنا لرعاية الطفل بشكل متكامل في بيئة مبهجة وآمنة وهادفة، يستطيع فيها الأطفال الاستكشاف وطرح الأسئلة واللعب والنمو. ونجمع بين القيم الإسلامية وخبرات التعلّم المناسبة لمراحل النمو بما يدعم الأطفال روحيًا واجتماعيًا وعاطفيًا ومعرفيًا وجسديًا."
 },
 "Through": {
  "id": "Melalui",
  "ar": "ومن خلال"
 },
 "play-based learning": {
  "id": "belajar sambil bermain",
  "ar": "التعلّم باللعب"
 },
 "and close partnership with families, we help children build strong foundations for lifelong learning.": {
  "id": "dan kemitraan erat dengan keluarga, kami membantu anak membangun fondasi yang kuat untuk belajar sepanjang hayat.",
  "ar": "والشراكة الوثيقة مع الأسر، نساعد الأطفال على بناء أسس متينة للتعلّم مدى الحياة."
 },
 "Our Early Years Programme": {
  "id": "Program Usia Dini Kami",
  "ar": "برنامج الطفولة المبكرة"
 },
 "Two Stages, One Journey of Growth": {
  "id": "Dua Jenjang, Satu Perjalanan Tumbuh",
  "ar": "مرحلتان ورحلة نموّ واحدة"
 },
 "Each level is tailored to your child's stage of development, from discovering the world through the senses to being ready for Primary School.": {
  "id": "Setiap jenjang disesuaikan dengan tahap perkembangan anak, mulai dari mengenal dunia lewat panca indra hingga siap masuk Sekolah Dasar.",
  "ar": "كل مرحلة مصمّمة وفق مرحلة نموّ طفلك، من اكتشاف العالم عبر الحواس إلى الاستعداد للمرحلة الابتدائية."
 },
 "Ages 2.5 – 4": {
  "id": "Usia 2,5 – 4",
  "ar": "الأعمار 2.5 – 4"
 },
 "Preschool": {
  "id": "Prasekolah",
  "ar": "التمهيدي"
 },
 "The golden years for feeling safe, discovering who they are, and exploring the world around them.": {
  "id": "Masa emas untuk merasa aman, mengenal diri, dan menjelajahi dunia di sekitarnya.",
  "ar": "السنوات الذهبية للشعور بالأمان واكتشاف الذات واستكشاف العالم من حولهم."
 },
 "Preschool 1 (P1)": {
  "id": "Prasekolah 1 (P1)",
  "ar": "التمهيدي 1 (P1)"
 },
 "Ages 2.5 – 3": {
  "id": "Usia 2,5 – 3",
  "ar": "الأعمار 2.5 – 3"
 },
 "📅 Monday, Wednesday & Friday": {
  "id": "📅 Senin, Rabu & Jumat",
  "ar": "📅 الاثنين والأربعاء والجمعة"
 },
 "or": {
  "id": "atau",
  "ar": "أو"
 },
 "Tuesday, Thursday & Friday": {
  "id": "Selasa, Kamis & Jumat",
  "ar": "الثلاثاء والخميس والجمعة"
 },
 "Preschool 2 (P2)": {
  "id": "Prasekolah 2 (P2)",
  "ar": "التمهيدي 2 (P2)"
 },
 "Ages 3 – 4": {
  "id": "Usia 3 – 4",
  "ar": "الأعمار 3 – 4"
 },
 "📅 Monday – Friday": {
  "id": "📅 Senin – Jumat",
  "ar": "📅 من الاثنين إلى الجمعة"
 },
 "Gentle settling-in and routines that help children feel at ease": {
  "id": "Adaptasi yang lembut dan rutinitas yang membuat anak merasa tenang",
  "ar": "تأقلم لطيف وروتين يساعد الأطفال على الشعور بالطمأنينة"
 },
 "Sensory exploration: textures, colours, sounds, and movement": {
  "id": "Eksplorasi sensorik: tekstur, warna, suara, dan gerak",
  "ar": "استكشاف حسّي: الملمس والألوان والأصوات والحركة"
 },
 "Daily du'a, short surahs, and good manners at mealtimes": {
  "id": "Doa harian, surat pendek, dan adab saat makan",
  "ar": "الأدعية اليومية والسور القصيرة وآداب الطعام"
 },
 "Fine & gross motor skills through guided play": {
  "id": "Motorik halus & kasar melalui permainan terarah",
  "ar": "المهارات الحركية الدقيقة والكبرى من خلال اللعب الموجّه"
 },
 "First words in three languages": {
  "id": "Kata-kata pertama dalam tiga bahasa",
  "ar": "الكلمات الأولى بثلاث لغات"
 },
 "Ages 4 – 6": {
  "id": "Usia 4 – 6",
  "ar": "الأعمار 4 – 6"
 },
 "Kindergarten": {
  "id": "Taman Kanak-kanak",
  "ar": "رياض الأطفال"
 },
 "Building independence, confidence, and readiness for Primary School.": {
  "id": "Membangun kemandirian, rasa percaya diri, dan kesiapan masuk Sekolah Dasar.",
  "ar": "بناء الاستقلالية والثقة بالنفس والاستعداد للمرحلة الابتدائية."
 },
 "Kindergarten 1 (K1)": {
  "id": "TK 1 (K1)",
  "ar": "رياض الأطفال 1 (K1)"
 },
 "Ages 4 – 5": {
  "id": "Usia 4 – 5",
  "ar": "الأعمار 4 – 5"
 },
 "Kindergarten 2 (K2)": {
  "id": "TK 2 (K2)",
  "ar": "رياض الأطفال 2 (K2)"
 },
 "Ages 5 – 6": {
  "id": "Usia 5 – 6",
  "ar": "الأعمار 5 – 6"
 },
 "Foundations of Juz 30 memorisation and the Hijaiyah letters": {
  "id": "Dasar hafalan Juz 30 dan huruf Hijaiyah",
  "ar": "أساسيات حفظ جزء عمّ والحروف الهجائية"
 },
 "Joyful pre-literacy & pre-numeracy": {
  "id": "Pra-membaca & pra-berhitung yang menyenangkan",
  "ar": "مهارات ما قبل القراءة والحساب بطريقة ممتعة"
 },
 "Mini STEAM: experimenting, building, and asking questions": {
  "id": "Mini STEAM: bereksperimen, membangun, dan bertanya",
  "ar": "STEAM المصغّر: التجريب والبناء وطرح الأسئلة"
 },
 "Confidence to share stories and speak in front of friends": {
  "id": "Berani bercerita dan berbicara di depan teman",
  "ar": "الثقة في سرد القصص والتحدث أمام الأصدقاء"
 },
 "Transition programme for Primary School readiness": {
  "id": "Program transisi untuk kesiapan Sekolah Dasar",
  "ar": "برنامج انتقالي للاستعداد للمرحلة الابتدائية"
 },
 "Our Programs": {
  "id": "Program Kami",
  "ar": "برامجنا"
 },
 "Designed for children ages 18 months to 5 years, our programs support each stage of development through play, exploration, and familiar daily routines.": {
  "id": "Dirancang untuk anak usia 18 bulan hingga 5 tahun, program kami mendukung setiap tahap perkembangan melalui bermain, eksplorasi, dan rutinitas harian yang familiar.",
  "ar": "صُمّمت برامجنا للأطفال من عمر 18 شهرًا إلى 5 سنوات، وهي تدعم كل مرحلة من مراحل النمو من خلال اللعب والاستكشاف والروتين اليومي المألوف."
 },
 "Confident Starters": {
  "id": "Si Kecil Percaya Diri",
  "ar": "بدايات واثقة"
 },
 "Children practise making choices and doing things for themselves as they prepare for their next stage of learning.": {
  "id": "Anak berlatih membuat pilihan dan melakukan sesuatu sendiri sebagai persiapan menuju tahap belajar berikutnya.",
  "ar": "يتدرّب الأطفال على اتخاذ القرارات والقيام بالأشياء بأنفسهم استعدادًا لمرحلتهم التعليمية التالية."
 },
 "Creative Moments": {
  "id": "Momen Kreatif",
  "ar": "لحظات إبداعية"
 },
 "Children express their ideas through art, music, storytelling, and pretend play.": {
  "id": "Anak mengekspresikan ide melalui seni, musik, bercerita, dan bermain peran.",
  "ar": "يعبّر الأطفال عن أفكارهم من خلال الفن والموسيقى ورواية القصص واللعب التمثيلي."
 },
 "Daily Care": {
  "id": "Perawatan Harian",
  "ar": "رعاية يومية"
 },
 "Familiar routines and time to rest help children feel comfortable throughout the day.": {
  "id": "Rutinitas yang familiar dan waktu istirahat membantu anak merasa nyaman sepanjang hari.",
  "ar": "يساعد الروتين المألوف ووقت الراحة الأطفال على الشعور بالراحة طوال اليوم."
 },
 "Growing Minds": {
  "id": "Pikiran yang Bertumbuh",
  "ar": "عقول تنمو"
 },
 "Children build language and social skills as they talk, listen, and solve simple problems together.": {
  "id": "Anak membangun keterampilan bahasa dan sosial saat berbicara, mendengarkan, dan memecahkan masalah sederhana bersama.",
  "ar": "يبني الأطفال مهاراتهم اللغوية والاجتماعية وهم يتحدثون ويستمعون ويحلّون مشكلات بسيطة معًا."
 },
 "Little Explorers": {
  "id": "Penjelajah Cilik",
  "ar": "مستكشفون صغار"
 },
 "Children follow their curiosity by exploring materials, noticing what changes, and asking questions.": {
  "id": "Anak mengikuti rasa ingin tahunya dengan menjelajahi berbagai bahan, memperhatikan perubahan, dan bertanya.",
  "ar": "يتبع الأطفال فضولهم باستكشاف المواد وملاحظة ما يتغيّر وطرح الأسئلة."
 },
 "Play & Discover": {
  "id": "Bermain & Menemukan",
  "ar": "العب واكتشف"
 },
 "Toddlers explore movement, textures, and sounds through hands-on play.": {
  "id": "Balita menjelajahi gerak, tekstur, dan suara melalui permainan langsung.",
  "ar": "يستكشف الصغار الحركة والملمس والأصوات من خلال اللعب العملي."
 },
 "Signature Programmes": {
  "id": "Program Unggulan",
  "ar": "البرامج المميّزة"
 },
 "Programmes for a Generation of Achievers": {
  "id": "Program untuk Generasi Berprestasi",
  "ar": "برامج لجيل متميّز"
 },
 "An Islamic integrated curriculum that blends the values of the Qur'an and Sunnah with age-appropriate STEAM learning.": {
  "id": "Kurikulum Islam terpadu yang memadukan nilai-nilai Al-Qur'an dan Sunnah dengan pembelajaran STEAM sesuai usia.",
  "ar": "منهج إسلامي متكامل يمزج قيم القرآن والسنّة بتعلّم STEAM المناسب للعمر."
 },
 "Juz 30 Tahfiz Foundations": {
  "id": "Dasar Tahfiz Juz 30",
  "ar": "أساسيات تحفيظ جزء عمّ"
 },
 "Memorising short surahs step by step, in a joyful way that matches each child's ability.": {
  "id": "Menghafal surat-surat pendek secara bertahap dan menyenangkan, sesuai kemampuan setiap anak.",
  "ar": "حفظ السور القصيرة خطوة بخطوة بطريقة ممتعة تناسب قدرة كل طفل."
 },
 "Adab & Akhlaqul Karimah": {
  "id": "Adab & Akhlakul Karimah",
  "ar": "الآداب والأخلاق الكريمة"
 },
 "Good manners in eating, speaking, playing, and worship, built into the daily routine.": {
  "id": "Adab saat makan, berbicara, bermain, dan beribadah yang menyatu dalam rutinitas harian.",
  "ar": "آداب الطعام والكلام واللعب والعبادة ضمن الروتين اليومي."
 },
 "Montessori-Inspired Play": {
  "id": "Bermain ala Montessori",
  "ar": "لعب مستوحى من منهج مونتيسوري"
 },
 "Structured materials that build focus, independence, and practical life skills.": {
  "id": "Alat peraga terstruktur yang melatih fokus, kemandirian, dan keterampilan hidup sehari-hari.",
  "ar": "مواد منظّمة تنمّي التركيز والاستقلالية ومهارات الحياة العملية."
 },
 "Sensory Discovery": {
  "id": "Penjelajahan Sensorik",
  "ar": "الاكتشاف الحسّي"
 },
 "Playing with sand, water, colours, and natural materials to stimulate brain and sensory development.": {
  "id": "Bermain pasir, air, warna, dan bahan alam untuk merangsang perkembangan otak dan indra.",
  "ar": "اللعب بالرمل والماء والألوان والمواد الطبيعية لتحفيز نموّ الدماغ والحواس."
 },
 "Little STEAM Explorer": {
  "id": "Penjelajah STEAM Cilik",
  "ar": "مستكشف STEAM الصغير"
 },
 "Simple experiments, block building, and nature exploration as the foundation of scientific thinking.": {
  "id": "Eksperimen sederhana, menyusun balok, dan menjelajah alam sebagai dasar berpikir ilmiah.",
  "ar": "تجارب بسيطة وبناء بالمكعّبات واستكشاف الطبيعة كأساس للتفكير العلمي."
 },
 "Art, Movement & Sport": {
  "id": "Seni, Gerak & Olahraga",
  "ar": "الفن والحركة والرياضة"
 },
 "Painting, crafts, Islamic songs, gymnastics, and water play for healthy, creative growth.": {
  "id": "Melukis, prakarya, lagu-lagu Islami, senam, dan bermain air untuk tumbuh sehat dan kreatif.",
  "ar": "الرسم والأعمال اليدوية والأناشيد الإسلامية والجمباز واللعب بالماء لنموّ صحي ومبدع."
 },
 "Multilingual Edge": {
  "id": "Keunggulan Multibahasa",
  "ar": "ميزة تعدّد اللغات"
 },
 "Three Languages, Introduced Naturally": {
  "id": "Tiga Bahasa, Dikenalkan secara Alami",
  "ar": "ثلاث لغات تُقدَّم بشكل طبيعي"
 },
 "Languages come alive through songs, stories, games, and everyday conversation, supporting each child according to their individual stage of language development.": {
  "id": "Bahasa terasa hidup melalui lagu, cerita, permainan, dan percakapan sehari-hari, mendukung setiap anak sesuai tahap perkembangan bahasanya masing-masing.",
  "ar": "تنبض اللغات بالحياة من خلال الأناشيد والقصص والألعاب والمحادثات اليومية، بما يدعم كل طفل وفق مرحلة نموّه اللغوي."
 },
 "English": {
  "id": "Bahasa Inggris",
  "ar": "الإنجليزية"
 },
 "Daily expressions, songs, and simple conversations in real-life situations.": {
  "id": "Ungkapan sehari-hari, lagu, dan percakapan sederhana dalam situasi nyata.",
  "ar": "التعابير اليومية والأناشيد والمحادثات البسيطة في مواقف حقيقية."
 },
 "Arabic": {
  "id": "Bahasa Arab",
  "ar": "العربية"
 },
 "Everyday greetings, simple vocabulary, and daily du’a.": {
  "id": "Salam sehari-hari, kosakata sederhana, dan doa harian.",
  "ar": "التحيات اليومية والمفردات البسيطة والأدعية اليومية."
 },
 "Bahasa Indonesia": {
  "id": "Bahasa Indonesia",
  "ar": "الإندونيسية"
 },
 "Daily greetings, storytelling, and expressing feelings and ideas.": {
  "id": "Salam sehari-hari, bercerita, serta mengungkapkan perasaan dan ide.",
  "ar": "التحيات اليومية ورواية القصص والتعبير عن المشاعر والأفكار."
 },
 "A Day at JACOS": {
  "id": "Sehari di JACOS",
  "ar": "يوم في جاكوس"
 },
 "A Day with Your Little One at JACOS": {
  "id": "Sehari Bersama Si Kecil di JACOS",
  "ar": "يوم مع طفلك في جاكوس"
 },
 "A consistent routine helps children feel safe. Choose a level to see a sample daily schedule.": {
  "id": "Rutinitas yang konsisten membuat anak merasa aman. Pilih jenjang untuk melihat contoh jadwal harian.",
  "ar": "يساعد الروتين الثابت الأطفال على الشعور بالأمان. اختر المرحلة لعرض نموذج للجدول اليومي."
 },
 "Why JACOS": {
  "id": "Mengapa JACOS",
  "ar": "لماذا جاكوس"
 },
 "Why Choose JACOS Preschool & Kindergarten?": {
  "id": "Mengapa Memilih Prasekolah & TK JACOS?",
  "ar": "لماذا تختار التمهيدي ورياض الأطفال في جاكوس؟"
 },
 "A Safe Second Home": {
  "id": "Rumah Kedua yang Aman",
  "ar": "بيت ثانٍ آمن"
 },
 "A warm, bully-free environment that cares for every child's emotional wellbeing.": {
  "id": "Lingkungan hangat dan bebas perundungan yang memperhatikan kesejahteraan emosional setiap anak.",
  "ar": "بيئة دافئة خالية من التنمّر تهتم بالسلامة العاطفية لكل طفل."
 },
 "A Continuous Learning Journey": {
  "id": "Perjalanan Belajar yang Berkesinambungan",
  "ar": "رحلة تعلّم متواصلة"
 },
 "From Preschool to Primary in one school. JACOS Primary is aligning its curriculum with the Cambridge framework.": {
  "id": "Dari Prasekolah hingga SD dalam satu sekolah. SD JACOS sedang menyelaraskan kurikulumnya dengan kerangka Cambridge.",
  "ar": "من التمهيدي إلى الابتدائي في مدرسة واحدة. وتعمل المرحلة الابتدائية في جاكوس على مواءمة منهجها مع إطار كامبريدج."
 },
 "Safe & Comfortable All Day": {
  "id": "Aman & Nyaman Sepanjang Hari",
  "ar": "آمن ومريح طوال اليوم"
 },
 "Fully air-conditioned learning spaces, 24-hour CCTV across the school, and a Health Care Centre staffed by nurses.": {
  "id": "Ruang belajar ber-AC penuh, CCTV 24 jam di seluruh area sekolah, dan Health Care Centre dengan tenaga perawat.",
  "ar": "قاعات تعلّم مكيّفة بالكامل، وكاميرات مراقبة على مدار الساعة في أرجاء المدرسة، ومركز رعاية صحية يعمل فيه ممرّضون."
 },
 "Parents as Partners": {
  "id": "Orang Tua sebagai Mitra",
  "ar": "أولياء الأمور شركاء"
 },
 "Regular parenting workshops, family enrichment programmes, and open communication between school and home.": {
  "id": "Workshop parenting rutin, program pengayaan keluarga, dan komunikasi terbuka antara sekolah dan rumah.",
  "ar": "ورش تربوية منتظمة، وبرامج إثراء أسرية، وتواصل مفتوح بين المدرسة والبيت."
 },
 "Give Your Child the Best Start for a Bright Future": {
  "id": "Berikan Awal Terbaik untuk Masa Depan Cerah Si Kecil",
  "ar": "امنح طفلك أفضل بداية لمستقبل مشرق"
 },
 "Experience learning at JACOS first-hand with a free trial class or a school tour.": {
  "id": "Rasakan langsung suasana belajar di JACOS lewat kelas uji coba gratis atau tur sekolah.",
  "ar": "جرّب التعلّم في جاكوس بنفسك من خلال حصة تجريبية مجانية أو جولة في المدرسة."
 },
 "Apply Now": {
  "id": "Daftar Sekarang",
  "ar": "سجّل الآن"
 },
 "School Tour": {
  "id": "Tur Sekolah",
  "ar": "جولة في المدرسة"
 },
 "Take a Peek Inside JACOS": {
  "id": "Intip Suasana di Dalam JACOS",
  "ar": "ألقِ نظرة داخل جاكوس"
 },
 "See our campus, activities, and the spirit of the JACOS family in Duren Sawit, East Jakarta.": {
  "id": "Lihat kampus, kegiatan, dan semangat keluarga besar JACOS di Duren Sawit, Jakarta Timur.",
  "ar": "شاهد حرمنا المدرسي وأنشطتنا وروح عائلة جاكوس في دورين ساويت، جاكرتا الشرقية."
 },
 "Watch on YouTube ↗": {
  "id": "Tonton di YouTube ↗",
  "ar": "شاهد على يوتيوب ↗"
 },
 "MARS JACOS — Growing Together, Learning with Joy!": {
  "id": "MARS JACOS — Tumbuh Bersama, Belajar dengan Gembira!",
  "ar": "نشيد جاكوس — ننمو معًا ونتعلّم بفرح!"
 },
 "⚠️ YouTube videos cannot play when this file is opened directly (address starting with": {
  "id": "⚠️ Video YouTube tidak bisa diputar saat file ini dibuka langsung (alamat diawali",
  "ar": "⚠️ لا يمكن تشغيل فيديوهات يوتيوب عند فتح هذا الملف مباشرةً (عنوان يبدأ بـ"
 },
 "). Open it through a local server: in Terminal, go to this folder and run": {
  "id": "). Buka melalui server lokal: di Terminal, masuk ke folder ini lalu jalankan",
  "ar": "). افتحه عبر خادم محلي: في الطرفية، انتقل إلى هذا المجلد وشغّل"
 },
 ", then open": {
  "id": ", lalu buka",
  "ar": "، ثم افتح"
 },
 ". Once the page is uploaded to the website, videos play normally.": {
  "id": ". Setelah halaman diunggah ke website, video akan diputar normal.",
  "ar": ". بعد رفع الصفحة إلى الموقع، ستعمل الفيديوهات بشكل طبيعي."
 },
 "Admissions Process": {
  "id": "Alur Pendaftaran",
  "ar": "خطوات القبول"
 },
 "Your Journey to JACOS": {
  "id": "Perjalanan Anda Menuju JACOS",
  "ar": "رحلتك إلى جاكوس"
 },
 "Five simple steps to join the JACOS family.": {
  "id": "Lima langkah mudah untuk bergabung dengan keluarga JACOS.",
  "ar": "خمس خطوات بسيطة للانضمام إلى عائلة جاكوس."
 },
 "Contact Admissions": {
  "id": "Hubungi Tim Admisi",
  "ar": "تواصل مع قسم القبول"
 },
 "Talk to us on WhatsApp or visit the school.": {
  "id": "Hubungi kami lewat WhatsApp atau kunjungi sekolah.",
  "ar": "راسلنا عبر واتساب أو قم بزيارة المدرسة."
 },
 "Trial Class / Tour": {
  "id": "Kelas Uji Coba / Tur",
  "ar": "حصة تجريبية / جولة"
 },
 "Your child tries a class while you tour the campus.": {
  "id": "Si kecil mencoba kelas sementara Anda berkeliling kampus.",
  "ar": "يجرّب طفلك حصة دراسية بينما تتجوّل في الحرم المدرسي."
 },
 "Complete the Form": {
  "id": "Isi Formulir",
  "ar": "أكمل الاستمارة"
 },
 "Submit the registration details and supporting documents.": {
  "id": "Kirimkan data pendaftaran dan dokumen pendukung.",
  "ar": "أرسل بيانات التسجيل والمستندات الداعمة."
 },
 "Readiness Observation": {
  "id": "Observasi Kesiapan",
  "ar": "ملاحظة الاستعداد"
 },
 "A relaxed observation to understand your child's needs.": {
  "id": "Observasi santai untuk memahami kebutuhan si kecil.",
  "ar": "ملاحظة مريحة لفهم احتياجات طفلك."
 },
 "Welcome Aboard!": {
  "id": "Selamat Bergabung!",
  "ar": "أهلًا بك معنا!"
 },
 "Receive confirmation and complete re-registration.": {
  "id": "Terima konfirmasi dan selesaikan daftar ulang.",
  "ar": "استلم التأكيد وأكمل إعادة التسجيل."
 },
 "Parent Stories": {
  "id": "Cerita Orang Tua",
  "ar": "قصص أولياء الأمور"
 },
 "What JACOS Families Say": {
  "id": "Kata Keluarga JACOS",
  "ar": "ماذا تقول عائلات جاكوس"
 },
 "When Parents & School Grow Together, Children Thrive": {
  "id": "Saat Orang Tua & Sekolah Tumbuh Bersama, Anak Berkembang Pesat",
  "ar": "حين ينمو أولياء الأمور والمدرسة معًا، يزدهر الأطفال"
 },
 "At first my child found it hard to say goodbye. Now they can't wait to go to school to see their teachers and friends.": {
  "id": "Awalnya anak saya sulit berpisah. Sekarang dia tidak sabar berangkat sekolah untuk bertemu guru dan teman-temannya.",
  "ar": "في البداية كان طفلي يجد صعوبة في الوداع. والآن لا يطيق الانتظار للذهاب إلى المدرسة ليرى معلّميه وأصدقاءه."
 },
 "Mother of A.": {
  "id": "Ibu dari A.",
  "ar": "والدة A."
 },
 "Parent of a P2 student": {
  "id": "Orang tua siswa P2",
  "ar": "وليّ أمر طالب في P2"
 },
 "At home they now pray before eating and tidy up their toys on their own. Their manners have really grown.": {
  "id": "Di rumah sekarang dia berdoa sebelum makan dan merapikan mainannya sendiri. Adabnya benar-benar berkembang.",
  "ar": "في البيت أصبح الآن يدعو قبل الأكل ويرتّب ألعابه بنفسه. لقد تحسّنت آدابه كثيرًا."
 },
 "Father of R.": {
  "id": "Ayah dari R.",
  "ar": "والد R."
 },
 "Parent of a K1 student": {
  "id": "Orang tua siswa K1",
  "ar": "وليّ أمر طالب في K1"
 },
 "Facilities": {
  "id": "Fasilitas",
  "ar": "المرافق"
 },
 "Spaces to Learn, Create & Explore": {
  "id": "Ruang untuk Belajar, Berkreasi & Bereksplorasi",
  "ar": "مساحات للتعلّم والإبداع والاستكشاف"
 },
 "Every space at JACOS is designed with intention to inspire learning, nurture wellbeing, and give every child the environment they truly deserve.": {
  "id": "Setiap ruang di JACOS dirancang dengan sungguh-sungguh untuk menginspirasi belajar, menjaga kesejahteraan, dan memberi setiap anak lingkungan yang layak mereka dapatkan.",
  "ar": "صُمّمت كل مساحة في جاكوس بعناية لإلهام التعلّم ورعاية السلامة ومنح كل طفل البيئة التي يستحقها حقًا."
 },
 "All": {
  "id": "Semua",
  "ar": "الكل"
 },
 "Learning": {
  "id": "Belajar",
  "ar": "التعلّم"
 },
 "Reading": {
  "id": "Membaca",
  "ar": "القراءة"
 },
 "Activities": {
  "id": "Kegiatan",
  "ar": "الأنشطة"
 },
 "Outdoor": {
  "id": "Luar Ruang",
  "ar": "في الهواء الطلق"
 },
 "Safety": {
  "id": "Keamanan",
  "ar": "السلامة"
 },
 "FAQ": {
  "id": "FAQ",
  "ar": "الأسئلة الشائعة"
 },
 "Frequently Asked Questions": {
  "id": "Pertanyaan yang Sering Diajukan",
  "ar": "الأسئلة الشائعة"
 },
 "Can't find your answer?": {
  "id": "Tidak menemukan jawaban Anda?",
  "ar": "لم تجد إجابتك؟"
 },
 "What is the minimum age to join Preschool?": {
  "id": "Berapa usia minimal untuk masuk Prasekolah?",
  "ar": "ما الحد الأدنى للعمر للالتحاق بالتمهيدي؟"
 },
 "Preschool welcomes children from 2.5 years old (P1). Placement in P1, P2, K1, or K2 depends on your child's age and the readiness observation.": {
  "id": "Prasekolah menerima anak mulai usia 2,5 tahun (P1). Penempatan di P1, P2, K1, atau K2 bergantung pada usia anak dan hasil observasi kesiapan.",
  "ar": "يستقبل التمهيدي الأطفال من عمر سنتين ونصف (P1). ويعتمد التوزيع على P1 أو P2 أو K1 أو K2 على عمر الطفل ونتيجة ملاحظة الاستعداد."
 },
 "Does my child need to read the Qur'an or speak English already?": {
  "id": "Apakah anak saya harus sudah bisa mengaji atau berbahasa Inggris?",
  "ar": "هل يجب أن يكون طفلي قادرًا على قراءة القرآن أو التحدث بالإنجليزية مسبقًا؟"
 },
 "Not at all. Everything is introduced step by step according to age. What matters most is that your child comes with curiosity, and we will guide them along the way.": {
  "id": "Sama sekali tidak. Semuanya dikenalkan bertahap sesuai usia. Yang terpenting, anak datang dengan rasa ingin tahu, dan kami akan membimbingnya di sepanjang jalan.",
  "ar": "إطلاقًا. يُقدَّم كل شيء خطوة بخطوة بحسب العمر. الأهم أن يأتي طفلك بفضول، وسنرشده طوال الطريق."
 },
 "What if my child still finds it hard to separate from me?": {
  "id": "Bagaimana jika anak saya masih sulit berpisah dengan saya?",
  "ar": "ماذا لو كان طفلي لا يزال يجد صعوبة في الابتعاد عني؟"
 },
 "We offer a gradual settling-in period. Teachers work closely with parents so your child feels safe and comfortable during the first weeks.": {
  "id": "Kami menyediakan masa adaptasi bertahap. Guru bekerja sama erat dengan orang tua agar si kecil merasa aman dan nyaman di minggu-minggu pertama.",
  "ar": "نوفّر فترة تأقلم تدريجية. ويعمل المعلّمون عن قرب مع أولياء الأمور ليشعر طفلك بالأمان والراحة خلال الأسابيع الأولى."
 },
 "What is observed during the readiness observation?": {
  "id": "Apa yang diamati saat observasi kesiapan?",
  "ar": "ما الذي تتم ملاحظته في ملاحظة الاستعداد؟"
 },
 "The observation is relaxed and play-based, covering independence, communication, and social interaction. It is not a test, but our way of understanding your child's needs.": {
  "id": "Observasi berlangsung santai dan berbasis bermain, meliputi kemandirian, komunikasi, dan interaksi sosial. Ini bukan tes, melainkan cara kami memahami kebutuhan si kecil.",
  "ar": "تتم الملاحظة بشكل مريح وقائم على اللعب، وتشمل الاستقلالية والتواصل والتفاعل الاجتماعي. إنها ليست اختبارًا، بل طريقتنا لفهم احتياجات طفلك."
 },
 "What is the teacher-to-student ratio?": {
  "id": "Berapa rasio guru dan siswa?",
  "ar": "ما نسبة المعلّمين إلى الطلاب؟"
 },
 "Please contact our admissions team for the latest information on teacher ratios, class sizes, and tuition fees.": {
  "id": "Silakan hubungi tim admisi kami untuk informasi terbaru mengenai rasio guru, jumlah siswa per kelas, dan biaya pendidikan.",
  "ar": "يرجى التواصل مع فريق القبول للحصول على أحدث المعلومات حول نسبة المعلّمين وأعداد الطلاب في الصفوف والرسوم الدراسية."
 },
 "Articles": {
  "id": "Artikel",
  "ar": "مقالات"
 },
 "Looking for an Islamic School in Jakarta? Here's What International Families Should Know": {
  "id": "Mencari Sekolah Islam di Jakarta? Ini yang Perlu Diketahui Keluarga Internasional",
  "ar": "تبحث عن مدرسة إسلامية في جاكرتا؟ إليك ما تحتاج الأسر الدولية إلى معرفته"
 },
 "Finding the right school in a new city is an important decision for every family.": {
  "id": "Menemukan sekolah yang tepat di kota baru adalah keputusan penting bagi setiap keluarga.",
  "ar": "العثور على المدرسة المناسبة في مدينة جديدة قرار مهم لكل أسرة."
 },
 "Read More": {
  "id": "Baca Selengkapnya",
  "ar": "اقرأ المزيد"
 },
 ": Looking for an Islamic School in Jakarta?": {
  "id": ": Mencari Sekolah Islam di Jakarta?",
  "ar": ": تبحث عن مدرسة إسلامية في جاكرتا؟"
 },
 "English, Arabic and Indonesian Understanding a Trilingual School Day": {
  "id": "Bahasa Inggris, Arab, dan Indonesia: Memahami Hari Sekolah Tiga Bahasa",
  "ar": "الإنجليزية والعربية والإندونيسية: يوم دراسي بثلاث لغات"
 },
 "Your child explains a discovery in English, recognises an Arabic expression, then shares a story with family in Indonesian.": {
  "id": "Si kecil menjelaskan penemuannya dalam bahasa Inggris, mengenali ungkapan bahasa Arab, lalu bercerita kepada keluarga dalam bahasa Indonesia.",
  "ar": "يشرح طفلك اكتشافه بالإنجليزية، ويتعرّف على تعبير عربي، ثم يروي قصة لأسرته بالإندونيسية."
 },
 ": Understanding a Trilingual School Day": {
  "id": ": Memahami Hari Sekolah Tiga Bahasa",
  "ar": ": يوم دراسي بثلاث لغات"
 },
 "Moving to Jakarta with Kids? How to Help Your Child Feel at Home in a New School": {
  "id": "Pindah ke Jakarta Bersama Anak? Cara Membantu Si Kecil Merasa Betah di Sekolah Baru",
  "ar": "تنتقل إلى جاكرتا مع أطفالك؟ كيف تساعد طفلك على الشعور بالألفة في مدرسة جديدة"
 },
 "Moving to a new country can be an exciting adventure for the whole family. But for children, starting over in a new school can feel overwhelming.": {
  "id": "Pindah ke negara baru bisa menjadi petualangan seru bagi seluruh keluarga. Namun bagi anak, memulai dari awal di sekolah baru bisa terasa berat.",
  "ar": "قد يكون الانتقال إلى بلد جديد مغامرة مثيرة للأسرة كلها. لكن بالنسبة للأطفال، قد تكون البداية من جديد في مدرسة جديدة أمرًا مرهقًا."
 },
 ": How to Help Your Child Feel at Home in a New School": {
  "id": ": Cara Membantu Si Kecil Merasa Betah di Sekolah Baru",
  "ar": ": كيف تساعد طفلك على الشعور بالألفة في مدرسة جديدة"
 },
 "Cari TK Islam di Duren Sawit? Ini 7 Hal yang Perlu Mommy & Daddy Perhatikan": {
  "id": "Cari TK Islam di Duren Sawit? Ini 7 Hal yang Perlu Mommy & Daddy Perhatikan",
  "ar": "تبحث عن روضة إسلامية في دورين ساويت؟ 7 أمور ينبغي للأم والأب الانتباه إليها"
 },
 "Memilih TK untuk si kecil sering kali membuat Mommy & Daddy punya banyak pertanyaan.": {
  "id": "Memilih TK untuk si kecil sering kali membuat Mommy & Daddy punya banyak pertanyaan.",
  "ar": "اختيار الروضة لطفلك الصغير كثيرًا ما يثير لدى الأم والأب الكثير من الأسئلة."
 },
 ": Cari TK Islam di Duren Sawit?": {
  "id": ": Cari TK Islam di Duren Sawit?",
  "ar": ": تبحث عن روضة إسلامية في دورين ساويت؟"
 },
 "More articles": {
  "id": "Artikel lainnya",
  "ar": "مزيد من المقالات"
 },
 "A JACOS teacher guiding children through a colourful science experiment in lab coats and safety goggles": {
  "id": "Guru JACOS membimbing anak-anak dalam eksperimen sains berwarna-warni dengan jas lab dan kacamata pelindung",
  "ar": "معلّمة في جاكوس ترشد الأطفال في تجربة علمية ملوّنة وهم يرتدون معاطف المختبر ونظارات الوقاية"
 },
 "Children cutting and crafting at a table with their teacher in a bright JACOS classroom": {
  "id": "Anak-anak menggunting dan membuat prakarya di meja bersama guru di kelas JACOS yang cerah",
  "ar": "أطفال يقصّون ويصنعون أعمالًا يدوية على طاولة مع معلّمتهم في صف مشرق في جاكوس"
 },
 "Safe Environment: show details": {
  "id": "Lingkungan yang Aman: lihat detail",
  "ar": "بيئة آمنة: عرض التفاصيل"
 },
 "A JACOS teacher playing with two young children on a seesaw in the playground": {
  "id": "Guru JACOS bermain jungkat-jungkit bersama dua anak kecil di taman bermain",
  "ar": "معلّمة في جاكوس تلعب على الأرجوحة المتوازنة مع طفلين صغيرين في الملعب"
 },
 "Caring Attention: show details": {
  "id": "Perhatian Penuh Kasih: lihat detail",
  "ar": "رعاية واهتمام: عرض التفاصيل"
 },
 "Laughing JACOS children jumping and playing together outdoors": {
  "id": "Anak-anak JACOS tertawa sambil melompat dan bermain bersama di luar ruang",
  "ar": "أطفال جاكوس يضحكون ويقفزون ويلعبون معًا في الهواء الطلق"
 },
 "Playful Learning: show details": {
  "id": "Belajar dengan Gembira: lihat detail",
  "ar": "تعلّم ممتع: عرض التفاصيل"
 },
 "JACOS children eagerly raising their hands in class": {
  "id": "Anak-anak JACOS antusias mengangkat tangan di kelas",
  "ar": "أطفال جاكوس يرفعون أيديهم بحماس في الصف"
 },
 "Previous program": {
  "id": "Program sebelumnya",
  "ar": "البرنامج السابق"
 },
 "Next program": {
  "id": "Program berikutnya",
  "ar": "البرنامج التالي"
 },
 "Our Programs, scroll sideways to see more": {
  "id": "Program Kami, geser ke samping untuk melihat lainnya",
  "ar": "برامجنا، مرّر جانبيًا لعرض المزيد"
 },
 "JACOS children in costumes sitting together at a storytelling event with their teachers": {
  "id": "Anak-anak JACOS berkostum duduk bersama di acara mendongeng bersama guru mereka",
  "ar": "أطفال جاكوس بالأزياء التنكرية يجلسون معًا في فعالية لرواية القصص مع معلّميهم"
 },
 "A young girl stacking colourful rings at a play table in a JACOS classroom": {
  "id": "Seorang anak perempuan menyusun cincin warna-warni di meja bermain di kelas JACOS",
  "ar": "طفلة تكدّس حلقات ملوّنة على طاولة اللعب في صف في جاكوس"
 },
 "JACOS children enjoying snack time together with their teacher": {
  "id": "Anak-anak JACOS menikmati waktu camilan bersama guru mereka",
  "ar": "أطفال جاكوس يستمتعون بوقت الوجبة الخفيفة مع معلّمتهم"
 },
 "Children taking part in a hands-on activity with their teacher in class": {
  "id": "Anak-anak mengikuti kegiatan praktik bersama guru di kelas",
  "ar": "أطفال يشاركون في نشاط عملي مع معلّمتهم في الصف"
 },
 "A young girl in safety goggles holding up a flask of red liquid during a science experiment": {
  "id": "Seorang anak perempuan berkacamata pelindung mengangkat labu berisi cairan merah saat eksperimen sains",
  "ar": "طفلة ترتدي نظارات واقية وترفع دورقًا فيه سائل أحمر أثناء تجربة علمية"
 },
 "A teacher supporting a toddler on the climbing frame at the JACOS playground": {
  "id": "Seorang guru mendampingi balita di wahana panjat taman bermain JACOS",
  "ar": "معلّمة تساند طفلًا صغيرًا على هيكل التسلّق في ملعب جاكوس"
 },
 "Learning moments at JACOS": {
  "id": "Momen belajar di JACOS",
  "ar": "لحظات التعلّم في جاكوس"
 },
 "Smiling Preschool children and their teachers at a snack table in class": {
  "id": "Anak-anak Prasekolah dan guru mereka tersenyum di meja camilan di kelas",
  "ar": "أطفال التمهيدي ومعلّموهم يبتسمون حول طاولة الوجبات الخفيفة في الصف"
 },
 "Daily schedule: select an activity to see its photo": {
  "id": "Jadwal harian: pilih aktivitas untuk melihat fotonya",
  "ar": "الجدول اليومي: اختر نشاطًا لعرض صورته"
 },
 "When Parents & School Grow Together, Children Thrive | JACOS": {
  "id": "Saat Orang Tua & Sekolah Tumbuh Bersama, Anak Berkembang Pesat | JACOS",
  "ar": "حين ينمو أولياء الأمور والمدرسة معًا، يزدهر الأطفال | جاكوس"
 },
 "View all articles": {
  "id": "Lihat semua artikel",
  "ar": "عرض جميع المقالات"
 },
 "Chat with Admissions on WhatsApp": {
  "id": "Chat dengan Tim Admisi via WhatsApp",
  "ar": "تواصل مع قسم القبول عبر واتساب"
 },
 "Welcome": {
  "id": "Penyambutan",
  "ar": "الاستقبال"
 },
 "Greetings, health check, and free play": {
  "id": "Salam, cek kesehatan, dan bermain bebas",
  "ar": "التحية والفحص الصحي واللعب الحر"
 },
 "Morning Circle": {
  "id": "Lingkaran Pagi",
  "ar": "حلقة الصباح"
 },
 "Morning du'a, songs, and greeting friends": {
  "id": "Doa pagi, bernyanyi, dan menyapa teman",
  "ar": "دعاء الصباح والأناشيد وتحية الأصدقاء"
 },
 "Qur'an & Daily Du'a": {
  "id": "Al-Qur'an & Doa Harian",
  "ar": "القرآن والأدعية اليومية"
 },
 "Short surahs and everyday du'a": {
  "id": "Surat pendek dan doa sehari-hari",
  "ar": "السور القصيرة والأدعية اليومية"
 },
 "Sensory Play": {
  "id": "Bermain Sensorik",
  "ar": "اللعب الحسّي"
 },
 "Exploring textures, colours, and sounds": {
  "id": "Menjelajahi tekstur, warna, dan suara",
  "ar": "استكشاف الملمس والألوان والأصوات"
 },
 "Snack Time": {
  "id": "Waktu Camilan",
  "ar": "وقت الوجبة الخفيفة"
 },
 "Eating together while learning mealtime manners": {
  "id": "Makan bersama sambil belajar adab makan",
  "ar": "الأكل معًا مع تعلّم آداب الطعام"
 },
 "Outdoor Play": {
  "id": "Bermain di Luar",
  "ar": "اللعب في الهواء الطلق"
 },
 "Gross motor play at the playground": {
  "id": "Bermain motorik kasar di taman bermain",
  "ar": "ألعاب المهارات الحركية الكبرى في الملعب"
 },
 "Story Time & Home Time": {
  "id": "Waktu Bercerita & Pulang",
  "ar": "وقت القصة والعودة إلى البيت"
 },
 "Stories with Jebee & Jeboo": {
  "id": "Cerita bersama Jebee & Jeboo",
  "ar": "قصص مع جيبي وجيبو"
 },
 "Welcome & Morning Exercise": {
  "id": "Penyambutan & Senam Pagi",
  "ar": "الاستقبال والتمارين الصباحية"
 },
 "Greetings, morning exercise, and getting ready": {
  "id": "Salam, senam pagi, dan bersiap belajar",
  "ar": "التحية والتمارين الصباحية والاستعداد"
 },
 "Du'a, murajaah, and today's theme story": {
  "id": "Doa, murajaah, dan cerita tema hari ini",
  "ar": "الدعاء والمراجعة وقصة موضوع اليوم"
 },
 "Juz 30 Tahfiz": {
  "id": "Tahfiz Juz 30",
  "ar": "تحفيظ جزء عمّ"
 },
 "Memorisation and the Hijaiyah letters": {
  "id": "Hafalan dan huruf Hijaiyah",
  "ar": "الحفظ والحروف الهجائية"
 },
 "Learning Centres": {
  "id": "Sentra Belajar",
  "ar": "أركان التعلّم"
 },
 "Montessori, pre-literacy, and pre-numeracy": {
  "id": "Montessori, pra-membaca, dan pra-berhitung",
  "ar": "مونتيسوري ومهارات ما قبل القراءة والحساب"
 },
 "Eating together with good manners": {
  "id": "Makan bersama dengan adab yang baik",
  "ar": "الأكل معًا بآداب حسنة"
 },
 "Little STEAM / English Time": {
  "id": "STEAM Cilik / English Time",
  "ar": "STEAM الصغير / وقت الإنجليزية"
 },
 "Experiments, projects, and language": {
  "id": "Eksperimen, proyek, dan bahasa",
  "ar": "تجارب ومشاريع ولغة"
 },
 "Dhuhr Prayer Practice": {
  "id": "Latihan Salat Zuhur",
  "ar": "التدرّب على صلاة الظهر"
 },
 "Wudu and simple prayer practice": {
  "id": "Wudu dan latihan salat sederhana",
  "ar": "الوضوء والتدرّب على الصلاة البسيطة"
 },
 "Reflection & Home Time": {
  "id": "Refleksi & Pulang",
  "ar": "التأمّل والعودة إلى البيت"
 },
 "Sharing stories and the du'a for going home": {
  "id": "Berbagi cerita dan doa pulang",
  "ar": "مشاركة القصص ودعاء العودة إلى البيت"
 },
 "Smart Classrooms": {
  "id": "Kelas Pintar",
  "ar": "صفوف ذكية"
 },
 "Interactive technology, smart boards, and age-appropriate collaborative tools in a warm classroom that feels like home.": {
  "id": "Teknologi interaktif, papan pintar, dan alat kolaboratif sesuai usia di kelas hangat yang terasa seperti rumah.",
  "ar": "تقنيات تفاعلية وسبورات ذكية وأدوات تعاونية مناسبة للعمر في صف دافئ يشبه البيت."
 },
 "Library & Reading Centre": {
  "id": "Perpustakaan & Pusat Membaca",
  "ar": "المكتبة ومركز القراءة"
 },
 "English, Arabic, and Indonesian books, cosy reading corners, and regular literacy programmes.": {
  "id": "Buku berbahasa Inggris, Arab, dan Indonesia, pojok baca yang nyaman, serta program literasi rutin.",
  "ar": "كتب بالإنجليزية والعربية والإندونيسية، وزوايا قراءة مريحة، وبرامج منتظمة لمحو الأمية القرائية."
 },
 "STEAM & Science Laboratory": {
  "id": "Laboratorium STEAM & Sains",
  "ar": "مختبر STEAM والعلوم"
 },
 "Hands-on experiments and creative projects, where curiosity becomes discovery.": {
  "id": "Eksperimen langsung dan proyek kreatif, tempat rasa ingin tahu menjadi penemuan.",
  "ar": "تجارب عملية ومشاريع إبداعية يتحوّل فيها الفضول إلى اكتشاف."
 },
 "Outdoor Playground & Gymnastics": {
  "id": "Taman Bermain Luar & Senam",
  "ar": "الملعب الخارجي والجمباز"
 },
 "Spacious, safe play areas plus a gymnastics studio for balance, coordination, and strength.": {
  "id": "Area bermain yang luas dan aman, plus studio senam untuk melatih keseimbangan, koordinasi, dan kekuatan.",
  "ar": "مساحات لعب واسعة وآمنة، إضافةً إلى صالة جمباز لتنمية التوازن والتناسق والقوة."
 },
 "Swimming Pool": {
  "id": "Kolam Renang",
  "ar": "حوض السباحة"
 },
 "A safe, supervised pool for physical development and water safety education.": {
  "id": "Kolam yang aman dan diawasi untuk perkembangan fisik dan edukasi keselamatan di air.",
  "ar": "حوض آمن تحت الإشراف للنمو البدني والتوعية بالسلامة المائية."
 },
 "Health Care Centre, Air-Conditioning & 24-Hour CCTV": {
  "id": "Health Care Centre, AC & CCTV 24 Jam",
  "ar": "مركز الرعاية الصحية والتكييف وكاميرات مراقبة على مدار الساعة"
 },
 "Qualified nurses on site, fully air-conditioned learning spaces, and CCTV covering every area of the school.": {
  "id": "Perawat bersertifikat di sekolah, ruang belajar ber-AC penuh, dan CCTV di setiap area sekolah.",
  "ar": "ممرّضون مؤهّلون في المدرسة، وقاعات تعلّم مكيّفة بالكامل، وكاميرات مراقبة تغطي كل أرجاء المدرسة."
 },
 "Building blocks with our teacher": {
  "id": "Menyusun balok bersama guru",
  "ar": "البناء بالمكعّبات مع معلّمتنا"
 },
 "Egg-carton crafts": {
  "id": "Prakarya dari karton telur",
  "ar": "أعمال يدوية من علب البيض"
 },
 "Little doctors at play": {
  "id": "Bermain dokter-dokteran",
  "ar": "أطباء صغار يلعبون"
 },
 "Watering the garden": {
  "id": "Menyiram kebun",
  "ar": "سقي الحديقة"
 },
 "Fun at the playground": {
  "id": "Seru di taman bermain",
  "ar": "مرح في الملعب"
 },
 "Brave in the water": {
  "id": "Berani di air",
  "ar": "شجعان في الماء"
 },
 "Little science experiments": {
  "id": "Eksperimen sains cilik",
  "ar": "تجارب علمية صغيرة"
 },
 "Confident to ask in class": {
  "id": "Percaya diri bertanya di kelas",
  "ar": "واثق في طرح الأسئلة في الصف"
 },
 "Admissions 2027/2028": {
  "id": "Pendaftaran 2027/2028",
  "ar": "القبول للعام الدراسي 2027/2028"
 },
 "Ready to Experience JACOS Firsthand?": {
  "id": "Siap Merasakan Langsung Pengalaman Belajar di JACOS?",
  "ar": "هل أنت مستعد لخوض تجربة جاكوس عن قرب؟"
 },
 "Schedule a Private School Tour or Free Trial Class for Preschool, Kindergarten, or Primary School.": {
  "id": "Jadwalkan Tur Sekolah Privat atau Kelas Percobaan Gratis untuk jenjang Prasekolah, TK, atau Sekolah Dasar (SD).",
  "ar": "احجز جولة مدرسية خاصة أو حصة تجريبية مجانية للمرحلة التمهيدية أو رياض الأطفال أو المرحلة الابتدائية."
 },
 "WhatsApp Admissions": {
  "id": "WhatsApp Admisi",
  "ar": "واتساب قسم القبول"
 },
 "Explore Programs": {
  "id": "Jelajahi Program",
  "ar": "استكشف البرامج"
 },
 "JAKARTA": {
  "id": "JAKARTA",
  "ar": "JAKARTA"
 },
 "COSMOPOLITE": {
  "id": "COSMOPOLITE",
  "ar": "COSMOPOLITE"
 },
 "ISLAMIC SCHOOL": {
  "id": "ISLAMIC SCHOOL",
  "ar": "ISLAMIC SCHOOL"
 },
 "World Class Islamic School": {
  "id": "Sekolah Islam Berkelas Dunia",
  "ar": "مدرسة إسلامية عالمية المستوى"
 },
 "Homepage": {
  "id": "Beranda",
  "ar": "الصفحة الرئيسية"
 },
 "Home Showcase": {
  "id": "Sorotan Utama",
  "ar": "العرض الرئيسي"
 },
 "JACOS": {
  "id": "JACOS",
  "ar": "جاكوس (JACOS)"
 },
 "Visionaries": {
  "id": "Tokoh Visioner Kami",
  "ar": "قادتنا وأصحاب الرؤية"
 },
 "Individuality": {
  "id": "Keunikan Individu",
  "ar": "التفرد والتميز"
 },
 "Educational Stages": {
  "id": "Tahapan Pendidikan",
  "ar": "المراحل التعليمية"
 },
 "Preschool P1 & P2 (2.5 – 4 Years)": {
  "id": "Prasekolah P1 & P2 (2.5 – 4 Tahun)",
  "ar": "المرحلة التمهيدية P1 و P2 (2.5 – 4 سنوات)"
 },
 "Kindergarten K1 & K2 (4 – 6 Years)": {
  "id": "TK / Kindergarten K1 & K2 (4 – 6 Tahun)",
  "ar": "رياض الأطفال K1 و K2 (4 – 6 سنوات)"
 },
 "Primary School (Grades 1 – 6)": {
  "id": "Sekolah Dasar (Kelas 1 – 6)",
  "ar": "المرحلة الابتدائية (الصفوف 1 – 6)"
 },
 "Contact Us": {
  "id": "Hubungi Kami",
  "ar": "اتصل بنا"
 },
 "admission@jacos.id": {
  "id": "admission@jacos.id",
  "ar": "admission@jacos.id"
 },
 "jacos.sch.id": {
  "id": "jacos.sch.id",
  "ar": "jacos.sch.id"
 },
 "© 2026 Jakarta Cosmopolite Islamic School (JACOS). All Rights Reserved.": {
  "id": "© 2026 Jakarta Cosmopolite Islamic School (JACOS). Hak Cipta Dilindungi.",
  "ar": "© 2026 مدرسة جاكرتا كوزموبوليت الإسلامية (JACOS). جميع الحقوق محفوظة."
 },
 "JACOS 2026 Identity System:": {
  "id": "Sistem Identitas JACOS 2026:",
  "ar": "نظام هوية جاكوس 2026:"
 },
 "— Nurturing Faith, Building Character, and Inspiring Joyful Learning. Progressive • Islamic • International • Academic • Clean.": {
  "id": "— Menumbuhkan Iman, Membangun Karakter, dan Menginspirasi Pembelajaran yang Menyenangkan. Progresif • Islami • Internasional • Akademis • Bersih.",
  "ar": "— غرس الإيمان، بناء الشخصية، وإلهام التعلم الممتع. تقدمية • إسلامية • دولية • أكاديمية • نظيفة."
 },
 "Welcome to JACOS": {
  "id": "Selamat Datang di JACOS",
  "ar": "مرحباً بكم في مدرسة جاكوس"
 },
 "5 Core Programs": {
  "id": "5 Program Inti",
  "ar": "5 برامج أساسية"
 },
 "Our Visionaries": {
  "id": "Para Tokoh Visioner Kami",
  "ar": "قادتنا وأصحاب الرؤية"
 },
 "Jl. Swadaya Raya No.2, RT.8/RW.1, Duren Sawit, Kec. Duren Sawit, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13440": {
  "id": "Jl. Swadaya Raya No.2, RT.8/RW.1, Duren Sawit, Kec. Duren Sawit, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13440",
  "ar": "شارع سوادايا رايا رقم 2، دورين ساويت، شرق جاكرتا، جاكرتا 13440",
  "en": "Jl. Swadaya Raya No.2, RT.8/RW.1, Duren Sawit, East Jakarta, DKI Jakarta 13440"
 },
 "Jl. Swadaya Raya No.17, RT.8/RW.1, Duren Sawit, Kec. Duren Sawit, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13440": {
  "id": "Jl. Swadaya Raya No.17, RT.8/RW.1, Duren Sawit, Kec. Duren Sawit, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13440",
  "ar": "شارع سوادايا رايا رقم 17، دورين ساويت، شرق جاكرتا، جاكرتا 13440",
  "en": "Jl. Swadaya Raya No.17, RT.8/RW.1, Duren Sawit, East Jakarta, DKI Jakarta 13440"
 },
 "Kindergarten children having lunch together with their teacher in a sunlit classroom": {
  "id": "Anak-anak TK makan siang bersama guru mereka di kelas yang terang disinari matahari",
  "ar": "أطفال الروضة يتناولون الغداء مع معلّمتهم في صف مشمس"
 }
};
    const JUDUL_HERO = {"id": "Rumah Kedua bagi <span class=\"sorot\">Pembelajar Cilik</span>", "ar": "بيتٌ ثانٍ <span class=\"sorot\">لمتعلّمينا الصغار</span>"};
    const BALIK = {};
    Object.entries(JACOS_PAGE_DICT).forEach(([en, t]) => { ['en', 'id', 'ar'].forEach((l) => { if (t[l]) BALIK[t[l]] = BALIK[t[l]] || en; }); });
    const ATRIBUT = ['alt', 'aria-label', 'title', 'placeholder'];
    const rapikan = (s) => s.replace(/\s+/g, ' ').trim();
    function cariTerjemahan(teks, lang) {
      const k = rapikan(teks);
      if (!k) return null;
      const en = JACOS_PAGE_DICT[k] ? k : BALIK[k];
      if (!en) return null;
      return JACOS_PAGE_DICT[en][lang] || en;
    }
    let bahasaAktif = 'en';
    let judulDiubah = false;
    function terjemahkanHalaman(lang) {
      const tolak = 'script, style, svg, #main-navbar, #judul-hero';
      const w = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
        acceptNode: (n) => (!n.parentElement || n.parentElement.closest(tolak)) ? NodeFilter.FILTER_REJECT : NodeFilter.FILTER_ACCEPT
      });
      for (let n; (n = w.nextNode());) {
        const t = cariTerjemahan(n.nodeValue, lang);
        if (t == null) continue;
        const baru = n.nodeValue.match(/^\s*/)[0] + t + n.nodeValue.match(/\s*$/)[0];
        if (n.nodeValue !== baru) n.nodeValue = baru;
      }
      document.querySelectorAll(ATRIBUT.map((a) => '[' + a + ']').join(',')).forEach((el) => {
        if (el.closest('#main-navbar')) return;
        ATRIBUT.forEach((a) => {
          const v = el.getAttribute(a);
          if (v == null) return;
          const t = cariTerjemahan(v, lang);
          if (t != null && t !== v) el.setAttribute(a, t);
        });
      });
      const h1 = document.getElementById('judul-hero');
      if (h1 && (lang !== 'en' || judulDiubah)) {
        h1.innerHTML = lang === 'en' ? window.JUDUL_HERO_EN : JUDUL_HERO[lang];
        judulDiubah = true;
      }
    }

    function setJacosLanguage(lang) {
      if (!['en', 'id', 'ar'].includes(lang)) lang = 'en';
      bahasaAktif = lang;
      localStorage.setItem('jacos_lang', lang);
      document.documentElement.setAttribute('lang', lang);
      mainNavbar.setAttribute('data-lang', lang);
      document.getElementById('current-lang-flag').innerHTML = JACOS_FLAGS[lang];
      document.getElementById('current-lang-code').textContent = lang.toUpperCase();
      document.querySelectorAll('.lang-option').forEach(b => b.classList.toggle('active-lang', b.getAttribute('data-lang-opt') === lang));
      document.querySelectorAll('#main-navbar [data-i18n]').forEach(el => {
        const t = JACOS_I18N_KEYS[el.getAttribute('data-i18n')];
        if (t && t[lang]) el.textContent = t[lang];
      });
      terjemahkanHalaman(lang);
      pengamatBahasa.takeRecords();
      document.getElementById('lang-dropdown-menu').classList.add('hidden');
      // headings that shrink to fit and the curved timelines re-measure on resize
      window.dispatchEvent(new Event('resize'));
    }
    window.setJacosLanguage = setJacosLanguage;

    // Content the page builds with JavaScript (schedule, facilities, carousel copies) follows the language too
    let jedaBahasa = null;
    const pengamatBahasa = new MutationObserver(() => {
      clearTimeout(jedaBahasa);
      jedaBahasa = setTimeout(() => { terjemahkanHalaman(bahasaAktif); pengamatBahasa.takeRecords(); }, 40);
    });
    pengamatBahasa.observe(document.body, { childList: true, subtree: true, characterData: true });

    document.addEventListener('click', (e) => {
      const c = document.getElementById('lang-switcher-container');
      const d = document.getElementById('lang-dropdown-menu');
      if (c && d && !c.contains(e.target)) d.classList.add('hidden');
    });
    document.addEventListener('DOMContentLoaded', () => setJacosLanguage(localStorage.getItem('jacos_lang') || 'en'));

    // 3. Reveal elements on scroll
    const pengamat = new IntersectionObserver((entri) => {
      entri.forEach((e) => {
        if (e.isIntersecting) { e.target.classList.add('tampil'); pengamat.unobserve(e.target); }
      });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal').forEach((el, i) => {
      el.style.transitionDelay = ((i % 3) * 0.08) + 's';
      pengamat.observe(el);
    });

    // 4. Daily schedule (sample, adjust to the official schedule)
    const jadwal = {
      preschool: [
        ['07.30', 'Welcome', 'Greetings, health check, and free play'],
        ['08.00', 'Morning Circle', "Morning du'a, songs, and greeting friends"],
        ['08.30', "Qur'an & Daily Du'a", "Short surahs and everyday du'a"],
        ['09.00', 'Sensory Play', 'Exploring textures, colours, and sounds'],
        ['09.45', 'Snack Time', 'Eating together while learning mealtime manners'],
        ['10.15', 'Outdoor Play', 'Gross motor play at the playground'],
        ['10.45', 'Story Time & Home Time', 'Stories with Jebee & Jeboo']
      ],
      kindergarten: [
        ['07.15', 'Welcome & Morning Exercise', 'Greetings, morning exercise, and getting ready'],
        ['07.45', 'Morning Circle', "Du'a, murajaah, and today's theme story"],
        ['08.15', 'Juz 30 Tahfiz', 'Memorisation and the Hijaiyah letters'],
        ['09.00', 'Learning Centres', 'Montessori, pre-literacy, and pre-numeracy'],
        ['09.45', 'Snack Time', 'Eating together with good manners'],
        ['10.15', 'Little STEAM / English Time', 'Experiments, projects, and language'],
        ['11.15', 'Dhuhr Prayer Practice', 'Wudu and simple prayer practice'],
        ['11.45', 'Reflection & Home Time', "Sharing stories and the du'a for going home"]
      ]
    };

    const linimasa = document.getElementById('linimasa');
    const linimasaWrap = document.querySelector('.linimasa-wrap');
    const linimasaPath = document.getElementById('linimasa-path');
    const linimasaTitik = document.getElementById('linimasa-titik');
    const hariImg = document.getElementById('hari-img');
    const hariKet = document.getElementById('hari-keterangan');
    const kurangiGerak = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let jenisAktif = 'preschool';
    let tokenFoto = 0;

    function gantiFoto(f, langsung) {
      const t = ++tokenFoto;
      const pasang = () => {
        if (t !== tokenFoto) return;
        hariImg.style.objectPosition = f.pos || '50% 50%';
        hariImg.alt = f.alt;
        if (hariImg.getAttribute('src') !== f.src) hariImg.src = f.src;
        const tampil = () => { if (t === tokenFoto) hariImg.classList.remove('memudar'); };
        if (hariImg.complete) tampil(); else hariImg.onload = tampil;
      };
      if (langsung || kurangiGerak()) { hariImg.classList.remove('memudar'); pasang(); return; }
      hariImg.classList.add('memudar');
      setTimeout(pasang, 200);
    }

    function pilihAktivitas(i, langsung) {
      const tombol = [...linimasa.querySelectorAll('.aktivitas')];
      tombol.forEach((b, j) => b.setAttribute('aria-pressed', j === i ? 'true' : 'false'));
      [...linimasaTitik.children].forEach((c, j) => { c.classList.toggle('aktif', j === i); c.setAttribute('r', j === i ? 9 : 7); });
    }

    // One continuous dashed path: markers alternate left/right inside the narrow path column
    function gambarLinimasa() {
      const gaya = getComputedStyle(linimasaWrap);
      const kolom = parseFloat(gaya.getPropertyValue('--kolom-jalur')) || 44;
      const ayun = parseFloat(gaya.getPropertyValue('--ayun')) || 9;
      // offsetTop ignores the entrance animation transform, so markers stay on their rows
      // measured relative to the timeline wrapper, so any transform on the wrapper cancels out
      const w = linimasaWrap.getBoundingClientRect();
      const titik = [...linimasa.querySelectorAll('.aktivitas')].map((b, i) => {
        const r = b.getBoundingClientRect();
        return [
          Math.round(r.left - w.left + kolom / 2 + (i % 2 ? ayun : -ayun)),
          Math.round(r.top - w.top + 23)
        ];
      });
      let d = '';
      titik.forEach(([x, y], i) => {
        if (i === 0) { d = 'M' + x + ' ' + y; return; }
        const [x0, y0] = titik[i - 1];
        const my = (y0 + y) / 2;
        d += ' C' + x0 + ' ' + my + ' ' + x + ' ' + my + ' ' + x + ' ' + y;   // smooth S-curve
      });
      linimasaPath.setAttribute('d', d);
      const aktif = [...linimasa.querySelectorAll('.aktivitas')].findIndex((b) => b.getAttribute('aria-pressed') === 'true');
      linimasaTitik.innerHTML = titik.map(([x, y], i) =>
        '<circle cx="' + x + '" cy="' + y + '" r="' + (i === aktif ? 9 : 7) + '"' + (i === aktif ? ' class="aktif"' : '') + '></circle>').join('');
    }

    // One photo per level (Preschool / Kindergarten)
    const fotoJenjang = {
      preschool: { src: '{{ asset('Asset/Preschool/pk-f94ff0757f.webp') }}', alt: 'Smiling Preschool children and their teachers at a snack table in class', pos: '50% 50%' },
      kindergarten: { src: '{{ asset('Asset/Preschool/pk-6fd6176d60.webp') }}', alt: 'Kindergarten children having lunch together with their teacher in a sunlit classroom', pos: '50% 50%' }
    };
    let fotoPertama = true;

    function tampilJadwal(jenis) {
      jenisAktif = jenis;
      gantiFoto(fotoJenjang[jenis], fotoPertama); fotoPertama = false;
      linimasa.innerHTML = '';
      jadwal[jenis].forEach(([jam, judul, ket], i) => {
        const li = document.createElement('li');
        li.style.animationDelay = (i * 0.06) + 's';
        li.innerHTML = '<button type="button" class="aktivitas" aria-pressed="false"><span class="penanda" aria-hidden="true"></span><time></time><span class="teks"><b></b><span class="ket"></span></span></button>';
        li.querySelector('time').textContent = jam;
        li.querySelector('b').textContent = judul;
        li.querySelector('.ket').textContent = ket;
        li.querySelector('button').addEventListener('click', () => pilihAktivitas(i));
        linimasa.appendChild(li);
      });
      gambarLinimasa();
      pilihAktivitas(0);          // first activity is selected by default and on every level change
    }

    // Up/Down arrows move between activities
    linimasa.addEventListener('keydown', (e) => {
      if (e.key !== 'ArrowDown' && e.key !== 'ArrowUp') return;
      const tombol = [...linimasa.querySelectorAll('.aktivitas')];
      const i = tombol.indexOf(document.activeElement);
      if (i < 0) return;
      e.preventDefault();
      const j = Math.min(tombol.length - 1, Math.max(0, i + (e.key === 'ArrowDown' ? 1 : -1)));
      tombol[j].focus();
    });

    document.querySelectorAll('.tab-jenjang button').forEach((b) => {
      b.addEventListener('click', () => {
        document.querySelectorAll('.tab-jenjang button').forEach((x) => { x.classList.remove('aktif'); x.setAttribute('aria-selected', 'false'); });
        b.classList.add('aktif');
        b.setAttribute('aria-selected', 'true');
        tampilJadwal(b.dataset.jadwal);
      });
    });

    // Keep the path aligned when text wraps (resize, fonts loading)
    if ('ResizeObserver' in window) new ResizeObserver(gambarLinimasa).observe(linimasa);
    else window.addEventListener('resize', gambarLinimasa);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(gambarLinimasa);
    tampilJadwal('preschool');

    // 5. Facilities with filter (from the JACOS brochure: World-Class Facilities)
    const A = 'https://jacos.sch.id/Asset/';
    const B = 'assets/brosur/';
    const FOTO_B = {
      'berkebun.jpg': '{{ asset('Asset/Preschool/pk-e1e485acbd.webp') }}',
      'eksperimen-sains.jpg': '{{ asset('Asset/Preschool/pk-bc84e7b4f4.webp') }}',
      'kelas-balok.jpg': '{{ asset('Asset/Preschool/pk-0d280522e2.webp') }}',
      'kelas-ceria.jpg': '{{ asset('Asset/Preschool/pk-7044020c0b.webp') }}',
      'kolam-renang.jpg': '{{ asset('Asset/Preschool/pk-dfab515691.webp') }}',
      'merawat-boneka.jpg': '{{ asset('Asset/Preschool/pk-341a8a5900.webp') }}',
      'prakarya-ulat.jpg': '{{ asset('Asset/Preschool/pk-fd4351d45a.webp') }}',
      'taman-ayunan.jpg': '{{ asset('Asset/Preschool/pk-7989223ffe.webp') }}',
    };
    const ruang = [
      { k: 'belajar', foto: FOTO_B['kelas-ceria.jpg'], tag: 'Learning', judul: 'Smart Classrooms', ket: 'Interactive technology, smart boards, and age-appropriate collaborative tools in a warm classroom that feels like home.' },
      { k: 'membaca', foto: '{{ asset('Asset/Preschool/pk-3380d85526.webp') }}', penuh: true, tag: 'Reading', judul: 'Library & Reading Centre', ket: 'English, Arabic, and Indonesian books, cosy reading corners, and regular literacy programmes.' },
      { k: 'aktivitas', foto: FOTO_B['eksperimen-sains.jpg'], tag: 'Activities', judul: 'STEAM & Science Laboratory', ket: 'Hands-on experiments and creative projects, where curiosity becomes discovery.' },
      { k: 'outdoor', foto: '{{ asset('Asset/Preschool/pk-f2abaa23d1.webp') }}', tag: 'Outdoor', judul: 'Outdoor Playground & Gymnastics', ket: 'Spacious, safe play areas plus a gymnastics studio for balance, coordination, and strength.' },
      { k: 'outdoor', foto: '{{ asset('Asset/Preschool/pk-1d6b78ee78.webp') }}', tag: 'Outdoor', judul: 'Swimming Pool', ket: 'A safe, supervised pool for physical development and water safety education.' },
      { k: 'keamanan', foto: '{{ asset('Asset/Preschool/pk-6bf0011305.webp') }}', penuh: true, tag: 'Safety', judul: 'Health Care Centre, Air-Conditioning & 24-Hour CCTV', ket: 'Qualified nurses on site, fully air-conditioned learning spaces, and CCTV covering every area of the school.' }
    ];
    const ruangGrid = document.getElementById('ruang-grid');
    function tampilRuang(f) {
      ruangGrid.innerHTML = '';
      ruang.filter((r) => f === 'semua' || r.k === f).forEach((r, i) => {
        const el = document.createElement('article');
        el.className = 'ruang';
        el.style.animation = 'muncul 0.45s ease-out both';
        el.style.animationDelay = (i * 0.07) + 's';
        el.innerHTML = '<div class="gambar ' + (r.penuh ? 'penuh' : 'utuh') + '"><img loading="lazy"></div><div class="isi"><span class="tag"></span><h3></h3><p></p></div>';
        el.querySelector('.gambar').style.setProperty('--bg', 'url("' + r.foto + '")');
        el.querySelector('img').src = r.foto;
        el.querySelector('img').alt = r.judul;
        el.querySelector('.tag').textContent = r.tag;
        el.querySelector('h3').textContent = r.judul;
        el.querySelector('p').textContent = r.ket;
        ruangGrid.appendChild(el);
      });
    }
    document.querySelectorAll('#filter button').forEach((b) => {
      b.addEventListener('click', () => {
        document.querySelectorAll('#filter button').forEach((x) => x.classList.remove('aktif'));
        b.classList.add('aktif');
        tampilRuang(b.dataset.f);
      });
    });
    tampilRuang('semua');

    // 5b. Scrolling photo gallery (duplicated for a seamless loop)
    const momen = [
      [FOTO_B['kelas-balok.jpg'], 'Building blocks with our teacher'],
      [FOTO_B['prakarya-ulat.jpg'], 'Egg-carton crafts'],
      [FOTO_B['merawat-boneka.jpg'], 'Little doctors at play'],
      [FOTO_B['berkebun.jpg'], 'Watering the garden'],
      [FOTO_B['taman-ayunan.jpg'], 'Fun at the playground'],
      [FOTO_B['kolam-renang.jpg'], 'Brave in the water'],
      [FOTO_B['eksperimen-sains.jpg'], 'Little science experiments'],
      [FOTO_B['kelas-ceria.jpg'], 'Confident to ask in class']
    ];
    const pita = document.getElementById('pita-foto');
    [...momen, ...momen].forEach(([src, ket], i) => {
      const fig = document.createElement('figure');
      fig.innerHTML = '<img loading="lazy" decoding="async"><figcaption></figcaption>';
      fig.querySelector('img').src = src;
      fig.querySelector('img').alt = i < momen.length ? ket : '';
      fig.querySelector('figcaption').textContent = ket;
      if (i >= momen.length) fig.setAttribute('aria-hidden', 'true');
      pita.appendChild(fig);
    });

    // 5c. School Tour: two embedded YouTube videos (static iframes, no autoplay)
    //     Opened straight from a file (e.g. sent to someone): YouTube can't play inside the page,
    //     so each player becomes a thumbnail that opens the video on YouTube.
    if (location.protocol === 'file:') {
      document.querySelectorAll('.pemutar iframe').forEach((f) => {
        const id = (f.src.match(/embed\/([\w-]+)/) || [])[1];
        if (!id) return;
        const a = document.createElement('a');
        const mulai = (f.src.match(/[?&]start=(\d+)/) || [])[1];
        a.href = 'https://www.youtube.com/watch?v=' + id + (mulai ? '&t=' + mulai + 's' : '');
        a.target = '_blank';
        a.rel = 'noopener';
        a.setAttribute('aria-label', f.title);
        a.style.cssText = 'position:absolute;inset:0;display:block;background:#000';
        a.innerHTML = '<img loading="lazy" decoding="async" alt="" style="width:100%;height:100%;object-fit:cover;display:block;opacity:.92">' +
          '<span aria-hidden="true" style="position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:68px;height:48px;border-radius:12px;background:#FF0000;display:grid;place-items:center;box-shadow:0 6px 20px rgba(0,0,0,.35)">' +
          '<svg width="22" height="22" viewBox="0 0 24 24"><path d="M8 5v14l11-7z" fill="#fff"/></svg></span>';
        a.querySelector('img').src = 'https://i.ytimg.com/vi/' + id + '/hqdefault.jpg';
        f.replaceWith(a);
      });
    }

    // 6. FAQ: only one open at a time
    document.querySelectorAll('.faq details').forEach((d) => {
      d.addEventListener('toggle', () => {
        if (d.open) document.querySelectorAll('.faq details').forEach((x) => { if (x !== d) x.open = false; });
      });
    });

    // 7b. Photo cards: click/tap opens the navy panel; only one card open at a time
    const kartuFoto = [...document.querySelectorAll('.foto-kartu')];
    function aturKartu(kartu, buka) {
      kartu.classList.toggle('terbuka', buka);
      const tombol = kartu.querySelector('.foto-pemicu');
      const judul = kartu.querySelector('.foto-panel h3').textContent;
      tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
      tombol.setAttribute('aria-label', judul + (buka ? ': hide details' : ': show details'));
      kartu.querySelector('.foto-ikon').textContent = buka ? '−' : '+';
    }
    kartuFoto.forEach((kartu) => {
      kartu.querySelector('.foto-pemicu').addEventListener('click', () => {
        const buka = !kartu.classList.contains('terbuka');
        kartuFoto.forEach((k) => { if (k !== kartu) aturKartu(k, false); });
        aturKartu(kartu, buka);
      });
    });

    // 7c. Section headings on one line (desktop): shrink a heading only if it doesn't fit
    const judulSection = [...document.querySelectorAll('section h2')];
    function satuBaris() {
      const desktop = window.matchMedia('(min-width: 861px)').matches;
      judulSection.forEach((h) => {
        h.style.fontSize = '';
        h.classList.toggle('satu-baris', desktop);
        if (!desktop) return;
        let ukuran = parseFloat(getComputedStyle(h).fontSize);
        while (h.scrollWidth > h.clientWidth + 1 && ukuran > 18) {
          ukuran -= 1;
          h.style.fontSize = ukuran + 'px';
        }
      });
    }
    satuBaris();
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(satuBaris);
    let jedaUkur;
    window.addEventListener('resize', () => { clearTimeout(jedaUkur); jedaUkur = setTimeout(satuBaris, 120); });

    // 7d. Admissions timeline: one continuous curved dashed path through the circle centres
    const alur = document.querySelector('.alur');
    const alurPath = document.getElementById('alur-path');
    function gambarJalur() {
      if (!alur || !alurPath) return;
      // offsetLeft/offsetTop ignore the scroll-reveal transform, so positions stay exact
      const titik = [...alur.querySelectorAll('.langkah')].map((l) => {
        const b = l.querySelector('.bulat');
        return [l.offsetLeft + b.offsetLeft + b.offsetWidth / 2, l.offsetTop + b.offsetTop + b.offsetHeight / 2];
      });
      let d = 'M' + titik[0][0] + ' ' + titik[0][1];
      for (let i = 1; i < titik.length; i++) {
        const [x0, y0] = titik[i - 1];
        const [x1, y1] = titik[i];
        if (Math.abs(x1 - x0) > Math.abs(y1 - y0)) {
          // Desktop: smooth S-curve, flat at each circle centre
          const mx = (x0 + x1) / 2;
          d += ' C' + mx + ' ' + y0 + ' ' + mx + ' ' + y1 + ' ' + x1 + ' ' + y1;
        } else {
          // Mobile: gentle sway between stacked circles
          const my = (y0 + y1) / 2;
          const ayun = (i % 2 ? 1 : -1) * 14;
          d += ' C' + (x0 + ayun) + ' ' + my + ' ' + (x1 + ayun) + ' ' + my + ' ' + x1 + ' ' + y1;
        }
      }
      alurPath.setAttribute('d', d);
    }
    gambarJalur();
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(gambarJalur);
    let jedaJalur;
    window.addEventListener('resize', () => { clearTimeout(jedaJalur); jedaJalur = setTimeout(gambarJalur, 120); });

    // 7e. Our Programs carousel: seamless loop in both directions, manual only (no autoplay).
    //     The 6 real cards are cloned 2× on each side; whenever the carousel comes to rest it is
    //     silently re-centred onto the identical middle copy, so it never reaches an end.
    const karosel = document.getElementById('karosel-program');
    const navKarosel = [...document.querySelectorAll('.karosel-nav')];
    if (karosel) {
      const asli = [...karosel.children];
      const N = asli.length;
      const SALINAN = 2;                       // copies on each side
      const buatSalinan = () => asli.map((k) => {
        const c = k.cloneNode(true);
        c.setAttribute('aria-hidden', 'true');
        c.inert = true;
        c.querySelectorAll('img').forEach((i) => { i.alt = ''; i.loading = 'eager'; });
        return c;
      });
      for (let s = 0; s < SALINAN; s++) {
        karosel.prepend(...buatSalinan());
        karosel.append(...buatSalinan());
      }
      const semua = () => [...karosel.children];
      const awalTengah = SALINAN * N;          // index of the first real card
      const posisi = (i) => semua()[i].offsetLeft - semua()[0].offsetLeft;
      const langkah = () => posisi(1) - posisi(0);
      const indeksSekarang = () => Math.round(karosel.scrollLeft / langkah());
      const halus = () => !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      let target = null;                        // card index we are animating to
      let disentuh = false;

      function lompatInstan(i) {
        // identical content at both positions → no visible change
        karosel.style.scrollSnapType = 'none';
        karosel.scrollLeft = posisi(i);
        void karosel.offsetWidth;
        karosel.style.scrollSnapType = '';
      }
      function kembaliKeTengah() {
        if (disentuh) return;
        const i = indeksSekarang();
        const tengah = awalTengah + (((i - awalTengah) % N) + N) % N;
        if (i !== tengah) lompatInstan(tengah);
        target = null;
      }
      function geser(arah) {
        let dari = target !== null ? target : indeksSekarang();
        let ke = dari + arah;
        // keep plenty of room on both sides before animating
        if (ke < N || ke > semua().length - 1 - N) {
          const geserSet = ke < N ? N : -N;
          karosel.style.scrollSnapType = 'none';
          karosel.scrollLeft += geserSet * langkah();
          dari += geserSet; ke += geserSet;
        }
        target = ke;
        karosel.style.scrollSnapType = 'none';   // let the smooth scroll land exactly on the card
        karosel.scrollTo({ left: posisi(ke), behavior: halus() ? 'smooth' : 'auto' });
      }

      navKarosel.forEach((b) => { b.disabled = false; b.addEventListener('click', () => geser(Number(b.dataset.arah))); });
      karosel.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') { e.preventDefault(); geser(e.key === 'ArrowRight' ? 1 : -1); }
      });

      // When scrolling stops (buttons, swipe, trackpad): restore snapping and re-centre
      let jedaDiam;
      function saatDiam() {
        karosel.style.scrollSnapType = '';
        kembaliKeTengah();
      }
      karosel.addEventListener('scroll', () => { clearTimeout(jedaDiam); jedaDiam = setTimeout(saatDiam, 160); }, { passive: true });
      karosel.addEventListener('touchstart', () => { disentuh = true; target = null; }, { passive: true });
      karosel.addEventListener('touchend', () => { disentuh = false; clearTimeout(jedaDiam); jedaDiam = setTimeout(saatDiam, 160); }, { passive: true });
      karosel.addEventListener('wheel', () => { target = null; }, { passive: true });

      // Start on the first real card ("Confident Starters"); keep the same card after resizing
      let kartuAktif = 0;
      const simpanKartu = () => { kartuAktif = ((indeksSekarang() - awalTengah) % N + N) % N; };
      lompatInstan(awalTengah);
      karosel.addEventListener('scroll', simpanKartu, { passive: true });
      window.addEventListener('resize', () => { lompatInstan(awalTengah + kartuAktif); });
    }
  </script>
<script>
    /* Revisi 1: indikator slider flip cards (mobile) */
    (function () {
      const grid = document.querySelector('.flip-grid');
      const titik = document.querySelectorAll('.flip-titik span');
      if (!grid || !titik.length) return;
      const kartu = [...grid.querySelectorAll('.foto-kartu')];
      let jeda;
      grid.addEventListener('scroll', () => {
        cancelAnimationFrame(jeda);
        jeda = requestAnimationFrame(() => {
          const tengah = grid.getBoundingClientRect().left + grid.clientWidth / 2;
          let idx = 0, jarak = Infinity;
          kartu.forEach((k, i) => {
            const r = k.getBoundingClientRect();
            const d = Math.abs(r.left + r.width / 2 - tengah);
            if (d < jarak) { jarak = d; idx = i; }
          });
          titik.forEach((t, i) => t.classList.toggle('aktif', i === idx));
        });
      }, { passive: true });
    })();
  </script>
@include('partials.wa-float', ['waText' => "Assalamu'alaikum JACOS, saya ingin bertanya mengenai Preschool & Kindergarten."])
</body>

</html>