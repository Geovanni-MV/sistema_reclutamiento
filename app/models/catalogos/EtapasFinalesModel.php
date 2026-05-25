<?php
namespace App\Models\Catalogos;
use Illuminate\Database\Eloquent\Model;

class EtapasFinalesModel extends Model {
    const TABLE_NAME = "catalogos.etapas_finales";
    protected $table = "catalogos.etapas_finales";
    protected $primaryKey = "id_etapa_final";
    protected $fillable = [
        'nombre_etapa_final',
        'descripcion',
        'orden',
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
                'nombre_etapa_final',
                'ILIKE',
                '%' . trim($filtros['buscador']) . '%'
            );

        }

        if(isset($filtros['activo'])){
            $query->where('activo', $filtros['activo']);
        }

        return $query
            ->orderBy('id_etapa_final', 'ASC')
            ->get();
    }
}

?>