<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
  public function up(): void {
    DB::statement("
      CREATE OR REPLACE VIEW vw_estadisticas_invitados AS
      SELECT 
        ie.id_invitado,
        COALESCE(ev.total_eventos, 0) AS total_eventos,
        COALESCE(me.total_mega_eventos, 0) AS total_mega_eventos,
        COALESCE(asist.total_asistencias, 0) AS total_asistencias
      FROM invitados_especiales ie
      LEFT JOIN (
        SELECT invitado_id, COUNT(*) AS total_eventos
        FROM evento_invitados_especiales GROUP BY invitado_id
      ) ev ON ev.invitado_id = ie.id_invitado
      LEFT JOIN (
        SELECT invitado_id, COUNT(*) AS total_mega_eventos
        FROM mega_evento_invitados_especiales GROUP BY invitado_id
      ) me ON me.invitado_id = ie.id_invitado
      LEFT JOIN (
        SELECT invitado_id, COUNT(*) AS total_asistencias
        FROM (
          SELECT invitado_id, asistencia FROM evento_invitados_especiales
          UNION ALL
          SELECT invitado_id, asistencia FROM mega_evento_invitados_especiales
        ) x WHERE asistencia IS TRUE
        GROUP BY invitado_id
      ) asist ON asist.invitado_id = ie.id_invitado
    ");
  }
  public function down(): void {
    DB::statement("DROP VIEW IF EXISTS vw_estadisticas_invitados");
  }
};

