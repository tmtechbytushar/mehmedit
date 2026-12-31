<?php

declare(strict_types=1);

// Every page here is registered twice: Bangla at "/", English at "/en". See routes/web.php.

use App\Http\Controllers\InquiryController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/{landing}', LandingController::class)->whereIn('landing', array_keys(LandingController::PAGES))->name('landing');
Route::get('/more-services', [PageController::class, 'tools'])->name('tools');
Route::get('/work', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/work/{slug}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/blog', [PostController::class, 'index'])->name('posts.index');
Route::get('/blog/{slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/search', SearchController::class)->middleware('throttle:search')->name('search');
Route::get('/contact', [InquiryController::class, 'create'])->name('contact');
Route::post('/contact', [InquiryController::class, 'store'])->middleware('throttle:inquiry')->name('contact.store');
