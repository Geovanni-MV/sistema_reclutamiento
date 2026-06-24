<?php
namespace App\Controllers\Seguridad;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controllers\BaseController;
use Slim\Views\Twig;
use App\Utils\Helpers;
use App\Models\Seguridad\UsuariosModel;
use App\Models\Reclutamiento\EmpresasModel;
use App\Models\Seguridad\TiposUsuariosModel;
use App\Models\Seguridad\RolesModel;
class UsuarioController extends BaseController{

    public function usuariosView(Request $request, Response $response, $args)
    {
        $template_vars = [
            'menu_activo'=>'home',
            "titulo" => "Usuarios",
            "titulo_tabla" => "Registros de Usuarios",
            "esquema" => "Seguridad",
            "usuario" => $this->getUsuario(),
            "roles" => RolesModel::where('activo', true)->orderBy('id_rol', 'asc')->get(),
            "empresas" => EmpresasModel::where('activo', true)->orderBy('id_empresa', 'asc')->get(),
            "tipos_usuarios" => TiposUsuariosModel::where('activo', true)->orderBy('id_tipo_usuario', 'asc')->get()
        ];
        
        //die('Requiere adaptacion a la nueva api rest');
        /*
        Permisos pendientes
        // Definir plantilla por defecto 
        $template_render = "error/accesoDenegado.twig";
        // Verificar si el usuario tiene permisos
        if ($this->validarPermiso(1, Self::ID_MENU)) {
            $template_render = "modulos/seguridad/usuarios.twig";
        }

        // Renderizar la plantilla
        return Twig::fromRequest($request)->render($response, $template_render, $template_vars);*/
        return Twig::fromRequest($request)->render($response, "modulos/seguridad/Usuarios/Usuarios.twig", $template_vars);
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
            $res['data'] = UsuariosModel::obtenerDatos($filtros);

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
     * Realiza la busqueda de cualquier  tipo de usuario(activo o inacivo)
     */
    public function obtenerUsuario(Request $request, Response $response, $args) {
        try{
            $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            
            $datos = $request->getQueryParams();
            if(!isset($datos['id_usuario'])){
                array_push($res['mensajes_error'], 'Falta el id del usuario.');
            }else{
                if(!is_numeric($datos['id_usuario'])){
                    array_push($res['mensajes_error'], 'El id del usuario no es de tipo numérico.');
                }
            }
            if(count($res['mensajes_error']) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = 'Error en la peticion';
            }else{
                
                $usuario = UsuariosModel::where('id_usuario', $datos['id_usuario'])->first();
                $res['data'] = $usuario ?? [];
                if($res['data']){
                    $res['mensaje'] = 'Datos encontrados.';
                }else{
                    $res['mensaje'] = 'Sin datos encontrados.';
                }
                
            }
            
            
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
        $code = 200;
        $detalles_campos = [];
        $res =  [
            "estatus" => true,
            "mensaje" => "Operación pendiente",
            "data" => [],
            "detalles" => []
        ];
        $helpers = new Helpers();
        try{
            
            $datos = json_decode($request->getBody()->getContents(), true);
            //Datos Formato
            //Id usuario
            $id_usuario = (isset($datos['id_usuario'])) ? trim($datos['id_usuario']) : 0;
            //Nombres
            $nombres = (isset($datos['nombres'])) ? trim($datos['nombres']) : '';
            //Apellidos
            $apellidos = (isset($datos['apellidos'])) ? trim($datos['apellidos']) : '';
            //Telefono
            $telefono = (isset($datos['telefono'])) ? $helpers->deleteSpace($datos['telefono']) : '';
            //Correo electronico
            $correo_electronico = (isset($datos['correo_electronico'])) ? trim($datos['correo_electronico']) : '';
            //Id empresa
            $id_empresa = (isset($datos['id_empresa'])) ? trim($datos['id_empresa']) : 0;
            //Id tipo usuario
            $id_tipo_usuario = (isset($datos['id_tipo_usuario'])) ? trim($datos['id_tipo_usuario']) : 0;
            //Id tipo de rol
            $id_rol = (isset($datos['id_rol'])) ? trim($datos['id_rol']) : 0;
            //Clave
            $clave = (isset($datos['clave'])) ? password_hash(trim($datos['clave']), PASSWORD_DEFAULT) : '';
            //Validacion de campos vacíos
            if(!is_numeric($id_usuario)){
                array_push($detalles_campos, [
                        "campo" => "id_usuario",
                        "mensaje" => "El id del usuario debe ser numérico."
                    ]);
            }
            if(!is_numeric($id_tipo_usuario)){
                array_push($detalles_campos, [
                        "campo" => "id_tipo_usuario",
                        "mensaje" => "El id del tipo de usuario debe ser numérico."
                    ]);
            }
            if(empty($nombres)){
                array_push($detalles_campos, [
                        "campo" => "nombres",
                        "mensaje" => "El nombre es requerido."
                    ]);
            }
            if(empty($apellidos)){
                array_push($detalles_campos, [
                        "campo" => "apellidos",
                        "mensaje" => "El apellido es requerido."
                    ]);
            }
            if(empty($telefono)){
                array_push($detalles_campos, [
                        "campo" => "telefono",
                        "mensaje" => "El teléfono es requerido."
                    ]);
            }
            if(empty($correo_electronico)){
                array_push($detalles_campos, [
                        "campo" => "correo_electronico",
                        "mensaje" => "El correo electronico es requerido."
                    ]);
            }
            if($id_tipo_usuario == 0){
                 array_push($detalles_campos, [
                        "campo" => "id_tipo_usuario",
                        "mensaje" => "El tipo de usuario es requerido."
                    ]);
            }
            if($id_rol == 0){
                 array_push($detalles_campos, [
                        "campo" => "id_rol",
                        "mensaje" => "El rol del usuario es requerido."
                    ]);
            }
            if(empty($clave)){
                array_push($detalles_campos, [
                        "campo" => "clave",
                        "mensaje" => "La clave/contraseña es requerida."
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
            //SI estatus = TRUE
            if($res['estatus']){
                if($id_usuario == 0){
                    $registro_existente = UsuariosModel::whereRaw('telefono = ? OR trim(correo_electronico) = ?', [$telefono, $correo_electronico])->first();
                    
                    //Si existe se reasignan los datos de respuesta
                    if($registro_existente){
                        $res['estatus'] = false;
                        $res['mensaje'] = "El teléfono y/o el correo electronico ya fueron registrados.";
                        $code = 409;
                        $res['detalles'] = [
                            "mensaje" => "El teléfono y/o el correo electronico introducido ya esta registrado y no paso filtro de duplicidad, verifique con los siguientes datos.",
                            "registro_existente" => $registro_existente
                        ];
                    }else{
                        $insert = UsuariosModel::create([
                            'nombres'=>$nombres,
                            'apellidos'=>$apellidos,
                            'telefono'=>$telefono,
                            'correo_electronico'=>$correo_electronico,
                            'id_empresa'=>$id_empresa,
                            'id_tipo_usuario'=>$id_tipo_usuario,
                            'id_rol'=>$id_rol,
                            'clave_hash'=>$clave
                        ]);
                        $res['estatus'] = true;
                        $res['mensaje'] = "Datos guardados correctamente.";
                        $res['data'] = $insert;
                    }
                }
                //Si el id_usuario es distinto a 0, ejecuta la actualizacion
                if($id_usuario <> 0){
                    $registro_existente = UsuariosModel::whereRaw('telefono = ? OR trim(correo_electronico) = ? AND id_usuario <> ?', [$telefono, $correo_electronico, $id_usuario])->first();
                    //Si eciste se reagisnan los datos de respuesta
                    if($registro_existente){
                        $res['estatus'] = false;
                        $res['mensaje'] = "Teléfono y/o correo electronico ya fueron registrados.";
                        $code = 409;
                        $res['detalles'] = [
                            "mensaje" => "El teléfono y/o el correo electronico introducido ya esta registrado y no paso filtro de duplicidad, verifique con los siguientes datos.",
                            "registro_existente" => $registro_existente
                        ];
                    }else{
                        $update_data = UsuariosModel::find($id_usuario);
                        if($update_data){
                            $update_data->nombres=$nombres;
                            $update_data->apellidos=$apellidos;
                            $update_data->telefono=$telefono;
                            $update_data->correo_electronico=$correo_electronico;
                            $update_data->id_empresa=$id_empresa;
                            $update_data->id_tipo_usuario=$id_tipo_usuario;
                            $update_data->id_rol=$id_rol;
                            $update_data->clave_hash=$clave;
                            $update_data->fecha_actualizacion = date('Y-m-d H:i:s');
                            $update_data->save();
                            $res['estatus'] = true;
                            $res['mensaje'] = "Datos guardados correctamente.";
                            $res['data'] = $update_data;
                        }else{
                            $res['estatus'] = false;
                            $res['mensaje'] = "El usuario no encontrado";
                            $code = 400;
                            $res['detalles'] = [
                                "mensaje" => "El usuario no fue encontrada, revice sus parametros."
                            ];
                        }
                    }
                }
            }

        }catch(\Exception $e){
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
     * Pendiente
     */
    public function cambiarActivo(Request $request, Response $response, $args){
        
        try{
            $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            $datos = json_decode($request->getBody()->getContents(), true);
            //die(json_encode($datos));
            $id_usuario = (!empty($datos['id_usuario'])) ? $datos['id_usuario'] :  0;
            $cambio_estatus = strval($datos['estatus_cambio']) ?? "";
            if(!is_numeric($id_usuario)){
                array_push($res['mensajes_error'], 'El id del usuario debe ser numérico');
            }
            if(!is_numeric($cambio_estatus)){
                array_push($res['mensajes_error'], 'El cambio de estatus debe ser numérico');
            }else{
                if($cambio_estatus != 1 && $cambio_estatus != 0){
                    array_push($res['mensajes_error'], 'El estatus no es valido, se usa formato de 1 y/o 0.');
                }
            }
            //Si mensajes_error tiene indices generar estatus false
            if(count($res['mensajes_error']) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = 'Faltan datos.';
            }
            //Si el estatus es true genera la peticion a la bd
            if($res['estatus']){
                $usuario_cambio_estatus = UsuariosModel::where('id_usuario', $id_usuario)->first();
                if(!empty($usuario_cambio_estatus)){
                    $usuario_cambio_estatus->activo = $cambio_estatus;
                    $usuario_cambio_estatus->fecha_actualizacion = date('Y-m-d H:i:s');
                    if($usuario_cambio_estatus->save()){
                        $res['estatus'] = true;
                        $res['mensaje'] = 'Se cambio el estatus exitosamente.';
                    }else{
                        $res['estatus'] = false;
                        $res['mensaje'] = 'No se realizo el cambio de estatus.';
                    }
                }
            }
        }catch(\Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = false;
            $res['mensaje'] = 'Error';
            array_push($res['mensajes_error'], $message);
            $res['data'] = [];
            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }

    /*  INICIALIZACIÓN DE FUNCIÓN

    public function nombre(Request $request, Response $response, $args) {
        try{
            $res = [
                'estatus' => 1,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
        }catch(\Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = false;
            $res['mensaje'] = 'Error';
            array_push($res['mensajes_error'], $message);
            $res['data'] = [];
            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }
    */
    
    


    
}
?>