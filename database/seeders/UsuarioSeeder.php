<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario ONG de prueba
        Usuario::updateOrCreate(
            ['correo_electronico' => 'ong@uni2.test'],
            [
                'nombre_usuario'   => 'ONG Demo',
                'contrasena'       => Hash::make('password123'), // <- contraseña
                'tipo_usuario'     => 'ONG',
                'activo'           => 1,
            ]
        );

        // Usuario público de prueba
        Usuario::updateOrCreate(
            ['correo_electronico' => 'user@uni2.test'],
            [
                'nombre_usuario'   => 'Usuario Demo',
                'contrasena'       => Hash::make('password123'),
                'tipo_usuario'     => 'Usuario',
                'activo'           => 1,
            ]
        );
    }
}
