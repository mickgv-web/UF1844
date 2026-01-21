<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use Core\Auth;

class HomeController extends Controller
{
    // La home es pública, pero cambia según login
    protected bool $requiresAuth = false;

    public function index(): void
    {
        $this->view('home/index', [
            'logueado' => Auth::check()
        ]);
    }
}
