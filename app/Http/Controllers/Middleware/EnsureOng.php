<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureOng
{
    public function handle(Request $request, Closure $next)
    {
        $u = $request->user();
        if (!$u || strcasecmp($u->tipo_usuario, 'ONG') !== 0) {
            return response()->json(['success'=>false,'error'=>'Solo las ONG pueden realizar esta acción.'], 403);
        }
        return $next($request);
    }
}
