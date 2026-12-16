@php
    $setting = $screening->screeningSetting ?? \App\Models\ScreeningSetting::current();
    $batchTitle = $setting?->title ?? 'Observasi Kesiapan Belajar';
    $eventDate = $setting?->event_date_text
        ?: ($setting?->event_date ? \Carbon\Carbon::parse($setting->event_date)->locale('id')->translatedFormat('l, d F Y') : '-');
    $location = $setting?->location_text ?? 'Gedung Preschool & Kindergarten, JACOS';

    $isPrimary = str_contains((string) $screening->target_level, 'Primary School');
    $scheduleInfo = $isPrimary
        ? ($setting?->box_b_primary_info ?: $screening->session_schedule)
        : ($setting?->box_b_preschool_info ?: $screening->session_schedule);

    $importantNote = $setting?->box_b_important_note;
    $rules = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) ($setting?->box_d_rules ?? '')))));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Observasi Kesiapan Belajar JACOS</title>
</head>
<body style="margin:0;padding:24px;background-color:#F4F5F8;font-family:Arial,Helvetica,sans-serif;color:#1E293B;">
    <div style="max-width:620px;margin:0 auto;background-color:#FFFFFF;border-radius:16px;overflow:hidden;border:2px solid #FFD225;box-shadow:0 10px 25px rgba(47,49,129,0.1);">

        <div style="background-color:#2F3181;background:linear-gradient(135deg,#2F3181,#0D72B5);padding:28px 24px;text-align:center;color:#FFFFFF;">
            <span style="display:inline-block;padding:4px 12px;border-radius:999px;background-color:#FFD225;color:#2F3181;font-size:11px;font-weight:bold;text-transform:uppercase;letter-spacing:1px;">
                Tahun Ajaran 2027/2028
            </span>
            <h2 style="margin:12px 0 4px;font-size:20px;">Observasi Kesiapan Belajar Calon Murid Baru</h2>
            <p style="margin:0;font-size:13px;opacity:0.9;">Jakarta Cosmopolite Islamic School (JACOS)</p>
        </div>

        <div style="padding:28px 24px;">
            <p style="margin-top:0;">Assalamu'alaikum warahmatullahi wabarakatuh, <strong>{{ $screening->parent_name }}</strong>,</p>
            <p style="font-size:14px;line-height:1.6;color:#475569;">
                Terima kasih telah mengisi formulir konfirmasi kehadiran <strong>Observasi Kesiapan Belajar Calon Murid Baru JACOS Tahun Ajaran 2027/2028</strong>. Berikut adalah ringkasan data konfirmasi Anda:
            </p>

            <div style="background-color:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:18px;margin:20px 0;">
                <p style="margin:6px 0;font-size:14px;">
                    <strong>Kode Konfirmasi:</strong>
                    <span style="color:#0D72B5;font-size:16px;font-weight:bold;">{{ $screening->confirmation_code }}</span>
                </p>
                <p style="margin:6px 0;font-size:14px;"><strong>Gelombang Screening:</strong> {{ $batchTitle }}</p>
                <p style="margin:6px 0;font-size:14px;"><strong>Nama Calon Murid:</strong> {{ $screening->student_name }}</p>
                <p style="margin:6px 0;font-size:14px;"><strong>Jenjang yang Dituju:</strong> {{ $screening->target_level }}</p>
                <p style="margin:6px 0;font-size:14px;"><strong>Status Kehadiran:</strong>
                    <span style="background:{{ $screening->attendance_status === 'Hadir' ? '#DCFCE7' : '#FEE2E2' }};color:{{ $screening->attendance_status === 'Hadir' ? '#166534' : '#991B1B' }};padding:2px 8px;border-radius:6px;font-weight:bold;">
                        {{ $screening->attendance_status === 'Hadir' ? "Hadir ({$eventDate})" : 'Berhalangan Hadir' }}
                    </span>
                </p>

                @if($screening->attendance_status === 'Hadir')
                    <hr style="border:0;border-top:1px solid #E2E8F0;margin:12px 0;">
                    <p style="margin:6px 0;font-size:13px;"><strong>Hari / Tanggal:</strong> {{ $eventDate }}</p>
                    <p style="margin:6px 0;font-size:13px;line-height:1.5;">
                        <strong>Informasi Jadwal ({{ $isPrimary ? 'Primary School' : 'Preschool & Kindergarten' }}):</strong><br>
                        {!! nl2br(e($scheduleInfo)) !!}
                    </p>
                    <p style="margin:6px 0;font-size:13px;"><strong>Lokasi:</strong> {{ $location }}</p>
                    @if(!empty($screening->special_notes))
                        <p style="margin:6px 0;font-size:13px;"><strong>Catatan Khusus Anak:</strong> {{ $screening->special_notes }}</p>
                    @endif
                @else
                    <hr style="border:0;border-top:1px solid #E2E8F0;margin:12px 0;">
                    <p style="margin:6px 0;font-size:13px;"><strong>Alasan Berhalangan Hadir:</strong> {{ $screening->absence_reason }}</p>
                @endif
            </div>

            @if($screening->attendance_status === 'Hadir')
                @if(!empty($importantNote))
                    <div style="background-color:#EFF6FF;border:1px solid #BFDBFE;border-radius:12px;padding:12px 14px;margin-bottom:14px;font-size:12px;color:#1E3A8A;line-height:1.5;">
                        <strong>Penting:</strong> {{ $importantNote }}
                    </div>
                @endif

                <div style="background-color:#FFFBEB;border:1px solid #FDE68A;border-radius:12px;padding:14px;font-size:12px;color:#92400E;line-height:1.5;">
                    <strong>Pengingat Persiapan Peserta:</strong>
                    <ul style="margin:6px 0 0;padding-left:18px;">
                        @if(count($rules) > 0)
                            @foreach($rules as $rule)
                                @php $parts = explode(':', $rule, 2); @endphp
                                <li style="margin-bottom:4px;">
                                    @if(count($parts) === 2)
                                        <strong>{{ trim($parts[0]) }}:</strong> {{ trim($parts[1]) }}
                                    @else
                                        {{ $rule }}
                                    @endif
                                </li>
                            @endforeach
                        @else
                            <li style="margin-bottom:4px;">Wajib hadir <strong>30 menit sebelum</strong> jadwal observasi masing-masing.</li>
                            <li style="margin-bottom:4px;">Mengenakan pakaian yang sopan, rapi, dan nyaman untuk beraktivitas.</li>
                            <li style="margin-bottom:4px;">Wajib membawa botol atau tumbler berisi air minum.</li>
                            <li>Khusus peserta <strong>Primary School Grade 1</strong> wajib membawa pensil/pulpen serta penghapus pribadi.</li>
                        @endif
                    </ul>
                </div>
            @endif

            <p style="margin-top:24px;margin-bottom:0;font-size:14px;">
                Wassalamu'alaikum warahmatullahi wabarakatuh,<br>
                <strong style="color:#2F3181;">Tim Admisi &amp; Psikolog JACOS</strong>
            </p>
        </div>
    </div>
</body>
</html>
