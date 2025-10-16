@extends('layouts.adminlte')

@section('title','UNI2 • Detalle de evento')
@section('page_title','Detalle del evento')
@section('page_subtitle','Revisa la información y gestiona tu evento')

@section('header_actions')
  <li class="nav-item">
    <button id="volverBtn" type="button" class="btn btn-outline-secondary btn-sm mr-2">
      <i class="fas fa-arrow-left mr-1"></i> Volver
    </button>
  </li>
  <li class="nav-item" id="actions"></li>
@endsection

@push('head')
  <meta name="api-base" content="{{ config('app.url') ?? request()->getSchemeAndHttpHost() }}">
  <style>
    #imagenesContainer .img-thumb{
      width:160px;height:110px;object-fit:cover;border-radius:.5rem;border:1px solid #dee2e6;
      margin-right:.5rem;margin-bottom:.5rem;
    }
  </style>
@endpush

@section('content')
  <h2 id="pageTitle" class="sr-only">Detalle del evento</h2>

  {{-- Contenedor que el JS reemplaza --}}
  <div id="detalleContainer" class="card card-outline card-info">
    <div class="card-body text-center text-muted">
      <div class="spinner-border text-info" role="status"></div>
      <p class="mt-3 font-weight-bold">Cargando detalle del evento…</p>
    </div>
  </div>

  {{-- Participantes --}}
  <div id="participantesSection" class="card card-outline card-success d-none mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title font-weight-bold">
        <i class="fas fa-users mr-2 text-success"></i> Participantes
      </h3>
      <div class="d-flex align-items-center">
        <span id="yoParticipandoBadge" class="badge badge-success mr-2 d-none">
          <i class="fa-solid fa-circle-check mr-1"></i> <span id="yoParticipandoText">Estás participando</span>
        </span>
        <span class="badge badge-secondary">Total: <span id="totalParticipantes">0</span></span>
      </div>
    </div>
    <div class="card-body table-responsive p-0">
      <table class="table table-striped table-hover">
        <thead>
          <tr class="bg-light">
            <th>#</th>
            <th>ID usuario</th>
            <th>Nombre</th>
          </tr>
        </thead>
        <tbody id="participantesBody">
          <tr><td colspan="3" class="text-center text-muted py-3">Cargando…</td></tr>
        </tbody>
      </table>
    </div>
  </div>
@endsection

@push('body')
  <script type="module" src="{{ asset('scripts/events/detalle-evento.js') }}"></script>
@endpush
