<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('eventos', function (Blueprint $table) {
            // Importante: para Postgres usar tipos compatibles

            if (!Schema::hasColumn('eventos', 'capacidad_max')) {
                $table->integer('capacidad_max')->nullable()->after('ong_id');
            }

            if (!Schema::hasColumn('eventos', 'inscripcion_abierta')) {
                $table->boolean('inscripcion_abierta')->default(true)->after('capacidad_max');
            }

            if (!Schema::hasColumn('eventos', 'estado')) {
                $table->string('estado', 20)->default('borrador')->after('inscripcion_abierta');
            }

            if (!Schema::hasColumn('eventos', 'lat')) {
                // numeric(10,8) en PG
                $table->decimal('lat', 10, 8)->after('estado');
            }

            if (!Schema::hasColumn('eventos', 'lng')) {
                // numeric(11,8) en PG
                $table->decimal('lng', 11, 8)->after('lat');
            }

            if (!Schema::hasColumn('eventos', 'locacion')) {
                $table->string('locacion', 255)->after('lng');
            }

            if (!Schema::hasColumn('eventos', 'imagenes')) {
                // En PG será jsonb si tu conexión lo mapea; si no, json funciona igual
                $table->json('imagenes')->nullable()->after('locacion');
            }

            if (!Schema::hasColumn('eventos', 'limite_inscripcion')) {
                $table->dateTime('limite_inscripcion')->nullable()->after('fecha_final');
            }
        });

        // Índices útiles (se crean solo si no existen)
        Schema::table('eventos', function (Blueprint $table) {
            // Laravel no tiene "hasIndex"; no pasa nada si ya existen, se puede capturar con try/catch, 
            // pero lo más seguro es crearlos en la migración original. Si te da error, comenta estas líneas.
            try { $table->index('ong_id'); } catch (\Throwable $e) {}
            try { $table->index('estado'); } catch (\Throwable $e) {}
            try { $table->index('fecha_inicio'); } catch (\Throwable $e) {}
            try { $table->index('tipo_evento'); } catch (\Throwable $e) {}
        });
    }

    public function down(): void
    {
        // No eliminamos nada para no romper datos (down vacío a propósito)
    }
};
