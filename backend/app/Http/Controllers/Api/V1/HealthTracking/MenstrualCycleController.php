<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\HealthTracking;

use App\Domains\HealthTracking\Services\MenstrualCycleService;
use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class MenstrualCycleController extends ApiController
{
    public function index(Request $request, MenstrualCycleService $cycles): JsonResponse
    {
        return $this->ok($cycles->listForUser($request->user()));
    }

    public function store(Request $request, MenstrualCycleService $cycles): JsonResponse
    {
        $validated = $request->validate([
            'cycle_start' => ['required', 'date'],
            'cycle_end' => ['nullable', 'date', 'after_or_equal:cycle_start'],
        ]);

        $cycle = $cycles->recordCycle($request->user(), $validated);

        return $this->ok($cycle, 201);
    }

    public function predictions(Request $request, MenstrualCycleService $cycles): JsonResponse
    {
        return $this->ok($cycles->predictions($request->user()));
    }
}
