<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Education\ArticleController;
use App\Http\Controllers\Api\V1\Education\EditorialArticleController;
use App\Http\Controllers\Api\V1\Education\VideoController;
use Illuminate\Support\Facades\Route;

Route::prefix('education')->group(function (): void {
    Route::middleware('optional.sanctum')->group(function (): void {
        Route::get('articles', [ArticleController::class, 'index'])->name('education.articles.index');
        Route::get('videos', [VideoController::class, 'index'])->name('education.videos.index');
    });

    Route::get('articles/{slug}', [ArticleController::class, 'show'])->name('education.articles.show');

    Route::middleware(['auth:sanctum', 'role:sage_femme|admin'])->prefix('editorial')->group(function (): void {
        Route::get('articles', [EditorialArticleController::class, 'index'])->name('education.editorial.articles.index');
        Route::post('articles', [EditorialArticleController::class, 'store'])->name('education.editorial.articles.store');
        Route::patch('articles/{article}', [EditorialArticleController::class, 'update'])->name('education.editorial.articles.update');
    });

    Route::middleware('auth:sanctum')->patch('articles/{article}/validation', [ArticleController::class, 'validateArticle'])
        ->name('education.articles.validation');
});
