<?php
namespace App\Models\Catalogos;
use Illuminate\Database\Eloquent\Model;

class TiposJornadaModel extends Model {
    const TABLE_NAME = "catalogos.tipos_jornada";
    protected $table = "catalogos.tipos_jornada";
    protected $primaryKey = "id_tipo_jornada";
    public $timestamps = false;

    protected $fillable = [
        'nombre_tipo_jornada',
        'descripcion',
        'fecha_registro',
        'fecha_actualizacion',
        'activo'
    ];
    
    public static function obtenerDatos(array $filtros = []){
        $query = Self::query();

        if(isset($filtros['activo'])){
            if(!empty($filtros['activo'])){
                $query->where('activo', $filtros['activo']);
            }
        }

        return $query
            ->orderBy('id_tipo_jornada', 'ASC')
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
                'nombre_tipo_jornada',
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
            ->orderBy('id_tipo_jornada', 'ASC')
            ->get();
    }
}

?>