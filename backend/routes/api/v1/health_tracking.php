<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\HealthTracking\MenstrualCycleController;
use App\Http\Controllers\Api\V1\HealthTracking\SymptomController;
use Illuminate\Support\Facades\Route;

Route::prefix('health-tracking')->middleware('auth:sanctum')->group(function (): void {
    Route::get('cycles', [MenstrualCycleController::class, 'index'])->name('health.cycles.index');
    Route::post('cycles', [MenstrualCycleController::class, 'store'])->name('health.cycles.store');
    Route::get('cycles/predictions', [MenstrualCycleController::class, 'predictions'])->name('health.cycles.predictions');

    Route::get('symptoms', [SymptomController::class, 'index'])->name('health.symptoms.index');
    Route::post('symptoms', [SymptomController::class, 'store'])->name('health.symptoms.store');
});
