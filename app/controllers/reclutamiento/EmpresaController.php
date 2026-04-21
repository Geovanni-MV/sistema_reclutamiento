<?php
namespace App\Controllers\Reclutamiento;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use App\Models\Reclutamiento\EmpresasModel;
use Slim\Views\Twig;
use App\Utils\Helpers;

class EmpresaController extends BaseController{

    public function empresasView(Request $request, Response $response, $args){
        $template_vars = [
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

    public function obtenerEmpresas(Request $request, Response $response, $args) {
        try{
            $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            $empresas = EmpresasModel::all();
            $res['data'] = $empresas;
            $res['mensaje'] = (count($empresas) > 0) ? 'Datos encontrados.' : 'Sin datos encontrados.';
            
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
    public function obtenerEmpresa(Request $request, Response $response, $args) {
        try{
            $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            
            $datos = $request->getQueryParams();
            if(!isset($datos['id_empresa'])){
                array_push($res['mensajes_error'], 'Falta el id de la empresa.');
            }else{
                if(!is_numeric($datos['d_empresa'])){
                    array_push($res['mensajes_error'], 'El id de la empresa no es de tipo numérico.');
                }
            }
            if(count($res['mensajes_error']) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = 'Error en la peticion';
            }else{
                
                $usuario = EmpresasModel::where('id_empresa', $datos['id_empresa'])->first();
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
    /*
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
    }*/
    /**
     * Pendiente
     */
    /*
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
            $cambio_estatus  = $datos['estatus_cambio'] ?? '';
            die($cambio_estatus);
            if(!is_numeric($id_usuario)){
                array_push($res['mensajes_error'], 'El id del usuario debe ser numerico');
            }
            if(!is_bool($cambio_estatus)){
                array_push($res['mensajes_error'], 'El cambio de estatus debe ser bool');
            }

            //Si mensajes_error tiene indices generar estatus false
            if(count($res['mensajes_error']) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = 'Faltan datos.';
            }
            //Si el estatus es true genera la peticion a la bd
            if($res['estatus']){
                $usuario_cambio_estatus = UsuariosModel::get('id_usuario', $id_usuario)->get();
                if(!empty($usuario_cambio_estatus)){
                    $usuario_cambio_estatus->activo = $cambio_estatus;
                    if($usuario_cambio->save()){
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
    }*/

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