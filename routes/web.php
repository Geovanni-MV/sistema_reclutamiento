<?php

use Slim\Routing\RouteCollectorProxy;

//Middlewares
use App\Middlewares\AuthMiddleware;
use App\Middlewares\PermisosMiddleware;

use App\Controllers\HomeController;
use App\Controllers\DashboardController;
//Controladores del esquema de reclutamiento
use App\Controllers\Reclutamiento\VacanteController;
use App\Controllers\Reclutamiento\EmpresaController;
//Controladores del esquema de catalogos
use App\Controllers\Catalogos\GeneroController;
//Controladores del esquema de seguridad/configuracion
use App\Controllers\Seguridad\AuthController;
use App\Controllers\Seguridad\UsuarioController;
use App\Controllers\Seguridad\MenuController;
/**
 * Group de dashboard dentro del sistema
 */
$app->group('/sistemareclu', function(RouteCollectorProxy $group){

    /**
     * Página Home
     */
    $group->get('/home', HomeController::class . ":renderModule")->setName('sistemareclu.view.home');
    /**
     * Página de Dashboard
     */
    $group->get('/dashboard', DashboardController::class . ":renderModule")->setName('sistemareclu.view.dashboard');

    /**
     * Esquema de Reclutamiento
     */
    $group->group('/reclutamiento', function(RouteCollectorProxy $schemaGroup){
        //Modulo Vacantes
        $schemaGroup->get('/vacantes', VacanteController::class . ":vacantesView")->setName('sistemareclu.view.vacantes');
        //Modulo Empresas
        $schemaGroup->get('/empresas', EmpresaController::class . ":empresasView")->setName('sistemareclu.view.empresas');
        //Modulo de Genero
        /*
        $schemaGroup->get('/candidatos', GeneroController::class . ":renderModule")->setName('view.genero');
        $schemaGroup->get('/vacantes', GeneroController::class . ":renderModule")->setName('view.genero');
        $schemaGroup->get('/postulaciones', GeneroController::class . ":renderModule")->setName('view.genero');
        $schemaGroup->get('/empresas', GeneroController::class . ":renderModule")->setName('view.genero');*/
    });
    /**
     * Esquema de Catalogos
     */
    $group->group('/catalogos', function(RouteCollectorProxy $schemaGroup){
        //Modulo de Géneros
        $schemaGroup->get('/generos', GeneroController::class . ":renderModule")->setName('sistemareclu.view.catalogos.generos');
        //Modulo de Escolaridades
        $schemaGroup->get('/escolaridades', App\Controllers\Catalogos\EscolaridadController::class . ":renderModule")->setName('sistemareclu.view.catalogos.escolaridades');
        //Modulo de Estados Civiles
        $schemaGroup->get('/estadosciviles', App\Controllers\Catalogos\EstadoCivilController::class . ":renderModule")->setName('sistemareclu.view.catalogos.estadosciviles');
        //Modulo de Estados Tiempo de Ultimo Trabajo
        $schemaGroup->get('/tiempoultimotrabajo', App\Controllers\Catalogos\TiempoUltimoTrabajoController::class . ":renderModule")->setName('sistemareclu.view.catalogos.tiemposultimotrabajo');
    });
    /**
     * Esquema de Seguridad
     */
    $group->group('/seguridad', function(RouteCollectorProxy $schemaGroup){
        //Usuarios
        $schemaGroup->get('/usuarios', UsuarioController::class . ":usuariosView")->setName('sistemareclu.view.seguridad.usuarios');
        //Menu
        $schemaGroup->get('/menu', MenuController::class . ":renderModule")->setName('sistemareclu.view.seguridad.menu');
    });

})->add(new AuthMiddleware());

$app->get('/postulacion/candidato', VacanteController::class . ":postulacionCandidatoView")->setName('view.postulacion');

$app->get('/login', AuthController::class . ":loginView")->setName('view.login');
$app->post('/login', AuthController::class . ":loginAuth")->setName('auth.login');
$app->post('/logout', AuthController::class . ":logout")->setName('auth.logout');

/* Registro deshabilitado
$app->get('/registro', AuthController::class . ":registerView")->setName('view.registro');
$app->post('/registro', AuthController::class . ":registro")->setName('auth.registro');
*/
?>