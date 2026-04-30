<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ScreenController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/screen/{id}/content', [ScreenController::class, 'content']);
Route::get('/screen/{id}/status', [ScreenController::class, 'status']);