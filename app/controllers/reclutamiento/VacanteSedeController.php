<?php
namespace App\Controllers\Reclutamiento;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use Slim\Views\Twig;
use App\Utils\Helpers;
use App\Models\Reclutamiento\VacantesSedesModel;
use App\Models\Reclutamiento\SedesModel;
use App\Models\Reclutamiento\VacantesModel;
use App\Models\Reclutamiento\EstatusVacantesSedesModel;
use App\Models\Reclutamiento\EmpresasModel;
use Illuminate\Database\Capsule\Manager as DB;

class VacanteSedeController extends BaseController{

    public function renderModule(Request $request, Response $response, $args){
        $template_vars = [
            'menu_activo'=>'home',
            "titulo" => "Vacantes por Sede",
            "titulo_tabla" => "Registros de Vacantes",
            "esquema" => "Reclutamiento",
            "entidad" => "Vacantes por Sede",
            "empresas" => EmpresasModel::where("activo", true)->get(),
            "estatus_vacantes_sedes" => EstatusVacantesSedesModel::where("activo", true)->get(),
            "usuario" => $this->getUsuario()
        ];
        /*
        session_start();
        $usuario = $_SESSION['usuario'] ?? [];
        if(empty($usuario)){
            $template_vars['nombre_usuario'] = 'Invitado';
            //El return debe redireccionar, no renderisar
            //return Twig::fromRequest($request)->render($response, 'seguridad/login.twig', $template_vars);
        }else{
            $template_vars['nombre_usuario'] = $usuario['nombre_usuario'] ?? 'Usuario sin nombre';
        }
        session_destroy();*/
        return Twig::fromRequest($request)->render($response, '/modulos/reclutamiento/VacantesSedes/VacantesSedes.twig', $template_vars);
    }


    /**
     * Obtiene Datos de la Entidad(Filtros opcionales)
     */ 
    public function obtenerDatos(Request $request, Response $response, $args)
    {
        //Inicializa datos de response
        $code = 200;
        $res = [
            "estatus" => true,
            "mensaje" => "Operación pendiente",
            "data" => [],
            "detalles" => []
        ];

        try {
            //Obtiene los parametros del endpoint
            $parametros = $request->getQueryParams();
            $filtros = [];
            if(isset($parametros['buscador'])){
                $filtros['buscador']=$parametros['buscador'];
            }
            if(isset($parametros['activo'])){
                $filtros['activo']=$parametros['activo'];
            }
            $filtros['id_empresa'] = $parametros['id_empresa'] ?? 0;
            $res['data'] = VacantesModel::obtenerDatosVinculados($filtros);

            $res['mensaje'] = (count($res['data']) > 0) ? "Datos encontrados." : "Sin datos";
        } catch (\Throwable $e) {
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

        return $this->jsonResponse($response, $res, $code);
    }
    
    /** 
     * Obtiene Vacantes que no estan vinculadas a la sede y que esten disponibles
    */
    public function vacantesDisponiblesPorSede(Request $request, Response $response, $args){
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
            $filtros['id_sede'] = $parametros['id_sede'] ?? 0;
            /** datos paginados */
            $res['data'] = VacantesSedesModel::vacantesDisponiblesPorSede($filtros);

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
        return $this->jsonResponse($response, $res, $code);
    }
    /**
     * Registrar/actualiza datos de la entidad
     */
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
            $helpers = new Helpers();
            $datos = json_decode($request->getBody()->getContents(), true);
            //Datos Formato
            //Id Empresa
            $id_vacante_sede = (isset($datos['id_vacante_sede'])) ? $datos['id_vacante_sede'] : 0;
            $id_sede = (isset($datos['id_sede'])) ? $datos['id_sede'] : 0;
            $id_vacante = (isset($datos['id_sede'])) ? $datos['id_vacante'] : 0;
            $id_empresa = (isset($datos['id_empresa'])) ? $datos['id_empresa'] : 0;
            $numero_vacantes_disponibles = (isset($datos['numero_vacantes_disponibles'])) ? $datos['numero_vacantes_disponibles'] : 0;
            $mantener_abierta = filter_var($datos['mantener_abierta'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if(!is_numeric($id_vacante_sede)){
                array_push($detalles_campos, [
                        "campo" => "id_vacante_sede",
                        "mensaje" => "El id de la vinculación de vacante sede debe ser numérico."
                    ]);
            }
            if($id_sede == 0){
                array_push($detalles_campos, [
                        "campo" => "id_sede",
                        "mensaje" => "La sede es obligatoria."
                    ]);
            }else{
                if(!is_numeric($id_sede)){
                    array_push($detalles_campos, [
                            "campo" => "id_sede",
                            "mensaje" => "El id de la sede debe ser numérico."
                        ]);
                }
            }

            if($id_vacante == 0){
                array_push($detalles_campos, [
                        "campo" => "id_vacante",
                        "mensaje" => "La sede es obligatoria."
                    ]);
            }else{
                if(!is_numeric($id_vacante)){
                    array_push($detalles_campos, [
                            "campo" => "id_vacante",
                            "mensaje" => "El id de la empresa debe ser numérico."
                        ]);
                }
            }
            if(!$mantener_abierta){
                if($numero_vacantes_disponibles == 0){
                    array_push($detalles_campos, [
                            "campo" => "numero_vacantes_disponibles",
                            "mensaje" => "El número de vacantes disponibles es obligatorio."
                        ]);
                }else{
                    if(!is_numeric($numero_vacantes_disponibles)){
                        array_push($detalles_campos, [
                            "campo" => "numero_vacantes_disponibles",
                            "mensaje" => "El número de vacantes disponibles debe ser numérica"
                        ]);
                    }
                }
            }

            if(!(count($detalles_campos) > 0)){
                $exist_sede = SedesModel::where('id_sede', $id_sede)
                    ->where("activo", true)
                    ->first();
                if(!$exist_sede){
                    array_push($detalles_campos, [
                        "campo" => "id_sede",
                        "mensaje" => "La sede no se encuentra disponible o no existe."
                    ]);
                }else if($exist_sede['id_empresa'] != $id_empresa){
                    array_push($detalles_campos, [
                        "campo" => "id_sede",
                        "mensaje" => "La sede debe estar vinculada a la empresa."
                    ]);
                }

                $exist_vacante = VacantesModel::where('id_vacante', $id_vacante)
                    ->where("activo", true)
                    ->first();
                if(!$exist_vacante){
                    array_push($detalles_campos, [
                        "campo" => "id_vacante",
                        "mensaje" => "La vacante no se encuentra disponible o no existe."
                    ]);
                }else if($exist_vacante['id_empresa'] != $id_empresa){
                    array_push($detalles_campos, [
                        "campo" => "id_vacante",
                        "mensaje" => "La vacante debe estar vinculada a la empresa."
                    ]);
                }
            }
            
            //Si mensajes_error tiene indices generar estatus false
            if(count($detalles_campos) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = "Operación inválida.";
                $code = 400;
                $res['detalles'] = [
                    'detalles_campos' => $detalles_campos
                ];
            }
            //Si el estatus es true genera la peticion a la bd
            if($res['estatus']){
                //Si id_empresa es 0 se realiza INSERT
                if($id_vacante_sede == 0){
                    //Validacion de duplicidad
                    $registro_existente = VacantesSedesModel::where("id_sede", $id_sede)
                        ->where("id_empresa", $id_empresa)
                        ->where("id_vacante", $id_vacante)
                        ->first();
                    //Si existe se reasignan los datos de respuesta
                    if($registro_existente){
                        $res['estatus'] = false;
                        $res['mensaje'] = "Vinculacion ya registrada";
                        $code = 409;
                        $res['detalles'] = [
                            "mensaje" => "La vinculación que se intenta generar ya esta ingresada.",
                            "registro_existente" => $registro_existente
                        ];
                    //Si no, genera el insert y se reasignan los datos de respuesta
                    }else{
                        $insert = VacantesSedesModel::create([
                            'id_sede' => $id_sede,
                            'id_empresa' => $id_empresa,
                            'id_vacante' => $id_vacante,
                            'id_estatus_vacante_sede' => VacantesSedesModel::CERRADA,
                            'mantener_abierta' => $mantener_abierta,
                            'numero_vacantes_disponibles' => $numero_vacantes_disponibles,
                        ]);
                        $res['estatus'] = true;
                        $res['mensaje'] = "Datos guardados correctamente.";
                        $res['data'] = $insert;
                    }
                }
                //Si el id_vacante_sede es distinto a 0, ejecuta la actualizacion
                if($id_vacante_sede <> 0){
                    //Validacion de duplicidad que no sea igual al id obtenido
                    $registro_existente = VacantesSedesModel::whereRaw('id_sede = ? AND id_empresa = ? AND id_vacante = ? AND id_vacante_sede <> ?',[$id_sede, $id_empresa, $id_vacante, $id_vacante_sede])->first();
                    //Si existe se reasignan los datos  de respuesta
                    if($registro_existente){
                        $res['estatus'] = false;
                        $res['mensaje'] = "Vinculación ya registrada";
                        $code = 409;
                        $res['detalles'] = [
                            "mensaje" => "La vinculacion con los datos introducidos ya esta registrado y no paso filtro de duplicidad, verifique con los siguientes datos.",
                            "registro_existente" => $registro_existente
                        ];
                    //Si no existe, se ejecuta la actualizacion
                    }else{
                        $update_data = VacantesSedesModel::find($id_vacante_sede);
                        if($update_data){
                            $update_data->id_sede = $id_sede;
                            $update_data->id_empresa = $id_empresa;
                            $update_data->id_vacante = $id_vacante;
                            $update_data->numero_vacantes_disponibles = $numero_vacantes_disponibles;
                            $update_data->mantener_abierta = $mantener_abierta;
                            $update_data->fecha_actualizacion = date('Y-m-d H:i:s');
                            $update_data->save();
                            $res['estatus'] = true;
                            $res['mensaje'] = "Datos guardados correctamente.";
                            $res['data'] = $update_data;
                        }else{
                            $res['estatus'] = false;
                            $res['mensaje'] = "Vinculacion no encontrada";
                            $code = 400;
                            $res['detalles'] = [
                                "mensaje" => "La vinculación no fue encontrada, revice sus parametros."
                            ];
                        }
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
                    "linea" => $e->getLine()
                ]
            ];
        }
        return $this->jsonResponse($response, $res);
    }
    /**
     * Cambiar Estatus de la Entidad
     */
    public function cambiarActivo(Request $request, Response $response, $args){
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
            $id_vacante_sede = (isset($datos_obtenidos['id_vacante_sede'])) ? $datos_obtenidos['id_vacante_sede'] : 0;
            $activo = filter_var($datos_obtenidos['activo'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            //die(json_encode($activo));
            //El id de la vinculacion debe ser numerico
            if($id_vacante_sede == 0){
                array_push($detalles_campos, [
                        "campo" => "id_vacante_sede",
                        "mensaje" => "El id de la vinculacion es obligatoria."
                    ]);
            }else{
                if(!is_numeric($id_vacante_sede)){
                    array_push($detalles_campos, [
                        "campo" => "id_vacante_sede",
                        "mensaje" => "El id de la vinculación debe ser numerica."
                    ]);
                }
            }
            if($activo === null){
                array_push($detalles_campos, [
                        "campo" => "activo",
                        "mensaje" => "El parametro activo es obligatorio."
                    ]);
            }else{
                if(!is_bool($activo)){
                    array_push($detalles_campos, [
                        "campo" => "activo",
                        "mensaje" => "El parametro activo debe ser de tipo booleano."
                    ]);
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
                $buscar_registro = VacantesSedesModel::where('id_vacante_sede', $id_vacante_sede)->first();
                if($buscar_registro){
                    $buscar_registro->activo = $activo;
                    $buscar_registro->fecha_actualizacion = date('Y-m-d H:i:s');
                    $buscar_registro->save();
                    $res['estatus'] = true;
                    $res['mensaje'] = "Datos guardados correctamente.";
                    $res['data'] = $buscar_registro;
                }else{
                    $res['estatus'] = false;
                    $res['mensaje'] = "Vinculación no encontrada";
                    $code = 400;
                    $res['detalles'] = [
                        "mensaje" => "La vinculación no fue encontrada, revice sus parametros."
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
    /**
     * Cambia estatus de la vinculación
     */
    public function cambiarEstatusVacanteSede(Request $request, Response $response, $args){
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
            $id_vacante_sede = (isset($datos_obtenidos['id_vacante_sede'])) ? $datos_obtenidos['id_vacante_sede'] : 0;
            $id_estatus_vacante_sede = (isset($datos_obtenidos['id_estatus_vacante_sede'])) ? $datos_obtenidos['id_estatus_vacante_sede'] : 0;
            
            //die(json_encode($activo));
            //El id de la vinculacion debe ser numerico
            if($id_vacante_sede == 0){
                array_push($detalles_campos, [
                        "campo" => "id_vacante_sede",
                        "mensaje" => "El id de la vinculacion es obligatoria."
                    ]);
            }else{
                if(!is_numeric($id_vacante_sede)){
                    array_push($detalles_campos, [
                        "campo" => "id_vacante_sede",
                        "mensaje" => "El id de la vinculación debe ser numerica."
                    ]);
                }
            }
            if($id_estatus_vacante_sede == 0){
                array_push($detalles_campos, [
                        "campo" => "id_estatus_vacante_sede",
                        "mensaje" => "El id del estatus es obligatoria."
                    ]);
            }else{
                if(!is_numeric($id_estatus_vacante_sede)){
                    array_push($detalles_campos, [
                        "campo" => "id_estatus_vacante_sede",
                        "mensaje" => "El id del estatus debe ser numerica."
                    ]);
                }else if(!(EstatusVacantesSedesModel::where("id_estatus_vacante_sede", $id_estatus_vacante_sede)
                    ->where("activo", true)
                    ->exists())
                ){
                    array_push($detalles_campos, [
                        "campo" => "id_estatus_vacante_sede",
                        "mensaje" => "El estatus al que intenta cambiar no existe o esta inactiva."
                    ]);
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
                $buscar_registro = VacantesSedesModel::find($id_vacante_sede);
                if($buscar_registro){
                    $buscar_registro->id_estatus_vacante_sede = $id_estatus_vacante_sede;
                    $buscar_registro->fecha_actualizacion = date('Y-m-d H:i:s');
                    $buscar_registro->save();
                    $res['estatus'] = true;
                    $res['mensaje'] = "Datos guardados correctamente.";
                    $res['data'] = $buscar_registro;
                }else{
                    $res['estatus'] = false;
                    $res['mensaje'] = "Vinculación no encontrada";
                    $code = 400;
                    $res['detalles'] = [
                        "mensaje" => "La vinculación no fue encontrada, revice sus parametros."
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
?>