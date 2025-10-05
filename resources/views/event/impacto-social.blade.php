@extends('layouts.app')
@section('title','Impacto social')

@section('content')
  <div class="max-w-5xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Impacto social</h1>
    <div id="stats" class="grid md:grid-cols-2 gap-4"></div>
    <div id="commentsStats" class="mt-6"></div>
  </div>
@endsection

@section('scripts')
  <script src="/assets/js/events/impacto-social.js"></script>
@endsection
