<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

$route = trim((string) ($_GET['route'] ?? ''), '/');
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$router->dispatch($method, $route);
