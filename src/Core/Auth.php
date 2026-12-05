<?php

namespace App\Core;

use App\Core\Router;
use App\Core\View;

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
        unset($_SESSION['user_id']);
        session_regenerate_id(true);
    }

    public static function user(): ?array 
    {
        return $_SESSION['user_id'] ?? null;
    }
    
    public static function check(): bool
    {
        return self::user() !== null;
    }

    // Má přihlášený uživatel jednu z uvedených rolí?
    public static function hasRole(string ...$roles): bool
    {
        $user = self::user();

        return $user !== null && in_array($user['role'], $roles, true);
    }

    // Stránka jen pro přihlášené
    public static function requireLogin(): void
    {
        if (!self::check()) {
            $_SESSION['flash'] = 'Pro tuto stránku se musíš přihlásit.';
            Router::redirect('login');
        }
    }

    // Stránka jen pro vybrané role, např. Auth::requireRole('admin')
    public static function requireRole(string ...$roles): void
    {
        self::requireLogin();

        if (!self::hasRole(...$roles)) {
            http_response_code(403);
            View::render('403', ['title' => 'Přístup zamítnut']);
            exit;
        }
    }

    // Stránka jen pro nepřihlášené (přihlášení, registrace)
    public static function requireGuest(): void
    {
        if (self::check()) {
            Router::redirect('home');
        }
    }
}