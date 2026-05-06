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

    public function guardarDatos(Request $request, Response $response, $args){
        $res = [
            'estatus' => 1,
            'mensaje' => 'Pendiente',
            'mensajes_error' => [],
            'data' => []
        ];
        try{

            $datos = json_decode($request->getBody()->getContents(), true);
            $id_vacante = (isset($datos['id_vacante'])) ? $datos['id_vacante'] : 0;
            $id_empresa = (isset($datos['id_empresa'])) ? $datos['id_empresa'] : 0;
            $nombre_vacante = (isset($datos['nombre_vacante'])) ? trim($datos['nombre_vacante']) : "";
            $descripcion = (isset($datos['descripcion'])) ? trim($datos['descripcion']) : "";
            $dias_entrevista = (isset($datos['dias_entrevista'])) ? trim($datos['dias_entrevista']) : "";
            $horario_entrevista = (isset($datos['horario_entrevista'])) ? trim($datos['horario_entrevista']) : "";
            $plazas = (isset($datos['plazas'])) ? $datos['plazas'] : 0;

            if(is_numeric($id_vacante)){
                array_push($res['mensajes_error'], "El id de la vacante debe ser numérica");
            }
            if(is_numeric($id_empresa)){
                array_push($res['mensajes_error'], "El id de la empresa debe ser numérica");
            }
            if(is_numeric($plazas)){
                array_push($res['mensajes_error'], "El total de plazas de la vacante debe ser numérica");
            }

            die(json_encode($datos));
        }catch(\Throwable $e){
            $res['estatus'] = 0;
            $res['mensaje'] = 'Error interno en el servidor';
            $res['mensajes_error'] = [
                'detalle' => $e->getMessage(),
                'linea'   => $e->getLine()
            ];
            return $this->jsonResponse($response, $res, 500);
        }
    }
}