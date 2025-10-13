<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Si la tabla principal ya existe, solo creamos las de apoyo
        if (!Schema::hasTable('mega_eventos')) {
            // Si en tu proyecto NO existe, crea la principal aquí o deja comentario:
            // throw new \RuntimeException("La tabla 'mega_eventos' no existe. Debes crearla antes o habilitar su creación aquí.");
        }

        // Pivot: ONGs organizadoras
        if (!Schema::hasTable('mega_evento_ongs_organizadoras')) {
            Schema::create('mega_evento_ongs_organizadoras', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('mega_evento_id');
                $table->unsignedBigInteger('ong_id');
                $table->timestamps();

                $table->foreign('mega_evento_id')->references('id')->on('mega_eventos')->onDelete('cascade');
                $table->unique(['mega_evento_id', 'ong_id'], 'me_ongs_unique');
            });
        }

        // Objetivos
        if (!Schema::hasTable('mega_evento_objetivos')) {
            Schema::create('mega_evento_objetivos', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('mega_evento_id');
                $table->text('texto');
                $table->timestamps();

                $table->foreign('mega_evento_id')->references('id')->on('mega_eventos')->onDelete('cascade');
            });
        }

        // Resultados
        if (!Schema::hasTable('mega_evento_resultados')) {
            Schema::create('mega_evento_resultados', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('mega_evento_id');
                $table->text('texto');
                $table->timestamps();

                $table->foreign('mega_evento_id')->references('id')->on('mega_eventos')->onDelete('cascade');
            });
        }

        // Tags
        if (!Schema::hasTable('mega_evento_tags')) {
            Schema::create('mega_evento_tags', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('mega_evento_id');
                $table->string('tag', 50);
                $table->timestamps();

                $table->foreign('mega_evento_id')->references('id')->on('mega_eventos')->onDelete('cascade');
                $table->index('tag');
            });
        }

        // Patrocinadores
        if (!Schema::hasTable('mega_evento_patrocinadores')) {
            Schema::create('mega_evento_patrocinadores', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('mega_evento_id');
                $table->unsignedBigInteger('empresa_id');
                $table->timestamps();

                $table->foreign('mega_evento_id')->references('id')->on('mega_eventos')->onDelete('cascade');
                $table->unique(['mega_evento_id', 'empresa_id'], 'me_patro_unique');
            });
        }

        // Auspiciadores
        if (!Schema::hasTable('mega_evento_auspiciadores')) {
            Schema::create('mega_evento_auspiciadores', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('mega_evento_id');
                $table->unsignedBigInteger('empresa_id');
                $table->timestamps();

                $table->foreign('mega_evento_id')->references('id')->on('mega_eventos')->onDelete('cascade');
                $table->unique(['mega_evento_id', 'empresa_id'], 'me_auspi_unique');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('mega_evento_auspiciadores');
        Schema::dropIfExists('mega_evento_patrocinadores');
        Schema::dropIfExists('mega_evento_tags');
        Schema::dropIfExists('mega_evento_resultados');
        Schema::dropIfExists('mega_evento_objetivos');
        Schema::dropIfExists('mega_evento_ongs_organizadoras');
    }
};
