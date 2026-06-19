<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\Cliente;
use App\Models\Equipo;
use App\Models\Pago;
use App\Models\Servicio;
use App\Models\Tecnico;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $estados = Cita::select('estado', DB::raw('COUNT(*) as total'))
            ->groupBy('estado')
            ->pluck('total', 'estado');

        return response()->json([
            'mensaje' => 'Dashboard general de Electro Frío',
            'totales' => [
                'clientes' => Cliente::count(),
                'tecnicos' => Tecnico::count(),
                'equipos' => Equipo::count(),
                'servicios' => Servicio::count(),
                'citas' => Cita::count(),
                'pagos' => Pago::where('estado', 'pagado')->sum('monto'),
            ],
            'estado_citas' => [
                'pendiente' => (int) ($estados['pendiente'] ?? 0),
                'en_proceso' => (int) ($estados['en_proceso'] ?? 0),
                'concluida' => (int) ($estados['concluida'] ?? 0),
                'cancelada' => (int) ($estados['cancelada'] ?? 0),
            ],
            'ultimas_citas' => Cita::with(['cliente', 'tecnico', 'servicio'])->orderByDesc('fecha')->orderByDesc('hora')->take(6)->get(),
            'ultimos_pagos' => Pago::with(['cliente', 'cita.servicio'])->latest()->take(6)->get(),
        ]);
    }
}
