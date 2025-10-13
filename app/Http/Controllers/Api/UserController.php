<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'correo'   => 'required|string',
            'password' => 'required|string|min:6',
        ]);

        $user = Usuario::where('correo_electronico', $data['correo'])->first();

        if (!$user || !Hash::check($data['password'], $user->contrasena)) {
            return response()->json([
                'success' => false,
                'error'   => 'Credenciales inválidas',
            ], 401);
        }

        if (!$user->activo) {
            return response()->json([
                'success' => false,
                'error'   => 'Tu cuenta está desactivada. Contacta al administrador.',
            ], 403);
        }

        if (method_exists($user, 'createToken')) {
            $token = $user->createToken('uni2-token')->plainTextToken;
        } else {
            $token = base64_encode(str()->random(40));
        }

        $user->ultimo_acceso = now();
        $user->save();

        return response()->json([
            'success' => true,
            'token'   => $token,
            'user'    => [
                'sqlUserId'       => $user->id_usuario,
                'nombre_usuario'  => $user->nombre_usuario,
                'correo'          => $user->correo_electronico,
                'tipo_usuario'    => $user->tipo_usuario ?? 'Usuario',
                'avatar'          => $user->avatar ? Storage::url($user->avatar) : null,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        if ($request->user() && method_exists($request->user()->currentAccessToken(), 'delete')) {
            $request->user()->currentAccessToken()->delete();
        }

        return response()->json(['success' => true, 'message' => 'Sesión cerrada correctamente']);
    }

    public function show(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'error' => 'Usuario no autenticado'
                ], 401);
            }

            $userData = [
                'id_usuario'         => $user->id_usuario,
                'nombre_usuario'     => $user->nombre_usuario,
                'correo_electronico' => $user->correo_electronico,
                'tipo_usuario'       => $user->tipo_usuario,
                'activo'             => $user->activo,
                'avatar'             => $user->avatar ? Storage::url($user->avatar) : null,
                'banner'             => $user->banner ? Storage::url($user->banner) : null,
                'preferencias'       => $user->preferencias,
                'ultimo_acceso'      => $user->ultimo_acceso,
                'created_at'         => $user->created_at,
                'updated_at'         => $user->updated_at,
            ];

            return response()->json([
                'success' => true,
                'user' => $userData,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error al obtener perfil: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'error' => 'Usuario no autenticado'
                ], 401);
            }

            $validator = Validator::make($request->all(), [
                'nombre_usuario' => 'sometimes|string|max:100|unique:usuarios,nombre_usuario,' . $user->id_usuario . ',id_usuario',
                'correo_electronico' => 'sometimes|email|max:100|unique:usuarios,correo_electronico,' . $user->id_usuario . ',id_usuario',
                'contrasena' => 'nullable|string|min:6|confirmed',
                'activo' => 'sometimes|boolean',
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
                'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
                'preferencias' => 'sometimes|array',
                'preferencias.idioma' => 'sometimes|string|in:es,en,pt',
                'preferencias.tema' => 'sometimes|string|in:light,dark,auto',
                'preferencias.notificaciones' => 'sometimes|boolean',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Errores de validación',
                    'errors' => $validator->errors()
                ], 422);
            }

            if ($request->has('nombre_usuario')) $user->nombre_usuario = $request->nombre_usuario;
            if ($request->has('correo_electronico')) $user->correo_electronico = $request->correo_electronico;
            if ($request->has('activo')) $user->activo = $request->boolean('activo');

            if ($request->filled('contrasena')) {
                $user->contrasena = \Hash::make($request->contrasena);
            }

            if ($request->hasFile('avatar')) {
                if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
                    \Storage::disk('public')->delete($user->avatar);
                }
                $user->avatar = $request->file('avatar')->store('avatars', 'public');
            }

            if ($request->hasFile('banner')) {
                if ($user->banner && \Storage::disk('public')->exists($user->banner)) {
                    \Storage::disk('public')->delete($user->banner);
                }
                $user->banner = $request->file('banner')->store('banners', 'public');
            }

            if ($request->has('preferencias')) {
                $current = $user->preferencias ? json_decode($user->preferencias, true) : [];
                $merged  = array_merge($current, $request->preferencias);
                $user->preferencias = json_encode($merged);
            }

            $user->ultimo_acceso = now();
            $user->save();

            $userData = [
                'id_usuario'         => $user->id_usuario,
                'nombre_usuario'     => $user->nombre_usuario,
                'correo_electronico' => $user->correo_electronico,
                'tipo_usuario'       => $user->tipo_usuario,
                'activo'             => $user->activo,
                'avatar'             => $user->avatar ? \Storage::url($user->avatar) : null,
                'banner'             => $user->banner ? \Storage::url($user->banner) : null,
                'preferencias'       => $user->preferencias,
                'ultimo_acceso'      => $user->ultimo_acceso,
            ];

            return response()->json([
                'success' => true,
                'message' => 'Perfil actualizado correctamente',
                'user' => $userData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error al actualizar perfil: ' . $e->getMessage()
            ], 500);
        }
    }

    public function removeAvatar(Request $request)
    {
        try {
            $user = $request->user();
            if (!$user) return response()->json(['success'=>false,'error'=>'Usuario no autenticado'], 401);

            if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
                \Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = null;
            $user->save();

            return response()->json(['success'=>true,'message'=>'Avatar eliminado correctamente']);
        } catch (\Exception $e) {
            return response()->json(['success'=>false,'error'=>'Error al eliminar avatar: '.$e->getMessage()], 500);
        }
    }

    public function removeBanner(Request $request)
    {
        try {
            $user = $request->user();
            if (!$user) return response()->json(['success'=>false,'error'=>'Usuario no autenticado'], 401);

            if ($user->banner && \Storage::disk('public')->exists($user->banner)) {
                \Storage::disk('public')->delete($user->banner);
            }
            $user->banner = null;
            $user->save();

            return response()->json(['success'=>true,'message'=>'Banner eliminado correctamente']);
        } catch (\Exception $e) {
            return response()->json(['success'=>false,'error'=>'Error al eliminar banner: '.$e->getMessage()], 500);
        }
    }
}
