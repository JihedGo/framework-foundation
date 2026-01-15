<?php

declare(strict_types=1);

namespace App\Config;
use Framework\App;
use App\Controllers\{HomeController, AppController};

function registerRoutes(App $app): void
{
    $app->get('/', [HomeController::class, 'home']);
    $app->get('/app', [AppController::class, 'index']);
    $app->get('/about', [AppController::class, 'about']);
}
