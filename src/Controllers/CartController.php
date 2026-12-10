<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Cart;
use App\Core\Csrf;
use App\Core\Router;
use App\Core\View;
use App\Models\ProductModel;

class CartController
{
    public function index(): void
    {
        Auth::requireRole('consumer');

        $lines = $this->buildLines();
        $total = 0.0;
        foreach ($lines as $line) {
            $total += $line['subtotal'];
        }

        View::render('cart', [
            'title' => 'Košík',
            'lines' => $lines,
            'total' => $total,
            'maxQuantity' => Cart::MAX_QUANTITY,
        ]);
    }

    public function add(): void
    {
        Auth::requireRole('consumer');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && Csrf::verify($_POST['csrf'] ?? null)) {
            $id = $this->readInt('product_id', 1);
            $quantity = $this->readInt('quantity', 1, Cart::MAX_QUANTITY);
            $product = $id === null ? null : (new ProductModel())->getActiveByIds([$id])[$id] ?? null;

            if ($product === null || $quantity === null) {
                $_SESSION['flash'] = 'Produkt se nepodařilo přidat do košíku.';
            } else {
                Cart::add($id, $quantity);
                $_SESSION['flash'] = 'Do košíku bylo přidáno: ' . $product['name'];
            }
        }

        Router::redirect('home');
    }

    public function update(): void
    {
        Auth::requireRole('consumer');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && Csrf::verify($_POST['csrf'] ?? null)) {
            $id = $this->readInt('product_id', 1);
            $action = $_POST['action'] ?? '';

            if ($id !== null && isset(Cart::items()[$id])) {
                if ($action === 'remove') {
                    Cart::remove($id);
                    $_SESSION['flash'] = 'Produkt byl odebrán z košíku.';
                } else {
                    $quantity = $this->readInt('quantity', 0, Cart::MAX_QUANTITY);
                    if ($quantity === null) {
                        $_SESSION['flash'] = 'Množství musí být celé číslo od 0 do ' . Cart::MAX_QUANTITY . '.';
                    } else {
                        Cart::set($id, $quantity);
                        $_SESSION['flash'] = 'Košík byl upraven.';
                    }
                }
            }
        }

        Router::redirect('cart');
    }

    public function clear(): void
    {
        Auth::requireRole('consumer');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && Csrf::verify($_POST['csrf'] ?? null)) {
            Cart::clear();
            $_SESSION['flash'] = 'Košík byl vyprázdněn.';
        }

        Router::redirect('cart');
    }

    private function buildLines(): array
    {
        $items = Cart::items();
        $products = (new ProductModel())->getActiveByIds(array_keys($items));

        $lines = [];
        $removed = false;
        foreach ($items as $id => $quantity) {
            $product = $products[(int) $id] ?? null;
            if ($product === null) {
                Cart::remove((int) $id);
                $removed = true;
                continue;
            }
            $lines[] = [
                'product' => $product,
                'quantity' => (int) $quantity,
                'subtotal' => (float) $product['price'] * (int) $quantity,
            ];
        }

        if ($removed) {
            $_SESSION['flash'] = 'Některé produkty už nejsou dostupné, proto byly z košíku odebrány.';
        }

        return $lines;
    }

    private function readInt(string $key, int $min, int $max = PHP_INT_MAX): ?int
    {
        $value = filter_var($_POST[$key] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => $min, 'max_range' => $max],
        ]);

        return $value === false ? null : $value;
    }
}