<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuario';
    protected $primaryKey = 'usuario_id';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'email',
        'password'
    ];

    // Relación con reservas del usuario
    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'usuario_id');
    }
}
