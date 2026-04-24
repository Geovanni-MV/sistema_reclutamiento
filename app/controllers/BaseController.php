<?php

namespace App\Controllers;
use App\Models\Seguridad\MenuModel;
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
    /*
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
    }*/

    protected function constructorMenu($id_usuario){
        $menu = [
            "padres" => []
        ];
        $padres = MenuModel::consultaMenuOpcionesPadre($id_usuario);
        foreach($padres as $padre){
            if($padre->es_padre == 1 && $padre->es_collapsable){
                $padre->menu_hijos = MenuModel::consultaMenuOpcionesHijoXPadre($id_usuario, $padre->id_menu);
                $menu['padres'][] = $padre;
            }else{
                $menu['padres'][] = $padre;
            }
        }
        return $menu;
    }

    protected function asignacionVariablesPlantilla(){
        $template_vars = [
            'nombre_usuario' => 'Sin nombre',
            'prefijo' => 'S/N'
        ];
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $template_vars['usuario'] = $_SESSION['usuario'] ?? [];
        $id_usuario = $template_vars['usuario']['id_usuario'] ?? 0;
        $menu = $this->constructorMenu($id_usuario);
        if(!empty($template_vars['usuario'])){
            //die(json_encode($menu));
            $template_vars['menu'] = $menu;
            //$template_vars = $this->menuUsuarioVars($usuario);
        }
        return $template_vars;
    }

    protected function validarPermiso($id_usuario, $id_menu,){
        /*$validacion = PermisosAccionModel::validarPermiso($id_usuario, $id_menu);
        if(empty($validacion)){
            return false;
        }else{
            return true;
        }*/
            return true;
    }
}
?>