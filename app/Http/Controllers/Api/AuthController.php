<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $email    = $request->input('correo', $request->input('email'));
        $password = $request->input('password', $request->input('contrasena'));

        $validator = validator(
            ['correo' => $email, 'password' => $password],
            ['correo' => ['required','email'], 'password' => ['required','string','min:6']]
        );
        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $user = Usuario::where('correo_electronico', $email)->first();

        if (!$user || !Hash::check($password, $user->contrasena)) {
            throw ValidationException::withMessages([
                'correo' => ['Las credenciales no son válidas.'],
            ]);
        }

        $token = $user->createToken('api')->plainTextToken;

        // destino por rol
        $destino = strcasecmp($user->tipo_usuario, 'ONG') === 0
            ? route('home.ong')
            : route('home.publico');

        return response()->json([
            'success'  => true,
            'token'    => $token,
            'redirect' => $destino,
            'user'     => [
                'sqlUserId'      => $user->getKey(),
                'nombre_usuario' => $user->nombre_usuario ?? $user->correo_electronico,
                'tipo_usuario'   => $user->tipo_usuario ?? 'Usuario',
                'correo'         => $user->correo_electronico,
            ],
        ]);
    }

    public function register(Request $request)
    {
        $request->merge([
            'password' => $request->input('password', $request->input('contrasena')),
            'correo'   => $request->input('correo',   $request->input('email')),
        ]);

        $data = $request->validate([
            'correo'         => ['required','email','unique:usuarios,correo_electronico'],
            'password'       => ['required','string','min:6'],
            'nombre_usuario' => ['nullable','string','max:150'],
            'tipo_usuario'   => ['nullable', Rule::in(['Usuario','Empresa','ONG','Integrante externo','Invitado'])],
        ]);

        $user = new Usuario();
        $user->correo_electronico = $data['correo'];
        $user->contrasena         = \Hash::make($data['password']);
        $user->nombre_usuario     = $data['nombre_usuario'] ?? null;
        $user->tipo_usuario       = $data['tipo_usuario'] ?? 'Usuario';
        $user->save();

        $token   = $user->createToken('api')->plainTextToken;
        $destino = strcasecmp($user->tipo_usuario, 'ONG') === 0
            ? route('home.ong')
            : route('home.publico');

        return response()->json([
            'success'  => true,
            'token'    => $token,
            'redirect' => $destino,
            'user'     => [
                'sqlUserId'      => $user->getKey(),
                'nombre_usuario' => $user->nombre_usuario ?? $user->correo_electronico,
                'tipo_usuario'   => $user->tipo_usuario,
                'correo'         => $user->correo_electronico,
            ],
        ], 201);
    }

    public function me(Request $request)
    {
        $u = $request->user();
        return response()->json([
            'success' => true,
            'user'    => [
                'sqlUserId'      => $u->getKey(),
                'nombre_usuario' => $u->nombre_usuario ?? $u->correo_electronico,
                'tipo_usuario'   => $u->tipo_usuario ?? 'Usuario',
                'correo'         => $u->correo_electronico,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();
        return response()->json(['success' => true]);
    }
}
