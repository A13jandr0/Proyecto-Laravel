<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('invitados_especiales', function (Blueprint $t) {
      $t->bigIncrements('id_invitado');
      $t->string('nombres',150);
      $t->string('apellidos',150);
      $t->string('cedula_identidad',50)->unique();
      $t->string('email',150)->nullable();
      $t->string('telefono',50)->nullable();
      $t->string('tipo_invitado',50);
      $t->binary('foto')->nullable();
      $t->boolean('activo')->default(true);
      $t->timestamp('fecha_registro')->useCurrent();
    });
  }
  public function down(): void { Schema::dropIfExists('invitados_especiales'); }
};
