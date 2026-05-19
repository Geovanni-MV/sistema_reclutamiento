<?php
namespace App\Models\Catalogos;
use Illuminate\Database\Eloquent\Model;

class EscolaridadesModel extends Model {
    const TABLE_NAME = "catalogos.escolaridades";
    protected $table = "catalogos.escolaridades";
    protected $primaryKey = "id_escolaridad";
    public $timestamps = false;

    protected $fillable = [
        'nombre_escolaridad',
        'descripcion',
        'activo',
        'fecha_actualizacion'
    ];

    public static function obtenerDatos(array $filtros = []){
        $query = Self::query();

        if(isset($filtros['id_escolaridad'])){
            if(!empty($filtros['id_escolaridad'])){
                $query->where('id_escolaridad', $filtros['id_escolaridad']);
            }
        }

        if(isset($filtros['activo'])){
            if(!empty($filtros['activo'])){
                $query->where('activo', $filtros['activo']);
            }
        }

        return $query
            ->orderBy('id_escolaridad', 'ASC')
            ->get();
    }

    public static function datosPaginados(array $paginacion = []){
        $query = Self::query();
        if(isset($paginacion['pagina']) && isset($paginacion['limite']) && isset($paginacion['offset'])){
            $query->offset($paginacion['offset'])
                ->limit($paginacion['limite']);
        }
        return $query->orderBy("id_escolaridad", "ASC")->get();
    }
}

?>