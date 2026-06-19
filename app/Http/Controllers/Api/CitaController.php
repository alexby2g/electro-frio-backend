<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CitaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->query('buscar');
        $estado = $request->query('estado');

        $citas = Cita::with(['cliente', 'tecnico', 'servicio', 'pagos'])
            ->when($estado, fn ($query) => $query->where('estado', $estado))
            ->when($buscar, function ($query) use ($buscar) {
                $query->where(function ($searchQuery) use ($buscar) {
                    $searchQuery->where('descripcion', 'like', "%{$buscar}%")
                        ->orWhere('observacion', 'like', "%{$buscar}%")
                        ->orWhereHas('cliente', function ($clienteQuery) use ($buscar) {
                            $clienteQuery->where('nombre', 'like', "%{$buscar}%");
                        })
                        ->orWhereHas('tecnico', function ($tecnicoQuery) use ($buscar) {
                            $tecnicoQuery->where('nombre', 'like', "%{$buscar}%");
                        })
                        ->orWhereHas('servicio', function ($servicioQuery) use ($buscar) {
                            $servicioQuery->where('nombre', 'like', "%{$buscar}%");
                        });
                });
            })
            ->orderByDesc('fecha')
            ->orderByDesc('hora')
            ->get();

        return response()->json(['mensaje' => 'Listado de citas', 'data' => $citas]);
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);

        $cita = Cita::create($datos)->load(['cliente', 'tecnico', 'servicio']);

        return response()->json(['mensaje' => 'Cita registrada correctamente', 'data' => $cita], 201);
    }

    public function show(Cita $cita)
    {
        return response()->json([
            'mensaje' => 'Detalle de la cita',
            'data' => $cita->load(['cliente', 'tecnico', 'servicio', 'pagos', 'detalleTecnico']),
        ]);
    }

    public function update(Request $request, Cita $cita)
    {
        $datos = $this->validar($request);
        $cita->update($datos);

        return response()->json(['mensaje' => 'Cita actualizada correctamente', 'data' => $cita->load(['cliente', 'tecnico', 'servicio'])]);
    }

    public function destroy(Cita $cita)
    {
        $cita->delete();

        return response()->json(['mensaje' => 'Cita eliminada correctamente']);
    }

    public function finalizar(Cita $cita)
    {
        $cita->update(['estado' => 'concluida']);

        return response()->json(['mensaje' => 'Cita finalizada correctamente', 'data' => $cita]);
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'tecnico_id' => 'nullable|exists:tecnicos,id',
            'servicio_id' => 'nullable|exists:servicios,id',
            'fecha' => 'required|date',
            'hora' => ['nullable', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'estado' => ['nullable', Rule::in(['pendiente', 'en_proceso', 'concluida', 'cancelada'])],
            'descripcion' => 'nullable|string',
            'total' => 'nullable|numeric|min:0',
            'observacion' => 'nullable|string',
        ]);
    }
}
