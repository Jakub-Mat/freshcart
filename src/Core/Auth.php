<?php

namespace App\Core;

class Auth
{
    public static function login(array $user): void
    {
        // nové ID session po přihlášení (ochrana proti session fixation)
        session_regenerate_id(true);

        //do seesion ukladame jen id,jmeno a roli
        $_SESSION['user_id'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'role' => $user['role']
        ];
    }

    public static function logout(): void 
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);
    }

    public static function user(): ?array 
    {
        return $_SESSION['user'] ?? null;
    }
    
    
}