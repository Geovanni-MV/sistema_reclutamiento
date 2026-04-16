<?php
namespace App\Controllers;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use App\Models\UsuariosModel;
use Slim\Views\Twig;


class UsuarioController extends BaseController{

    /*  INICIALIZACIÓN DE FUNCIÓN

    public function nombre(Request $request, Response $response, $args) {
        try{
            $res = [
                'status' => 1,
                'message' => 'Pendiente',
                'data' => []
            ];
        }catch(Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['status'] = 0;
            $res['message'] = $message;
            $res['data'] = [];
            return $this-jsonResponse($response, $res, 500);
        }
        return $this-jsonResponse($response, $res);
    }*/
    
    


    
}
?>