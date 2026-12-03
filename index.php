<?php

//vypsání chyb pro apache2:
// sudo tail -n 20 /var/log/apache2/error.log
//jak spustit php server:
// sudo service apache2 start && sudo service mariadb start
//a nezapomeň dát install z install.sql

require __DIR__ . '/autoload.php';

use App\Core\Router;

$page = $_GET['page'] ?? 'home';

$router = new Router();
$router->dispatch($page);
