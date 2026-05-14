<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Community\ForumController;
use App\Http\Controllers\Api\V1\Community\TestimonyController;
use Illuminate\Support\Facades\Route;

Route::prefix('community')->group(function (): void {
    Route::get('testimonies', [TestimonyController::class, 'index'])->name('community.testimonies.index');
    Route::get('forum/threads', [ForumController::class, 'indexThreads'])->name('community.forum.threads.index');
    Route::get('forum/threads/{forum_thread}', [ForumController::class, 'showThread'])->name('community.forum.threads.show');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('testimonies', [TestimonyController::class, 'store'])->name('community.testimonies.store');
        Route::post('testimonies/{testimonial}/comments', [TestimonyController::class, 'storeComment'])->name('community.testimonies.comments.store');
        Route::post('testimonies/{testimonial}/reactions', [TestimonyController::class, 'storeReaction'])->name('community.testimonies.reactions.store');
        Route::patch('testimonies/{testimonial}/moderation', [TestimonyController::class, 'moderate'])->name('community.testimonies.moderate');

        Route::post('forum/threads', [ForumController::class, 'storeThread'])->name('community.forum.threads.store');
        Route::post('forum/threads/{forum_thread}/posts', [ForumController::class, 'storePost'])->name('community.forum.posts.store');
    });
});
