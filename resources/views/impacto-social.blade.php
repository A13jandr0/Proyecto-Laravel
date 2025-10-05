@extends('layouts.app')
@section('title','Impacto social')
@section('bodyClass','bg-gradient-to-br from-blue-900 to-indigo-800 min-h-screen flex items-center justify-center p-4')

@section('body')
  <section class="w-full max-w-lg bg-white/90 rounded-3xl shadow-lg p-6 space-y-6">
    <header class="flex items-center gap-3">
      <button onclick="history.back()" class="rounded-full bg-cyan-500 hover:bg-cyan-600 text-white w-8 h-8 grid place-content-center">←</button>
      <h1 id="titulo" class="text-xl font-bold flex-1 truncate">Impacto social</h1>
    </header>
    <div id="stats" class="space-y-4 text-gray-800">
      <p class="text-center text-gray-500">Cargando…</p>
    </div>
    <hr class="border-gray-300">
    <div id="commentsStats" class="space-y-4 text-gray-800">
      <p class="text-center text-gray-500">Cargando comentarios…</p>
    </div>
  </section>
@endsection

@push('scripts')
  <script defer src="{{ asset('front/scripts/events/impacto-social.js') }}"></script>
@endpush
