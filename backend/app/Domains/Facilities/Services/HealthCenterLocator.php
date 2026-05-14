<?php

declare(strict_types=1);

namespace App\Domains\Facilities\Services;

use App\Models\HealthCenter;
use Illuminate\Support\Collection;

final class HealthCenterLocator
{
    /**
     * @return Collection<int, HealthCenter>
     */
    public function nearby(?float $latitude, ?float $longitude, float $radiusKm = 50.0): Collection
    {
        $centers = HealthCenter::query()->get();

        if ($latitude === null || $longitude === null) {
            return $centers->take(50)->values();
        }

        return $centers
            ->map(function (HealthCenter $c) use ($latitude, $longitude) {
                if ($c->latitude === null || $c->longitude === null) {
                    return ['c' => $c, 'd' => PHP_FLOAT_MAX];
                }

                $d = $this->haversineKm($latitude, $longitude, (float) $c->latitude, (float) $c->longitude);

                return ['c' => $c, 'd' => $d];
            })
            ->filter(fn (array $row): bool => $row['d'] <= $radiusKm)
            ->sortBy('d')
            ->take(30)
            ->pluck('c')
            ->values();
    }

    private function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earth = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return $earth * (2 * atan2(sqrt($a), sqrt(1 - $a)));
    }
}
