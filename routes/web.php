<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ExportController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Analytics
    Route::prefix('analytics')->name('analytics.')->group(function () {
        Route::get('/state-wise', [AnalyticsController::class, 'stateWise'])->name('state-wise');
        Route::get('/sector-wise', [AnalyticsController::class, 'sectorWise'])->name('sector-wise');
        Route::get('/funding', [AnalyticsController::class, 'funding'])->name('funding');
        Route::get('/trends', [AnalyticsController::class, 'trends'])->name('trends');
        Route::get('/comparison', [AnalyticsController::class, 'comparison'])->name('comparison');
        Route::get('/insights', [AnalyticsController::class, 'insights'])->name('insights');
    });

    // Internal Stats (Web authenticated)
    Route::prefix('internal-stats')->group(function () {
        Route::get('/overview', [App\Http\Controllers\Api\StatsController::class, 'overview']);
        Route::get('/state-wise', [App\Http\Controllers\Api\StatsController::class, 'stateWise']);
        Route::get('/sector-wise', [App\Http\Controllers\Api\StatsController::class, 'sectorWise']);
        Route::get('/funding-timeline', [App\Http\Controllers\Api\StatsController::class, 'fundingTimeline']);
        Route::get('/top-funded', [App\Http\Controllers\Api\StatsController::class, 'topFunded']);
        Route::get('/time-trends', [App\Http\Controllers\Api\StatsController::class, 'timeTrends']);
        Route::get('/comparison', [App\Http\Controllers\Api\StatsController::class, 'comparison']);
        Route::get('/insights', [App\Http\Controllers\Api\StatsController::class, 'insights']);
        Route::get('/search', [App\Http\Controllers\Api\StatsController::class, 'search']);
    });

    // Exports
    Route::get('/export/csv', [ExportController::class, 'exportCSV'])->name('export.csv');
    Route::get('/export/pdf', [ExportController::class, 'exportPDF'])->name('export.pdf');

    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes
Route::middleware(['auth', 'verified', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Startups CRUD
    Route::get('/startups', [AdminController::class, 'startupIndex'])->name('startups.index');
    Route::get('/startups/create', [AdminController::class, 'startupCreate'])->name('startups.create');
    Route::post('/startups', [AdminController::class, 'startupStore'])->name('startups.store');
    Route::get('/startups/{startup}/edit', [AdminController::class, 'startupEdit'])->name('startups.edit');
    Route::put('/startups/{startup}', [AdminController::class, 'startupUpdate'])->name('startups.update');
    Route::delete('/startups/{startup}', [AdminController::class, 'startupDestroy'])->name('startups.destroy');

    // Sectors
    Route::get('/sectors', [AdminController::class, 'sectorIndex'])->name('sectors.index');
    Route::post('/sectors', [AdminController::class, 'sectorStore'])->name('sectors.store');
    Route::delete('/sectors/{sector}', [AdminController::class, 'sectorDestroy'])->name('sectors.destroy');

    // States
    Route::get('/states', [AdminController::class, 'stateIndex'])->name('states.index');
    Route::post('/states', [AdminController::class, 'stateStore'])->name('states.store');
    Route::delete('/states/{state}', [AdminController::class, 'stateDestroy'])->name('states.destroy');

    // Upload
    Route::get('/upload', [AdminController::class, 'uploadForm'])->name('upload');
    Route::post('/upload', [AdminController::class, 'uploadProcess'])->name('upload.process');
});

require __DIR__.'/auth.php';
