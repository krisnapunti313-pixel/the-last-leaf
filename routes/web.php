<?php

use App\Models\Skor;
use App\Models\Tanaman;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('produk', [
        'tanaman' => Tanaman::orderBy('halaman')->get(),
        'skor' => Skor::orderByDesc('skor')->limit(10)->get(),
    ]);
});