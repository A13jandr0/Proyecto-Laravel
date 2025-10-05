<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('empresas', function (Blueprint $t) {
      $t->unsignedBigInteger('id_usuario')->primary();
      $t->string('nombre_empresa', 200);
      $t->string('NIT', 50)->nullable();
      $t->string('direccion', 255)->nullable();
      $t->string('telefono', 50)->nullable();
      $t->string('sitio_web', 255)->nullable();
      $t->text('descripcion')->nullable();
      $t->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade');
    });
  }
  public function down(): void { Schema::dropIfExists('empresas'); }
};

