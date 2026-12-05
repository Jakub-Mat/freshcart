<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Router;
use App\Core\View;
use App\Models\UserModel;

class AuthController
{
    public function register(): void
    {
        Auth::requireGuest();
        $errors = [];
        $old = ['name' => '', 'email' => '', 'role' => 'consumer'];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($this->post('name'));
            $email = mb_strtolower(trim($this->post('email')));
            $password = $this->post('password');
            $password2 = $this->post('password2');
            $role = $this->post('role');

            $old = ['name' => $name, 'email' => $email, 'role' => $role];

            if (!Csrf::verify($_POST['csrf'] ?? null)) {
                $errors[] = 'Neplatný bezpečnostní token. Zkuste to prosím znovu.';
            }

            if ($name === '' || mb_strlen($name) > 100) {
                $errors[] = 'Jméno musí být vyplněno a nesmí být delší než 100 znaků.';
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
                $errors[] = 'Zadejte platný formát e-mailu.';
            }
            if (strlen($password) < 8 || strlen($password) > 72) {
                $errors[] = 'Heslo musí mít alespoň 8 znaků a maximálně 72 znaků.';
            }
            if ($password !== $password2) {
                $errors[] = 'Hesla se neshodují.';
            }

            //admin se nemůže registrovat přes formulář, pouze přes databázi
            if (!in_array($role, ['consumer', 'supplier'], true)) {
                $errors[] = 'Neplatná role.';
            }

            $user = new UserModel();

            if (empty($errors) && $user->findByEmail($email) !== null) {
                $errors[] = 'Uživatel s tímto e-mailem již existuje.';
            }

            if (empty($errors)) {
                $user->create($email, $password, $name, $role);

                $_SESSION['flash'] = $role === 'supplier'
                    ? 'Registrace proběhla úspěšně. Po schválení administrátorem se budete moci přihlásit.'
                    : 'Registrace proběhla úspěšně. Nyní se můžete přihlásit.';

                Router::redirect('login');
            }
        }

        View::render('register', [
            'title' => 'Registrace',
            'errors' => $errors,
            'old' => $old
        ]);
    }

    public function login(): void
    {
        Auth::requireGuest();
        $error = null;
        $email = '';



        if ($_SERVER['REQUEST_METHOD'] === 'POST'){
            $email = mb_strtolower(trim($this->post('email')));
            $password = $this->post('password');

            if (!Csrf::verify($_POST['csrf'] ?? null)){
                $error = 'Neplatný bezpečnostní token. Zkuste to prosím znovu.';
            } else {
                $userModel = new UserModel();
                $user = $userModel->findByEmail($email);

                //stejná chybová hláška pro neexistujícího uživatele i špatné heslo (ochrana proti útokům hrubou silou)
                if ($user === null || !password_verify($password, $user['password_hash'])) {
                    $error = 'Neplatný e-mail nebo heslo.';
                } elseif (!(int) $user['is_approved']) {
                    $error = 'Váš účet ještě nebyl schválen administrátorem.';
                } else {
                    Auth::login($user);
                    $_SESSION['flash'] = "Vítejte, " . $user['name'] . "!";
                    Router::redirect('home');
                }
            }
        }

        View::render('login', [
            'title' => 'Přihlášení',
            'error' => $error,
            'email' => $email
        ]);
    }

    public function logout(): void 
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && Csrf::verify($_POST['csrf'] ?? null)){
            Auth::logout();
            $_SESSION['flash'] = 'Byl jste odhlášen.';
        }

        Router::redirect('home');
    }
    
    //Bezpečně získá hodnotu z POST pole, pokud je to string, jinak vrátí prázdný string
    private function post(string $key): string
    {
        $value = $_POST[$key] ?? '';
        return is_string($value) ? $value : '';
    }


}