<?php
use Slim\Routing\RouteCollectorProxy;
use App\Controllers\Seguridad\UsuarioController;
use App\Controllers\Catalogos\GeneroController;
/*
$app->group("/api", function($group){
    $group->get('/usuarios', function ($request, $response, array $args) {
        die('hola');
        return $response;
    });
});*/

$app->group('/api', function(RouteCollectorProxy $apiGroup){
    /**
     * Peticiones para entidad de Usuarios
    */
    $apiGroup->group('/usuarios', function(RouteCollectorProxy $entityGroup){
        $entityGroup->get('/obtenerusuarios', UsuarioController::class . ':obtenerUsuarios')->setName('usuarios.obtenerusuarios');

        $entityGroup->get('/obtenerusuario/{id_usuario}', UsuarioController::class . ':obtenerUsuario')->setName('usuarios.obtenerusuario');

        $entityGroup->post('/guardardatos', UsuarioController::class . ':guardarDatos')->setName('usuarios.guardardatos');

        $entityGroup->post('/cambiarestatus', UsuarioController::class . ':cambiarEstatus')->setName('usuarios.cambiarestatus');
    });
    /**
     * Peticiones para entidad  de Generos
    */
    $apiGroup->group('/generos', function(RouteCollectorProxy $entityGroup){
        $entityGroup->get('/obtenerdatos', GeneroController::class . ':obtenerDatos')->setName('api.genero.obtenerdatos');
    });
});


?>