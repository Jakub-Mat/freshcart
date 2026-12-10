<?php

require __DIR__ . '/autoload.php';

use App\Core\Router;

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

$page = $_GET['page'] ?? 'welcome';

if (!is_string($page)) {
    http_response_code(404);
    echo 'Neplatný parametr stránky.';
    exit;
}

$router = new Router();
$router->dispatch($page);