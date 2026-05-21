<?php

namespace App\Controllers\Catalogos;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use App\Models\Catalogos\EstadosModel;

class EstadoController extends BaseController{
    /**
     * Genera peticion para obtener datos de la entidad
     */
    public function obtenerDatos(Request $request, Response $response, $args)
    {
        //Inicializa datos de response
        $code = 200;
        $res = [
            "estatus" => true,
            "mensaje" => "Operación pendiente",
            "data" => [],
            "meta" => [],
            "detalles" => []
        ];

        try {
            //Obtiene los parametros del endpoint
            $parametros = $request->getQueryParams();
            //Genera la configuracion para sistema de paginacion
            $pagina = isset($parametros['pagina']) ? (int) $parametros['pagina'] : 1;
            $limite = isset($parametros['limite']) ? (int) $parametros['limite'] : 10;
            $paginacion_config = $this->generarConfiguracionPaginacion($pagina, $limite);
            /** Filtros */
            $filtros = [];
            if(isset($parametros['buscador'])){
                $filtros['buscador']=$parametros['buscador'];
            }
            if(isset($parametros['activo'])){
                $filtros['activo']=$parametros['activo'];
            }
            /** datos paginados */
            $datos = EstadosModel::datosPaginados($paginacion_config, $filtros);

            $res['mensaje'] = (count($datos) > 0) ? "Datos encontrados." : "Sin datos";

            $res['data'] = $datos;
            $total = EstadosModel::count();
            $res['meta'] = $this->constructorMeta($paginacion_config['pagina'], $paginacion_config['limite'], $paginacion_config['offset'], $total);

        } catch (\Throwable $e) {
            $res['estatus'] = false;
            $res['mensaje'] = IS_PRODUC
                ? "Error interno en el servidor, contacte con el administrador."
                : $e->getMessage();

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
?>