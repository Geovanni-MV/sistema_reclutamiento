<?php
namespace App\Models\Reclutamiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class PreguntasPersonalizadasEmpresaModel extends Model {
    const TABLE_NAME = "reclutamiento.preguntas_personalizadas_empresas";
    protected $table = 'reclutamiento.preguntas_personalizadas_empresas';
    // Eloquent busca "id" por defecto, hay que decirle el nombre real:
    protected $primaryKey = 'id_pregunta_personalizada_empresa'; 
    
    protected $fillable = [
        'id_empresa',
        'titulo_pregunta',
        'descripcion',
        'placeholder',
        'id_tipo_campo',
        'id_condicional',
        'valor_esperado_condicional',
        'respuesta_requerida',
        'orden',
        'activo'
    ];
    public $timestamps = false;

    public function opciones_respuesta()
    {
        return $this->hasMany(
            OpcionesRespuestaPreguntasEmpresaModel::class,
            'id_pregunta_personalizada_empresa',
            'id_pregunta_personalizada_empresa'
        )
        ->select(
            'id_opcion_respuesta_empresa',
            'id_pregunta_personalizada_empresa',
            'nombre_opcion'
        )
        ->orderBy('id_opcion_respuesta_empresa', 'ASC');
    }
    
    public static function consultarPregPersoXEmpresa($id_empresa)
    {
        return self::query()
            ->with('opciones_respuesta')
            ->leftJoin(
                'reclutamiento.tipos_campos as t',
                'reclutamiento.preguntas_personalizadas_empresas.id_tipo_campo',
                '=',
                't.id_tipo_campo'
            )
            ->where('reclutamiento.preguntas_personalizadas_empresas.id_empresa', $id_empresa)
            ->where('reclutamiento.preguntas_personalizadas_empresas.activo', '1')
            ->select(
                'reclutamiento.preguntas_personalizadas_empresas.*',
                't.nombre_tipo_campo',
                't.tipo_campo_html',
                't.requiere_opciones'
            )
            ->orderBy('reclutamiento.preguntas_personalizadas_empresas.id_pregunta_personalizada_empresa', 'ASC')
            ->get();
    }

}

?>