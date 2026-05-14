<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Identity;

use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;

final class IdentityController extends ApiController
{
    public function status(): JsonResponse
    {
        return $this->ok([
            'domain' => 'identity',
            'description' => (string) config('ladys.domains.identity', ''),
            'status' => 'operational',
            'auth' => [
                'sanctum' => true,
                'email_verification' => true,
                'password_reset' => true,
            ],
        ]);
    }
}
