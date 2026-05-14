<?php

declare(strict_types=1);

namespace App\Domains\Coaching\Services;

use App\Models\CoachingPath;
use App\Models\User;
use App\Models\UserCoachingProgress;
use Illuminate\Support\Collection;

final class CoachingPathService
{
    /**
     * @return Collection<int, CoachingPath>
     */
    public function allPaths(): Collection
    {
        return CoachingPath::query()->orderBy('type')->orderBy('title')->get();
    }

    public function updateProgress(User $user, string $pathSlug, int $currentStep): UserCoachingProgress
    {
        $path = CoachingPath::query()->where('slug', $pathSlug)->firstOrFail();

        $progress = UserCoachingProgress::query()->firstOrNew([
            'user_id' => $user->id,
            'coaching_path_id' => $path->id,
        ]);

        $progress->current_step = min($path->step_count, max(0, $currentStep));

        if ($progress->current_step >= $path->step_count) {
            $progress->completed_at = now();
        }

        $progress->save();

        return $progress;
    }
}
