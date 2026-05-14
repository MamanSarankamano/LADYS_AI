<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\AiConversation;
use App\Models\AuditLog;
use App\Models\LadysNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

final class AuditObserver
{
    public function created(Model $model): void
    {
        $this->persist($model, 'INSERT', null, $model->getAttributes());

        if ($model instanceof AiConversation) {
            $this->maybeNotifyCriticalRisk($model);
        }
    }

    public function updated(Model $model): void
    {
        $this->persist(
            $model,
            'UPDATE',
            $model->getOriginal(),
            $model->getChanges(),
        );
    }

    public function deleted(Model $model): void
    {
        $this->persist($model, 'DELETE', $model->getAttributes(), null);
    }

    /**
     * @param  array<string, mixed>|null  $old
     * @param  array<string, mixed>|null  $new
     */
    private function persist(Model $model, string $action, ?array $old, ?array $new): void
    {
        AuditLog::query()->create([
            'table_name' => $model->getTable(),
            'action' => $action,
            'old_values' => $old !== null ? $this->sanitize($old) : null,
            'new_values' => $new !== null ? $this->sanitize($new) : null,
            'actor_user_id' => Auth::id(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    private function sanitize(array $row): array
    {
        unset(
            $row['password'],
            $row['remember_token'],
            $row['phone'],
            $row['allergies'],
            $row['known_conditions'],
        );

        return $row;
    }

    private function maybeNotifyCriticalRisk(AiConversation $conversation): void
    {
        $level = strtolower((string) $conversation->risk_level);

        if (! in_array($level, ['critical', 'critique'], true)) {
            return;
        }

        LadysNotification::query()->create([
            'user_id' => $conversation->user_id,
            'title' => 'Alerte santé',
            'body' => 'Un risque critique a été détecté dans une conversation avec l’assistant.',
            'type' => 'urgence',
        ]);
    }
}
