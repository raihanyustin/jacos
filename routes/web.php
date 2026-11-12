<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Mail\OpenHouseTicketMail;
use App\Mail\ScreeningConfirmationMail;
use App\Models\IndividualityProfile;
use App\Models\Program;
use App\Models\News;
use App\Models\Vacancy;
use App\Models\AdmissionSetting;
use App\Models\WebsiteAnalytic;
use App\Models\Merchandise;
use App\Models\OpenHouseSession;
use App\Models\OpenHouseBooking;
use App\Models\StudentScreening;

if (!function_exists('jacos_img')) {
    function jacos_img($path, $fallback = '') {
        if (!$path) return $fallback;
        return str_starts_with($path, 'http') || str_starts_with($path, 'Asset/')
            ? asset($path)
            : asset('storage/' . $path);
    }
}

if (!function_exists('jacos_track_page')) {
    function jacos_track_page(string $pageName, string $pagePath) {
        try {
            if (Schema::hasTable('website_analytics')) {
                WebsiteAnalytic::create([
                    'event_type' => 'page_view',
                    'page_name'  => $pageName,
                    'page_path'  => $pagePath,
                    'ip_address' => request()->ip(),
                ]);
            }
        } catch (\Throwable $e) {
            // Abaikan jika tabel belum dimigrasi
        }
    }
}

// Endpoint AJAX untuk mencatat klik tombol "Apply Now" dan "Contact Us"
Route::post('/track-analytic-event', function (Request $request) {
    if (Schema::hasTable('website_analytics')) {
        WebsiteAnalytic::create([
            'event_type'  => 'button_click',
            'page_name'   => $request->input('page_name', 'Website'),
            'page_path'   => $request->input('page_path', '/'),
            'button_name' => $request->input('button_name', 'Apply Now'),
            'ip_address'  => $request->ip(),
        ]);
    }
    return response()->json(['status' => 'ok']);
})->name('track.analytic');

Route::get('/', function () {
    jacos_track_page('Homepage', '/');
    IndividualityProfile::syncTopTenActive();

    $profiles = IndividualityProfile::where('is_active', true)
        ->orderBy('sort_order', 'asc')
        ->take(10)
        ->get()
        ->map(fn ($p) => [
            'name'  => $p->name,
            'tag'   => $p->tag,
            'shape' => $p->shape,
            'grade' => ($p->role_type === 'Teacher' ? '[Teacher] ' : '') . $p->grade,
            'img'   => jacos_img($p->image, 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=700&q=80'),
            'story' => $p->story,
        ])->values();

    return view('homepage', compact('profiles'));
})->name('home');
Route::get('/Homepage', fn () => redirect()->route('home'));

Route::get('/celebrating-individuality', function (Request $request) {
    if (!$request->ajax() && !$request->wantsJson()) {
        jacos_track_page('Celebrating Individuality', '/celebrating-individuality');
    }

    $paginator = IndividualityProfile::orderBy('sort_order', 'asc')
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    $items = collect($paginator->items())->map(fn ($p) => [
        'id'         => $p->id,
        'sort_order' => $p->sort_order,
        'name'       => $p->name,
        'role_type'  => $p->role_type,
        'tag'        => $p->tag,
        'shape'      => $p->shape,
        'grade'      => $p->grade,
        'is_active'  => $p->is_active,
        'img'        => jacos_img($p->image, 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=700&q=80'),
        'story'      => $p->story,
    ])->values();

    if ($request->ajax() || $request->wantsJson()) {
        return response()->json([
            'data'          => $items,
            'next_page_url' => $paginator->nextPageUrl(),
            'has_more'      => $paginator->hasMorePages(),
        ]);
    }

    return view('individuality', [
        'initialProfiles' => $items,
        'hasMore'         => $paginator->hasMorePages(),
        'totalCount'      => $paginator->total(),
    ]);
})->name('individuality');
Route::get('/CelebratingIndividuality', fn () => redirect()->route('individuality'));

Route::get('/programs', function () {
    jacos_track_page('Programs', '/programs');
    $programs = Program::orderBy('sort_order')->get();
    return view('programs', compact('programs'));
})->name('programs');
Route::get('/Programs', fn () => redirect()->route('programs'));

Route::get('/news', function () {
    jacos_track_page('News', '/news');
    $featuredNews = News::where('is_featured', true)->latest('published_at')->first()
                    ?? News::latest('published_at')->first();
    $articles = News::latest('published_at')->get();
    return view('news', compact('featuredNews', 'articles'));
})->name('news');
Route::get('/News', fn () => redirect()->route('news'));

Route::get('/career', function () {
    jacos_track_page('Career', '/career');
    $vacancies = Vacancy::where('is_active', true)->latest()->get();
    return view('career', compact('vacancies'));
})->name('career');
Route::get('/Career', fn () => redirect()->route('career'));

Route::get('/admission', function () {
    $modelClass = class_exists(\App\Models\Admission::class)
        ? \App\Models\Admission::class
        : \App\Models\AdmissionSetting::class;

    $admission = $modelClass::latest('id')->first();

    return view('admission', compact('admission'));
})->name('admission');
Route::get('/Admission', fn () => redirect()->route('admission'));

Route::get('/news/all', function () {
    $allNews = Schema::hasTable('news')
        ? News::latest()->get()
        : collect();

    return view('news-all', compact('allNews'));
})->name('news.all');

// 1. Route untuk Preschool & Kindergarten
Route::get('/preschool-kindergarten', function () {
    if (view()->exists('preschool-kindergarten')) {
        return view('preschool-kindergarten');
    }
    return redirect('/preschool-kindergarten');
})->name('programs.preschool');

// 2. Route untuk Primary School
Route::get('/primary-school', function () {
    if (view()->exists('primary-school')) {
        return view('primary-school');
    }
    return redirect('/primary-school');
})->name('programs.primary');

Route::get('/maintenance-preview', function () {
    return view('errors.503');
});

Route::get('/merchandise', function () {
    $merchandises = Schema::hasTable('merchandises')
        ? Merchandise::where('is_active', true)->latest()->orderByDesc('id')->get()
        : collect();

    return view('merchandise', compact('merchandises'));
})->name('merchandise');

Route::get('/open-house', function () {
    $sessions = Schema::hasTable('open_house_sessions')
        ? OpenHouseSession::where('is_active', true)->orderBy('event_date', 'asc')->get()
        : collect();

    return view('open-house', compact('sessions'));
})->name('open-house');

// --- 1. ROUTE POST BOOKING (Dengan Auto-Append Excel/CSV) ---
Route::post('/open-house/book', function (Request $request) {
    $validated = $request->validate([
        'open_house_session_id' => 'required|exists:open_house_sessions,id',
        'parent_name'           => 'required|string|max:255',
        'whatsapp'              => 'required|string|max:30',
        'email'                 => 'required|email|max:255',
        'student_name'          => 'required|string|max:255',
        'target_level'          => 'required|string|max:100',
        'seats_count'           => 'required|in:1,2',
        'notes'                 => 'nullable|string|max:500',
    ]);

    $session = OpenHouseSession::findOrFail($validated['open_house_session_id']);
    $seatsCount = (int) $validated['seats_count'];

    if ($session->remaining_seats < $seatsCount) {
        return back()->withErrors(['seats_count' => "Maaf, sisa kuota tinggal {$session->remaining_seats} orang."])->withInput();
    }

    $bookingCode = 'OH-JACOS-' . strtoupper(substr(uniqid(), -5));

    $booking = OpenHouseBooking::create([
        'open_house_session_id' => $session->id,
        'booking_code'          => $bookingCode,
        'parent_name'           => $validated['parent_name'],
        'whatsapp'              => $validated['whatsapp'],
        'email'                 => $validated['email'],
        'student_name'          => $validated['student_name'],
        'target_level'          => $validated['target_level'],
        'seat_numbers'          => $seatsCount . ' Orang',
        'seats_count'           => $seatsCount,
        'status'                => 'Confirmed',
        'notes'                 => $validated['notes'] ?? null,
    ]);

    // --- AUTO-APPEND KE FILE EXCEL/CSV ---
    $csvRow = sprintf(
        '"%s","%s","%s","%s","%s","%s","%s","%s","%s"',
        $booking->booking_code,
        $booking->parent_name,
        $booking->whatsapp,
        $booking->email,
        $booking->student_name,
        $booking->target_level,
        $booking->seats_count,
        $booking->status,
        $booking->created_at->format('Y-m-d H:i:s')
    );
    Storage::disk('local')->append("open_house/rekap_sesi_{$session->id}.csv", $csvRow);

    // Kirim Email
    $emailSent = false;
    try {
        Mail::to($booking->email)->send(new OpenHouseTicketMail($booking));
        $emailSent = true;
    } catch (\Throwable $e) {
        Log::error('Gagal mengirim email: ' . $e->getMessage());
    }

    return redirect()->route('open-house')->with('booking_success', [
        'booking_code' => $booking->booking_code,
        'session_name' => $session->title,
        'event_date'   => $session->event_date->translatedFormat('l, d F Y'),
        'event_time'   => $session->event_time,
        'location'     => $session->location,
        'parent_name'  => $booking->parent_name,
        'email'        => $booking->email,
        'student_name' => $booking->student_name,
        'target_level' => $booking->target_level,
        'seats_count'  => $booking->seats_count,
    ]);
})->name('open-house.book');


// --- 2. ROUTE DOWNLOAD PDF E-TICKET ---
Route::get('/open-house/ticket/{booking_code}/pdf', function ($booking_code) {
    $booking = OpenHouseBooking::with('session')->where('booking_code', $booking_code)->firstOrFail();
    
    // Generate PDF menggunakan view khusus
    $pdf = Pdf::loadView('pdf.e-ticket', compact('booking'));
    
    // Unduh file langsung
    return $pdf->download("JACOS_ETicket_{$booking_code}.pdf");
})->name('open-house.ticket.pdf');

// 1. Halaman Utama Screening Siswa (Menampilkan Sisa Kuota Sesi di Bagian F)
Route::get('/screening', function () {
    $sessionsQuota = StudentScreening::getSessionsQuotaStatus();
    return view('screening', compact('sessionsQuota'));
})->name('screening');

// 2. Route Download Excel (.xls) untuk Admin Filament
Route::get('/admin/screening/export-excel', function () {
    $records = StudentScreening::latest()->get();
    $filename = 'Data_Observasi_Siswa_JACOS_' . now()->format('Y-m-d_His') . '.xls';

    $headers = [
        'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
        'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        'Cache-Control'       => 'max-age=0',
    ];

    $callback = function () use ($records) {
        echo "\xEF\xBB\xBF"; // UTF-8 BOM agar karakter terbaca rapi di Microsoft Excel
        echo '<table border="1">';
        echo '<thead style="background-color:#2F3181;color:#FFFFFF;font-weight:bold;">';
        echo '<tr>
                <th>No</th>
                <th>Kode Konfirmasi</th>
                <th>Nama Lengkap Calon Murid</th>
                <th>Jenjang yang Dituju (2027/2028)</th>
                <th>Jadwal / Sesi Observasi</th>
                <th>Nama Lengkap Orang Tua/Wali</th>
                <th>Nomor WhatsApp</th>
                <th>Alamat Email</th>
                <th>Status Kehadiran (21 Nov 2026)</th>
                <th>Informasi Khusus Psikolog</th>
                <th>Persetujuan Observasi</th>
                <th>Alasan Berhalangan Hadir</th>
                <th>Waktu Konfirmasi</th>
              </tr>';
        echo '</thead><tbody>';

        foreach ($records as $index => $row) {
            echo '<tr>';
            echo '<td>' . ($index + 1) . '</td>';
            echo '<td>' . e($row->confirmation_code) . '</td>';
            echo '<td>' . e($row->student_name) . '</td>';
            echo '<td>' . e($row->target_level) . '</td>';
            echo '<td>' . e($row->selected_session ?? $row->session_schedule) . '</td>';
            echo '<td>' . e($row->parent_name) . '</td>';
            echo '<td>' . e($row->whatsapp) . '</td>';
            echo '<td>' . e($row->email) . '</td>';
            echo '<td>' . e($row->attendance_status) . '</td>';
            echo '<td>' . e($row->special_notes ?: '-') . '</td>';
            echo '<td>' . ($row->observation_consent ? 'Ya, Setuju' : '-') . '</td>';
            echo '<td>' . e($row->absence_reason ?: '-') . '</td>';
            echo '<td>' . optional($row->created_at)->format('d/m/Y H:i') . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
    };

    return response()->stream($callback, 200, $headers);
})->middleware(['web', 'auth'])->name('screening.export.excel');

// 3. Proses Submit Konfirmasi Kehadiran Observasi
Route::post('/screening/confirm', function (Request $request) {
    $validated = $request->validate([
        'student_name'        => 'required|string|max:255',
        'target_level'        => 'required|in:Preschool 1 (P1),Preschool 2 (P2),Kindergarten 1 (K1),Kindergarten 2 (K2),Primary School Grade 1,Primary School Grade 4',
        'selected_session'    => 'nullable|string|max:255',
        'parent_name'         => 'required|string|max:255',
        'whatsapp'            => 'required|string|max:30',
        'email'               => 'required|email|max:255',
        'attendance_status'   => 'required|in:Hadir,Tidak Hadir',
        'special_notes'       => 'nullable|string|max:1000',
        'observation_consent' => 'required_if:attendance_status,Hadir|accepted',
        'absence_reason'      => 'required_if:attendance_status,Tidak Hadir|nullable|string|max:1000',
        'statement_confirmed' => 'required|accepted',
    ], [
        'observation_consent.required_if' => 'Anda wajib menyetujui kotak Persetujuan Observasi apabila anak hadir.',
        'observation_consent.accepted'    => 'Anda wajib mencentang Persetujuan Observasi.',
        'absence_reason.required_if'      => 'Mohon sampaikan alasan apabila anak berhalangan hadir.',
        'statement_confirmed.accepted'    => 'Anda wajib mencentang Pernyataan Konfirmasi.',
    ]);

    $isPrimary = str_contains($validated['target_level'], 'Primary School');
    $chosenSession = null;

    if ($validated['attendance_status'] === 'Hadir') {
        if ($isPrimary) {
            $chosenSession = 'Sesi 1 Primary (08.00-10.00 WIB)';
        } else {
            $chosenSession = $validated['selected_session'] ?? null;
            $quotaMap = StudentScreening::getSessionsQuotaStatus();

            if (empty($chosenSession) || !isset($quotaMap[$chosenSession])) {
                return back()->withErrors([
                    'selected_session' => 'Silakan pilih salah satu Sesi Observasi (Sesi 1 s.d. Sesi 7) pada formulir.'
                ])->withInput();
            }

            if ($quotaMap[$chosenSession]['is_full']) {
                return back()->withErrors([
                    'selected_session' => "Maaf, kuota untuk {$chosenSession} sudah penuh (5/5). Silakan pilih sesi lainnya yang masih tersedia."
                ])->withInput();
            }
        }
    } else {
        $chosenSession = 'Berhalangan Hadir';
    }

    $confirmationCode = 'OBS-JACOS-' . strtoupper(substr(uniqid(), -5));

    // Simpan ke Database (Langsung masuk ke Admin Filament)
    $screening = StudentScreening::create([
        'confirmation_code'   => $confirmationCode,
        'student_name'        => $validated['student_name'],
        'target_level'        => $validated['target_level'],
        'selected_session'    => $chosenSession,
        'parent_name'         => $validated['parent_name'],
        'whatsapp'            => $validated['whatsapp'],
        'email'               => $validated['email'],
        'attendance_status'   => $validated['attendance_status'],
        'special_notes'       => $validated['attendance_status'] === 'Hadir' ? ($validated['special_notes'] ?? null) : null,
        'observation_consent' => $validated['attendance_status'] === 'Hadir',
        'absence_reason'      => $validated['attendance_status'] === 'Tidak Hadir' ? ($validated['absence_reason'] ?? null) : null,
        'statement_confirmed' => true,
    ]);

    // Kirim Email Otomatis ke Orang Tua
    $emailSent = false;
    try {
        Mail::to($screening->email)->send(new ScreeningConfirmationMail($screening));
        $emailSent = true;
    } catch (\Throwable $e) {
        Log::error('Gagal mengirim email Konfirmasi Observasi: ' . $e->getMessage());
    }

    // Susun Pesan WhatsApp Otomatis
    $statusText = $screening->attendance_status === 'Hadir'
        ? "Ya, hadir sesuai jadwal (Sabtu, 21 November 2026)"
        : "Tidak, berhalangan hadir";

    $extraDetail = $screening->attendance_status === 'Hadir'
        ? "• *Sesi Observasi:* {$screening->selected_session}\n• *Catatan Khusus:* " . ($screening->special_notes ?: '-')
        : "• *Alasan Berhalangan:* " . ($screening->absence_reason ?: '-');

    $waMessage = "Assalamu'alaikum Tim Admisi JACOS,\n\n"
        . "Saya telah mengisi *Konfirmasi Kehadiran Observasi Kesiapan Belajar Calon Murid Baru JACOS (TA 2027/2028)*:\n\n"
        . "• *Kode Konfirmasi:* {$screening->confirmation_code}\n"
        . "• *Nama Calon Murid:* {$screening->student_name}\n"
        . "• *Jenjang Dituju:* {$screening->target_level}\n"
        . "• *Nama Orang Tua/Wali:* {$screening->parent_name}\n"
        . "• *No. WhatsApp:* {$screening->whatsapp}\n"
        . "• *Email:* {$screening->email}\n"
        . "• *Konfirmasi Kehadiran:* {$statusText}\n"
        . "{$extraDetail}\n\n"
        . "Terima kasih.";

    $whatsappUrl = 'https://wa.me/6282140000477?text=' . urlencode($waMessage);

    return redirect()->route('screening')->with('screening_success', [
        'confirmation_code' => $screening->confirmation_code,
        'student_name'      => $screening->student_name,
        'target_level'      => $screening->target_level,
        'selected_session'  => $screening->selected_session,
        'parent_name'       => $screening->parent_name,
        'whatsapp'          => $screening->whatsapp,
        'email'             => $screening->email,
        'attendance_status' => $screening->attendance_status,
        'session_schedule'  => $screening->session_schedule,
        'email_sent'        => $emailSent,
        'whatsapp_url'      => $whatsappUrl,
    ]);
})->name('screening.confirm'); 

// 1. Route untuk halaman Connect (Hubungi Kami)
Route::get('/connect', function () {
    return view('connect');
})->name('connect');

// 2. Route untuk halaman Primary Admissions (Pendaftaran SD)
Route::get('/admission/primary', function () {
    return view('primary-admissions');
})->name('admission.primary');

// 3. Route untuk halaman Kindergarten Admissions (Pendaftaran TK)
Route::get('/admission/kindergarten', function () {
    return view('kindergarten-admissions');
})->name('admission.kindergarten');