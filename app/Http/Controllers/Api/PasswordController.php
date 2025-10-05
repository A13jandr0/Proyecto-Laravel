<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PasswordController extends Controller
{
    public function checkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        // TODO: consulta real a la BD
        return response()->json([
            'success' => true,
            'exists'  => true,
        ]);
    }

    public function getHint(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        return response()->json([
            'success' => true,
            'hint'    => 'Tu usuario empieza con "u" y termina con "o".'
        ]);
    }

    public function verifyUser(Request $request)
    {
        $request->validate([
            'email'          => 'required|email',
            'nombre_usuario' => 'required'
        ]);

        // TODO: validar contra BD
        return response()->json([
            'success' => true,
            'userId'  => 1,
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'userId'              => 'required|integer',
            'email'               => 'required|email',
            'nombre_usuario'      => 'required',
            'nuevaContrasena'     => 'required|min:6',
            'confirmarContrasena' => 'required|same:nuevaContrasena',
        ]);

        // TODO: guardar nueva contraseña (hash) en BD
        return response()->json([
            'success' => true,
            'message' => 'Contraseña cambiada exitosamente.'
        ]);
    }
}
