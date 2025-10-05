{{-- resources/views/pages/home-ong.blade.php --}}
@extends('layouts.base')

@section('title', 'UNI2 • Inicio ONG')

@section('body')
<header class="bg-white shadow-lg sticky top-0 z-50 border-b border-gray-200">
  <div class="max-w-7xl mx-auto px-4 py-3">
    <div class="flex items-center justify-between gap-4">
      {{-- Logo + marca --}}
      <div class="flex items-center gap-4">
        <a href="{{ route('home.ong') }}" class="flex items-center gap-3 shrink-0 group">
          <div class="relative">
            <img src="{{ asset('assets/img/UNI2.png') }}" alt="UNI2"
                 class="h-12 w-12 object-contain drop-shadow-md group-hover:scale-105 transition-transform duration-200">
            <div class="absolute -top-1 -right-1 w-4 h-4 bg-gradient-to-r from-green-400 to-emerald-500 rounded-full animate-pulse"></div>
          </div>
          <div class="hidden sm:block">
            <h1 class="text-xl font-bold bg-gradient-to-r from-emerald-600 to-cyan-600 bg-clip-text text-transparent">UNI2</h1>
            <p class="text-xs text-gray-500">Panel ONG</p>
          </div>
        </a>
      </div>

      {{-- Acciones y usuario --}}
      <div class="flex items-center gap-3">
        {{-- Botonera dinámica (crear evento / mega, dashboards) --}}
        <div id="actions" class="flex items-center gap-2"></div>

        {{-- Perfil --}}
        <a href="{{ route('profile.perfil') }}"
           class="relative p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-full transition-all duration-200">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M5.121 17.804A4 4 0 018 17h8a4 4 0 012.879 0M12 12a4 4 0 100-8 4 4 0 000 8z" />
          </svg>
        </a>

        {{-- Logout --}}
        <button id="logoutBtn"
                class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-full transition-all duration-200"
                title="Cerrar sesión">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
          </svg>
        </button>
      </div>
    </div>

    {{-- Navegación móvil rápida --}}
    <div class="lg:hidden mt-3 flex gap-2 overflow-x-auto pb-2">
      <a href="{{ route('home.ong') }}#mega"
         class="flex items-center gap-1 px-3 py-1 bg-gray-100 rounded-full text-sm font-medium text-gray-700 whitespace-nowrap">
        Dashboard ME
      </a>
      <a href="{{ route('home.ong') }}#eventos"
         class="flex items-center gap-1 px-3 py-1 bg-gray-100 rounded-full text-sm font-medium text-gray-700 whitespace-nowrap">
        Dashboard EV
      </a>
      <span id="orgName"
            class="flex items-center gap-1 px-3 py-1 bg-gray-100 rounded-full text-sm font-medium text-gray-700 whitespace-nowrap">
        Mi Organización
      </span>
    </div>
  </div>
</header>

{{-- Layout principal --}}
<div class="max-w-7xl mx-auto px-4 py-6">
  <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

    {{-- Sidebar filtros --}}
    <aside class="hidden lg:block">
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-24">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
          <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"/>
          </svg>
          Filtros
        </h3>

        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tipo</label>
            <select id="filtroTipo"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200">
              <option value="todos">Todos</option>
              <option value="evento">Eventos</option>
              <option value="mega">Mega-Eventos</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
            <select id="filtroEstado"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200">
              <option value="todos">Todos los estados</option>
              <option value="publicado">Publicado</option>
              <option value="borrador">Borrador</option>
              <option value="convocatoria">Convocatoria</option>
              <option value="organizacion">En organización</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Buscar</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
              </div>
              <input id="filtroTexto" type="text" placeholder="Buscar título…"
                     class="w-full pl-9 pr-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200"/>
            </div>
          </div>
        </div>
      </div>
    </aside>

    {{-- Contenido principal --}}
    <main class="lg:col-span-3">
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
          <h1 id="titulo" class="text-2xl font-bold text-gray-900 flex items-center gap-3">
            <svg class="w-7 h-7 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            Mis Eventos
          </h1>

          <div class="flex items-center gap-2">
            <a href="{{ route('event.create') }}"
               class="hidden sm:inline-flex items-center gap-2 px-3 py-2 rounded-lg text-white bg-emerald-500 hover:bg-emerald-600 transition">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
              </svg>
              Crear evento
            </a>
            @if (Route::has('mega.create'))
              <a href="{{ route('mega.create') }}"
                 class="hidden sm:inline-flex items-center gap-2 px-3 py-2 rounded-lg text-white bg-cyan-500 hover:bg-cyan-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Crear mega-evento
              </a>
            @endif
          </div>
        </div>

        {{-- Filtros móviles --}}
        <div class="lg:hidden space-y-3">
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <select id="filtroTipo_m" class="px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-emerald-500">
              <option value="todos">Todos</option>
              <option value="evento">Eventos</option>
              <option value="mega">Mega-Eventos</option>
            </select>

            <select id="filtroEstado_m" class="px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-emerald-500">
              <option value="todos">Todos los estados</option>
              <option value="publicado">Publicado</option>
              <option value="borrador">Borrador</option>
              <option value="convocatoria">Convocatoria</option>
              <option value="organizacion">En organización</option>
            </select>

            <input id="filtroTexto_m" type="text" placeholder="Buscar título…"
                   class="px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-emerald-500"/>
          </div>

          <div class="sm:hidden mt-2">
            <a href="{{ route('event.create') }}"
               class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-gradient-to-r from-emerald-500 to-cyan-500 hover:from-emerald-600 hover:to-cyan-600 text-white font-medium rounded-lg shadow-md transition">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
              </svg>
              Crear evento
            </a>
          </div>
        </div>
      </div>

      {{-- Grid de resultados --}}
      <section id="eventsContainer" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="col-span-full flex items-center justify-center py-12">
          <div class="text-center">
            <div class="w-12 h-12 bg-gray-200 rounded-full mx-auto mb-4 flex items-center justify-center animate-pulse">
              <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M8 7V3a1 1 0 011-1h6a1 1 0 011 1v4m-9 0h10m-10 0H6a2 2 0 00-2 2v9a2 2 0 002 2h12a2 2 0 002-2V9a2 2 0 00-2-2h-2"/>
              </svg>
            </div>
            <p class="text-gray-500 font-medium">Cargando eventos...</p>
            <p class="text-sm text-gray-400 mt-1">Por favor espera un momento</p>
          </div>
        </div>
      </section>
    </main>
  </div>
</div>

{{-- estilos menores --}}
<style>
  * { transition: all .2s ease-in-out }
  ::-webkit-scrollbar { width: 6px }
  ::-webkit-scrollbar-track { background: #f1f5f9 }
  ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px }
  ::-webkit-scrollbar-thumb:hover { background: #94a3b8 }
</style>

@push('scripts')
<script>
  // ============= Seguridad de acceso (solo ONG) =============
  (function enforceONG(){
    const tipo = (localStorage.getItem('tipo_usuario') || '').toUpperCase();
    if (tipo !== 'ONG') {
      // Si NO es ONG, lo mandamos al home público
      window.location.replace(@json(route('home.publico')));
    }
  })();

  // ============= Config / datos básicos =============
  const API_BASE   = window.API_BASE || window.location.origin;
  const token      = localStorage.getItem('token');
  const sqlUserId  = localStorage.getItem('sqlUserId') || localStorage.getItem('id_usuario') || '';
  const orgName    = localStorage.getItem('nombre_usuario') || 'Mi Organización';

  if (!token) {
    localStorage.clear();
    window.location.replace(@json(route('login')));
  }

  document.getElementById('orgName').textContent = orgName;

  // ============= Botonera de acciones =============
  const actionsBox = document.getElementById('actions');
  const mkBtn = (text, href, classes='from-[#36C974] to-[#21BFC4]') => {
    const a = document.createElement('a');
    a.href = href;
    a.className =
      'px-4 py-2 rounded-xl text-white font-semibold shadow-md transition-all ' +
      `bg-gradient-to-r ${classes} hover:from-[#3883D3] hover:to-[#21BFC4]`;
    a.textContent = text;
    return a;
  };
  actionsBox.append(
    mkBtn('DHevento',    '{{ route('home.ong') }}#eventos'),
    mkBtn('DHmega-evento','{{ route('home.ong') }}#mega'),
    mkBtn('Crear evento', '{{ route('event.create') }}', 'from-emerald-500 to-emerald-600'),
    @if (Route::has('mega.create'))
      mkBtn('Crear mega-evento', '{{ route('mega.create') }}', 'from-cyan-500 to-cyan-600')
    @endif
  );

  // ============= Logout (API + limpieza local) =============
  document.getElementById('logoutBtn').addEventListener('click', async () => {
    try {
      await fetch(new URL('/api/auth/logout', API_BASE), {
        method: 'POST',
        headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
      });
    } catch (_) {}
    localStorage.clear();
    window.location.replace(@json(route('login')));
  });

  // ============= Filtros (UI) =============
  const $ = id => document.getElementById(id);
  const filtroTipo   = $('filtroTipo');
  const filtroEstado = $('filtroEstado');
  const filtroTexto  = $('filtroTexto');

  // En móvil espelhamos con los *_m si existen
  const filtroTipo_m   = $('filtroTipo_m');
  const filtroEstado_m = $('filtroEstado_m');
  const filtroTexto_m  = $('filtroTexto_m');

  const sync = (src, dst) => { if (dst) dst.value = src.value; };

  [filtroTipo, filtroEstado, filtroTexto].forEach(el => {
    if (!el) return;
    el.addEventListener(el.tagName === 'INPUT' ? 'input' : 'change', () => {
      sync(filtroTipo, filtroTipo_m);
      sync(filtroEstado, filtroEstado_m);
      if (filtroTexto_m) filtroTexto_m.value = filtroTexto.value;
      render(allItems);
    });
  });

  [filtroTipo_m, filtroEstado_m, filtroTexto_m].forEach(el => {
    if (!el) return;
    el.addEventListener(el.tagName === 'INPUT' ? 'input' : 'change', () => {
      sync(filtroTipo_m, filtroTipo);
      sync(filtroEstado_m, filtroEstado);
      if (filtroTexto) filtroTexto.value = filtroTexto_m.value;
      render(allItems);
    });
  });

  // ============= Carga de datos (Eventos + MegaEventos) =============
  async function fetchEventos() {
    const r = await fetch(`${API_BASE}/api/events/ong/${encodeURIComponent(sqlUserId)}`, {
      headers: { Authorization: `Bearer ${token}` }
    });
    const j = await r.json();
    if (!j.success) throw new Error(j.error || 'Error');
    return j.eventos.map(e => ({ ...e, type: 'evento' }));
  }

  async function fetchMegaEventos() {
    const r = await fetch(`${API_BASE}/api/mega-eventos/ong/${encodeURIComponent(sqlUserId)}`, {
      headers: { Authorization: `Bearer ${token}` }
    });
    const j = await r.json();
    if (!j.success) throw new Error(j.error || 'Error');
    return j.megaEventos.map(me => ({ ...me, type: 'mega' }));
  }

  async function fetchAll() {
    const [ev, me] = await Promise.all([fetchEventos(), fetchMegaEventos()]);
    return [...me, ...ev];
  }

  // ============= Render cards =============
  const grid = $('eventsContainer');

  function createCard(item) {
    const card = document.createElement('article');
    card.className = 'bg-white border rounded-xl p-4 hover:shadow-md transition cursor-pointer';

    const badge =
      item.type === 'mega'
        ? `<span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded-full">Mega</span>`
        : `<span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">Evento</span>`;

    const estado = (item.estado || '').toLowerCase();
    const estadoClass = {
      publicado: 'bg-green-100 text-green-800',
      borrador: 'bg-yellow-100 text-yellow-800',
      convocatoria: 'bg-blue-100 text-blue-800',
      organizacion: 'bg-purple-100 text-purple-800'
    }[estado] || 'bg-gray-100 text-gray-800';

    card.innerHTML = `
      <div class="flex items-center justify-between mb-2">
        ${badge}
        <span class="text-xs ${estadoClass} px-2 py-1 rounded-full capitalize">${item.estado || '—'}</span>
      </div>
      <h3 class="font-semibold line-clamp-2 mb-1">${item.titulo || '(sin título)'}</h3>
      ${item.fechaInicio ? `<p class="text-sm text-gray-600">${new Date(item.fechaInicio).toLocaleDateString()}</p>` : ''}
    `;

    card.addEventListener('click', () => {
      if (item.type === 'mega') {
        window.location.href = `{{ url('/event/mega/detalle-mega-evento.html') }}?id=${item._id}`;
      } else {
        window.location.href = `{{ url('/event/detalle-evento.html') }}?id=${item._id}`;
      }
    });

    return card;
  }

  function render(items) {
    grid.innerHTML = '';

    const tipoF = (filtroTipo?.value || 'todos').toLowerCase();
    const estF  = (filtroEstado?.value || 'todos').toLowerCase();
    const q     = (filtroTexto?.value || '').toLowerCase();

    const visibles = items.filter(it => {
      if (tipoF !== 'todos' && it.type !== tipoF) return false;
      if (estF  !== 'todos' && (it.estado || '').toLowerCase() !== estF) return false;
      if (q && !(it.titulo || '').toLowerCase().includes(q)) return false;
      return true;
    });

    if (!visibles.length) {
      grid.innerHTML = '<p class="col-span-full text-center text-gray-500">Sin resultados</p>';
      return;
    }

    visibles.forEach(it => grid.appendChild(createCard(it)));
  }

  // ============= Init =============
  let allItems = [];
  fetchAll()
    .then(data => { allItems = data; document.getElementById('titulo').textContent = 'Mis Eventos & Mega-Eventos'; render(allItems); })
    .catch(err => { grid.innerHTML = `<p class="col-span-full text-center text-red-500">${err.message}</p>`; });
</script>
@endpush
@endsection
