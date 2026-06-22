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
        //Datos informativos de la vacante parael candidato
        'nombre_vacante',
        'descripcion',
        //Dias de entrevista
        'lunes_dia_entrevista',
        'martes_dia_entrevista',
        'miercoles_dia_entrevista',
        'jueves_dia_entrevista',
        'viernes_dia_entrevista',
        'sabado_dia_entrevista',
        'domingo_dia_entrevista',

        'horario_entrevista',
        'id_sede_entrevista',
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
        //Dias de Jornada
        'lunes_dia_jornada',
        'martes_dia_jornada',
        'miercoles_dia_jornada',
        'jueves_dia_jornada',
        'viernes_dia_jornada',
        'sabado_dia_jornada',
        'domingo_dia_jornada',
        //Sueldos
        'sueldo_semanal',
        'sueldo_quincenal',
        'sueldo_mensual',
        'detalles_bonos_extras',
        //Validaciones de datos
        'edad_minima',
        'edad_maxima',
        'id_genero_admitido',
        'id_escolaridad_min',
        'id_escolaridad_max',
        'requiere_carta_laboral',
        'requiere_carta_recomendacion',
        'requiere_rfc',
        'requiere_nss',
        //Estatus de Vacante
        'id_estatus_vacante',
        //Control de cambios
        'fecha_registro',
        'fecha_actualizacion',
        'activo'
    ];

    public static function obtenerDatos(array $filtros = [])
    {
        $query = self::query();
        //BUSCAR POR MEDIO DEL NOMBRE
        if(isset($filtros['buscador']) && trim($filtros['buscador']) !== ''){
            $query->where('nombre_vacante', 'ILIKE', '%'.trim($filtros['buscador']).'%');
        }
        //BUSCAR POR ESTATUS DE VACANTE
        if(isset($filtros['id_estatus_vacante'])){
            if(is_array($filtros['id_estatus_vacante'])){
                $query->whereIn('id_estatus_vacante', $filtros['id_estatus_vacante']);
            }else{
                $query->where('id_estatus_vacante', $filtros['id_estatus_vacante']);
            }
        }
        //BUSCAR POR EMPRESA/s
        if(isset($filtros['id_empresa'])){
            if(is_array($filtros['id_empresa'])){
                $query->whereIn('id_empresa', $filtros['id_empresa']);
            }else{
                $query->where('id_empresa', $filtros['id_empresa']);
            }
        }

        //RELACIONES CON TABLAS FORANEAS
        $query->with([
                'sedesLaburo:id_sede,nombre_sede,direccion,colonia,municipio,estado,codigo_postal,referencia_ubicacion,latitud,longitud',
                'sedeEntrevista:id_sede,nombre_sede,direccion,colonia,municipio,estado,codigo_postal,referencia_ubicacion,latitud,longitud',
                'preguntasVacante',
                'preguntasEmpresa'
            ])
            ->leftJoin('reclutamiento.empresas AS re', 'reclutamiento.vacantes.id_empresa', '=', 're.id_empresa')
            ->leftJoin('catalogos.modalidades AS cm', 'reclutamiento.vacantes.id_modalidad', '=', 'cm.id_modalidad')
            ->leftJoin('catalogos.tipos_jornada AS ctj', 'reclutamiento.vacantes.id_tipo_jornada', '=', 'ctj.id_tipo_jornada')
            ->leftJoin('catalogos.tipos_turno AS ctt', 'reclutamiento.vacantes.id_tipo_turno', '=', 'ctt.id_tipo_turno')
            ->leftJoin('catalogos.generos AS cg', 'reclutamiento.vacantes.id_genero_admitido', '=', 'cg.id_genero')
            ->leftJoin('catalogos.escolaridades AS cemin', 'reclutamiento.vacantes.id_escolaridad_min', '=', 'cemin.id_escolaridad')
            ->leftJoin('catalogos.escolaridades AS cemax', 'reclutamiento.vacantes.id_escolaridad_max', '=', 'cemax.id_escolaridad')
            ->leftJoin('catalogos.estatus_vacantes AS cev', 'reclutamiento.vacantes.id_estatus_vacante', '=', 'cev.id_estatus_vacante')
            ->select(
                'reclutamiento.vacantes.*',
                're.nombre_empresa AS nombre_empresa',
                'cm.nombre_modalidad AS tipo_modalidad',
                'ctj.nombre_tipo_jornada AS tipo_jornada',
                'ctt.nombre_tipo_turno AS tipo_turno',
                'cg.nombre_genero AS genero_admitido',
                'cemin.nombre_escolaridad AS escolaridad_minima',
                'cemax.nombre_escolaridad AS escolaridad_maxima',
                'cev.nombre_estatus_vacante AS estatus_vacante'
            );
            
        return $query->orderBy('reclutamiento.vacantes.id_vacante', 'ASC')
            ->get();
    }

    public static function obtenerDatosVinculados(array $filtros = [])
    {
        return self::query()
            ->from('reclutamiento.vacantes AS rv')
            ->with('sedes')
            ->leftJoin('reclutamiento.empresas AS re', 'rv.id_empresa', '=', 're.id_empresa')
            ->leftJoin('reclutamiento.vacantes_sedes AS rvs', 'rv.id_vacante', '=', 'rvs.id_vacante')
            ->select(
                'rv.id_vacante',
                'rv.nombre_vacante',
                're.nombre_empresa'
            )
            ->selectRaw('COALESCE(SUM(rvs.numero_vacantes_disponibles)) AS total_puestos')
            ->selectRaw('COUNT(DISTINCT rvs.id_sede) AS total_sedes')
            ->where('rv.id_empresa', $filtros['id_empresa'])
            ->groupBy('rv.id_vacante', 'rv.nombre_vacante', 're.nombre_empresa')
            ->orderBy('rv.id_vacante', 'ASC')
            ->get();
    }
    public function sedes()
    {
        return $this->belongsToMany(
            SedesModel::class,
            'reclutamiento.vacantes_sedes',
            'id_vacante',
            'id_sede'
        )
        ->leftJoin('reclutamiento.estatus_vacantes_sedes as revs', 'reclutamiento.vacantes_sedes.id_estatus_vacante_sede', '=', 'revs.id_estatus_vacante_sede')
        ->select('reclutamiento.sedes.*', 'revs.nombre_estatus_vacante_sede', 'revs.color_class')
        ->orderBy('reclutamiento.sedes.id_sede')
        ->withPivot('numero_vacantes_disponibles', 'id_estatus_vacante_sede', 'id_vacante_sede');
    }
    /**
     * Trae sedes de laburo
     */
    public function sedesLaburo()
    {
        return $this->belongsToMany(
            SedesModel::class,
            'reclutamiento.vacantes_sedes',
            'id_vacante',
            'id_sede'
        )
        ->leftJoin('reclutamiento.estatus_vacantes_sedes as revs', 'reclutamiento.vacantes_sedes.id_estatus_vacante_sede', '=', 'revs.id_estatus_vacante_sede')
        ->where('reclutamiento.vacantes_sedes.id_estatus_vacante_sede', '=', EstatusVacantesSedesModel::ABIERTA)
        ->select('reclutamiento.sedes.*', 'revs.nombre_estatus_vacante_sede', 'revs.color_class')
        ->orderBy('reclutamiento.sedes.id_sede')
        ->withPivot('numero_vacantes_disponibles', 'id_estatus_vacante_sede', 'id_vacante_sede');
    }
    /**
     * Trae Preguntas de la vacante
     */
    public function preguntasVacante()
    {
        return $this->hasMany(
            PreguntasPersonalizadasModel::class,
            'id_entidad',
            'id_vacante'
        )
        ->with('opciones_respuesta')
        ->leftJoin('reclutamiento.tipos_campos AS rtc', 'rtc.id_tipo_campo', '=', 'reclutamiento.preguntas_personalizadas.id_tipo_campo')
        ->select(
            'reclutamiento.preguntas_personalizadas.id_pregunta_personalizada',
            'reclutamiento.preguntas_personalizadas.id_entidad',
            'reclutamiento.preguntas_personalizadas.titulo_pregunta',
            'reclutamiento.preguntas_personalizadas.descripcion',
            'reclutamiento.preguntas_personalizadas.placeholder',
            'reclutamiento.preguntas_personalizadas.respuesta_requerida',
            'rtc.nombre_tipo_campo'
        )
        ->where('tipo_entidad', 'vacante')
        ->orderBy('id_pregunta_personalizada');
    }
    public function preguntasEmpresa()
    {
        return $this->hasMany(
            PreguntasPersonalizadasModel::class,
            'id_entidad',
            'id_empresa'
        )
        ->with('opciones_respuesta')
        ->leftJoin('reclutamiento.tipos_campos AS rtc', 'rtc.id_tipo_campo', '=', 'reclutamiento.preguntas_personalizadas.id_tipo_campo')
        ->select(
            'reclutamiento.preguntas_personalizadas.id_pregunta_personalizada',
            'reclutamiento.preguntas_personalizadas.id_entidad',
            'reclutamiento.preguntas_personalizadas.titulo_pregunta',
            'reclutamiento.preguntas_personalizadas.descripcion',
            'reclutamiento.preguntas_personalizadas.placeholder',
            'reclutamiento.preguntas_personalizadas.respuesta_requerida',
            'rtc.nombre_tipo_campo'
        )
        ->where('tipo_entidad', 'empresa')
        ->orderBy('id_pregunta_personalizada');
    }
    /*
    public function sedeLaburo(){
        return $this->belongsTo(SedesModel::class,'id_sede_laburo', 'id_sede');
    }*/
    public function sedeEntrevista(){
        return $this->belongsTo(SedesModel::class,'id_sede_entrevista', 'id_sede');
    }
    /**
     * Funciones para cargar datos necesarios para  el formulario de postulación de candidato
     */
    public function sedesDisponiblesXVacante()
    {
        return $this->belongsToMany(
            SedesModel::class,
            'reclutamiento.vacantes_sedes',
            'id_vacante',
            'id_sede'
        )
        ->leftJoin(
            'reclutamiento.estatus_vacantes_sedes as revs',
            'reclutamiento.vacantes_sedes.id_estatus_vacante_sede',
            '=',
            'revs.id_estatus_vacante_sede'
        )
        ->where(
            'reclutamiento.vacantes_sedes.id_estatus_vacante_sede',
            1
        )
        ->select(
            'reclutamiento.sedes.id_sede',
            'reclutamiento.sedes.nombre_sede'
        )
        ->withPivot(
            'id_vacante_sede'
        );
    }

    public static function obtenerDatosParaFormulario(
        int $id_empresa,
        int $id_vacante,
        int $id_estatus_vacante = 0
    ){
        $vacante = self::query()
            ->from('reclutamiento.vacantes as rv')
            ->with('sedesDisponiblesXVacante')
            ->select(
                'rv.id_vacante',
                'rv.nombre_vacante',
                'rv.descripcion',

                // Entrevista
                'rv.lunes_dia_entrevista',
                'rv.martes_dia_entrevista',
                'rv.miercoles_dia_entrevista',
                'rv.jueves_dia_entrevista',
                'rv.viernes_dia_entrevista',
                'rv.sabado_dia_entrevista',
                'rv.domingo_dia_entrevista',
                'rv.horario_entrevista',

                // Jornada
                'rv.lunes_dia_jornada',
                'rv.martes_dia_jornada',
                'rv.miercoles_dia_jornada',
                'rv.jueves_dia_jornada',
                'rv.viernes_dia_jornada',
                'rv.sabado_dia_jornada',
                'rv.domingo_dia_jornada'
            )
            ->where('rv.id_empresa', $id_empresa)
            ->where('rv.id_vacante', $id_vacante)
            ->where('rv.id_estatus_vacante', $id_estatus_vacante)
            ->first();

        if (!$vacante) {
            return null;
        }

        $diasEntrevista = [];
        $diasJornada = [];

        $dias = [
            'lunes'     => 'Lunes',
            'martes'    => 'Martes',
            'miercoles' => 'Miércoles',
            'jueves'    => 'Jueves',
            'viernes'   => 'Viernes',
            'sabado'    => 'Sábado',
            'domingo'   => 'Domingo',
        ];

        foreach ($dias as $campo => $nombre) {

            if ($vacante->{$campo . '_dia_entrevista'}) {
                $diasEntrevista[] = $nombre;
            }

            if ($vacante->{$campo . '_dia_jornada'}) {
                $diasJornada[] = $nombre;
            }
        }

        $vacante->dias_entrevista = self::formatearDias($diasEntrevista);
        $vacante->dias_jornada = self::formatearDias($diasJornada);

        return $vacante;
    }

    private static function formatearDias(array $dias): string
    {
        $total = count($dias);

        if ($total === 0) {
            return '';
        }

        if ($total === 1) {
            return $dias[0];
        }

        if ($total === 2) {
            return implode(' y ', $dias);
        }

        $ultimo = array_pop($dias);

        return implode(', ', $dias) . ' y ' . $ultimo;
    }


    


    

}

?>