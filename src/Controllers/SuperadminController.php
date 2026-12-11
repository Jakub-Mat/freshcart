<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Router;
use App\Core\View;
use App\Models\UserModel;

class SuperadminController
{
    public function index(array $errors = []): void
    {
        Auth::requireRole('superadmin');

        View::render('superadmin', [
            'title' => 'Správa superadmina',
            'users' => (new UserModel())->getAll(),
            'errors' => $errors,
        ]);
    }

    public function createUser(): void
    {
        Auth::requireRole('superadmin');

        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Csrf::verify($_POST['csrf'] ?? null)) {
            $errors[] = 'Neplatný bezpečnostní token. Zkus to znovu.';
        }

        $name = $this->post('name');
        $email = mb_strtolower(trim($this->post('email')));
        $password = $this->postRaw('password');
        $role = $this->post('role');

        if ($name === '' || mb_strlen($name) > 100) {
            $errors[] = 'Jméno musí být vyplněno a nesmí být delší než 100 znaků.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
            $errors[] = 'Zadej platný formát e-mailu.';
        }
        if (strlen($password) < 8 || strlen($password) > 72) {
            $errors[] = 'Heslo musí mít alespoň 8 znaků a maximálně 72 znaků.';
        }
        if (!in_array($role, ['consumer', 'supplier', 'admin', 'superadmin'], true)) {
            $errors[] = 'Neplatná role.';
        }

        $userModel = new UserModel();
        if ($email !== '' && $userModel->findByEmail($email) !== null) {
            $errors[] = 'Uživatel s tímto e-mailem již existuje.';
        }

        if (!empty($errors)) {
            $this->index($errors);
            return;
        }

        $userModel->create($email, $password, $name, $role);
        $_SESSION['flash'] = 'Uživatel byl úspěšně vytvořen.';
        Router::redirect('superadmin');
    }

    public function updateRole(): void
    {
        Auth::requireRole('superadmin');

        $id = filter_var($_POST['user_id'] ?? null, FILTER_VALIDATE_INT);
        $role = $this->post('role');
        $currentUser = Auth::user();
        $userModel = new UserModel();
        $targetUser = ($id !== false && $id !== null) ? $userModel->findById($id) : null;

        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !Csrf::verify($_POST['csrf'] ?? null) ||
            $id === false ||
            $id === null ||
            !in_array($role, ['consumer', 'supplier', 'admin', 'superadmin'], true)
        ) {
            $_SESSION['flash'] = 'Požadavek na změnu role není platný.';
        } elseif ($targetUser === null) {
            $_SESSION['flash'] = 'Uživatel neexistuje.';
        } elseif ((int) $currentUser['id'] === $id && $currentUser['role'] !== $role) {
            $_SESSION['flash'] = 'Svou vlastní roli změnit nemůžeš.';
        } elseif ($targetUser['role'] === $role) {
            $_SESSION['flash'] = 'Uživatel tuto roli již má.';
        } elseif ($userModel->updateRole($id, $role)) {
            $_SESSION['flash'] = 'Role uživatele byla změněna.';
        } else {
            $_SESSION['flash'] = 'Roli nelze změnit; účet nemusí existovat nebo jde o posledního superadmina.';
        }

        Router::redirect('superadmin');
    }

    public function resetPassword(): void
    {
        Auth::requireRole('superadmin');

        $id = filter_var($_POST['user_id'] ?? null, FILTER_VALIDATE_INT);
        $password = $this->postRaw('password');
        $passwordConfirmation = $this->postRaw('password_confirmation');

        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !Csrf::verify($_POST['csrf'] ?? null) ||
            $id === false ||
            $id === null
        ) {
            $_SESSION['flash'] = 'Požadavek na změnu hesla není platný.';
        } elseif (strlen($password) < 8 || strlen($password) > 72) {
            $_SESSION['flash'] = 'Heslo musí mít alespoň 8 znaků a maximálně 72 znaků.';
        } elseif ($password !== $passwordConfirmation) {
            $_SESSION['flash'] = 'Zadaná hesla se neshodují.';
        } elseif ((new UserModel())->resetPassword($id, $password)) {
            $_SESSION['flash'] = 'Heslo bylo změněno a ostatní přihlášení tohoto účtu byla zrušena.';
        } else {
            $_SESSION['flash'] = 'Heslo nelze změnit; uživatel neexistuje.';
        }

        Router::redirect('superadmin');
    }

    public function deleteUser(): void
    {
        Auth::requireRole('superadmin');

        $id = filter_var($_POST['user_id'] ?? null, FILTER_VALIDATE_INT);
        $currentUser = Auth::user();

        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !Csrf::verify($_POST['csrf'] ?? null) ||
            $id === false ||
            $id === null
        ) {
            $_SESSION['flash'] = 'Požadavek na odebrání uživatele není platný.';
        } elseif ((int) $currentUser['id'] === $id) {
            $_SESSION['flash'] = 'Svůj vlastní účet odebrat nemůžeš.';
        } elseif ((new UserModel())->delete($id)) {
            $_SESSION['flash'] = 'Uživatel byl odebrán.';
        } else {
            $_SESSION['flash'] = 'Uživatele nelze odebrat; účet nemusí existovat nebo jde o posledního superadmina.';
        }

        Router::redirect('superadmin');
    }

    private function post(string $key): string
    {
        $value = $_POST[$key] ?? '';
        return is_string($value) ? trim($value) : '';
    }

    private function postRaw(string $key): string
    {
        $value = $_POST[$key] ?? '';
        return is_string($value) ? $value : '';
    }
}
