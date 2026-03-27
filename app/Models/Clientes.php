<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clientes extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'apellido', 
        'telefono',
        'email',
        'tipo_pago',
        'tipo_membresia'
    ];

    // Relación con asistencias
    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }
}