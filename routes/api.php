<?php
use Slim\Routing\RouteCollectorProxy;
use App\Controllers\Reclutamiento\EmpresaController;
use App\Controllers\Seguridad\UsuarioController;
use App\Controllers\Catalogos\GeneroController;
use App\Controllers\Reclutamiento\VacanteController;
use App\Controllers\Reclutamiento\TipoCampoController;
use App\Controllers\Reclutamiento\TipoCondicionalController;
use App\Controllers\Catalogos\EscolaridadController;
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

        $entityGroup->get('/obtenerusuario', UsuarioController::class . ':obtenerUsuario')->setName('usuarios.obtenerusuario');

        $entityGroup->post('/guardardatos', UsuarioController::class . ':guardarDatos')->setName('usuarios.guardardatos');

        $entityGroup->post('/cambiarestatus', UsuarioController::class . ':cambiarEstatus')->setName('usuarios.cambiarestatus');
    });
    /**
     * Peticiones para entidad de Vacantes
    */
    $apiGroup->group('/vacantes', function(RouteCollectorProxy $entityGroup){
        $entityGroup->get('/obtenervacantes', VacanteController::class . ':obtenerVacantes')->setName('vacantes.obtenervacantes');

        $entityGroup->get('/obtenervacante', VacanteController::class . ':obtenerVacante')->setName('vacantes.obtenervacante');

        $entityGroup->post('/guardardatos', VacanteController::class . ':guardarDatos')->setName('vacantes.guardardatos');

        $entityGroup->post('/cambiarestatus', VacanteController::class . ':cambiarEstatus')->setName('vacantes.cambiarestatus');

        $entityGroup->post('/registrarpreguntas', VacanteController::class . ':registrarPreguntas')->setName('vacantes.registrarpreguntas');

    });
    /**
     * Peticiones para entidad de Empresas
    */
    $apiGroup->group('/empresas', function(RouteCollectorProxy $entityGroup){

        $entityGroup->get('/obtenerempresas', EmpresaController::class . ':obtenerEmpresas')->setName('empresas.obtenerempresas');

        $entityGroup->get('/obtenerempresa', EmpresaController::class . ':obtenerEmpresa')->setName('empresas.obtenerempresa');

        $entityGroup->get('/obtenerpregperso', EmpresaController::class . ':obtenerPregPerso')->setName('empresas.obtenerpregperso');

        $entityGroup->post('/guardardatos', EmpresaController::class . ':guardarDatos')->setName('empresas.guardardatos');

        $entityGroup->post('/cambiarestatus', EmpresaController::class . ':cambiarEstatus')->setName('empresas.cambiarestatus');

        $entityGroup->post('/subirlogo', EmpresaController::class . ':subirLogo')->setName('empresas.subirlogo');

        $entityGroup->post('/registrarpreguntas', EmpresaController::class . ':registrarPreguntas')->setName('empresas.registrarpreguntas');
    });
    /**
     * Peticiones para entidad de Tipos de Campos
    */
    $apiGroup->group('/tiposcampos', function(RouteCollectorProxy $entityGroup){

        $entityGroup->get('/obtenertiposcamposactivos', TipoCampoController::class . ':obtenerTiposCamposActivos')->setName('tiposcampos.obtenertiposcamposactivos');

    });
    /**
     * Peticiones para entidad de Tipos de Condicionales
    */
    $apiGroup->group('/tiposcondicionales', function(RouteCollectorProxy $entityGroup){

        $entityGroup->get('/obtenertiposcondicionalesactivas', TipoCondicionalController::class . ':obtenerTiposCondicionalesActivos')->setName('tiposcampos.obtenertiposcondicionalesactivas');

    });
    /**
     * Peticiones para entidad de Tipos Usuarios
    */
    $apiGroup->group('/tiposusuarios', function(RouteCollectorProxy $entityGroup){
        $entityGroup->get('/obtenertiposusuarios', UsuarioController::class . ':obtenerTiposUsuarios')->setName('tiposusuarios.obtenerTiposUsuarios');

        $entityGroup->get('/obtenertipousuario', UsuarioController::class . ':obtenerTipoUsuario')->setName('usuarios.obtenerTipoUsuario');

        $entityGroup->post('/guardardatos', UsuarioController::class . ':guardarDatos')->setName('usuarios.guardardatos');

        $entityGroup->post('/cambiarestatus', UsuarioController::class . ':cambiarEstatus')->setName('usuarios.cambiarestatus');
    });
    /**
     * Peticiones para entidad  de Generos
    */
    $apiGroup->group('/generos', function(RouteCollectorProxy $entityGroup){
        $entityGroup->get('/obtenerdatos', GeneroController::class . ':obtenerDatos')->setName('api.genero.obtenerdatos');
    });
    
    /**
     * Peticiones para entidad de Escolaridades
    */
    $apiGroup->group('/escolaridad', function(RouteCollectorProxy $entityGroup){
        $entityGroup->get('/obtenerdatos', EscolaridadController::class . ':obtenerDatos')->setName('api.escolaridad.obtenerdatos');
        $entityGroup->post('/guardardatos', EscolaridadController::class . ':guardarDatos')->setName('api.escolaridad.guardardatos');
        $entityGroup->post('/cambiarestatus', EscolaridadController::class . ':cambiarEstatus')->setName('api.escolaridad.cambiarestatus');
    });
});


?>