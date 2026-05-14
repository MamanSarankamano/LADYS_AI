<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V1;

use Tests\TestCase;

final class StatusEndpointTest extends TestCase
{
    public function test_status_returns_expected_json_shape(): void
    {
        $response = $this->getJson('/api/v1/status');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'application',
                    'api_version',
                    'environment',
                    'timestamp',
                ],
            ]);
    }
}
