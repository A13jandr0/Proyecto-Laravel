<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('usuarios', function (Blueprint $t) {
      $t->bigIncrements('id_usuario');
      $t->string('tipo_usuario', 30); // Empresa|ONG|Integrante externo|Super admin
      $t->string('nombre_usuario', 150);
      $t->string('correo_electronico', 150)->unique();
      $t->string('contrasena'); // HASH
      $t->boolean('activo')->default(true);
      $t->binary('avatar')->nullable(); // bytea
      $t->binary('banner')->nullable(); // solo empresas
      $t->jsonb('preferencias')->nullable();
      $t->timestamp('ultimo_acceso')->nullable();
      $t->timestamps();
      $t->index(['tipo_usuario','activo']);
    });
  }
  public function down(): void { Schema::dropIfExists('usuarios'); }
};

