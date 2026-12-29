<?php

require __DIR__ . '/../vendor/autoload.php';

use Culturama\src\Presentation\Controller\UserController;
use Culturama\src\Infrastructure\Repository\UserPdoRepository;
use Culturama\src\Infrastructure\Persistence\ConnectionCreator;

$userPdoRepository = new UserPdoRepository(COnnectionCreator::createConnection());

return [
    'GET|/' => new UserController($userPdoRepository),
    'GET|/save-user' => new UserController($userPdoRepository),
    'POST|/save-user' => new UserController($userPdoRepository),
    'GET|/edit-user' => new UserController($userPdoRepository),
    'POST|/edit-user' => new UserController($userPdoRepository),
    'POST|/delete-user' => new UserController($userPdoRepository)
];