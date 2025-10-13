<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    /** POST /api/auth/login */
    public function login(Request $request)
    {
        // Validación de los campos que envía tu login: { correo, password }
        $data = $request->validate([
            'correo'   => ['required', 'email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        // Buscar por columna 'correo_electronico' en la tabla 'usuarios'
        $user = Usuario::where('correo_electronico', $data['correo'])->first();

        if (!$user || !Hash::check($data['password'], $user->contrasena)) {
            // 422 con JSON, no HTML
            throw ValidationException::withMessages([
                'correo' => ['Credenciales inválidas.'],
            ]);
        }

        if ((int) $user->activo === 0) {
            return response()->json([
                'success' => false,
                'error'   => 'Cuenta inactiva.',
            ], 403);
        }

        // Crear token (Sanctum)
        $token = $user->createToken('uni2-token')->plainTextToken;

        // Responder solo JSON
        return response()->json([
            'success' => true,
            'token'   => $token,
            'user'    => [
                'id'             => $user->id_usuario,
                'sqlUserId'      => $user->id_usuario,          // para tu front
                'nombre_usuario' => $user->nombre_usuario,
                'tipo_usuario'   => $user->tipo_usuario,
                'avatar'         => $user->avatar,
            ],
        ]);
    }

    /** GET /api/users/profile (requiere Sanctum) */
    public function show(Request $request)
    {
        /** @var \App\Models\Usuario $user */
        $user = $request->user(); // autenticado con sanctum

        return response()->json([
            'success' => true,
            'user'    => [
                'id'             => $user->id_usuario,
                'sqlUserId'      => $user->id_usuario,
                'nombre_usuario' => $user->nombre_usuario,
                'correo'         => $user->correo_electronico,
                'tipo_usuario'   => $user->tipo_usuario,
                'avatar'         => $user->avatar,
                'banner'         => $user->banner,
                'preferencias'   => $user->preferencias ? json_decode($user->preferencias, true) : (object)[],
                // Si tienes relaciones SQL para empresa/ong/integrante, puedes cargarlas aquí
                'sqlData'        => (object)[],
            ],
        ]);
    }

    /** PUT /api/users/profile (requiere Sanctum) */
    public function update(Request $request)
    {
        /** @var \App\Models\Usuario $user */
        $user = $request->user();

        // Validar inputs básicos; agrega lo que uses en tu formulario
        $validated = $request->validate([
            'nombre_usuario'     => ['sometimes', 'string', 'max:180'],
            'correo'             => ['sometimes', 'email'],
            'avatar'             => ['sometimes', 'image', 'max:5120'], // 5MB
            'banner'             => ['sometimes', 'image', 'max:5120'],
            // ... otros campos opcionales
        ]);

        if (isset($validated['nombre_usuario'])) {
            $user->nombre_usuario = $validated['nombre_usuario'];
        }
        if (isset($validated['correo'])) {
            $user->correo_electronico = $validated['correo'];
        }

        // Subidas de archivos (si las usas)
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = asset("storage/{$path}");
        }
        if ($request->hasFile('banner')) {
            $path = $request->file('banner')->store('banners', 'public');
            $user->banner = asset("storage/{$path}");
        }

        $user->save();

        return response()->json([
            'success' => true,
            'user'    => [
                'id'             => $user->id_usuario,
                'sqlUserId'      => $user->id_usuario,
                'nombre_usuario' => $user->nombre_usuario,
                'correo'         => $user->correo_electronico,
                'tipo_usuario'   => $user->tipo_usuario,
                'avatar'         => $user->avatar,
                'banner'         => $user->banner,
            ],
        ]);
    }

    /** POST /api/auth/logout (requiere Sanctum) */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sesión cerrada.',
        ]);
    }
}
