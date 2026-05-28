<?php
namespace App\Models\Seguridad;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class TiposUsuariosModel extends Model {
    const TABLE_NAME = "seguridad.tipos_usuarios";
    protected $table = "seguridad.tipos_usuarios";
    protected $primaryKey = "id_tipo_usuario";
    public $timestamps = false;

    protected $fillable = [
        'nombre_tipo_usuario',
        'descripcion',
        'fecha_registro',
        'fecha_actualizacion',
        'activo'
    ];

    public static function obtenerDatos(array $filtros = [])
    {
        $query = self::query();
        // FILTROS
        if (
            isset($filtros['buscador']) &&
            trim($filtros['buscador']) !== ''
        ) {

            $query->where(
                'nombre_tipo_permiso',
                'ILIKE',
                '%' . trim($filtros['buscador']) . '%'
            );

        }

        if(isset($filtros['activo'])){
            $query->where('activo', $filtros['activo']);
        }
        return $query
            ->orderBy('id_tipo_usuario', 'ASC')
            ->get();
    }
}

?>