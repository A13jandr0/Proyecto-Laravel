@extends('layouts.app')

@section('title', 'Registro • Integrante Externo')

@section('content')
<div class="bg-gray-100 min-h-screen flex items-center justify-center p-4 overflow-hidden">
  <div class="w-full max-w-7xl h-screen flex items-center justify-center relative">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-6xl h-[90vh] flex overflow-hidden relative">
      <div class="hidden lg:flex lg:w-2/5 relative">
        <div class="absolute inset-0 rounded-3xl overflow-hidden">
          <div class="absolute inset-0 bg-cover bg-center opacity-50" style="background-image: url('data:image/svg+xml;base64,PHN2ZyB3aWQ9IjYwMCIgaGVpZ2h0PSI4MDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PC9zdmc+');"></div>
          <div class="absolute inset-0 bg-gradient-to-tl from-green-500/85 via-cyan-500/85 to-blue-500/85"></div>
          <div class="absolute inset-0 backdrop-blur-sm"></div>
        </div>
        <div class="relative inset-0 flex flex-col justify-center items-center text-white overflow-hidden z-10">
          <div class="text-center z-20 px-8">
            <h2 class="text-5xl font-bold mb-6 drop-shadow-lg">¡Únete!</h2>
            <p class="text-xl mb-8 text-white/95">Regístrate como integrante externo y forma parte de nuestra comunidad</p>
            <div class="border-2 border-white/80 text-white hover:bg-white/20 font-semibold py-3 px-8 rounded-2xl transition-all cursor-pointer">
              Juntos por un mundo mejor
            </div>
          </div>
          <div class="absolute top-8 left-8 opacity-15">
            <img src="{{ asset('assets/img/UNI2.png') }}" alt="UNI2 Logo" class="w-28 h-28 object-contain">
          </div>
        </div>
      </div>

      <div class="w-full lg:w-3/5 p-6 lg:p-10 flex flex-col justify-start relative z-10 overflow-y-auto">
        <div class="absolute top-6 right-6">
          <img src="{{ asset('assets/img/UNI2.png') }}" alt="UNI2 Logo" class="w-12 h-12 object-contain">
        </div>

        <div class="mt-16 mb-6">
          <h1 class="text-4xl font-bold text-gray-900 mb-2">Crear cuenta de Integrante Externo</h1>
        </div>

        <form id="formRegister" class="space-y-6">
          <input type="hidden" id="tipo_usuario" value="Usuario">

          <fieldset class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <legend class="sr-only">Datos de acceso</legend>

            <div>
              <label for="nombre_usuario" class="block text-sm font-medium mb-1">Usuario*</label>
              <input id="nombre_usuario" type="text" required placeholder="juan_perez2025"
                     class="w-full px-4 py-3 border-2 border-gray-200 rounded-2xl focus:border-green-400 focus:ring-4 focus:ring-green-100">
            </div>

            <div>
              <label for="correo" class="block text-sm font-medium mb-1">Correo*</label>
              <input id="correo" type="email" required placeholder="juan.perez@example.com"
                     class="w-full px-4 py-3 border-2 border-gray-200 rounded-2xl focus:border-green-400 focus:ring-4 focus:ring-green-100">
            </div>

            <div class="sm:col-span-2">
              <label for="contrasena" class="block text-sm font-medium mb-1">Contraseña*</label>
              <input id="contrasena" type="password" minlength="8" required placeholder="SecurePass123!"
                     class="w-full px-4 py-3 border-2 border-gray-200 rounded-2xl focus:border-green-400 focus:ring-4 focus:ring-green-100">
            </div>
          </fieldset>

          <hr class="border-gray-200">

          <fieldset class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <legend class="sr-only">Datos personales</legend>

            <div>
              <label for="nombres" class="block text-sm font-medium mb-1">Nombres*</label>
              <input id="nombres" type="text" required placeholder="Juan Carlos"
                     class="w-full px-4 py-3 border-2 border-gray-200 rounded-2xl focus:border-green-400 focus:ring-4 focus:ring-green-100">
            </div>

            <div>
              <label for="apellidos" class="block text-sm font-medium mb-1">Apellidos*</label>
              <input id="apellidos" type="text" required placeholder="Pérez García"
                     class="w-full px-4 py-3 border-2 border-gray-200 rounded-2xl focus:border-green-400 focus:ring-4 focus:ring-green-100">
            </div>

            <div>
              <label for="documento_identidad" class="block text-sm font-medium mb-1">Documento*</label>
              <input id="documento_identidad" type="text" required placeholder="1234567890"
                     class="w-full px-4 py-3 border-2 border-gray-200 rounded-2xl focus:border-green-400 focus:ring-4 focus:ring-green-100">
            </div>

            <div>
              <label for="telefono" class="block text-sm font-medium mb-1">Teléfono*</label>
              <input id="telefono" type="text" required placeholder="+573001234567"
                     class="w-full px-4 py-3 border-2 border-gray-200 rounded-2xl focus:border-green-400 focus:ring-4 focus:ring-green-100">
            </div>

            <div class="sm:col-span-2">
              <label for="direccion" class="block text-sm font-medium mb-1">Dirección*</label>
              <input id="direccion" type="text" required placeholder="Calle 123 #45-67, Bogotá"
                     class="w-full px-4 py-3 border-2 border-gray-200 rounded-2xl focus:border-green-400 focus:ring-4 focus:ring-green-100">
            </div>

            <div class="sm:col-span-2">
              <label for="fecha_nacimiento" class="block text-sm font-medium mb-1">Fecha de nacimiento*</label>
              <input id="fecha_nacimiento" type="date" required
                     class="w-full px-4 py-3 border-2 border-gray-200 rounded-2xl focus:border-green-400 focus:ring-4 focus:ring-green-100">
            </div>
          </fieldset>

          <p id="msg" class="text-sm text-center text-red-500 h-5"></p>

          <button type="submit"
                  class="w-full py-4 bg-gradient-to-r from-green-500 to-cyan-500 hover:from-green-600 hover:to-cyan-600 text-white font-semibold rounded-2xl shadow-lg focus:outline-none focus:ring-4 focus:ring-green-300/50 transition-all">
            Registrar cuenta
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('formRegister').addEventListener('submit', async (e) => {
  e.preventDefault();
  const msg = document.getElementById('msg');

  const payload = {
    tipo_usuario: document.getElementById('tipo_usuario').value, // Usuario
    nombre_usuario: document.getElementById('nombre_usuario').value.trim(),
    correo: document.getElementById('correo').value.trim(),
    contrasena: document.getElementById('contrasena').value,
    nombres: document.getElementById('nombres').value.trim(),
    apellidos: document.getElementById('apellidos').value.trim(),
    documento_identidad: document.getElementById('documento_identidad').value.trim(),
    telefono: document.getElementById('telefono').value.trim(),
    direccion: document.getElementById('direccion').value.trim(),
    fecha_nacimiento: document.getElementById('fecha_nacimiento').value
  };

  msg.textContent = 'Registrando…';
  msg.className = 'text-sm text-center text-blue-600 h-5';

  try {
    // Ajusta la ruta a tu endpoint real de registro Usuario
    const { ok, data } = await window.API.fetchJson('/api/auth/register', {
      method: 'POST',
      body: JSON.stringify(payload)
    });

    if (ok) {
      msg.textContent = 'Usuario registrado correctamente.';
      msg.className = 'text-sm text-center text-green-600 h-5';
      setTimeout(() => window.location.href = '{{ route("login") }}', 800);
    } else {
      const err = (data && (data.error || data.message)) || 'No se pudo registrar';
      msg.textContent = err;
      msg.className = 'text-sm text-center text-red-600 h-5';
    }
  } catch (e2) {
    console.error(e2);
    msg.textContent = 'Error de conexión con el servidor.';
    msg.className = 'text-sm text-center text-red-600 h-5';
  }
});
</script>
@endpush
