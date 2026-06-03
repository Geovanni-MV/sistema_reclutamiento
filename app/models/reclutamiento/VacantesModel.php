<?php
namespace App\Models\Reclutamiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\capsule\Manager as DB;

class VacantesModel extends Model {
    const TABLE_NAME = "reclutamiento.vacantes";
    protected $table = "reclutamiento.vacantes";
    protected $primaryKey = "id_vacante";
    public $timestamps = false;

    protected $fillable = [
        //Relacion con Empresas
        'id_empresa',
        'id_sede',
        //Datos informativos de la vacante parael candidato
        'nombre_vacante',
        'descripcion',
        'dias_entrevista',
        'horario_entrevista',
        'direccion_emtrevista',
        'referencia_ubicacion',
        'id_modalidad',
        'id_tipo_jornada',
        'id_tipo_turno',
        
        //Gestor de Horarios -- MATUTINO
        'tiene_turno_matutino',
        'horario_matutino',
        'comentario_extra_horario_matutino',
        //Gestor de Horarios -- VESPERTINO
        'tiene_turno_vespertino',
        'horario_vespertino',
        'comentario_extra_horario_vespertino',
        //Gestor de Horarios -- NOCTURNO
        'tiene_turno_nocturno',
        'horario_nocturno',
        'comentario_extra_horario_nocturno',

        'fecha_registro',
        'fecha_actualizacion',
        'activo'
    ];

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

}

?>