<?php
namespace App\Models\Reclutamiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class TiposCondicionalesModel extends Model {
    const TABLE_NAME = "reclutamiento.tipos_condicionales";
    protected $table = "reclutamiento.tipos_condicionales";
    protected $primaryKey = "id_tipo_condicional";
    public $timestamps = false;

    public static function obtenerDatos(array $filtros = [])
    {
        $query = self::query();

        if(isset($filtros['activo'])){
            $query->where('activo', $filtros['activo']);
        }
        return $query
            ->select('id_tipo_condicional', 'nombre_condicional')
            ->orderBy('id_tipo_condicional', 'ASC')
            ->get();
    }
}

?>