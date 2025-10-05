<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','UNI2')</title>

  <!-- Tailwind CDN (dev) -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Estilos locales (evita 404) -->
  <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">

  <script>
    // URL base para tu API (se toma de .env FRONT_API_BASE)
    window.API_BASE = @json(env('FRONT_API_BASE', url('/')));

    // Pequeño SDK para fetch JSON
    window.API = {
      base: window.API_BASE,
      async fetchJson(path, opts = {}) {
        const url = path.startsWith('http') ? path : (window.API_BASE.replace(/\/$/,'') + path);
        const headers = Object.assign(
          { 'Content-Type':'application/json', 'Accept':'application/json' },
          (opts.headers || {})
        );
        const res  = await fetch(url, { ...opts, headers });
        const ct   = res.headers.get('content-type') || '';
        const data = ct.includes('application/json') ? await res.json() : { message: await res.text() };
        return { ok: res.ok, status: res.status, data };
      }
    };
  </script>
</head>
<body class="min-h-screen bg-gray-50">
  @yield('content')

  @stack('scripts')
</body>
</html>
