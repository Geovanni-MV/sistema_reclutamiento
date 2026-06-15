<?php
namespace App\Models\Reclutamiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class TiposCamposModel extends Model {
    const TABLE_NAME = "reclutamiento.tipos_campos";
    protected $table = "reclutamiento.tipos_campos";
    protected $primaryKey = "id_tipo_campo";
    public $timestamps = false;

    public static function obtenerDatos(array $filtros = [])
    {
        $query = self::query();

        if(isset($filtros['activo'])){
            $query->where('activo', $filtros['activo']);
        }
        return $query
            ->select('id_tipo_campo', 'nombre_tipo_campo', 'requiere_opciones')
            ->orderBy('id_tipo_campo', 'ASC')
            ->get();
    }
}

?>