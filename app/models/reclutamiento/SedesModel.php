<?php
namespace App\Models\Reclutamiento;
use Illuminate\Database\Eloquent\Model;

class SedesModel extends Model {
    const TABLE_NAME = "reclutamiento.sedes";
    protected $table = "reclutamiento.sedes";
    protected $primaryKey = "id_sede";
    protected $fillable = [
        'id_empresa',
        'nombre_sede',
        'direccion',
        'colonia',
        'municipio',
        'estado',
        'codigo_postal',
        'referencia_ubicacion',
        'latitud',
        'longitud',
        'admite_entrevistas',
        'fecha_registro',
        'fecha_actualizacion',
        'activo'
    ];
    public $timestamps = false;

    /*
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
    }*/

    public static function obtenerDatos(array $filtros = [])
    {
        $query = self::query();
        // FILTROS
        if (
            isset($filtros['buscador']) &&
            trim($filtros['buscador']) !== ''
        ) {

            $query->where(
                'nombre_sede',
                'ILIKE',
                '%' . trim($filtros['buscador']) . '%'
            );

        }

        if(isset($filtros['activo'])){
            $query->where('activo', $filtros['activo']);
        }

        return $query
            ->leftJoin('reclutamiento.empresas AS re', 're.id_empresa', '=', 'reclutamiento.sedes.id_empresa')
            ->select('reclutamiento.sedes.*', 're.nombre_empresa')
            ->orderBy('id_sede', 'ASC')
            ->get();
    }

    
}

?>