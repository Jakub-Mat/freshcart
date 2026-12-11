<?php

namespace App\Models;

use App\Core\Database;

class ProductModel
{
    public function getAll(): array
    {
        $stmt = Database::get()->query(
            'SELECT p.id, p.name, p.description, p.price, p.unit, p.image
         FROM products p
         JOIN users u ON u.id = p.supplier_id
         WHERE p.is_active = 1 AND u.is_approved = 1'
        );
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT id, name, price, unit, image FROM products WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public function getActiveByIds(array $ids): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if ($ids === []) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = Database::get()->prepare(
            "SELECT p.id, p.supplier_id, p.name, p.price, p.unit, p.image, u.name AS supplier_name
         FROM products p
         JOIN users u ON u.id = p.supplier_id
         WHERE p.is_active = 1 AND u.is_approved = 1 AND p.id IN ($placeholders)"
        );
        $stmt->execute($ids);

        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[(int) $row['id']] = $row;
        }
        return $result;
    }

    public function getByMaxPrice(float $max): array
    {
        $stmt = Database::get()->prepare(
            'SELECT id, name, price, unit, image FROM products
         WHERE is_active = 1 AND price <= :max'
        );
        $stmt->execute(['max' => $max]);
        return $stmt->fetchAll();
    }

    public function getBySupplier(int $supplierId): array
    {
        $stmt = Database::get()->prepare(
            'SELECT id, name, description, price, unit, image, is_active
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
            'SELECT id, name, description, price, unit, image, is_active
         FROM products
         WHERE id = :id AND supplier_id = :supplier_id'
        );
        $stmt->execute(['id' => $id, 'supplier_id' => $supplierId]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public function create(int $supplierId, string $name, string $description, float $price, string $unit, ?string $image = null): void
    {
        $stmt = Database::get()->prepare(
            'INSERT INTO products (supplier_id, name, description, price, unit, image)
         VALUES (:supplier_id, :name, :description, :price, :unit, :image)'
        );
        $stmt->execute([
            'supplier_id' => $supplierId,
            'name' => $name,
            'description' => $description === '' ? null : $description,
            'price' => $price,
            'unit' => $unit,
            'image' => $image,
        ]);
    }

    public function update(int $id, int $supplierId, string $name, string $description, float $price, string $unit, ?string $image = null): void
    {
        // COALESCE: když není nahrán nový obrázek (null), zůstane ten původní
        $stmt = Database::get()->prepare(
            'UPDATE products
         SET name = :name, description = :description, price = :price, unit = :unit,
             image = COALESCE(:image, image)
         WHERE id = :id AND supplier_id = :supplier_id'
        );
        $stmt->execute([
            'name' => $name,
            'description' => $description === '' ? null : $description,
            'price' => $price,
            'unit' => $unit,
            'image' => $image,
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
