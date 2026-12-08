<?php

use App\Http\Controllers\GambarController;
use Illuminate\Support\Facades\Route;

// Browser dan CDN dapat memakai rute ini tanpa membuka sesi Laravel.
Route::get('/gambar/{lebar}/{kode}.webp', [GambarController::class, 'webp'])
    ->where(['lebar' => '[0-9]+', 'kode' => '[A-Za-z0-9\-_]+'])
    ->name('gambar.webp');

Route::get('/segarkan/{kunci}', [GambarController::class, 'segarkan'])
    ->where('kunci', 'api_v1_[0-9a-f]{40}')
    ->middleware('throttle:60,1')
    ->name('segarkan');
