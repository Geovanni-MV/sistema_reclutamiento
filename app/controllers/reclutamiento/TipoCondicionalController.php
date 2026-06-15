<?php
namespace App\Controllers\Reclutamiento;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controllers\BaseController;
use Slim\Views\Twig;
use App\Utils\Helpers;
use App\Models\Reclutamiento\TiposCondicionalesModel;

class TipoCondicionalController extends BaseController {

    public function obtenerTiposCondicionalesActivos(Request $request, Response $response, $args) {
        try{
            $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            
            $tipos_campos = TiposCondicionalesModel::orderBy('id_tipo_condicional', 'ASC')
                ->where('activo', 1)
                ->get();
            
            $res['data'] = $tipos_campos;
            $res['mensaje'] = (count($tipos_campos) > 0) ? 'Datos encontrados.' : 'Sin datos encontrados.';
            
        }catch(\Exception $e){
            $mensaje = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = 0;
            $res['mensaje'] = $mensaje;
            $res['data'] = [];
            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }

    public function obtenerDatos(Request $request, Response $response, $args){
        $code = 200;
        $res = [
            "estatus" => true,
            "mensaje" => "Operación pendiente",
            "data" => [],
            "detalles" => []
        ];
        try{
            $parametros = $request->getQueryParams();
            $filtros = [];
            if(isset($parametros['activo'])){
                $filtros['activo']=$parametros['activo'];
            }
            $res['data'] = TiposCondicionalesModel::obtenerDatos($filtros);
            $res['mensaje'] = (count($res['data']) > 0) ? "Datos encontrados." : "Sin datos";
        }catch(\Throwable $e){
            $res['estatus'] = false;
            $res['mensaje'] = "Error interno en el servidor, contacte con el admnistrador.";

            $code = 500;

            $res['detalles'] = IS_PRODUC
                ? new \stdClass()
                : [
                    "error" => [
                        "mensaje_error" => $e->getMessage(),
                        "archivo" => $e->getFile(),
                        "linea" => $e->getLine()
                    ]
                ];
        }
        return $this->jsonResponse($response, $res, $code);
    }
}