<?php

namespace App\Controllers;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use App\Models\Catalogos\GenerosModel;
use Slim\Views\Twig;

class HomeController extends BaseController {
    public function home(Request $request, Response $response, $args)
    {
        // Asignar las variables de plantilla
        $template_vars = $this->asignacionVariablesPlantilla();
        // Definir plantilla por defecto
        $template_render = "error/accesoDenegado.twig";
/*
        // Verificar si el usuario tiene permisos
        if ($this->validarPermiso($template_vars['usuario']['id_usuario'], 1)) {
            $template_render = "home.twig";
        }
*/
        // Renderizar la plantilla
        return Twig::fromRequest($request)->render($response, "/tailwind_test/test.twig", $template_vars);
    }
}


?>