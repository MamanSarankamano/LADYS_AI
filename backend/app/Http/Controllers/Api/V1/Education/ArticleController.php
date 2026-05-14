<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Education;

use App\Domains\EducationalContent\Services\ContentCatalogService;
use App\Http\Controllers\Api\V1\ApiController;
use App\Models\Article;
use App\Enums\RoleSlug;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ArticleController extends ApiController
{
    public function index(Request $request, ContentCatalogService $catalog): JsonResponse
    {
        $onlyValid = ! $request->user()?->hasRole(RoleSlug::Admin);

        $articles = $catalog->listArticles(
            $request->query('category'),
            $request->query('locale'),
            $onlyValid,
        );

        return $this->ok($articles);
    }

    public function show(string $slug, ContentCatalogService $catalog): JsonResponse
    {
        $article = $catalog->findArticleBySlug($slug);

        if ($article === null) {
            return $this->error('Article introuvable.', 404);
        }

        return $this->ok($article);
    }

    public function validateArticle(Request $request, Article $article): JsonResponse
    {
        if (! $request->user()->hasRole(RoleSlug::Admin)) {
            return $this->error('Non autorisé.', 403);
        }

        $validated = $request->validate([
            'is_valid' => ['required', 'boolean'],
        ]);

        $article->is_valid = $validated['is_valid'];
        $article->save();

        return $this->ok($article);
    }
}
