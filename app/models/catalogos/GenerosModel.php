<?php
namespace App\Models\Catalogos;
use Illuminate\Database\Eloquent\Model;

class GenerosModel extends Model {
    const TABLE_NAME = "catalogos.generos";
    protected $table = "catalogos.generos";
    protected $primaryKey = "id_genero";
    public $timestamps = false;

    public static function obtenerDatos(array $filtros = []){
        $query = Self::query();

        if(isset($filtros['activo'])){
            if(!empty($filtros['activo'])){
                $query->where('activo', $filtros['activo']);
            }
        }

        return $query
            ->orderBy('id_genero', 'ASC')
            ->get();
    }
}

?>