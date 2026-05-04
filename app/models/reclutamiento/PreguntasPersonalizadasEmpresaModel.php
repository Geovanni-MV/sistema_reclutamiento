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

    public static function guardarPreguntasEmpresa($id_empresa, array $preguntas){
        return Capsule::connection()->transaction(function() use ($id_empresa, $preguntas){
            foreach($preguntas as $pregunta){
                $datos_pregunta = [];
                $id_pregunta = (isset($pregunta['id_pregunta_personalizada'])) ? $pregunta['id_pregunta_personalizada'] : 0;
                $id_tipo_respuesta = (isset($pregunta['id_tipo_respuesta'])) ? $pregunta['id_tipo_respuesta'] : 0;
                
                if($id_pregunta == 0){
                    $ultimo_orden = PreguntasPersonalizadasEmpresaModel::where('id_empresa', $id_empresa)
                        ->orderBy('orden', 'desc')
                        ->select('orden')
                        ->first();
                    $siguiente_orden = ((int) $ultimo_orden) + 1;
                    $titulo_pregunta = trim($pregunta['titulo_pregunta']) ?? '';
                    $descripcion = trim($pregunta['descripcion']) ?? '';
                    $placeholder = trim($pregunta['placeholder']) ?? '';
                    $id_tipo_campo = $pregunta['id_tipo_campo'] ?? 0;
                    $id_condicional = $pregunta['id_condicional'] ?? 0;
                    $valor_esperado_condicion = $pregunta['valor_esperado_condicion'] ?? 0;
                    $respuesta_requerida = $pregunta['respuesta_requerida'] ?? 0;
                    $datos_pregunta =  [
                        'titulo_pregunta' => $titulo_pregunta,
                        'descripcion' => $pdescripcion,
                        'placeholder' => $placeholder,
                        'id_tipo_campo' => $id_tipo_campo,
                        'id_condicional' => $id_condicional,
                        'valor_esperado_condicion' => $valor_esperado_condicion,
                        'respuesta_requerida' => $respuesta_requerida,
                        'orden' => $siguiente_orden
                    ];
                    $pregunta = PreguntasPersonalizadasEmpresaModel::create([]);
                }else{
                    $pregunta = PreguntasPersonalizadasEmpresaModel::where('id_pregunta_personalizada', $id_pregunta)->first();
                    if(!empty($pregunta)){
                        $pregunta->update([]);
                    }
                }

                if(in_array($id_tipo_respuesta, [5,6,7], true)){
                    $id_opciones_actuales = [];
                    foreach(($pregunta['opciones_respuesta']) as $opcion_pregunta => $index){
                        $opcion = OpcionRespuestaPreguntaEmpresa::updateOrCreate([],[]);
                    }
                }
            }

            return [
                'estatus' =>  1,
                'mensaje' =>  'Preguntas guardadas correctamente'
            ];
        });
    }
}

?>