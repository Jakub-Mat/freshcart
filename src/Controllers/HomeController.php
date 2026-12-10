<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\ProductModel;

class HomeController
{
    public function index(): void
    {
        $model = new ProductModel();

        View::render('home', [
            'title' => 'Produkty',
            'products' => $model->getAll()
        ]);
    }

    public function about(): void
    {
        View::render('about', ['title' => 'O nás']);
    }

        public function welcome(): void
    {
        View::render('welcome', ['title' => 'Vítejte']);
    }
}
