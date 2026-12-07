<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Publieke routes
|--------------------------------------------------------------------------
*/

Route::get('/', HomeController::class)->name('home');
Route::get('/projecten/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/cv', [CvController::class, 'download'])->name('cv.download');
Route::get('/cv/bekijken', [CvController::class, 'show'])->name('cv.show');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// Max. 5 berichten per uur per IP-adres (limiter 'contact' staat in AppServiceProvider).
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

/*
|--------------------------------------------------------------------------
| Beheer (/admin)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    // Inloggen: alleen voor bezoekers die nog niet ingelogd zijn.
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'create'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'store'])->name('login.store');
    });

    // Alles hieronder vereist een ingelogde beheerder.
    Route::middleware('auth')->group(function () {
        Route::redirect('/', '/admin/projecten')->name('dashboard');
        Route::post('logout', [Admin\AuthController::class, 'destroy'])->name('logout');

        Route::resource('projecten', Admin\ProjectController::class)
            ->except('show')
            ->parameters(['projecten' => 'project'])
            ->names('projects');

        Route::resource('berichten', Admin\ContactMessageController::class)
            ->only(['index', 'show', 'destroy'])
            ->parameters(['berichten' => 'message'])
            ->names('messages');

        Route::get('cv', [Admin\CvController::class, 'edit'])->name('cv.edit');
        Route::put('cv', [Admin\CvController::class, 'update'])->name('cv.update');
    });
});
