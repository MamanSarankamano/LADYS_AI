<?php

declare(strict_types=1);

namespace App\Domains\Dashboard\Services;

use App\Domains\HealthTracking\Services\MenstrualCycleService;
use App\Domains\EducationalContent\Services\ContentCatalogService;
use App\Models\User;

final class DashboardService
{
    public function __construct(
        private readonly MenstrualCycleService $cycles,
        private readonly ContentCatalogService $catalog,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function summarize(User $user): array
    {
        $predictions = $this->cycles->predictions($user);
        $articles = $this->catalog->latestArticles(3, $user->preferred_locale ?? 'fr');
        $notifications = $user->ladysNotifications()->orderByDesc('created_at')->limit(5)->get();

        return [
            'predictions' => $predictions,
            'quick_articles' => $articles,
            'recent_notifications' => $notifications,
            'discrete_mode' => (bool) $user->discrete_mode,
            'slogan' => 'Comprendre son corps, protéger son avenir.',
        ];
    }
}
