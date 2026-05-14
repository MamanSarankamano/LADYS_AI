<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Community;

use App\Domains\Community\Services\TestimonyModerationService;
use App\Http\Controllers\Api\V1\ApiController;
use App\Models\Testimonial;
use App\Models\TestimonialComment;
use App\Models\TestimonialReaction;
use App\Enums\RoleSlug;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class TestimonyController extends ApiController
{
    public function index(): JsonResponse
    {
        $items = Testimonial::query()
            ->where('is_valid', true)
            ->withCount(['comments', 'reactions'])
            ->orderByDesc('created_at')
            ->limit(50)
            ->get()
            ->map(function (Testimonial $t) {
                $payload = $t->toArray();
                if ($t->is_anonymous) {
                    $payload['user'] = null;
                } else {
                    $payload['user'] = $t->user()->select('id', 'name')->first();
                }

                return $payload;
            });

        return $this->ok($items);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:10000'],
            'is_anonymous' => ['sometimes', 'boolean'],
        ]);

        $t = Testimonial::query()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
            'is_anonymous' => $validated['is_anonymous'] ?? true,
            'is_valid' => false,
        ]);

        return $this->ok($t, 201);
    }

    public function storeComment(Request $request, Testimonial $testimonial): JsonResponse
    {
        if (! $testimonial->is_valid) {
            return $this->error('Témoignage non disponible.', 404);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
            'is_anonymous' => ['sometimes', 'boolean'],
        ]);

        $comment = TestimonialComment::query()->create([
            'testimonial_id' => $testimonial->id,
            'user_id' => ($validated['is_anonymous'] ?? false) ? null : $request->user()->id,
            'body' => $validated['body'],
            'is_anonymous' => (bool) ($validated['is_anonymous'] ?? false),
        ]);

        return $this->ok($comment, 201);
    }

    public function storeReaction(Request $request, Testimonial $testimonial): JsonResponse
    {
        if (! $testimonial->is_valid) {
            return $this->error('Témoignage non disponible.', 404);
        }

        $validated = $request->validate([
            'reaction_type' => ['sometimes', 'string', 'max:32'],
        ]);

        $reaction = TestimonialReaction::query()->updateOrCreate(
            [
                'testimonial_id' => $testimonial->id,
                'user_id' => $request->user()->id,
            ],
            [
                'reaction_type' => $validated['reaction_type'] ?? 'support',
            ],
        );

        return $this->ok($reaction, 201);
    }

    public function moderate(Request $request, Testimonial $testimonial, TestimonyModerationService $moderation): JsonResponse
    {
        if (! $request->user()->hasRole(RoleSlug::Admin)) {
            return $this->error('Non autorisé.', 403);
        }

        $validated = $request->validate([
            'is_valid' => ['required', 'boolean'],
        ]);

        return $this->ok($moderation->setValidity($testimonial, $validated['is_valid']));
    }
}
