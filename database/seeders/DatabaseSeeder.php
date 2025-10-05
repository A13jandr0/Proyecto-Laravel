<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (!Usuario::where('correo_electronico','ong@demo.com')->exists()) {
            Usuario::create([
                'nombre_usuario'     => 'ong_demo',
                'correo_electronico' => 'ong@demo.com',
                'contrasena'         => Hash::make('123456'),
                'tipo_usuario'       => 'ONG',
                'activo'             => true,
            ]);
        }

        if (!Usuario::where('correo_electronico','user@demo.com')->exists()) {
            Usuario::create([
                'nombre_usuario'     => 'user_demo',
                'correo_electronico' => 'user@demo.com',
                'contrasena'         => Hash::make('123456'),
                'tipo_usuario'       => 'Usuario',
                'activo'             => true,
            ]);
        }
    }
}
