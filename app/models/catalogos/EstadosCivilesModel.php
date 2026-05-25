<?php
namespace App\Models\Catalogos;
use Illuminate\Database\Eloquent\Model;

class EstadosCivilesModel extends Model {
    const TABLE_NAME = "catalogos.estados_civiles";
    protected $table = "catalogos.estados_civiles";
    protected $primaryKey = "id_estado_civil";
    protected $fillable = [
        'nombre_estado_civil',
        'descripcion',
        'fecha_registro',
        'fecha_actualizacion',
        'activo'
    ];
    public $timestamps = false;

    public static function obtenerDatos(array $filtros = [])
    {
        $query = self::query();
        // FILTROS
        if (
            isset($filtros['buscador']) &&
            trim($filtros['buscador']) !== ''
        ) {

            $query->where(
                'nombre_estado_civil',
                'ILIKE',
                '%' . trim($filtros['buscador']) . '%'
            );

        }

        if(isset($filtros['activo'])){
            $query->where('activo', $filtros['activo']);
        }

        return $query
            ->orderBy('id_estado_civil', 'ASC')
            ->get();
    }
}

?>