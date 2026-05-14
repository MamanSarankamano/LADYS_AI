<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Notifications;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\PushSubscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class PushSubscriptionController extends ApiController
{
    public function vapidPublicKey(): JsonResponse
    {
        $key = (string) config('webpush.vapid.public_key', '');

        return $this->ok(['public_key' => $key, 'configured' => $key !== '']);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'endpoint' => ['required', 'string', 'max:4096'],
            'keys.p256dh' => ['required', 'string', 'max:512'],
            'keys.auth' => ['required', 'string', 'max:256'],
            'content_encoding' => ['sometimes', 'string', 'max:32'],
        ]);

        $encoding = $validated['content_encoding'] ?? 'aesgcm';

        PushSubscription::query()->updateOrCreate(
            ['endpoint' => $validated['endpoint']],
            [
                'user_id' => $request->user()->id,
                'public_key' => $validated['keys']['p256dh'],
                'auth_token' => $validated['keys']['auth'],
                'content_encoding' => $encoding,
            ],
        );

        return $this->ok(['message' => 'Abonnement Web Push enregistré.'], 201);
    }

    public function destroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'endpoint' => ['required', 'string', 'max:4096'],
        ]);

        PushSubscription::query()
            ->where('user_id', $request->user()->id)
            ->where('endpoint', $validated['endpoint'])
            ->delete();

        return $this->ok(['message' => 'Abonnement supprimé.']);
    }
}
