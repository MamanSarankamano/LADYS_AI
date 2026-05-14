<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V1;

use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AuthRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_returns_token_and_user(): void
    {
        $this->seed(RoleSeeder::class);

        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Marie Test',
            'email' => 'marie@example.test',
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.user.email', 'marie@example.test')
            ->assertJsonStructure(['data' => ['token', 'user', 'token_type']]);
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->seed(RoleSeeder::class);

        $this->getJson('/api/v1/dashboard')->assertUnauthorized();
    }

    public function test_dashboard_returns_data_for_authenticated_user(): void
    {
        $this->seed(RoleSeeder::class);

        $register = $this->postJson('/api/v1/auth/register', [
            'name' => 'Awa Test',
            'email' => 'awa@example.test',
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
        ]);

        $token = $register->json('data.token');

        $this->getJson('/api/v1/dashboard', [
            'Authorization' => 'Bearer '.$token,
        ])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'predictions',
                    'quick_articles',
                    'recent_notifications',
                    'discrete_mode',
                    'slogan',
                ],
            ]);
    }
}
