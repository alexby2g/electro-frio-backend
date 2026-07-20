<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $esProduccion = app()->environment('production');
        $email = env('ADMIN_EMAIL', $esProduccion ? null : 'admin@electrofrio.bo');
        $password = env('ADMIN_PASSWORD', $esProduccion ? null : 'Cambiar123!');

        if (!$email || !$password) {
            $this->command?->warn('No se creó el administrador: configura ADMIN_EMAIL y ADMIN_PASSWORD.');
            return;
        }

        $usuario = User::firstOrCreate(
            ['email' => mb_strtolower($email)],
            [
                'name' => env('ADMIN_NAME', 'Administrador Electro Frío'),
                'password' => Hash::make($password),
                'rol' => User::ROL_ADMINISTRADOR,
                'activo' => true,
            ]
        );

        // En despliegues posteriores conservamos la contraseña elegida por el usuario.
        if (!$usuario->wasRecentlyCreated) {
            $usuario->forceFill([
                'name' => env('ADMIN_NAME', 'Administrador Electro Frío'),
                'rol' => User::ROL_ADMINISTRADOR,
                'activo' => true,
            ])->save();
        }
    }
}
