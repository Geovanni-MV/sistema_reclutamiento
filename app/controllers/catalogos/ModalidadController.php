<?php

namespace App\Controllers\Catalogos;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\Twig;
use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use App\Models\Catalogos\ModalidadesModel;
class ModalidadController extends BaseController {
    public function renderModule(Request $request, Response $response, $args){
        $template_vars = [
            "titulo" => "Modalidades",
            "titulo_tabla" => "Registros de Modalidades",
            "esquema" => "Catálogos",
            "entidad" => "Modalidades"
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
        return Twig::fromRequest($request)->render($response, '/modulos/catalogos/Modalidades/Modalidades.twig', $template_vars);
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
            $res['data'] = ModalidadesModel::obtenerDatos($filtros);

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
            $id_modalidad = (isset($datos_obtenidos['id_modalidad'])) ? $datos_obtenidos['id_modalidad'] : 0;
            $nombre_modalidad = isset($datos_obtenidos['nombre_modalidad']) ? trim($datos_obtenidos['nombre_modalidad']) : "";
            $descripcion = (isset($datos_obtenidos['descripcion'])) ? trim($datos_obtenidos['descripcion']) : "";
            //Validacion de valor nombre_modalidad Obligatorio no debe estar vacío
            if(empty($nombre_modalidad)){
                array_push($detalles_campos, [
                        "campo" => "nombre_modalidad",
                        "mensaje" => "El nombre de la modalidad es obligatorio."
                    ]);
            }
            //El id de la entidad debe ser numerico
            if(!is_numeric($id_modalidad)){
                array_push($detalles_campos, [
                        "campo" => "id_modalidad",
                        "mensaje" => "El id de la modalidad debe ser numerica."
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
                //Si id_modalidad es 0 se realiza INSERT
                if($id_modalidad == 0){
                    //Validacion de duplicidad
                    $registro_existente = ModalidadesModel::whereRaw('LOWER(nombre_modalidad) = ? ',[mb_strtolower(trim($nombre_modalidad))])->first();
                    //Si existe se reasignan los datos de respuesta
                    if($registro_existente){
                        $res['estatus'] = false;
                        $res['mensaje'] = "Modalidad ya registrada";
                        $code = 409;
                        $res['detalles'] = [
                            "mensaje" => "La modalidad con el nombre introducido ya esta registrado y no paso filtro de duplicidad, verifique con los siguientes datos.",
                            "registro_existente" => $registro_existente
                        ];
                    //Si no, genera el insert y se reasignan los datos de respuesta
                    }else{
                        $insert = ModalidadesModel::create([
                            'nombre_modalidad' => $nombre_modalidad,
                            'descripcion' => $descripcion
                        ]);
                        $res['estatus'] = true;
                        $res['mensaje'] = "Datos guardados correctamente.";
                        $res['data'] = $insert;
                    }
                }
                //Si el id_modalidad es distinto a 0, ejecuta la actualizacion
                if($id_modalidad <> 0){
                    //Validacion de duplicidad que no sea igual al id obtenido
                    $registro_existente = ModalidadesModel::whereRaw('LOWER(nombre_modalidad) = ? AND id_modalidad <> ?',[mb_strtolower(trim($nombre_modalidad)), $id_modalidad])->first();
                    //Si existe se reasignan los datos  de respuesta
                    if($registro_existente){
                        $res['estatus'] = false;
                        $res['mensaje'] = "Modalidad ya registrado";
                        $code = 409;
                        $res['detalles'] = [
                            "mensaje" => "La modalidad con el nombre introducido ya esta registrado y no paso filtro de duplicidad, verifique con los siguientes datos.",
                            "registro_existente" => $registro_existente
                        ];
                    //Si no existe, se ejecuta la actualizacion
                    }else{
                        $update_data = ModalidadesModel::find($id_modalidad);
                        if($update_data){
                            $update_data->nombre_modalidad = $nombre_modalidad;
                            $update_data->descripcion = $descripcion;
                            $update_data->fecha_actualizacion = date('Y-m-d H:i:s');
                            $update_data->save();
                            $res['estatus'] = true;
                            $res['mensaje'] = "Datos guardados correctamente.";
                            $res['data'] = $update_data;
                        }else{
                            $res['estatus'] = false;
                            $res['mensaje'] = "Modalidad no encontrado";
                            $code = 400;
                            $res['detalles'] = [
                                "mensaje" => "La modalidad no fue encontrada, revice sus parametros."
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
            $id_modalidad = (isset($datos_obtenidos['id_modalidad'])) ? $datos_obtenidos['id_modalidad'] : 0;
            $activo = filter_var($datos_obtenidos['activo'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            //die(json_encode($activo));
            //El id de la modalidad debe ser numerico
            if($id_modalidad == 0){
                array_push($detalles_campos, [
                        "campo" => "id_modalidad",
                        "mensaje" => "El id de la modalidad es obligatoria."
                    ]);
            }else{
                if(!is_numeric($id_modalidad)){
                    array_push($detalles_campos, [
                        "campo" => "id_modalidad",
                        "mensaje" => "El id de la modalidad debe ser numerica."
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
                $buscar_registro = ModalidadesModel::where('id_modalidad', $id_modalidad)->first();
                if($buscar_registro){
                    $buscar_registro->activo = $activo;
                    $buscar_registro->fecha_actualizacion = date('Y-m-d H:i:s');
                    $buscar_registro->save();
                    $res['estatus'] = true;
                    $res['mensaje'] = "Datos guardados correctamente.";
                    $res['data'] = $buscar_registro;
                }else{
                    $res['estatus'] = false;
                    $res['mensaje'] = "Modalidad no encontrada";
                    $code = 400;
                    $res['detalles'] = [
                        "mensaje" => "La modalidad no fue encontrada, revice sus parametros."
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