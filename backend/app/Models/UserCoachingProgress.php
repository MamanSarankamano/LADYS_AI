<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserCoachingProgress extends Model
{
    protected $table = 'user_coaching_progress';

    protected $fillable = [
        'user_id',
        'coaching_path_id',
        'current_step',
        'completed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<CoachingPath, $this>
     */
    public function coachingPath(): BelongsTo
    {
        return $this->belongsTo(CoachingPath::class);
    }
}
