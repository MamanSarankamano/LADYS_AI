<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Education;

use App\Enums\RoleSlug;
use App\Http\Controllers\Api\V1\ApiController;
use App\Models\Article;
use App\Models\ArticleAttachment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class EditorialArticleController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $q = Article::query()->with(['attachments', 'author'])->orderByDesc('created_at');

        if (! $request->user()->hasRole(RoleSlug::Admin)) {
            $q->where('author_id', $request->user()->id);
        }

        return $this->ok($q->limit(200)->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
            'category' => ['sometimes', 'string', 'max:64'],
            'locale' => ['sometimes', 'string', 'max:16'],
            'audio_url' => ['sometimes', 'nullable', 'string', 'max:2048'],
            'is_valid' => ['sometimes', 'boolean'],
            'attachments' => ['sometimes', 'array', 'max:30'],
            'attachments.*.title' => ['sometimes', 'nullable', 'string', 'max:255'],
            'attachments.*.url' => ['required_with:attachments', 'string', 'max:2048'],
            'attachments.*.mime_type' => ['sometimes', 'nullable', 'string', 'max:128'],
            'attachments.*.sort_order' => ['sometimes', 'integer', 'min:0', 'max:32767'],
        ]);

        $slug = $this->uniqueSlug(Str::slug($validated['title']));

        $isAdmin = $request->user()->hasRole(RoleSlug::Admin);
        $isValid = $isAdmin && ($validated['is_valid'] ?? false);

        $article = Article::query()->create([
            'title' => $validated['title'],
            'slug' => $slug,
            'body' => $validated['body'] ?? null,
            'category' => $validated['category'] ?? 'menstruations',
            'locale' => $validated['locale'] ?? 'fr',
            'audio_url' => $validated['audio_url'] ?? null,
            'is_valid' => $isValid,
            'author_id' => $request->user()->id,
        ]);

        $this->syncAttachments($article, $validated['attachments'] ?? []);

        return $this->ok($article->fresh()->load(['attachments', 'author']), 201);
    }

    public function update(Request $request, Article $article): JsonResponse
    {
        $user = $request->user();
        if (! $user->hasRole(RoleSlug::Admin) && $article->author_id !== $user->id) {
            return $this->error('Non autorisé.', 403);
        }

        if ($article->is_valid && ! $user->hasRole(RoleSlug::Admin)) {
            return $this->error('Article validé : modification réservée à l’administration.', 403);
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'body' => ['sometimes', 'nullable', 'string'],
            'category' => ['sometimes', 'string', 'max:64'],
            'locale' => ['sometimes', 'string', 'max:16'],
            'audio_url' => ['sometimes', 'nullable', 'string', 'max:2048'],
            'is_valid' => ['sometimes', 'boolean'],
            'attachments' => ['sometimes', 'array', 'max:30'],
            'attachments.*.title' => ['sometimes', 'nullable', 'string', 'max:255'],
            'attachments.*.url' => ['required_with:attachments', 'string', 'max:2048'],
            'attachments.*.mime_type' => ['sometimes', 'nullable', 'string', 'max:128'],
            'attachments.*.sort_order' => ['sometimes', 'integer', 'min:0', 'max:32767'],
        ]);

        if (isset($validated['title'])) {
            $article->title = $validated['title'];
            if (! $article->is_valid || $user->hasRole(RoleSlug::Admin)) {
                $article->slug = $this->uniqueSlug(Str::slug($validated['title']), $article->id);
            }
        }

        foreach (['body', 'category', 'locale', 'audio_url'] as $field) {
            if (array_key_exists($field, $validated)) {
                $article->{$field} = $validated[$field];
            }
        }

        if ($user->hasRole(RoleSlug::Admin) && array_key_exists('is_valid', $validated)) {
            $article->is_valid = (bool) $validated['is_valid'];
        }

        $article->save();

        if (array_key_exists('attachments', $validated)) {
            $this->syncAttachments($article, $validated['attachments']);
        }

        return $this->ok($article->fresh()->load(['attachments', 'author']));
    }

    /**
     * @param  list<array{title?: string|null, url: string, mime_type?: string|null, sort_order?: int}>  $rows
     */
    private function syncAttachments(Article $article, array $rows): void
    {
        $article->attachments()->delete();

        foreach ($rows as $i => $row) {
            ArticleAttachment::query()->create([
                'article_id' => $article->id,
                'title' => $row['title'] ?? null,
                'url' => $row['url'],
                'mime_type' => $row['mime_type'] ?? null,
                'sort_order' => $row['sort_order'] ?? $i,
            ]);
        }
    }

    private function uniqueSlug(string $base, ?int $ignoreArticleId = null): string
    {
        $slug = $base !== '' ? $base : 'article';
        $candidate = $slug;
        $suffix = 0;

        while (true) {
            $q = Article::query()->where('slug', $candidate);
            if ($ignoreArticleId !== null) {
                $q->where('id', '!=', $ignoreArticleId);
            }
            if (! $q->exists()) {
                return $candidate;
            }
            $suffix++;
            $candidate = $slug.'-'.$suffix;
        }
    }
}
