<?php

use App\Http\Controllers\Api\SkorController;
use App\Http\Controllers\Api\TanamanController;
use Illuminate\Support\Facades\Route;

Route::apiResource('tanaman', TanamanController::class);
Route::get('skor', [SkorController::class, 'index']);
Route::post('skor', [SkorController::class, 'store']);