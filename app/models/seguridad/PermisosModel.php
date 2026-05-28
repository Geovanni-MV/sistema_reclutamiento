<?php
namespace App\Models\Seguridad;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class PermisosModel extends Model{
    const TABLE_NAME = "seguridad.permisos";
    protected $table = "seguridad.permisos";
    protected $primaryKey = "id_permiso";
    public $timestamps = false;

    protected $fillable = [
        'nombre_permiso',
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
                'nombre_permiso',
                'ILIKE',
                '%' . trim($filtros['buscador']) . '%'
            );

        }

        if(isset($filtros['activo'])){
            $query->where('activo', $filtros['activo']);
        }
        return $query
            ->orderBy('id_permiso', 'ASC')
            ->get();
    }
}