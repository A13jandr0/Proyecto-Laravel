@extends('layouts.app')

@section('title', 'Registro • ONG')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-600 via-cyan-500 to-green-500 p-4">
  <div class="flex items-center justify-center min-h-screen">
    <div class="w-full max-w-4xl">
      <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-white rounded-full shadow-lg mb-4">
          <i class="fas fa-hands-helping text-3xl text-blue-600"></i>
        </div>
        <h1 class="text-4xl font-bold text-white mb-2">Registro de ONG</h1>
        <p class="text-white/80 text-lg">Únete a nuestra comunidad solidaria</p>
      </div>

      <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-2xl p-8 border border-white/20">
        <form id="formOng" class="space-y-8">
          <input type="hidden" name="tipo_usuario" id="tipo_usuario" value="ONG">

          <div>
            <div class="flex items-center mb-6">
              <div class="flex items-center justify-center w-10 h-10 bg-blue-600 rounded-full mr-4">
                <i class="fas fa-key text-white"></i>
              </div>
              <h2 class="text-xl font-semibold text-gray-800">Datos de Acceso</h2>
              <div class="flex-1 h-px bg-gradient-to-r from-blue-600/20 to-transparent ml-4"></div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
              <div class="space-y-2">
                <label class="flex items-center text-sm font-medium text-gray-700">
                  <i class="fas fa-user w-4 mr-2 text-blue-600"></i>Usuario *
                </label>
                <input id="nombre_usuario" type="text" required placeholder="fundacion_vida2025"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-600 hover:bg-white">
              </div>

              <div class="space-y-2">
                <label class="flex items-center text-sm font-medium text-gray-700">
                  <i class="fas fa-envelope w-4 mr-2 text-blue-600"></i>Correo Electrónico *
                </label>
                <input id="correo" type="email" required placeholder="contacto@fundacionvida.org"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-600 hover:bg-white">
              </div>

              <div class="lg:col-span-2 space-y-2">
                <label class="flex items-center text-sm font-medium text-gray-700">
                  <i class="fas fa-lock w-4 mr-2 text-blue-600"></i>Contraseña *
                </label>
                <input id="contrasena" type="password" minlength="8" required placeholder="ClaveSegura!2025"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-600 hover:bg-white">
              </div>
            </div>
          </div>

          <div class="relative my-2">
            <div class="relative flex justify-center">
              <span class="bg-white px-4 text-sm text-gray-500">Información de la ONG</span>
            </div>
          </div>

          <div>
            <div class="flex items-center mb-6">
              <div class="flex items-center justify-center w-10 h-10 bg-cyan-500 rounded-full mr-4">
                <i class="fas fa-building text-white"></i>
              </div>
              <h2 class="text-xl font-semibold text-gray-800">Información Organizacional</h2>
              <div class="flex-1 h-px bg-gradient-to-r from-cyan-500/20 to-transparent ml-4"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
              <div class="lg:col-span-2 space-y-2">
                <label class="flex items-center text-sm font-medium text-gray-700">
                  <i class="fas fa-heart w-4 mr-2 text-cyan-500"></i>Nombre de la ONG *
                </label>
                <input id="nombre_ong" type="text" required placeholder="Fundación Vida"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-cyan-500 hover:bg-white">
              </div>

              <div class="space-y-2">
                <label class="flex items-center text-sm font-medium text-gray-700">
                  <i class="fas fa-id-card w-4 mr-2 text-cyan-500"></i>NIT *
                </label>
                <input id="NIT" type="text" required placeholder="800123456-7"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-cyan-500 hover:bg-white">
              </div>

              <div class="space-y-2">
                <label class="flex items-center text-sm font-medium text-gray-700">
                  <i class="fas fa-phone w-4 mr-2 text-cyan-500"></i>Teléfono *
                </label>
                <input id="telefono" type="text" required placeholder="+57 (1) 234 5678"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-cyan-500 hover:bg-white">
              </div>

              <div class="lg:col-span-2 space-y-2">
                <label class="flex items-center text-sm font-medium text-gray-700">
                  <i class="fas fa-globe w-4 mr-2 text-cyan-500"></i>Sitio Web
                </label>
                <input id="sitio_web" type="url" placeholder="https://fundacionvida.org"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-cyan-500 hover:bg-white">
              </div>

              <div class="lg:col-span-2 space-y-2">
                <label class="flex items-center text-sm font-medium text-gray-700">
                  <i class="fas fa-align-left w-4 mr-2 text-cyan-500"></i>Descripción
                </label>
                <textarea id="descripcion" rows="4" placeholder="Cuéntanos brevemente la misión de tu ONG..."
                          class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-cyan-500 hover:bg-white resize-none"></textarea>
              </div>
            </div>
          </div>

          <div>
            <div class="flex items-center mb-6">
              <div class="flex items-center justify-center w-10 h-10 bg-green-500 rounded-full mr-4">
                <i class="fas fa-map-marker-alt text-white"></i>
              </div>
              <h2 class="text-xl font-semibold text-gray-800">Ubicación</h2>
              <div class="flex-1 h-px bg-gradient-to-r from-green-500/20 to-transparent ml-4"></div>
            </div>

            <div class="space-y-4">
              <div class="space-y-2">
                <label class="flex items-center text-sm font-medium text-gray-700">
                  <i class="fas fa-map-pin w-4 mr-2 text-green-500"></i>Dirección *
                </label>
                <input id="direccion" type="text" required placeholder="Dirección completa"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 hover:bg-white">
              </div>
            </div>
          </div>

          <div class="text-center">
            <p id="msg" class="text-sm font-medium h-6"></p>
          </div>

          <div class="pt-4">
            <button type="submit"
                    class="w-full py-4 bg-gradient-to-r from-blue-600 via-cyan-500 to-green-500 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-[1.02] focus:outline-none focus:ring-4 focus:ring-blue-600/30 transition-all duration-300">
              <i class="fas fa-paper-plane mr-2"></i> Registrar ONG
            </button>
          </div>

          <div class="text-center pt-4 border-t border-gray-200">
            <p class="text-sm text-gray-600">
              ¿Ya tienes una cuenta?
              <a href="{{ route('login') }}" class="text-blue-600 hover:text-cyan-500 font-medium transition-colors">
                Inicia sesión aquí
              </a>
            </p>
          </div>
        </form>
      </div>

      <div class="text-center mt-8">
        <p class="text-white/80 text-sm">© 2025 Plataforma Solidaria.</p>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('formOng').addEventListener('submit', async (e) => {
  e.preventDefault();
  const msg = document.getElementById('msg');

  const payload = {
    tipo_usuario: document.getElementById('tipo_usuario').value, // ONG
    nombre_usuario: document.getElementById('nombre_usuario').value.trim(),
    correo: document.getElementById('correo').value.trim(),
    contrasena: document.getElementById('contrasena').value,
    nombre_ong: document.getElementById('nombre_ong').value.trim(),
    NIT: document.getElementById('NIT').value.trim(),
    telefono: document.getElementById('telefono').value.trim(),
    sitio_web: document.getElementById('sitio_web').value.trim(),
    descripcion: document.getElementById('descripcion').value.trim(),
    direccion: document.getElementById('direccion').value.trim()
  };

  msg.textContent = 'Registrando…';
  msg.className = 'text-center text-sm text-blue-600 h-6';

  try {
    // Ajusta la ruta a tu endpoint real de registro ONG
    const { ok, data } = await window.API.fetchJson('/api/auth/register', {
      method: 'POST',
      body: JSON.stringify(payload)
    });

    if (ok) {
      msg.textContent = '¡ONG registrada correctamente!';
      msg.className = 'text-center text-sm text-green-600 h-6';
      setTimeout(() => window.location.href = '{{ route("login") }}', 800);
    } else {
      const err = (data && (data.error || data.message)) || 'No se pudo registrar';
      msg.textContent = err;
      msg.className = 'text-center text-sm text-red-600 h-6';
    }
  } catch (e2) {
    console.error(e2);
    msg.textContent = 'Error de conexión con el servidor.';
    msg.className = 'text-center text-sm text-red-600 h-6';
  }
});
</script>
@endpush
