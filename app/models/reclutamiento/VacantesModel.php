<?php
namespace App\Models\Reclutamiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class VacantesModel extends Model {
    const TABLE_NAME = "reclutamiento.vacantes";
    protected $table = "reclutamiento.vacantes";
    protected $primaryKey = "id_vacante";
    public $timestamps = false;

    public static function registrarActualizarVacante($id_vacante, $id_empresa, $nombre_vacante, $descripcion, $dias_entrevista, $horario_entrevista, $ubicacion_municipio, $ubicacion_colonia, $referencia_ubicacion, $direccion, $id_modalidad, $id_tipo_jornada, $id_tipo_turno, $dias_jornada, $horario_jornada, $sueldo_semanal, $sueldo_quincenal, $sueldo_mensual, $numero_vacantes_disponibles, $edad_minima, $edad_maxima, $id_genero_admitido, $id_escolaridad_min, $id_escolaridad_max, $requiere_carta_laboral, $requiere_carta_recomendacion, $requiere_rfc, $requiere_nss){
        $resultado = DB::select('SELECT * FROM reclutamiento.registrar_actualizar_vacante(
          ?::INT,
          ?::INT,
          ?::VARCHAR,
          ?::TEXT,
          ?::VARCHAR,
          ?::VARCHAR,
          ?::VARCHAR,
          ?::VARCHAR,
          ?::VARCHAR,
          ?::TEXT,
          ?::INT,
          ?::INT,
          ?::INT,
          ?::VARCHAR,
          ?::VARCHAR,
          ?::NUMERIC(10,2),
          ?::NUMERIC(10,2),
          ?::NUMERIC(10,2),
          ?::INT,
          ?::INT,
          ?::INT,
          ?::INT,
          ?::INT,
          ?::INT,
          ?::SMALLINT,
          ?::SMALLINT,
          ?::SMALLINT,
          ?::SMALLINT
        );', 
        [
            $id_vacante, $id_empresa, $nombre_vacante, $descripcion, $dias_entrevista, $horario_entrevista, $ubicacion_municipio, $ubicacion_colonia, $referencia_ubicacion, $direccion, $id_modalidad, $id_tipo_jornada, $id_tipo_turno, $dias_jornada, $horario_jornada, $sueldo_semanal, $sueldo_quincenal, $sueldo_mensual, $numero_vacantes_disponibles, $edad_minima, $edad_maxima, $id_genero_admitido, $id_escolaridad_min, $id_escolaridad_max, $requiere_carta_laboral, $requiere_carta_recomendacion, $requiere_rfc, $requiere_nss
        ]);

        return $resultado[0];
    }

}

?>