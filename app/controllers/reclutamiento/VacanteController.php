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
use App\Models\Catalogos\ModalidadesModel;
use App\Models\Reclutamiento\PreguntasPersonalizadasVacantesModel;
use App\Models\Reclutamiento\OpcionesRespuestaPreguntasVacantesModel;
use App\Models\Reclutamiento\PreguntasPersonalizadasEmpresaModel;
use App\Models\Reclutamiento\OpcionesRespuestaPreguntasEmpresaModel;
use Illuminate\Database\Capsule\Manager as DB;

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
        $template_vars['modalidades'] = ModalidadesModel::obtenerDatos($filtros);
        
        return Twig::fromRequest($request)->render($response, "modulos/reclutamiento/vacantes.twig", $template_vars);
    }

    public function postulacionCandidatoView(Request $request, Response $response, $args){
        $template_vars = [];
        
        $query_params = $request->getQueryParams();
        //die(json_encode($query_params));
        $id_empresa = (isset($query_params['id_empresa'])) ? $query_params['id_empresa'] : 0;
        $id_vacante = (isset($query_params['id_vacante'])) ? $query_params['id_vacante'] : 0;


        if(is_numeric($id_empresa) && is_numeric($id_vacante) && $id_empresa){
            $template_vars['datos_empresa'] = EmpresasModel::obtenerDatosParaFormulario(1);

            $template_vars['datos_vacante'] = VacantesModel::obtenerDatosParaFormulario($id_empresa, $id_vacante, 1);

            if(!empty($template_vars['datos_empresa']) && !empty($template_vars['datos_vacante'])){

                $template_vars['preguntas_personalizadas_empresa'] = PreguntasPersonalizadasEmpresaModel::consultarPregPersoXEmpresa($id_empresa);
                //die(json_encode($template_vars));
                return Twig::fromRequest($request)->render($response, "forms/postulacionCandidato.twig", $template_vars);
            }
                
        }
        return Twig::fromRequest($request)->render($response, "Errors/404.twig", $template_vars);
        //die(json_encode($template_vars));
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

    public function registrarPreguntas(Request $request, Response $response, $args){
        $res = [
            'estatus' => 1,
            'mensaje' => 'Pendiente',
            'mensajes_error' => [],
            'data' => []
        ];
        try{
            $datos = json_decode($request->getBody()->getContents(), true);
            if (!isset($datos['preguntas']) || !is_array($datos['preguntas'])) {
                throw new \Exception("El formato de los datos es incorrecto o no se enviaron preguntas.");
            }
            $preguntas = $datos['preguntas'];
            $id_vacante = $datos['id_vacante'] ?? 0;
            $datos_insertados = 0;
            $helpers = new Helpers();

            // Validamos que el ID de empresa sea válido antes de iniciar
            if ($id_vacante <= 0) {
                $res['estatus'] = 0;
                $res['mensaje'] = 'El ID de la empresa es inválido.';
                return $this->jsonResponse($response, $res, 400);
            }

            DB::beginTransaction();
            foreach($preguntas as $index => $pregunta){
                $indice_error = "pregunta_indice_" . $index;
                $errores_pregunta = [];
                $opciones_insertadas = 0;

                $id_pregunta_personalizada_vacante = isset($pregunta['id_pregunta_personalizada_vacante']) ? $pregunta['id_pregunta_personalizada_vacante'] : 0;

                $data_pregunta = [
                    'id_vacante' =>$id_vacante,
                    'titulo_pregunta' => isset($pregunta['titulo_pregunta']) ? trim($pregunta['titulo_pregunta']) : '',
                    'descripcion' => isset($pregunta['descripcion']) ? trim($pregunta['descripcion']) : null,
                    'placeholder' => isset($pregunta['placeholder']) ? trim($pregunta['placeholder']) : null,
                    'id_tipo_campo' => isset($pregunta['id_tipo_campo']) ? (int)$pregunta['id_tipo_campo'] : 0,
                    'id_condicional' => isset($pregunta['id_condicional']) ? (int)$pregunta['id_condicional'] : null,
                    'valor_esperado_condicional' => isset($pregunta['valor_esperado']) ? trim($pregunta['valor_esperado']) : null,
                    'respuesta_requerida' => filter_var($pregunta['respuesta_requerida'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'activo' => 1
                ];
                                // 2. Validaciones locales
                if (empty($data_pregunta['titulo_pregunta'])) {
                    $errores_pregunta[] = 'El título de la pregunta es requerido';
                }
                if ($data_pregunta['id_tipo_campo'] <= 0) {
                    $errores_pregunta[] = 'El tipo de campo es requerido o no tiene un formato válido';
                }
                if(!is_numeric($id_pregunta_personalizada_vacante)){
                    $errores_pregunta[] = 'El id de la pregunta personalizada debe ser numerico';
                }

                // Si hay errores de validación en este elemento
                if (count($errores_pregunta) > 0) {
                    $res['estatus'] = 0;
                    $res['mensajes_error'][$indice_error] = $errores_pregunta;
                    continue; // Saltamos al siguiente para acumular todos los errores
                }

                if($res['estatus'] == 1){
                    $guardado = array();
                    
                    if ($id_pregunta_personalizada_vacante == 0) {
                        // Obtenemos el último orden para esta empresa específica
                        $ultimo_orden = PreguntasPersonalizadasVacantesModel::where('id_vacante', $id_vacante)
                            ->max('orden');
                        $data_pregunta['orden'] = $ultimo_orden ? $ultimo_orden + 1 : 1;

                        // Ejecutamos el Create
                        $guardado = PreguntasPersonalizadasVacantesModel::create($data_pregunta);
                        
                        $datos_insertados++;
                    } else {
                        PreguntasPersonalizadasVacantesModel::where('id_pregunta_personalizada_vacante',$id_pregunta_personalizada_vacante)
                            ->update($data_pregunta);
                        
                        $guardado = PreguntasPersonalizadasVacantesModel::where('id_pregunta_personalizada_vacante',$id_pregunta_personalizada_vacante)
                            ->first();
                    }

                    if(!empty($guardado)){
                        if(in_array($guardado['id_tipo_campo'], [5,6,7])){
                            $opciones_respuesta = (isset($pregunta['opciones_respuesta'])) ? $pregunta['opciones_respuesta'] : [];

                            if(empty($opciones_respuesta)){
                                $errores_pregunta[] = 'Las opciones para el tipo de campo se requieren';
                            }else{
                                foreach($opciones_respuesta as $index_opcion => $opcion){
                                    $id_opcion_respuesta_vacante = (isset($opcion['id_opcion_respuesta_vacante'])) ? $opcion['id_opcion_respuesta_vacante'] : 0;

                                    $opcion_data = [];
                                    $opcion_data = [
                                        'id_pregunta_personalizada_vacante' => isset($guardado['id_pregunta_personalizada_vacante']) ? $guardado['id_pregunta_personalizada_vacante'] : 0,
                                        'nombre_opcion' => (isset($opcion['texto'])) ? trim($opcion['texto']) : '',
                                        'valor' => (isset($opcion['texto'])) ? $helpers->generarValorOpcion((trim($opcion['texto']))) : ''
                                    ];

                                    if(empty($opcion_data['nombre_opcion'])){
                                        $errores_pregunta[] = 'La opcion: '.$index_opcion.' no cuenta con texto';
                                    }
                                    if(empty($opcion_data['valor'])){
                                        $errores_pregunta[] = 'La opcion: '.$index_opcion.' no cuenta con valor';
                                    }
                                    if(!is_numeric($id_opcion_respuesta_vacante)){
                                        $errores_pregunta[] = 'El id de la opción: '.$index_opcion.' debe ser numérico';
                                    }
                                    if (count($errores_pregunta) > 0) {
                                        $res['estatus'] = 0;
                                        $res['mensajes_error'][$indice_error] = $errores_pregunta;
                                        continue; // Saltamos al siguiente para acumular todos los errores
                                    }

                                    if($res['estatus'] == 1){
                                        if($id_opcion_respuesta_vacante == 0){
                                            $ultimo_orden_opcion = OpcionesRespuestaPreguntasVacantesModel::where(
                                                    'id_pregunta_personalizada_vacante',
                                                    $id_pregunta_personalizada_vacante
                                                )
                                                ->orderBy('orden', 'desc')
                                                ->first();

                                            $ultimo_orden = $ultimo_orden_opcion->orden ?? 0;

                                            $opcion_data['orden'] = $ultimo_orden_opcion ? $ultimo_orden_opcion + 1 : 1;
                                            $opcion_guardado = OpcionesRespuestaPreguntasVacantesModel::create($opcion_data);
                                        }else{
                                            $opcion_guardado = OpcionesRespuestaPreguntasVacantesModel::where('id_opcion_respuesta_vacante', $id_opcion_respuesta_vacante)
                                            ->where('id_pregunta_personalizada_vacante', $id_pregunta_personalizada_vacante)
                                            ->update($opcion_data);
                                        }
                                        $opciones_insertadas++;
                                    }
                                    
                                }
                            }
                        }
                    }
                }
            }
            // 4. Verificación final de la transacción
            if ($res['estatus'] == 1) {
                DB::commit();
                $res['mensaje'] = 'Datos registrados correctamente. Total: ' . $datos_insertados. ', con '.$opciones_insertadas.' opciones insertadas';
                $res['data'] = ['total_insertados' => $datos_insertados];
            } else {
                DB::rollBack();
                $res['mensaje'] = 'Error de validación. No se guardó ningún cambio.';
            }
        }catch(\Throwable $e){
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            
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