<?php

namespace App\Controllers;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use App\Models\Catalogos\GenerosModel;
use Slim\Views\Twig;

class HomeController extends BaseController {
    public function home(Request $request, Response $response, $args){
        $template_vars = [
            'nombre_usuario' => 'Vacío'
        ];
        session_start();
        $usuario = $_SESSION['usuario'] ?? [];
        if(empty($usuario)){
            $template_vars['nombre_usuario'] = 'Invitado';
            //El return debe redireccionar, no renderisar
            //return Twig::fromRequest($request)->render($response, 'seguridad/login.twig', $template_vars);
        }else{
            $template_vars['nombre_usuario'] = $usuario['nombre_usuario'] ?? 'Usuario sin nombre';
        }
        session_destroy();
        return Twig::fromRequest($request)->render($response, 'home.twig', $template_vars);
    }
}


?>