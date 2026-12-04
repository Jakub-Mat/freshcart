<?php

namespace App\Core;

class Csrf
{
    public static function token(): string
    {
        // pokud ještě neexistuje, vygenerujeme náhodný token a uložíme ho do session
        if (empty($_SESSION['csrf'])){
            // 32 bajtů = 64 hexadecimálních znaků
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function verify(mixed $token): bool 
    {
        return is_string($token)
            && isset($_SESSION['csrf'])
            && hash_equals($_SESSION['csrf'], $token);
    }
    
}