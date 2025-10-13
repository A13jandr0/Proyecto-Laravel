{{-- resources/views/layouts/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />

  {{-- Base para construir URLs del API en JS (usado por public/assets/js/config.js) --}}
  <meta name="api-base" content="{{ url('') }}">
  <meta name="config-src" content="{{ asset('assets/js/config.js') }}">

  <title>@yield('title','UNI2')</title>

  {{-- Tailwind --}}
  <script src="https://cdn.tailwindcss.com"></script>

  {{-- Iconos --}}
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  {{-- Config global de rutas JS --}}
  <script id="config-script" src="{{ asset('assets/js/config.js') }}"></script>

  @stack('head')

  <style>
    html,body{height:100%}
    /* Sidebar con degradado */
    .sidebar-gradient{
      background:linear-gradient(180deg,#3883D3 0%,#2a6bb8 50%,#21BFC4 100%);
      box-shadow:4px 0 24px rgba(56,131,211,.15)
    }
    /* Colapso/expand de sidebar en desktop */
    #sidebar{transition:width .3s cubic-bezier(.4,0,.2,1);width:5rem}
    #sidebar:hover{width:17rem}
    #sidebar .nav-text{opacity:0;width:0;overflow:hidden;transition:opacity .25s ease,width .25s ease;white-space:nowrap}
    #sidebar:hover .nav-text{opacity:1;width:auto}
    /* Indicador de item activo/hover */
    .nav-link{position:relative;overflow:hidden}
    .nav-link::before{
      content:'';position:absolute;left:0;top:0;height:100%;width:3px;
      background:linear-gradient(180deg,#36C974 0%,#21BFC4 100%);
      transform:scaleY(0);transition:transform .3s
    }
    .nav-link:hover::before,.nav-link.active::before{transform:scaleY(1)}
    .nav-link.active{background:rgba(255,255,255,.15);backdrop-filter:blur(10px)}

    /* Sidebar móvil */
    @media (max-width:768px){
      #sidebar{
        position:fixed;inset:0 auto 0 0;height:100%;z-index:50;
        transform:translateX(-100%);transition:transform .3s cubic-bezier(.4,0,.2,1);
        width:17rem!important
      }
      #sidebar.mobile-open{transform:translateX(0)}
      #sidebar .nav-text{opacity:1;width:auto}
    }
  </style>
</head>

<body class="h-full bg-gradient-to-br from-gray-50 to-[#F9F9F9] text-gray-900 font-sans">
<div class="h-full flex">

  {{-- Overlay para cerrar el sidebar en móvil --}}
  <div id="overlay" class="hidden fixed inset-0 bg-black/40 z-40 md:hidden"></div>

  {{-- ===== Sidebar ===== --}}
  <aside id="sidebar" class="sidebar-gradient text-white shrink-0 flex flex-col relative">
    {{-- Brand --}}
    <div class="h-20 flex items-center gap-3 px-4 md:px-5">
      <div class="h-11 w-11 rounded-xl bg-white/95 p-2 flex items-center justify-center shrink-0 shadow-lg">
        <img src="{{ asset('assets/img/UNI2.png') }}" class="h-full w-full object-contain" alt="UNI2">
      </div>
      <div class="nav-text">
        <p class="text-[10px] opacity-70 leading-none font-medium tracking-wide">Sistema de Gestión</p>
        <h1 class="text-lg font-bold tracking-tight mt-0.5">UNI<span class="text-emerald-300">2</span></h1>
      </div>
    </div>

    {{-- Estado --}}
    <div class="mx-4 mb-4 px-3 py-2 rounded-lg bg-white/10 border border-white/20">
      <div class="flex items-center gap-2">
        <div class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></div>
        <span class="nav-text text-xs font-medium">En línea</span>
      </div>
    </div>

    {{-- Navegación --}}
    <nav class="flex-1 space-y-1.5 px-3 text-sm overflow-y-auto">
      <a href="{{ route('home.ong') }}"
         class="nav-link {{ request()->routeIs('home.ong') ? 'active' : '' }} group flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10">
        <i class="fa-solid fa-house text-lg"></i>
        <span class="nav-text font-medium">Inicio</span>
      </a>

      <a href="{{ route('dashboard.eventos') }}"
         class="nav-link {{ request()->routeIs('dashboard.eventos') ? 'active' : '' }} group flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10">
        <i class="fa-solid fa-table-columns text-lg"></i>
        <span class="nav-text font-medium">Dashboard eventos</span>
      </a>

      <a href="{{ route('event.create') }}"
         class="nav-link {{ request()->routeIs('event.create') ? 'active' : '' }} group flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10">
        <i class="fa-solid fa-calendar-plus text-lg"></i>
        <span class="nav-text font-medium">Crear evento</span>
      </a>

      <a href="{{ route('mega.create') }}"
         class="nav-link {{ request()->routeIs('mega.create') ? 'active' : '' }} group flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10">
        <i class="fa-solid fa-star text-lg"></i>
        <span class="nav-text font-medium">Mega-evento</span>
      </a>

      <a href="{{ route('profile.perfil') }}"
         class="nav-link {{ request()->routeIs('profile.perfil') ? 'active' : '' }} group flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10">
        <i class="fa-solid fa-user text-lg"></i>
        <span class="nav-text font-medium">Perfil</span>
      </a>

      <div class="pt-4 mt-4 border-t border-white/20">
        <p class="nav-text text-xs font-semibold opacity-60 px-4 mb-2 uppercase tracking-wider">Soporte</p>
        <a href="#" class="nav-link group flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10">
          <i class="fa-solid fa-circle-question text-lg"></i>
          <span class="nav-text font-medium">Ayuda</span>
        </a>
        <a href="#" class="nav-link group flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10">
          <i class="fa-solid fa-gear text-lg"></i>
          <span class="nav-text font-medium">Configuración</span>
        </a>
      </div>
    </nav>

    {{-- === Agregado: botón de Cerrar sesión === --}}
    <div class="px-3 pb-4">
      <a href="#" id="logoutLink"
         class="group flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white">
        <i class="fa-solid fa-right-from-bracket text-lg"></i>
        <span class="nav-text font-semibold">Cerrar sesión</span>
      </a>
    </div>
    {{-- === Fin agregado === --}}
  </aside>

  {{-- ===== Contenido ===== --}}
  <div class="flex-1 min-w-0 flex flex-col">
    {{-- Header --}}
    <header class="h-20 px-4 md:px-8 flex items-center justify-between bg-white border-b">
      <div class="flex items-center gap-3">
        <button id="toggleBtn" class="md:hidden p-2.5 rounded-xl hover:bg-gray-100" aria-label="Abrir menú">
          <i class="fa-solid fa-bars text-blue-700 text-lg"></i>
        </button>
        <div>
          <h2 class="text-lg md:text-xl font-bold text-gray-800">@yield('page_title','Panel de Control')</h2>
          <p class="text-xs text-gray-500 mt-0.5">@yield('page_subtitle','Bienvenido a tu panel')</p>
        </div>
      </div>

      <div class="flex items-center gap-3">
        @yield('header_actions')
        <button class="relative p-2.5 rounded-xl hover:bg-gray-100" aria-label="Notificaciones">
          <i class="fa-solid fa-bell text-gray-600"></i>
          <span class="absolute top-1.5 right-1.5 h-2 w-2 bg-emerald-400 rounded-full border-2 border-white"></span>
        </button>
        <div class="hidden md:flex items-center gap-2 pl-3 border-l">
          <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-600 to-cyan-500 flex items-center justify-center text-white">
            <i class="fa-solid fa-user"></i>
          </div>
        </div>
      </div>
    </header>

    {{-- Main --}}
    <main class="flex-1 overflow-auto p-4 md:p-8">
      @yield('content')
    </main>
  </div>
</div>

<script>
  // Sidebar móvil
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('overlay');
  const toggleBtn = document.getElementById('toggleBtn');

  toggleBtn?.addEventListener('click', () => {
    sidebar.classList.toggle('mobile-open');
    overlay.classList.toggle('hidden');
  });
  overlay?.addEventListener('click', () => {
    sidebar.classList.remove('mobile-open');
    overlay.classList.add('hidden');
  });

  // ===== Agregado: lógica de cerrar sesión =====
  function apiBase() {
    const m = document.querySelector('meta[name="api-base"]');
    return (m?.content || window.location.origin).replace(/\/+$/, '');
  }
  async function doLogout() {
    const base = apiBase();
    const token = localStorage.getItem('token');
    try {
      if (token) {
        await fetch(`${base}/api/auth/logout`, {
          method: 'POST',
          headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
          }
        }).catch(()=>{});
      }
    } finally {
      // Limpia sesión local y redirige
      localStorage.clear();
      window.location.href = '/';
    }
  }
  document.getElementById('logoutLink')?.addEventListener('click', (e)=>{
    e.preventDefault();
    doLogout();
  });
  // ===== Fin agregado =====
</script>

@stack('body')
</body>
</html>
