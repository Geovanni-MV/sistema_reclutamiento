<?php

namespace App\Controllers\Seguridad;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Routing\RouteContext;
use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use App\Models\Seguridad\UsuariosModel;

use Slim\Views\Twig;

class AuthController extends BaseController {
    //Funcion que manda a la vista de login
    public function loginView(Request $request, Response $response, $args){
        return Twig::fromRequest($request)->render($response, '/modulos/seguridad/login.twig', []);
    }
    /**
     * Funcion de login
     */
    public function loginAuth(Request $request, Response $response, $args){
        //Obtencion de datos del formulario y se declara el estatus
        $routeParser = RouteContext::fromRequest($request)->getRouteParser();
        $datos = $request->getParsedBody();
        $estatus = true;
        //Validacion de existencia de los datos, si no se encuentran se pasa un string vacío
        $correo_electronico = (isset($datos['correo_electronico'])) ? $datos['correo_electronico'] : '';
        $clave = (isset($datos['clave'])) ? $datos['clave'] : '';
        if($correo_electronico == '' && $clave == ''){
            //Si son vacios se manda mensaje de error y el estatus se declara falso para no continuar con el  proceso
            $template_vars = [
                "mensaje_error" => "El correo electrónico y la contraseña son obligatorios."
            ];
            $estatus = false;
        }

        if($estatus){
            //Intento de busqueda del usuario apartir del correo
            $usuario = UsuariosModel::where('correo_electronico', $correo_electronico)
                ->where('activo', 1)
                ->first();
            $template_vars = [];
            //Se retorna nullo manda mensaje de error y cambia el estatus a falso para no seguir el proceso
            if($usuario == null){
                $template_vars = [
                    "mensaje_error" => "No se encontro el usuario con el correo ingresado.",
                    "correo_form" => $correo_electronico,
                    "clave_form" =>$clave
                ];
                $estatus = false;
            }

            if($estatus){
                //Se valida la  clave obtenida por la busqueda con la clave obenida del formulario
                if(password_verify($clave, $usuario['clave_hash'])){
                    session_start();
                    $usuario_auth = UsuariosModel::usuarioPorCorreo($correo_electronico);
                    $usuario_auth->prefijo_nombre = strtoupper($usuario['nombres'][0] . $usuario['apellidos'][0]);
                    $_SESSION['usuario'] = $usuario_auth; 
                }else{
                    //Si la clave no coincide se manda mensaje de error y cambia el estatus
                    $template_vars = [
                        "mensaje_error" => "Contraseña incorrecta.",
                        "correo_form" => $correo_electronico,
                        "clave_form" => $clave
                    ];
                    $estatus = false;
                }
            }
        }
        //Si el estatus se mantuvo en true: el  login fue exitoso y redirige al home
        if($estatus){
            return $response
                ->withHeader('Location', $routeParser->urlFor('dashboard.home'))
                ->withStatus(302);
        }
        //Si el estatus cambio al falso: el login no tuvo exito y redirige al login mandando mensajes de error
        return Twig::fromRequest($request)->render($response, '/modulos/seguridad/login.twig', $template_vars);
    }
    //Funcion para logount, elimina el inicio de sesión
    public function logout(Request $request, Response $response, $args){
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
        $routeParser = RouteContext::fromRequest($request)->getRouteParser();

        return $response
            ->withHeader('Location', $routeParser->urlFor('view.login'))
            ->withStatus(302);
    }
    /*FUNCIÓN DESHABILITADA
    public function registro(Request $request, Response $response, $args){
        $datos = $request->getParsedBody();
        $template_vars = [
            'errors' => []
        ];
        $datos_format = [];
        $datos_format['nombres'] = (isset($datos['nombres'])) ? trim($datos['nombres']) : '';
        $datos_format['apellidos'] = (isset($datos['apellidos'])) ? trim($datos['apellidos']) : '';
        $datos_format['telefono'] = (isset($datos['telefono'])) ? trim($datos['telefono']) : '';
        $datos_format['telefono'] = (isset($datos['telefono'])) ? trim($datos['telefono']) : '';
        $datos_format['correo_electronico'] = (isset($datos['correo_electronico'])) ? trim($datos['correo_electronico']) : '';
        $datos_format['clave'] = (isset($datos['clave'])) ? password_hash(trim($datos['clave']), PASSWORD_DEFAULT) : '';

        if(empty($datos_format['nombres'])){
            $template_vars['errors']['error_nombres'] = 'El nombre es requerido.';
        }
        if(empty($datos_format['apellidos'])){
            $template_vars['errors']['error_apellidos'] = 'Los apellidos son requeridos.';
        }
        if(empty($datos_format['telefono'])){
            $template_vars['errors']['error_telefono'] = 'El telefono es requerido.';
        }
        if(empty($datos_format['correo_electronico'])){
            $template_vars['errors']['error_correo'] = 'El correo electronico es requerido.';
        }
        if(empty($datos_format['clave'])){
            $template_vars['errors']['error_clave'] = 'La contraseña es requerida.';
        }

        if(!empty($template_vars['errors'])){
            $template_vars['datos_form'] = $datos;
            return Twig::fromRequest($request)->render($response, 'seguridad/registro.twig', $template_vars);
        }else{
            $template_vars['mensaje_exito'] = 'Usuario registrado con exito. Vuelva al inicio de sesion para acceder.';
        }

        $respuesta_registro = UsuariosModel::registrar_actualizar_usuario(
            0,
            $datos_format['nombres'],
            $datos_format['apellidos'],
            $datos_format['telefono'],
            $datos_format['correo_electronico'],
            $datos_format['clave']
        );
        if($respuesta_registro['estatus']){
            $template_vars['mensaje_exito'] = $respuesta_registro['mensaje'];
            
        }else{
            $template_vars['mensaje_error'] = $respuesta_registro['mensaje'];
        }
        return Twig::fromRequest($request)->render($response, 'seguridad/registro.twig', $template_vars);

        //die(json_encode($template_vars));
    }
    public function registerView(Request $request, Response $response, $args){
        return Twig::fromRequest($request)->render($response, 'seguridad/registro.twig', []);
    }
    */
    
}

?>