<?php

use Slim\Routing\RouteCollectorProxy;

//Middlewares
use App\Middlewares\AuthMiddleware;
use App\Middlewares\PermisosMiddleware;

use App\Controllers\HomeController;
//Controladores del esquema de reclutamiento
use App\Controllers\Reclutamiento\VacanteController;
use App\Controllers\Reclutamiento\EmpresaController;
//Controladores del esquema de catalogos
use App\Controllers\Catalogos\GeneroController;
//Controladores del esquema de seguridad/configuracion
use App\Controllers\Seguridad\AuthController;
use App\Controllers\Seguridad\UsuarioController;
/**
 * Group de dashboard dentro del sistema
 */
$app->group('/sistemareclu', function(RouteCollectorProxy $group){
    //Pagina de Home/Inicio
    $group->get('/home', HomeController::class . ":home")->setName('dashboard.home');
    //Esquema de reclutamiento
    $group->group('/reclutamiento', function(RouteCollectorProxy $schemaGroup){
        //Modulo Vacantes
        $schemaGroup->get('/vacantes', VacanteController::class . ":vacantesView")->setName('view.vacantes');
        //Modulo Empresas
        $schemaGroup->get('/empresas', EmpresaController::class . ":empresasView")->setName('view.empresas');
        //Modulo de Genero
        /*
        $schemaGroup->get('/candidatos', GeneroController::class . ":renderModule")->setName('view.genero');
        $schemaGroup->get('/vacantes', GeneroController::class . ":renderModule")->setName('view.genero');
        $schemaGroup->get('/postulaciones', GeneroController::class . ":renderModule")->setName('view.genero');
        $schemaGroup->get('/empresas', GeneroController::class . ":renderModule")->setName('view.genero');*/
    });
    //Esquema de Catalogos
    $group->group('/catalogos', function(RouteCollectorProxy $schemaGroup){
        //Modulo de Géneros
        $schemaGroup->get('/generos', GeneroController::class . ":renderModule")->setName('view.catalogos.generos');
        //Modulo de Escolaridades
        $schemaGroup->get('/escolaridades', App\Controllers\Catalogos\EscolaridadController::class . ":renderModule")->setName('view.escolaridad');
    });
    
    $group->group('/seguridad', function(RouteCollectorProxy $schemaGroup){
        $schemaGroup->get('/usuarios', UsuarioController::class . ":usuariosView")->setName('dashboard.seguridad.usuarios');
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