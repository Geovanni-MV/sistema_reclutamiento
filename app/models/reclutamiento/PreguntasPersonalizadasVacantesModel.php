<?php
namespace App\Models\Reclutamiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class PreguntasPersonalizadasVacantesModel extends Model {
    const TABLE_NAME = "reclutamiento.preguntas_personalizadas_vacantes";
    protected $table = 'reclutamiento.preguntas_personalizadas_vacantes';
    // Eloquent busca "id" por defecto, hay que decirle el nombre real:
    protected $primaryKey = 'id_pregunta_personalizada_vacante'; 
    
    protected $fillable = [
        'id_vacante',
        'titulo_pregunta',
        'descripcion',
        'placeholder',
        'id_tipo_campo',
        'id_condicional',
        'valor_esperado_condicional', // Asegúrate que esté igual que en la DB
        'respuesta_requerida',
        'orden',
        'activo'
    ];
    public $timestamps = false;

    public function opciones_respuesta()
    {
        return $this->hasMany(
            OpcionesRespuestaPreguntasVacantesModel::class,
            'id_pregunta_personalizada_vacante',
            'id_pregunta_personalizada_vacante'
        )
        ->select(
            'id_opcion_respuesta_vacante',
            'id_pregunta_personalizada_vacante',
            'nombre_opcion',
            'valor'
        )
        ->orderBy('orden', 'ASC');
    }
    
    public static function consultarPregPersoXEmpresa($id_vacante)
    {
        return self::query()
            ->with('opciones_respuesta')
            ->leftJoin(
                'reclutamiento.tipos_campos as t',
                'reclutamiento.preguntas_personalizadas_vacantes.id_tipo_campo',
                '=',
                't.id_tipo_campo'
            )
            ->where('reclutamiento.preguntas_personalizadas_vacantes.id_vacante', $id_vacante)
            ->where('reclutamiento.preguntas_personalizadas_vacantes.activo', '1')
            ->select(
                'reclutamiento.preguntas_personalizadas_vacantes.*',
                't.nombre_tipo_campo'
            )
            ->orderBy('reclutamiento.preguntas_personalizadas_vacantes.orden', 'ASC')
            ->get();
    }

}

?>