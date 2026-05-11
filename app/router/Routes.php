<?php 
namespace app\router;

class Routes
{
    private array $routes = [];

    public function addRoutes(string $method, string $route, string $controller)
    {
        $this->routes[$method][$route] = $controller;
    }

    public function getRoutes() : array
    {
        return $this->routes;
    }
}





?>