{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>UNI2 • Iniciar sesión</title>

  {{-- 1) Base absoluta para las APIs --}}
  <meta name="api-base" content="{{ url('') }}">

  {{-- 2) Tailwind (CDN solo dev) --}}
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
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

  {{-- 3) Cargar config.js DESDE /public con defer --}}
  <script src="{{ asset('assets/js/config.js') }}" defer></script>

  {{-- 4) Fallback inline: si config.js fallara, definimos window.API aquí --}}
  <script>
    (function () {
      var already = (window.API && window.API.AUTH && window.API.AUTH.LOGIN);
      if (already) return; // config.js cargó OK

      var base = (document.querySelector('meta[name="api-base"]')?.content || window.location.origin).replace(/\/+$/,'');
      window.API_BASE_URL = base;
      window.API = {
        AUTH: {
          LOGIN:  base + '/api/auth/login',
          LOGOUT: base + '/api/auth/logout',
        },
        USERS: {
          PROFILE: base + '/api/users/profile',
        },
      };
      console.warn('[UNI2] Usando Fallback inline de API (config.js no cargó).');
    })();
  </script>

  <style>
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-15px); }
    }
    @keyframes float-delayed {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-20px) rotate(5deg); }
    }
    @keyframes pulse-slow {
      0%, 100% { opacity: 0.3; transform: scale(1); }
      50% { opacity: 0.6; transform: scale(1.05); }
    }
    .animate-float {
      animation: float 4s ease-in-out infinite;
    }
    .animate-float-delayed {
      animation: float-delayed 5s ease-in-out infinite;
    }
    .animate-pulse-slow {
      animation: pulse-slow 3s ease-in-out infinite;
    }
  </style>
</head>

<body class="font-sans min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 via-cyan-50 to-green-50 p-4 relative overflow-hidden">

  <!-- Decoraciones de fondo -->
  <div class="fixed inset-0 overflow-hidden pointer-events-none">
    <!-- Círculos grandes de fondo -->
    <div class="absolute -top-40 -right-40 w-[500px] h-[500px] bg-gradient-to-br from-brand-profundo/20 to-brand-cyan/10 rounded-full blur-3xl animate-pulse-slow"></div>
    <div class="absolute -bottom-40 -left-40 w-[600px] h-[600px] bg-gradient-to-tr from-brand-cyan/15 to-brand-verde/10 rounded-full blur-3xl animate-pulse-slow" style="animation-delay: 1.5s;"></div>
    
    <!-- Círculos decorativos pequeños -->
    <div class="absolute top-20 left-20 w-16 h-16 border-4 border-brand-profundo/30 rounded-full"></div>
    <div class="absolute top-40 right-32 w-12 h-12 border-4 border-brand-cyan/30 rounded-full"></div>
    <div class="absolute bottom-32 left-1/4 w-20 h-20 border-4 border-brand-verde/25 rounded-full"></div>
    <div class="absolute top-1/2 right-20 w-8 h-8 bg-brand-profundo/20 rounded-full"></div>
    <div class="absolute bottom-1/4 right-1/3 w-10 h-10 bg-brand-cyan/20 rounded-full"></div>
  </div>

  <!-- Contenedor principal con dos columnas -->
  <div class="relative w-full max-w-6xl mx-auto flex flex-col lg:flex-row items-center justify-center gap-12">
    
    <!-- Columna izquierda: Formulario -->
    <div class="w-full max-w-md">
      <div class="bg-white/95 backdrop-blur-lg rounded-[40px] shadow-[0_20px_80px_rgba(56,131,211,0.15)] p-10 border border-white">
        
        <!-- Header -->
        <div class="text-center mb-8">
          <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-brand-profundo to-brand-cyan rounded-2xl shadow-lg mb-4">
            <img src="{{ asset('assets/img/UNI2.png') }}" alt="UNI2" class="h-12 w-auto object-contain" />
          </div>
          <h1 class="text-3xl font-bold text-gray-800 mb-2">Login</h1>
        </div>

        <!-- Formulario -->
        <form id="loginForm" class="space-y-5" novalidate>
          <div>
            <input id="email" type="email" required placeholder="Email or Username"
                   class="w-full px-5 py-4 bg-blue-50/80 border-0 rounded-2xl focus:outline-none focus:ring-2 focus:ring-brand-profundo text-gray-800 placeholder:text-gray-400 font-medium transition-all" />
          </div>

          <div class="relative">
            <input id="password" type="password" minlength="6" required placeholder="Password"
                   class="w-full px-5 py-4 bg-blue-50/80 border-0 rounded-2xl focus:outline-none focus:ring-2 focus:ring-brand-profundo pr-12 text-gray-800 placeholder:text-gray-400 font-medium transition-all" />
            <button type="button" id="togglePassword"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-brand-profundo transition-colors">
              <i class="fas fa-eye" id="eyeIcon"></i>
            </button>
          </div>

          <button type="submit"
                  class="w-full py-4 rounded-2xl bg-gradient-to-r from-brand-profundo to-brand-cyan text-white font-bold shadow-lg hover:shadow-xl hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-brand-cyan transition-all text-lg">
            LOGIN
          </button>
        </form>

        <div id="result" class="mt-4 text-center text-sm font-medium"></div>

        <!-- Divider -->
        <div class="relative my-6">
          <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-gray-200"></div>
          </div>
          <div class="relative flex justify-center">
            <span class="bg-white px-4 text-sm text-gray-500 font-medium">Or login with</span>
          </div>
        </div>

        <!-- Botones de registro -->
        <div class="space-y-3">
          <a href="{{ route('register.user') }}" 
             class="flex items-center justify-center w-full py-3.5 bg-blue-50/80 hover:bg-brand-profundo/10 text-gray-700 hover:text-brand-profundo rounded-2xl font-semibold border border-gray-200 hover:border-brand-profundo transition-all">
            <i class="fas fa-user mr-2"></i> Usuario Individual
          </a>
          <a href="{{ route('register.ong') }}" 
             class="flex items-center justify-center w-full py-3.5 bg-blue-50/80 hover:bg-brand-cyan/10 text-gray-700 hover:text-brand-cyan rounded-2xl font-semibold border border-gray-200 hover:border-brand-cyan transition-all">
            <i class="fas fa-hands-helping mr-2"></i> Organización (ONG)
          </a>
          <a href="{{ route('register.empresa') }}" 
             class="flex items-center justify-center w-full py-3.5 bg-blue-50/80 hover:bg-brand-verde/10 text-gray-700 hover:text-brand-verde rounded-2xl font-semibold border border-gray-200 hover:border-brand-verde transition-all">
            <i class="fas fa-building mr-2"></i> Empresa
          </a>
        </div>

        <!-- Footer del card -->
        <div class="mt-6 text-center">
          <p class="text-sm text-gray-600">
            Not a member? <a href="#" class="text-brand-cyan font-semibold hover:text-brand-profundo transition-colors">Sign up</a>
          </p>
        </div>
      </div>
    </div>

    <!-- Columna derecha: Ilustración -->
    <div class="hidden lg:flex relative w-full max-w-xl h-[600px] items-center justify-center">
      <!-- Círculo grande azul de fondo -->
      <div class="absolute inset-0 flex items-center justify-center">
        <div class="relative w-[500px] h-[500px]">
          <!-- Círculo principal -->
          <div class="absolute inset-0 bg-gradient-to-br from-brand-profundo via-blue-500 to-brand-cyan rounded-full shadow-2xl"></div>
          <!-- Círculo decorativo interno -->
          <div class="absolute inset-8 bg-gradient-to-br from-blue-400/30 to-transparent rounded-full"></div>
          <!-- Círculos pequeños decorativos -->
          <div class="absolute top-10 left-10 w-12 h-12 bg-white/20 rounded-full"></div>
          <div class="absolute top-20 right-16 w-16 h-16 bg-white/15 rounded-full"></div>
          <div class="absolute bottom-16 left-20 w-20 h-20 bg-white/10 rounded-full"></div>
          <div class="absolute bottom-32 right-12 w-10 h-10 bg-white/20 rounded-full"></div>
          <div class="absolute top-1/2 left-0 w-8 h-8 border-4 border-white/30 rounded-full"></div>
          <div class="absolute top-1/3 right-0 w-12 h-12 border-4 border-white/25 rounded-full"></div>
        </div>
      </div>

      <!-- Ilustración de flores (usando Font Awesome como decoración) -->
      <div class="relative z-10 flex items-center justify-center">
        <div class="relative w-64 h-64">
          <!-- Flores decorativas con iconos -->
          <div class="absolute top-0 left-1/2 -translate-x-1/2 text-6xl text-pink-300 animate-float">
            <i class="fas fa-spa"></i>
          </div>
          <div class="absolute top-12 left-8 text-5xl text-orange-300 animate-float-delayed" style="animation-delay: 0.5s;">
            <i class="fas fa-leaf"></i>
          </div>
          <div class="absolute top-12 right-8 text-4xl text-yellow-300 animate-float" style="animation-delay: 0.8s;">
            <i class="fas fa-seedling"></i>
          </div>
          <div class="absolute bottom-12 left-12 text-5xl text-pink-400 animate-float-delayed" style="animation-delay: 1.2s;">
            <i class="fas fa-flower"></i>
          </div>
          <div class="absolute bottom-8 right-16 text-4xl text-rose-300 animate-float" style="animation-delay: 1.5s;">
            <i class="fas fa-spa"></i>
          </div>
          <div class="absolute bottom-0 left-1/2 -translate-x-1/2 text-6xl text-green-300 animate-float-delayed" style="animation-delay: 0.3s;">
            <i class="fas fa-leaf"></i>
          </div>
          
          <!-- Elementos adicionales -->
          <div class="absolute top-1/2 left-0 text-3xl text-cyan-300 animate-float">
            <i class="fas fa-circle"></i>
          </div>
          <div class="absolute top-1/2 right-0 text-3xl text-green-300 animate-float-delayed">
            <i class="fas fa-circle"></i>
          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- Footer -->
  <div class="fixed bottom-4 left-0 right-0 text-center">
    <p class="text-sm text-gray-600 font-medium">© 2025 UNI2. Conectando comunidades, transformando vidas.</p>
  </div>

  {{-- Script principal de login --}}
  <script>
    // Toggle password
    document.getElementById('togglePassword').addEventListener('click', () => {
      const input = document.getElementById('password');
      const eyeIcon = document.getElementById('eyeIcon');
      if (input.type === 'password') { input.type = 'text'; eyeIcon.className = 'fas fa-eye-slash'; }
      else { input.type = 'password'; eyeIcon.className = 'fas fa-eye'; }
    });

    // Submit login
    document.getElementById('loginForm').addEventListener('submit', async (e) => {
      e.preventDefault();

      const email     = document.getElementById('email').value.trim();
      const password  = document.getElementById('password').value;
      const resultDiv = document.getElementById('result');

      resultDiv.innerHTML  = '<i class="fas fa-spinner fa-spin mr-2"></i>Iniciando sesión...';
      resultDiv.className  = 'mt-4 text-center text-sm font-medium text-brand-profundo';

      try {
        if (!window.API || !window.API.AUTH || !window.API.AUTH.LOGIN) {
          throw new Error('window.API no está definido. Revisa public/assets/js/config.js');
        }

        const response = await fetch(window.API.AUTH.LOGIN, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
          body: JSON.stringify({ correo: email, password })
        });

        const ct = response.headers.get('content-type') || '';
        if (!ct.includes('application/json')) {
          const text = await response.text();
          console.error('Respuesta NO JSON:\n', text.slice(0, 500));
          throw new Error('El servidor no devolvió JSON (¿ruta /api/auth/login correcta?).');
        }

        const data = await response.json();

        if (response.ok && data.success) {
          localStorage.setItem('token',          data.token);
          localStorage.setItem('tipo_usuario',   data.user.tipo_usuario);
          localStorage.setItem('sqlUserId',      data.user.sqlUserId ?? '');
          localStorage.setItem('nombre_usuario', data.user.nombre_usuario);
          localStorage.setItem('id_usuario',     data.user.sqlUserId ?? '');

          resultDiv.innerHTML = '<i class="fas fa-check-circle mr-2"></i>¡Acceso exitoso! Redirigiendo...';
          resultDiv.className = 'mt-4 text-center text-sm font-medium text-brand-verde';

          const ruta = (String(data.user.tipo_usuario).toUpperCase() === 'ONG')
            ? @json(route('home.ong'))
            : @json(route('home.publico'));

          setTimeout(() => { window.location.href = ruta; }, 600);
        } else {
          resultDiv.innerHTML = `<i class="fas fa-exclamation-triangle mr-2"></i>${data.error || 'Credenciales inválidas'}`;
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