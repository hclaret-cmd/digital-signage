<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SlideController;
use App\Http\Controllers\Admin\ScreenController;

Route::get('/', function () {
    return view('welcome');
});

// Admin Panel Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('slides', SlideController::class);
    Route::resource('screens', ScreenController::class);
});
