<?php

// front controller aqui, antes de entrar em cada arquivo, passará por aqui primeiro

if (!array_key_exists('PATH_INFO', $_SERVER) || $_SERVER['PATH_INFO'] === '/') {
    require_once __DIR__ . '/../listagem.php';
} else if($_SERVER['PATH_INFO'] === '/cadastro') {
    require_once __DIR__ . '/../cadastro.php';
} else if($_SERVER['PATH_INFO'] == 'editar') {
    require_once __DIR__ . '/../editar.php';
} else {
    http_response_code(404);
}