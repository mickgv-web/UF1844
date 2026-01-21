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
        //    (una mesa está disponible si tiene
        //     al menos un tramo libre)
        // -----------------------------------------
        $mesas = Mesa::all();
        $tramos = TramoHorario::all();

        $mesasData = [];

        foreach ($mesas as $m) {

            // Contar cuántos tramos están ocupados para esta mesa en esta fecha
            $tramosOcupados = Reserva::where('fecha', $fecha)
                ->where('mesa_id', $m->mesa_id)
                ->count();

            $totalTramos = count($tramos);

            // Disponible si NO están todos los tramos ocupados
            $disponible = $tramosOcupados < $totalTramos;

            $mesasData[] = [
                'id' => $m->mesa_id,
                'numero' => $m->numero,
                'plazas' => $m->plazas,
                'disponible' => $disponible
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
