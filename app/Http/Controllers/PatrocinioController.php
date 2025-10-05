<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PatrocinioController extends Controller
{
    public function agregarPatrocinador(Request $r)
    {
        $r->validate(['eventoId'=>'required|integer','empresaId'=>'required|integer']);

        $ev = DB::table('eventos')->where('id',$r->eventoId)->exists();
        if (!$ev) return response()->json(['mensaje'=>"No existe evento ID={$r->eventoId}"],404);

        $emp = DB::table('usuarios')->where('id_usuario',$r->empresaId)->where('tipo_usuario','Empresa')->exists();
        if (!$emp) return response()->json(['mensaje'=>"No existe empresa ID={$r->empresaId}"],404);

        $ya = DB::table('evento_patrocinadores')->where(['evento_id'=>$r->eventoId,'empresa_id'=>$r->empresaId])->exists();
        if ($ya) return response()->json(['mensaje'=>'La empresa ya está como patrocinador de este evento.'],409);

        DB::table('evento_patrocinadores')->insert(['evento_id'=>$r->eventoId,'empresa_id'=>$r->empresaId]);
        return response()->json(['mensaje'=>'Patrocinador agregado exitosamente.'],201);
    }

    public function eliminarPatrocinador(int $eventoId, int $empresaId)
    {
        $n = DB::table('evento_patrocinadores')->where(['evento_id'=>$eventoId,'empresa_id'=>$empresaId])->delete();
        if (!$n) return response()->json(['mensaje'=>'No se encontró ese patrocinador para el evento dado.'],404);
        return response()->json(['mensaje'=>'Patrocinador eliminado exitosamente.']);
    }

    public function obtenerPatrocinadoresPorEvento(int $eventoId)
    {
        $rows = DB::select("
          SELECT e.id_usuario AS empresaId, e.nombre_empresa, e.NIT, e.direccion, e.telefono, e.sitio_web, e.descripcion
          FROM evento_patrocinadores ep
          JOIN empresas e ON ep.empresa_id = e.id_usuario
          WHERE ep.evento_id = ?
        ", [$eventoId]);
        return response()->json(['patrocinadores'=>$rows]);
    }

    // Auspiciadores
    public function agregarAuspiciador(Request $r)
    {
        $r->validate(['eventoId'=>'required|integer','empresaId'=>'required|integer']);

        $ya = DB::table('evento_auspiciadores')->where(['evento_id'=>$r->eventoId,'empresa_id'=>$r->empresaId])->exists();
        if ($ya) return response()->json(['mensaje'=>'La empresa ya está como auspiciante de este evento.'],409);

        DB::table('evento_auspiciadores')->insert(['evento_id'=>$r->eventoId,'empresa_id'=>$r->empresaId]);
        return response()->json(['mensaje'=>'Auspiciante agregado exitosamente.'],201);
    }

    public function eliminarAuspiciador(int $eventoId, int $empresaId)
    {
        $n = DB::table('evento_auspiciadores')->where(['evento_id'=>$eventoId,'empresa_id'=>$empresaId])->delete();
        if (!$n) return response()->json(['mensaje'=>'No se encontró ese auspiciante para el evento dado.'],404);
        return response()->json(['mensaje'=>'Auspiciante eliminado exitosamente.']);
    }

    public function obtenerAuspiciadoresPorEvento(int $eventoId)
    {
        $rows = DB::select("
          SELECT e.id_usuario AS empresaId, e.nombre_empresa, e.NIT, e.direccion, e.telefono, e.sitio_web, e.descripcion
          FROM evento_auspiciadores ea
          JOIN empresas e ON ea.empresa_id = e.id_usuario
          WHERE ea.evento_id = ?
        ", [$eventoId]);
        return response()->json(['auspiciadores'=>$rows]);
    }
}
