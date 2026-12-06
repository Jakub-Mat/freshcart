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

    public function getByMaxPrice(float $max): array
    {
        $stmt = Database::get()->prepare(
            'SELECT id, name, price, unit FROM products
         WHERE is_active = 1 AND price <= :max'
        );
        $stmt->execute(['max' => $max]);
        return $stmt->fetchAll();
    }

    public function getBySupplier(int $supplierId): array
    {
        $stmt = Database::get()->prepare(
            'SELECT id, name, description, price, unit, is_active
         FROM products
         WHERE supplier_id = :supplier_id
         ORDER BY is_active DESC, name'
        );
        $stmt->execute(['supplier_id' => $supplierId]);
        return $stmt->fetchAll();
    }

    public function getOwned(int $id, int $supplierId): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT id, name, description, price, unit, is_active
         FROM products
         WHERE id = :id AND supplier_id = :supplier_id'
        );
        $stmt->execute(['id' => $id, 'supplier_id' => $supplierId]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public function create(int $supplierId, string $name, string $description, float $price, string $unit): void
    {
        $stmt = Database::get()->prepare(
            'INSERT INTO products (supplier_id, name, description, price, unit)
         VALUES (:supplier_id, :name, :description, :price, :unit)'
        );
        $stmt->execute([
            'supplier_id' => $supplierId,
            'name' => $name,
            'description' => $description === '' ? null : $description,
            'price' => $price,
            'unit' => $unit,
        ]);
    }

    public function update(int $id, int $supplierId, string $name, string $description, float $price, string $unit): void
    {
        $stmt = Database::get()->prepare(
            'UPDATE products
         SET name = :name, description = :description, price = :price, unit = :unit
         WHERE id = :id AND supplier_id = :supplier_id'
        );
        $stmt->execute([
            'name' => $name,
            'description' => $description === '' ? null : $description,
            'price' => $price,
            'unit' => $unit,
            'id' => $id,
            'supplier_id' => $supplierId,
        ]);
    }

    public function setActive(int $id, int $supplierId, bool $active): bool
    {
        $stmt = Database::get()->prepare(
            'UPDATE products SET is_active = :active
         WHERE id = :id AND supplier_id = :supplier_id'
        );
        $stmt->execute(['active' => $active ? 1 : 0, 'id' => $id, 'supplier_id' => $supplierId]);

        return $stmt->rowCount() > 0;
    }
}
