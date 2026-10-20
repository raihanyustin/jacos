<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\IndividualityProfile;
use App\Models\Program;
use App\Models\News;
use App\Models\Vacancy;
use App\Models\AdmissionSetting;

if (!function_exists('jacos_img')) {
    function jacos_img($path, $fallback = '') {
        if (!$path) return $fallback;
        return str_starts_with($path, 'http') || str_starts_with($path, 'Asset/')
            ? asset($path)
            : asset('storage/' . $path);
    }
}

// 1. HOMEPAGE: Wajib mengambil 6 data yang aktif berdasarkan urutan 1 - 6
Route::get('/', function () {
    IndividualityProfile::syncTopSixActive();

    $profiles = IndividualityProfile::where('is_active', true)
        ->orderBy('sort_order', 'asc')
        ->take(6)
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
Route::get('/Homepage.html', fn () => redirect()->route('home'));

// 2. HALAMAN CELEBRATING INDIVIDUALITY (SEE MORE): Load 10 data per scroll
Route::get('/celebrating-individuality', function (Request $request) {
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

    // Jika dipanggil saat scroll ke bawah (AJAX Fetch), kembalikan data JSON 10 berikutnya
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

Route::get('/programs', function () {
    $programs = Program::orderBy('sort_order')->get();
    return view('programs', compact('programs'));
})->name('programs');
Route::get('/Programs.html', fn () => redirect()->route('programs'));

Route::get('/news', function () {
    $featuredNews = News::where('is_featured', true)->latest('published_at')->first()
                    ?? News::latest('published_at')->first();
    $articles = News::latest('published_at')->get();
    return view('news', compact('featuredNews', 'articles'));
})->name('news');
Route::get('/News.html', fn () => redirect()->route('news'));

Route::get('/career', function () {
    $vacancies = Vacancy::where('is_active', true)->latest()->get();
    return view('career', compact('vacancies'));
})->name('career');
Route::get('/Career.html', fn () => redirect()->route('career'));

Route::get('/admission', function () {
    $admission = AdmissionSetting::first();
    return view('admission', compact('admission'));
})->name('admission');
Route::get('/Admission.html', fn () => redirect()->route('admission'));