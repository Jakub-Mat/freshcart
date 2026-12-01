<?php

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

$milk = new Product("Mléko", 29.90);
$water = new Product("Voda", 15.90);

echo $milk->getName() . ": " . $milk->getFormattedPrice() . "<br>";
echo $water->getName() . ": " . $water->getFormattedPrice() . "<br>";

if ($milk->isExpensive()) {
    echo "Mléko je drahé<br>";
}

//echo $water->getName() . ": " . $water->price . "<br>"; Fatal error: Uncaught Error: Cannot access private property Product::$price in /var/www/html/freshcart/oop.php:45 Stack trace: #0 {main} thrown in /var/www/html/freshcart/oop.php on line 45
$sprunk = new Product("Soda Sprunk", 20.00);
$bread = new Product("Chleba",24.90);

$produkty = [$milk,$water, $sprunk, $bread];

echo "Tabulka: <br>";

echo "<table>";
echo "<tr>". "<th>" . "jmeno" . "</th>" . "<th>" . "cena" . "</th>" . "<th>" . "Poznamka" . "</th>" . "</tr>";
foreach ($produkty as $p) {
    echo "<tr>" 
    . "<td>" . $p->getName() . "</td>" 
    . "<td>" . $p->getFormattedPrice() . "</td>"
    . "<td>" . ($p->isExpensive() ? "Drahé" : ""). "</td>"  
    . "</tr>";
}
echo "</table>";

$produkty[2]->setPrice($produkty[2]->getPriceWithDiscount(15));
echo "<br>";
echo "Cena sprunku po slevě 15%: " . $produkty[2]->getFormattedPrice();



