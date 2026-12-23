<?php

use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\PromotionController;
use App\Models\Project;
use App\Models\Promotion;
use Illuminate\Support\Facades\Route;

// Клиентская часть
Route::get('/', function () {
    $projects = Project::where('is_active', true)
        ->orderByDesc('is_featured')
        ->latest('published_at')
        ->take(3)
        ->get();

    return view('pages.art-medica.home', compact('projects'));
})->name('home');

Route::get('/promotions', function () {
    $promotions = Promotion::where('is_active', true)
        ->latest('published_at')
        ->paginate(4);

    return view('pages.art-medica.promotions.index', compact('promotions'));
})->name('promotions.index');

Route::get('/promotions/{slug}', function (string $slug) {
    $promotion = Promotion::where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

    $otherPromotions = Promotion::where('is_active', true)
        ->where('id', '!=', $promotion->id)
        ->latest('published_at')
        ->take(2)
        ->get();

    return view('pages.art-medica.promotions.show', compact('promotion', 'otherPromotions'));
})->name('promotions.show');

Route::get('/projects', function () {
    $projects = Project::where('is_active', true)
        ->orderByDesc('is_featured')
        ->latest('published_at')
        ->get();

    return view('pages.art-medica.projects', compact('projects'));
})->name('projects');

Route::view('/about', 'pages.art-medica.about')->name('about');
Route::view('/contacts', 'pages.art-medica.contacts')->name('contacts');
Route::view('/documents', 'pages.art-medica.documents')->name('documents');
Route::view('/faq', 'pages.art-medica.faq')->name('faq');

Route::view('/services', 'pages.art-medica.services.index')->name('services.index');
Route::view('/services/{section}', 'pages.art-medica.services.section')->name('services.section');
Route::view('/services/{section}/{category}', 'pages.art-medica.services.category')->name('services.category');

// Админ-панель (CRUD для 2 сущностей: Акции и Проекты)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/promotions')->name('dashboard');
    Route::resource('promotions', PromotionController::class)->except(['show']);
    Route::resource('projects', ProjectController::class)->except(['show']);
});

require __DIR__ . '/settings.php';
