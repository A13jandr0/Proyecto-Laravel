<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOng
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user || strtoupper((string)$user->tipo_usuario) !== 'ONG') {
            return response()->json(['success'=>false,'error'=>'Solo ONG.'], 403);
        }
        return $next($request);
    }
}
