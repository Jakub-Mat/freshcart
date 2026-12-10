<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Cart;
use App\Core\Csrf;
use App\Core\Router;
use App\Core\View;
use App\Models\OrderModel;
use App\Models\ProductModel;
use Throwable;

class OrderController
{
    public function create(): void
    {
        Auth::requireRole('consumer');
        $user = Auth::user();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Csrf::verify($_POST['csrf'] ?? null)) {
            Router::redirect('cart');
        }

        $items = Cart::items();
        if ($items === []) {
            $_SESSION['flash'] = 'Košík je prázdný, není co objednat.';
            Router::redirect('cart');
        }

        $products = (new ProductModel())->getActiveByIds(array_keys($items));

        $lines = [];
        foreach ($items as $id => $quantity) {
            $product = $products[(int) $id] ?? null;
            if ($product === null) {
                $_SESSION['flash'] = 'Některý produkt už není dostupný. Zkontrolujte košík a objednávku odešlete znovu.';
                Router::redirect('cart');
            }
            $lines[] = [
                'supplier_id' => $product['supplier_id'],
                'product_id' => (int) $product['id'],
                'name' => $product['name'],
                'unit' => $product['unit'],
                'price' => $product['price'],
                'quantity' => (int) $quantity,
            ];
        }

        try {
            $count = (new OrderModel())->createFromLines((int) $user['id'], $lines);
        } catch (Throwable $e) {
            error_log('Chyba při ukládání objednávky: ' . $e->getMessage());
            $_SESSION['flash'] = 'Objednávku se nepodařilo uložit, zkuste to prosím znovu.';
            Router::redirect('cart');
        }

        Cart::clear();
        $_SESSION['flash'] = $count === 1
            ? 'Objednávka byla odeslána.'
            : "Objednávka byla odeslána a rozdělena podle dodavatelů (počet objednávek: $count).";
        Router::redirect('orders');
    }

    public function index(): void
    {
        Auth::requireRole('consumer');
        $user = Auth::user();

        View::render('orders', [
            'title' => 'Moje objednávky',
            'orders' => (new OrderModel())->getByConsumer((int) $user['id']),
        ]);
    }
}