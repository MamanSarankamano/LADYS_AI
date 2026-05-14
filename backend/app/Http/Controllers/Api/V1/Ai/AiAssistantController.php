<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Ai;

use App\Domains\ArtificialIntelligence\Services\AiAssistantGateway;
use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AiAssistantController extends ApiController
{
    public function capabilities(): JsonResponse
    {
        return $this->ok(array_merge(
            [
                'domain' => 'ai',
                'description' => (string) config('ladys.domains.ai', ''),
                'status' => 'ready',
            ],
            [
                'disclaimer' => 'Assistant préventif et éducatif — ne remplace pas une consultation médicale.',
                'languages' => ['fr', 'soussou', 'pular', 'malinke'],
            ],
        ));
    }

    public function chat(Request $request, AiAssistantGateway $gateway): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:8000'],
            'locale' => ['sometimes', 'string', 'max:16'],
        ]);

        $result = $gateway->chat(
            $request->user(),
            $validated['message'],
            $validated['locale'] ?? null,
        );

        return $this->ok($result);
    }
}
