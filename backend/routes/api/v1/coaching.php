<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Coaching\CoachingController;
use Illuminate\Support\Facades\Route;

Route::prefix('coaching')->group(function (): void {
    Route::get('paths', [CoachingController::class, 'index'])->name('coaching.paths.index');

    Route::middleware('auth:sanctum')->post('progress', [CoachingController::class, 'updateProgress'])->name('coaching.progress');
});
