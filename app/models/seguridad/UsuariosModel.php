<?php
namespace App\Models\Seguridad;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class UsuariosModel extends Model {
    const TABLE_NAME = "seguridad.usuarios";
    protected $table = "seguridad.usuarios";
    protected $primaryKey = "id_usuario";
    public $timestamps = false;
    protected $fillable = [
        'nombres',
        'apellidos',
        'telefono',
        'correo_electronico',
        'id_empresa',
        'id_tipo_usuario',
        'id_rol',
        'clave_hash',
        'fecha_registro',
        'fecha_actualizacion',
        'activo'
    ];
    protected $hidden = [
        'clave_hash'
    ];

    public static function consultarUsuarios()
    {
        return self::query()
            ->join('catalogos.tipos_usuarios as tu', 'tu.id_tipo_usuario', '=', 'seguridad.usuarios.id_tipo_usuario')
            ->join('reclutamiento.empresas as e', 'e.id_empresa', '=', 'seguridad.usuarios.id_empresa')
            ->join('seguridad.tipos_roles as str', 'str.id_rol', '=', 'seguridad.usuarios.id_rol')
            ->select(
                'seguridad.usuarios.*',
                'tu.nombre_tipo_usuario',
                'e.nombre_empresa',
                'str.nombre_tipo_rol'
            )
            ->orderBy('id_empresa', 'ASC')
            ->get();
    }
    public static function usuarioPorCorreo($correo_electronico)
    {
        return self::query()
            ->where('correo_electronico', $correo_electronico)
            ->join('catalogos.tipos_usuarios as tu', 'tu.id_tipo_usuario', '=', 'seguridad.usuarios.id_tipo_usuario')
            ->join('reclutamiento.empresas as e', 'e.id_empresa', '=', 'seguridad.usuarios.id_empresa')
            ->select(
                'seguridad.usuarios.*',
                'tu.nombre_tipo_usuario',
                'e.nombre_empresa'
            )
            ->first();
    }
    public static function obtenerDatos(array $filtros = [])
    {
        $query = self::query();
        // FILTROS
        if (
            isset($filtros['buscador']) &&
            trim($filtros['buscador']) !== ''
        ) {

            $query->where(
                'CONCAT(nombres, " ", apellidos)',
                'ILIKE',
                '%' . trim($filtros['buscador']) . '%'
            );

        }

        if(isset($filtros['activo'])){
            $query->where('activo', $filtros['activo']);
        }
        return $query
            ->orderBy('id_usuario', 'ASC')
            ->leftJoin('seguridad.roles AS sr', 'seguridad.usuarios.id_rol', '=', 'sr.id_rol')
            ->leftJoin('reclutamiento.empresas AS re', 'seguridad.usuarios.id_empresa', '=', 're.id_empresa')
            ->leftJoin('seguridad.tipos_usuarios AS stu', 'seguridad.usuarios.id_tipo_usuario', '=', 'stu.id_tipo_usuario')
            ->select('seguridad.usuarios.*', 'sr.nombre_rol', 're.nombre_empresa', 'stu.nombre_tipo_usuario')
            ->get();
    }

}

?>