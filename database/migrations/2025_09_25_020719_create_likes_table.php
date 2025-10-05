<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('likes', function (Blueprint $t) {
      $t->bigIncrements('id');
      $t->string('tipo_entidad',20);        // evento|mega_evento
      $t->unsignedBigInteger('entidad_id'); // id evento o mega_evento
      $t->unsignedBigInteger('usuario_id'); // usuarios.id_usuario
      $t->string('tipo_usuario',30);
      $t->jsonb('info_usuario')->nullable();
      $t->jsonb('metadata')->nullable();
      $t->timestamp('fecha_like')->useCurrent();
      $t->boolean('activo')->default(true);
      $t->unique(['tipo_entidad','entidad_id','usuario_id']);
      $t->index(['tipo_entidad','entidad_id','activo']);
    });
  }
  public function down(): void { Schema::dropIfExists('likes'); }
};
