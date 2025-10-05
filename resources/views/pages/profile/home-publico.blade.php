{{-- resources/views/pages/home-publico.blade.php --}}
@extends('layouts.base')

@section('title','UNI2 • Eventos')

@section('body')
<div id="notification" class="fixed top-4 right-4 p-3 rounded shadow hidden bg-red-100 text-red-800 z-50"></div>

<header class="bg-white shadow-lg sticky top-0 z-50 border-b border-gray-200">
  <div class="max-w-7xl mx-auto px-4 py-3">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-4">
        <div class="flex items-center gap-3">
          <div class="relative">
            <img src="{{ asset('assets/img/UNI2.png') }}" alt="Logo" class="h-12 w-12 object-contain drop-shadow-md hover:scale-105 transition-transform duration-200" />
            <div class="absolute -top-1 -right-1 w-4 h-4 bg-gradient-to-r from-cyan-400 to-green-400 rounded-full animate-pulse"></div>
          </div>
          <div class="hidden sm:block">
            <h1 class="text-xl font-bold bg-gradient-to-r from-cyan-600 to-green-600 bg-clip-text text-transparent">UNI2</h1>
            <p class="text-xs text-gray-500">Eventos</p>
          </div>
        </div>
        <div class="hidden md:block flex-1 max-w-lg mx-8">
          <form id="searchForm" class="relative">
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
              </div>
              <input id="termino" placeholder="Buscar eventos..." 
                     class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-full bg-gray-50 text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-200 hover:bg-white hover:shadow-sm" />
            </div>
          </form>
        </div>
      </div>

      <div class="flex items-center gap-6">
        <nav class="hidden lg:flex items-center gap-6">
          <a href="{{ route('home.ong') }}"
             class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 hover:text-cyan-600 hover:bg-gray-100 rounded-lg transition-all duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a1 1 0 011-1h6a1 1 0 011 1v4m-9 0h10m-10 0H6a2 2 0 00-2 2v9a2 2 0 002 2h12a2 2 0 002-2V9a2 2 0 00-2-2h-2"></path>
            </svg>
            Mis eventos
          </a>
        </nav>

        <div class="flex items-center gap-3">
          <a id="profileBtn" href="{{ route('profile.perfil') }}"
             class="flex items-center gap-2 px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-full transition-all duration-200 group">
            <div class="w-8 h-8 bg-gradient-to-r from-cyan-500 to-green-500 rounded-full flex items-center justify-center text-white font-semibold text-sm">
              <span id="userInitial"></span>
            </div>
            <span id="userName" class="hidden sm:block text-sm font-medium text-gray-700 group-hover:text-gray-900"></span>
          </a>
          
          <button id="logoutBtn"
                  class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-full transition-all duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>
</header>

<div class="max-w-7xl mx-auto px-4 py-6">
  <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
    <!-- Sidebar filtros -->
    <div class="hidden lg:block">
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-24">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
          <svg class="w-5 h-5 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"></path>
          </svg>
          Filtros
        </h3>

        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Ver</label>
            <select id="tipoContenido" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
              <option value="eventos">Eventos</option>
              <option value="megaeventos">Mega Eventos</option>
              <option value="todos">Todos</option>
            </select>
          </div>

          <div id="filtroTipoContainer">
            <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de evento</label>
            <select id="tipo" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
              <option value="">Todos</option>
              <option value="cultural">Cultural</option>
              <option value="deportivo">Deportivo</option>
              <option value="educativo">Educativo</option>
              <option value="social">Social</option>
              <option value="ambiental">Ambiental</option>
              <option value="tecnologico">Tecnológico</option>
              <option value="salud">Salud</option>
              <option value="otro">Otro</option>
            </select>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Ciudad</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
              </div>
              <input id="ciudad" placeholder="Buscar ciudad..." 
                     class="w-full pl-9 pr-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-cyan-500 focus:border-transparent" />
            </div>
          </div>

          <div id="filtroEstadoContainer" style="display: none;">
            <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
            <select id="estadoMega" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
              <option value="todos">Todos</option>
              <option value="convocatoria">En Convocatoria</option>
              <option value="organizacion">En Organización</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- Feed principal -->
    <div class="lg:col-span-2">
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
          <h1 id="feedTitle" class="text-xl font-bold text-gray-900 flex items-center gap-2">
            <svg class="w-6 h-6 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a1 1 0 011-1h6a1 1 0 011 1v4m-9 0h10m-10 0H6a2 2 0 00-2 2v9a2 2 0 002 2h12a2 2 0 002-2V9a2 2 0 00-2-2h-2"></path>
            </svg>
            Eventos disponibles
          </h1>
          <div class="lg:hidden flex gap-2">
            <button onclick="cambiarTipoContenido('eventos')" class="tabBtn px-3 py-1 text-sm rounded-lg bg-cyan-500 text-white">Eventos</button>
            <button onclick="cambiarTipoContenido('megaeventos')" class="tabBtn px-3 py-1 text-sm rounded-lg bg-gray-200 text-gray-700">Mega Eventos</button>
          </div>
        </div>

        <div class="lg:hidden space-y-3">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <select id="tipoMobile" class="px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-cyan-500">
              <option value="">Tipo/Categoría</option>
            </select>
            <input id="ciudadMobile" placeholder="Ciudad" 
                   class="px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-cyan-500" />
          </div>
        </div>
      </div>

      <div id="feed" class="space-y-4"></div>
      <div id="sentinel" class="h-1"></div>
    </div>

    <!-- Sidebar derecho -->
    <div class="hidden lg:block">
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Estadísticas</h3>
        <div class="space-y-3">
          <div class="flex justify-between items-center">
            <span class="text-sm text-gray-600">Total eventos</span>
            <span id="totalEventos" class="font-semibold">0</span>
          </div>
          <div class="flex justify-between items-center">
            <span class="text-sm text-gray-600">Mega eventos</span>
            <span id="totalMegaEventos" class="font-semibold">0</span>
          </div>
          <div class="flex justify-between items-center">
            <span class="text-sm text-gray-600">Mis participaciones</span>
            <span id="misParticipaciones" class="font-semibold">0</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  *{transition:all .2s ease-in-out}
  ::-webkit-scrollbar{width:6px}
  ::-webkit-scrollbar-track{background:#f1f5f9}
  ::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:3px}
  ::-webkit-scrollbar-thumb:hover{background:#94a3b8}
  .skeleton{background:linear-gradient(90deg,#f0f0f0 25%,#e0e0e0 50%,#f0f0f0 75%);background-size:200% 100%;animation:loading 1.5s infinite}
  @keyframes loading{0%{background-position:200% 0}100%{background-position:-200% 0}}
</style>

@push('scripts')
<script>
  // ======= Config básica disponible =======
  const API_BASE_URL = window.API_BASE;
  const token        = localStorage.getItem('token');
  const nombreActual = localStorage.getItem('nombre_usuario') || '';
  const tipoUsuario  = localStorage.getItem('tipo_usuario') || '';
  const integranteId = localStorage.getItem('id_usuario') || '';
  const userId       = localStorage.getItem('userId') || '';

  if (!token) {
    window.location.href = '{{ route('login') }}';
  }

  // Render nombre/inicial
  document.getElementById('userName').textContent   = nombreActual;
  document.getElementById('userInitial').textContent = (nombreActual || 'U').charAt(0).toUpperCase();

  // === Helpers UI ===
  function showError(text) {
    const n = document.getElementById('notification');
    n.textContent = text;
    n.classList.remove('hidden');
    setTimeout(() => n.classList.add('hidden'), 3000);
  }

  // ==== Resto de lógica (recortado a lo esencial; puedes pegar tu JS completo aquí) ====
  // Por ejemplo sólo logout:
  document.getElementById('logoutBtn').addEventListener('click', () => {
    localStorage.clear();
    window.location.href = '{{ route('login') }}';
  });

  // Aquí puedes pegar el JS largo que ya tienes para cargar eventos/megaeventos
  // usando API_BASE_URL. O si lo tienes en un archivo, créalo en public/assets/js
  // y lo importas aquí con <script defer src="{{ asset('assets/js/home-publico.js') }}"></script>
</script>
@endpush
@endsection
