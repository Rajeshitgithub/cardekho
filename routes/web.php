<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\CarLeadController;


require __DIR__ . '/admin.php';

// Route::get('/', function () {
//     return view('frontend.page.home');
// });

Route::get('/',[HomeController::class, 'index'])->name('home-page');
Route::post('/hero-search-submit', [CarLeadController::class, 'store'])
    ->name('hero.search.submit');
