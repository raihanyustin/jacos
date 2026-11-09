<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Mail;
use App\Mail\OpenHouseTicketMail;
use App\Models\IndividualityProfile;
use App\Models\Program;
use App\Models\News;
use App\Models\Vacancy;
use App\Models\AdmissionSetting;
use App\Models\WebsiteAnalytic;
use App\Models\Merchandise;
use App\Models\OpenHouseSession;
use App\Models\OpenHouseBooking;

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