<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', [AboutController::class, 'index'])->name('about');

// {portfolio:slug} → Laravel mencari Portfolio berdasarkan kolom slug (404 jika tidak ada).
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portfolio/{portfolio:slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blog:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/blog/{blog:slug}/comments', [BlogController::class, 'comment'])
    ->middleware('throttle:10,1')
    ->name('blog.comment');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');

// Ganti bahasa: /lang/id, /lang/en, /lang/zh
Route::get('/lang/{locale}', LocaleController::class)
    ->whereIn('locale', array_keys(config('site.locales')))
    ->name('locale.switch');

/*
|--------------------------------------------------------------------------
| Halaman pengelolaan data (admin) — wajib login
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [Admin\AuthController::class, 'create'])->name('login');
    Route::post('/login', [Admin\AuthController::class, 'store'])->middleware('throttle:5,1');
});

Route::post('/logout', [Admin\AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::resource('portfolios', Admin\PortfolioController::class)->except('show');
    Route::resource('blogs', Admin\BlogController::class)->except('show');
    Route::resource('categories', Admin\CategoryController::class)->except('show');
    Route::resource('technologies', Admin\TechnologyController::class)->except('show');
    Route::resource('experiences', Admin\ExperienceController::class)->except('show');
    Route::resource('social-links', Admin\SocialLinkController::class)->except('show');

    Route::get('comments', [Admin\CommentController::class, 'index'])->name('comments.index');
    Route::delete('comments/{comment}', [Admin\CommentController::class, 'destroy'])->name('comments.destroy');

    Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
});
