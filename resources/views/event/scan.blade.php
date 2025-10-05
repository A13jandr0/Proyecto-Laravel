@extends('layouts.app')
@section('title','QR Scan')

@section('content')
  <div class="max-w-md mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Check-In</h1>

    <form id="checkInForm" class="space-y-4">
      <div>
        <label>Correo</label>
        <input id="email" type="email" class="w-full border rounded p-2" required>
      </div>
      <button class="px-4 py-2 rounded bg-indigo-600 text-white">Registrar asistencia</button>
      <div id="msg" class="text-sm mt-2"></div>
    </form>
  </div>
@endsection

@section('scripts')
  <script src="/assets/js/events/scan.js"></script>
@endsection
