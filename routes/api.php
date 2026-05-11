<?php

use App\Http\Controllers\Api\StatsController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('stats')->group(function () {
    Route::get('/overview', [StatsController::class, 'overview']);
    Route::get('/state-wise', [StatsController::class, 'stateWise']);
    Route::get('/sector-wise', [StatsController::class, 'sectorWise']);
    Route::get('/funding-timeline', [StatsController::class, 'fundingTimeline']);
    Route::get('/top-funded', [StatsController::class, 'topFunded']);
    Route::get('/time-trends', [StatsController::class, 'timeTrends']);
    Route::get('/comparison', [StatsController::class, 'comparison']);
    Route::get('/insights', [StatsController::class, 'insights']);
    Route::get('/search', [StatsController::class, 'search']);
});
