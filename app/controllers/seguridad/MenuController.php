<?php
namespace App\Controllers\Seguridad;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\Twig;

use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use App\Models\Seguridad\MenuModel;
class MenuController extends BaseController{

    public function renderModule(Request $request, Response $response, $args){
        $template_vars = [
            "titulo" => "Menu",
            "titulo_tabla" => "Registros de Menu",
            "esquema" => "Catálogos",
            "entidad" => "Menu"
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
        return Twig::fromRequest($request)->render($response, '/modulos/seguridad/Menu/Menu.twig', $template_vars);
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
            if(isset($parametros['activo'])){
                $filtros['activo']=$parametros['activo'];
            }
            /** datos paginados */
            $res['data'] = MenuModel::obtenerDatos($filtros);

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
            //Asignacion de valores a variables
            $id_menu = (isset($datos_obtenidos['id_menu'])) ? $datos_obtenidos['id_menu'] : 0;
            $id_menu_padre = (isset($datos_obtenidos['id_menu_padre'])) ? $datos_obtenidos['id_menu_padre'] : 0;
            $es_padre = filter_var($datos_obtenidos['es_padre'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            $es_colapsable = filter_var($datos_obtenidos['es_padre'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            $nombre_menu = (isset($datos_obtenidos['nombre_menu'])) ? trim($datos_obtenidos['nombre_menu']) : "";
            $icono_clase = (isset($datos_obtenidos['icono_clase'])) ? trim($datos_obtenidos['icono_clase']) : "";
            $descripcion = (isset($datos_obtenidos['descripcion'])) ? $datos_obtenidos['descripcion'] : "";
            $ruta = (isset($datos_obtenidos['ruta'])) ? $datos_obtenidos['ruta'] : "";
            //Validaciones
            if($es_padre === null){
                array_push($detalles_campos, [
                        "campo" => "es_padre",
                        "mensaje" => "El parametro es padre es obligatorio."
                    ]);
            }else{
                if(!is_bool($es_padre)){
                    array_push($detalles_campos, [
                        "campo" => "es_padre",
                        "mensaje" => "El parametro es padre debe ser de tipo booleano."
                    ]);
                }
            }
            if($es_colapsable === null){
                array_push($detalles_campos, [
                        "campo" => "es_colapsable",
                        "mensaje" => "El parametro es colapsable es obligatorio."
                    ]);
            }else{
                if(!is_bool($es_colapsable)){
                    array_push($detalles_campos, [
                        "campo" => "es_padre",
                        "mensaje" => "El parametro es colapsable debe ser de tipo booleano."
                    ]);
                }
            }
            if(empty($nombre_menu)){
                array_push($detalles_campos, [
                        "campo" => "nombre_menu",
                        "mensaje" => "El nombre del menu es obligatorio."
                    ]);
            }
            if(empty($icono_clase)){
                array_push($detalles_campos, [
                        "campo" => "icono_clase",
                        "mensaje" => "El icono es obligatorio."
                    ]);
            }
            if(empty($ruta)){
                array_push($detalles_campos, [
                        "campo" => "ruta",
                        "mensaje" => "La ruta es obligatoria."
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
            if($res['estatus']){
                //Si id_menu es 0 se realiza insert
                if($id_menu == 0){
                    //Validacion de duplicidad
                    $registro_existente = MenuModel::whereRaw('LOWER(nombre_menu) = ? OR LOWER(ruta) = ?',[mb_strtolower(trim($nombre_menu)), mb_strtolower(trim($ruta))])->first();
                    //Si existe se reasignan los datos de respuesta
                    if($registro_existente){
                        $res['estatus'] = false;
                        $res['mensaje'] = "Menu ya registrado";
                        $code = 409;
                        $res['detalles'] = [
                            "mensaje" => "El Menu con el nombre y/o ruta introducida ya esta registrado y no paso filtro de duplicidad, verifique con los siguientes datos.",
                            "registro_existente" => $registro_existente
                        ];
                    }else{
                        $ultimo_orden = MenuModel::select('orden')
                            ->where('es_padre', $es_padre)
                            ->where('id_menu_padre', $id_menu_padre)
                            ->orderBy("orden", "DESC")
                            ->first();
                        
                        $siguiente_orden = $ultimo_orden ? $ultimo_orden->orden + 1 : 1;
                        $insert = MenuModel::create([
                            'id_menu_padre' => $id_menu_padre,
                            'es_padre' => $es_padre,
                            'es_colapsable' => $es_colapsable,
                            'nombre_menu' => $nombre_menu,
                            'icono_clase' => $icono_clase,
                            'descripcion' => $descripcion,
                            'ruta' => $ruta,
                            'orden' => $siguiente_orden
                        ]);
                        $res['estatus'] = true;
                        $res['mensaje'] = "Datos guardados correctamente.";
                        $res['data'] = $insert;
                    }
                }
                //Si el id_menu es distinto a 0, ejecuta la actualizacion
                if($id_menu <> 0){
                    $registro_existente = MenuModel::whereRaw(
                        '(LOWER(nombre_menu) = ? OR LOWER(ruta) = ?) AND id_menu <> ?',
                        [
                            mb_strtolower(trim($nombre_menu)),
                            mb_strtolower(trim($ruta)),
                            $id_menu
                        ]
                    )->first();

                    if($registro_existente){
                        $res['estatus'] = false;
                        $res['mensaje'] = "Menu ya registrado";
                        $code = 409;
                        $res['detalles'] = [
                            "mensaje" => "El menu con el nombre introducido y/o la ruta introducida ya esta registrado y no paso filtro de duplicidad, verifique con los siguientes datos.",
                            "registro_existente" => $registro_existente
                        ];
                    }else{
                        $update_data = MenuModel::find($id_menu);
                        if($update_data){
                            $update_data->id_menu_padre = $id_menu_padre;
                            $update_data->es_padre = $es_padre;
                            $update_data->es_colapsable = $es_colapsable;
                            $update_data->nombre_menu = $nombre_menu;
                            $update_data->icono_clase = $icono_clase;
                            $update_data->descripcion = $descripcion;
                            $update_data->ruta = $ruta;
                            $update_data->fecha_actualizacion = date('Y-m-d H:i:s');
                            $update_data->save();
                            $res['estatus'] = true;
                            $res['mensaje'] = "Datos guardados correctamente.";
                            $res['data'] = $update_data;
                        }else{
                            $res['estatus'] = false;
                            $res['mensaje'] = "Menu no encontrado";
                            $code = 400;
                            $res['detalles'] = [
                                "mensaje" => "El menu no fue encontrado, revice sus parametros."
                            ];
                        }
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
            $id_menu = (isset($datos_obtenidos['id_menu'])) ? $datos_obtenidos['id_menu'] : 0;
            $activo = filter_var($datos_obtenidos['activo'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            //die(json_encode($activo));
            //El id de menu debe ser numerico
            if($id_menu == 0){
                array_push($detalles_campos, [
                        "campo" => "id_menu",
                        "mensaje" => "El id del menu es obligatoria."
                    ]);
            }else{
                if(!is_numeric($id_menu)){
                    array_push($detalles_campos, [
                        "campo" => "id_menu",
                        "mensaje" => "El id del menu debe ser numerica."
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
                $buscar_registro = MenuModel::where('id_menu', $id_menu)->first();
                if($buscar_registro){
                    $buscar_registro->activo = $activo;
                    $buscar_registro->fecha_actualizacion = date('Y-m-d H:i:s');
                    $buscar_registro->save();
                    $res['estatus'] = true;
                    $res['mensaje'] = "Datos guardados correctamente.";
                    $res['data'] = $buscar_registro;
                }else{
                    $res['estatus'] = false;
                    $res['mensaje'] = "Menu no encontrada";
                    $code = 400;
                    $res['detalles'] = [
                        "mensaje" => "El menu no fue encontrado, revice sus parametros."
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