{{-- resources/views/layouts/adminlte.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'UNI2')</title>

  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="api-base" content="{{ config('app.url') ?? request()->getSchemeAndHttpHost() }}">

  {{-- ===== CSS desde public/adminlte ===== --}}
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">

  @stack('styles')
  @stack('head')
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  {{-- NAVBAR --}}
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="{{ route('home.publico') }}" class="nav-link">Inicio</a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      @yield('header_actions')
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#"><i class="far fa-user"></i></a>
        <div class="dropdown-menu dropdown-menu-right">
          <a href="{{ route('profile.perfil') }}" class="dropdown-item">
            <i class="far fa-id-card mr-2"></i> Mi Perfil
          </a>
          <div class="dropdown-divider"></div>
          <form id="logoutForm" method="POST" action="{{ url('/api/auth/logout') }}">
            @csrf
            <button type="submit" class="dropdown-item text-danger">
              <i class="fas fa-sign-out-alt mr-2"></i> Cerrar sesión
            </button>
          </form>
        </div>
      </li>
    </ul>
  </nav>

  {{-- SIDEBAR --}}
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('home.ong') }}" class="brand-link">
      <img src="{{ asset('adminlte/dist/img/AdminLTELogo.png') }}" alt="UNI2"
           class="brand-image img-circle elevation-3" style="opacity:.8">
      <span class="brand-text font-weight-light">UNI2</span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ asset('adminlte/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User">
        </div>
        <div class="info">
          <a href="{{ route('profile.perfil') }}" class="d-block">Mi Organización</a>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item">
            <a href="{{ route('home.ong') }}" class="nav-link {{ request()->routeIs('home.ong') ? 'active' : '' }}">
              <i class="nav-icon fas fa-home"></i><p>Panel ONG</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('dashboard.eventos') }}" class="nav-link {{ request()->routeIs('dashboard.eventos') ? 'active' : '' }}">
              <i class="nav-icon fas fa-chart-line"></i><p>Dashboard de Eventos</p>
            </a>
          </li>

          <li class="nav-item has-treeview {{ request()->is('eventos*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->is('eventos*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-bullhorn"></i>
              <p>Eventos<i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item"><a href="{{ route('event.create') }}" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Crear evento</p></a></li>
              <li class="nav-item"><a href="{{ route('event.detalle') }}" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Detalle evento</p></a></li>
            </ul>
          </li>

          <li class="nav-item has-treeview {{ request()->is('mega-eventos*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->is('mega-eventos*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-layer-group"></i>
              <p>Mega-eventos<i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item"><a href="{{ route('mega.index') }}" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Listado</p></a></li>
              <li class="nav-item"><a href="{{ route('mega.create') }}" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Crear mega-evento</p></a></li>
            </ul>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  {{-- CONTENT --}}
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>@yield('page_title') <small class="text-muted">@yield('page_subtitle')</small></h1>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        @yield('content')
      </div>
    </section>
  </div>

  {{-- FOOTER --}}
  <footer class="main-footer">
    <strong>UNI2</strong> — {{ date('Y') }}
    <div class="float-right d-none d-sm-inline-block"><b>AdminLTE</b> 3.x</div>
  </footer>
</div>

{{-- ===== JS desde public/adminlte ===== --}}
<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

<script>
  (function(){
    const m = document.querySelector('meta[name="api-base"]');
    if (m && m.content) window.API_BASE_URL = m.content.replace(/\/+$/, '');
  })();
</script>

@stack('scripts')
@stack('body')
</body>
</html>
