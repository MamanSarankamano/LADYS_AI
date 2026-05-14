<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\HealthTracking;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\SymptomHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class SymptomController extends ApiController
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'logged_on' => ['required', 'date'],
            'symptoms' => ['nullable', 'array'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $row = SymptomHistory::query()->create([
            'user_id' => $request->user()->id,
            'logged_on' => $validated['logged_on'],
            'symptoms' => $validated['symptoms'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        return $this->ok($row, 201);
    }

    public function index(Request $request): JsonResponse
    {
        $items = $request->user()->symptomHistories()->orderByDesc('logged_on')->limit(100)->get();

        return $this->ok($items);
    }
}
