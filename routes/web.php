<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use App\Models\IndividualityProfile;
use App\Models\Program;
use App\Models\News;
use App\Models\Vacancy;
use App\Models\AdmissionSetting;
use App\Models\WebsiteAnalytic;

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
    // Menampilkan semua berita diurutkan dari yang terbaru
    $articles = \App\Models\News::latest('created_at')->get();
    return view('news-all', compact('articles'));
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