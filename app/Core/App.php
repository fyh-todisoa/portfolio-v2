<?php

namespace App\Core;

/**
 * Application Bootstrap
 * Point d'entrée de l'application MVC
 */
class App
{
    protected Router $router;

    public function __construct()
    {
        $this->router = new Router();
    }

    public function run(): void
    {
        $this->loadRoutes();
        $this->router->dispatch();
    }

    private function loadRoutes(): void
    {
        $routes = require BASE_PATH . '/config/routes.php';
        foreach ($routes as $route) {
            $this->router->add(
                $route['method'],
                $route['uri'],
                $route['controller'],
                $route['action']
            );
        }
    }
}
