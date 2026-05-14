<?php

declare(strict_types=1);

return [

    'name' => env('LADYS_APP_NAME', 'LADYS AI'),

    'api' => [
        'version' => 'v1',
    ],

    /*
    |--------------------------------------------------------------------------
    | Domaines applicatifs (alignement cahier des charges)
    |--------------------------------------------------------------------------
    */
    'domains' => [
        'identity' => 'Authentification, profils, rôles',
        'health_tracking' => 'Suivi menstruel, symptômes, irrégularités',
        'pregnancy' => 'Grossesse, maternité, rappels',
        'education' => 'Bibliothèque articles & vidéos multilingues',
        'community' => 'Témoignages, commentaires, modération',
        'questions' => 'Questions anonymes & réponses sages-femmes',
        'coaching' => 'Parcours coaching santé / émotionnel / maternité',
        'facilities' => 'Centres de santé, carte, urgences',
        'notifications' => 'Rappels cycle, grossesse, conseils',
        'ai' => 'Assistant IA préventif (garde-fous médicaux)',
    ],

    'ai' => [
        'openai_model' => env('LADYS_OPENAI_MODEL', 'gpt-4o-mini'),
        'system_prompt' => <<<'PROMPT'
Tu es l’assistante préventive LADYS AI pour la santé des femmes en Afrique francophone.
Tu donnes des informations éducatives générales, sans diagnostic médical.
Si les symptômes semblent graves ou une urgence est possible, insiste pour consulter immédiatement un centre de santé.
Réponds en français sauf demande contraire de l’utilisatrice.
PROMPT,
    ],

    'emergency_numbers' => [
        ['label' => 'SAMU / Urgences (exemple)', 'phone' => '15', 'country' => 'FR'],
        ['label' => 'Police secours (exemple)', 'phone' => '17', 'country' => 'FR'],
        ['label' => 'Numéro national — à adapter (Guinée)', 'phone' => '115', 'country' => 'GN'],
    ],
];
