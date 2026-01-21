<?php

namespace App\Controllers;

use App\Models\Mesa;
use App\Models\TramoHorario;
use App\Models\Reserva;
use Core\Controller;

class ApiController extends Controller
{
    public function disponibilidad()
    {
        $fecha = $_GET['fecha'] ?? null;
        $mesaId = $_GET['mesa_id'] ?? null;

        if (!$fecha) {
            return $this->json(['error' => 'Fecha requerida'], 400);
        }

        // -----------------------------------------
        // 1. Mesas disponibles para esa fecha
        // -----------------------------------------
        $mesas = Mesa::all();
        $mesasData = [];

        foreach ($mesas as $m) {
            $ocupada = Reserva::where('fecha', $fecha)
                ->where('mesa_id', $m->mesa_id)
                ->exists();

            $mesasData[] = [
                'id' => $m->mesa_id,
                'numero' => $m->numero,
                'plazas' => $m->plazas,
                'disponible' => !$ocupada
            ];
        }

        // -----------------------------------------
        // 2. Si no hay mesa seleccionada, devolvemos
        //    solo mesas y tramos vacío
        // -----------------------------------------
        if (!$mesaId) {
            return $this->json([
                'mesas' => $mesasData,
                'tramos' => []
            ]);
        }

        // -----------------------------------------
        // 3. Tramos disponibles para esa mesa
        // -----------------------------------------
        $tramos = TramoHorario::all();
        $tramosData = [];

        foreach ($tramos as $t) {
            $ocupado = Reserva::where('fecha', $fecha)
                ->where('mesa_id', $mesaId)
                ->where('tramo_horario_id', $t->tramo_horario_id)
                ->exists();

            $tramosData[] = [
                'id' => $t->tramo_horario_id,
                'nombre' => $t->nombre,
                'disponible' => !$ocupado
            ];
        }

        // -----------------------------------------
        // 4. Respuesta final
        // -----------------------------------------
        return $this->json([
            'mesas' => $mesasData,
            'tramos' => $tramosData
        ]);
    }
}
