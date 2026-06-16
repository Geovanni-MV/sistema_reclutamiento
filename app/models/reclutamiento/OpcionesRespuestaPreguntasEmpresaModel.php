<?php
namespace App\Models\Reclutamiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class OpcionesRespuestaPreguntasEmpresaModel extends Model {
    const TABLE_NAME = "reclutamiento.opciones_respuesta_preguntas_empresa";
    protected $table = 'reclutamiento.opciones_respuesta_preguntas_empresa';
    // Eloquent busca "id" por defecto, hay que decirle el nombre real:
    protected $primaryKey = 'id_opcion_respuesta_empresa'; 
    
    protected $fillable = [
        'id_pregunta_personalizada_empresa',
        'nombre_opcion',
        'es_valor_esperado',
        'orden',
        'activo'
    ];
    public $timestamps = false;


}

?>