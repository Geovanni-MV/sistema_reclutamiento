<?php

namespace App\Controllers\Reclutamiento;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\Twig;

use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use App\Models\Reclutamiento\SedesModel;
use App\Models\Reclutamiento\EmpresasModel;
class SedeController extends BaseController {
    public function renderModule(Request $request, Response $response, $args){
        $template_vars = [
            'menu_activo'=>'home',
            "titulo" => "Sedes",
            "titulo_tabla" => "Registros de Sedes",
            "esquema" => "Catálogos",
            "entidad" => "Sedes",
            "empresas" => EmpresasModel::where("activo", true)->get(),
            "usuario" => $this->getUsuario()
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
        return Twig::fromRequest($request)->render($response, '/modulos/reclutamiento/Sedes/Sedes.twig', $template_vars);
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
            "detalles" => []
        ];

        try {
            //Obtiene los parametros del endpoint
            $parametros = $request->getQueryParams();
            $filtros = [];
            if(isset($parametros['buscador'])){
                $filtros['buscador']=$parametros['buscador'];
            }
            if(isset($parametros['id_empresa'])){
                $filtros['id_empresa']=$parametros['id_empresa'];
            }
            if(isset($parametros['activo'])){
                $filtros['activo']=$parametros['activo'];
            }
            if(isset($parametros['admite_entrevistas'])){
                $filtros['admite_entrevistas']=$parametros['admite_entrevistas'];
            }
            /** datos paginados */
            $res['data'] = SedesModel::obtenerDatos($filtros);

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
            $id_sede = (isset($datos_obtenidos['id_sede'])) ? $datos_obtenidos['id_sede'] : 0;
            $id_empresa = (isset($datos_obtenidos['id_empresa'])) ? $datos_obtenidos['id_empresa'] : 0;
            $nombre_sede = isset($datos_obtenidos['nombre_sede']) ? trim($datos_obtenidos['nombre_sede']) : "";
            $direccion = isset($datos_obtenidos['direccion']) ? trim($datos_obtenidos['direccion']) : "";
            $colonia = isset($datos_obtenidos['colonia']) ? trim($datos_obtenidos['colonia']) : "";
            $municipio = isset($datos_obtenidos['municipio']) ? trim($datos_obtenidos['municipio']) : "";
            $estado = isset($datos_obtenidos['estado']) ? trim($datos_obtenidos['estado']) : "";
            $codigo_postal = isset($datos_obtenidos['codigo_postal']) ? trim($datos_obtenidos['codigo_postal']) : "";
            $referencia_ubicacion = isset($datos_obtenidos['referencia_ubicacion']) ? trim($datos_obtenidos['referencia_ubicacion']) : "";
            $latitud = isset($datos_obtenidos['latitud']) ? trim($datos_obtenidos['latitud']) : "";
            $longitud = isset($datos_obtenidos['longitud']) ? trim($datos_obtenidos['longitud']) : "";
            $admite_entrevistas = filter_var($datos_obtenidos['admite_entrevistas'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            
            //Validacion de valor nombre_genero Obligatorio no debe estar vacío
            if($id_empresa == 0){
                array_push($detalles_campos, [
                    "campo" => "id_empresa",
                    "mensaje" => "El id de la empresa es obligatoria."
                ]);
            }else{
                if(!is_numeric($id_empresa)){
                    array_push($detalles_campos, [
                        "campo" => "id_empresa",
                        "mensaje" => "El id de la empresa debe ser numérica."
                    ]);
                }
            }
            if(empty($nombre_sede)){
                array_push($detalles_campos, [
                    "campo" => "nombre_sede",
                    "mensaje" => "El nombre de la sede es obligatorio."
                ]);
            }
            if(empty($direccion)){
                array_push($detalles_campos, [
                    "campo" => "direccion",
                    "mensaje" => "La dirección de la sede es obligatorio."
                ]);
            }
            if(empty($colonia)){
                array_push($detalles_campos, [
                    "campo" => "colonia",
                    "mensaje" => "La colonia de la sede es obligatorio."
                ]);
            }
            if(empty($colonia)){
                array_push($detalles_campos, [
                    "campo" => "municipio",
                    "mensaje" => "El municipio de la sede es obligatorio."
                ]);
            }
            if(empty($estado)){
                array_push($detalles_campos, [
                    "campo" => "estado",
                    "mensaje" => "El estado de la sede es obligatorio."
                ]);
            }
            if(empty($codigo_postal)){
                array_push($detalles_campos, [
                    "campo" => "codigo_postal",
                    "mensaje" => "El codigo postal de la sede es obligatorio."
                ]);
            }
            if(empty($latitud)){
                array_push($detalles_campos, [
                    "campo" => "latitud",
                    "mensaje" => "La latitud para el mapa digital de la sede es obligatorio."
                ]);
            }
            if(empty($longitud)){
                array_push($detalles_campos, [
                    "campo" => "longitud",
                    "mensaje" => "La longitud para el mapa digital de la sede es obligatorio."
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
                //Si id_sede es 0 se realiza INSERT
                if($id_sede == 0){

                    $insert = SedesModel::create([
                        'id_empresa' => $id_empresa,
                        'nombre_sede' => $nombre_sede,
                        'direccion' => $direccion,
                        'colonia' => $colonia,
                        'municipio' => $municipio,
                        'estado' => $estado,
                        'codigo_postal' => $codigo_postal,
                        'referencia_ubicacion' => $referencia_ubicacion,
                        'latitud' => $latitud,
                        'longitud' => $longitud,
                        'admite_entrevistas' => $admite_entrevistas
                    ]);
                    $res['estatus'] = true;
                    $res['mensaje'] = "Datos guardados correctamente.";
                    $res['data'] = $insert;
                }
                //Si el id_sede es distinto a 0, ejecuta la actualizacion
                if($id_sede <> 0){
                    $update_data = SedesModel::find($id_sede);
                    if($update_data){
                        $update_data->id_empresa = $id_empresa;
                        $update_data->nombre_sede = $nombre_sede;
                        $update_data->direccion = $direccion;
                        $update_data->colonia = $colonia;
                        $update_data->municipio = $municipio;
                        $update_data->estado = $estado;
                        $update_data->codigo_postal = $codigo_postal;
                        $update_data->referencia_ubicacion = $referencia_ubicacion;
                        $update_data->latitud = $latitud;
                        $update_data->longitud = $longitud;
                        $update_data->admite_entrevistas = $admite_entrevistas;
                        $update_data->fecha_actualizacion = date('Y-m-d H:i:s');
                        $update_data->save();
                        $res['estatus'] = true;
                        $res['mensaje'] = "Datos guardados correctamente.";
                        $res['data'] = $update_data;
                    }else{
                        $res['estatus'] = false;
                        $res['mensaje'] = "Sede no encontrado";
                        $code = 400;
                        $res['detalles'] = [
                            "mensaje" => "La sede no fue encontrada, revice sus parametros."
                        ];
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
        return $this->jsonResponse($response, $res, $code);
        
    }
    /**
     * Genera una actualizacion del campo de activo de la entidad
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
            $id_sede = (isset($datos_obtenidos['id_sede'])) ? $datos_obtenidos['id_sede'] : 0;
            $activo = filter_var($datos_obtenidos['activo'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            //die(json_encode($activo));
            //El id de genero debe ser numerico
            if($id_sede == 0){
                array_push($detalles_campos, [
                        "campo" => "id_sede",
                        "mensaje" => "El id de la sede es obligatoria."
                    ]);
            }else{
                if(!is_numeric($id_sede)){
                    array_push($detalles_campos, [
                        "campo" => "id_sede",
                        "mensaje" => "El id de la sede debe ser numerica."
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
                $buscar_registro = SedesModel::where('id_sede', $id_sede)->first();
                if($buscar_registro){
                    $buscar_registro->activo = $activo;
                    $buscar_registro->fecha_actualizacion = date('Y-m-d H:i:s');
                    $buscar_registro->save();
                    $res['estatus'] = true;
                    $res['mensaje'] = "Datos guardados correctamente.";
                    $res['data'] = $buscar_registro;
                }else{
                    $res['estatus'] = false;
                    $res['mensaje'] = "Sede no encontrada";
                    $code = 400;
                    $res['detalles'] = [
                        "mensaje" => "La sede no fue encontrada, revice sus parametros."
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