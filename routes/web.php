<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Http\Controllers\NewsArticleController;
use App\Http\Controllers\SitemapController;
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
use App\Models\ScreeningSetting;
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

// Halaman Programs lama sudah diganti menu dropdown Preschool & Primary.
// URL lama (termasuk yang sudah terindeks Google) diarahkan permanen ke bagian jenjang di homepage.
Route::get('/programs', fn () => redirect()->to(url('/') . '#welcome-jacos', 301))->name('programs');
Route::get('/Programs', fn () => redirect()->to(url('/') . '#welcome-jacos', 301));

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

// --- 1. ROUTE POST BOOKING OPEN HOUSE (Child DOB, School, Domicile, Anti Double-Submit & WA Otomatis) ---
Route::post('/open-house/book', function (Request $request) {
    $validated = $request->validate([
        'open_house_session_id' => 'required|exists:open_house_sessions,id',
        'parent_name'           => 'required|string|max:255',
        'whatsapp'              => 'required|string|max:30',
        'email'                 => 'required|email|max:255',
        'student_name'          => 'required|string|max:255',
        'child_dob'             => 'required|date',
        'school'                => 'required|string|max:255',
        'domicile'              => 'required|string|max:255',
        'target_level'          => 'required|string|max:100',
        'seats_count'           => 'required|in:1,2',
        'notes'                 => 'nullable|string|max:500',
    ]);

    // Anti double-submit lapis 1: idempotency token (60 detik)
    $token = $request->input('submission_token');
    if ($token && !Cache::add("oh_submit_{$token}", true, now()->addSeconds(60))) {
        return back()->withErrors([
            'duplicate' => 'Permintaan Anda sedang diproses. Mohon tunggu sebentar dan tidak menekan tombol kirim lebih dari sekali.',
        ]);
    }

    // Anti double-submit lapis 2: cegah data identik masuk 2x dalam 5 menit terakhir
    $recentDuplicate = OpenHouseBooking::where('open_house_session_id', $validated['open_house_session_id'])
        ->where('student_name', $validated['student_name'])
        ->where('email', $validated['email'])
        ->where('created_at', '>=', now()->subMinutes(5))
        ->exists();

    if ($recentDuplicate) {
        return back()->withErrors([
            'duplicate' => 'Pendaftaran untuk siswa tersebut pada sesi ini baru saja tercatat. Silakan cek email Anda untuk E-Ticket.',
        ]);
    }

    $seatsCount = (int) $validated['seats_count'];

    // Anti race-condition: cek kuota & simpan dalam 1 transaksi terkunci
    $result = DB::transaction(function () use ($validated, $seatsCount) {
        $session = OpenHouseSession::lockForUpdate()->findOrFail($validated['open_house_session_id']);

        if ($session->remaining_seats < $seatsCount) {
            return ['error' => "Maaf, sisa kuota tinggal {$session->remaining_seats} orang."];
        }

        $bookingCode = 'OH-JACOS-' . strtoupper(substr(uniqid(), -5));

        $booking = OpenHouseBooking::create([
            'open_house_session_id' => $session->id,
            'booking_code'          => $bookingCode,
            'parent_name'           => $validated['parent_name'],
            'whatsapp'              => $validated['whatsapp'],
            'email'                 => $validated['email'],
            'student_name'          => $validated['student_name'],
            'child_dob'             => $validated['child_dob'],
            'school'                => $validated['school'],
            'domicile'              => $validated['domicile'],
            'target_level'          => $validated['target_level'],
            'seat_numbers'          => $seatsCount . ' Orang',
            'seats_count'           => $seatsCount,
            'status'                => 'Confirmed',
            'notes'                 => $validated['notes'] ?? null,
        ]);

        return ['booking' => $booking, 'session' => $session];
    });

    if (isset($result['error'])) {
        return back()->withErrors(['seats_count' => $result['error']])->withInput();
    }

    $booking = $result['booking'];
    $session = $result['session'];

    // Auto-append ke file CSV rekap sesi
    $escapeCsv = fn ($v) => '"' . str_replace('"', '""', (string) $v) . '"';
    $csvRow = implode(',', array_map($escapeCsv, [
        $booking->booking_code,
        $booking->parent_name,
        $booking->whatsapp,
        $booking->email,
        $booking->student_name,
        $booking->child_dob ? $booking->child_dob->format('Y-m-d') : '-',
        $booking->school ?? '-',
        $booking->domicile ?? '-',
        $booking->target_level,
        $booking->seats_count,
        $booking->status,
        $booking->created_at->format('Y-m-d H:i:s'),
    ]));
    Storage::disk('local')->append("open_house/rekap_sesi_{$session->id}.csv", $csvRow);

    // Kirim Email E-Ticket
    try {
        Mail::to($booking->email)->send(new OpenHouseTicketMail($booking));
    } catch (\Throwable $e) {
        Log::error('Gagal mengirim email Open House: ' . $e->getMessage());
    }

    $dobFormatted = $booking->child_dob ? $booking->child_dob->format('d M Y') : '-';
    $eventDateFormatted = $session->event_date->translatedFormat('l, d F Y');

    // Susun link WhatsApp otomatis
    $waMessage = "Assalamu'alaikum Admin JACOS,\n"
        . "Saya telah mendaftar *JACOS Open House* dengan detail berikut:\n\n"
        . "• *Kode Booking:* {$booking->booking_code}\n"
        . "• *Sesi:* {$session->title}\n"
        . "• *Jadwal:* {$eventDateFormatted} ({$session->event_time})\n"
        . "• *Jumlah Hadir:* {$booking->seats_count} Orang\n"
        . "• *Nama Orang Tua:* {$booking->parent_name}\n"
        . "• *Nama Calon Siswa:* {$booking->student_name}\n"
        . "• *Child's Date of Birth:* {$dobFormatted}\n"
        . "• *School:* {$booking->school}\n"
        . "• *Domicile:* {$booking->domicile}\n"
        . "• *Jenjang:* {$booking->target_level}\n\n"
        . "Mohon konfirmasinya. Terima kasih.";

    $whatsappUrl = 'https://wa.me/6282140000477?text=' . rawurlencode($waMessage);

    return redirect()->route('open-house')->with('booking_success', [
        'booking_code' => $booking->booking_code,
        'session_name' => $session->title,
        'event_date'   => $eventDateFormatted,
        'event_time'   => $session->event_time,
        'location'     => $session->location,
        'parent_name'  => $booking->parent_name,
        'email'        => $booking->email,
        'student_name' => $booking->student_name,
        'child_dob'    => $dobFormatted,
        'school'       => $booking->school,
        'domicile'     => $booking->domicile,
        'target_level' => $booking->target_level,
        'seats_count'  => $booking->seats_count,
        'whatsapp_url' => $whatsappUrl,
    ]);
})->name('open-house.book');

// --- 2. ROUTE DOWNLOAD PDF E-TICKET ---
Route::get('/open-house/ticket/{booking_code}/pdf', function ($booking_code) {
    $booking = OpenHouseBooking::with('session')->where('booking_code', $booking_code)->firstOrFail();

    $pdf = Pdf::loadView('pdf.e-ticket', compact('booking'));

    return $pdf->download("JACOS_ETicket_{$booking_code}.pdf");
})->name('open-house.ticket.pdf');

// =========================================================================
// SCREENING SISWA (MULTI-GELOMBANG / REKAP OTOMATIS / TANPA PILIHAN JAM)
// =========================================================================

// 1. Halaman Utama Screening Siswa (Otomatis mengambil gelombang aktif terbaru)
Route::get('/screening', function () {
    $screeningSetting = ScreeningSetting::current();
    return view('screening', compact('screeningSetting'));
})->name('screening');

// 2. Route Download CSV Rekap Screening untuk Admin Filament
Route::get('/admin/screening/export-excel', function (Request $request) {
    $query = StudentScreening::with('screeningSetting')->latest();

    if ($request->filled('screening_setting_id')) {
        $query->where('screening_setting_id', $request->integer('screening_setting_id'));
    }

    $records = $query->get();
    $filename = 'Data_Observasi_Siswa_JACOS_' . now()->format('Y-m-d_His') . '.csv';

    $headers = [
        'Content-Type'        => 'text/csv; charset=UTF-8',
        'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        'Pragma'              => 'no-cache',
        'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0, max-age=0',
        'Expires'             => '0',
    ];

    $callback = function () use ($records) {
        $handle = fopen('php://output', 'w');
        fwrite($handle, "\xEF\xBB\xBF");

        fputcsv($handle, [
            'No',
            'Gelombang Screening',
            'Tanggal Pelaksanaan',
            'Kode Konfirmasi',
            'Nama Lengkap Calon Murid',
            'Jenjang yang Dituju (2027/2028)',
            'Nama Lengkap Orang Tua/Wali',
            'Nomor WhatsApp',
            'Alamat Email',
            'Status Kehadiran',
            'Informasi Khusus Psikolog',
            'Persetujuan Observasi',
            'Alasan Berhalangan Hadir',
            'Waktu Konfirmasi',
        ]);

        foreach ($records as $index => $row) {
            fputcsv($handle, [
                $index + 1,
                $row->screeningSetting?->title ?? 'Batch Sebelumnya',
                $row->screeningSetting?->event_date_text ?? '-',
                $row->confirmation_code,
                $row->student_name,
                $row->target_level,
                $row->parent_name,
                "'" . $row->whatsapp,
                $row->email,
                $row->attendance_status,
                $row->special_notes ?: '-',
                $row->observation_consent ? 'Ya, Setuju' : '-',
                $row->absence_reason ?: '-',
                optional($row->created_at)->format('d/m/Y H:i'),
            ]);
        }

        fclose($handle);
    };

    return response()->stream($callback, 200, $headers);
})->middleware(['web', 'auth'])->name('screening.export.excel');

// 3. Proses Submit Konfirmasi Kehadiran Observasi (Kuota Terpisah Per Jenjang)
Route::post('/screening/confirm', function (Request $request) {
    $setting = ScreeningSetting::current();

    if (!$setting->is_open) {
        return back()->withErrors([
            'closed' => 'Maaf, formulir konfirmasi observasi saat ini sedang ditutup.',
        ])->withInput();
    }

    $validated = $request->validate([
        'student_name'        => 'required|string|max:255',
        'target_level'        => 'required|in:Preschool & Kindergarten,Primary School Grade 1',
        'parent_name'         => 'required|string|max:255',
        'whatsapp'            => 'required|string|max:30',
        'email'               => [
            'required',
            'email',
            'max:255',
            Rule::unique('student_screenings', 'email')
                ->where(fn ($q) => $q->where('screening_setting_id', $setting->id)),
        ],
        'attendance_status'   => 'required|in:Hadir,Tidak Hadir',
        'special_notes'       => 'nullable|string|max:1000',
        'observation_consent' => 'nullable|accepted_if:attendance_status,Hadir',
        'absence_reason'      => 'required_if:attendance_status,Tidak Hadir|nullable|string|max:1000',
        'statement_confirmed' => 'required|accepted',
    ], [
        'target_level.in'                 => 'Silakan pilih jenjang Preschool & Kindergarten atau Primary School Grade 1.',
        'observation_consent.accepted_if' => 'Anda wajib mencentang Persetujuan Observasi apabila anak hadir.',
        'absence_reason.required_if'      => 'Mohon sampaikan alasan apabila anak berhalangan hadir.',
        'statement_confirmed.accepted'    => 'Anda wajib mencentang Pernyataan Konfirmasi.',
        'email.unique'                    => 'Anda sudah terdaftar pada gelombang screening ini, mohon cek kembali email Anda.',
    ]);

    // Anti double-submit (60 detik)
    $token = $request->input('submission_token');
    if ($token && !Cache::add("screening_submit_{$token}", true, now()->addSeconds(60))) {
        return back()->withErrors([
            'duplicate' => 'Permintaan Anda sedang diproses. Mohon tunggu sebentar dan tidak menekan tombol kirim lebih dari sekali.',
        ]);
    }

    // Cek kuota terpisah per jenjang & simpan dalam transaksi terkunci
    $result = DB::transaction(function () use ($validated, $setting) {
        $lockedSetting = ScreeningSetting::lockForUpdate()->findOrFail($setting->id);

        if (!$lockedSetting->is_open) {
            return ['error' => 'Maaf, pendaftaran observasi baru saja ditutup.'];
        }

        if ($validated['attendance_status'] === 'Hadir' && $lockedSetting->isLevelFull($validated['target_level'])) {
            return ['error' => "Maaf, kuota seat untuk jenjang {$validated['target_level']} pada gelombang ini sudah penuh."];
        }

        $confirmationCode = 'OBS-JACOS-' . strtoupper(substr(uniqid(), -5));

        $screening = StudentScreening::create([
            'screening_setting_id' => $lockedSetting->id,
            'confirmation_code'    => $confirmationCode,
            'student_name'         => $validated['student_name'],
            'target_level'         => $validated['target_level'],
            'selected_session'     => null,
            'parent_name'          => $validated['parent_name'],
            'whatsapp'             => $validated['whatsapp'],
            'email'                => $validated['email'],
            'attendance_status'    => $validated['attendance_status'],
            'special_notes'        => $validated['attendance_status'] === 'Hadir' ? ($validated['special_notes'] ?? null) : null,
            'observation_consent'  => $validated['attendance_status'] === 'Hadir',
            'absence_reason'       => $validated['attendance_status'] === 'Tidak Hadir' ? ($validated['absence_reason'] ?? null) : null,
            'statement_confirmed'  => true,
        ]);

        return ['screening' => $screening, 'setting' => $lockedSetting];
    });

    if (isset($result['error'])) {
        return back()->withErrors(['quota' => $result['error']])->withInput();
    }

    $screening = $result['screening'];
    $activeSetting = $result['setting'];

    // Kirim Email Otomatis ke Orang Tua
    $emailSent = false;
    try {
        Mail::to($screening->email)->send(new ScreeningConfirmationMail($screening));
        $emailSent = true;
    } catch (\Throwable $e) {
        Log::error('Gagal mengirim email Konfirmasi Observasi: ' . $e->getMessage());
    }

    // Susun Pesan WhatsApp Otomatis (mengikuti tanggal dinamis dari Admin)
    $statusText = $screening->attendance_status === 'Hadir'
        ? "Ya, hadir sesuai jadwal ({$activeSetting->event_date_text})"
        : "Tidak, berhalangan hadir";

    $extraDetail = $screening->attendance_status === 'Hadir'
        ? "• *Catatan Khusus:* " . ($screening->special_notes ?: '-')
        : "• *Alasan Berhalangan:* " . ($screening->absence_reason ?: '-');

    $waMessage = "Assalamu'alaikum Tim Admisi JACOS,\n\n"
        . "Saya telah mengisi *Konfirmasi Kehadiran Observasi Kesiapan Belajar Calon Murid Baru JACOS (TA 2027/2028)*:\n\n"
        . "• *Gelombang:* {$activeSetting->title}\n"
        . "• *Kode Konfirmasi:* {$screening->confirmation_code}\n"
        . "• *Nama Calon Murid:* {$screening->student_name}\n"
        . "• *Jenjang Dituju:* {$screening->target_level}\n"
        . "• *Nama Orang Tua/Wali:* {$screening->parent_name}\n"
        . "• *No. WhatsApp:* {$screening->whatsapp}\n"
        . "• *Email:* {$screening->email}\n"
        . "• *Konfirmasi Kehadiran:* {$statusText}\n"
        . "{$extraDetail}\n\n"
        . "Terima kasih.";

    $whatsappUrl = 'https://wa.me/6282140000477?text=' . rawurlencode($waMessage);

    return redirect()->route('screening')->with('screening_success', [
        'confirmation_code' => $screening->confirmation_code,
        'student_name'      => $screening->student_name,
        'target_level'      => $screening->target_level,
        'parent_name'       => $screening->parent_name,
        'whatsapp'          => $screening->whatsapp,
        'email'             => $screening->email,
        'attendance_status' => $screening->attendance_status,
        'email_sent'        => $emailSent,
        'whatsapp_url'      => $whatsappUrl,
    ]);
})->name('screening.confirm');

Route::get('/connect', function () {
    return view('connect');
})->name('connect');

Route::get('/kindergarten-admissions', function () {
    return view('kindergarten-admissions');
})->name('admission.kindergarten');

Route::get('/primary-admissions', function () {
    return view('primary-admissions');
})->name('admission.primary');

Route::get('/primary-thank-you', function () {
    return view('primary-thank-you');
})->name('admission.primary.thankyou');

Route::get('/kindergarten-thank-you', function () {
    return view('kindergarten-thank-you');
})->name('admission.kindergarten.thankyou');

Route::get('/news/{news:slug}', [NewsArticleController::class, 'show'])
    ->where('news', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('news.show');

Route::get('/sitemap-articles.xml', [NewsArticleController::class, 'sitemap'])
    ->name('sitemap.articles');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/sitemap-pages.xml', [SitemapController::class, 'pages'])->name('sitemap.pages');

// =========================================================================
// URL LAMA WORDPRESS (jacos.id/{slug}/ → jacos.sch.id/{slug})
// Artikel lama ada di root domain tanpa /news/. Link ini masih dipakai di isi
// artikel & sudah terindeks Google, jadi diarahkan permanen ke halaman baru.
// Fallback hanya jalan kalau tidak ada route lain yang cocok (aman untuk /admin).
// =========================================================================
Route::fallback(function (Request $request) {
    $path = strtolower(trim($request->path(), '/'));

    // Halaman WordPress lama yang punya padanan di website baru.
    $legacyPages = [
        'profile'         => '/',
        'jacos-admission' => '/admission',
    ];
    if (isset($legacyPages[$path])) {
        return redirect($legacyPages[$path], 301);
    }

    if (preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $path) && Schema::hasTable('news')) {
        // Slug sama persis, atau sama setelah tanda hubung diabaikan
        // (WordPress: "2027-2028mengenal", website baru: "20272028-mengenal").
        $news = News::where('slug', $path)->first()
            ?? News::whereRaw("REPLACE(slug, '-', '') = ?", [str_replace('-', '', $path)])->first();

        if ($news) {
            return redirect($news->page_url, 301);
        }

        // Artikel WordPress lama yang tidak dipindahkan ke website baru.
        $retiredPosts = [
            'boundless-learning-in-an-early-childhood-center-in-shenzen-china',
            'dari-panggung-global-ke-rumah-bangsa-kh-didi-supandi-tegaskan-kepemimpinan-berakar-pada-nilai-indonesia',
            'global-alliance-and-30m-investment-to-transform-ukraines-early-childhood-and-preschool-education',
            'jacos-resmi-diperkenalkan-di-ui-siap-cetak-generasi-berkarakter-global',
            'jakarta-education-summit-2026-perkuat-komitmen-indonesia-sebagai-pusat-ilmu-pengetahuan-pendidikan-karakter-dan-sains-global',
            'jakarta-leadership-summit-innovation-2026',
            'survey-of-teachers-in-pre-primary-education',
        ];
        if (in_array($path, $retiredPosts, true)) {
            return redirect()->route('news', [], 301);
        }
    }

    abort(404);
});