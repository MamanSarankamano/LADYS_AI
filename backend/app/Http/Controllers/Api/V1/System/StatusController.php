<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\System;

use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;

final class StatusController extends ApiController
{
    public function show(): JsonResponse
    {
        return $this->ok([
            'application' => config('ladys.name'),
            'api_version' => config('ladys.api.version'),
            'environment' => app()->environment(),
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
