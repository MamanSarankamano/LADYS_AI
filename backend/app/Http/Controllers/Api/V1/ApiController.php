<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\RespondsWithJson;
use App\Http\Controllers\Controller;

abstract class ApiController extends Controller
{
    use RespondsWithJson;

    /**
     * @return array{domain: string, description: string, status: string}
     */
    protected function domainSummary(string $domainKey): array
    {
        return [
            'domain' => $domainKey,
            'description' => (string) config('ladys.domains.'.$domainKey, ''),
            'status' => 'scaffold',
        ];
    }
}
