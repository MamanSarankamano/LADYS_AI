<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Article;
use App\Models\CoachingPath;
use App\Models\HealthCenter;
use App\Models\Video;
use Illuminate\Database\Seeder;

class LadysDemoSeeder extends Seeder
{
    public function run(): void
    {
        Article::query()->firstOrCreate(
            ['slug' => 'comprendre-son-cycle'],
            [
                'title' => 'Comprendre son cycle menstruel',
                'body' => 'Contenu éducatif de démonstration. Consultez une professionnelle de santé pour un avis personnalisé.',
                'is_valid' => true,
                'category' => 'menstruations',
                'locale' => 'fr',
            ],
        );

        Article::query()->firstOrCreate(
            ['slug' => 'hygiene-intime'],
            [
                'title' => 'Hygiène intime au quotidien',
                'body' => 'Contenu éducatif de démonstration.',
                'is_valid' => true,
                'category' => 'sante_intime',
                'locale' => 'fr',
            ],
        );

        Video::query()->firstOrCreate(
            ['video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'],
            [
                'title' => 'Vidéo éducative (exemple)',
                'is_valid' => true,
                'language_code' => 'fr',
                'kind' => 'medical',
            ],
        );

        CoachingPath::query()->firstOrCreate(
            ['slug' => 'cycle-bases'],
            [
                'title' => 'Comprendre son cycle',
                'type' => 'health',
                'description' => 'Notions de base sur le cycle et le calendrier.',
                'step_count' => 5,
            ],
        );

        CoachingPath::query()->firstOrCreate(
            ['slug' => 'confiance-corps'],
            [
                'title' => 'Confiance et image corporelle',
                'type' => 'emotional',
                'description' => 'Exercices doux d’acceptation de soi.',
                'step_count' => 4,
            ],
        );

        CoachingPath::query()->firstOrCreate(
            ['slug' => 'maternite-stress'],
            [
                'title' => 'Gérer le stress en maternité',
                'type' => 'maternity',
                'description' => 'Respiration et routines apaisantes.',
                'step_count' => 6,
            ],
        );

        HealthCenter::query()->firstOrCreate(
            ['name' => 'Centre de santé — Conakry (exemple)'],
            [
                'address' => 'Commune exemple',
                'city' => 'Conakry',
                'country_code' => 'GN',
                'latitude' => 9.5370,
                'longitude' => -13.6785,
                'phone' => '+224000000000',
                'is_emergency_hotline' => false,
            ],
        );

        HealthCenter::query()->firstOrCreate(
            ['name' => 'Urgences maternité (exemple)'],
            [
                'address' => null,
                'city' => 'Conakry',
                'country_code' => 'GN',
                'latitude' => 9.5450,
                'longitude' => -13.6820,
                'phone' => '+224000000001',
                'is_emergency_hotline' => true,
            ],
        );
    }
}
