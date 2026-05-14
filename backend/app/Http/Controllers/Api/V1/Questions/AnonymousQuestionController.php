<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Questions;

use App\Domains\AnonymousQuestions\Services\QuestionRoutingService;
use App\Http\Controllers\Api\V1\ApiController;
use App\Models\AnonymousQuestion;
use App\Enums\RoleSlug;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AnonymousQuestionController extends ApiController
{
    public function faq(QuestionRoutingService $questions): JsonResponse
    {
        return $this->ok($questions->listFaq());
    }

    public function mine(Request $request, QuestionRoutingService $questions): JsonResponse
    {
        return $this->ok($questions->listForUser($request->user()));
    }

    public function store(Request $request, QuestionRoutingService $questions): JsonResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:10000'],
        ]);

        return $this->ok($questions->submit($request->user(), $validated['body']), 201);
    }

    public function reply(Request $request, AnonymousQuestion $anonymousQuestion, QuestionRoutingService $questions): JsonResponse
    {
        $user = $request->user();
        if (! $user->hasRole(RoleSlug::SageFemme) && ! $user->hasRole(RoleSlug::Admin)) {
            return $this->error('Seules les sages-femmes ou administratrices peuvent répondre.', 403);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:10000'],
        ]);

        return $this->ok($questions->replyFromMidwife($user, $anonymousQuestion->id, $validated['body']), 201);
    }

    public function markFaq(Request $request, AnonymousQuestion $anonymousQuestion, QuestionRoutingService $questions): JsonResponse
    {
        if (! $request->user()->hasRole(RoleSlug::Admin)) {
            return $this->error('Non autorisé.', 403);
        }

        $validated = $request->validate([
            'is_faq' => ['required', 'boolean'],
        ]);

        return $this->ok($questions->markAsFaq($anonymousQuestion->id, $validated['is_faq']));
    }
}
