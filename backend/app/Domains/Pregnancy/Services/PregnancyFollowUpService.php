<?php

declare(strict_types=1);

namespace App\Domains\Pregnancy\Services;

use App\Models\Pregnancy;
use App\Models\User;
use Carbon\CarbonImmutable;

final class PregnancyFollowUpService
{
    /**
     * @return array{pregnancy: Pregnancy, current_week: int, trimester: int, expected_delivery_on: string|null, tips: list<string>}|null
     */
    public function currentFollowUp(User $user): ?array
    {
        $pregnancy = $user->pregnancies()->orderByDesc('started_on')->first();

        if ($pregnancy === null) {
            return null;
        }

        $started = CarbonImmutable::parse($pregnancy->started_on);
        $week = min(42, max(1, (int) floor($started->diffInDays(CarbonImmutable::now()) / 7) + 1));
        $trimester = $week <= 12 ? 1 : ($week <= 27 ? 2 : 3);

        $tips = match (true) {
            $week <= 12 => [
                'Consultez pour la première échographie et les analyses de dépistage.',
                'Acide folique et alimentation variée si prescrit par un professionnel.',
            ],
            $week <= 27 => [
                'Surveillez les mouvements du bébé selon les conseils de votre sage-femme.',
                'Hydratation et activité physique douce si adaptée à votre situation.',
            ],
            default => [
                'Préparez le sac pour la maternité et le plan d’accès aux urgences.',
                'Signalez toute perte de liquide, contractions régulières ou diminution des mouvements.',
            ],
        };

        return [
            'pregnancy' => $pregnancy,
            'current_week' => $week,
            'trimester' => $trimester,
            'expected_delivery_on' => $pregnancy->expected_delivery_on?->toDateString(),
            'tips' => $tips,
        ];
    }

    /**
     * @param  array{started_on: string, expected_delivery_on?: string|null}  $data
     */
    public function startOrUpdate(User $user, array $data): Pregnancy
    {
        return Pregnancy::query()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'started_on' => $data['started_on'],
                'expected_delivery_on' => $data['expected_delivery_on'] ?? null,
            ],
        );
    }
}
