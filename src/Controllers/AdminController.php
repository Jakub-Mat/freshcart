<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Router;
use App\Core\View;
use App\Models\UserModel;

class AdminController
{
    public function index(): void
    {
        Auth::requireRole('admin', 'superadmin');

        $userModel = new UserModel();

        View::render('admin', [
            'title' => 'Správa uživatelů',
            'users' => $userModel->getAll()
        ]);
    }

    public function approve(): void
    {
        Auth::requireRole('admin', 'superadmin');

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && Csrf::verify($_POST['csrf'] ?? null)) {
            $id = filter_var($_POST['user_id'] ?? null, FILTER_VALIDATE_INT);
            $approved = ($_POST['approved'] ?? '') === '1';

            if ($id !== false && (new UserModel())->setApproved($id, $approved)) {
                $_SESSION['flash'] = $approved
                    ? 'Dodavatel byl schválen.'
                    : 'Schválení dodavatele bylo zrušeno.';
            }
        }

        Router::redirect('admin');
    }

    public function editUser(): void
    {
        Auth::requireRole('admin', 'superadmin');

        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id <= 0) {
            Router::redirect('admin');
        }

        $userModel = new UserModel();
        $user = $userModel->findById($id);

        if ($user === null) {
            Router::redirect('admin');
        }

        if ($user['role'] === 'superadmin' && !Auth::hasRole('superadmin')) {
            $_SESSION['flash'] = 'Nemáte oprávnění upravovat účet superadmina.';
            Router::redirect('admin');
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Csrf::verify($_POST['csrf'] ?? null)) {
                $errors[] = 'Neplatný bezpečnostní token. Zkus to znovu.';
            } else {
                $name = trim($_POST['name'] ?? '');
                $email = strtolower(trim($_POST['email'] ?? ''));

                if ($name === '') {
                    $errors[] = 'Jméno nesmí být prázdné.';
                } elseif (mb_strlen($name) > 100) {
                    $errors[] = 'Jméno může mít maximálně 100 znaků.';
                }

                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Zadej platnou e-mailovou adresu.';
                } elseif (mb_strlen($email) > 190) {
                    $errors[] = 'E-mail může mít maximálně 190 znaků.';
                }

                $existingUser = $userModel->findByEmail($email);

                if (
                    $existingUser !== null &&
                    (int) $existingUser['id'] !== $id
                ) {
                    $errors[] = 'Tento e-mail už používá jiný uživatel.';
                }

                if (empty($errors)) {
                    $userModel->updateDetails($id, $name, $email);

                    $_SESSION['flash'] = 'Údaje uživatele byly úspěšně upraveny.';
                    Router::redirect('admin');
                }

                // Zachováme zadané hodnoty, pokud formulář obsahuje chybu.
                $user['name'] = $name;
                $user['email'] = $email;
            }
        }

        View::render('admin-user-edit', [
            'title' => 'Upravit uživatele',
            'user' => $user,
            'errors' => $errors
        ]);
    }
}
