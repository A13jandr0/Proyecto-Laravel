<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('evento_voluntarios', function (Blueprint $table) {
            $table->id();

            // FKs
            $table->unsignedBigInteger('evento_id');
            $table->unsignedBigInteger('usuario_id'); // usuarios.id_usuario

            // (opcional) columnas pivot
            // $table->boolean('asistio')->nullable();
            // $table->string('tipo', 50)->nullable();

            $table->timestamps();

            // Índices/únicos
            $table->unique(['evento_id','usuario_id']);
            $table->index('evento_id');
            $table->index('usuario_id');

            // Llaves foráneas (en cascada)
            $table->foreign('evento_id')
                ->references('id')
                ->on('eventos')
                ->onDelete('cascade');

            $table->foreign('usuario_id')
                ->references('id_usuario')
                ->on('usuarios')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evento_voluntarios');
    }
};
