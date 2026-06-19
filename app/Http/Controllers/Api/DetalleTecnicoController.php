<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DetalleTecnico;
use Illuminate\Http\Request;

class DetalleTecnicoController extends Controller
{
    public function index()
    {
        return response()->json([
            'mensaje' => 'Listado de detalles técnicos',
            'data' => DetalleTecnico::with(['cita.cliente', 'tecnico'])->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);
        $detalle = DetalleTecnico::updateOrCreate(['cita_id' => $datos['cita_id']], $datos)->load(['cita.cliente', 'tecnico']);

        return response()->json(['mensaje' => 'Detalle técnico guardado correctamente', 'data' => $detalle], 201);
    }

    public function show(DetalleTecnico $detalleTecnico)
    {
        return response()->json(['mensaje' => 'Detalle técnico', 'data' => $detalleTecnico->load(['cita.cliente', 'tecnico'])]);
    }

    public function update(Request $request, DetalleTecnico $detalleTecnico)
    {
        $detalleTecnico->update($this->validar($request));

        return response()->json(['mensaje' => 'Detalle técnico actualizado correctamente', 'data' => $detalleTecnico->load(['cita.cliente', 'tecnico'])]);
    }

    public function destroy(DetalleTecnico $detalleTecnico)
    {
        $detalleTecnico->delete();

        return response()->json(['mensaje' => 'Detalle técnico eliminado correctamente']);
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'cita_id' => 'required|exists:citas,id',
            'tecnico_id' => 'nullable|exists:tecnicos,id',
            'diagnostico' => 'nullable|string',
            'trabajo_realizado' => 'nullable|string',
            'repuestos' => 'nullable|string',
            'observacion' => 'nullable|string',
        ]);
    }
}
