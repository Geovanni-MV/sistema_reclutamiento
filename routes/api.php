<?php
use Slim\Routing\RouteCollectorProxy;
use App\Controllers\UsuarioController;
use App\Controllers\Catalogos\GeneroController;
/*
$app->group("/api", function($group){
    $group->get('/usuarios', function ($request, $response, array $args) {
        die('hola');
        return $response;
    });
});*/

$app->group('/api', function(RouteCollectorProxy $apiGroup){
    $apiGroup->group('/usuarios', function(RouteCollectorProxy $entityGroup){
        $entityGroup->get('/obtenerdatos', UsuarioController::class . ':obtenerDatos')->setName('usuarios.obtenerdatos');
        $entityGroup->get('/obtenerdato', UsuarioController::class . ':obtenerDato')->setName('usuarios.obtenerdato');
        $entityGroup->post('/guardar', UsuarioController::class . ':guardar')->setName('usuarios.guardar');
    });
    /**
     * Peticiones para entidad  de Generos
     */
    $apiGroup->group('/generos', function(RouteCollectorProxy $entityGroup){
        $entityGroup->get('/obtenerdatos', GeneroController::class . ':obtenerDatos')->setName('api.genero.obtenerdatos');
    });
});


?>