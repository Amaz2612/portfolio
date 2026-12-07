<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Publieke routes
|--------------------------------------------------------------------------
*/

Route::get('/', HomeController::class)->name('home');
Route::get('/projecten/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/cv', CvController::class)->name('cv.download');

// Max. 5 berichten per uur per IP-adres (limiter 'contact' staat in AppServiceProvider).
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');
