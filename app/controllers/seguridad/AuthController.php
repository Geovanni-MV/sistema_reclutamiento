<?php

namespace App\Controllers\Seguridad;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use App\Models\Seguridad\UsuariosModel;

use Slim\Views\Twig;

class AuthController extends BaseController {

    public function registerView(Request $request, Response $response, $args){
        return Twig::fromRequest($request)->render($response, 'seguridad/registro.twig', []);
    }

    public function loginView(Request $request, Response $response, $args){
        return Twig::fromRequest($request)->render($response, '/modulos/seguridad/login.twig', []);
    }

    public function loginAuth(Request $request, Response $response, $args){
        $datos = $request->getParsedBody();
        $usuario = UsuariosModel::where('correo_electronico', $datos['correo_electronico'])->first();
        $template_vars = [];
        if($usuario == null){
            $template_vars = [
                "mensaje_error" => "No se encontro el usuario con el correo ingresado."
            ];
            return Twig::fromRequest($request)->render($response, '/modulos/seguridad/login.twig', $template_vars);
        }
        if(password_verify($datos['clave'], $usuario['clave_hash'])){
            session_start();
            $_SESSION['usuario'] = $usuario;
            session_destroy();
            return $response
            ->withHeader('Location', $routeParser->urlFor('login'))
            ->withStatus(302);
        }else{
            $template_vars = [
                "mensaje_error" => "Contraseña incorrecta."
            ];
            return Twig::fromRequest($request)->render($response, '/modulos/seguridad/login.twig', $template_vars);
        }
        die(json_encode($_SESSION['usuario']));
    }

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

    
}

?>