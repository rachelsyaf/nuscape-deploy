<?php

use App\Http\Controllers\DestinationPublicController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');
Route::get('/destinasi', [DestinationPublicController::class, 'index'])->name('destinations.index');
Route::get('/destinasi/{slug}', [DestinationPublicController::class, 'show'])->name('destinations.show');

require __DIR__.'/auth.php';
require __DIR__.'/user.php';
require __DIR__.'/admin.php';
