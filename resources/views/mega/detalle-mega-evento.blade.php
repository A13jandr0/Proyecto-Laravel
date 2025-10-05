<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Detalle Mega-Evento</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme:{ extend:{ colors:{ primary:'#3883D3', secondary:'#21BFC4', success:'#36C974', light:'#F9F9F9' } } }
    }
  </script>

  {{-- API base desde .env --}}
  <script>window.API_BASE = @json(env('FRONT_API_BASE', url('/')));</script>

  {{-- Config + lógica --}}
  <script src="{{ asset('assets/js/config.js') }}" defer></script>
  <script src="{{ asset('scripts/events/mega/detalle-mega-evento.js') }}" defer></script>
</head>
<body class="bg-light text-gray-800">
  <div id="error" class="max-w-3xl mx-auto my-4 p-4 bg-red-100 text-red-700 rounded hidden"></div>
  <div id="modal-overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50"></div>

  <header class="bg-white shadow p-6 mb-6">
    <h1 id="titulo" class="text-3xl font-extrabold text-primary"></h1>
  </header>

  <main id="detail" class="max-w-5xl mx-auto space-y-6 pb-12"></main>
</body>
</html>
