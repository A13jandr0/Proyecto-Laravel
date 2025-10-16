@extends('layouts.adminlte')
@section('title','UNI2 • Home ONG')
@section('page_title','Panel de ONG')
@section('page_subtitle','Gestiona tus eventos y mega-eventos')
@section('header_actions')
  <li class="nav-item d-none d-md-block">
    <a href="{{ route('event.create') }}" class="btn btn-primary btn-sm mt-1">
      <i class="fas fa-plus mr-1"></i> Nuevo evento
    </a>
  </li>
@endsection
@section('content')
  <div class="card card-outline card-primary">
    <div class="card-header">
      <h3 class="card-title">Mis Eventos</h3>
      <div class="card-tools">
        <span class="text-muted">Hola, <span id="orgName" class="font-weight-bold text-primary"></span></span>
      </div>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-3">
          <label for="verSelect" class="small font-weight-bold">Ver</label>
          <select id="verSelect" class="form-control">
            <option value="todos" selected>Todos</option>
            <option value="eventos">Eventos</option>
            <option value="mega">Mega eventos</option>
          </select>
        </div>
        <div class="col-md-3">
          <label for="filtroEstado" class="small font-weight-bold">Estado</label>
          <select id="filtroEstado" class="form-control">
            <option value="todos" selected>Todos</option>
            <option value="borrador">Borrador</option>
            <option value="publicado">Publicado</option>
            <option value="cancelado">Cancelado</option>
          </select>
        </div>
        <div class="col-md-6">
          <label for="filtroTexto" class="small font-weight-bold">Buscar</label>
          <input id="filtroTexto" class="form-control" placeholder="Busca por título…">
        </div>
      </div>
    </div>
  </div>
  <div class="row" id="eventsContainer">
    <div class="col-12 text-center py-5 text-muted">Cargando…</div>
  </div>
@endsection
@push('styles')
  <style>
    /* Estilos personalizados para los contenedores de eventos */
    #eventsContainer .card {
      height: 100%;
      transition: transform 0.2s, box-shadow 0.2s;
      border-radius: 0.5rem;
      overflow: hidden;
    }
    
    #eventsContainer .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    
    #eventsContainer .card-body {
      padding: 1.5rem;
      display: flex;
      flex-direction: column;
    }
    
    #eventsContainer .card-title {
      font-size: 1.15rem;
      font-weight: 600;
      margin-bottom: 1rem;
      line-height: 1.4;
      min-height: 50px;
    }
    
    #eventsContainer .card-img-top {
      height: 220px;
      object-fit: cover;
      border-bottom: 3px solid #007bff;
    }
    
    #eventsContainer .badge {
      font-size: 0.85rem;
      padding: 0.45rem 0.85rem;
      font-weight: 500;
      border-radius: 0.3rem;
    }
    
    #eventsContainer .card-text {
      min-height: 65px;
      margin-bottom: 1.25rem;
      color: #6c757d;
      font-size: 0.95rem;
      line-height: 1.5;
      flex-grow: 1;
    }
    
    #eventsContainer .card-footer {
      background-color: #f8f9fa;
      padding: 1rem 1.5rem;
      border-top: 1px solid #dee2e6;
    }
    
    #eventsContainer .btn {
      font-size: 0.9rem;
      padding: 0.5rem 1rem;
      font-weight: 500;
    }
    
    /* Espaciado entre cards */
    #eventsContainer > [class*="col-"] {
      margin-bottom: 2rem;
    }
    
    /* Info adicional en las cards */
    #eventsContainer .event-meta {
      font-size: 0.85rem;
      color: #6c757d;
      margin-bottom: 0.75rem;
    }
    
    #eventsContainer .event-meta i {
      margin-right: 0.4rem;
      color: #007bff;
    }
  </style>
@endpush
@push('scripts')
  <script src="{{ asset('scripts/home-ong.js') }}" defer></script>
@endpush