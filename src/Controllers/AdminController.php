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
        Auth::requireRole('admin');

        $userModel = new UserModel();

        View::render('admin', [
            'title' => 'Správa uživatelů',
             'users' => $userModel->getAll()
        ]);
    }

    public function approve(): void 
    {
        Auth::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && Csrf::verify($_POST['csrf'] ?? null)){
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
}