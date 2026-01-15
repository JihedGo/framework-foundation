<?php

declare(strict_types=1);
include __DIR__ . "/../../vendor/autoload.php";
use function App\Config\registerRoutes; // to autoload function
use Framework\App;

$app = new App();
/*$app->get('/', [HomeController::class, 'home']);
$app->get('/app', [AppController::class, 'index']);
$app->get('/about', [AppController::class, 'about']);*/
registerRoutes($app);
return $app;
