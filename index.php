<?php

require __DIR__ . '/autoload.php';

use App\Core\Router;

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

$page = $_GET['page'] ?? 'home';

$router = new Router();
$router->dispatch($page);