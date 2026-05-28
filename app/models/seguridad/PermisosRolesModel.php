<?php
namespace App\Models\Seguridad;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class PermisosRolesModel extends Model{
    const TABLE_NAME = "seguridad.permisos_roles";
    protected $table = "seguridad.permisos_roles";
    protected $primaryKey = "id_permiso_rol";
    public $timestamps = false;

    protected $fillable = [
        'id_permiso',
        'id_menu',
        'id_rol',
        'fecha_registro',
        'fecha_actualizacion',
        'activo'
    ];

    public static function obtenerDatos(array $filtros = [])
    {
        $query = self::query();
        // FILTROS
        if(isset($filtros['activo'])){
            $query->where('activo', $filtros['activo']);
        }
        return $query
            ->orderBy('id_permiso', 'ASC')
            ->get();
    }
}