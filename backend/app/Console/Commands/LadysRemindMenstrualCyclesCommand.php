<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domains\HealthTracking\Services\MenstrualCycleService;
use App\Domains\Notifications\Services\NotificationDispatcher;
use App\Models\LadysNotification;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;

/**
 * Rappels « prochaines règles » (notifications intelligentes — CDC §8.11).
 */
final class LadysRemindMenstrualCyclesCommand extends Command
{
    protected $signature = 'ladys:remind-cycles';

    protected $description = 'Crée des notifications pour les utilisatrices dont la prochaine période estimée arrive dans les 0 à 2 jours.';

    public function handle(MenstrualCycleService $cycles, NotificationDispatcher $dispatcher): int
    {
        $today = CarbonImmutable::now()->startOfDay();
        $windowEnd = $today->addDays(2);
        $created = 0;

        User::query()
            ->where('status', 'active')
            ->chunkById(100, function ($users) use ($cycles, $dispatcher, $today, $windowEnd, &$created): void {
                foreach ($users as $user) {
                    if (! ($user->notificationPreferences()['remind_period'] ?? true)) {
                        continue;
                    }

                    $pred = $cycles->predictions($user);
                    $next = $pred['next_period_estimate'] ?? null;
                    if ($next === null) {
                        continue;
                    }

                    $nextDay = CarbonImmutable::parse($next)->startOfDay();
                    if ($nextDay->lt($today) || $nextDay->gt($windowEnd)) {
                        continue;
                    }

                    $already = LadysNotification::query()
                        ->where('user_id', $user->id)
                        ->where('type', 'cycle_approaching')
                        ->whereDate('created_at', $today->toDateString())
                        ->exists();

                    if ($already) {
                        continue;
                    }

                    $dispatcher->notifyCycleApproaching($user, $next);

                    $created++;
                }
            });

        $this->info("Notifications « cycle_approaching » créées : {$created}");

        return self::SUCCESS;
    }
}
