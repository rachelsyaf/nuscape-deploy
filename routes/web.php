<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestinationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'home'])->name('home');
Route::get('/tentang-kami', [DashboardController::class, 'about'])->name('about');
Route::get('/destinasi', [DestinationController::class, 'publicIndex'])->name('destinations.index');
Route::get('/destinasi/{slug}', [DestinationController::class, 'publicShow'])->name('destinations.show');

require __DIR__.'/auth.php';
require __DIR__.'/user.php';
require __DIR__.'/admin.php';
