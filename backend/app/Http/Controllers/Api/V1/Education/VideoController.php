<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Education;

use App\Domains\EducationalContent\Services\ContentCatalogService;
use App\Http\Controllers\Api\V1\ApiController;
use App\Enums\RoleSlug;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class VideoController extends ApiController
{
    public function index(Request $request, ContentCatalogService $catalog): JsonResponse
    {
        $onlyValid = ! $request->user()?->hasRole(RoleSlug::Admin);

        $videos = $catalog->listVideos(
            $request->query('language'),
            $request->query('kind'),
            $onlyValid,
        );

        return $this->ok($videos);
    }
}
