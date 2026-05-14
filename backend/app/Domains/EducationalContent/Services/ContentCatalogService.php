<?php

declare(strict_types=1);

namespace App\Domains\EducationalContent\Services;

use App\Models\Article;
use App\Models\Video;
use Illuminate\Support\Collection;

final class ContentCatalogService
{
    /**
     * @return Collection<int, Article>
     */
    public function listArticles(?string $category, ?string $locale, bool $onlyValid = true): Collection
    {
        $q = Article::query()->orderByDesc('created_at');

        if ($onlyValid) {
            $q->where('is_valid', true);
        }

        if ($category !== null && $category !== '') {
            $q->where('category', $category);
        }

        if ($locale !== null && $locale !== '') {
            $q->where('locale', $locale);
        }

        return $q->limit(100)->get();
    }

    /**
     * @return Collection<int, Article>
     */
    public function latestArticles(int $limit, string $locale): Collection
    {
        return Article::query()
            ->where('is_valid', true)
            ->where('locale', $locale)
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

    public function findArticleBySlug(string $slug): ?Article
    {
        return Article::query()
            ->where('slug', $slug)
            ->where('is_valid', true)
            ->with('attachments')
            ->first();
    }

    /**
     * @return Collection<int, Video>
     */
    public function listVideos(?string $language, ?string $kind, bool $onlyValid = true): Collection
    {
        $q = Video::query()->orderByDesc('created_at');

        if ($onlyValid) {
            $q->where('is_valid', true);
        }

        if ($language !== null && $language !== '') {
            $q->where('language_code', $language);
        }

        if ($kind !== null && $kind !== '') {
            $q->where('kind', $kind);
        }

        return $q->limit(100)->get();
    }
}
