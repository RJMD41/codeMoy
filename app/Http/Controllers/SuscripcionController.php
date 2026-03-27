<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Clientes;
use Exception;

class SuscripcionController extends Controller
{
    public function store(Request $request){

        try {
            // DEBUG: Ver qué llega
            // dd($request->all());

            $data = $request->validate([
                'nombre' => 'required|string|max:255',
                'apellido' => 'required|string|max:255',
                'telefono' => 'required|string|max:20',
                'email' => 'required|email|unique:clientes,email',
                'tipo_pago' => 'required|in:efectivo,terminal',
                'tipo_membresia' => 'required|in:Dia,semanal,mensual'
            ]);

            $clienteData = [
                'nombre' => $data['nombre'],
                'apellido' => $data['apellido'],
                'telefono' => $data['telefono'],
                'email' => $data['email'],
                'tipo_pago' => $data['tipo_pago'],
                'tipo_membresia' => $data['tipo_membresia'] 
            ];

            Clientes::create($clienteData);
            
            return back()->with('success',' Cliente registrado correctamente');
        } catch (Exception $e) {
            return back()->with('error',' Error: ' . $e->getMessage());
        }
    }
}