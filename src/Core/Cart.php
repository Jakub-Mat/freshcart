<?php

namespace App\Core;

class Cart
{
    public const MAX_QUANTITY = 99;

    public static function items(): array
    {
        $items = $_SESSION['cart'] ?? [];

        return is_array($items) ? $items : [];
    }

    public static function add(int $productId, int $quantity): void
    {
        $current = self::items()[$productId] ?? 0;
        $_SESSION['cart'][$productId] = min(self::MAX_QUANTITY, $current + $quantity);
    }

    public static function remove(int $productId) : void 
    {
        unset($_SESSION['cart'][$productId]);   
    }

    public static function set(int $productId, int $quantity): void
    {
        if ($quantity <= 0) 
        {
            self::remove($productId);
            return;
        }
        $_SESSION['cart'][$productId] = min(self::MAX_QUANTITY, $quantity);
    }

    public static function clear(): void
    {
        unset($_SESSION['cart']);
    }

    public static function count(): int
    {
        return array_sum(self::items());
    }
}
