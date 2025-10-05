<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('evento_patrocinadores', function (Blueprint $t) {
      $t->unsignedBigInteger('evento_id');
      $t->unsignedBigInteger('empresa_id'); // usuarios.id_usuario (Empresa)
      $t->primary(['evento_id','empresa_id']);
      $t->foreign('evento_id')->references('id')->on('eventos')->onDelete('cascade');
      $t->foreign('empresa_id')->references('id_usuario')->on('usuarios')->onDelete('cascade');
    });
  }
  public function down(): void { Schema::dropIfExists('evento_patrocinadores'); }
};
