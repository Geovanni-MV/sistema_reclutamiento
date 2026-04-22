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
        $usuario = $_SESSION['usuario'] ?? [];
        $template_vars = $this->menuUsuarioVars($usuario);
        return Twig::fromRequest($request)->render($response, 'home.twig', $template_vars);
    }
}


?>