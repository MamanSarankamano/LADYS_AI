<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnonymousQuestionReply extends Model
{
    protected $fillable = [
        'anonymous_question_id',
        'midwife_id',
        'body',
    ];

    /**
     * @return BelongsTo<AnonymousQuestion, $this>
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(AnonymousQuestion::class, 'anonymous_question_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function midwife(): BelongsTo
    {
        return $this->belongsTo(User::class, 'midwife_id');
    }
}
