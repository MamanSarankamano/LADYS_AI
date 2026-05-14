<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Facilities\HealthCenterController;
use Illuminate\Support\Facades\Route;

Route::prefix('facilities')->group(function (): void {
    Route::get('health-centers', [HealthCenterController::class, 'index'])->name('facilities.health-centers.index');
    Route::get('emergency-numbers', [HealthCenterController::class, 'emergencyNumbers'])->name('facilities.emergency-numbers');
});
