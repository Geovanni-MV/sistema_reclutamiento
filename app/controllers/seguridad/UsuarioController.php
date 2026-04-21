<?php
namespace App\Controllers\Seguridad;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controllers\BaseController;
use Slim\Views\Twig;

use App\Utils\Helpers;
use App\Models\Seguridad\UsuariosModel;
use App\Models\Reclutamiento\EmpresasModel;
use App\Models\Catalogos\TiposUsuariosModel;
class UsuarioController extends BaseController{

    public function usuariosView(Request $request, Response $response, $args){
        $empresas = EmpresasModel::where('activo', 1)->get();
        $tipos_usuarios = TiposUsuariosModel::where('activo', 1)->get();
        $template_vars = [
            'empresas' => $empresas,
            'tipos_usuarios' => $tipos_usuarios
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
        return Twig::fromRequest($request)->render($response, '/modulos/reclutamiento/usuarios.twig', $template_vars);
    }

    public function obtenerUsuarios(Request $request, Response $response, $args) {
        try{
            $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            $usuarios = UsuariosModel::consultarUsuarios();
            $res['data'] = $usuarios;
            $res['mensaje'] = (count($usuarios) > 0) ? 'Datos encontrados.' : 'Sin datos encontrados.';
            
        }catch(Exception $e){
            $mensaje = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = 0;
            $res['mensaje'] = $mensaje;
            $res['data'] = [];

            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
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
            
            
        }catch(Exception $e){
            $mensaje = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = 0;
            $res['mensaje'] = $mensaje;
            $res['data'] = [];

            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }

    public function guardarDatos(Request $request, Response $response, $args){
        try{
            $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            $helpers = new Helpers();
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
            //Clave
            $clave = (isset($datos['clave'])) ? password_hash(trim($datos['clave']), PASSWORD_DEFAULT) : '';
            //Validacion de campos vacíos
            if(!is_numeric($id_usuario)){
                array_push($res['mensajes_error'], 'El id del usuario debe ser numerico.');
            }
            if(!is_numeric($id_empresa)){
                array_push($res['mensajes_error'], 'El id de la empresa debe ser numerico.');
            }
            if(!is_numeric($id_tipo_usuario)){
                array_push($res['mensajes_error'], 'El id del tipo de usuario debe ser numerico.');
            }
            if(empty($nombres)){
                array_push($res['mensajes_error'], 'El nombre es requerido.');
            }
            if(empty($apellidos)){
                array_push($res['mensajes_error'], 'El apellido es requerido.');
            }
            if(empty($telefono)){
                array_push($res['mensajes_error'], 'El teléfono es requerido.');
            }
            if(empty($correo_electronico)){
                array_push($res['mensajes_error'], 'El correo electronico es requerido.');
            }
            if($id_tipo_usuario == 0){
                array_push($res['mensajes_error'], 'El tipo de usuario es requerido.');
            }
            if(empty($clave)){
                array_push($res['mensajes_error'], 'La clave/contraseña es requerida.');
            }
            //Si mensajes_error tiene indices generar estatus false
            if(count($res['mensajes_error']) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = 'Faltan datos.';
            }
            //Si el estatus es true genera la peticion a la bd
            if($res['estatus']){
                $respuesta_peticion = UsuariosModel::registrar_actualizar_usuario($id_usuario, $nombres, $apellidos, $telefono, $correo_electronico, $id_empresa, $id_tipo_usuario, $clave);
                //Se genera la respuesta de acuerdo al return de la funcion en postgresql
                $res['estatus'] = $respuesta_peticion->estatus;
                $res['mensaje'] = $respuesta_peticion->mensaje;
                $res['mensajes_error'] = $helpers->parsePgArray($respuesta_peticion->errores);
            }

        }catch(Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = false;
            $res['mensaje'] = 'Error';
            array_push($res['mensajes_error'], $message);
            $res['data'] = [];
            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }
    /**
     * Pendiente
     */
    public function cambiarEstatus(Request $request, Response $response, $args){
        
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
                array_push($res['mensajes_error'], 'El id del usuario debe ser numerico');
            }
            if(!is_numeric($cambio_estatus)){
                array_push($res['mensajes_error'], 'El cambio de estatus debe ser numerico');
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
        }catch(Exception $e){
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
        }catch(Exception $e){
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