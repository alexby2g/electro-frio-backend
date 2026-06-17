<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        return response()->json([
            'mensaje' => 'Listado de clientes',
            'data' => Cliente::latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $cliente = Cliente::create($request->all());

        return response()->json([
            'mensaje' => 'Cliente registrado correctamente',
            'data' => $cliente
        ], 201);
    }

    public function resumen()
    {
        return response()->json([
            'mensaje' => 'Resumen de clientes',
            'total_clientes' => Cliente::count(),
            'clientes_activos' => Cliente::where('activo', true)->count(),
            'ultimos_clientes' => Cliente::latest()->take(5)->get()
        ]);
    }
}