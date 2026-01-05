<?php

namespace App\Http;

use App\Http\Request;
use App\Http\Response;

class Router
{
    public function handle(Request $request): Response
    {
        $routes = json_decode(
            file_get_contents(__DIR__ . '/../../config/routes.json'),
            true
        );

        if (!isset($routes[$request->uri])) {
            return new Response('Route not found', 404);
        }

        $route = $routes[$request->uri];

        $controllerName = 'App\\Controllers\\' . $route['controller'];

        if (!class_exists($controllerName)) {
            return new Response('Controller not found', 500);
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $route['method'])) {
            return new Response('Method not found', 500);
        }

        return $controller->{$route['method']}();
    }
}

?>