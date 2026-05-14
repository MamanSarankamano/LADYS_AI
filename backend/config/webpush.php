<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Clés VAPID (Web Push)
    |--------------------------------------------------------------------------
    | Génération (exemple) : npx web-push generate-vapid-keys
    | public → VAPID_PUBLIC_KEY, private → VAPID_PRIVATE_KEY
    | Le front doit exposer la clé publique (variable d’environnement Vite).
    */
    'vapid' => [
        'public_key' => env('VAPID_PUBLIC_KEY', ''),
        'private_key' => env('VAPID_PRIVATE_KEY', ''),
        'subject' => env('VAPID_SUBJECT', 'mailto:contact@ladys.local'),
    ],

];
