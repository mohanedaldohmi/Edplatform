<?php
namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void { $this->addRoute('GET', $path, $handler); }
    public function post(string $path, callable $handler): void { $this->addRoute('POST', $path, $handler); }

    private function addRoute(string $method, string $path, callable $handler): void
    {
        $this->routes[$method][$path] = $handler;
    }

    public function dispatch(string $uri, string $method): void
    {
        $path = parse_url($uri, PHP_URL_PATH);
        $path = str_replace('/Edplatform/public', '', $path);
        $handler = $this->routes[$method][$path] ?? null;

        if ($handler) {
            call_user_func($handler);
            return;
        }

        http_response_code(404);
        echo '404 Not Found';
    }
}
