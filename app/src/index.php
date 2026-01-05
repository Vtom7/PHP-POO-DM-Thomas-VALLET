<?php

require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Http\Request;
use App\Http\Router;

$request = new Request();
$router = new Router();

$routes = json_decode(file_get_contents(__DIR__ . '/../config/routes.json'), true);

$uri = $request->getUri();

if (!isset($routes[$uri])) {
    http_response_code(404);
    exit('Route not found');
}

echo "Route autorisée";

$response = $router->match($request);
$response->send();

?>