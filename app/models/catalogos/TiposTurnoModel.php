<?php
namespace App\Models\Catalogos;
use Illuminate\Database\Eloquent\Model;

class TiposTurnoModel extends Model {

    const TABLE_NAME = "catalogos.tipos_turno";
    protected $table = "catalogos.tipos_turno";
    protected $primaryKey = "id_tipo_turno";
    public $timestamps = false;

    public static function obtenerDatos(array $filtros = []){
        $query = Self::query();
        if(isset($filtros['activo'])){
            if(!empty($filtros['activo'])){
                $query->where('activo', $filtros['activo']);
            }
        }
        return $query
            ->orderBy('id_tipo_turno', 'ASC')
            ->get();
    }
}

?>