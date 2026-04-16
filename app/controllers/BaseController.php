<?php

namespace App\Controllers;
abstract class BaseController{

    protected function jsonResponse($response, array $data, $status = 200){
        $payload = json_encode($data);

        $response->getBody()->write($payload);

        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($status);
    }

    protected function validarCampos(array $datos, array $camposRequeridos){
        foreach($camposRequeridos as $campoRequerido){
            if(!isset($datos[$campoRequerido])){
                return false;
            }
        }
        return true;
    }
}
?>