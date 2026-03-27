<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AsistenciaController extends Controller
{
    /**
     * Registrar múltiples asistencias
     */
    public function store(Request $request)
    {
        $clientesSeleccionados = $request->input('clientes', []);
        
        foreach($clientesSeleccionados as $clienteId) {
            $cliente = Cliente::find($clienteId);
            if(!$cliente) continue;

            $fecha = $request->input("fecha_{$clienteId}", today()->format('Y-m-d'));
            $hora = $request->input("hora_entrada_{$clienteId}", now()->format('H:i'));

            // Evitar duplicados
            $existe = Asistencia::where('cliente_id', $clienteId)
                               ->whereDate('fecha', $fecha)
                               ->exists();

            if(!$existe) {
                Asistencia::create([
                    'cliente_id' => $clienteId,
                    'fecha' => $fecha,
                    'hora_entrada' => $hora,
                    'estado' => true
                ]);
            }
        }

        return redirect()->back()->with('success', 'Asistencias registradas correctamente');
    }

    /**
     * Registrar asistencia individual (AJAX)
     */
    public function storeIndividual(Request $request)
    {
        $clienteId = $request->input('cliente_id');
        $fecha = $request->input('fecha');
        $hora = $request->input('hora_entrada');

        $existe = Asistencia::where('cliente_id', $clienteId)
                           ->whereDate('fecha', $fecha)
                           ->exists();

        if($existe) {
            return response()->json([
                'success' => false, 
                'message' => 'Asistencia ya registrada para esta fecha'
            ]);
        }

        Asistencia::create([
            'cliente_id' => $clienteId,
            'fecha' => $fecha,
            'hora_entrada' => $hora,
            'estado' => true
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Asistencia registrada correctamente'
        ]);
    }
}