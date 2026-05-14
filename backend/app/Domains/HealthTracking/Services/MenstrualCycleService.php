<?php

declare(strict_types=1);

namespace App\Domains\HealthTracking\Services;

use App\Domains\Notifications\Services\NotificationDispatcher;
use App\Models\MenstrualCycle;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

final class MenstrualCycleService
{
    public function __construct(
        private readonly NotificationDispatcher $notifications,
    ) {}

    /**
     * @return Collection<int, MenstrualCycle>
     */
    public function listForUser(User $user): Collection
    {
        return $user->menstrualCycles()->orderByDesc('cycle_start')->get();
    }

    /**
     * @param  array{cycle_start: string, cycle_end?: string|null}  $data
     */
    public function recordCycle(User $user, array $data): MenstrualCycle
    {
        $start = CarbonImmutable::parse($data['cycle_start']);
        $end = isset($data['cycle_end']) && $data['cycle_end'] !== null
            ? CarbonImmutable::parse($data['cycle_end'])
            : null;

        $length = $end !== null ? max(1, $start->diffInDays($end)) : null;

        $cycle = MenstrualCycle::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'cycle_start' => $start->toDateString(),
            ],
            [
                'cycle_end' => $end?->toDateString(),
                'cycle_length_days' => $length,
            ],
        );

        $this->notifications->afterCycleRecorded($user, $cycle);

        return $cycle;
    }

    /**
     * @return array{next_period_estimate: string|null, ovulation_estimate: string|null, avg_cycle_length_days: float|null, irregular: bool, irregular_reason: string|null}
     */
    public function predictions(User $user): array
    {
        $cycles = $user->menstrualCycles()
            ->whereNotNull('cycle_length_days')
            ->orderByDesc('cycle_start')
            ->limit(12)
            ->get();

        if ($cycles->isEmpty()) {
            return [
                'next_period_estimate' => null,
                'ovulation_estimate' => null,
                'avg_cycle_length_days' => null,
                'irregular' => false,
                'irregular_reason' => null,
            ];
        }

        $lengths = $cycles->pluck('cycle_length_days')->filter();
        $avg = (float) $lengths->avg();
        $std = $this->standardDeviation($lengths->all());

        $irregular = $std > 7 || $lengths->max() - $lengths->min() > 14;
        $reason = $irregular ? 'Variation importante de la durée entre les cycles enregistrés.' : null;

        $last = $user->menstrualCycles()->orderByDesc('cycle_start')->first();
        $lastStart = $last ? CarbonImmutable::parse($last->cycle_start) : null;

        $next = $lastStart && $avg > 0
            ? $lastStart->addDays((int) round($avg))->toDateString()
            : null;

        $ovulation = $lastStart && $avg > 0
            ? $lastStart->addDays((int) round($avg) - 14)->toDateString()
            : null;

        return [
            'next_period_estimate' => $next,
            'ovulation_estimate' => $ovulation,
            'avg_cycle_length_days' => round($avg, 1),
            'irregular' => $irregular,
            'irregular_reason' => $reason,
        ];
    }

    /**
     * @param  list<int|float>  $values
     */
    private function standardDeviation(array $values): float
    {
        $n = count($values);
        if ($n < 2) {
            return 0.0;
        }

        $mean = array_sum($values) / $n;

        $variance = 0.0;
        foreach ($values as $v) {
            $variance += ($v - $mean) ** 2;
        }

        return sqrt($variance / ($n - 1));
    }
}
