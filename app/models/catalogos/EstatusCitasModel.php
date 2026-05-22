<?php
namespace App\Models\Catalogos;
use Illuminate\Database\Eloquent\Model;

class EstatusCitasModel extends Model {
    const TABLE_NAME = "catalogos.estatus_citas";
    protected $table = "catalogos.estatus_citas";
    protected $primaryKey = "id_estatus_cita";
    protected $fillable = [
        'nombre_estatus_cita',
        'descripcion',
        'orden',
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
            ->orderBy('id_estatus_cita', 'ASC')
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
                'nombre_estatus_cita',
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
            ->orderBy('id_estatus_cita', 'ASC')
            ->get();
    }
}

?>