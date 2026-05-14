<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V1;

use App\Enums\RoleSlug;
use App\Models\Article;
use App\Models\PushSubscription;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

final class EditorialAndPushApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_sage_femme_can_create_draft_article_with_attachments(): void
    {
        $this->seed(RoleSeeder::class);

        $midwife = User::factory()->create(['email' => 'sf@example.com']);
        $midwife->assignRole(RoleSlug::SageFemme);

        Sanctum::actingAs($midwife);

        $response = $this->postJson('/api/v1/education/editorial/articles', [
            'title' => 'Conseils nutrition',
            'body' => 'Brouillon.',
            'locale' => 'fr',
            'category' => 'nutrition',
            'audio_url' => 'https://example.com/audio.mp3',
            'attachments' => [
                ['title' => 'Fiche PDF', 'url' => 'https://example.com/fiche.pdf', 'mime_type' => 'application/pdf', 'sort_order' => 0],
            ],
        ]);

        $response->assertCreated();
        $slug = $response->json('data.slug');
        $this->assertNotNull($slug);

        $article = Article::query()->where('slug', $slug)->first();
        $this->assertNotNull($article);
        $this->assertFalse($article->is_valid);
        $this->assertSame('https://example.com/audio.mp3', $article->audio_url);
        $this->assertCount(1, $article->attachments);
    }

    public function test_authenticated_user_can_register_web_push_subscription(): void
    {
        $this->seed(RoleSeeder::class);

        $user = User::factory()->create();
        $user->assignRole(RoleSlug::Utilisatrice);

        Sanctum::actingAs($user);

        $endpoint = 'https://push.example.test/'.str_repeat('a', 40);

        $response = $this->postJson('/api/v1/notifications/web-push/subscribe', [
            'endpoint' => $endpoint,
            'keys' => [
                'p256dh' => str_repeat('B', 80),
                'auth' => str_repeat('C', 24),
            ],
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('push_subscriptions', [
            'user_id' => $user->id,
            'endpoint' => $endpoint,
        ]);

        $this->deleteJson('/api/v1/notifications/web-push/unsubscribe', [
            'endpoint' => $endpoint,
        ])->assertOk();

        $this->assertSame(0, PushSubscription::query()->where('endpoint', $endpoint)->count());
    }
}
