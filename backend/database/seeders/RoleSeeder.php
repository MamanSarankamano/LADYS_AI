<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Administrateur', 'slug' => 'admin'],
            ['name' => 'Sage-femme', 'slug' => 'sage_femme'],
            ['name' => 'Utilisatrice', 'slug' => 'utilisatrice'],
        ];

        foreach ($roles as $attributes) {
            Role::query()->firstOrCreate(
                ['slug' => $attributes['slug']],
                ['name' => $attributes['name']],
            );
        }
    }
}
