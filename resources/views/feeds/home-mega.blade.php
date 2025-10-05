@extends('layouts.app')
@section('title','Mega-eventos')

@section('content')
  <div class="max-w-6xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-white mb-4">Mega-eventos</h1>
    <section id="megaFeed" class="grid md:grid-cols-3 gap-4"></section>
    <div id="megaSentinel" class="h-10"></div>
  </div>
@endsection

@section('scripts')
  <script src="/assets/js/feeds/home-mega.js"></script>
@endsection
