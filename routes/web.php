<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShortenerController;

Route::get('/', [ShortenerController::class, 'index']);

Route::post('/shorten', [ShortenerController::class, 'store'])->name('url.store');

Route::get('/s/{code}', [ShortenerController::class, 'show'])->name('url.show');
