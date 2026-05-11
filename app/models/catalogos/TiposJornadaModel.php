<?php
namespace App\Models\Catalogos;
use Illuminate\Database\Eloquent\Model;

class TiposJornadaModel extends Model {
    const TABLE_NAME = "catalogos.tipos_jornada";
    protected $table = "catalogos.tipos_jornada";
    protected $primaryKey = "id_tipo_jornada";
    public $timestamps = false;

    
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
}

?>