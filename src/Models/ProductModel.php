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

    // public function getByMaxPrice(float $max): array
    // {
    //     $stmt = Database::get()->query(
    //         'SELECT id, name, price, unit FROM products'
    //     );

    //     $rows = [];
    //     $index = 0;

    //     foreach( $stmt->fetchAll() as $row ) {
    //         if ( $row['price'] <= $max ) {
    //           $rows[$index] = $row;
    //           $index++;  
    //         }
    //     }

    //     return $rows;
    // }

    public function getByMaxPrice(float $max): array
    {
        $stmt = Database::get()->prepare(
            'SELECT id, name, price, unit FROM products
         WHERE is_active = 1 AND price <= :max'
        );
        $stmt->execute(['max' => $max]);
        return $stmt->fetchAll();
    }
}
