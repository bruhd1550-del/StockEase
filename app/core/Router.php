<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler, bool $auth = true): void
    {
        $this->routes['GET'][$path] = [$handler, $auth];
    }

    public function post(string $path, callable $handler, bool $auth = true): void
    {
        $this->routes['POST'][$path] = [$handler, $auth];
    }

    public function dispatch(string $method, string $path): void
    {
        $match = $this->routes[$method][$path] ?? null;
        if ($match === null) {
            http_response_code(404);
            (new Controller())->render('errors/404', ['title' => 'Page not found']);
            return;
        }
        [$handler, $auth] = $match;
        if ($auth && empty($_SESSION['user'])) {
            \redirect('login');
        }
        $handler();
    }
}
