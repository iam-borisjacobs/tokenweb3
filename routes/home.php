<?php

use App\Http\Controllers\AutoTaskController;
use App\Http\Controllers\HomePageController;
use Illuminate\Support\Facades\Route;

if (version_compare(PHP_VERSION, '7.1.0', '>=')) {
    // Ignores notices and reports all other kinds... and warnings
    error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
    // error_reporting(E_ALL ^ E_WARNING); // Maybe this is enough
}

//cron url
Route::get('/cron', [AutoTaskController::class, 'autotopup'])->name('cron');
//Front Pages Route
Route::get('/', [HomePageController::class, 'index'])->name('home');
Route::get('terms', [HomePageController::class, 'terms'])->name('terms');
Route::get('privacy', [HomePageController::class, 'privacy'])->name('privacy');
Route::get('about', [HomePageController::class, 'about'])->name('about');
Route::get('contact', [HomePageController::class, 'contact'])->name('contact');
Route::post('contact', [HomePageController::class, 'sendcontact'])->name('contact.send');
Route::get('faq', [HomePageController::class, 'faq'])->name('faq');
Route::get('services', [HomePageController::class, 'services'])->name('services');
Route::get('plans', [HomePageController::class, 'plans'])->name('frontend.plans');
Route::get('markets', [HomePageController::class, 'markets'])->name('markets');
Route::get('licensing', [HomePageController::class, 'licensing'])->name('licensing');
Route::get('security', [HomePageController::class, 'security'])->name('security');