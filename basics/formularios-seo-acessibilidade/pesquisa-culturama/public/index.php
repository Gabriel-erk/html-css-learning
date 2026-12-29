<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Culturama\src\Presentation\Controller\UserController;

// front controller aqui, antes de entrar em cada arquivo, passará por aqui primeiro

$routes = require_once __DIR__ . '/../config/routes.php';
$currentRoute = $_SERVER['REQUEST_METHOD'] . '|' . $_SERVER['PATH_INFO'];

if (!in_array($currentRoute, $routes)) {
    http_response_code(404);
}

$controller = $routes[$currentRoute];

if ($currentRoute == 'GET|/') {
    $controller->index();
} else if ($currentRoute == 'GET|/save-user' || $currentRoute == 'POST|/save-user') {
    $controller->store();
} else if ($currentRoute == 'GET|/edit-user' || $currentRoute == 'POST|/edit-user') {
    $controller->update();
} else if ($currentRoute == 'POST|/delete-user') {
    $controller->delete();
}