<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('mega_eventos', function (Blueprint $t) {
      $t->bigIncrements('id');
      $t->unsignedBigInteger('ong_organizadora_principal');
      $t->string('titulo',200);
      $t->text('descripcion')->nullable();
      $t->timestamp('fecha_inicio');
      $t->timestamp('fecha_fin');
      $t->timestamp('fecha_limite_inscripcion')->nullable();
      $t->jsonb('ubicacion');
      $t->string('categoria',80)->default('social');
      $t->jsonb('tags')->default('[]');
      $t->jsonb('objetivos')->default('[]');
      $t->jsonb('resultados_esperados')->default('[]');
      $t->integer('capacidad_maxima')->nullable();
      $t->boolean('requiere_aprobacion')->default(false);
      $t->boolean('certificacion_disponible')->default(false);
      $t->jsonb('contacto_info')->default('{}');
      $t->jsonb('imagenes_promocionales')->default('[]');
      $t->string('estado',30)->default('planificacion');
      $t->boolean('es_publico')->default(false);
      $t->boolean('activo')->default(true);
      $t->jsonb('eventos_absorbidos')->default('[]');
      $t->jsonb('empresas_patrocinadoras')->default('[]');
      $t->jsonb('empresas_auspiciadoras')->default('[]');
      $t->jsonb('metricas')->default('{"totalEventosAbsorbidos":0,"totalInscritos":0,"totalAsistentes":0,"totalPatrocinadores":0,"porcentajeAsistencia":0}');
      $t->timestamps();
      $t->foreign('ong_organizadora_principal')->references('id_usuario')->on('usuarios');
      $t->index(['estado','es_publico','activo','fecha_inicio']);
    });
  }
  public function down(): void { Schema::dropIfExists('mega_eventos'); }
};
