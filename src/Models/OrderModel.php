<?php

namespace App\Models;

use App\Core\Database;
use Throwable;

class OrderModel
{
    public function createFromLines(int $consumerId, array $lines): int
    {
        // [id dodavatele => [jeho řádky]]
        $bySupplier = [];
        foreach ($lines as $line) {
            $bySupplier[(int) $line['supplier_id']][] = $line;
        }

        $pdo = Database::get();
        $insertOrder = $pdo->prepare(
            'INSERT INTO orders (consumer_id, supplier_id) VALUES (:consumer_id, :supplier_id)'
        );
        $insertItem = $pdo->prepare(
            'INSERT INTO order_items (order_id, product_id, product_name, unit, unit_price, quantity)
             VALUES (:order_id, :product_id, :product_name, :unit, :unit_price, :quantity)'
        );

        $pdo->beginTransaction();
        try {
            foreach ($bySupplier as $supplierId => $supplierLines) {
                $insertOrder->execute([
                    'consumer_id' => $consumerId,
                    'supplier_id' => $supplierId,
                ]);
                $orderId = (int) $pdo->lastInsertId();

                foreach ($supplierLines as $line) {
                    $insertItem->execute([
                        'order_id' => $orderId,
                        'product_id' => $line['product_id'],
                        'product_name' => $line['name'],
                        'unit' => $line['unit'],
                        'unit_price' => $line['price'],
                        'quantity' => $line['quantity'],
                    ]);
                }
            }
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        return count($bySupplier);
    }

    public function getByConsumer(int $consumerId): array
    {
        $stmt = Database::get()->prepare(
            'SELECT o.id, o.status, o.created_at, u.name AS supplier_name,
                    i.product_name, i.unit, i.unit_price, i.quantity
             FROM orders o
             JOIN users u ON u.id = o.supplier_id
             JOIN order_items i ON i.order_id = o.id
             WHERE o.consumer_id = :consumer_id
             ORDER BY o.created_at DESC, o.id DESC, i.id'
        );
        $stmt->execute(['consumer_id' => $consumerId]);

        $orders = [];
        foreach ($stmt->fetchAll() as $row) {
            $id = (int) $row['id'];
            if (!isset($orders[$id])) {
                $orders[$id] = [
                    'id' => $id,
                    'status' => $row['status'],
                    'created_at' => $row['created_at'],
                    'supplier_name' => $row['supplier_name'],
                    'items' => [],
                    'total' => 0.0,
                ];
            }
            $subtotal = (float) $row['unit_price'] * (int) $row['quantity'];
            $orders[$id]['items'][] = [
                'product_name' => $row['product_name'],
                'unit' => $row['unit'],
                'unit_price' => $row['unit_price'],
                'quantity' => (int) $row['quantity'],
                'subtotal' => $subtotal,
            ];
            $orders[$id]['total'] += $subtotal;
        }

        return array_values($orders);
    }

    public function getBySupplier(int $supplierId): array
    {
        $stmt = Database::get()->prepare(
            'SELECT o.id, o.status, o.created_at, u.name AS consumer_name,
                i.product_name, i.unit, i.unit_price, i.quantity
         FROM orders o
         JOIN users u ON u.id = o.consumer_id
         JOIN order_items i ON i.order_id = o.id
         WHERE o.supplier_id = :supplier_id
         ORDER BY o.created_at DESC, o.id DESC, i.id'
        );
        $stmt->execute(['supplier_id' => $supplierId]);

        $orders = [];
        foreach ($stmt->fetchAll() as $row) {
            $id = (int) $row['id'];

            if (!isset($orders[$id])) {
                $orders[$id] = [
                    'id' => $id,
                    'status' => $row['status'],
                    'created_at' => $row['created_at'],
                    'consumer_name' => $row['consumer_name'],
                    'items' => [],
                    'total' => 0.0,
                ];
            }

            $subtotal = (float) $row['unit_price'] * (int) $row['quantity'];

            $orders[$id]['items'][] = [
                'product_name' => $row['product_name'],
                'unit' => $row['unit'],
                'unit_price' => $row['unit_price'],
                'quantity' => (int) $row['quantity'],
                'subtotal' => $subtotal,
            ];

            $orders[$id]['total'] += $subtotal;
        }

        return array_values($orders);
    }

    public function markDone(int $orderId, int $supplierId): bool
    {
        $stmt = Database::get()->prepare(
            "UPDATE orders
         SET status = 'done'
         WHERE id = :order_id
           AND supplier_id = :supplier_id
           AND status = 'pending'"
        );

        $stmt->execute([
            'order_id' => $orderId,
            'supplier_id' => $supplierId,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function getProductStatistics(int $supplierId): array
    {
        $stmt = Database::get()->prepare(
            'SELECT
            p.id,
            p.name,
            p.unit,
            COALESCE(SUM(oi.quantity), 0) AS ordered_quantity
         FROM products p
         LEFT JOIN order_items oi ON oi.product_id = p.id
         LEFT JOIN orders o ON o.id = oi.order_id
         WHERE p.supplier_id = :supplier_id
         GROUP BY p.id, p.name, p.unit
         ORDER BY ordered_quantity DESC, p.name ASC'
        );

        $stmt->execute(['supplier_id' => $supplierId]);

        return $stmt->fetchAll();
    }
}
