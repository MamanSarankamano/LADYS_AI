<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Testimonial extends Model
{
    protected $fillable = [
        'user_id',
        'body',
        'is_valid',
        'is_anonymous',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_valid' => 'boolean',
            'is_anonymous' => 'boolean',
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
     * @return HasMany<TestimonialComment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(TestimonialComment::class);
    }

    /**
     * @return HasMany<TestimonialReaction, $this>
     */
    public function reactions(): HasMany
    {
        return $this->hasMany(TestimonialReaction::class);
    }
}
