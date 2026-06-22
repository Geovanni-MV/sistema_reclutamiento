<?php
namespace App\Models\Catalogos;
use Illuminate\Database\Eloquent\Model;

class EstatusVacantesModel extends Model {
    const TABLE_NAME = "catalogos.estatus_vacantes";
    const BORRADOR = 1;
    const ABIERTO = 2;
    const PAUSADA = 3;
    const CUBIERTA = 4;
    const CERRADA = 5;
    const CANCELADA = 6;
    protected $table = "catalogos.estatus_vacantes";
    protected $primaryKey = "id_estatus_vacante";
    protected $fillable = [
        'nombre_estatus_vacante',
        'descripcion',
        'permite_postulaciones',
        'es_final',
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
                'nombre_estatus_vacante',
                'ILIKE',
                '%' . trim($filtros['buscador']) . '%'
            );

        }

        if(isset($filtros['activo'])){
            $query->where('activo', $filtros['activo']);
        }

        return $query
            ->orderBy('id_estatus_vacante', 'ASC')
            ->get();
    }
}

?>