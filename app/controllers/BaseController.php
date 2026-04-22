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

    protected function menuUsuarioVars($usuario_array){
        if(!empty($usuario_array)){
            $template_vars['nombre_usuario'] = $usuario_array['nombres'] . " "  . $usuario_array['apellidos'];
            $template_vars['prefijo_nombre'] = $usuario_array['nombres'][0] . $usuario_array['apellidos'][0];
            //El return debe redireccionar, no renderisar
            //return Twig::fromRequest($request)->render($response, 'seguridad/login.twig', $template_vars);
        }else{
            $template_vars['nombre_usuario'] = 'Usuario sin nombre';
            $template_vars['prefijo_nombre'] = 'S/N';
        }
        return $template_vars;
    }
}
?>