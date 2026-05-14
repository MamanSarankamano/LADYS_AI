<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnonymousQuestion extends Model
{
    protected $fillable = [
        'user_id',
        'body',
        'status',
        'is_faq',
        'assigned_midwife_id',
        'answered_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_faq' => 'boolean',
            'answered_at' => 'datetime',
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
     * @return BelongsTo<User, $this>
     */
    public function assignedMidwife(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_midwife_id');
    }

    /**
     * @return HasMany<AnonymousQuestionReply, $this>
     */
    public function replies(): HasMany
    {
        return $this->hasMany(AnonymousQuestionReply::class);
    }
}
