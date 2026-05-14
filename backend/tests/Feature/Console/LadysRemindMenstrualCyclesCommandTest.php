<?php

declare(strict_types=1);

namespace Tests\Feature\Console;

use App\Enums\RoleSlug;
use App\Models\LadysNotification;
use App\Models\MenstrualCycle;
use App\Models\User;
use Carbon\CarbonImmutable;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class LadysRemindMenstrualCyclesCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_creates_notification_when_next_period_within_window(): void
    {
        $this->seed(RoleSeeder::class);

        $user = User::factory()->create();
        $user->assignRole(RoleSlug::Utilisatrice);

        $start = CarbonImmutable::now()->subDays(26);
        MenstrualCycle::query()->create([
            'user_id' => $user->id,
            'cycle_start' => $start->toDateString(),
            'cycle_end' => $start->addDays(28)->toDateString(),
            'cycle_length_days' => 28,
        ]);

        $this->artisan('ladys:remind-cycles')->assertSuccessful();

        $this->assertDatabaseHas('ladys_notifications', [
            'user_id' => $user->id,
            'type' => 'cycle_approaching',
        ]);
    }

    public function test_command_is_idempotent_same_day(): void
    {
        $this->seed(RoleSeeder::class);

        $user = User::factory()->create();
        $user->assignRole(RoleSlug::Utilisatrice);

        $start = CarbonImmutable::now()->subDays(26);
        MenstrualCycle::query()->create([
            'user_id' => $user->id,
            'cycle_start' => $start->toDateString(),
            'cycle_end' => $start->addDays(28)->toDateString(),
            'cycle_length_days' => 28,
        ]);

        $this->artisan('ladys:remind-cycles')->assertSuccessful();
        $this->artisan('ladys:remind-cycles')->assertSuccessful();

        $count = LadysNotification::query()
            ->where('user_id', $user->id)
            ->where('type', 'cycle_approaching')
            ->count();

        $this->assertSame(1, $count);
    }
}
