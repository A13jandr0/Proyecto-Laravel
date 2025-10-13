<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Paths habilitadas para CORS
    |--------------------------------------------------------------------------
    |
    | Aquí defines las rutas en las que se aplicará la política CORS.
    | Incluimos todas las rutas de la API y la ruta de Sanctum.
    |
    */
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    /*
    |--------------------------------------------------------------------------
    | Métodos permitidos
    |--------------------------------------------------------------------------
    */
    'allowed_methods' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Orígenes permitidos
    |--------------------------------------------------------------------------
    |
    | Aquí se listan todos los orígenes desde donde tu frontend
    | puede hacer peticiones (por ejemplo: Vue, React, Vite, etc.).
    |
    */
    'allowed_origins' => [
        'http://localhost:8000',
        'http://127.0.0.1:8000',
        'http://localhost:5173',
        'http://127.0.0.1:5173',
    ],

    /*
    |--------------------------------------------------------------------------
    | Patrones de orígenes permitidos (opcional)
    |--------------------------------------------------------------------------
    */
    'allowed_origins_patterns' => [],

    /*
    |--------------------------------------------------------------------------
    | Cabeceras permitidas
    |--------------------------------------------------------------------------
    */
    'allowed_headers' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Cabeceras expuestas
    |--------------------------------------------------------------------------
    */
    'exposed_headers' => ['Authorization', 'Content-Type'],

    /*
    |--------------------------------------------------------------------------
    | Tiempo máximo de caché (en segundos)
    |--------------------------------------------------------------------------
    */
    'max_age' => 0,

    /*
    |--------------------------------------------------------------------------
    | Soporte para credenciales (cookies, tokens, etc.)
    |--------------------------------------------------------------------------
    |
    | Si usas Laravel Sanctum con SPA, debe estar en true.
    | Si usas tokens Bearer, puede estar en false.
    |
    */
    'supports_credentials' => true,
];
