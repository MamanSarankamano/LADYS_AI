<?php

namespace Database\Seeders;

use App\Enums\RoleSlug;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);
        $this->call(LadysDemoSeeder::class);

        $user = User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
            ],
        );

        if (! $user->hasRole(RoleSlug::Utilisatrice)) {
            $user->assignRole(RoleSlug::Utilisatrice);
        }

        $midwife = User::query()->firstOrCreate(
            ['email' => 'sagefemme@example.com'],
            [
                'name' => 'Sage-femme Démo',
                'password' => 'password',
                'email_verified_at' => now(),
            ],
        );
        $midwife->assignRole(RoleSlug::SageFemme);

        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Démo',
                'password' => 'password',
                'email_verified_at' => now(),
            ],
        );
        $admin->assignRole(RoleSlug::Admin);
    }
}
