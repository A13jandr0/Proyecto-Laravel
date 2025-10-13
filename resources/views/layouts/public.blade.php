{{-- resources/views/layouts/public.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="api-base" content="{{ url('') }}">
  <title>@yield('title','UNI2')</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <style>
    /* Scrollbar */
    ::-webkit-scrollbar{ width: 6px; }
    ::-webkit-scrollbar-thumb{ background:#cbd5e1; border-radius:3px; }
    ::-webkit-scrollbar-thumb:hover{ background:#94a3b8; }
  </style>
  @stack('head')
</head>
<body class="bg-gray-100 min-h-screen font-sans">
  {{-- Navbar pública --}}
  <header class="bg-white shadow sticky top-0 z-50 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 py-3">
      <div class="flex items-center justify-between">
        <a href="{{ route('home.publico') }}" class="flex items-center gap-3">
          <img src="{{ asset('assets/img/UNI2.png') }}" class="h-10 w-10" alt="UNI2">
          <div class="hidden sm:block">
            <h1 class="text-xl font-bold bg-gradient-to-r from-cyan-600 to-green-600 bg-clip-text text-transparent">UNI2</h1>
            <p class="text-xs text-gray-500">Eventos</p>
          </div>
        </a>

        <nav class="flex items-center gap-4">
          <a href="{{ route('login') }}"
             class="px-4 py-2 rounded-lg bg-cyan-600 text-white hover:bg-cyan-700 text-sm">
            Iniciar sesión
          </a>
          <a href="{{ route('register.user') }}"
             class="px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-sm">
            Registrarme
          </a>
        </nav>
      </div>
    </div>
  </header>

  {{-- Contenido --}}
  <main class="max-w-7xl mx-auto px-4 py-6">
    @yield('content')
  </main>

  <script src="{{ asset('assets/js/config.js') }}"></script>
  @stack('body')
</body>
</html>
