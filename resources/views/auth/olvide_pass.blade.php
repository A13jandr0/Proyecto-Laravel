@extends('layouts.auth')

@section('title','Recuperar Contraseña - UNI2')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-400 to-purple-500 p-6">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-8">
    <h1 class="text-2xl font-bold text-center mb-6">🔄 Recuperar Contraseña</h1>

    <div class="flex justify-center mb-6">
      <div class="flex gap-2">
        <div class="w-8 h-8 rounded-full flex items-center justify-center bg-indigo-500 text-white" id="dot1">1</div>
        <div class="w-8 h-8 rounded-full flex items-center justify-center bg-gray-200 text-gray-600" id="dot2">2</div>
        <div class="w-8 h-8 rounded-full flex items-center justify-center bg-gray-200 text-gray-600" id="dot3">3</div>
      </div>
    </div>

    <div id="message"></div>

    <!-- Paso 1 -->
    <div class="step" id="step1">
      <h3 class="font-semibold mb-3">Paso 1: Verificar tu email</h3>
      <form id="checkEmailForm" class="space-y-3">
        <div>
          <label class="text-sm text-gray-700">Email</label>
          <input type="email" id="email" required class="w-full border rounded-lg p-3">
        </div>
        <button class="btn w-full bg-gradient-to-r from-indigo-500 to-purple-500 text-white rounded-lg py-3">Verificar Email</button>
      </form>
    </div>

    <!-- Paso 2 -->
    <div class="step hidden" id="step2">
      <h3 class="font-semibold mb-3">Paso 2: Confirmar tu identidad</h3>
      <form id="verifyUserForm" class="space-y-3">
        <div>
          <label class="text-sm text-gray-700">Nombre de Usuario</label>
          <input type="text" id="nombre_usuario" required class="w-full border rounded-lg p-3">
          <small class="text-gray-500">Ingresa tu nombre de usuario exacto</small>
        </div>
        <button class="w-full bg-indigo-600 text-white rounded-lg py-3">Verificar Usuario</button>
        <button type="button" class="w-full bg-gray-600 text-white rounded-lg py-3" id="hintBtn">¿No recuerdas tu usuario?</button>
      </form>
    </div>

    <!-- Paso 3 -->
    <div class="step hidden" id="step3">
      <h3 class="font-semibold mb-3">Paso 3: Nueva contraseña</h3>
      <form id="resetPasswordForm" class="space-y-3">
        <div>
          <label class="text-sm text-gray-700">Nueva Contraseña</label>
          <input type="password" id="nuevaContrasena" required minlength="6" class="w-full border rounded-lg p-3">
        </div>
        <div>
          <label class="text-sm text-gray-700">Confirmar Contraseña</label>
          <input type="password" id="confirmarContrasena" required minlength="6" class="w-full border rounded-lg p-3">
        </div>
        <button class="w-full bg-indigo-600 text-white rounded-lg py-3">Cambiar Contraseña</button>
      </form>
    </div>

    <div class="text-center mt-6">
      <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">← Volver al Login</a>
    </div>
  </div>
</div>

@push('scripts')
<script>
  const API_BASE = window.API_BASE || window.location.origin;
  let userEmail = '', userName = '', userId = '';

  const s1 = document.getElementById('step1');
  const s2 = document.getElementById('step2');
  const s3 = document.getElementById('step3');

  function showMessage(message, type='info') {
    const map = { success:'bg-green-100 text-green-800', error:'bg-red-100 text-red-800', info:'bg-blue-100 text-blue-800' };
    document.getElementById('message').innerHTML = `<div class="p-3 rounded-lg mb-4 ${map[type]||map.info}">${message}</div>`;
  }

  function setStep(n) {
    [s1,s2,s3].forEach((el,i) => el.classList.toggle('hidden', i !== (n-1)));
    ['dot1','dot2','dot3'].forEach((id,i)=>{
      const el = document.getElementById(id);
      el.className = 'w-8 h-8 rounded-full flex items-center justify-center ' + (i === (n-1) ? 'bg-indigo-500 text-white' : (i < (n-1) ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-600'));
    });
  }

  document.getElementById('checkEmailForm').addEventListener('submit', async (e)=>{
    e.preventDefault();
    const email = document.getElementById('email').value;
    try {
      const r = await fetch(new URL('/api/auth/check-email', API_BASE), {
        method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ email })
      });
      const j = await r.json();
      if (j.success && j.exists) { userEmail = email; showMessage('✅ Email verificado', 'success'); setTimeout(()=>setStep(2), 600); }
      else showMessage('❌ Email no encontrado', 'error');
    } catch { showMessage('❌ Error de conexión', 'error'); }
  });

  document.getElementById('hintBtn').addEventListener('click', async ()=>{
    try {
      const r = await fetch(new URL('/api/auth/get-hint', API_BASE), {
        method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ email: userEmail })
      });
      const j = await r.json();
      if (j.success) showMessage('💡 ' + j.hint, 'info'); else showMessage('❌ No se pudo obtener la pista','error');
    } catch { showMessage('❌ Error de conexión', 'error'); }
  });

  document.getElementById('verifyUserForm').addEventListener('submit', async (e)=>{
    e.preventDefault();
    const nombre_usuario = document.getElementById('nombre_usuario').value;
    try {
      const r = await fetch(new URL('/api/auth/forgot-password', API_BASE), {
        method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ email: userEmail, nombre_usuario })
      });
      const j = await r.json();
      if (j.success) { userName = nombre_usuario; userId = j.userId; showMessage('✅ Usuario verificado', 'success'); setTimeout(()=>setStep(3), 600); }
      else showMessage('❌ ' + (j.error || 'Error'), 'error');
    } catch { showMessage('❌ Error de conexión', 'error'); }
  });

  document.getElementById('resetPasswordForm').addEventListener('submit', async (e)=>{
    e.preventDefault();
    const nuevaContrasena = document.getElementById('nuevaContrasena').value;
    const confirmarContrasena = document.getElementById('confirmarContrasena').value;
    if (nuevaContrasena !== confirmarContrasena) return showMessage('❌ Las contraseñas no coinciden', 'error');

    try {
      const r = await fetch(new URL('/api/auth/reset-password', API_BASE), {
        method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({
          userId, email: userEmail, nombre_usuario: userName,
          nuevaContrasena, confirmarContrasena
        })
      });
      const j = await r.json();
      if (j.success) { showMessage('🎉 Contraseña cambiada. Redirigiendo...', 'success'); setTimeout(()=>location.href = "{{ route('login') }}", 1200); }
      else showMessage('❌ ' + (j.error || 'Error'), 'error');
    } catch { showMessage('❌ Error de conexión', 'error'); }
  });

  // arranque
  setStep(1);
</script>
@endpush
@endsection
