<?php
require_once __DIR__ . '/../app/bootstrap.php';

use App\Core\Router;

$router = new Router();

$router->get('/', function () {
    include __DIR__ . '/views/home.php';
});

$router->get('/post', function () {
    include __DIR__ . '/views/post.php';
});

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
