<?php
namespace App\Controllers\Reclutamiento;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controllers\BaseController;
use Slim\Views\Twig;
use App\Utils\Helpers;

class VacanteController extends BaseController{
    const ID_MENU = 7;

    public function vacantesView(Request $request, Response $response, $args){
        $template_vars['titulo_modulo'] = 'Gestor de Vacantes';
         $usuario = $this->asignacionVariablesPlantilla();
        $tempalte_vars['usuario'] = $usuario['usuario'];
        return Twig::fromRequest($request)->render($response, "modulos/reclutamiento/vacantes.twig", $template_vars);
    }
}