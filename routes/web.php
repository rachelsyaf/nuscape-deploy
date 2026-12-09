<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestinationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'home'])->name('home');
Route::get('/tentang-kami', [DashboardController::class, 'about'])->name('about');
Route::get('/destinasi', [DestinationController::class, 'publicIndex'])->name('destinations.index');
Route::get('/destinasi/{slug}', [DestinationController::class, 'publicShow'])->name('destinations.show');

Route::get('/foto-destinasi/{file}', function (string $file) {
    $safeName = basename($file);
    $fullPath = storage_path('app/public/destinations/' . $safeName);

    if (!is_file($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath);
})->name('destinations.photo');

Route::get('/storage/{path}', function (string $path) {
    if (str_contains($path, '..')) {
        abort(403);
    }

    $fullPath = storage_path('app/public/' . ltrim($path, '/'));

    if (!is_file($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath);
})->where('path', '.*');

require __DIR__.'/auth.php';
require __DIR__.'/user.php';
require __DIR__.'/admin.php';