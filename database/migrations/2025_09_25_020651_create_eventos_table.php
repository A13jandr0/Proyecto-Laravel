<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('eventos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 200);
            $table->text('descripcion')->nullable();

            $table->dateTime('fecha_inicio');
            $table->dateTime('fecha_final')->nullable();
            $table->dateTime('limite_inscripcion')->nullable();

            $table->string('tipo_evento', 50);
            $table->unsignedBigInteger('ong_id'); // FK -> usuarios.id_usuario

            $table->integer('capacidad_max')->nullable();
            $table->boolean('inscripcion_abierta')->default(true);
            $table->string('estado', 20)->default('borrador'); // borrador|publicado|cancelado

            // IMPORTANTE: que sean NULLABLE para no bloquear inserts de prueba
            $table->decimal('lat', 10, 8)->nullable();
            $table->decimal('lng', 11, 8)->nullable();

            $table->string('locacion', 255)->nullable();
            $table->json('imagenes')->nullable();

            $table->timestamps();

            // Índices útiles
            $table->index('ong_id');
            $table->index('estado');
            $table->index('fecha_inicio');
            $table->index('tipo_evento');

            // FK (actívala si ya tienes la tabla usuarios con PK id_usuario)
            $table->foreign('ong_id')
                ->references('id_usuario')
                ->on('usuarios')
                ->onDelete('cascade'); // si borras la ONG, caen sus eventos
        });

        // (Opcional) Si quieres validar estado desde BD en PostgreSQL:
        // DB::statement("ALTER TABLE eventos ADD CONSTRAINT chk_eventos_estado CHECK (estado IN ('borrador','publicado','cancelado'));");
    }

    public function down(): void
    {
        // Primero soltar la FK para evitar errores en algunos RDBMS
        Schema::table('eventos', function (Blueprint $table) {
            // nombre auto-generado puede variar, por seguridad usa dropIfExists en Pg no aplica,
            // pero dropForeign() con arreglo es más seguro si conoces el nombre:
            // $table->dropForeign(['ong_id']);
        });

        Schema::dropIfExists('eventos');
    }
};
