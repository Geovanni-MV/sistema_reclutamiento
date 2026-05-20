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
       
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $template_vars['usuario'] = $_SESSION['usuario'] ?? [];
        $id_usuario = $template_vars['usuario']['id_usuario'] ?? 0;
        //$menu = $this->constructorMenu($id_usuario);
        if(!empty($template_vars['usuario'])){
            //die(json_encode($menu));
            //$template_vars['menu'] = $menu;
            //$template_vars = $this->menuUsuarioVars($usuario);
        }
        return $template_vars;
    }
    /**Genera configuracion para las paginaciones al obtener datos */
    protected function generarConfiguracionPaginacion(int $pagina = 1, int $limite = 10){
        
        $pagina = max($pagina, 1);
        $limite = min(max($limite, 1), 100);
        $offset = ($pagina - 1) * $limite;
        return [
            'pagina' => $pagina,
            'limite' => $limite,
            'offset' => $offset
        ];
    }
    /**
     * Construye la propiedad meta para el response
     */
    protected function constructorMeta(int $pagina, int $limite, int $offset, int $total){
        
         /** total de páginas */
        $paginas_totales = (int) ceil($total / $limite);
        /**Calcula la siguiente pagina */
        $pagina_siguiente = ($pagina < $paginas_totales) ? $pagina + 1 : null;
        /**Calcula la anterior pagina */
        $pagina_anterior = ($pagina > 1) ? $pagina - 1 : null;
        /**Informacion extra mostrando desde x hasta x */
        $desde = ($total > 0) ? $offset + 1 : 0;
        $hasta = min($offset + $limite, $total);

        return [
            'pagina_actual' => $pagina,
            'limite' => $limite,
            'filas_totales' => $total,
            'paginas_totales' => $paginas_totales,
            'pagina_siguiente' => $pagina_siguiente,
            'pagina_anterior' => $pagina_anterior,
            'desde' => $desde,
            'hasta' => $hasta
        ];
    }
}
?>