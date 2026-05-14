<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Pregnancy\PregnancyController;
use Illuminate\Support\Facades\Route;

Route::prefix('pregnancy')->middleware('auth:sanctum')->group(function (): void {
    Route::get('follow-up', [PregnancyController::class, 'index'])->name('pregnancy.follow-up.index');
    Route::post('follow-up', [PregnancyController::class, 'store'])->name('pregnancy.follow-up.store');
});
