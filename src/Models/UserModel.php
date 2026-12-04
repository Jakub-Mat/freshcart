<?php

namespace App\Models;

use App\Core\Database;

class UserModel
{
    public function findByEmail(string $email): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT id, email, password_hash, name, role, is_approved
            FROM users
            WHERE email = :email'
        );

        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public function create(string $email, string $password, string $name, string $role): void
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);

        // dodavatel musí být schválen administrátorem, konzument rovnou ne
        $approved = $role === 'supplier' ? 0 : 1;

        $stmt = Database::get()->prepare(
            'INSERT INTO users (email, password_hash, name, role, is_approved)
             VALUES (:email, :hash, :name, :role, :approved)'
        );

        $stmt->execute([
            'email' => $email,
            'hash' => $hash,
            'name' => $name,
            'role' => $role,
            'approved' => $approved
        ]);
    }
}