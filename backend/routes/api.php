<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API LADYS AI — point d'entrée
|--------------------------------------------------------------------------
| Les routes versionnées sont découpées par domaine dans routes/api/v1/.
*/

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    require __DIR__.'/api/v1/system.php';
    require __DIR__.'/api/v1/auth.php';
    require __DIR__.'/api/v1/dashboard.php';
    require __DIR__.'/api/v1/identity.php';
    require __DIR__.'/api/v1/health_tracking.php';
    require __DIR__.'/api/v1/pregnancy.php';
    require __DIR__.'/api/v1/education.php';
    require __DIR__.'/api/v1/community.php';
    require __DIR__.'/api/v1/questions.php';
    require __DIR__.'/api/v1/coaching.php';
    require __DIR__.'/api/v1/facilities.php';
    require __DIR__.'/api/v1/notifications.php';
    require __DIR__.'/api/v1/ai.php';
});
