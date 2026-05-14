<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Coaching;

use App\Domains\Coaching\Services\CoachingPathService;
use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class CoachingController extends ApiController
{
    public function index(CoachingPathService $coaching): JsonResponse
    {
        return $this->ok($coaching->allPaths());
    }

    public function updateProgress(Request $request, CoachingPathService $coaching): JsonResponse
    {
        $validated = $request->validate([
            'path_slug' => ['required', 'string', 'max:64'],
            'current_step' => ['required', 'integer', 'min:0'],
        ]);

        return $this->ok($coaching->updateProgress($request->user(), $validated['path_slug'], $validated['current_step']));
    }
}
