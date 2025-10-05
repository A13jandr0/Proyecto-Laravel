<?php
namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function getProfile(Request $r)
    {
        $u = $r->user();
        $avatar = $u->avatar ? 'data:image/jpeg;base64,'.base64_encode($u->avatar) : null;
        $banner = $u->banner ? 'data:image/jpeg;base64,'.base64_encode($u->banner) : null;

        $sqlData = DB::table('usuarios')->where('id_usuario',$u->id_usuario)->first();
        if ($u->tipo_usuario==='Empresa') $sqlData->empresa = DB::table('empresas')->where('id_usuario',$u->id_usuario)->first();
        if ($u->tipo_usuario==='ONG') $sqlData->ong = DB::table('ongs')->where('id_usuario',$u->id_usuario)->first();
        if ($u->tipo_usuario==='Integrante externo') $sqlData->integrante = DB::table('integrantes_externos')->where('id_usuario',$u->id_usuario)->first();

        unset($sqlData->contrasena);

        return response()->json(['success'=>true,'user'=>[
            'id_usuario'=>$u->id_usuario,
            'tipo_usuario'=>$u->tipo_usuario,
            'nombre_usuario'=>$u->nombre_usuario,
            'correo_electronico'=>$u->correo_electronico,
            'avatar'=>$avatar, 'banner'=>$banner,
            'sqlData'=>$sqlData
        ]]);
    }

    public function updateProfile(Request $r)
    {
        $u = $r->user();
        $upd = [];
        if ($r->hasFile('avatar')) $upd['avatar']=file_get_contents($r->file('avatar')->getRealPath());
        if ($r->hasFile('banner')) {
            if ($u->tipo_usuario!=='Empresa') return response()->json(['success'=>false,'error'=>'Solo empresas pueden tener banner'],403);
            $upd['banner']=file_get_contents($r->file('banner')->getRealPath());
        }
        if ($r->filled('preferencias')) $upd['preferencias']=json_decode($r->preferencias,true);
        if ($r->filled('nombre_usuario')) $upd['nombre_usuario']=trim($r->nombre_usuario);
        if ($r->filled('correo_electronico')) $upd['correo_electronico']=trim($r->correo_electronico);

        $u->fill($upd)->save();

        if ($u->tipo_usuario==='Empresa'){
            $fields=['nombre_empresa','NIT','direccion','telefono','sitio_web','descripcion'];
            $data=[]; foreach($fields as $f) if($r->filled($f)) $data[$f]=$r->input($f);
            if($data) DB::table('empresas')->updateOrInsert(['id_usuario'=>$u->id_usuario],$data);
        }
        if ($u->tipo_usuario==='ONG'){
            $fields=['nombre_ong','NIT','direccion','telefono','sitio_web','descripcion'];
            $data=[]; foreach($fields as $f) if($r->filled($f)) $data[$f]=$r->input($f);
            if($data) DB::table('ongs')->updateOrInsert(['id_usuario'=>$u->id_usuario],$data);
        }
        if ($u->tipo_usuario==='Integrante externo'){
            $fields=['nombres','apellidos','fecha_nacimiento','Email','PhoneNumber','descripcion'];
            $data=[]; foreach($fields as $f) if($r->filled($f)) $data[$f]=$r->input($f);
            if($data) DB::table('integrantes_externos')->updateOrInsert(['id_usuario'=>$u->id_usuario],$data);
        }

        return response()->json(['success'=>true,'message'=>'Perfil actualizado']);
    }

    public function changePassword(Request $r)
    {
        $r->validate(['currentPassword'=>'required','newPassword'=>'required|min:6']);
        $u = $r->user();
        if (!Hash::check($r->currentPassword, $u->contrasena)) {
            return response()->json(['success'=>false,'error'=>'La contraseña actual es incorrecta'],400);
        }
        $u->contrasena = Hash::make($r->newPassword);
        $u->save();
        return response()->json(['success'=>true,'message'=>'Contraseña actualizada']);
    }

    public function getCompanyBanner(int $companyId)
    {
        $user = Usuario::where(['id_usuario'=>$companyId,'tipo_usuario'=>'Empresa'])->first();
        if (!$user || !$user->banner) return response()->json(['success'=>false,'error'=>'Banner no encontrado'],404);
        return response($user->banner,200)->header('Content-Type','image/jpeg');
    }

    // Admin (solo ejemplo básico: activar/desactivar)
    public function updateUserStatus(Request $r, int $userId)
    {
        $r->validate(['activo'=>'required|boolean']);
        $u = Usuario::find($userId);
        if (!$u) return response()->json(['success'=>false,'error'=>'Usuario no encontrado'],404);
        $u->activo = $r->activo;
        $u->save();
        DB::table('usuarios')->where('id_usuario',$u->id_usuario)->update(['activo'=>$r->activo]);
        return response()->json(['success'=>true,'message'=>'Estado actualizado','user'=>$u]);
    }
}
