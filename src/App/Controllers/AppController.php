<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\Paths;
use Framework\TemplateEngine;

class AppController
{

    public function __construct(private TemplateEngine $view) {}
    public function index()
    {
        echo "Hello from AppController index method!";
    }

    public function about()
    {
        echo $this->view->render('about.php', ['title' => 'About Us', 'dangerousData' => '<script>alert("Hacked!");</script>']);
    }
}
