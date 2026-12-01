<?php

namespace App\Models;
//use App\Models\Product;

class Cart {
    private array $items = [];

    public function __construct() {
        $this->items = [];
    }

    public function add(Product $product,int $quantity = 1): void {
        
        $this->items[] = [
            'product' => $product,
            'quantity' => $quantity
        ]; 
    }

    public function getTotal(): float {
        $total = 0;

        if (empty($this->items)) {
            return $total;
        }

        foreach($this->items as $item){
            $total += $item['product']->getPrice() * $item['quantity'];
        }
        return $total;
    }
    
}