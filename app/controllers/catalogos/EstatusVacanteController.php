<?php

namespace App\Controllers\Catalogos;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\Twig;
use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use App\Models\Catalogos\EstatusVacantesModel;
class EstatusVacanteController extends BaseController {
    public function renderModule(Request $request, Response $response, $args){
        $template_vars = [
            "titulo" => "Estatus Vacantes",
            "titulo_tabla" => "Registros de Estatus de Vacantes",
            "esquema" => "Catálogos",
            "entidad" => "Estatus de Vacante"
        ];/*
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
        return Twig::fromRequest($request)->render($response, '/modulos/catalogos/EstatusVacantes/EstatusVacantes.twig', $template_vars);
    }
     /**
     * Genera peticion para obtener datos de la entidad
     */
    public function obtenerDatos(Request $request, Response $response, $args)
    {
        //Inicializa datos de response
        $code = 200;
        $res = [
            "estatus" => true,
            "mensaje" => "Operación pendiente",
            "data" => [],
            "meta" => [],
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
            /** datos paginados */
            $res['data'] = EstatusVacantesModel::obtenerDatos($filtros);

            $res['mensaje'] = (count($res['data']) > 0) ? "Datos encontrados." : "Sin datos";

        } catch (\Throwable $e) {
            $res['estatus'] = false;
            $res['mensaje'] = IS_PRODUC
                ? "Error interno en el servidor, contacte con el administrador."
                : $e->getMessage();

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
     * Genera registros y actualizaciones de la entidad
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
            $datos_obtenidos = json_decode($request->getBody()->getContents(), true);
            //Asignacion de valores
            $id_estatus_vacante = (isset($datos_obtenidos['id_estatus_vacante'])) ? $datos_obtenidos['id_estatus_vacante'] : 0;
            $nombre_estatus_vacante = isset($datos_obtenidos['nombre_estatus_vacante']) ? trim($datos_obtenidos['nombre_estatus_vacante']) : "";
            $descripcion = (isset($datos_obtenidos['descripcion'])) ? trim($datos_obtenidos['descripcion']) : "";
            $permite_postulaciones = filter_var($datos_obtenidos['permite_postulaciones'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            $es_final = filter_var($datos_obtenidos['es_final'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            //Validacion de valor nombre_estatus_vacante Obligatorio no debe estar vacío
            if(empty($nombre_estatus_vacante)){
                array_push($detalles_campos, [
                        "campo" => "nombre_estatus_vacante",
                        "mensaje" => "El nombre del estatus de vacante es obligatorio."
                    ]);
            }
            //Valores Bool
            if($permite_postulaciones === null){
                array_push($detalles_campos, [
                        "campo" => "permite_postulaciones",
                        "mensaje" => "El parametro permite postulaciones es obligatorio."
                    ]);
            }else{
                if(!is_bool($permite_postulaciones)){
                    array_push($detalles_campos, [
                        "campo" => "permite_postulaciones",
                        "mensaje" => "El parametro permite postulaciones debe ser de tipo booleano."
                    ]);
                }
            }
            if($es_final === null){
                array_push($detalles_campos, [
                        "campo" => "es_final",
                        "mensaje" => "El parametro es final es obligatorio."
                    ]);
            }else{
                if(!is_bool($es_final)){
                    array_push($detalles_campos, [
                        "campo" => "es_final",
                        "mensaje" => "El parametro es final debe ser de tipo booleano."
                    ]);
                }
            }
            //El id de la entidad debe ser numerico
            if(!is_numeric($id_estatus_vacante)){
                array_push($detalles_campos, [
                        "campo" => "id_estatus_vacante",
                        "mensaje" => "El id del estatus de vacante debe ser numerica."
                    ]);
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
            //SI estatus = true
            if($res['estatus']){
                //Si id_estatus_vacante es 0 se realiza INSERT
                if($id_estatus_vacante == 0){
                    //Validacion de duplicidad
                    $registro_existente = EstatusVacantesModel::whereRaw('LOWER(nombre_estatus_vacante) = ? ',[mb_strtolower(trim($nombre_estatus_vacante))])->first();
                    //Si existe se reasignan los datos de respuesta
                    if($registro_existente){
                        $res['estatus'] = false;
                        $res['mensaje'] = "Estatus de vacante ya registrado";
                        $code = 409;
                        $res['detalles'] = [
                            "mensaje" => "El estatus de vacante con el nombre introducido ya esta registrado y no paso filtro de duplicidad, verifique con los siguientes datos.",
                            "registro_existente" => $registro_existente
                        ];
                    //Si no, genera el insert y se reasignan los datos de respuesta
                    }else{
                        $ultimo_orden = EstatusVacantesModel::select('orden')
                            ->orderBy("orden", "DESC")
                            ->first();
                        $siguiente_orden = $ultimo_orden ? $ultimo_orden->orden + 1 : 1;
                        $insert = EstatusVacantesModel::create([
                            'nombre_estatus_vacante' => $nombre_estatus_vacante,
                            'descripcion' => $descripcion,
                            'permite_postulaciones' => $permite_postulaciones,
                            'es_final' => $es_final,
                            'orden' => $siguiente_orden,

                        ]);
                        $res['estatus'] = true;
                        $res['mensaje'] = "Datos guardados correctamente.";
                        $res['data'] = $insert;
                    }
                }
                //Si el id_estatus_vacante es distinto a 0, ejecuta la actualizacion
                if($id_estatus_vacante <> 0){
                    //Validacion de duplicidad que no sea igual al id obtenido
                    $registro_existente = EstatusVacantesModel::whereRaw('LOWER(nombre_estatus_vacante) = ? AND id_estatus_vacante <> ?',[mb_strtolower(trim($nombre_estatus_vacante)), $id_estatus_vacante])->first();
                    //Si existe se reasignan los datos  de respuesta
                    if($registro_existente){
                        $res['estatus'] = false;
                        $res['mensaje'] = "Estatus de vacante ya registrado";
                        $code = 409;
                        $res['detalles'] = [
                            "mensaje" => "El estatus de vacante con el nombre introducido ya esta registrado y no paso filtro de duplicidad, verifique con los siguientes datos.",
                            "registro_existente" => $registro_existente
                        ];
                    //Si no existe, se ejecuta la actualizacion
                    }else{
                        $update_data = EstatusVacantesModel::find($id_estatus_vacante);
                        if($update_data){
                            $update_data->nombre_estatus_vacante = $nombre_estatus_vacante;
                            $update_data->descripcion = $descripcion;
                            $update_data->permite_postulaciones = $permite_postulaciones;
                            $update_data->es_final = $es_final;
                            $update_data->fecha_actualizacion = date('Y-m-d H:i:s');
                            $update_data->save();
                            $res['estatus'] = true;
                            $res['mensaje'] = "Datos guardados correctamente.";
                            $res['data'] = $update_data;
                        }else{
                            $res['estatus'] = false;
                            $res['mensaje'] = "Estatus de vacante no encontrado";
                            $code = 400;
                            $res['detalles'] = [
                                "mensaje" => "El estatus de vacante no fue encontrada, revice sus parametros."
                            ];
                        }
                        
                    }
                }
            }

        }catch(\Throwable $e){
            $res['estatus'] = false;
            $res['mensaje'] = IS_PRODUC ? "Error interno en el servidor, contacte con el admnistrador." : $e->getMessage();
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
     * Genera una actualizacion del campo de activo de la entidad
     */
    public function cambiarEstatus(Request $request, Response $response, $args){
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
            $id_estatus_vacante = (isset($datos_obtenidos['id_estatus_vacante'])) ? $datos_obtenidos['id_estatus_vacante'] : 0;
            $activo = filter_var($datos_obtenidos['activo'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            //die(json_encode($activo));
            //El id de estatus de vacante debe ser numerico
            if($id_estatus_vacante == 0){
                array_push($detalles_campos, [
                        "campo" => "id_estatus_vacante",
                        "mensaje" => "El id del estatus de vacante es obligatoria."
                    ]);
            }else{
                if(!is_numeric($id_estatus_vacante)){
                    array_push($detalles_campos, [
                        "campo" => "id_estatus_vacante",
                        "mensaje" => "El id del estatus de vacante debe ser numerica."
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
                $buscar_registro = EstatusVacantesModel::where('id_estatus_vacante', $id_estatus_vacante)->first();
                if($buscar_registro){
                    $buscar_registro->activo = $activo;
                    $buscar_registro->fecha_actualizacion = date('Y-m-d H:i:s');
                    $buscar_registro->save();
                    $res['estatus'] = true;
                    $res['mensaje'] = "Datos guardados correctamente.";
                    $res['data'] = $buscar_registro;
                }else{
                    $res['estatus'] = false;
                    $res['mensaje'] = "Estatus de vacante no encontrado";
                    $code = 400;
                    $res['detalles'] = [
                        "mensaje" => "El estatus de vacante no fue encontrada, revice sus parametros."
                    ];
                }
            }
        }catch(\Throwable $e){
            $res['estatus'] = false;
            $res['mensaje'] = IS_PRODUC ? "Error interno en el servidor, contacte con el admnistrador." : $e->getMessage();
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