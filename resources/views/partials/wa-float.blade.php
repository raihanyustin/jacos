{{-- Tombol WhatsApp melayang (CHAT US). Dipakai di semua halaman publik.
     Opsional: @include('partials.wa-float', ['waText' => 'pesan pembuka']) --}}
@php
    $waText = $waText ?? "Assalamu'alaikum JACOS, saya ingin bertanya mengenai pendaftaran.";
@endphp
<style>
  .jacos-wa-float {
    position: fixed;
    right: 24px;
    bottom: calc(24px + env(safe-area-inset-bottom, 0px));
    z-index: 45;
    width: 92px;
    height: 92px;
    border-radius: 50%;
    background: #fff;
    border: 2px solid #FFD225;
    display: grid;
    place-items: center;
    text-decoration: none;
    box-shadow: 0 15px 35px rgba(47, 49, 129, 0.22);
    transition: transform 0.25s ease;
  }
  .jacos-wa-float:hover { transform: scale(1.06); }
  .jacos-wa-float i {
    display: grid;
    place-items: center;
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: #FFD225;
    color: #2F3181;
    margin-top: -8px;
  }
  .jacos-wa-float i svg { width: 32px; height: 32px; }
  .jacos-wa-float span {
    position: absolute;
    bottom: 10px;
    font-family: 'Montserrat', 'Segoe UI', system-ui, sans-serif;
    font-size: 7.5px;
    font-weight: 800;
    letter-spacing: 0;
    color: #2F3181;
    white-space: nowrap;
  }
  @media (max-width: 980px) {
    .jacos-wa-float { right: 16px; bottom: calc(16px + env(safe-area-inset-bottom, 0px)); width: 64px; height: 64px; }
    .jacos-wa-float i { width: 46px; height: 46px; margin-top: 0; }
    .jacos-wa-float i svg { width: 26px; height: 26px; }
    .jacos-wa-float span { display: none; }
  }
  @media (prefers-reduced-motion: reduce) {
    .jacos-wa-float { transition: none; }
    .jacos-wa-float:hover { transform: none; }
  }
  @media print { .jacos-wa-float { display: none; } }
</style>
<a class="jacos-wa-float" href="https://wa.me/6282140000477?text={{ rawurlencode($waText) }}" target="_blank" rel="noopener noreferrer"
   aria-label="Chat with Admissions on WhatsApp">
  <i aria-hidden="true"><svg viewBox="0 0 24 24"><path fill="currentColor" d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2Zm5.82 14.01c-.25.69-1.44 1.32-1.99 1.36-.51.05-.99.24-3.33-.69-2.82-1.11-4.6-3.99-4.74-4.18-.14-.18-1.13-1.5-1.13-2.86 0-1.36.71-2.03.97-2.31.25-.28.55-.35.74-.35l.53.01c.17.01.4-.06.62.48.25.6.83 2.06.9 2.21.07.15.12.32.02.51-.09.18-.14.3-.28.46-.14.16-.29.36-.42.48-.14.14-.28.29-.12.57.16.28.72 1.19 1.55 1.93 1.07.95 1.96 1.25 2.24 1.39.28.14.44.12.6-.07.16-.18.69-.81.88-1.09.18-.28.37-.23.62-.14.25.09 1.6.76 1.88.9.28.14.46.21.53.32.07.12.07.67-.18 1.36Z"/></svg></i>
  <span>CHAT US</span>
</a>
