<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use App\Models\TramoHorario;

class HorariosController extends Controller
{
    protected bool $requiresAuth = true;

    public function index(): void
    {
        $horarios = TramoHorario::orderBy('tramo_horario_id')->get();

        $this->view('horarios/index', [
            'horarios' => $horarios
        ]);
    }
}
