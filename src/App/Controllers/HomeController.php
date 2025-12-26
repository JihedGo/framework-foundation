<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\Paths;
use Framework\TemplateEngine;

class HomeController
{
    private TemplateEngine $view;
    public function __construct()
    {
        $this->view = new TemplateEngine(Paths::VIEW_PATH);
    }
    public function home()
    {
        $secret = 'This is a secret message.';
        $this->view->render('index.php');
    }
}
