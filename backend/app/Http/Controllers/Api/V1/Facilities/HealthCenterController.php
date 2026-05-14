<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Facilities;

use App\Domains\Facilities\Services\HealthCenterLocator;
use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class HealthCenterController extends ApiController
{
    public function index(Request $request, HealthCenterLocator $locator): JsonResponse
    {
        $lat = $request->query('latitude');
        $lng = $request->query('longitude');
        $radius = (float) ($request->query('radius_km', 50));

        $latF = is_numeric($lat) ? (float) $lat : null;
        $lngF = is_numeric($lng) ? (float) $lng : null;

        return $this->ok($locator->nearby($latF, $lngF, $radius));
    }

    public function emergencyNumbers(): JsonResponse
    {
        return $this->ok(config('ladys.emergency_numbers', []));
    }
}
