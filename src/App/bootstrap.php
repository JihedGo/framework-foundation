<?php

declare(strict_types=1);
include __DIR__ . "/../../vendor/autoload.php";

use App\Controllers\{HomeController, AppController};
use Framework\App;

$app = new App();
$app->get('/', [HomeController::class, 'home']);
$app->get('/app', [AppController::class, 'index']);
$app->get('/about', [AppController::class, 'about']);
return $app;
