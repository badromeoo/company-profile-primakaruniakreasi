<?php

use App\Http\Controllers\Front\AboutController;
use App\Http\Controllers\Front\BlogController;
use App\Http\Controllers\Front\ClientController;
use App\Http\Controllers\Front\FaqController;
use App\Http\Controllers\Front\HomeController as FrontHomeController;
use App\Http\Controllers\Front\ProjectController;
use App\Http\Controllers\Front\ServiceController;
use App\Http\Controllers\Front\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', FrontHomeController::class)->name('home');

Route::prefix('services')->name('services.')->group(function () {
    Route::get('/', [ServiceController::class, 'index'])->name('index');
    Route::get('{service:slug}', [ServiceController::class, 'show'])->name('show');
});

Route::prefix('clients')->name('clients.')->group(function () {
    Route::get('/', [ClientController::class, 'index'])->name('index');
    Route::get('{client:slug}', [ClientController::class, 'show'])->name('show');
});

Route::prefix('projects')->name('projects.')->group(function () {
    Route::get('/', [ProjectController::class, 'index'])->name('index');
    Route::get('{project:slug}', [ProjectController::class, 'show'])->name('show');
});

Route::get('about', AboutController::class)->name('about');
Route::get('faq', [FaqController::class, 'index'])->name('faq.index');

Route::get('sitemap.xml', SitemapController::class)->name('sitemap');
Route::feeds();

Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('category/{category:slug}', [BlogController::class, 'category'])->name('category');
    Route::get('preview/{post}', [BlogController::class, 'preview'])
        ->middleware(['auth', 'signed'])
        ->name('preview');
    Route::get('{post:slug}', [BlogController::class, 'show'])->name('show');
});

Route::redirect('login', '/admin/cms/login')->name('login');
Route::redirect('dashboard', '/admin/cms')->name('dashboard');
