(function() {
  'use strict';

  const token = localStorage.getItem('token');
  if (!token) {
    alert('Debes iniciar sesión para crear eventos');
    window.location.href = '/';
    return;
  }

  // ========== MAPA ==========
  const map = L.map('map').setView([-16.5, -68.15], 12);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
  }).addTo(map);

  let marker;
  let selectedLat, selectedLng;

  map.on('click', async (e)=>{
    selectedLat = e.latlng.lat;
    selectedLng = e.latlng.lng;

    if (marker) marker.setLatLng(e.latlng);
    else marker = L.marker(e.latlng).addTo(map);

    document.getElementById('lat').value = selectedLat;
    document.getElementById('lng').value = selectedLng;

    try{
      const resp = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${selectedLat}&lon=${selectedLng}&addressdetails=1`);
      const data = await resp.json();
      const direccion = data.display_name || 'Ubicación seleccionada';
      document.getElementById('locacion').value = direccion;
      const ciudad = data.address?.city || data.address?.town || data.address?.state || '';
      document.getElementById('ciudadInfo').textContent = ciudad ? `📍 ${ciudad}` : '';
    }catch(err){
      console.error('Geocoding error', err);
      document.getElementById('locacion').value = `Lat: ${selectedLat.toFixed(6)}, Lng: ${selectedLng.toFixed(6)}`;
    }
  });

  // ========== PREVIEW DE IMÁGENES CON BOTÓN ELIMINAR ==========
  const imageInput = document.getElementById('imagenesPromocionales');
  const previewContainer = document.getElementById('previewContainer');
  let selectedFiles = [];

  imageInput.addEventListener('change', (e)=>{
    const files = Array.from(e.target.files);
    
    // Agregar nuevos archivos a los existentes
    selectedFiles = [...selectedFiles, ...files];
    
    renderPreviews();
    updateFileInput();
  });

  function renderPreviews() {
    previewContainer.innerHTML = '';

    selectedFiles.forEach((file, idx)=>{
      const reader = new FileReader();
      reader.onload = (ev)=>{
        const div = document.createElement('div');
        div.className = 'image-preview-item';
        div.innerHTML = `
          <img src="${ev.target.result}" alt="Preview ${idx + 1}">
          <button type="button" class="btn-remove" data-index="${idx}" title="Eliminar imagen">
            <i class="fas fa-times"></i>
          </button>
        `;
        
        // Event listener para eliminar
        div.querySelector('.btn-remove').addEventListener('click', ()=>{
          removeImage(idx);
        });
        
        previewContainer.appendChild(div);
      };
      reader.readAsDataURL(file);
    });
  }

  function removeImage(index) {
    selectedFiles.splice(index, 1);
    renderPreviews();
    updateFileInput();
  }

  function updateFileInput(){
    const dt = new DataTransfer();
    selectedFiles.forEach(f => dt.items.add(f));
    imageInput.files = dt.files;
    
    // Actualizar label
    const label = document.querySelector('label[for="imagenesPromocionales"]');
    if (selectedFiles.length > 0) {
      label.textContent = `${selectedFiles.length} imagen(es) seleccionada(s)`;
    } else {
      label.textContent = 'Selecciona o arrastra imágenes';
    }
  }

  // ========== ENVÍO DEL FORMULARIO ==========
  const form = document.getElementById('createEventJsonForm');
  const resultDiv = document.getElementById('result');

  form.addEventListener('submit', async (e)=>{
    e.preventDefault();

    if (!selectedLat || !selectedLng) {
      showMessage('Por favor, selecciona una ubicación en el mapa', 'error');
      return;
    }

    showMessage('Creando evento...', 'loading');

    const fd = new FormData();
    fd.append('titulo', document.getElementById('titulo').value);
    fd.append('descripcion', document.getElementById('descripcion').value || '');
    fd.append('fecha_inicio', document.getElementById('fechaInicio').value);
    fd.append('fecha_final', document.getElementById('fechaFinal').value || '');
    fd.append('tipo_evento', document.getElementById('tipoEvento').value);
    fd.append('capacidad_max', document.getElementById('capacidadMaxima').value || '');
    fd.append('estado', document.getElementById('estado').value);
    fd.append('limite_inscripcion', document.getElementById('fechaLimiteInscripcion').value || '');
    fd.append('inscripcion_abierta', document.getElementById('inscripcionAbierta').checked ? '1' : '0');
    fd.append('lat', selectedLat);
    fd.append('lng', selectedLng);
    fd.append('locacion', document.getElementById('locacion').value);

    selectedFiles.forEach(file => fd.append('imagenesPromocionales[]', file));

    try{
      const base = (window.API_BASE_URL || '').replace(/\/+$/, '');
      const url = base ? `${base}/api/eventos` : '/api/eventos';

      const resp = await fetch(url, {
        method: 'POST',
        headers: {
          'Authorization': `Bearer ${token}`,
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: fd
      });

      let result;
      const ct = resp.headers.get('content-type') || '';
      if (ct.includes('application/json')) {
        result = await resp.json();
      } else {
        const text = await resp.text();
        console.error('Respuesta NO JSON:\n', text);
        throw new Error('El servidor no devolvió JSON válido');
      }

      if (!resp.ok || !result?.success) {
        throw new Error(result?.error || 'Error al crear el evento');
      }

      showMessage('¡Evento creado exitosamente! ✓', 'success');
      setTimeout(()=>{ window.location.href = '/home-ong'; }, 1500);
    }catch(err){
      console.error(err);
      showMessage('Error: ' + err.message, 'error');
    }
  });

  function showMessage(message, type='info'){
    resultDiv.textContent = message;
    resultDiv.className = 'text-center text-sm font-medium p-4 rounded-lg mt-4 ';
    if (type==='error')   resultDiv.className += 'bg-red-100 text-red-700 border border-red-200';
    else if (type==='success') resultDiv.className += 'bg-green-100 text-green-700 border border-green-200';
    else if (type==='loading') resultDiv.className += 'bg-blue-100 text-blue-700 border border-blue-200';
    else resultDiv.className += 'bg-gray-100 text-gray-700 border border-gray-200';

    if (type!=='loading'){
      setTimeout(()=>{ resultDiv.textContent=''; resultDiv.className=''; }, 5000);
    }
  }
})();