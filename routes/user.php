<?php

use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\UserReportController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

        Route::get('/laporan', [UserReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/buat', [UserReportController::class, 'create'])->name('reports.create');
        Route::post('/laporan', [UserReportController::class, 'store'])->name('reports.store');
    });
