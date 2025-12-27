<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\Paths;
use Framework\TemplateEngine;

class AppController
{
    private TemplateEngine $view;
    public function __construct()
    {
        $this->view = new TemplateEngine(Paths::VIEW_PATH);
    }
    public function index()
    {
        echo "Hello from AppController index method!";
    }

    public function about()
    {
        echo $this->view->render('about.php', ['title' => 'About Us', 'dangerousData' => '<script>alert("Hacked!");</script>']);
    }
}
