<?php
namespace App\Models\Seguridad;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class RolesModel extends Model {
    const TABLE_NAME = "seguridad.roles";
    protected $table = "seguridad.roles";
    protected $primaryKey = "id_rol";
    public $timestamps = false;

    protected $fillable = [
        'nombre_rol',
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
                'nombre_rol',
                'ILIKE',
                '%' . trim($filtros['buscador']) . '%'
            );

        }

        if(isset($filtros['activo'])){
            $query->where('activo', $filtros['activo']);
        }
        return $query
            ->orderBy('id_rol', 'ASC')
            ->get();
    }
}

?>