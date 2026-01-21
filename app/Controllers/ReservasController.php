<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use Core\Auth;
use App\Models\Mesa;
use App\Models\TramoHorario;
use App\Models\Reserva;

class ReservasController extends Controller
{
    // Todas las acciones requieren usuario autenticado
    protected bool $requiresAuth = true;

    /**
     * Listado de reservas del usuario logueado
     */
    public function index(): void
    {
        $usuarioId = Auth::userId();

        $reservas = Reserva::where('usuario_id', $usuarioId)
            ->with(['mesa', 'tramo'])
            ->orderBy('fecha', 'desc')
            ->get();

        $this->view('reservas/index', [
            'reservas' => $reservas
        ]);
    }

    /**
     * Formulario para crear una reserva
     */
    public function create(): void
    {
        $mesas = Mesa::orderBy('numero')->get();
        $horarios = TramoHorario::orderBy('tramo_horario_id')->get();

        $this->view('reservas/create', [
            'mesas' => $mesas,
            'horarios' => $horarios
        ]);
    }

    /**
     * Guardar reserva
     */
    public function store(): void
    {
        $usuarioId = Auth::userId();

        $mesaId = (int)($_POST['mesa_id'] ?? 0);
        $tramoId = (int)($_POST['tramo_horario_id'] ?? 0);
        $fecha = trim($_POST['fecha'] ?? '');

        // Validación básica
        if ($mesaId <= 0 || $tramoId <= 0 || $fecha === '') {
            $this->view('reservas/create', [
                'error' => 'Todos los campos son obligatorios',
                'mesas' => Mesa::all(),
                'horarios' => TramoHorario::all()
            ]);
            return;
        }

        // Comprobar si ya existe una reserva para esa mesa, fecha y tramo
        $existe = Reserva::where('mesa_id', $mesaId)
            ->where('fecha', $fecha)
            ->where('tramo_horario_id', $tramoId)
            ->exists();

        if ($existe) {
            $this->view('reservas/create', [
                'error' => 'La mesa ya está reservada en ese día y horario',
                'mesas' => Mesa::all(),
                'horarios' => TramoHorario::all()
            ]);
            return;
        }

        // Crear reserva
        Reserva::create([
            'usuario_id' => $usuarioId,
            'mesa_id' => $mesaId,
            'tramo_horario_id' => $tramoId,
            'fecha' => $fecha
        ]);

        $_SESSION['success'] = 'Reserva creada correctamente.'; 
        redirect('reservas');
    }

    /**
     * Cancelar reserva (Ya puestos, lo añadimos)
     */
    public function delete(int $id): void
    {
        $usuarioId = Auth::userId();

        $reserva = Reserva::where('reserva_id', $id)
            ->where('usuario_id', $usuarioId)
            ->first();

        if ($reserva) {
            $reserva->delete();
        }

        $_SESSION['success'] = 'Reserva cancelada correctamente.';
        redirect('reservas');
    }
}
