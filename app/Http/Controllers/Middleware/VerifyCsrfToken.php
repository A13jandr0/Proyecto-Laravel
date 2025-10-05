<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * IMPORTANTE: las rutas API no llevan CSRF.
     */
    protected $except = [
        'api/*',
    ];
}
