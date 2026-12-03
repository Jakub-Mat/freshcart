<?php

spl_autoload_register(function (string $class) {
    // "App\Models\Product" -> "App/Models/Product" -> "Models/Product"
    $path = str_replace('\\', '/', $class);
    $path = substr($path, strlen('App/'));

    require __DIR__ . '/src/' . $path . '.php';
});