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
use App\Models\Reclutamiento\PreguntasPersonalizadasModel;
use App\Models\Reclutamiento\OpcionesRespuestaPreguntasEmpresaModel;
use App\Models\Reclutamiento\SedesModel;
use Illuminate\Database\Capsule\Manager as DB;

class VacanteController extends BaseController{

    public function renderModule(Request $request, Response $response, $args){
        $filtros = ['activo' => true];
        $template_vars['titulo_modulo'] = 'Gestor de Vacantes';
        $template_vars = [
            'menu_activo'=>'home',
            "titulo" => "Vacantes",
            "titulo_tabla" => "Registros de Vacantes",
            "esquema" => "Reclutamiento",
            "entidad" => "Vacantes",
            "usuario" => $this->getUsuario(),
            "empresas" => EmpresasModel::obtenerDatos(['activo' => true]),
            "modalidades" => ModalidadesModel::obtenerDatos(['activo' => true]),
            "tipos_jornadas" => TiposJornadaModel::obtenerDatos(['activo' => true]),
            "tipos_turnos" => TiposTurnoModel::obtenerDatos(['activo' => true]),
            "generos" => GenerosModel::obtenerDatos(['activo' => true]),
            "escolaridades" => EscolaridadesModel::obtenerDatos(['activo' => true]),
            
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
            $template_vars['datos_empresa'] = EmpresasModel::obtenerDatosParaFormulario($id_empresa);
            $template_vars['datos_vacante'] = VacantesModel::obtenerDatosParaFormulario($id_empresa, $id_vacante, EstatusVacantesModel::ABIERTO);
            $template_vars['preguntas_personalizadas_vacante'] = PreguntasPersonalizadasModel::obtenerDatosXEntidadFormulario(['tipo_entidad'=>'vacante', 'id_entidad'=>$id_vacante]);
            
            //die(json_encode($template_vars));
            
                
        }
        return Twig::fromRequest($request)->render($response, "forms/postulacionCandidatoTailwind.twig", $template_vars);
        //return Twig::fromRequest($request)->render($response, "Errors/404.twig", $template_vars);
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


}