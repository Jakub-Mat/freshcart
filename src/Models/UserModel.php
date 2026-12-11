<?php

namespace App\Models;

use App\Core\Database;

class UserModel
{
    public function findByEmail(string $email): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT id, email, password_hash, name, role, is_approved, auth_version
            FROM users
            WHERE email = :email'
        );

        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public function findById(int $id): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT id, email, name, role, is_approved, auth_version
         FROM users
         WHERE id = :id'
        );

        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        return $user === false ? null : $user;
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

    public function getAll(): array
    {
        $stmt = Database::get()->query(
            "SELECT id, email, name, role, is_approved, created_at
             FROM users
             ORDER BY (role = 'supplier' AND is_approved = 0) DESC, role, name"
        );
        return $stmt->fetchAll();
    }


    public function updateDetails(int $id, string $name, string $email): void
    {
        $stmt = Database::get()->prepare(
            'UPDATE users
         SET name = :name, email = :email
         WHERE id = :id'
        );

        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'id' => $id,
        ]);
    }

    public function updateRole(int $id, string $role): bool
    {
        if (!in_array($role, ['consumer', 'supplier', 'admin', 'superadmin'], true)) {
            return false;
        }

        $database = Database::get();
        $database->beginTransaction();

        $superadmins = $database->query(
            "SELECT id FROM users WHERE role = 'superadmin' FOR UPDATE"
        )->fetchAll();
        $stmt = $database->prepare('SELECT role FROM users WHERE id = :id FOR UPDATE');
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        if (
            $user === false ||
            ($user['role'] === 'superadmin' && $role !== 'superadmin' && count($superadmins) <= 1)
        ) {
            $database->commit();
            return false;
        }

        if ($role === 'supplier' && $user['role'] !== 'supplier') {
            $stmt = $database->prepare(
                'UPDATE users SET role = :role, is_approved = 0 WHERE id = :id'
            );
        } elseif ($role !== 'supplier') {
            $stmt = $database->prepare(
                'UPDATE users SET role = :role, is_approved = 1 WHERE id = :id'
            );
        } else {
            $stmt = $database->prepare('UPDATE users SET role = :role WHERE id = :id');
        }

        $stmt->execute(['role' => $role, 'id' => $id]);
        $updated = $stmt->rowCount() > 0;
        $database->commit();

        return $updated;
    }

    public function resetPassword(int $id, string $password): bool
    {
        $stmt = Database::get()->prepare(
            'UPDATE users
             SET password_hash = :password_hash, auth_version = auth_version + 1
             WHERE id = :id'
        );
        $stmt->execute([
            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
            'id' => $id,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $database = Database::get();
        $database->beginTransaction();

        $superadmins = $database->query(
            "SELECT id FROM users WHERE role = 'superadmin' FOR UPDATE"
        )->fetchAll();
        $stmt = $database->prepare('SELECT role FROM users WHERE id = :id FOR UPDATE');
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        if ($user === false || ($user['role'] === 'superadmin' && count($superadmins) <= 1)) {
            $database->commit();
            return false;
        }

        $stmt = $database->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $deleted = $stmt->rowCount() > 0;
        $database->commit();

        return $deleted;
    }

    public function setApproved(int $id, bool $approved): bool
    {
        $stmt = Database::get()->prepare(
            "UPDATE users SET is_approved = :approved
             WHERE id = :id AND role = 'supplier'"
        );
        $stmt->execute([
            'approved' => $approved ? 1 : 0,
            'id'       => $id,
        ]);

        return $stmt->rowCount() > 0;
    }

    //tato metoda je tady kdyby se admin rozhodl nějakeho dodavatele odebrat
    //tak dodavatel zůstane approved dokud neskončí session tohle to fixne:
    public function isSupplierApproved(int $id): bool
    {
        $stmt = Database::get()->prepare(
            "SELECT is_approved
             FROM users
             WHERE id = :id AND role = 'supplier'"
        );
        $stmt->execute(['id' => $id]);

        return (int) $stmt->fetchColumn() === 1;
    }
}
