<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Identity\IdentityController;
use Illuminate\Support\Facades\Route;

Route::prefix('identity')->group(function (): void {
    Route::get('status', [IdentityController::class, 'status'])->name('identity.status');
});
