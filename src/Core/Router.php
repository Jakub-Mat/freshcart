<?php

namespace App\Core;

use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\AdminController;
use App\Controllers\SuperadminController;
use App\Controllers\SupplierController;
use App\Controllers\CartController;
use App\Controllers\OrderController;

class Router
{
    // Povolené stránky: ?page=... => [třída controlleru, metoda]
    private array $routes = [
        'welcome' => [HomeController::class, 'welcome'],
        'home' => [HomeController::class, 'index'],
        'register' => [AuthController::class, 'register'],
        'login' => [AuthController::class, 'login'],
        'logout' => [AuthController::class, 'logout'],
        'admin' => [AdminController::class, 'index'],
        'admin-approve' => [AdminController::class, 'approve'],
        'admin-user-edit' => [AdminController::class, 'editUser'],
        'superadmin' => [SuperadminController::class, 'index'],
        'superadmin-create-user' => [SuperadminController::class, 'createUser'],
        'superadmin-update-role' => [SuperadminController::class, 'updateRole'],
        'superadmin-reset-password' => [SuperadminController::class, 'resetPassword'],
        'superadmin-delete-user' => [SuperadminController::class, 'deleteUser'],
        'about' => [HomeController::class, 'about'],
        'supplier' => [SupplierController::class, 'index'],
        'supplier-product-new'  => [SupplierController::class, 'create'],
        'supplier-product-edit' => [SupplierController::class, 'edit'],
        'supplier-product-toggle' => [SupplierController::class, 'toggle'],
        'supplier-orders' => [SupplierController::class, 'orders'],
        'supplier-order-complete' => [SupplierController::class, 'completeOrder'],
        'supplier-statistics' => [SupplierController::class, 'statistics'],
        'cart' => [CartController::class, 'index'],
        'cart-add' => [CartController::class, 'add'],
        'cart-update' => [CartController::class, 'update'],
        'cart-clear' => [CartController::class, 'clear'],
        'order-create' => [OrderController::class, 'create'],
        'orders' => [OrderController::class, 'index'],
    ];

    public function dispatch(string $page): void
    {
        if (!isset($this->routes[$page])) {
            http_response_code(404);
            //Special chars je kvůli XSS útokům, aby se neprovedl škodlivý kód, pokud by někdo zadal do URL škodlivý kód.
            View::render('404', ['title' => 'Nenalezeno']);
            return;
        }

        [$class, $method] = $this->routes[$page];

        $controller = new $class();
        $controller->$method();
    }

    // Přesměruje na jinou stránku a ukončí skript
    public static function redirect(string $page): void
    {
        header("Location: index.php?page=" . urlencode($page));
        exit;
    }
}
