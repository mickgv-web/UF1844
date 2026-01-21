<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reserva';
    protected $primaryKey = 'reserva_id';
    public $timestamps = true;

    protected $fillable = [
        'usuario_id',
        'mesa_id',
        'tramo_horario_id',
        'fecha'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function mesa()
    {
        return $this->belongsTo(Mesa::class, 'mesa_id');
    }

    public function tramo()
    {
        return $this->belongsTo(TramoHorario::class, 'tramo_horario_id');
    }
}
