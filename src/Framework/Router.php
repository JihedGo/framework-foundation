<?php 

namespace Framework;

class Router 
{
    private array $routes;
    public function add(string $path){
        $this->routes[] = ['path' => $path];
    }
}