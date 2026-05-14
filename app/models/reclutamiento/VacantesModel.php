<?php
namespace App\Models\Reclutamiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class VacantesModel extends Model {
    const TABLE_NAME = "reclutamiento.vacantes";
    protected $table = "reclutamiento.vacantes";
    protected $primaryKey = "id_vacante";
    public $timestamps = false;

    public static function consultarVacantes(){
        return self::query()
            ->leftJoin('reclutamiento.empresas AS re', 'reclutamiento.vacantes.id_empresa', '=', 're.id_empresa')
            ->leftJoin('catalogos.modalidades AS cm', 'reclutamiento.vacantes.id_modalidad', '=', 'cm.id_modalidad')
            ->leftJoin('catalogos.tipos_jornada AS ctj', 'reclutamiento.vacantes.id_tipo_jornada', '=', 'ctj.id_tipo_jornada')
            ->leftJoin('catalogos.tipos_turno AS ctt', 'reclutamiento.vacantes.id_tipo_turno', '=', 'ctt.id_tipo_turno')
            ->leftJoin('catalogos.generos AS cg', 'reclutamiento.vacantes.id_genero_admitido', '=', 'cg.id_genero')
            ->leftJoin('catalogos.escolaridades AS cemin', 'reclutamiento.vacantes.id_escolaridad_min', '=', 'cemin.id_escolaridad')
            ->leftJoin('catalogos.escolaridades AS cemax', 'reclutamiento.vacantes.id_escolaridad_max', '=', 'cemax.id_escolaridad')
            ->leftJoin('catalogos.estatus_vacante AS cev', 'reclutamiento.vacantes.id_estatus_vacante', '=', 'cev.id_estatus_vacante')
            ->select(
                'reclutamiento.vacantes.*',
                'cm.nombre_modalidad AS tipo_modalidad',
                'ctj.nombre_tipo_jornada AS tipo_jornada',
                'ctt.nombre_tipo_turno AS tipo_turno',
                'cg.nombre_genero AS genero_admitido',
                'cemin.nombre_escolaridad AS escolaridad_minima',
                'cemax.nombre_escolaridad AS escolaridad_maxima',
                'cev.nombre_estatus_vacante AS estatus_vacante'
            )
            ->orderBy('id_vacante')
            ->get();
    }

    public static function obtenerDatosParaFormulario(int $id_empresa, int $id_vacante, int $id_estatus_vacante = 0){

        $resultado = DB::select('select * from reclutamiento.datos_vacante_candidato(?, ?, ?)', [$id_empresa, $id_vacante, $id_estatus_vacante]);
        
        return (isset($resultado[0])) ? $resultado[0] : [] ;
    }

    public static function registrarActualizarVacante(
        $id_vacante,
        $id_empresa,
        $nombre_vacante,
        $descripcion,
        $dias_entrevista,
        $horario_entrevista,
        $ubicacion_municipio,
        $ubicacion_colonia,
        $referencia_ubicacion,
        $direccion,
        $id_modalidad,
        $id_tipo_jornada,
        $id_tipo_turno,
        $tiene_turno_matutino,
        $horario_matutino,
        $comentario_extra_horario_matutino,
        $tiene_turno_vespertino,
        $horario_vespertino,
        $comentario_extra_horario_vespertino,
        $tiene_turno_nocturno,
        $horario_nocturno,
        $comentario_extra_horario_nocturno,
        $dias_jornada,
        $sueldo_semanal,
        $sueldo_quincenal,
        $sueldo_mensual,
        $numero_vacantes_disponibles,
        $edad_minima,
        $edad_maxima,
        $id_genero_admitido,
        $id_escolaridad_min,
        $id_escolaridad_max,
        $requiere_carta_laboral,
        $requiere_carta_recomendacion,
        $requiere_rfc,
        $requiere_nss
    ) {
        $resultado = DB::select('
            SELECT * FROM reclutamiento.registrar_actualizar_vacante(
                ?::INT,
                ?::INT,
                ?::VARCHAR(150),
                ?::TEXT,
                ?::VARCHAR(150),
                ?::VARCHAR(150),
                ?::VARCHAR(150),
                ?::VARCHAR(150),
                ?::VARCHAR(150),
                ?::TEXT,
                ?::INT,
                ?::INT,
                ?::INT,
                ?::SMALLINT,
                ?::VARCHAR(150),
                ?::TEXT,
                ?::SMALLINT,
                ?::VARCHAR(150),
                ?::TEXT,
                ?::SMALLINT,
                ?::VARCHAR(150),
                ?::TEXT,
                ?::VARCHAR(150),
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
            );
        ', [
            $id_vacante,
            $id_empresa,
            $nombre_vacante,
            $descripcion,
            $dias_entrevista,
            $horario_entrevista,
            $ubicacion_municipio,
            $ubicacion_colonia,
            $referencia_ubicacion,
            $direccion,
            $id_modalidad,
            $id_tipo_jornada,
            $id_tipo_turno,
            $tiene_turno_matutino,
            $horario_matutino,
            $comentario_extra_horario_matutino,
            $tiene_turno_vespertino,
            $horario_vespertino,
            $comentario_extra_horario_vespertino,
            $tiene_turno_nocturno,
            $horario_nocturno,
            $comentario_extra_horario_nocturno,
            $dias_jornada,
            $sueldo_semanal,
            $sueldo_quincenal,
            $sueldo_mensual,
            $numero_vacantes_disponibles,
            $edad_minima,
            $edad_maxima,
            $id_genero_admitido,
            $id_escolaridad_min,
            $id_escolaridad_max,
            $requiere_carta_laboral,
            $requiere_carta_recomendacion,
            $requiere_rfc,
            $requiere_nss
        ]);

        return $resultado[0] ?? null;
    }

}

?>