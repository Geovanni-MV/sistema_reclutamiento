<?php
namespace App\Models\Catalogos;
use Illuminate\Database\Eloquent\Model;

class ModalidadesModel extends Model {

    const TABLE_NAME = "catalogos.modalidades";
    protected $table = "catalogos.modalidades";
    protected $primaryKey = "id_modalidad";
    public $timestamps = false;

    public static function obtenerDatos(array $filtros = []){
        $query = Self::query();
        if(isset($filtros['activo'])){
            if(!empty($filtros['activo'])){
                $query->where('activo', $filtros['activo']);
            }
        }
        return $query
            ->orderBy('id_modalidad', 'ASC')
            ->get();
    }
}

?>