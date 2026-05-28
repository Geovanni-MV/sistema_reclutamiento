<?php

namespace App\Controllers\Seguridad;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\Twig;
use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use App\Models\Seguridad\PermisosRolesModel;
use App\Models\Seguridad\RolesModel;
use App\Models\Seguridad\PermisosModel;
use App\Models\Seguridad\MenuModel;

class PermisoRolController extends BaseController{
    public function renderModule(Request $request, Response $response, $args){
        $template_vars = [
            "titulo" => "Permisos Por Roles",
            "titulo_tabla" => "Registros de Permisos Por Roles",
            "esquema" => "Seguridad",
            "entidad" => "Permisos Por Roles"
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
        return Twig::fromRequest($request)->render($response, '/modulos/seguridad/PermisosRoles/PermisosRoles.twig', $template_vars);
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
            $res['data'] = PermisosRolesModel::obtenerDatos($filtros);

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
            //Asignacion de Valores
            $id_rol = (isset($datos_obtenidos['id_rol'])) ? $datos_obtenidos['id_rol'] : 0;
            $rol_existente = RolesModel::where('id_rol', $id_rol)
                ->where('activo', true)
                ->exists();

            if(!$rol_existente){
                array_push($detalles_campos, [
                        "campo" => "id_rol",
                        "mensaje" => "El rol no existe."
                    ]);
            }
            $configuracion_menu = (isset($datos_obtenidos['configuracion_menu'])) ? $datos_obtenidos['configuracion_menu'] : [];
            if(empty($configuracion_menu)){
                array_push($detalles_campos, [
                        "campo" => "configuracion_menu",
                        "mensaje" => "Se requiere configuracion del menu"
                    ]);
            }else{
                foreach($configuracion_menu as $configuracion){
                    $id_menu = (isset($configuracion['id_menu'])) ? $configuracion['id_menu'] : 0;
                    $menu_existente = MenuModel::where('id_menu', $id_menu)
                        ->where('activo', true)
                        ->exists();

                    if(!$menu_existente){
                        array_push($detalles_campos, [
                                "campo" => "id_menu",
                                "mensaje" => "El menu no existe."
                            ]);
                    }else{
                        foreach($configuracion_permisos as $configuracion_permiso){
                            $id_permiso = (isset($configuracion_permiso['id_permiso'])) ? $configuracion_permiso['id_permiso'] : 0;
                            $activo = filter_var($configuracion_permiso['activo'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                            $permiso_existente = PermisosModel::where('id_permiso', $id_permiso)
                                ->where('activo', true)
                                ->exists();
                            
                            if(!$permiso_existente){
                                array_push($detalles_campos, [
                                        "campo" => "id_permiso",
                                        "mensaje" => "El permiso no existe."
                                    ]);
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
                        }
                    }
                }
            }
            if(count($detalles_campos) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = "Operación inválida.";
                $code = 400;
                $res['detalles'] = [
                    'detalles_campos' => $detalles_campos
                ];
            }
            //ID MENU = UN ID
            //ID_ROL = UN ID
            //ID_PERMISO = MULTIPLES PERMISOS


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
        return$this->jsonResponse($response, $res, $code);
    }
}

?>