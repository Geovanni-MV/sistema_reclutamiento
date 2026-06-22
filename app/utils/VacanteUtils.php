<?php
namespace App\Utils;
class VacanteUtils {
    public static function camposFormater($campos){
        return [
            // Relación con Empresa - Sede
            'id_empresa' => $campos['id_empresa'] ?? 0,
            // Datos informativos
            'nombre_vacante' => trim($campos['nombre_vacante'] ?? ''),
            'descripcion' => trim($campos['descripcion'] ?? ''),

            'lunes_dia_entrevista' => filter_var($campos['lunes_dia_entrevista'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            'martes_dia_entrevista' => filter_var($campos['martes_dia_entrevista'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            'miercoles_dia_entrevista' => filter_var($campos['miercoles_dia_entrevista'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            'jueves_dia_entrevista' => filter_var($campos['jueves_dia_entrevista'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            'viernes_dia_entrevista' => filter_var($campos['viernes_dia_entrevista'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            'sabado_dia_entrevista' => filter_var($campos['sabado_dia_entrevista'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            'domingo_dia_entrevista' => filter_var($campos['domingo_dia_entrevista'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),

            'horario_entrevista' => trim($campos['horario_entrevista'] ?? ''),
            'id_sede_entrevista' => $campos['id_sede_entrevista'] ?? 0,
            'id_modalidad' => $campos['id_modalidad'] ?? 0,
            'id_tipo_jornada' => $campos['id_tipo_jornada'] ?? 0,
            'id_tipo_turno' => $campos['id_tipo_turno'] ?? 0,
            // Horario Matutino
            'tiene_turno_matutino' => filter_var(
                $campos['tiene_turno_matutino'] ?? null,
                FILTER_VALIDATE_BOOLEAN,
                FILTER_NULL_ON_FAILURE
            ),
            'horario_matutino' => trim($campos['horario_matutino'] ?? ''),
            'comentario_extra_horario_matutino' => trim($campos['comentario_extra_horario_matutino'] ?? ''),

            // Horario Vespertino
            'tiene_turno_vespertino' => filter_var(
                $campos['tiene_turno_vespertino'] ?? null,
                FILTER_VALIDATE_BOOLEAN,
                FILTER_NULL_ON_FAILURE
            ),
            'horario_vespertino' => trim($campos['horario_vespertino'] ?? ''),
            'comentario_extra_horario_vespertino' => trim($campos['comentario_extra_horario_vespertino'] ?? ''),

            // Horario Nocturno
            'tiene_turno_nocturno' => filter_var(
                $campos['tiene_turno_nocturno'] ?? null,
                FILTER_VALIDATE_BOOLEAN,
                FILTER_NULL_ON_FAILURE
            ),
            //Dias de Jornada
            'lunes_dia_jornada' => filter_var($campos['lunes_dia_jornada'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            'martes_dia_jornada' => filter_var($campos['martes_dia_jornada'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            'miercoles_dia_jornada' => filter_var($campos['miercoles_dia_jornada'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            'jueves_dia_jornada' => filter_var($campos['jueves_dia_jornada'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            'viernes_dia_jornada' => filter_var($campos['viernes_dia_jornada'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            'sabado_dia_jornada' => filter_var($campos['sabado_dia_jornada'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            'domingo_dia_jornada' => filter_var($campos['domingo_dia_jornada'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),

            'horario_nocturno' => trim($campos['horario_nocturno'] ?? ''),
            'comentario_extra_horario_nocturno' => trim($campos['comentario_extra_horario_nocturno'] ?? ''),

            // Sueldos
            'sueldo_semanal' => $campos['sueldo_semanal'] ?? 0,
            'sueldo_quincenal' => $campos['sueldo_quincenal'] ?? 0,
            'sueldo_mensual' => $campos['sueldo_mensual'] ?? 0,
            'detalles_bonos_extras' => $campos['detalles_bonos_extras'] ?? '',

            // Validaciones
            'edad_minima' => $campos['edad_minima'] ?? 0,
            'edad_maxima' => $campos['edad_maxima'] ?? 0,
            'id_genero_admitido' => $campos['id_genero_admitido'] ?? 0,
            'id_escolaridad_min' => $campos['id_escolaridad_min'] ?? 0,
            'id_escolaridad_max' => $campos['id_escolaridad_max'] ?? 0,

            'requiere_carta_laboral' => filter_var(
                $campos['requiere_carta_laboral'] ?? null,
                FILTER_VALIDATE_BOOLEAN,
                FILTER_NULL_ON_FAILURE
            ),
            'requiere_carta_recomendacion' => filter_var(
                $campos['requiere_carta_recomendacion'] ?? null,
                FILTER_VALIDATE_BOOLEAN,
                FILTER_NULL_ON_FAILURE
            ),
            'requiere_rfc' => filter_var(
                $campos['requiere_rfc'] ?? null,
                FILTER_VALIDATE_BOOLEAN,
                FILTER_NULL_ON_FAILURE
            ),
            'requiere_nss' => filter_var(
                $campos['requiere_nss'] ?? null,
                FILTER_VALIDATE_BOOLEAN,
                FILTER_NULL_ON_FAILURE
            ),
        ];
    }
    public static function camposObligatorios(){
        return[
            [
                'nombre_campo' => 'id_empresa',
                'tipo' => 'numerico',
                'requerido' => true,
                'msj_obligatorio' => 'El id de la empresa es requerida',
                'msj_tipo' => 'El id de la empresa debe ser numerico'
            ],
            [
                'nombre_campo' => 'nombre_vacante',
                'tipo' => 'cadena_texto',
                'requerido' => true,
                'msj_obligatorio' => 'El nombre de la vacante es obligatorio',
            ],
            [
                'nombre_campo' => 'horario_entrevista',
                'tipo' => 'cadena_texto',
                'requerido' => true,
                'msj_obligatorio' => 'El horario de entrevista es obligatorio',
            ],
            [
                'nombre_campo' => 'id_sede_entrevista',
                'tipo' => 'numerico',
                'requerido' => true,
                'msj_obligatorio' => 'El id de la sede de entrevista es obligatorio',
                'msj_tipo' => 'El id de la sede de entrevista debe ser numerico'
            ],
            [
                'nombre_campo' => 'id_modalidad',
                'tipo' => 'numerico',
                'requerido' => true,
                'msj_obligatorio' => 'El id de la modalidad es obligatorio',
                'msj_tipo' => 'El id de la modalidad debe ser numerico'
            ],
            [
                'nombre_campo' => 'id_tipo_jornada',
                'tipo' => 'numerico',
                'requerido' => true,
                'msj_obligatorio' => 'El id del tipo de jornada es obligatorio',
                'msj_tipo' => 'El id del tipo de jornada debe ser numerico'
            ],
            [
                'nombre_campo' => 'id_tipo_turno',
                'tipo' => 'numerico',
                'requerido' => true,
                'msj_obligatorio' => 'El id del tipo de turno es obligatorio',
                'msj_tipo' => 'El id del tipo de turno debe ser numerico'
            ],
            [
                'nombre_campo' => 'sueldo_semanal',
                'tipo' => 'numerico',
                'requerido' => true,
                'msj_obligatorio' => 'El sueldo semanal es obligatorio',
                'msj_tipo' => 'El sueldo semanal debe ser numerico'
            ],
            [
                'nombre_campo' => 'sueldo_quincenal',
                'tipo' => 'numerico',
                'requerido' => true,
                'msj_obligatorio' => 'El sueldo quincenal es obligatorio',
                'msj_tipo' => 'El sueldo quincenal debe ser numerico'
            ],
            [
                'nombre_campo' => 'sueldo_mensual',
                'tipo' => 'numerico',
                'requerido' => true,
                'msj_obligatorio' => 'El sueldo mensual es obligatorio',
                'msj_tipo' => 'El sueldo mensual debe ser numerico'
            ],
            [
                'nombre_campo' => 'edad_minima',
                'tipo' => 'numerico',
                'requerido' => true,
                'msj_obligatorio' => 'La edad minima es obligatoria',
                'msj_tipo' => 'La edad minima debe ser numerico'
            ],
            [
                'nombre_campo' => 'edad_maxima',
                'tipo' => 'numerico',
                'requerido' => true,
                'msj_obligatorio' => 'La edad máxima es obligatoria',
                'msj_tipo' => 'La edad máxima debe ser numerico'
            ],
            [
                'nombre_campo' => 'id_genero_admitido',
                'tipo' => 'numerico',
                'requerido' => true,
                'msj_obligatorio' => 'El género admitido es obligatorio',
                'msj_tipo' => 'El género admitido debe ser numerico'
            ],
            [
                'nombre_campo' => 'id_escolaridad_min',
                'tipo' => 'numerico',
                'requerido' => true,
                'msj_obligatorio' => 'La escolaridad minima es obligatoria',
                'msj_tipo' => 'La escolaridad minima debe ser numerico'
            ],
            [
                'nombre_campo' => 'id_escolaridad_max',
                'tipo' => 'numerico',
                'requerido' => true,
                'msj_obligatorio' => 'La escolaridad máxima es obligatoria',
                'msj_tipo' => 'La escolaridad máxima debe ser numerico'
            ]
        ];
    }
}
?>