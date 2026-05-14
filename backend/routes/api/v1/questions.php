<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Questions\AnonymousQuestionController;
use Illuminate\Support\Facades\Route;

Route::prefix('questions')->group(function (): void {
    Route::get('faq', [AnonymousQuestionController::class, 'faq'])->name('questions.faq');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('mine', [AnonymousQuestionController::class, 'mine'])->name('questions.mine');
        Route::post('anonymous', [AnonymousQuestionController::class, 'store'])->name('questions.anonymous.store');
        Route::post('anonymous/{anonymous_question}/replies', [AnonymousQuestionController::class, 'reply'])->name('questions.anonymous.reply');
        Route::patch('anonymous/{anonymous_question}/faq', [AnonymousQuestionController::class, 'markFaq'])->name('questions.anonymous.faq');
    });
});
