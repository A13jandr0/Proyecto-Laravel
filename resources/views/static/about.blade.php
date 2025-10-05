@extends('layouts.app')

@section('title','UNI2 - Quiénes Somos')

@section('styles')
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
  body { font-family: 'Inter', sans-serif; }
  .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
  .card-hover { transition: all 0.3s ease; }
  .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
  .floating-animation { animation: float 6s ease-in-out infinite; }
  @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-15px)} }
  .fade-in { opacity:0; transform: translateY(30px); transition: all 0.8s ease; }
  .fade-in.visible { opacity:1; transform: translateY(0); }
  .timeline-item{ position:relative; padding-left:2rem; }
  .timeline-item::before{ content:''; position:absolute; left:0; top:.5rem; width:12px; height:12px; border-radius:50%; background: linear-gradient(135deg, #3B82F6, #8B5CF6);}
  .timeline-item::after{ content:''; position:absolute; left:5px; top:1.2rem; width:2px; height: calc(100% - 0.5rem); background: linear-gradient(to bottom, #3B82F6, transparent);}
  .timeline-item:last-child::after { display:none;}
@endsection

@section('content')
  {{-- Header --}}
  <header class="bg-white shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-6 py-4">
      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
          <div class="w-12 h-12 bg-gradient-to-r from-primary to-secondary rounded-xl flex items-center justify-center">
            <span class="text-white font-bold text-xl">U2</span>
          </div>
          <h1 class="text-2xl font-bold text-dark">UNI2</h1>
        </div>

        <nav class="hidden md:flex items-center space-x-8">
          <a href="/" class="text-gray-600 hover:text-primary transition-colors">Inicio</a>
          <a href="{{ route('about') }}" class="text-primary font-semibold">Quiénes Somos</a>
          <a href="#" class="text-gray-600 hover:text-primary transition-colors">Contacto</a>
        </nav>

        <div class="flex items-center space-x-4">
          <a href="{{ route('login') }}" class="text-gray-600 hover:text-primary transition-colors px-4 py-2 rounded-lg hover:bg-gray-100">
            Iniciar Sesión
          </a>
          <button class="bg-gradient-to-r from-primary to-secondary text-white px-6 py-2 rounded-lg hover:shadow-lg transition-all">
            Registrarse
          </button>
        </div>
      </div>
    </div>
  </header>

  {{-- Hero --}}
  <section class="gradient-bg text-white py-16 relative overflow-hidden">
    <div class="absolute inset-0 bg-black opacity-10"></div>
    <div class="container mx-auto px-6 relative z-10">
      <div class="text-center max-w-4xl mx-auto">
        <h2 class="text-4xl md:text-5xl font-bold mb-6">Equipo 11</h2>
        <p class="text-xl md:text-2xl mb-4 opacity-90">
          Estudiantes de Ingeniería en Sistemas Informáticos
        </p>
        <p class="text-lg opacity-80">
          Quinto Semestre • Grupo B • Gestión 2025
        </p>
      </div>
    </div>

    <div class="absolute top-10 left-10 w-16 h-16 bg-white bg-opacity-10 rounded-full floating-animation"></div>
    <div class="absolute bottom-10 right-10 w-12 h-12 bg-accent bg-opacity-20 rounded-full floating-animation" style="animation-delay: -2s;"></div>
    <div class="absolute top-1/2 left-1/4 w-10 h-10 bg-success bg-opacity-15 rounded-full floating-animation" style="animation-delay: -4s;"></div>
  </section>

  {{-- (Resto del HTML tal como lo pasaste) --}}
  @php ob_start(); @endphp
  {!! file_get_contents(public_path('about-fragments.html')) !!}
  @php $aboutRest = ob_get_clean(); echo $aboutRest; @endphp
@endsection

@section('scripts')
<script>
  const observerOptions = { threshold:0.1, rootMargin:'0px 0px -50px 0px' };
  const observer = new IntersectionObserver((entries)=>{
    entries.forEach(entry => { if (entry.isIntersecting) entry.target.classList.add('visible'); });
  }, observerOptions);
  document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      e.preventDefault(); const target = document.querySelector(this.getAttribute('href'));
      if (target) target.scrollIntoView({ behavior:'smooth' });
    });
  });
</script>
@endsection
