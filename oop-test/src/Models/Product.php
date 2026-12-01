<?php

namespace App\Models;

class Product
{
    //git
    private string $name;
    private float $price;

    public function __construct(string $name, float $price)
    {
        $this->name = $name;
        $this->price = $price;
    }

    public function getName(): string
    {
        return $this->name;
    }
    

    public function getPrice(): float
    {
        return $this->price;
    }

    public function setPrice(float $value)
    {
        $this->price = $value;
    }

    public function getFormattedPrice(): string
    {
        return number_format($this->price, 2, ',', ' ') . " Kč";
    }

    public function isExpensive(): bool
    {
        return $this->price > 25;
    }

    public function getPriceWithDiscount(float $percent): float
    {
        $discount = $this->price * ($percent/100);
        return $this->price - $discount;
    }
}
