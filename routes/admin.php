<?php

use App\Http\Controllers\Admin\BannerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ModelController;



Route::get('/admin/dashboard', function () {
    return view('admin.page.dashboard');
});

Route::resource('vehicles', ModelController::class);
Route::resource('banners', BannerController::class);
