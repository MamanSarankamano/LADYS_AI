<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Pregnancy;

use App\Domains\Pregnancy\Services\PregnancyFollowUpService;
use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class PregnancyController extends ApiController
{
    public function index(Request $request, PregnancyFollowUpService $pregnancy): JsonResponse
    {
        $data = $pregnancy->currentFollowUp($request->user());

        if ($data === null) {
            return $this->ok(['pregnancy' => null, 'message' => 'Aucune grossesse enregistrée.']);
        }

        return $this->ok($data);
    }

    public function store(Request $request, PregnancyFollowUpService $pregnancy): JsonResponse
    {
        $validated = $request->validate([
            'started_on' => ['required', 'date'],
            'expected_delivery_on' => ['nullable', 'date', 'after_or_equal:started_on'],
        ]);

        $row = $pregnancy->startOrUpdate($request->user(), $validated);

        return $this->ok($row, 201);
    }
}
