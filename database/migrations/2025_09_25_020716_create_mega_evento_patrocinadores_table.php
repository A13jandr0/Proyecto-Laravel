<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('mega_evento_patrocinadores', function (Blueprint $t) {
      $t->unsignedBigInteger('mega_evento_id');
      $t->unsignedBigInteger('empresa_id');
      $t->string('tipo_patrocinio',20); // patrocinador|auspiciador
      $t->boolean('activo')->default(true);
      $t->primary(['mega_evento_id','empresa_id','tipo_patrocinio']);
      $t->foreign('mega_evento_id')->references('id')->on('mega_eventos')->onDelete('cascade');
      $t->foreign('empresa_id')->references('id_usuario')->on('usuarios')->onDelete('cascade');
    });
  }
  public function down(): void { Schema::dropIfExists('mega_evento_patrocinadores'); }
};
