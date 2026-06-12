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
        if (isset($filtros['buscador']) && trim($filtros['buscador']) !== '') {
            $query->where(
                'nombre_sede',
                'ILIKE',
                '%' . trim($filtros['buscador']) . '%'
            );
        }

        if(isset($filtros['id_empresa']) && $filtros['id_empresa']){
            
            if(is_numeric($filtros['id_empresa'])){
                $query->where('id_empresa', $filtros['id_empresa']);
            }else if(is_array($filtros['id_empresa'])){
                $query->whereIn('id_empresa', $filtros['id_empresa']);
            }
        }

        if(isset($filtros['activo'])){
            $query->where('activo', $filtros['activo']);
        }
        if(isset($filtros['admite_entrevistas'])){
            $query->where('admite_entrevistas', $filtros['admite_entrevistas']);
        }

        return $query
            ->with('empresaSede:id_empresa,nombre_empresa')
            ->orderBy('id_sede', 'ASC')
            ->get();
    }

    public function empresaSede(){
        return $this->belongsTo(EmpresasModel::class,'id_empresa', 'id_empresa');
    }

    
}

?>