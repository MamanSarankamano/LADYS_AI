<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CoachingPath extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'type',
        'description',
        'step_count',
    ];

    /**
     * @return HasMany<UserCoachingProgress, $this>
     */
    public function userProgress(): HasMany
    {
        return $this->hasMany(UserCoachingProgress::class);
    }
}
