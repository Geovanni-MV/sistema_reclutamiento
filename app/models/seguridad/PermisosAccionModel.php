<?php
namespace App\Models\Seguridad;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class PermisosAccionModel extends Model{
    const TABLE_NAME = "seguridad.permisos_accion";
    protected $table = "seguridad.permisos_accion";
    protected $primaryKey = "id_permiso_accion";
    public $timestamps = false;

    public static function validarPermiso($id_usuario, $id_menu, $id_tipo_permiso){
        $resultado = DB::select('SELECT 1 FROM seguridad.permisos as sp
                INNER JOIN seguridad.permisos_accion AS spa ON sp.id_permiso = spa.id_permiso
                WHERE sp.id_usuario = ? --Filtro de usuario
                AND sp.id_menu = ? --A que menu esta intentando tener algun tipo de accion
                AND spa.id_tipo_permiso = ? --Que accion intenta ejecturas
                AND sp.activo = 1 
                AND spa.activo = 1;', 
                [$id_usuario, $id_menu, $id_tipo_permiso]);
        return $resultado;
    }
}