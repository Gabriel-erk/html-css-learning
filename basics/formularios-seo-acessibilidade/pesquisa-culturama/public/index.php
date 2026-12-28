<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Culturama\src\Presentation\Controller\UserController;

$userController = new UserController();

// front controller aqui, antes de entrar em cada arquivo, passará por aqui primeiro

if (!array_key_exists('PATH_INFO', $_SERVER) || $_SERVER['PATH_INFO'] === '/') {
    $userController->index();
} else if ($_SERVER['PATH_INFO'] === '/cadastro') {
    $userController->store();
} else if ($_SERVER['PATH_INFO'] == '/editar') {
    $userController->update();
} else if ($_SERVER['PATH_INFO'] == '/deletar') {
    $userController->destroy();
} else {
    http_response_code(404);
}