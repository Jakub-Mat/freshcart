<?php

namespace App\Models;

use App\Core\Database;

class ProductModel
{
    public function getAll(): array
    {
        $stmt = Database::get()->query(
            'SELECT id, name, price, unit FROM products WHERE is_active = 1'
        );
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT id, name, price, unit FROM products WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }
}