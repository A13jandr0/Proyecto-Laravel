@extends('layouts.app')

@section('title', 'UNI2 • Ingreso Invitado')

@section('content')
<main class="font-sans min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-600 via-gray-800 to-gray-900 text-white p-6">
  <section class="w-full max-w-md mx-4 bg-white/90 backdrop-blur-lg rounded-2xl shadow-2xl text-blue-700">
    <div class="p-8">
      <div class="flex justify-center mb-6">
        <img src="{{ asset('assets/img/UNI2.png') }}" alt="UNI2 logo" class="h-20 w-auto drop-shadow-md" />
      </div>
      <h1 class="text-center text-2xl font-semibold mb-8">Ingreso Invitados</h1>

      <form id="loginInvitadoForm" class="space-y-5" novalidate>
        <div>
          <label for="email" class="block text-sm font-medium mb-1">Correo electrónico</label>
          <input id="email" type="email"
                 class="w-full rounded-lg border border-blue-200 focus:ring-2 focus:ring-green-400 px-3 py-2 placeholder:text-blue-700/40"
                 placeholder="tú@ejemplo.com" required />
        </div>

        <div>
          <label for="password" class="block text-sm font-medium mb-1">Contraseña</label>
          <div class="relative">
            <input id="password" type="password" minlength="6" placeholder="••••••••" required
                   class="w-full rounded-lg border border-blue-200 focus:ring-2 focus:ring-green-400 px-3 py-2 pr-10" />
            <button type="button" id="togglePassword" class="absolute right-3 top-2.5 text-gray-700">👁️</button>
          </div>
        </div>

        <button type="submit"
                class="w-full py-2.5 rounded-lg bg-green-500 hover:bg-green-600 transition-colors font-semibold text-white shadow-lg">
          Acceder como Invitado
        </button>
      </form>

      <div id="result" class="mt-4 text-center text-sm text-red-600"></div>

      <p class="text-center text-sm mt-6 text-blue-700/70">
        ¿Eres ONG o Empresa?
        <a href="{{ route('login') }}" class="font-medium underline">Ingresa aquí</a>
      </p>
    </div>
  </section>
</main>
@endsection

@push('scripts')
<script>
document.getElementById('togglePassword').addEventListener('click', () => {
  const i = document.getElementById('password');
  i.type = i.type === 'password' ? 'text' : 'password';
});

document.getElementById('loginInvitadoForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const result = document.getElementById('result');

  result.textContent = 'Accediendo…';
  result.className = 'mt-4 text-center text-sm text-blue-600';

  try {
    // Aquí puedes usar un endpoint específico para invitados si lo tienes.
    const { ok, data } = await window.API.fetchJson('/api/auth/login', {
      method: 'POST',
      body: JSON.stringify({
        correo: document.getElementById('email').value.trim(),
        password: document.getElementById('password').value
      })
    });

    if (ok && data?.token) {
      localStorage.setItem('token', data.token);
      result.textContent = '¡Bienvenido!';
      result.className = 'mt-4 text-center text-sm text-green-600';
      // Redirige a donde corresponda
      setTimeout(() => window.location.href = '/', 600);
    } else {
      result.textContent = (data?.error || data?.message) ?? 'No fue posible ingresar';
      result.className = 'mt-4 text-center text-sm text-red-600';
    }
  } catch (e2) {
    console.error(e2);
    result.textContent = 'Error de conexión con el servidor.';
    result.className = 'mt-4 text-center text-sm text-red-600';
  }
});
</script>
@endpush
