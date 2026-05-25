<?php
namespace App\Models\Catalogos;
use Illuminate\Database\Eloquent\Model;

class TiposTurnoModel extends Model {

    const TABLE_NAME = "catalogos.tipos_turno";
    protected $table = "catalogos.tipos_turno";
    protected $primaryKey = "id_tipo_turno";
    protected $fillable = [
        'nombre_tipo_turno',
        'descripcion',
        'fecha_registro',
        'fecha_actualizacion',
        'activo'
    ];
    public $timestamps = false;

    public static function obtenerDatos(array $paginacion = [], array $filtros = [])
    {
        $query = self::query();
        // FILTROS
        if (
            isset($filtros['buscador']) &&
            trim($filtros['buscador']) !== ''
        ) {

            $query->where(
                'nombre_tipo_turno',
                'ILIKE',
                '%' . trim($filtros['buscador']) . '%'
            );

        }

        if(isset($filtros['activo'])){
            $query->where('activo', $filtros['activo']);
        }
        return $query
            ->orderBy('id_tipo_turno', 'ASC')
            ->get();
    }
}

?>