<?php

$nazev = "Mrkev";
$cena = 24.90;

echo "Produkt: " . $nazev ."cena: ". $cena ."Kč <br>";

//Pole: seznam hodnot
$produkty = ["Mrkev","Brambory","Mléko"];
echo "Počet produktů: " . count($produkty) ."<br>";

//Asociativní pole: dvojice klíč => hodnota (podobné řádku z databáze)
$produkty2 =[
    ["nazev" => "Mléko","cena" => 29.90],
    ["nazev" => "Mrkev","cena" => 29.90],
    ["nazev" => "Voda","cena" => 15.90],
    ["nazev"=> "Lupínky","cena"=> 55.00],
];
//echo "Druhý produkt: " . $produkt["nazev"] . "<br>";

// Podmínka
if ($cena > 25) {
    echo "Drahé<br>";
}else {
    echo "Levné<br>";
}

//Cyklus
echo "<ul>";
foreach ($produkty2 as $p) {
    echo "<li>" . "produkt: " . $p['nazev'] . " cena: " . $p["cena"] . "Kč" . "</li>";
}
echo "</ul>";

echo "<table>";
echo "<tr>"
    . "<th>" . "Název" ."</th>" 
    . "<th>" . "Cena" ."</th>"
    . "<th>" . "Ponámka" ."</th>" 
. "</tr>";

foreach ($produkty2 as $p) {
    echo "<tr>";

    echo "<td>" . $p['nazev'] ."</td>" 
        ."<td>" . number_format($p['cena'],2,',',' ') ."</td>";
        
    echo "<td>";
        if ($p['cena'] >= 25) {
            echo "Drahé";
        }
    echo"</td>";

    echo "</tr>";
}
echo "</table>";

