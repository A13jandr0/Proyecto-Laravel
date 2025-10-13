{{-- resources/views/profile/perfil.blade.php --}}
@extends('layouts.dashboard')

@section('title','UNI2 • Perfil')
@section('page_title','Actualizar Perfil')
@section('page_subtitle','Personaliza tu información y preferencias')

@section('content')
  <div id="status" class="mb-6 p-4 rounded-lg text-center font-medium transition-all duration-300 opacity-0"></div>

  <form id="profileForm" enctype="multipart/form-data" class="card p-8 space-y-6 max-w-4xl mx-auto">
    
    {{-- Foto de Perfil y Banner --}}
    <div class="space-y-6">
      <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
        <i class="fa-regular fa-image text-blue-500"></i> Imágenes de Perfil
      </h3>
      
      {{-- Banner --}}
      <div class="space-y-3">
        <label class="block text-sm font-medium text-gray-700">Banner de perfil</label>
        <div class="relative w-full h-40 rounded-lg overflow-hidden bg-gray-100 border-2 border-dashed border-gray-300">
          <img id="bannerPreviewImg" src="" alt="Banner" class="w-full h-full object-cover" style="display:none">
          <div id="bannerPlaceholder" class="w-full h-full flex items-center justify-center">
            <div class="text-center">
              <i class="fa-solid fa-panorama text-4xl text-gray-400"></i>
              <p class="text-sm text-gray-500 mt-2">Sin banner</p>
            </div>
          </div>
        </div>
        <div class="flex gap-2">
          <label for="bannerInput" class="cursor-pointer inline-flex items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 text-sm">
            <i class="fa-solid fa-cloud-arrow-up mr-2"></i> Cambiar banner
          </label>
          <button type="button" id="removeBanner" class="inline-flex items-center px-4 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 text-sm">
            <i class="fa-solid fa-trash mr-2"></i> Quitar banner
          </button>
          <input type="file" id="bannerInput" name="banner" accept="image/*" class="hidden" />
        </div>
        <p class="text-xs text-gray-500">PNG, JPG hasta 5MB (recomendado: 1200x300px)</p>
      </div>

      {{-- Avatar --}}
      <div class="space-y-3">
        <label class="block text-sm font-medium text-gray-700">Foto de perfil</label>
        <div class="flex items-center gap-6">
          <div class="relative">
            <img id="avatarPreviewImg" src="" alt="Avatar" class="w-24 h-24 rounded-full object-cover border-4 border-gray-200 shadow-lg" style="display:none">
            <div id="avatarPlaceholder" class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center">
              <i class="fa-solid fa-user text-3xl text-gray-400"></i>
            </div>
          </div>
          <div>
            <div class="flex gap-2">
              <label for="avatarInput" class="cursor-pointer inline-flex items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 text-sm">
                <i class="fa-solid fa-cloud-arrow-up mr-2"></i> Cambiar foto
              </label>
              <button type="button" id="removeAvatar" class="inline-flex items-center px-4 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 text-sm">
                <i class="fa-solid fa-trash mr-2"></i> Quitar foto
              </button>
            </div>
            <input type="file" id="avatarInput" name="avatar" accept="image/*" class="hidden" />
            <p class="text-xs text-gray-500 mt-2">PNG, JPG hasta 5MB</p>
          </div>
        </div>
      </div>
    </div>

    <hr class="border-gray-200">

    {{-- Información Básica --}}
    <div class="space-y-4">
      <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
        <i class="fa-regular fa-circle-user text-blue-500"></i> Información Básica
      </h3>
      <div class="grid gap-4 md:grid-cols-2">
        <div>
          <label for="nombreInput" class="block text-sm font-medium text-gray-700 mb-1">
            Nombre de usuario <span class="text-red-500">*</span>
          </label>
          <input type="text" id="nombreInput" name="nombre_usuario" required
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
        <div>
          <label for="correoInput" class="block text-sm font-medium text-gray-700 mb-1">
            Correo electrónico <span class="text-red-500">*</span>
          </label>
          <input type="email" id="correoInput" name="correo_electronico" required
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
      </div>

      <div class="grid gap-4 md:grid-cols-2">
        <div>
          <label for="tipoUsuarioInput" class="block text-sm font-medium text-gray-700 mb-1">Tipo de usuario</label>
          <input type="text" id="tipoUsuarioInput" name="tipo_usuario" readonly
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed">
          <p class="text-xs text-gray-500 mt-1">Este campo no se puede modificar</p>
        </div>
        <div>
          <label for="activoInput" class="block text-sm font-medium text-gray-700 mb-1">Estado de la cuenta</label>
          <div class="flex items-center h-full">
            <label class="inline-flex items-center cursor-pointer">
              <input type="checkbox" id="activoInput" name="activo" value="1" class="sr-only peer">
              <div class="relative w-11 h-6 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
              <span class="ms-3 text-sm font-medium text-gray-700" id="activoLabel">Inactivo</span>
            </label>
          </div>
        </div>
      </div>

      <div>
        <label for="ultimoAccesoInput" class="block text-sm font-medium text-gray-700 mb-1">Último acceso</label>
        <input type="text" id="ultimoAccesoInput" readonly
               class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 cursor-not-allowed text-gray-600">
      </div>
    </div>

    <hr class="border-gray-200">

    {{-- Cambiar Contraseña --}}
    <div class="space-y-4">
      <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
        <i class="fa-solid fa-key text-blue-500"></i> Cambiar Contraseña
      </h3>
      <p class="text-sm text-gray-600">Deja estos campos vacíos si no deseas cambiar tu contraseña</p>
      
      <div class="grid gap-4 md:grid-cols-2">
        <div>
          <label for="passwordInput" class="block text-sm font-medium text-gray-700 mb-1">Nueva contraseña</label>
          <input type="password" id="passwordInput" name="contrasena" minlength="6"
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
          <p class="text-xs text-gray-500 mt-1">Mínimo 6 caracteres</p>
        </div>
        <div>
          <label for="passwordConfirmInput" class="block text-sm font-medium text-gray-700 mb-1">Confirmar contraseña</label>
          <input type="password" id="passwordConfirmInput" name="contrasena_confirmation"
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
      </div>
    </div>

    <hr class="border-gray-200">

    {{-- Preferencias --}}
    <div class="space-y-4">
      <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
        <i class="fa-solid fa-sliders text-blue-500"></i> Preferencias
      </h3>
      
      <div class="grid gap-4 md:grid-cols-2">
        <div>
          <label for="idiomaInput" class="block text-sm font-medium text-gray-700 mb-1">Idioma</label>
          <select id="idiomaInput" name="preferencias[idioma]"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            <option value="es">Español</option>
            <option value="en">English</option>
            <option value="pt">Português</option>
          </select>
        </div>
        <div>
          <label for="temaInput" class="block text-sm font-medium text-gray-700 mb-1">Tema</label>
          <select id="temaInput" name="preferencias[tema]"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            <option value="light">Claro</option>
            <option value="dark">Oscuro</option>
            <option value="auto">Automático</option>
          </select>
        </div>
      </div>

      <div>
        <label class="flex items-center cursor-pointer">
          <input type="checkbox" id="notificacionesInput" name="preferencias[notificaciones]" value="1" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
          <span class="ms-2 text-sm font-medium text-gray-700">Recibir notificaciones por correo</span>
        </label>
      </div>
    </div>

    <div class="pt-4">
      <button type="submit"
              class="w-full py-3 px-6 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-medium rounded-lg shadow-lg hover:from-blue-600 hover:to-blue-700 transition-all">
        <span class="flex items-center justify-center">
          <i class="fa-solid fa-check mr-2"></i> Guardar todos los cambios
        </span>
      </button>
    </div>
  </form>
@endsection

@push('body')
<script>
(function(){
  const status = document.getElementById('status');
  
  function showStatus(message, type='info'){
    status.style.opacity='1'; 
    status.textContent=message;
    status.className='mb-6 p-4 rounded-lg text-center font-medium transition-all duration-300';
    status.className += (type==='error') ? ' bg-red-100 text-red-700 border border-red-200'
                     : (type==='success') ? ' bg-green-100 text-green-700 border border-green-200'
                     : (type==='loading') ? ' bg-blue-100 text-blue-700 border border-blue-200'
                     : ' bg-gray-100 text-gray-700 border border-gray-200';
    if(type!=='loading'){ 
      setTimeout(()=>{ status.style.opacity='0'; }, 4000); 
    }
  }

  const token = localStorage.getItem('token');
  if(!token){ 
    showStatus('No autenticado. Inicia sesión.', 'error'); 
    setTimeout(() => window.location.href = '/login', 2000);
    return; 
  }

  // Cargar perfil completo
  (async () => {
    try {
      const base = (window.API_BASE_URL || '').replace(/\/+$/,'');
      const url  = base ? `${base}/api/users/profile` : '/api/users/profile';
      const res  = await fetch(url, { 
        headers:{ 
          Authorization:`Bearer ${token}`, 
          Accept:'application/json' 
        }
      });
      
      const ct = res.headers.get('content-type')||'';
      if(!ct.includes('application/json')){
        const text = await res.text();
        console.error('Respuesta NO JSON:', text.slice(0,400));
        throw new Error('El servidor no devolvió JSON (revise 302/500).');
      }
      
      const json = await res.json();
      if(!res.ok || !json.success) throw new Error(json.error||'Error al cargar perfil');

      const user = json.user;
      
      // Información básica
      document.getElementById('nombreInput').value = user.nombre_usuario || '';
      document.getElementById('correoInput').value = user.correo_electronico || '';
      document.getElementById('tipoUsuarioInput').value = user.tipo_usuario || '';
      
      // Estado activo
      const activoCheckbox = document.getElementById('activoInput');
      const activoLabel = document.getElementById('activoLabel');
      if(user.activo || user.activo === 1 || user.activo === '1'){
        activoCheckbox.checked = true;
        activoLabel.textContent = 'Activo';
      } else {
        activoCheckbox.checked = false;
        activoLabel.textContent = 'Inactivo';
      }
      
      // Último acceso
      if(user.ultimo_acceso){
        const fecha = new Date(user.ultimo_acceso);
        document.getElementById('ultimoAccesoInput').value = fecha.toLocaleString('es-ES');
      }

      // Avatar
      if(user.avatar){
        const img = document.getElementById('avatarPreviewImg');
        const placeholder = document.getElementById('avatarPlaceholder');
        img.src = user.avatar; 
        img.style.display='block'; 
        placeholder.style.display='none';
      }

      // Banner
      if(user.banner){
        const bannerImg = document.getElementById('bannerPreviewImg');
        const bannerPlaceholder = document.getElementById('bannerPlaceholder');
        bannerImg.src = user.banner;
        bannerImg.style.display='block';
        bannerPlaceholder.style.display='none';
      }

      // Preferencias
      if(user.preferencias){
        try {
          const prefs = typeof user.preferencias === 'string' 
            ? JSON.parse(user.preferencias) 
            : user.preferencias;
          
          if(prefs.idioma) document.getElementById('idiomaInput').value = prefs.idioma;
          if(prefs.tema) document.getElementById('temaInput').value = prefs.tema;
          if(prefs.notificaciones) document.getElementById('notificacionesInput').checked = true;
        } catch(e) {
          console.warn('Error parseando preferencias:', e);
        }
      }

      showStatus('Perfil cargado correctamente', 'success');
      
    } catch(e){
      showStatus('Error al cargar: '+e.message, 'error');
    }
  })();

  // Toggle estado activo label
  document.getElementById('activoInput').addEventListener('change', function(){
    const label = document.getElementById('activoLabel');
    label.textContent = this.checked ? 'Activo' : 'Inactivo';
  });

  // Preview avatar
  document.getElementById('avatarInput').addEventListener('change', e=>{
    const file = e.target.files[0];
    const img  = document.getElementById('avatarPreviewImg');
    const ph   = document.getElementById('avatarPlaceholder');
    if(!file){ 
      img.style.display='none'; 
      ph.style.display='flex'; 
      img.src=''; 
      return; 
    }
    const fr = new FileReader();
    fr.onload = ev => { 
      img.src=ev.target.result; 
      img.style.display='block'; 
      ph.style.display='none'; 
    };
    fr.readAsDataURL(file);
  });

  // Preview banner
  document.getElementById('bannerInput').addEventListener('change', e=>{
    const file = e.target.files[0];
    const img  = document.getElementById('bannerPreviewImg');
    const ph   = document.getElementById('bannerPlaceholder');
    if(!file){ 
      img.style.display='none'; 
      ph.style.display='flex'; 
      img.src=''; 
      return; 
    }
    const fr = new FileReader();
    fr.onload = ev => { 
      img.src=ev.target.result; 
      img.style.display='block'; 
      ph.style.display='none'; 
    };
    fr.readAsDataURL(file);
  });

  // Remover avatar
  document.getElementById('removeAvatar').addEventListener('click', ()=>{
    document.getElementById('avatarInput').value = '';
    document.getElementById('avatarPreviewImg').style.display = 'none';
    document.getElementById('avatarPreviewImg').src = '';
    document.getElementById('avatarPlaceholder').style.display = 'flex';
  });

  // Remover banner
  document.getElementById('removeBanner').addEventListener('click', ()=>{
    document.getElementById('bannerInput').value = '';
    document.getElementById('bannerPreviewImg').style.display = 'none';
    document.getElementById('bannerPreviewImg').src = '';
    document.getElementById('bannerPlaceholder').style.display = 'flex';
  });

  // Validar contraseñas
  function validatePasswords(){
    const pass = document.getElementById('passwordInput').value;
    const conf = document.getElementById('passwordConfirmInput').value;
    
    if(pass && pass !== conf){
      showStatus('Las contraseñas no coinciden', 'error');
      return false;
    }
    if(pass && pass.length < 6){
      showStatus('La contraseña debe tener al menos 6 caracteres', 'error');
      return false;
    }
    return true;
  }

  // Guardar perfil completo
  document.getElementById('profileForm').addEventListener('submit', async ev=>{
    ev.preventDefault();
    
    if(!validatePasswords()) return;
    
    showStatus('Guardando cambios...','loading');
    
    const fd = new FormData(ev.target);
    
    // Si no hay nueva contraseña, eliminar del FormData
    if(!fd.get('contrasena')){
      fd.delete('contrasena');
      fd.delete('contrasena_confirmation');
    }
    
    try{
      const base = (window.API_BASE_URL || '').replace(/\/+$/,'');
      const url  = base ? `${base}/api/users/profile` : '/api/users/profile';
      
      // Laravel acepta POST con FormData simulando PUT
      fd.append('_method', 'PUT');
      
      const res = await fetch(url, { 
        method:'POST',
        headers:{ 
          Authorization:`Bearer ${token}`
        }, 
        body:fd 
      });
      
      const ct = res.headers.get('content-type')||'';
      if(!ct.includes('application/json')){
        const t = await res.text(); 
        console.error('NO JSON:', t.slice(0,400));
        throw new Error('El servidor no devolvió JSON.');
      }
      
      const out = await res.json();
      if(!res.ok || !out.success) throw new Error(out.error||'Error guardando');
      
      showStatus('¡Perfil actualizado exitosamente! ✓','success');
      
      // Actualizar localStorage
      if(out.user?.nombre_usuario) {
        localStorage.setItem('nombre_usuario', out.user.nombre_usuario);
      }
      
      // Recargar datos después de 2 segundos
      setTimeout(() => location.reload(), 2000);
      
    }catch(err){ 
      showStatus('Error: '+err.message,'error'); 
    }
  });
})();
</script>
@endpush