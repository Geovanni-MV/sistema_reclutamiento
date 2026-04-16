<?php

namespace App\Controllers\Catalogos;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use App\Models\Catalogos\GenerosModel;
class GeneroController extends BaseController {
    public function renderModule(){
        die("Hola desde el genero controller");
    }
    /**
     * 
     */
    public function obtenerDatos(Request $request, Response $response, $args) {
        try{
            $res = [
                'status' => true,
                'code' => 200,
                'message' => 'Pendiente',
                'data' => []
            ];
            $generos = GenerosModel::all();
            $res['data'] = $generos;
        }catch(Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['status'] = 0;
            $res['message'] = $message;
            $res['data'] = [];
            return json_encode($res);
        }
        return $this->jsonResponse($response, $res, $res['code']);
    }
}


?>