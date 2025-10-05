<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('eventos', function (Blueprint $t) {
      $t->bigIncrements('id');
      $t->unsignedBigInteger('ong_id'); // usuarios.id_usuario (ONG)
      $t->string('titulo',200);
      $t->text('descripcion')->nullable();
      $t->timestamp('fecha_inicio');
      $t->timestamp('fecha_final')->nullable();
      $t->timestamp('fecha_limite_inscripcion')->nullable();
      $t->jsonb('locacion')->nullable(); // {direccion,ciudad,tipoLocacion}
      $t->string('tipo_evento',80)->nullable();
      $t->string('estado',30)->default('publicado');
      $t->boolean('publico')->default(true);
      $t->boolean('activo')->default(true);
      $t->timestamps();
      $t->foreign('ong_id')->references('id_usuario')->on('usuarios');
      $t->index(['estado','publico','activo','fecha_inicio']);
    });
  }
  public function down(): void { Schema::dropIfExists('eventos'); }
};

