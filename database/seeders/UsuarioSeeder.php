<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('usuarios')->upsert([
            [
                'id_usuario'        => 1,
                'tipo_usuario'      => 'ONG',
                'nombre_usuario'    => 'ONG Demo',
                'correo_electronico'=> 'demo@ong.com',
                'contrasena'        => Hash::make('demo'),
            ],
            [
                'id_usuario'        => 2,
                'tipo_usuario'      => 'Integrante externo',
                'nombre_usuario'    => 'kuromi',
                'correo_electronico'=> 'kuromi@gmail.com',
                'contrasena'        => Hash::make('demo'),
            ],
        ], ['id_usuario'], ['contrasena']);
    }
}
