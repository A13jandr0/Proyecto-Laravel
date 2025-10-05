<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>UNI2 • Iniciar sesión</title>

  <!-- Tailwind (desarrollo) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'brand-profundo': '#3883D3',
            'brand-cyan': '#21BFC4',
            'brand-verde': '#36C974',
            'brand-claro': '#F9F9F9'
          }
        }
      }
    }
  </script>

  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="font-sans min-h-screen flex items-center justify-center bg-gradient-to-br from-brand-profundo via-brand-cyan to-brand-verde p-4">

  <!-- Fondo decorativo -->
  <div class="fixed inset-0 overflow-hidden pointer-events-none">
    <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-white/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-white/5 rounded-full blur-3xl"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-white/30 rounded-full blur-3xl"></div>
  </div>

  <!-- Card -->
  <main class="relative w-full max-w-md mx-4 bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/20 overflow-hidden">
    <div class="bg-gradient-to-r from-brand-profundo to-brand-cyan p-8 text-center relative">
      <div class="absolute inset-0 bg-white/10"></div>
      <div class="inline-flex items-center justify-center w-28 h-28 bg-white rounded-2xl shadow-lg relative z-10">
        <img src="{{ asset('assets/img/UNI2.png') }}" alt="UNI2" class="h-20 w-auto object-contain" />
      </div>
      <h1 class="relative z-10 text-3xl font-bold text-white mb-2">Bienvenido</h1>
      <p class="relative z-10 text-white text-lg font-semibold">Inicia sesión en tu cuenta</p>
    </div>

    <div class="p-8">
      <form id="loginForm" class="space-y-6" novalidate>
        <!-- Email -->
        <div class="space-y-2">
          <label for="email" class="flex items-center text-sm font-medium text-gray-700">
            <i class="fas fa-envelope w-4 mr-2 text-brand-profundo"></i>
            Correo electrónico
          </label>
          <div class="relative">
            <input id="email" type="email" required placeholder="tu@ejemplo.com"
                   class="w-full px-4 py-3 bg-brand-claro/50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-profundo focus:border-transparent transition-all duration-200 hover:bg-white/80 pl-11" />
            <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
          </div>
        </div>

        <!-- Password -->
        <div class="space-y-2">
          <label for="password" class="flex items-center text-sm font-medium text-gray-700">
            <i class="fas fa-lock w-4 mr-2 text-brand-profundo"></i>
            Contraseña
          </label>
          <div class="relative">
            <input id="password" type="password" minlength="6" required placeholder="••••••••"
                   class="w-full px-4 py-3 bg-brand-claro/50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-profundo focus:border-transparent transition-all duration-200 hover:bg-white/80 pl-11 pr-12" />
            <i class="fas fa-key absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <button type="button" id="togglePassword"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-brand-profundo transition-colors">
              <i class="fas fa-eye" id="eyeIcon"></i>
            </button>
          </div>
        </div>

        <!-- Recordarme / Olvidé -->
        <div class="flex items-center justify-between">
          <label class="flex items-center text-sm select-none cursor-pointer group">
            <input type="checkbox" class="mr-2 h-4 w-4 text-brand-profundo focus:ring-brand-profundo border-gray-300 rounded" />
            <span class="text-gray-600 group-hover:text-brand-profundo transition-colors">Recuérdame</span>
          </label>
          <a href="#" class="text-sm font-medium text-brand-cyan hover:text-brand-profundo transition-colors flex items-center">
            <i class="fas fa-question-circle mr-1"></i>
            ¿Olvidaste tu contraseña?
          </a>
        </div>

        <!-- Enviar -->
        <button type="submit"
                class="w-full py-4 rounded-xl bg-gradient-to-r from-brand-profundo via-brand-cyan to-brand-verde text-white font-semibold shadow-lg hover:shadow-xl transform hover:scale-[1.02] focus:outline-none focus:ring-4 focus:ring-brand-profundo/30 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
          <i class="fas fa-sign-in-alt mr-2"></i>
          Iniciar Sesión
        </button>
      </form>

      <div id="result" class="mt-4 text-center text-sm font-medium"></div>

      <!-- Separador y opciones -->
      <div class="relative my-8">
        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div>
        <div class="relative flex justify-center"><span class="bg-white px-4 text-sm text-gray-500">¿No tienes una cuenta?</span></div>
      </div>

      <!-- Botones crear cuentas con rutas Laravel -->
      <div class="grid grid-cols-1 gap-3">
        @if (Route::has('register.user'))
          <a href="{{ route('register.user') }}"
             class="flex items-center justify-center px-4 py-3 bg-gradient-to-r from-brand-profundo/10 to-brand-profundo/5 text-brand-profundo rounded-xl font-medium hover:from-brand-profundo hover:to-brand-profundo hover:text-white transition-all duration-300 border border-brand-profundo/20">
            <i class="fas fa-user mr-2"></i> Usuario Individual
          </a>
        @endif

        @if (Route::has('register.ong'))
          <a href="{{ route('register.ong') }}"
             class="flex items-center justify-center px-4 py-3 bg-gradient-to-r from-brand-cyan/10 to-brand-cyan/5 text-brand-cyan rounded-xl font-medium hover:from-brand-cyan hover:to-brand-cyan hover:text-white transition-all duration-300 border border-brand-cyan/20">
            <i class="fas fa-hands-helping mr-2"></i> Organización (ONG)
          </a>
        @endif

        @if (Route::has('register.empresa'))
          <a href="{{ route('register.empresa') }}"
             class="flex items-center justify-center px-4 py-3 bg-gradient-to-r from-brand-verde/10 to-brand-verde/5 text-brand-verde rounded-xl font-medium hover:from-brand-verde hover:to-brand-verde hover:text-white transition-all duration-300 border border-brand-verde/20">
            <i class="fas fa-building mr-2"></i> Empresa
          </a>
        @endif
      </div>
    </div>

    <div class="bg-gradient-to-r from-brand-claro/50 to-white/30 px-8 py-4 text-center border-t border-gray-100">
      <p class="text-xs text-gray-500">© 2025 UNI2. Conectando comunidades, transformando vidas.</p>
    </div>
  </main>

  <!-- Solo estos 2 scripts -->
  <script>
    // Mostrar/ocultar password
    document.getElementById('togglePassword').addEventListener('click', () => {
      const input = document.getElementById('password');
      const eyeIcon = document.getElementById('eyeIcon');
      if (input.type === 'password') { input.type = 'text'; eyeIcon.className = 'fas fa-eye-slash'; }
      else { input.type = 'password'; eyeIcon.className = 'fas fa-eye'; }
    });

    // Rutas de Laravel para redirección post-login
    const HOME_PUBLICO = @json(route('home.publico'));
    const HOME_ONG     = @json(route('home.ong'));

    // Login
    document.getElementById('loginForm').addEventListener('submit', async (e) => {
      e.preventDefault();

      const email     = document.getElementById('email').value.trim();
      const password  = document.getElementById('password').value;
      const resultDiv = document.getElementById('result');

      resultDiv.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Iniciando sesión...';
      resultDiv.className = 'mt-4 text-center text-sm font-medium text-brand-profundo';

      try {
        // URL absoluta a la API
        const LOGIN_URL = new URL('/api/auth/login', window.location.origin).href;

        const response = await fetch(LOGIN_URL, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
          // El backend espera { correo, password }
          body: JSON.stringify({ correo: email, password })
        });

        const ct = response.headers.get('content-type') || '';
        if (!ct.includes('application/json')) {
          const text = await response.text();
          console.error('Respuesta NO JSON:\n', text.slice(0, 400));
          throw new Error('El servidor no devolvió JSON.');
        }

        const data = await response.json();

        if (response.ok && data.success) {
          // Guardar en localStorage
          localStorage.setItem('token',          data.token);
          localStorage.setItem('tipo_usuario',   data.user.tipo_usuario);
          localStorage.setItem('sqlUserId',      data.user.sqlUserId ?? '');
          localStorage.setItem('nombre_usuario', data.user.nombre_usuario);
          localStorage.setItem('id_usuario',     data.user.sqlUserId ?? '');

          resultDiv.innerHTML = '<i class="fas fa-check-circle mr-2"></i>¡Acceso exitoso! Redirigiendo...';
          resultDiv.className = 'mt-4 text-center text-sm font-medium text-brand-verde';

          // Preferir redirect del backend; si no viene, decidir por tipo_usuario
          const destino = data.redirect || ((data.user.tipo_usuario || '').toUpperCase() === 'ONG' ? HOME_ONG : HOME_PUBLICO);
          setTimeout(() => { window.location.href = destino; }, 700);
        } else {
          let msg = data.error || data.message || 'Credenciales inválidas';
          if (data.errors) {
            const k = Object.keys(data.errors)[0];
            msg = (data.errors[k] && data.errors[k][0]) || msg;
          }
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
</body>
</html>
