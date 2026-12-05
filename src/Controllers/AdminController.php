<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;

class AdminController
{
    public function index(): void
    {
        Auth::requireRole('admin');

        View::render('admin', ['title' => 'Správa uživatelů']);
    }
}