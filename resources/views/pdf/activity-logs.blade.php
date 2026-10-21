<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Laporan Activity Logs JACOS' }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1E293B;
            margin: 0;
            padding: 20px;
        }
        .header {
            border-bottom: 3px solid #0D72B5;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .school-title {
            font-size: 16px;
            font-weight: bold;
            color: #2F3181;
            margin: 0;
        }
        .report-subtitle {
            font-size: 12px;
            font-weight: bold;
            color: #0D72B5;
            margin: 4px 0 0 0;
        }
        .meta-info {
            font-size: 10px;
            color: #64748B;
            margin-top: 6px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #2F3181;
            color: #FFFFFF;
            text-align: left;
            padding: 8px 10px;
            font-size: 10px;
            text-transform: uppercase;
        }
        td {
            padding: 8px 10px;
            border-bottom: 1px solid #CBD5E1;
            vertical-align: top;
        }
        tr:nth-child(even) {
            background-color: #F8FAFC;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 9px;
        }
        .footer {
            margin-top: 24px;
            text-align: right;
            font-size: 9px;
            color: #64748B;
            border-top: 1px solid #E2E8F0;
            padding-top: 8px;
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="school-title">JAKARTA COSMOPOLITE ISLAMIC SCHOOL (JACOS)</p>
        <p class="report-subtitle">{{ $title ?? 'Laporan Riwayat Aktivitas Admin (Activity Logs)' }}</p>
        <p class="meta-info">
            Periode Arsip: <strong>{{ $period ?? 'Semua Waktu' }}</strong> &bull;
            Total Aktivitas: <strong>{{ count($logs) }} Data</strong> &bull;
            Dicetak Pada: {{ now()->translatedFormat('l, d M Y • H:i:s') }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 24%;">Hari, Tanggal &amp; Waktu</th>
                <th style="width: 16%;">Nama Admin</th>
                <th style="width: 12%;">Aksi</th>
                <th style="width: 13%;">Modul</th>
                <th style="width: 30%;">Keterangan Aktivitas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $index => $log)
                @php
                    $cleanDesc = preg_replace('/^' . preg_quote($log->admin_name, '/') . '\s+/i', '', $log->description);
                    $cleanDesc = ucfirst($cleanDesc);
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($log->created_at)->translatedFormat('l, d M Y • H:i:s') }}</td>
                    <td><strong>{{ $log->admin_name }}</strong></td>
                    <td>{{ $log->action }}</td>
                    <td>{{ $log->module }}</td>
                    <td>{{ $cleanDesc }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px; color: #94A3B8;">
                        Tidak ada riwayat aktivitas pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen Resmi Sistem Manajemen Konten (CMS) Jakarta Cosmopolite Islamic School &copy; {{ date('Y') }}
    </div>
</body>
</html>