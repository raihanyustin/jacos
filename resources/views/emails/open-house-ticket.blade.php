<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Ticket Open House JACOS</title>
</head>
<body style="margin:0;padding:24px;background-color:#F4F5F8;font-family:Arial,Helvetica,sans-serif;color:#1E293B;">
    <div style="max-width:600px;margin:0 auto;background-color:#FFFFFF;border-radius:16px;overflow:hidden;border:2px solid #FFD225;box-shadow:0 10px 25px rgba(47,49,129,0.1);">
        
        <div style="background:linear-gradient(135deg,#2F3181,#0D72B5);padding:28px 24px;text-align:center;color:#FFFFFF;">
            <span style="display:inline-block;padding:4px 12px;border-radius:999px;background-color:#FFD225;color:#2F3181;font-size:11px;font-weight:bold;text-transform:uppercase;letter-spacing:1px;">
                Official E-Ticket Open House
            </span>
            <h2 style="margin:12px 0 4px;font-size:22px;">Jakarta Cosmopolite Islamic School</h2>
            <p style="margin:0;font-size:13px;opacity:0.9;">Konfirmasi Kehadiran Open House</p>
        </div>

        <div style="padding:28px 24px;">
            <p style="margin-top:0;">Assalamu'alaikum Warahmatullahi Wabarakatuh, <strong>{{ $booking->parent_name }}</strong>,</p>
            <p style="font-size:14px;line-height:1.6;color:#475569;">
                Terima kasih telah melakukan konfirmasi pendaftaran <strong>Open House JACOS</strong>. Berikut adalah rincian E-Ticket kehadiran Anda:
            </p>

            <div style="background-color:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:18px;margin:20px 0;">
                <p style="margin:6px 0;font-size:14px;"><strong>Kode Booking:</strong> <span style="color:#0D72B5;font-size:16px;font-weight:bold;">{{ $booking->booking_code }}</span></p>
                <p style="margin:6px 0;font-size:14px;"><strong>Sesi Open House:</strong> {{ optional($booking->session)->title }}</p>
                <p style="margin:6px 0;font-size:14px;"><strong>Tanggal &amp; Waktu:</strong> {{ optional(optional($booking->session)->event_date)->translatedFormat('l, d F Y') }} ({{ optional($booking->session)->event_time }})</p>
                <p style="margin:6px 0;font-size:14px;"><strong>Lokasi:</strong> {{ optional($booking->session)->location }}</p>
                <hr style="border:0;border-top:1px solid #E2E8F0;margin:12px 0;">
                <p style="margin:6px 0;font-size:14px;"><strong>Jumlah Kehadiran:</strong> <span style="background:#FFD225;color:#2F3181;padding:2px 8px;border-radius:6px;font-weight:bold;">{{ $booking->seats_count }} Orang</span></p>
                <p style="margin:6px 0;font-size:14px;"><strong>Nama Calon Siswa:</strong> {{ $booking->student_name }} ({{ $booking->target_level }})</p>
            </div>

            <p style="font-size:13px;line-height:1.6;color:#64748B;">
                Mohon tunjukkan email E-Ticket ini kepada petugas registrasi saat tiba di kampus JACOS (Jl. Swadaya Raya No.2, Duren Sawit, Jakarta Timur).
            </p>

            <p style="margin-top:24px;margin-bottom:0;font-size:14px;">
                Wassalamu'alaikum Warahmatullahi Wabarakatuh,<br>
                <strong style="color:#2F3181;">Tim Admisi JACOS</strong>
            </p>
        </div>
    </div>
</body>
</html>