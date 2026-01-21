<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TramoHorario extends Model
{
    protected $table = 'tramo_horario';
    protected $primaryKey = 'tramo_horario_id';
    public $timestamps = true;

    protected $fillable = [
        'nombre'
    ];

    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'tramo_horario_id');
    }
}
