<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Cliente; // ← ESTA LÍNEA FALTABA

class Asistencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'fecha',
        'hora_entrada',
        'hora_salida',
        'estado'
    ];

    protected $casts = [
        'fecha' => 'date',
        'estado' => 'boolean'
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}