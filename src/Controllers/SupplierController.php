<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Router;
use App\Core\View;
use App\Models\ProductModel;
use App\Core\ImageUploader;
use App\Models\OrderModel;

class SupplierController
{
    private const UNITS = ['ks', 'kg', 'g', 'l', 'ml', 'bal'];

    public function index(): void
    {
        Auth::requireRole('supplier');

        View::render('supplier-products', [
            'title' => 'Moje produkty',
            'products' => (new ProductModel())->getBySupplier(Auth::user()['id']),
        ]);
    }

    public function orders(): void
    {
        Auth::requireRole('supplier');

        View::render('supplier-orders', [
            'title' => 'Objednávky',
            'orders' => (new OrderModel())->getBySupplier(Auth::user()['id']),
        ]);
    }

    public function statistics(): void
    {
        Auth::requireRole('supplier');

        View::render('supplier-statistics', [
            'title' => 'Statistiky produktů',
            'statistics' => (new OrderModel())->getProductStatistics(
                Auth::user()['id']
            ),
        ]);
    }

    public function create(): void
    {
        Auth::requireRole('supplier');

        $errors = [];
        $old = ['name' => '', 'description' => '', 'price' => '', 'unit' => 'ks'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$errors, $old, $price] = $this->readForm();
            // soubor ukládáme až tehdy, když je zbytek formuláře v pořádku
            $image = empty($errors) ? $this->handleImage($errors) : null;

            if (empty($errors)) {
                (new ProductModel())->create(
                    Auth::user()['id'],
                    $old['name'],
                    $old['description'],
                    $price,
                    $old['unit'],
                    $image
                );
                $_SESSION['flash'] = 'Produkt byl přidán.';
                Router::redirect('supplier');
            }
        }

        View::render('supplier-product-form', [
            'title' => 'Nový produkt',
            'formAction' => 'index.php?page=supplier-product-new',
            'units' => self::UNITS,
            'errors' => $errors,
            'old' => $old,
            'currentImage' => null
        ]);
    }

    public function edit(): void
    {
        Auth::requireRole('supplier');

        $supplierId = Auth::user()['id'];
        $model = new ProductModel();

        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $product = $id === false ? null : $model->getOwned($id, $supplierId);

        // cizí nebo neexistující produkt = 404 (neprozradíme, jestli existuje)
        if ($product === null) {
            http_response_code(404);
            View::render('404', ['title' => 'Nenalezeno']);
            exit;
        }

        $errors = [];
        $old = [
            'name' => $product['name'],
            'description' => $product['description'] ?? '',
            'price' => number_format((float) $product['price'], 2, '.', ''),
            'unit' => $product['unit'],
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$errors, $old, $price] = $this->readForm();
            $image = empty($errors) ? $this->handleImage($errors) : null;

            if (empty($errors)) {
                $model->update($id, $supplierId, $old['name'], $old['description'], $price, $old['unit'], $image);

                // nový obrázek nahradil starý, starý soubor proto smažeme z disku
                if ($image !== null && $product['image'] !== null) {
                    ImageUploader::delete($product['image']);
                }

                $_SESSION['flash'] = 'Produkt byl upraven.';
                Router::redirect('supplier');
            }
        }

        View::render('supplier-product-form', [
            'title' => 'Upravit produkt',
            'formAction' => 'index.php?page=supplier-product-edit&id=' . $id,
            'units' => self::UNITS,
            'errors' => $errors,
            'old' => $old,
            'currentImage' => $product['image']
        ]);
    }

    // Skrytí / znovuzobrazení produktu (místo mazání, kvůli budoucím objednávkám)
    public function toggle(): void
    {
        Auth::requireRole('supplier');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && Csrf::verify($_POST['csrf'] ?? null)) {
            $id = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
            $active = ($_POST['active'] ?? '') === '1';

            if ($id !== false && (new ProductModel())->setActive($id, Auth::user()['id'], $active)) {
                $_SESSION['flash'] = $active ? 'Produkt je opět zobrazen.' : 'Produkt byl skryt.';
            }
        }

        Router::redirect('supplier');
    }

    public function completeOrder(): void
    {
        Auth::requireRole('supplier');

        if (
            $_SERVER['REQUEST_METHOD'] === 'POST'
            && Csrf::verify($_POST['csrf'] ?? null)
        ) {
            $orderId = filter_var(
                $_POST['order_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if ($orderId !== false && $orderId !== null) {
                $success = (new OrderModel())->markDone(
                    $orderId,
                    Auth::user()['id']
                );

                $_SESSION['flash'] = $success
                    ? 'Objednávka byla označena jako vyřízená.'
                    : 'Objednávku se nepodařilo změnit.';
            }
        }

        Router::redirect('supplier-orders');
    }

    // Načte a zvaliduje formulář. Vrací [chyby, hodnoty pro znovuvyplnění, cena jako číslo]
    private function readForm(): array
    {
        $errors = [];
        $values = [
            'name' => trim($this->post('name')),
            'description' => trim($this->post('description')),
            'price' => trim($this->post('price')),
            'unit' => $this->post('unit'),
        ];

        if (!Csrf::verify($_POST['csrf'] ?? null)) {
            $errors[] = 'Neplatný bezpečnostní token. Zkuste to prosím znovu.';
        }
        if ($values['name'] === '' || mb_strlen($values['name']) > 150) {
            $errors[] = 'Název musí být vyplněn a nesmí být delší než 150 znaků.';
        }
        if (mb_strlen($values['description']) > 2000) {
            $errors[] = 'Popis může mít nejvýše 2000 znaků.';
        }

        $price = $this->parsePrice($values['price']);
        if ($price === null) {
            $errors[] = 'Cena musí být kladné číslo, nejvýše na 2 desetinná místa (např. 29,90).';
        }
        if (!in_array($values['unit'], self::UNITS, true)) {
            $errors[] = 'Neplatná jednotka.';
        }

        return [$errors, $values, $price];
    }

    // Přijme "29,90" i "29.90"; vrací null, pokud to není kladná cena
    private function parsePrice(string $text): ?float
    {
        if (!preg_match('/^\d{1,8}([.,]\d{1,2})?$/', $text)) {
            return null;
        }
        $price = (float) str_replace(',', '.', $text);

        return $price > 0 ? $price : null;
    }

    private function post(string $key): string
    {
        $value = $_POST[$key] ?? '';
        return is_string($value) ? $value : '';
    }

    // Zpracuje nahraný obrázek. Vrací název souboru, nebo null (nic nenahráno / chyba, ta se přidá do $errors)
    private function handleImage(array &$errors): ?string
    {
        $file = $_FILES['image'] ?? null;

        if (!is_array($file) || ($file['error'] ?? null) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        try {
            return ImageUploader::save($file);
        } catch (\RuntimeException $e) {
            $errors[] = $e->getMessage();
            return null;
        }
    }
}
