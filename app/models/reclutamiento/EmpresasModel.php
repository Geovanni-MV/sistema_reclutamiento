<?php
namespace App\Models\Reclutamiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class EmpresasModel extends Model {
    const TABLE_NAME = "reclutamiento.empresas";
    protected $table = "reclutamiento.empresas";
    protected $primaryKey = "id_empresa";
    public $timestamps = false;
    protected $fillable = [
        'nombre_empresa',
        'fecha_registro',
        'fecha_actualizacion',
        'activo'
    ];
    
    public static function obtenerDatos(array $filtros = []){
        $query = Self::query();
        //FILTROS
        if (
            isset($filtros['buscador']) &&
            trim($filtros['buscador']) !== ''
        ) {

            $query->where(
                'nombre_empresa',
                'ILIKE',
                '%' . trim($filtros['buscador']) . '%'
            );

        }

        if(isset($filtros['activo'])){
            if(!empty($filtros['activo'])){
                $query->where('activo', $filtros['activo']);
            }
        }

        return $query
            ->orderBy('id_empresa', 'ASC')
            ->get();
    }

    public static function registrarActualizarEmpresa($id_empresa, $nombre_empresa){
        $resultado = DB::select('SELECT * FROM reclutamiento.registrar_actualizar_empresa(?, ?)', 
        [
            $id_empresa,
            $nombre_empresa
        ]);

        return $resultado[0];
    }

    public static function obtenerDatosParaFormulario($id_empresa){
        $query = Self::query();
        return $query->where('id_empresa', $id_empresa)
            ->select('nombre_empresa', 'img_logo_url')
            ->first();
    }
}

?>