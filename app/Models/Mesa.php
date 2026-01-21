<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mesa extends Model
{
    protected $table = 'mesa';
    protected $primaryKey = 'mesa_id';
    public $timestamps = true;

    protected $fillable = [
        'numero',
        'plazas'
    ];

    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'mesa_id');
    }
}
