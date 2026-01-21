<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use App\Models\Mesa;

class MesasController extends Controller
{
    protected bool $requiresAuth = true;

    public function index(): void
    {
        $mesas = Mesa::orderBy('numero')->get();

        $this->view('mesas/index', [
            'mesas' => $mesas
        ]);
    }
}
