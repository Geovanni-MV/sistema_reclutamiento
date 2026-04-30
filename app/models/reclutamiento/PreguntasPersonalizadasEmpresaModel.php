<?php
namespace App\Models\Reclutamiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class PreguntasPersonalizadasEmpresaModel extends Model {
    const TABLE_NAME = "reclutamiento.preguntas_personalizadas_empresas";
    protected $table = "reclutamiento.preguntas_personalizadas_empresas";
    protected $primaryKey = "id_pregunta_personalizada";
    public $timestamps = false;

    public static function consultarPregPersoXEmpresa($id_empresa){
        return self::query()
            ->leftJoin('reclutamiento.tipos_campos as t', 'reclutamiento.preguntas_personalizadas_empresas.id_tipo_respuesta', '=', 't.id_tipo_campo')
            ->where('id_empresa', $id_empresa)
            ->where('reclutamiento.preguntas_personalizadas_empresas.activo', '1')
            ->select('reclutamiento.preguntas_personalizadas_empresas.*', 't.nombre_tipo_campo', 't.tipo_campo_html')
            ->orderBy('orden', 'ASC')
            ->get();
    }
}

?>