<?php

declare(strict_types=1);

namespace App\Domains\Notifications\Services;

use App\Models\LadysNotification;
use App\Models\MenstrualCycle;
use App\Models\User;
use Carbon\CarbonImmutable;

final class NotificationDispatcher
{
    public function __construct(
        private readonly WebPushDeliveryService $webPush,
    ) {}

    public function afterCycleRecorded(User $user, MenstrualCycle $cycle): void
    {
        $prefs = $user->notificationPreferences();
        if (! ($prefs['remind_period'] ?? true)) {
            return;
        }

        [$title, $body] = $this->formatPeriodReminder($user, $cycle);

        LadysNotification::query()->create([
            'user_id' => $user->id,
            'title' => $title,
            'body' => $body,
            'type' => 'cycle_reminder',
        ]);

        $this->webPush->sendToUser($user, $title, $body ?? '');
    }

    public function pregnancyWeekReminder(User $user, int $week, string $message): void
    {
        $prefs = $user->notificationPreferences();
        if (! ($prefs['remind_pregnancy'] ?? true)) {
            return;
        }

        [$title, $body] = $this->wrapDiscrete($user, 'Suivi grossesse', "Semaine {$week} : {$message}");

        LadysNotification::query()->create([
            'user_id' => $user->id,
            'title' => $title,
            'body' => $body,
            'type' => 'pregnancy',
        ]);

        $this->webPush->sendToUser($user, $title, $body ?? '');
    }

    /**
     * Rappel « prochaines règles » (commande planifiée).
     */
    public function notifyCycleApproaching(User $user, string $nextPeriodDate): void
    {
        [$title, $body] = $this->wrapDiscrete(
            $user,
            'Rappel cycle',
            'Période probable autour du '.$nextPeriodDate.'. Préparez protections et repos si besoin ; en cas de doute, parlez à une sage-femme.',
        );

        LadysNotification::query()->create([
            'user_id' => $user->id,
            'title' => $title,
            'body' => $body,
            'type' => 'cycle_approaching',
        ]);

        $this->webPush->sendToUser($user, $title, $body ?? '');
    }

    /**
     * @return array{0: string, 1: string|null}
     */
    public function formatPeriodReminder(User $user, MenstrualCycle $cycle): array
    {
        $date = CarbonImmutable::parse($cycle->cycle_start)->translatedFormat('d M Y');

        return $this->wrapDiscrete(
            $user,
            'Rappel cycle',
            "Nouveau cycle enregistré (début le {$date}). Pensez à noter vos prochains symptômes si besoin.",
        );
    }

    /**
     * @return array{0: string, 1: string|null}
     */
    public function wrapDiscrete(User $user, string $title, ?string $body): array
    {
        if (! $user->discrete_mode) {
            return [$title, $body];
        }

        return [
            'Rappel LADYS',
            'Vous avez une notification dans l’application.',
        ];
    }
}
