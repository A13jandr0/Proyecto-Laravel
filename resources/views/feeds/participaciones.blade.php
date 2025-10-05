@extends('layouts.app')
@section('title','Mis participaciones')

@section('content')
  <div class="max-w-6xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-white mb-4">Mis participaciones</h1>
    <section id="eventosList" class="grid md:grid-cols-3 gap-4"></section>
  </div>
@endsection

@section('scripts')
  <script src="/assets/js/feeds/participaciones.js"></script>
@endsection
