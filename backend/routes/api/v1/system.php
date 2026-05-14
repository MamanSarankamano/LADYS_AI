<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\System\StatusController;
use Illuminate\Support\Facades\Route;

Route::get('status', [StatusController::class, 'show'])->name('system.status');
