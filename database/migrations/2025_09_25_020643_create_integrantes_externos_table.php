<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('integrantes_externos', function (Blueprint $t) {
      $t->unsignedBigInteger('id_usuario')->primary();
      $t->string('nombres',150)->nullable();
      $t->string('apellidos',150)->nullable();
      $t->date('fecha_nacimiento')->nullable();
      $t->string('Email',150)->nullable();
      $t->string('PhoneNumber',50)->nullable();
      $t->text('descripcion')->nullable();
      $t->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade');
    });
  }
  public function down(): void { Schema::dropIfExists('integrantes_externos'); }
};
