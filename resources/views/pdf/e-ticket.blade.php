<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Ticket Open House - {{ $booking->booking_code }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; margin: 0; padding: 20px; }
        .ticket-container { border: 2px dashed #0D72B5; border-radius: 15px; padding: 30px; max-width: 100%; margin: 0 auto; position: relative; }
        .header { text-align: center; border-bottom: 2px solid #FFD225; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { color: #2F3181; margin: 0; font-size: 24px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; font-size: 14px; color: #666; }
        .booking-code { text-align: center; background-color: #2F3181; color: #FFD225; padding: 10px; border-radius: 8px; font-size: 20px; font-weight: bold; margin-bottom: 25px; letter-spacing: 2px; }
        .details-table { width: 100%; border-collapse: collapse; }
        .details-table td { padding: 10px 0; border-bottom: 1px solid #eee; vertical-align: top; }
        .details-table td:first-child { font-weight: bold; color: #555; width: 35%; }
        .details-table td:last-child { font-weight: bold; color: #2F3181; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #888; }
    </style>
</head>
<body>
    <div class="ticket-container">
        <div class="header">
            <h1>Official E-Ticket Open House</h1>
            <p>Jakarta Cosmopolite Islamic School (JACOS)</p>
        </div>

        <div class="booking-code">
            {{ $booking->booking_code }}
        </div>

        <table class="details-table">
            <tr>
                <td>Sesi Acara</td>
                <td>{{ $booking->session->title }}</td>
            </tr>
            <tr>
                <td>Tanggal & Waktu</td>
                <td>{{ $booking->session->event_date->translatedFormat('l, d F Y') }}<br>{{ $booking->session->event_time }}</td>
            </tr>
            <tr>
                <td>Lokasi</td>
                <td>{{ $booking->session->location }}</td>
            </tr>
            <tr>
                <td>Nama Orang Tua</td>
                <td>{{ $booking->parent_name }}</td>
            </tr>
            <tr>
                <td>Nama Calon Siswa</td>
                <td>{{ $booking->student_name }} ({{ $booking->target_level }})</td>
            </tr>
            <tr>
                <td>Jumlah Kehadiran</td>
                <td style="color: #0D72B5; font-size: 16px;">{{ $booking->seats_count }} Orang</td>
            </tr>
        </table>

        <div class="footer">
            <p>Harap tunjukkan E-Ticket ini saat registrasi ulang di lokasi acara.</p>
            <p>Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
        </div>
    </div>
</body>
</html>