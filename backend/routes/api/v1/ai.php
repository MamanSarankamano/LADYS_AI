<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Ai\AiAssistantController;
use Illuminate\Support\Facades\Route;

Route::prefix('ai')->group(function (): void {
    Route::get('capabilities', [AiAssistantController::class, 'capabilities'])->name('ai.capabilities');
    Route::middleware('auth:sanctum')->post('chat', [AiAssistantController::class, 'chat'])->name('ai.chat');
});
