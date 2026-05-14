<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Dashboard\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('dashboard', [DashboardController::class, 'show'])->name('dashboard.show');
