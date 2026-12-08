<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'userIndex'])->name('dashboard');
        Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profil/cek-sandi', [ProfileController::class, 'checkPassword'])->name('profile.check-password');
        Route::delete('/profil', [ProfileController::class, 'destroy'])->name('profile.destroy');

        Route::get('/laporan', [ReportController::class, 'userIndex'])->name('reports.index');
        Route::get('/laporan/buat', [ReportController::class, 'userCreate'])->name('reports.create');
        Route::post('/laporan', [ReportController::class, 'userStore'])->name('reports.store');
    });
