<?php

namespace App\Controllers\Catalogos;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use App\Models\Catalogos\EscolaridadesModel;

class EscolaridadController extends BaseController {
    public function renderModule(){
        die("Hola desde el genero controller");
    }
    /**
     *
    */
    public function obtenerDatos(Request $request, Response $response, $args) {
        try{
            //Variable de respuesta
            $res = [
                'status' => true,
                'message' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            //Guardado de datos
            $datos_obtenidos = EscolaridadesModel::all();
            //Reasignacion de la variable donde se enviaran los datos
            $res['data'] = $datos_obtenidos;
        }catch(\Throwable $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = 0;
            $res['mensaje'] = 'Error interno en el servidor';
            $res['mensajes_error'] = [
                'detalle' => $e->getMessage(),
                'linea'   => $e->getLine()
            ];
            return json_encode($res);
        }
        return $this->jsonResponse($response, $res, $res['code']);
    }

    public function guardarDatos(Request $request, Response $response, $args){
        $res = [
            'estatus' => true,
            'mensaje' => 'Pendiente',
            'mensajes_error' => [],
            'data' => []
        ];
        try{
            $datos = json_decode($request->getBody()->getContents(), true);
            
            $nombre_escolaridad = (isset($datos['nombre_escolaridad'])) ? $datos['nombre_escolaridad'] : "";
            $id_escolaridad = (isset($datos['id_escolaridad'])) ? $datos['id_escolaridad'] : 0;

            if(empty($nombre_escolaridad)){
                array_push($res['mensajes_error'], 'El nombre de la escolaridad es requerida.');
            }
            if(!is_numeric($id_escolaridad)){
                array_push($res['mensajes_error'], 'El id de la escolaridad debe ser numérico.');
            }
            //Si mensajes_error tiene indices generar estatus false
            if(count($res['mensajes_error']) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = 'Faltan datos.';
            }
            if($res['estatus']){
                $respuesta_peticion = EscolaridadesModel::registrarActualizarDatos($id_escolaridad, $nombre_escolaridad);
                //Se genera la respuesta de acuerdo al return de la funcion en postgresql
                $res['estatus'] = $respuesta_peticion->estatus;
                $res['mensaje'] = $respuesta_peticion->mensaje;
                $res['mensajes_error'] = $helpers->parsePgArray($respuesta_peticion->errores);
            }
        }catch(\Throwable $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = 0;
            $res['mensaje'] = 'Error interno en el servidor';
            $res['mensajes_error'] = [
                'detalle' => $e->getMessage(),
                'linea'   => $e->getLine()
            ];
            return json_encode($res);
        }
    }
}


?>