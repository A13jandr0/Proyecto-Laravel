@extends('layouts.app')
@section('title','Guía de KPIs del Evento')

@section('body')
  {{-- Tu HTML exacto de guia-kpis.html --}}
  {!! file_get_contents(public_path('front/guia-kpis.html')) !!}
@endsection
