<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('super_admins', function (Blueprint $t) {
      $t->unsignedBigInteger('id_usuario')->primary();
      $t->string('rol',50)->default('super_admin');
      $t->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade');
    });
  }
  public function down(): void { Schema::dropIfExists('super_admins'); }
};

