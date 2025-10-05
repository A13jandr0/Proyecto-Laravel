<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','UNI2')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    // Exponer base para fetch del front
    (function(){ if(!window.API_BASE) window.API_BASE = window.location.origin; })();
  </script>
</head>
<body class="bg-gray-100 min-h-screen font-sans">
  @yield('body')

  @stack('scripts')
</body>
</html>
