@extends('layouts.app')

@section('title', 'Registro • Empresa')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-600 via-cyan-500 to-green-500 p-6">
  <div class="container mx-auto max-w-4xl">
    <div class="text-center mb-8">
      <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-blue-600 to-cyan-500 rounded-full mb-4">
        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
        </svg>
      </div>
      <h1 class="text-3xl font-bold text-white mb-2">Registro de Empresa</h1>
      <p class="text-white/90">Únete a nuestra plataforma y haz crecer tu negocio</p>
    </div>

    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
      <div class="bg-gradient-to-r from-blue-600 via-cyan-500 to-green-500 p-6">
        <h2 class="text-xl font-semibold text-white text-center">Información de la Empresa</h2>
      </div>

      <div class="p-8">
        <form id="formEmpresa" class="space-y-6" novalidate>
          <input type="hidden" id="tipo_usuario" value="Empresa">

          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="lg:col-span-2">
              <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b-2 border-cyan-400">Información del Usuario</h3>
            </div>

            <div class="space-y-2">
              <label class="block text-sm font-medium text-gray-700">Nombre de Usuario *</label>
              <input id="nombre_usuario" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600" placeholder="usuario123">
            </div>

            <div class="space-y-2">
              <label class="block text-sm font-medium text-gray-700">Correo Electrónico *</label>
              <input id="correo" type="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600" placeholder="empresa@ejemplo.com">
            </div>

            <div class="lg:col-span-2 space-y-2">
              <label class="block text-sm font-medium text-gray-700">Contraseña *</label>
              <input id="contrasena" type="password" required minlength="6" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600" placeholder="••••••••">
            </div>

            <div class="lg:col-span-2 mt-6">
              <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b-2 border-green-400">Información de la Empresa</h3>
            </div>

            <div class="space-y-2">
              <label class="block text-sm font-medium text-gray-700">Nombre de la Empresa *</label>
              <input id="nombre_empresa" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500" placeholder="Nombre comercial">
            </div>

            <div class="space-y-2">
              <label class="block text-sm font-medium text-gray-700">Razón Social *</label>
              <input id="razon_social" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500" placeholder="Razón social completa">
            </div>

            <div class="space-y-2">
              <label class="block text-sm font-medium text-gray-700">NIT *</label>
              <input id="NIT" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500" placeholder="123456789-0">
            </div>

            <div class="space-y-2">
              <label class="block text-sm font-medium text-gray-700">Teléfono *</label>
              <input id="telefono" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500" placeholder="+57 300 123 4567">
            </div>

            <div class="lg:col-span-2 space-y-2">
              <label class="block text-sm font-medium text-gray-700">Dirección *</label>
              <input id="direccion" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500" placeholder="Calle 123 #45-67, Ciudad, Departamento">
            </div>

            <div class="space-y-2">
              <label class="block text-sm font-medium text-gray-700">Sitio Web (Opcional)</label>
              <input id="sitio_web" type="url" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500" placeholder="https://www.miempresa.com">
            </div>

            <div class="lg:col-span-2 space-y-2">
              <label class="block text-sm font-medium text-gray-700">Descripción (Opcional)</label>
              <textarea id="descripcion" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500" placeholder="Describe brevemente tu empresa..."></textarea>
            </div>
          </div>

          <div id="msg" class="text-center py-2 h-6"></div>

          <div class="pt-6">
            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 via-cyan-500 to-green-500 text-white font-semibold py-4 px-6 rounded-lg transition-all hover:scale-[1.02]">
              Registrar Empresa
            </button>
          </div>

          <div class="text-center pt-4 border-t border-gray-200">
            <p class="text-sm text-gray-600">
              ¿Ya tienes una cuenta?
              <a href="{{ route('login') }}" class="text-blue-600 hover:text-cyan-500 font-medium">Inicia sesión aquí</a>
            </p>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('formEmpresa').addEventListener('submit', async (e) => {
  e.preventDefault();
  const msg = document.getElementById('msg');

  const payload = {
    tipo_usuario   : 'Empresa',
    nombre_usuario : document.getElementById('nombre_usuario').value.trim(),
    correo         : document.getElementById('correo').value.trim(),
    contrasena     : document.getElementById('contrasena').value,
    nombre_empresa : document.getElementById('nombre_empresa').value.trim(),
    razon_social   : document.getElementById('razon_social').value.trim(),
    NIT            : document.getElementById('NIT').value.trim(),
    telefono       : document.getElementById('telefono').value.trim(),
    direccion      : document.getElementById('direccion').value.trim(),
    sitio_web      : document.getElementById('sitio_web').value.trim() || null,
    descripcion    : document.getElementById('descripcion').value.trim() || null
  };

  msg.textContent = 'Registrando…';
  msg.className   = 'text-center text-sm text-blue-600 py-2 h-6';

  try {
    const { ok, data, status } = await window.API.fetchJson('/api/auth/register', {
      method: 'POST',
      body: JSON.stringify(payload)
    });

    if (!ok) {
      const err = (data && (data.error || data.message)) || `Error (${status}) al registrar`;
      msg.textContent = err;
      msg.className   = 'text-center text-sm text-red-600 py-2 h-6';
      return;
    }

    // Éxito
    localStorage.setItem('token',          data.token || '');
    localStorage.setItem('tipo_usuario',   data.user?.tipo_usuario || 'Empresa');
    localStorage.setItem('sqlUserId',      data.user?.sqlUserId || '');
    localStorage.setItem('nombre_usuario', data.user?.nombre_usuario || '');

    msg.textContent = '¡Empresa registrada correctamente!';
    msg.className   = 'text-center text-sm text-green-600 py-2 h-6';
    setTimeout(() => window.location.href = '{{ route("login") }}', 900);

  } catch (err) {
    console.error(err);
    msg.textContent = 'Error de conexión con el servidor.';
    msg.className   = 'text-center text-sm text-red-600 py-2 h-6';
  }
});
</script>
@endpush
