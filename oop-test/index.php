<?php 

require __DIR__ . '/autoload.php';

use App\Models\Product;
use App\Models\Cart;

$milk = new Product("Mléko",29.90);
$water = new Product("Voda", 15.90);
$sprunk = new Product("Soda Sprunk", 20.00);
$bread = new Product("Chleba",24.90);

$produkty = [$milk,$water, $sprunk, $bread];

echo "<table>";
echo "<tr>". "<th>" . "jmeno" . "</th>" . "<th>" . "cena" . "</th>" . "<th>" . "Poznamka" . "</th>" . "</tr>";
foreach ($produkty as $p) {
    echo "<tr>" 
    . "<td>" . htmlspecialchars($p->getName()) . "</td>" 
    . "<td>" . $p->getFormattedPrice() . "</td>"
    . "<td>" . ($p->isExpensive() ? "Drahé" : ""). "</td>"  
    . "</tr>";
}
echo "</table>";

echo "<br>";
echo "Košík: <br>";

$cart = new Cart();
$cart->add($milk,2);
$cart->add($bread,1);

echo "Celkem: " . number_format($cart->getTotal(), 2, ',', ' ') . " Kč";

echo "<H1>Hrátky s databází</H1>";

use App\Models\ProductModel;

$model = new ProductModel();

echo "<h3>Produkty z databáze</h3><table>";
foreach ($model->getAll() as $row) {
    echo "<tr><td>" . htmlspecialchars($row['name']) . "</td>"
       . "<td>" . number_format($row['price'], 2, ',', ' ') . " Kč / " . htmlspecialchars($row['unit']) . "</td></tr>";
}
echo "</table>";

echo "<h4>Nejdražší položky:";
echo "</h4>";
echo "<ls>";

foreach($model->getByMaxPrice(16) as $row){
    echo "<li>" . htmlspecialchars($row["name"]) . " za: " . htmlspecialchars($row["price"]) . "</li>";
}
echo "</ls>";
