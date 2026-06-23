<?php
namespace App\Models\Reclutamiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class PreguntasPersonalizadasModel extends Model {
    const TABLE_NAME = "reclutamiento.preguntas_personalizadas";
    protected $table = 'reclutamiento.preguntas_personalizadas';
    // Eloquent busca "id" por defecto, hay que decirle el nombre real:
    protected $primaryKey = 'id_pregunta_personalizada'; 
    
    protected $fillable = [
        'id_entidad',
        'tipo_entidad',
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
            OpcionesRespuestaPreguntasModel::class,
            'id_pregunta_personalizada',
            'id_pregunta_personalizada'
        )
        ->select(
            'id_opcion_respuesta',
            'id_pregunta_personalizada',
            'nombre_opcion',
            'es_valor_esperado',
            'activo'
        )
        ->orderBy('id_opcion_respuesta', 'ASC');
    }
    public function opcionesRespuestaFormulario()
    {
        return $this->hasMany(
            OpcionesRespuestaPreguntasModel::class,
            'id_pregunta_personalizada',
            'id_pregunta_personalizada'
        )
        ->select(
            'id_opcion_respuesta',
            'id_pregunta_personalizada',
            'nombre_opcion',
        )
        ->orderBy('id_opcion_respuesta', 'ASC');
    }
    
    public static function obtenerDatosXEntidad($filtros)
    {
        return self::query()
            ->with('opciones_respuesta')
            ->leftJoin(
                'reclutamiento.tipos_campos as t',
                'reclutamiento.preguntas_personalizadas.id_tipo_campo',
                '=',
                't.id_tipo_campo'
            )
            ->where('reclutamiento.preguntas_personalizadas.id_entidad', $filtros['id_entidad'])
            ->where('reclutamiento.preguntas_personalizadas.tipo_entidad', $filtros['tipo_entidad'])
            ->select(
                'reclutamiento.preguntas_personalizadas.*',
                't.nombre_tipo_campo',
                't.tipo_campo_html',
                't.requiere_opciones'
            )
            ->orderBy('reclutamiento.preguntas_personalizadas.id_pregunta_personalizada', 'ASC')
            ->get();
    }
    public static function obtenerDatosXEntidadFormulario($filtros)
    {
        return self::query()
            ->with('opcionesRespuestaFormulario')
            ->leftJoin(
                'reclutamiento.tipos_campos as t',
                'reclutamiento.preguntas_personalizadas.id_tipo_campo',
                '=',
                't.id_tipo_campo'
            )
            ->where('reclutamiento.preguntas_personalizadas.id_entidad', $filtros['id_entidad'])
            ->where('reclutamiento.preguntas_personalizadas.tipo_entidad', $filtros['tipo_entidad'])
            ->select(
                'reclutamiento.preguntas_personalizadas.id_pregunta_personalizada',
                'reclutamiento.preguntas_personalizadas.id_entidad',
                'reclutamiento.preguntas_personalizadas.titulo_pregunta',
                'reclutamiento.preguntas_personalizadas.descripcion',
                'reclutamiento.preguntas_personalizadas.placeholder',
                'reclutamiento.preguntas_personalizadas.id_tipo_campo',
                't.tipo_campo_html',
                't.requiere_opciones',
            )
            ->orderBy('reclutamiento.preguntas_personalizadas.id_pregunta_personalizada', 'ASC')
            ->get();
    }


}

?>