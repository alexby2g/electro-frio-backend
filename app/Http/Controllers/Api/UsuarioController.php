<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('buscar', ''));

        $usuarios = User::query()
            ->when($buscar, function ($query) use ($buscar) {
                $query->where(function ($subquery) use ($buscar) {
                    $subquery->where('name', 'like', "%{$buscar}%")
                        ->orWhere('email', 'like', "%{$buscar}%")
                        ->orWhere('rol', 'like', "%{$buscar}%");
                });
            })
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'rol', 'activo', 'created_at', 'updated_at']);

        return response()->json($usuarios);
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);
        $datos['email'] = mb_strtolower($datos['email']);
        $datos['password'] = Hash::make($datos['password']);

        $usuario = User::create($datos);

        return response()->json([
            'mensaje' => 'Usuario creado correctamente.',
            'usuario' => $usuario,
        ], 201);
    }

    public function show(User $usuario)
    {
        return response()->json($usuario);
    }

    public function update(Request $request, User $usuario)
    {
        $datos = $this->validar($request, $usuario);
        $datos['email'] = mb_strtolower($datos['email']);

        if (!empty($datos['password'])) {
            $datos['password'] = Hash::make($datos['password']);
            $usuario->tokens()->delete();
        } else {
            unset($datos['password']);
        }

        if ($request->user()->is($usuario) && array_key_exists('activo', $datos) && !$datos['activo']) {
            return response()->json([
                'mensaje' => 'No puedes desactivar tu propia cuenta.',
            ], 422);
        }

        if ($this->quitandoUltimoAdministrador($usuario, $datos)) {
            return response()->json([
                'mensaje' => 'Debe existir al menos un administrador activo.',
            ], 422);
        }

        $usuario->update($datos);

        if (!$usuario->activo) {
            $usuario->tokens()->delete();
        }

        return response()->json([
            'mensaje' => 'Usuario actualizado correctamente.',
            'usuario' => $usuario->fresh(),
        ]);
    }

    public function destroy(Request $request, User $usuario)
    {
        if ($request->user()->is($usuario)) {
            return response()->json([
                'mensaje' => 'No puedes eliminar tu propia cuenta.',
            ], 422);
        }

        if ($usuario->rol === User::ROL_ADMINISTRADOR && $usuario->activo && $this->administradoresActivos() <= 1) {
            return response()->json([
                'mensaje' => 'No puedes eliminar el último administrador activo.',
            ], 422);
        }

        $usuario->tokens()->delete();
        $usuario->delete();

        return response()->json([
            'mensaje' => 'Usuario eliminado correctamente.',
        ]);
    }

    private function validar(Request $request, ?User $usuario = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'email',
                'max:160',
                Rule::unique('users', 'email')->ignore($usuario?->id),
            ],
            'password' => [$usuario ? 'nullable' : 'required', 'string', 'min:8', 'max:100'],
            'rol' => ['required', Rule::in(User::ROLES)],
            'activo' => ['required', 'boolean'],
        ]);
    }

    private function quitandoUltimoAdministrador(User $usuario, array $datos): bool
    {
        if ($usuario->rol !== User::ROL_ADMINISTRADOR || !$usuario->activo) {
            return false;
        }

        $seguiraActivo = (bool) ($datos['activo'] ?? $usuario->activo);
        $seguiraSiendoAdministrador = ($datos['rol'] ?? $usuario->rol) === User::ROL_ADMINISTRADOR;

        return (!$seguiraActivo || !$seguiraSiendoAdministrador) && $this->administradoresActivos() <= 1;
    }

    private function administradoresActivos(): int
    {
        return User::where('rol', User::ROL_ADMINISTRADOR)->where('activo', true)->count();
    }
}
