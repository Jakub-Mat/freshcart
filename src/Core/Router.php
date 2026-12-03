<?php

namespace App\Core;

use App\Controllers\HomeController;

class Router
{
    // Povolené stránky: ?page=... => [třída controlleru, metoda]
    private array $routes = [
        'home' => [HomeController::class, 'index']
    ];

    public function dispatch(string $page): void
    {
        if (!isset($this->routes[$page])){
            http_response_code(404);
            //Special chars je kvůli XSS útokům, aby se neprovedl škodlivý kód, pokud by někdo zadal do URL škodlivý kód.
            echo "Stránka " . htmlspecialchars($page) . " neexistuje.";
            return;
        }

        [$class, $method] = $this->routes[$page];

        $controller = new $class();
        $controller->$method();
    }
}