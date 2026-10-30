<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Website Analytics JACOS</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1E293B; padding: 20px; }
        .header { border-bottom: 3px solid #0D72B5; padding-bottom: 12px; margin-bottom: 18px; }
        .title { font-size: 16px; font-weight: bold; color: #2F3181; margin: 0; }
        .subtitle { font-size: 12px; font-weight: bold; color: #0D72B5; margin: 4px 0 0 0; }
        .meta { font-size: 10px; color: #64748B; margin-top: 6px; }
        .section-title { font-size: 12px; font-weight: bold; color: #2F3181; margin: 18px 0 8px 0; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        th { background-color: #2F3181; color: #FFFFFF; text-align: left; padding: 7px 10px; font-size: 10px; text-transform: uppercase; }
        td { padding: 7px 10px; border-bottom: 1px solid #CBD5E1; }
        tr:nth-child(even) { background-color: #F8FAFC; }
        .summary-box { width: 100%; margin-bottom: 15px; }
        .footer { margin-top: 24px; text-align: right; font-size: 9px; color: #64748B; border-top: 1px solid #E2E8F0; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <p class="title">JAKARTA COSMOPOLITE ISLAMIC SCHOOL (JACOS)</p>
        <p class="subtitle">Laporan Resmi Website Analytics &amp; Progress Bulanan</p>
        <p class="meta">
            Bulan Berjalan: <strong>{{ $monthLabel }}</strong> &bull;
            Total Kunjungan (Page Views): <strong>{{ number_format($totalPageViews) }} Views</strong> &bull;
            Dicetak Pada: {{ now()->translatedFormat('l, d M Y • H:i:s') }}
        </p>
    </div>

    <div class="section-title">1. Ringkasan Interaksi Tombol CTA</div>
    <table>
        <thead>
            <tr>
                <th>Nama Tombol Interaksi</th>
                <th>Total Klik</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Button Click: Apply Now</strong> (Pendaftaran / Admission)</td>
                <td><strong>{{ number_format($applyNowClicks) }} Clicks</strong></td>
            </tr>
            <tr>
                <td><strong>Button Click: Contact Us</strong> (WhatsApp Hotline)</td>
                <td><strong>{{ number_format($contactUsClicks) }} Clicks</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">2. Popular Pages (Kunjungan Per Halaman)</div>
    <table>
        <thead>
            <tr>
                <th style="width: 10%;">Peringkat</th>
                <th style="width: 60%;">Nama Halaman</th>
                <th style="width: 30%;">Total Page Views</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pageViewsData as $idx => $page)
                <tr>
                    <td>#{{ $idx + 1 }}</td>
                    <td><strong>{{ $page['name'] }}</strong></td>
                    <td>{{ number_format($page['views']) }} views</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">3. Progress Mingguan Dalam Sebulan ({{ $monthLabel }})</div>
    <table>
        <thead>
            <tr>
                <th>Periode Minggu</th>
                <th>Jumlah Traffic (Page Views)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($weeklyProgress as $week)
                <tr>
                    <td>{{ $week['label'] }}</td>
                    <td>{{ number_format($week['views']) }} views</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">4. Riwayat Progress Bulanan (6 Bulan Terakhir)</div>
    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Jumlah Traffic (Page Views)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($monthlySummary as $m)
                <tr>
                    <td>{{ $m['label'] }}</td>
                    <td>{{ number_format($m['views']) }} views</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dokumen Resmi Sistem Manajemen Konten (CMS) Jakarta Cosmopolite Islamic School &copy; {{ date('Y') }}
    </div>
</body>
</html>