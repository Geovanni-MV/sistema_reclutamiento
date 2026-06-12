<?php
namespace App\Controllers\Reclutamiento;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controllers\BaseController;
use Slim\Views\Twig;
use App\Utils\Helpers;
use App\Utils\VacanteUtils;
use App\Models\Reclutamiento\VacantesModel;
use App\Models\Reclutamiento\EmpresasModel;
use App\Models\Catalogos\EscolaridadesModel;
use App\Models\Catalogos\GenerosModel;
use App\Models\Catalogos\TiposJornadaModel;
use App\Models\Catalogos\TiposTurnoModel;
use App\Models\Catalogos\ModalidadesModel;
use App\Models\Catalogos\EstatusVacantesModel;
use App\Models\Reclutamiento\PreguntasPersonalizadasVacantesModel;
use App\Models\Reclutamiento\OpcionesRespuestaPreguntasVacantesModel;
use App\Models\Reclutamiento\PreguntasPersonalizadasEmpresaModel;
use App\Models\Reclutamiento\OpcionesRespuestaPreguntasEmpresaModel;
use App\Models\Reclutamiento\SedesModel;
use Illuminate\Database\Capsule\Manager as DB;

class VacanteController extends BaseController{

    public function renderModule(Request $request, Response $response, $args){
        $filtros = ['activo' => true];
        $template_vars['titulo_modulo'] = 'Gestor de Vacantes';
        $template_vars = [
            "titulo" => "Vacantes",
            "titulo_tabla" => "Registros de Vacantes",
            "esquema" => "Reclutamiento",
            "entidad" => "Vacantes",
            "empresas" => EmpresasModel::obtenerDatos(['activo' => true]),
            "modalidades" => ModalidadesModel::obtenerDatos(['activo' => true]),
            "tipos_jornadas" => TiposJornadaModel::obtenerDatos(['activo' => true]),
            "tipos_turnos" => TiposTurnoModel::obtenerDatos(['activo' => true]),
            "generos" => GenerosModel::obtenerDatos(['activo' => true]),
            "escolaridades" => EscolaridadesModel::obtenerDatos(['activo' => true])
        ];
        //$usuario = $this->asignacionVariablesPlantilla();
        //$template_vars['usuario'] = $usuario['usuario'];
        //Variables para Selects
        
        
        return Twig::fromRequest($request)->render($response, "modulos/reclutamiento/Vacantes/Vacantes.twig", $template_vars);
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

    public function obtenerDatos(Request $request, Response $response, $args) {
        //Inicializa datos de response
        $code = 200;
        $res = [
            "estatus" => true,
            "mensaje" => "Operación pendiente",
            "data" => [],
            "detalles" => []
        ];
        try{
            
            //Obtiene los parametros del endpoint
            $parametros = $request->getQueryParams();
            $filtros = [];
            if(isset($parametros['buscador'])){
                $filtros['buscador']=$parametros['buscador'];
            }
            if(isset($parametros['id_estatus_vacante'])){
                $filtros['id_estatus_vacante']=$parametros['id_estatus_vacante'];
            }
           
            if(isset($parametros['id_empresa'])){
                $filtros['id_empresa']=$parametros['id_empresa'];
            }
           
            if(isset($parametros['id_sede_laburo'])){
                $filtros['id_sede_laburo']=$parametros['id_sede_laburo'];
            }
           
            $res['data'] = VacantesModel::obtenerDatos($filtros);
            $res['mensaje'] = (count($res['data']) > 0) ? "Datos encontrados." : "Sin datos";
        }catch(\Throwable $e){
            $res['estatus'] = false;
            $res['mensaje'] = "Error interno en el servidor, contacte con el admnistrador.";

            $code = 500;

            $res['detalles'] = IS_PRODUC
                ? new \stdClass()
                : [
                    "error" => [
                        "mensaje_error" => $e->getMessage(),
                        "archivo" => $e->getFile(),
                        "linea" => $e->getLine()
                    ]
                ];
        }
        return $this->jsonResponse($response, $res);
    }

    public function guardarDatos(Request $request, Response $response, $args){
        $code = 200;
        $detalles_campos = [];
        $res =  [
            "estatus" => true,
            "mensaje" => "Operación pendiente",
            "data" => [],
            "detalles" => []
        ];
        try{

            $datos = json_decode($request->getBody()->getContents(), true);
            
            $id_vacante = $datos['id_vacante'] ?? 0;
            $datos_vacante = VacanteUtils::camposFormater($datos);
            
            $campos_validaciones = VacanteUtils::camposObligatorios();
            //die(json_encode($datos_vacante));
            foreach($campos_validaciones as $campo_validacion){
                if($campo_validacion['requerido']){
                    if($campo_validacion['tipo'] == 'cadena_texto'){
                        if(empty($datos_vacante[$campo_validacion['nombre_campo']])){
                            array_push($detalles_campos, [
                                "campo" => $campo_validacion['nombre_campo'],
                                "mensaje" => $campo_validacion['msj_obligatorio']
                            ]);
                        }
                    }
                    if($campo_validacion['tipo'] == 'numerico'){
                        if(!is_numeric($datos_vacante[$campo_validacion['nombre_campo']])){
                            array_push($detalles_campos, [
                                "campo" => $campo_validacion['nombre_campo'],
                                "mensaje" => $campo_validacion['msj_tipo']
                            ]);
                        }else{
                            if($datos_vacante[$campo_validacion['nombre_campo']] == 0){
                                array_push($detalles_campos, [
                                    "campo" => $campo_validacion['nombre_campo'],
                                    "mensaje" => $campo_validacion['msj_obligatorio']
                                ]);
                            }
                        }
                    }
                }
            }
            if($datos_vacante['tiene_turno_matutino'] == 0 && $datos_vacante['tiene_turno_vespertino'] == 0 && $datos_vacante['tiene_turno_nocturno'] == 0){
                
                array_push($detalles_campos, [
                    "mensaje" => 'Almenos un turno debe estar activo'
                ]);
            }else{
                if($datos_vacante['tiene_turno_matutino'] && $datos_vacante['horario_matutino'] == ""){
                    array_push($detalles_campos, [
                        "campo" => "horario_matutino",
                        "mensaje" => "El horario del turno matutino es obligatorio"
                    ]);
                }
                if($datos_vacante['tiene_turno_vespertino'] && $datos_vacante['horario_vespertino'] == ""){
                    array_push($detalles_campos, [
                        "campo" => "horario_vespertino",
                        "mensaje" => "El horario del turno matutino es obligatorio"
                    ]);
                }
                if($datos_vacante['tiene_turno_nocturno'] && $datos_vacante['horario_nocturno'] == ""){
                    array_push($detalles_campos, [
                        "campo" => "horario_nocturno",
                        "mensaje" => "El horario del turno nocturno es obligatorio"
                    ]);
                }
                
            }
            if($datos_vacante['edad_minima'] > $datos_vacante['edad_maxima']){
                array_push($detalles_campos, [
                    "campo" => "edad_minima",
                    "mensaje" => "La edad minima debe ser menor a la edad maxima."
                ]);
            }
            if($datos_vacante['id_escolaridad_min'] > $datos_vacante['id_escolaridad_max']){
                array_push($detalles_campos, [
                    "campo" => "id_escolaridad_min",
                    "mensaje" => "La escolaridad minima debe ser menor a la escolaridad maxima."
                ]);
            }
            //Días de entrevista
            if(!$datos_vacante['lunes_dia_entrevista'] && !$datos_vacante['martes_dia_entrevista'] && !$datos_vacante['miercoles_dia_entrevista'] && !$datos_vacante['jueves_dia_entrevista'] && !$datos_vacante['viernes_dia_entrevista'] && !$datos_vacante['sabado_dia_entrevista'] && !$datos_vacante['domingo_dia_entrevista']){
                array_push($detalles_campos, [
                    "campo" => "dias_entrevista",
                    "mensaje" => "Almenos un día de entrevista debe estar activa"
                ]);
            }
            //Dias de Laburo
            if(!$datos_vacante['lunes_dia_jornada'] && !$datos_vacante['martes_dia_jornada'] && !$datos_vacante['miercoles_dia_jornada'] && !$datos_vacante['jueves_dia_jornada'] && !$datos_vacante['viernes_dia_jornada'] && !$datos_vacante['sabado_dia_jornada'] && !$datos_vacante['domingo_dia_jornada']){
                array_push($detalles_campos, [
                    "campo" => "dias_laburo",
                    "mensaje" => "Almenos un día de laburo debe estar activa"
                ]);
            }
            $validacion_empresa_existente = EmpresasModel::where('id_empresa', $datos_vacante['id_empresa'])
                ->first();
            if(!$validacion_empresa_existente){
                array_push($detalles_campos, [
                    "campo" => "id_empresa",
                    "mensaje" => "La empresa introducida no existe o esta inactiva."
                ]);
            }
            if(count($detalles_campos) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = "Operación inválida.";
                $code = 400;
                $res['detalles'] = [
                    'detalles_campos' => $detalles_campos
                ];
            }
            if($res['estatus']){
                if($id_vacante == 0){
                    $insert = VacantesModel::create($datos_vacante);
                    $res['estatus'] = true;
                    $res['mensaje'] = "Datos guardados correctamente.";
                    $res['data'] = $insert;
                }
                if($id_vacante !== 0){
                    $update = VacantesModel::find($id_vacante);
                    if($update){
                        $update->update($datos_vacante);
                        $res['estatus'] = true;
                        $res['mensaje'] = "Datos guardados correctamente.";
                        $res['data'] = $update;
                    }
                }
            }

        }catch(\Throwable $e){
            $res['estatus'] = false;
            $res['mensaje'] = "Error interno en el servidor, contacte con el admnistrador.";
            $code = 500; 
            $res['detalles'] = IS_PRODUC ? new \stdClass() : [
                "error" =>  [
                    "mensaje_error" => $e->getMessage(),
                    "archivo" => $e->getFile(),
                    "linea" => $e->getLine(),
                    "datos_enviados"=>$datos_vacante
                ]
            ];
        }
        return $this->jsonResponse($response, $res);
    }

    public function cambiarEstatusVacante(Request $request, Response $response, $args){
        $code = 200;
        $detalles_campos = [];
        $res =  [
            "estatus" => true,
            "mensaje" => "Operación pendiente",
            "data" => [],
            "detalles" => []
        ];
        try{
            $datos_obtenidos = json_decode($request->getBody()->getContents(), true);
            //Asignacion de valores
            $id_vacante = (isset($datos_obtenidos['id_vacante'])) ? $datos_obtenidos['id_vacante'] : 0;
            $id_estatus_vacante = (isset($datos_obtenidos['id_estatus_vacante'])) ? $datos_obtenidos['id_estatus_vacante'] : 0;
            //Validaciones
            
            if($id_vacante == 0){
                array_push($detalles_campos, [
                    "campo" => "id_vacante",
                    "mensaje" => "El id de la vacante es obligatoria."
                ]);
            }else{
                if(!is_numeric($id_vacante)){
                    array_push($detalles_campos, [
                        "campo" => "id_vacante",
                        "mensaje" => "El id de la vacante es debe ser numerica."
                    ]);
                }
                
            }
            if($id_estatus_vacante == 0){
                array_push($detalles_campos, [
                    "campo" => "id_estatus_vacante",
                    "mensaje" => "El id de la vacante es obligatoria."
                ]);
            }else{
                if(!is_numeric($id_estatus_vacante)){
                    array_push($detalles_campos, [
                        "campo" => "id_estatus_vacante",
                        "mensaje" => "El id del estatus de vacane debe ser numerica."
                    ]);
                }else{
                    $estatus_existente = EstatusVacantesModel::where('id_estatus_vacante', $id_estatus_vacante)
                    ->where('activo', true)
                    ->first();
                    if(!$estatus_existente){
                        array_push($detalles_campos, [
                            "campo" => "id_estatus_vacante",
                            "mensaje" => "El estatus de vacante introducida es inexistente o se encuentra inactiva."
                        ]);
                    }
                }
            }
            //Si hay errores, reasignar valores de la repuesta
            if(count($detalles_campos) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = "Operación inválida.";
                $code = 400;
                $res['detalles'] = [
                    'detalles_campos' => $detalles_campos
                ];
            }
            if($res['estatus']){
                $buscar_registro = VacantesModel::find($id_vacante);
                if($buscar_registro){
                    $buscar_registro->id_estatus_vacante = $id_estatus_vacante;
                    $buscar_registro->fecha_actualizacion = date('Y-m-d H:i:s');
                    $buscar_registro->save();
                    $res['estatus'] = true;
                    $res['mensaje'] = "Datos guardados correctamente.";
                    $res['data'] = $buscar_registro;
                }else{
                    $res['estatus'] = false;
                    $res['mensaje'] = "Vacante no encontrada";
                    $code = 400;
                    $res['detalles'] = [
                        "mensaje" => "La vacante no fue encontrada, revice sus parametros."
                    ];
                }
            }
        }catch(\Throwable $e){
            $res['estatus'] = false;
            $res['mensaje'] = "Error interno en el servidor, contacte con el admnistrador.";
            $code = 500; 
            $res['detalles'] = IS_PRODUC ? new \stdClass() : [
                "error" =>  [
                    "mensaje_error" => $e->getMessage(),
                    "archivo" => $e->getFile(),
                    "linea" => $e->getLine()
                ]
            ];
        }
        return $this->jsonResponse($response, $res, $code);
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