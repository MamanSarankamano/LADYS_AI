<?php

declare(strict_types=1);

namespace App\Domains\AnonymousQuestions\Services;

use App\Models\AnonymousQuestion;
use App\Models\AnonymousQuestionReply;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final class QuestionRoutingService
{
    public function submit(User $user, string $body): AnonymousQuestion
    {
        return AnonymousQuestion::query()->create([
            'user_id' => $user->id,
            'body' => $body,
            'status' => 'pending',
            'is_faq' => false,
        ]);
    }

    /**
     * @return Collection<int, AnonymousQuestion>
     */
    public function listFaq(): Collection
    {
        return AnonymousQuestion::query()
            ->where('is_faq', true)
            ->where('status', 'answered')
            ->with('replies')
            ->orderByDesc('updated_at')
            ->limit(50)
            ->get();
    }

    /**
     * @return Collection<int, AnonymousQuestion>
     */
    public function listForUser(User $user): Collection
    {
        return AnonymousQuestion::query()
            ->where('user_id', $user->id)
            ->with('replies')
            ->orderByDesc('created_at')
            ->get();
    }

    public function replyFromMidwife(User $midwife, int $questionId, string $body): AnonymousQuestionReply
    {
        return DB::transaction(function () use ($midwife, $questionId, $body): AnonymousQuestionReply {
            $question = AnonymousQuestion::query()->lockForUpdate()->findOrFail($questionId);

            $reply = AnonymousQuestionReply::query()->create([
                'anonymous_question_id' => $question->id,
                'midwife_id' => $midwife->id,
                'body' => $body,
            ]);

            $question->forceFill([
                'status' => 'answered',
                'answered_at' => now(),
                'assigned_midwife_id' => $midwife->id,
            ])->save();

            return $reply;
        });
    }

    public function markAsFaq(int $questionId, bool $isFaq): AnonymousQuestion
    {
        $question = AnonymousQuestion::query()->findOrFail($questionId);
        $question->is_faq = $isFaq;
        $question->save();

        return $question;
    }
}
