<?php
namespace App\Controllers\Reclutamiento;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controllers\BaseController;
use Slim\Views\Twig;
use App\Utils\Helpers;
use App\Models\Reclutamiento\VacantesModel;
use App\Models\Reclutamiento\EmpresasModel;
use App\Models\Catalogos\EscolaridadesModel;
use App\Models\Catalogos\GenerosModel;
use App\Models\Catalogos\TiposJornadaModel;
use App\Models\Catalogos\TiposTurnoModel;

class VacanteController extends BaseController{
    const ID_MENU = 7;

    public function vacantesView(Request $request, Response $response, $args){
        $filtros = ['activo' => 1];
        $template_vars['titulo_modulo'] = 'Gestor de Vacantes';
        $usuario = $this->asignacionVariablesPlantilla();
        $template_vars['usuario'] = $usuario['usuario'];
        //Variables para Selects
        $template_vars['empresas'] = EmpresasModel::obtenerDatos($filtros);
        $template_vars['tipos_jornada'] = TiposJornadaModel::obtenerDatos($filtros);
        $template_vars['tipos_turno'] = TiposTurnoModel::obtenerDatos($filtros);
        $template_vars['generos'] = GenerosModel::obtenerDatos($filtros);
        $template_vars['escolaridades'] = EscolaridadesModel::obtenerDatos($filtros);
        
        return Twig::fromRequest($request)->render($response, "modulos/reclutamiento/vacantes.twig", $template_vars);
    }

    public function obtenerVacantes(Request $request, Response $response, $args) {
        $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
        try{
            
            $vacantes = VacantesModel::consultarVacantes();
            $res['data'] = $vacantes;
            $res['mensaje'] = (count($vacantes) > 0) ? 'Datos encontrados.' : 'Sin datos encontrados.';
            
        }catch(\Exception $e){
            $mensaje = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = 0;
            $res['mensaje'] = $mensaje;
            $res['data'] = [];

            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }

    public function guardarDatos(Request $request, Response $response, $args){
        $res = [
            'estatus' => 1,
            'mensaje' => 'Pendiente',
            'mensajes_error' => [],
            'data' => []
        ];
        try{

            $datos = json_decode($request->getBody()->getContents(), true);

            $id_vacante = (isset($datos['id_vacante'])) ? $datos['id_vacante'] : 0;
            $id_empresa = (isset($datos['id_empresa'])) ? $datos['id_empresa'] : 0;
            $nombre_vacante = (isset($datos['nombre_vacante'])) ? trim($datos['nombre_vacante']) : "";
            $descripcion = (isset($datos['descripcion'])) ? trim($datos['descripcion']) : "";
            $dias_entrevista = (isset($datos['dias_entrevista'])) ? trim($datos['dias_entrevista']) : "";
            $horario_entrevista = (isset($datos['horario_entrevista'])) ? trim($datos['horario_entrevista']) : "";
            $ubicacion_municipio = (isset($datos['ubicacion_municipio'])) ? trim($datos['ubicacion_municipio'] ): "";
            $ubicacion_colonia = (isset($datos['ubicacion_colonia'])) ? trim($datos['ubicacion_colonia']) : "";
            $referencia_ubicacion = (isset($datos['referencia_ubicacion'])) ? trim($datos['referencia_ubicacion']) : "";
            $direccion = (isset($datos['direccion'])) ? trim($datos['direccion']) : "";
            $id_modalidad = (isset($datos['id_modalidad'])) ? $datos['id_modalidad'] : 0;
            $id_tipo_jornada = (isset($datos['id_tipo_jornada'])) ? $datos['id_tipo_jornada'] : 0;
            $id_tipo_turno = (isset($datos['id_tipo_turno'])) ? $datos['id_tipo_turno'] : 0;
            
            $tiene_turno_matutino = (isset($datos['tiene_turno_matutino'])) ? $datos['tiene_turno_matutino'] : 0;
            $horario_matutino = (isset($datos['horario_matutino'])) ? $datos['horario_matutino'] : "";
            $comentario_extra_horario_matutino = (isset($datos['comentario_extra_horario_matutino'])) ? $datos['comentario_extra_horario_matutino'] : "";
            $tiene_turno_vespertino = (isset($datos['tiene_turno_vespertino'])) ? $datos['tiene_turno_vespertino'] : 0;
            $horario_vespertino = (isset($datos['horario_vespertino'])) ? $datos['horario_vespertino'] : "";
            $comentario_extra_horario_vespertino = (isset($datos['comentario_extra_horario_vespertino'])) ? $datos['comentario_extra_horario_vespertino'] : "";
            $tiene_turno_nocturno = (isset($datos['tiene_turno_nocturno'])) ? $datos['tiene_turno_nocturno'] : 0;
            $horario_nocturno = (isset($datos['horario_nocturno'])) ? $datos['horario_nocturno'] : "";
            $comentario_extra_horario_nocturno = (isset($datos['comentario_extra_horario_nocturno'])) ? $datos['comentario_extra_horario_nocturno'] : "";

            $dias_jornada = (isset($datos['dias_jornada'])) ? trim($datos['dias_jornada']) : "";
            $sueldo_semanal = (isset($datos['sueldo_semanal'])) ? $datos['sueldo_semanal'] : 0;
            $sueldo_quincenal= (isset($datos['sueldo_quincenal'])) ? $datos['sueldo_quincenal'] : 0;
            $sueldo_mensual = (isset($datos['sueldo_mensual'])) ? $datos['sueldo_mensual'] : 0;
            $numero_vacantes_disponibles = (isset($datos['numero_vacantes_disponibles'])) ? $datos['numero_vacantes_disponibles'] : 0;
            $edad_minima = (isset($datos['edad_minima'])) ? $datos['edad_minima'] : 0;
            $edad_maxima = (isset($datos['edad_maxima'])) ? $datos['edad_maxima'] : 0;
            $id_genero_admitido = (isset($datos['id_genero_admitido'])) ? $datos['id_genero_admitido'] : 0;
            $id_escolaridad_min = (isset($datos['id_escolaridad_min'])) ? $datos['id_escolaridad_min'] : 0;
            $id_escolaridad_max = (isset($datos['id_escolaridad_max'])) ? $datos['id_escolaridad_max'] : 0;
            $requiere_carta_laboral = (isset($datos['requiere_carta_laboral'])) ? $datos['requiere_carta_laboral'] : 0;
            $requiere_carta_recomendacion = (isset($datos['requiere_carta_recomendacion'])) ? $datos['requiere_carta_recomendacion'] : 0;
            $requiere_rfc = (isset($datos['requiere_rfc'])) ? $datos['requiere_rfc'] : 0;
            $requiere_nss = (isset($datos['requiere_nss'])) ? $datos['requiere_nss'] : 0;
            //Validacion de campos obligatorios
            $campos_obligatorios = ['id_empresa', 'nombre_vacante', 'dias_entrevista', 'horario_entrevista','ubicacion_municipio', 'ubicacion_colonia', 'direccion', 'id_modalidad', 'id_tipo_jornada', 'id_tipo_turno', 'dias_jornada',  'sueldo_semanal', 'sueldo_quincenal', 'sueldo_mensual', 'numero_vacantes_disponibles'];
            
            foreach($campos_obligatorios as $campo_obligatorio){
                if(${$campo_obligatorio} == 0 || trim(${$campo_obligatorio}) == ""){
                    array_push($res['mensajes_error'], $campo_obligatorio. ' es un campo obligatorio');
                }
            }

            if(count($res['mensajes_error']) > 0){
                $res['estatus'] = 0;
                $res['mensaje'] = 'Error en la peticion';
            }
            if($res['estatus'] == 1){
                //Validacion de tipos numericos
                $campos_numericos = ['id_vacante',  'id_empresa','id_modalidad', 'id_tipo_jornada', 'id_tipo_turno',  'tiene_turno_matutino', 'tiene_turno_vespertino', 'tiene_turno_nocturno', 'sueldo_semanal', 'sueldo_quincenal','sueldo_mensual', 'numero_vacantes_disponibles', 'edad_minima', 'edad_maxima', 'id_genero_admitido', 'id_escolaridad_min', 'id_escolaridad_max' ];

                foreach($campos_numericos as $campo_numerico){
                    if(!is_numeric(${$campo_numerico})){
                        array_push($res['mensajes_error'], $campo_numerico . ' debe ser numérico');
                    }
                }
                //Validacion de tipos Booleanos
                $campos_booleanos = [
                    'requiere_carta_laboral',
                    'requiere_carta_recomendacion',
                    'requiere_rfc',
                    'requiere_nss'
                ];
                foreach ($campos_booleanos as $campo_booleano) {

                    $valor = ${$campo_booleano};

                    if (!in_array((int)$valor, [0, 1], true)) {
                        array_push(
                            $res['mensajes_error'],
                            $campo_booleano . ' solo permite 0 o 1'
                        );
                    }
                }
                if(count($res['mensajes_error']) > 0){
                    $res['estatus'] = 0;
                    $res['mensaje'] = 'Error en la peticion';
                }
                //Validacion de horarios
                if($tiene_turno_matutino == 0 && $tiene_turno_vespertino == 0 && $tiene_turno_nocturno == 0){
                    array_push($res['mensajes_error'], 'Almenos un turno debe estar activo');
                }else{
                    if($tiene_turno_matutino <> 0 && $horario_matutino == ""){
                        array_push($res['mensajes_error'], 'El horario del turno matutino es obligatorio');
                    }
                    if($tiene_turno_vespertino <> 0 && $horario_vespertino == ""){
                        array_push($res['mensajes_error'], 'El horario del turno matutino es obligatorio');
                    }
                    if($tiene_turno_nocturno <> 0 && $horario_nocturno == ""){
                        array_push($res['mensajes_error'], 'El horario del turno matutino es obligatorio');
                    }
                }
            }
            
            if($res['estatus'] == 1){
                $guardado = VacantesModel::registrarActualizarVacante(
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
                    $requiere_nss);
                die(json_encode($guardado));
            }
        }catch(\Throwable $e){
            $res['estatus'] = 0;
            $res['mensaje'] = 'Error interno en el servidor';
            $res['mensajes_error'] = [
                'detalle' => $e->getMessage(),
                'linea'   => $e->getLine()
            ];
            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }
}