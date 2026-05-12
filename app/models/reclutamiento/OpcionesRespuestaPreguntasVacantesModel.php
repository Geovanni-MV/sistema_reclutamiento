<?php
namespace App\Models\Reclutamiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class OpcionesRespuestaPreguntasVacantesModel extends Model {
    const TABLE_NAME = "reclutamiento.opciones_respuesta_preguntas_vacante";
    protected $table = 'reclutamiento.opciones_respuesta_preguntas_vacante';
    // Eloquent busca "id" por defecto, hay que decirle el nombre real:
    protected $primaryKey = 'id_opcion_respuesta_vacante'; 
    
    protected $fillable = [
        'id_pregunta_personalizada_vacante',
        'nombre_opcion',
        'valor',
        'orden',
        'activo'
    ];
    public $timestamps = false;


}

?>