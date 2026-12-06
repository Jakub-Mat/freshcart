<?php

namespace App\Core;

use PDO;

class Database
{
    private static ?PDO $pdo = null;

    /**
     * Vrátí sdílené PDO připojení; vytvoří ho až při prvním zavolání metody.
     */
    public static function get(): PDO
    {
        if (self::$pdo === null) {
            // Při prvním zavolání se otevře spojení s databází a uloží se do statické vlastnosti.
            self::$pdo = new PDO(
                'mysql:host=localhost;dbname=freshcart;charset=utf8mb4',
                'freshcart',
                'freshcart_heslo',
                [
                    // Chyby databáze se vyhodí jako výjimky a výsledky dotazů se vrací jako asociativní pole.
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    // Použije skutečné připravené dotazy MySQL místo jejich emulace v PDO.
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        }
        // Při dalších zavoláních se vrátí již vytvořené připojení.
        return self::$pdo;
    }
}