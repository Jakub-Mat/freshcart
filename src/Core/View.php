<?php

namespace App\Core;

class View
{
    public static function render(string $template, array $data = []): void
    {
        //data['products'] se v šabloně stane proměnnou products
        extract($data, EXTR_SKIP);

        //proměnné, které mají k dispozici všechny šablony
        $currentUser = Auth::user();
        $csrfToken = Csrf::token();
        $cartCount = Cart::count();
        $roleNames = [
            'consumer' => 'konzument',
            'supplier' => 'dodavatel',
            'admin' => 'administrátor',
            'superadmin' => 'superadmin',
        ];
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $activePage = $_GET['page'] ?? 'welcome';

        //1)vykreslíme šablonu stránky do paměti
        ob_start();
        require __DIR__ . '/../../views/' . $template . '.php';
        $content = ob_get_clean();

        //2) vložíme ji do společného layoutu
        require __DIR__ . '/../../views/layout.php';
    }

}