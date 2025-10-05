<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            if (!Schema::hasColumn('usuarios', 'contrasena')) {
                $table->string('contrasena', 255)->nullable();
            }
            if (!Schema::hasColumn('usuarios', 'correo_electronico')) {
                $table->string('correo_electronico', 150)->unique()->nullable();
            }
        });
    }

    public function down(): void
    {
        // opcionalmente podrías no eliminar columnas para no perder datos
        // Schema::table('usuarios', fn(Blueprint $t) => $t->dropColumn('contrasena'));
    }
};
