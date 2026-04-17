<?php
namespace App\Controllers\Seguridad;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use App\Models\Seguridad\UsuariosModel;
use Slim\Views\Twig;
use App\Utils\Helpers;

class UsuarioController extends BaseController{

    public function obtenerUsuarios(Request $request, Response $response, $args) {
        try{
            $res = [
                'status' => true,
                'message' => 'Pendiente',
                'data' => []
            ];
            
        }catch(Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['status'] = 0;
            $res['message'] = $message;
            $res['data'] = [];
            $usuarios = UsuariosModel::all();
            $res['data'] = $usuarios;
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
            //Clave
            $clave = (isset($datos['clave'])) ? password_hash(trim($datos['clave']), PASSWORD_DEFAULT) : '';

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
            if(empty($clave)){
                array_push($res['mensajes_error'], 'La clave/contraseña es requerida.');
            }

            if(count($res['mensajes_error']) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = 'Faltan datos.';
            }

            if($res['estatus']){
                $respuesta_peticion = UsuariosModel::registrar_actualizar_usuario($id_usuario, $nombres, $apellidos, $telefono, $correo_electronico, $clave);
                $res['estatus'] = $respuesta_peticion->estatus;
                $res['mensaje'] = $respuesta_peticion->mensaje;
                $res['mensajes_error'] = $helpers->parsePgArray($respuesta_peticion->errores);
            }

        }catch(Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['status'] = 0;
            $res['message'] = $message;
            $res['data'] = [];
            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }

    /*  INICIALIZACIÓN DE FUNCIÓN

    public function nombre(Request $request, Response $response, $args) {
        try{
            $res = [
                'status' => 1,
                'message' => 'Pendiente',
                'data' => []
            ];
        }catch(Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['status'] = 0;
            $res['message'] = $message;
            $res['data'] = [];
            return $this-jsonResponse($response, $res, 500);
        }
        return $this-jsonResponse($response, $res);
    }
    */
    
    


    
}
?>