<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Notifications\FcmTokenController;
use App\Http\Controllers\Api\V1\Notifications\NotificationController;
use App\Http\Controllers\Api\V1\Notifications\PushSubscriptionController;
use Illuminate\Support\Facades\Route;

Route::prefix('notifications')->group(function (): void {
    Route::get('web-push/vapid-key', [PushSubscriptionController::class, 'vapidPublicKey'])
        ->name('notifications.webpush.vapid');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('web-push/subscribe', [PushSubscriptionController::class, 'store'])
            ->name('notifications.webpush.subscribe');
        Route::delete('web-push/unsubscribe', [PushSubscriptionController::class, 'destroy'])
            ->name('notifications.webpush.unsubscribe');

        Route::post('fcm/register', [FcmTokenController::class, 'store'])->name('notifications.fcm.register');
        Route::delete('fcm/unregister', [FcmTokenController::class, 'destroy'])->name('notifications.fcm.unregister');

        Route::get('preferences', [NotificationController::class, 'preferences'])->name('notifications.preferences.index');
        Route::put('preferences', [NotificationController::class, 'updatePreferences'])->name('notifications.preferences.update');

        Route::get('/', [NotificationController::class, 'index'])->name('notifications.index');
        Route::patch('{ladys_notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    });
});
