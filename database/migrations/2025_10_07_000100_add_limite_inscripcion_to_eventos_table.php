<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Agregar columna solo si no existe (PostgreSQL friendly)
        if (!Schema::hasColumn('eventos', 'limite_inscripcion')) {
            Schema::table('eventos', function (Blueprint $table) {
                $table->dateTime('limite_inscripcion')->nullable()->after('fecha_final');
            });
        }

        // (Opcional) Asegurar otras columnas usadas por tu código:
        Schema::table('eventos', function (Blueprint $table) {
            if (!Schema::hasColumn('eventos', 'imagenes')) {
                $table->json('imagenes')->nullable()->after('locacion');
            }
            if (!Schema::hasColumn('eventos', 'inscripcion_abierta')) {
                $table->boolean('inscripcion_abierta')->default(true)->after('capacidad_max');
            }
        });
    }

    public function down(): void
    {
        // Borrar solo si existe
        if (Schema::hasColumn('eventos', 'limite_inscripcion')) {
            Schema::table('eventos', function (Blueprint $table) {
                $table->dropColumn('limite_inscripcion');
            });
        }
        // (Opcional) revertir añadidos opcionales
        if (Schema::hasColumn('eventos', 'imagenes')) {
            Schema::table('eventos', function (Blueprint $table) {
                $table->dropColumn('imagenes');
            });
        }
        if (Schema::hasColumn('eventos', 'inscripcion_abierta')) {
            Schema::table('eventos', function (Blueprint $table) {
                $table->dropColumn('inscripcion_abierta');
            });
        }
    }
};
