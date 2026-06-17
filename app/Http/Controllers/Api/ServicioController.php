<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Servicio;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    public function index()
    {
        return response()->json([
            'mensaje' => 'Listado de servicios',
            'data' => Servicio::latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $servicio = Servicio::create($request->all());

        return response()->json([
            'mensaje' => 'Servicio registrado correctamente',
            'data' => $servicio
        ], 201);
    }

    public function resumen()
    {
        return response()->json([
            'mensaje' => 'Resumen de servicios',
            'total_servicios' => Servicio::count(),
            'servicios_activos' => Servicio::where('activo', true)->count(),
            'precio_promedio' => Servicio::avg('precio'),
            'servicios' => Servicio::latest()->take(5)->get()
        ]);
    }
}