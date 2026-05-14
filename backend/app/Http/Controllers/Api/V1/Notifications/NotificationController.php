<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Notifications;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\LadysNotification;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class NotificationController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $items = $request->user()->ladysNotifications()->orderByDesc('created_at')->limit(100)->get();

        return $this->ok($items);
    }

    public function markRead(Request $request, LadysNotification $ladysNotification): JsonResponse
    {
        if ($ladysNotification->user_id !== $request->user()->id) {
            return $this->error('Non autorisé.', 403);
        }

        $ladysNotification->read_at = now();
        $ladysNotification->save();

        return $this->ok($ladysNotification);
    }

    public function preferences(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return $this->ok([
            'preferences' => $user->notificationPreferences(),
            'discrete_mode' => (bool) $user->discrete_mode,
        ]);
    }

    public function updatePreferences(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'remind_period' => ['sometimes', 'boolean'],
            'remind_pregnancy' => ['sometimes', 'boolean'],
            'remind_vaccination' => ['sometimes', 'boolean'],
            'personalized_tips' => ['sometimes', 'boolean'],
            'health_alerts' => ['sometimes', 'boolean'],
        ]);

        $merged = array_merge($user->notificationPreferences(), $validated);
        $user->notification_settings = $merged;
        $user->save();

        return $this->ok(['preferences' => $user->notificationPreferences()]);
    }
}
