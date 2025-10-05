@extends('layouts.base')

@section('title','UNI2 • Inicio')

@section('body')
<header class="bg-white shadow sticky top-0 z-50 border-b">
  <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
    <div class="flex items-center gap-3">
      <img src="{{ asset('assets/img/UNI2.png') }}" class="h-10 w-10" alt="UNI2">
      <div>
        <h1 class="text-lg font-bold text-sky-700">UNI2</h1>
        <p id="roleSubtitle" class="text-xs text-gray-500">Cargando…</p>
      </div>
    </div>

    <div class="flex items-center gap-3">
      <a id="profileBtn" href="{{ route('profile.perfil') }}"
         class="px-3 py-1.5 bg-gray-100 rounded-full text-sm hover:bg-gray-200">
         <span id="userInitial" class="font-bold">U</span>
         <span id="userName" class="ml-1"></span>
      </a>

      <button id="logoutBtn" class="p-2 rounded-full hover:bg-red-50 text-gray-500 hover:text-red-600"
              title="Cerrar sesión">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
        </svg>
      </button>
    </div>
  </div>
</header>

<main class="max-w-7xl mx-auto px-4 py-6">
  <div class="bg-white rounded-xl border shadow-sm p-8 text-center">
    <h2 class="text-xl font-semibold mb-2">Bienvenido</h2>
    <p class="text-gray-600">Este es el home público. Si eres ONG te redirigiremos a tu panel.</p>
  </div>
</main>

@push('scripts')
<script>
  const API_BASE     = window.API_BASE || window.location.origin;
  const token        = localStorage.getItem('token');
  const nombre       = localStorage.getItem('nombre_usuario') || '';
  const tipoUsuario  = (localStorage.getItem('tipo_usuario') || '').trim();

  // Nombre/Inicial
  document.getElementById('userName').textContent    = nombre;
  document.getElementById('userInitial').textContent = (nombre || 'U').charAt(0).toUpperCase();

  // Subtítulo con rol
  const mapRol = (t) => {
    const x = (t||'').toLowerCase();
    if (x === 'ong') return 'ONG';
    if (x === 'empresa') return 'Empresa';
    if (x === 'integrante externo' || x === 'invitado' || x === 'invitado externo') return 'Invitado externo';
    return 'Usuario';
  };
  document.getElementById('roleSubtitle').textContent = mapRol(tipoUsuario);

  // Si es ONG, redirigir al panel
  if ((tipoUsuario || '').toUpperCase() === 'ONG') {
    window.location.replace(@json(route('home.ong')));
  }

  // Logout
  document.getElementById('logoutBtn').addEventListener('click', async () => {
    try {
      if (token) {
        await fetch(new URL('/api/auth/logout', API_BASE), {
          method:'POST',
          headers:{ 'Authorization': `Bearer ${token}`, 'Accept':'application/json' }
        });
      }
    } catch(_) {}
    localStorage.clear();
    window.location.href = @json(route('login'));
  });
</script>
@endpush
@endsection
