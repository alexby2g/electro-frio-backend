<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credenciales = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'dispositivo' => ['nullable', 'string', 'max:120'],
        ]);

        $usuario = User::where('email', mb_strtolower($credenciales['email']))->first();

        if (!$usuario || !Hash::check($credenciales['password'], $usuario->password)) {
            throw ValidationException::withMessages([
                'email' => ['El correo o la contraseña no son correctos.'],
            ]);
        }

        if (!$usuario->activo) {
            throw ValidationException::withMessages([
                'email' => ['Este usuario está desactivado. Comunícate con el administrador.'],
            ]);
        }

        $usuario->tokens()->where('name', $credenciales['dispositivo'] ?? 'electrofrio-app')->delete();
        $token = $usuario->createToken($credenciales['dispositivo'] ?? 'electrofrio-app')->plainTextToken;

        return response()->json([
            'mensaje' => 'Sesión iniciada correctamente.',
            'token' => $token,
            'usuario' => $this->usuarioParaRespuesta($usuario),
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'usuario' => $this->usuarioParaRespuesta($request->user()),
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'mensaje' => 'Sesión cerrada correctamente.',
        ]);
    }

    private function usuarioParaRespuesta(User $usuario): array
    {
        return [
            'id' => $usuario->id,
            'name' => $usuario->name,
            'email' => $usuario->email,
            'rol' => $usuario->rol,
            'activo' => (bool) $usuario->activo,
        ];
    }
}
