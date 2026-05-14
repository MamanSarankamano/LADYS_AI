<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Notifications;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\FcmDeviceToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Enregistrement des jetons FCM pour une future intégration serveur (Firebase Admin).
 */
final class FcmTokenController extends ApiController
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'max:512'],
            'platform' => ['sometimes', 'string', 'max:32'],
            'device_label' => ['sometimes', 'nullable', 'string', 'max:120'],
        ]);

        FcmDeviceToken::query()->updateOrCreate(
            ['token' => $validated['token']],
            [
                'user_id' => $request->user()->id,
                'platform' => $validated['platform'] ?? 'android',
                'device_label' => $validated['device_label'] ?? null,
            ],
        );

        return $this->ok(['message' => 'Jeton FCM enregistré (envoi serveur à brancher).'], 201);
    }

    public function destroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'max:512'],
        ]);

        FcmDeviceToken::query()
            ->where('user_id', $request->user()->id)
            ->where('token', $validated['token'])
            ->delete();

        return $this->ok(['message' => 'Jeton FCM supprimé.']);
    }
}
