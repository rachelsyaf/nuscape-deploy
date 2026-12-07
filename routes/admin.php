<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'adminIndex'])->name('dashboard');

        Route::resource('destinations', DestinationController::class);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('facilities', FacilityController::class)->except(['show']);
        Route::delete('/galleries/bulk-destroy', [GalleryController::class, 'bulkDestroy'])->name('galleries.bulk-destroy');
        Route::resource('galleries', GalleryController::class)->only(['index', 'create', 'store', 'update', 'destroy']);

        Route::get('/reports', [ReportController::class, 'adminIndex'])->name('reports.index');
        Route::get('/reports/{report}', [ReportController::class, 'adminShow'])->name('reports.show');
        Route::put('/reports/{report}', [ReportController::class, 'adminUpdate'])->name('reports.update');
    });
