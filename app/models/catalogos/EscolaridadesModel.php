<?php
namespace App\Models\Catalogos;
use Illuminate\Database\Eloquent\Model;

class EscolaridadesModel extends Model {
    const TABLE_NAME = "catalogos.escolaridades";
    protected $table = "catalogos.escolaridades";
    protected $primaryKey = "id_escolaridad";
    public $timestamps = false;

    public static function obtenerDatos(array $filtros = []){
        $query = Self::query();

        if(isset($filtros['pagina'])){
            if(!empty($filtros['pagina'])){
                $query->where('pagina', $filtros['pagina']);
            }
        }

        if(isset($filtros['limite'])){
            if(!empty($filtros['limite'])){
                $query->where('limite', $filtros['limite']);
            }
        }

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
        
        if(isset($filtros['buscar'])){
            if(!empty($filtros['buscar'])){
                $query->where('buscar', $filtros['buscar']);
            }
        }

        return $query
            ->orderBy('id_escolaridad', 'ASC')
            ->get();
    }
}

?>