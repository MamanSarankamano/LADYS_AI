<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Domains\Dashboard\Services\DashboardService;
use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class DashboardController extends ApiController
{
    public function show(Request $request, DashboardService $dashboard): JsonResponse
    {
        return $this->ok($dashboard->summarize($request->user()));
    }
}
