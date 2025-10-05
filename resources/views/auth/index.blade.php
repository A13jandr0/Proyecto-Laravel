@extends('layouts.app')

@section('title', 'UNI2 • Iniciar sesión')

@push('head')
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endpush

@section('content')
  <main class="w-full max-w-md mx-4 bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/20 overflow-hidden">
    <div class="bg-gradient-to-r from-[#3883D3] to-[#21BFC4] p-8 text-center relative">
      <div class="absolute inset-0 bg-white/10"></div>
      <div class="inline-flex items-center justify-center w-28 h-28 bg-white rounded-2xl shadow-lg relative z-10">
        <img src="{{ asset('assets/img/UNI2.png') }}" alt="UNI2" class="h-20 w-auto object-contain" />
      </div>
      <h1 class="relative z-10 text-3xl font-bold text-white mb-2">Bienvenido</h1>
      <p class="relative z-10 text-white text-lg font-semibold">Inicia sesión en tu cuenta</p>
    </div>

    <div class="p-8">
      <form id="loginForm" class="space-y-6" novalidate>
        {{-- Email --}}
        <div class="space-y-2">
          <label for="email" class="flex items-center text-sm font-medium text-gray-700">
            <i class="fas fa-envelope w-4 mr-2 text-[#3883D3]"></i>
            Correo electrónico
          </label>
          <div class="relative">
            <input id="email" type="email" required placeholder="tu@ejemplo.com"
                   class="w-full px-4 py-3 bg-[#F9F9F9]/50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3883D3] focus:border-transparent transition-all duration-200 hover:bg-white/80 pl-11" />
            <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
          </div>
        </div>

        {{-- Password --}}
        <div class="space-y-2">
          <label for="password" class="flex items-center text-sm font-medium text-gray-700">
            <i class="fas fa-lock w-4 mr-2 text-[#3883D3]"></i>
            Contraseña
          </label>
          <div class="relative">
            <input id="password" type="password" minlength="6" required placeholder="••••••••"
                   class="w-full px-4 py-3 bg-[#F9F9F9]/50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3883D3] focus:border-transparent transition-all duration-200 hover:bg-white/80 pl-11 pr-12" />
            <i class="fas fa-key absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <button type="button" id="togglePassword"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#3883D3] transition-colors">
              <i class="fas fa-eye" id="eyeIcon"></i>
            </button>
          </div>
        </div>

        {{-- Recordarme / Olvidé --}}
        <div class="flex items-center justify-between">
          <label class="flex items-center text-sm select-none cursor-pointer group">
            <input type="checkbox" class="mr-2 h-4 w-4 text-[#3883D3] focus:ring-[#3883D3] border-gray-300 rounded" />
            <span class="text-gray-600 group-hover:text-[#3883D3] transition-colors">Recuérdame</span>
          </label>
          <a href="{{ route('auth.forgot') }}" class="text-sm font-medium text-[#21BFC4] hover:text-[#3883D3] transition-colors flex items-center">
            <i class="fas fa-question-circle mr-1"></i>
            ¿Olvidaste tu contraseña?
          </a>
        </div>

        {{-- Enviar --}}
        <button type="submit"
                class="w-full py-4 rounded-xl bg-gradient-to-r from-[#3883D3] via-[#21BFC4] to-[#36C974] text-white font-semibold shadow-lg hover:shadow-xl transform hover:scale-[1.02] focus:outline-none focus:ring-4 focus:ring-[#3883D3]/30 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
          <i class="fas fa-sign-in-alt mr-2"></i>
          Iniciar Sesión
        </button>
      </form>

      <div id="result" class="mt-4 text-center text-sm font-medium"></div>

      {{-- Separador y opciones --}}
      <div class="relative my-8">
        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div>
        <div class="relative flex justify-center">
          <span class="bg-white px-4 text-sm text-gray-500">¿No tienes una cuenta?</span>
        </div>
      </div>

      <div class="grid grid-cols-1 gap-3">
        <a href="{{ route('register.user') }}"
           class="flex items-center justify-center px-4 py-3 bg-gradient-to-r from-[#3883D3]/10 to-[#3883D3]/5 text-[#3883D3] rounded-xl font-medium hover:from-[#3883D3] hover:to-[#3883D3] hover:text-white transition-all duration-300 border border-[#3883D3]/20">
          <i class="fas fa-user mr-2"></i> Usuario Individual
        </a>
        <a href="{{ route('register.ong') }}"
           class="flex items-center justify-center px-4 py-3 bg-gradient-to-r from-[#21BFC4]/10 to-[#21BFC4]/5 text-[#21BFC4] rounded-xl font-medium hover:from-[#21BFC4] hover:to-[#21BFC4] hover:text-white transition-all duration-300 border border-[#21BFC4]/20">
          <i class="fas fa-hands-helping mr-2"></i> Organización (ONG)
        </a>
        <a href="{{ route('register.empresa') }}"
           class="flex items-center justify-center px-4 py-3 bg-gradient-to-r from-[#36C974]/10 to-[#36C974]/5 text-[#36C974] rounded-xl font-medium hover:from-[#36C974] hover:to-[#36C974] hover:text-white transition-all duration-300 border border-[#36C974]/20">
          <i class="fas fa-building mr-2"></i> Empresa
        </a>
      </div>
    </div>

    <div class="bg-gradient-to-r from-[#F9F9F9]/50 to-white/30 px-8 py-4 text-center border-t border-gray-100">
      <p class="text-xs text-gray-500">© 2025 UNI2. Conectando comunidades, transformando vidas.</p>
    </div>
  </main>
@endsection

@push('scripts')
<script>
  // Mostrar/ocultar password
  document.getElementById('togglePassword').addEventListener('click', () => {
    const input = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    if (input.type === 'password') { input.type = 'text'; eyeIcon.className = 'fas fa-eye-slash'; }
    else { input.type = 'password'; eyeIcon.className = 'fas fa-eye'; }
  });

  // Login
  document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    const email     = document.getElementById('email').value.trim();
    const password  = document.getElementById('password').value;
    const resultDiv = document.getElementById('result');

    resultDiv.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Iniciando sesión...';
    resultDiv.className = 'mt-4 text-center text-sm font-medium text-[#3883D3]';

    try {
      // Backend espera { correo, password }
      const { ok, status, data } = await window.API.fetchJson('/api/auth/login', {
        method: 'POST',
        body: JSON.stringify({ correo: email, password })
      });

      if (ok && data && data.success) {
        localStorage.setItem('token',          data.token);
        localStorage.setItem('tipo_usuario',   data.user.tipo_usuario);
        localStorage.setItem('sqlUserId',      data.user.sqlUserId ?? '');
        localStorage.setItem('nombre_usuario', data.user.nombre_usuario);
        localStorage.setItem('id_usuario',     data.user.sqlUserId ?? '');

        resultDiv.innerHTML = '<i class="fas fa-check-circle mr-2"></i>¡Acceso exitoso! Redirigiendo...';
        resultDiv.className = 'mt-4 text-center text-sm font-medium text-[#36C974]';

        const ruta = (data.user.tipo_usuario === 'ONG')
          ? '{{ route('home.ong') }}'
          : '{{ route('home.publico') }}';

        setTimeout(() => { window.location.href = ruta; }, 600);
      } else {
        const msg = (data && (data.error || data.message)) ? (data.error || data.message) : `Error ${status}`;
        resultDiv.innerHTML = `<i class="fas fa-exclamation-triangle mr-2"></i>${msg}`;
        resultDiv.className = 'mt-4 text-center text-sm font-medium text-red-500';
      }
    } catch (err) {
      console.error('Error al iniciar sesión:', err);
      resultDiv.innerHTML = '<i class="fas fa-wifi mr-2"></i>Error de conexión con el servidor.';
      resultDiv.className = 'mt-4 text-center text-sm font-medium text-red-500';
    }
  });
</script>
@endpush
