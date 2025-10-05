<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('mega_evento_invitados_especiales', function (Blueprint $t) {
      $t->unsignedBigInteger('mega_evento_id');
      $t->unsignedBigInteger('invitado_id');
      $t->string('rol_mega_evento',80);
      $t->string('estado_invitacion',30)->default('enviada');
      $t->boolean('asistencia')->nullable();
      $t->timestamp('fecha_invitacion')->useCurrent();
      $t->text('observaciones')->nullable();
      $t->primary(['mega_evento_id','invitado_id']);
      $t->foreign('mega_evento_id')->references('id')->on('mega_eventos')->onDelete('cascade');
      $t->foreign('invitado_id')->references('id_invitado')->on('invitados_especiales')->onDelete('cascade');
    });
  }
  public function down(): void { Schema::dropIfExists('mega_evento_invitados_especiales'); }
};
