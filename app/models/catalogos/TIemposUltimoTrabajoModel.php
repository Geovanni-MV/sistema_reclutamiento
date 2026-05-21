<?php
namespace App\Models\Catalogos;
use Illuminate\Database\Eloquent\Model;

class TIemposUltimoTrabajoModel extends Model {
    const TABLE_NAME = "catalogos.tiempos_ultimo_trabajo";
    protected $table = "catalogos.tiempos_ultimo_trabajo";
    protected $primaryKey = "id_tiempo_ultimo_trabajo";
    protected $fillable = [
        'nombre_tiempo_ultimo_trabajo',
        'descripcion',
        'fecha_registro',
        'fecha_actualizacion',
        'activo'
    ];
    public $timestamps = false;

    public static function obtenerDatos(array $filtros = []){
        $query = Self::query();

        if(isset($filtros['activo'])){
            if(!empty($filtros['activo'])){
                $query->where('activo', $filtros['activo']);
            }
        }

        return $query
            ->orderBy('id_tiempo_ultimo_trbajo', 'ASC')
            ->get();
    }

    public static function datosPaginados(array $paginacion = [], array $filtros = [])
    {
        $query = self::query();
        // FILTROS
        if (
            isset($filtros['buscador']) &&
            trim($filtros['buscador']) !== ''
        ) {

            $query->where(
                'nombre_genero',
                'ILIKE',
                '%' . trim($filtros['buscador']) . '%'
            );

        }

        if(isset($filtros['activo'])){
            $query->where('activo', $filtros['activo']);
        }

        // PAGINACIÓN
        if(
            isset($paginacion['pagina']) &&
            isset($paginacion['limite']) &&
            isset($paginacion['offset'])
        ){
            $query->offset($paginacion['offset'])
                ->limit($paginacion['limite']);
        }

        return $query
            ->orderBy('id_tiempo_ultimo_trabajo', 'ASC')
            ->get();
    }
}

?>