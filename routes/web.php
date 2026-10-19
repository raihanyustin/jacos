<?php

use Illuminate\Support\Facades\Route;
use App\Models\IndividualityProfile;
use App\Models\Program;
use App\Models\News;
use App\Models\Vacancy;
use App\Models\AdmissionSetting;

// Helper agar gambar dari Upload Filament ataupun URL eksternal sama-sama tampil
if (!function_exists('jacos_img')) {
    function jacos_img($path, $fallback = '') {
        if (!$path) return $fallback;
        return str_starts_with($path, 'http') || str_starts_with($path, 'Asset/')
            ? asset($path)
            : asset('storage/' . $path);
    }
}

Route::get('/', function () {
    $profiles = IndividualityProfile::where('is_active', true)
        ->orderBy('sort_order')
        ->get()
        ->map(fn ($p) => [
            'name' => $p->name,
            'tag' => $p->tag,
            'shape' => $p->shape,
            'grade' => ($p->role_type === 'Teacher' ? '[Teacher] ' : '') . $p->grade,
            'img' => jacos_img($p->image, 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=700&q=80'),
            'story' => $p->story,
        ])->values();

    return view('homepage', compact('profiles'));
})->name('home');
Route::get('/Homepage.html', fn () => redirect()->route('home'));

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