<?php

namespace App\Core;

use App\Core\Router;
use App\Core\View;
use App\Core\Cart;
use App\Models\UserModel;

class Auth
{
    public static function login(array $user): void
    {
        // nové ID session po přihlášení (ochrana proti session fixation)
        session_regenerate_id(true);

        //do seesion ukladame jen id,jmeno a roli
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'role' => $user['role'],
            'auth_version' => (int) ($user['auth_version'] ?? 0),
        ];
    }

    public static function logout(): void 
    {
        unset($_SESSION['user']);
        Cart::clear();
        session_regenerate_id(true);
    }

    public static function user(): ?array 
    {
        $sessionUser = $_SESSION['user'] ?? null;

        if ($sessionUser === null) {
            return null;
        }

        $user = (new UserModel())->findById((int) $sessionUser['id']);
        if (
            $user === null ||
            (int) ($sessionUser['auth_version'] ?? 0) !== (int) $user['auth_version']
        ) {
            self::logout();
            return null;
        }

        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'role' => $user['role'],
            'auth_version' => (int) $user['auth_version'],
        ];

        return $_SESSION['user'];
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
            $_SESSION['flash'] = 'Pro tuto stránku se musíte přihlásit.';
            Router::redirect('login');
        }
    }

    // Stránka jen pro vybrané role, např. Auth::requireRole('admin')
    public static function requireRole(string ...$roles): void
    {
        self::requireLogin();

        $roleAllowed = self::hasRole(...$roles);
        $supplierNotApproved = false;
        $user = self::user();

        if (
            $roleAllowed
            && in_array('supplier', $roles, true)
            && $user !== null
            && $user['role'] === 'supplier'
        ) {
            $supplierNotApproved = !(new UserModel())->isSupplierApproved((int) $user['id']);
        }

        if (!$roleAllowed || $supplierNotApproved) {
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