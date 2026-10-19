<?php

use Illuminate\Support\Facades\Route;
use App\Models\Program;
use App\Models\News;
use App\Models\Vacancy;
use App\Models\Applicant;

Route::get('/', fn () => view('homepage'))->name('home');
Route::get('/Homepage', fn () => redirect()->route('home'));

Route::get('/programs', function () {
    $programs = Program::orderBy('sort_order')->get();
    return view('programs', compact('programs'));
})->name('programs');
Route::get('/Programs', fn () => redirect()->route('programs'));

Route::get('/news', function () {
    $featuredNews = News::where('is_featured', true)->latest('published_at')->first()
                    ?? News::latest('published_at')->first();
    $articles = News::latest('published_at')->get();
    return view('news', compact('featuredNews', 'articles'));
})->name('news');
Route::get('/News', fn () => redirect()->route('news'));

Route::get('/career', function () {
    $vacancies = Vacancy::where('is_active', true)->latest()->get();
    return view('career', compact('vacancies'));
})->name('career');
Route::get('/Career', fn () => redirect()->route('career'));

Route::get('/admission', function () {
    return view('admission');
})->name('admission');
Route::get('/Admission', fn () => redirect()->route('admission'));