<?php

use Slim\Routing\RouteCollectorProxy;

//Middlewares
use App\Middlewares\Middleware;
/**
 * NOTA: No se integro e l middleware para validacion de permisos/autenticacion
 * Group de dashboard dentro del sistema
 */
$app->group('/sistemareclu', function(RouteCollectorProxy $group){

    /**
     * Página Home
     */
    $group->get('/home', App\Controllers\HomeController::class . ":renderModule")->setName('sistemareclu.view.home');
    /**
     * Página de Dashboard
     */
    $group->get('/dashboard', App\Controllers\DashboardController::class . ":renderModule")->setName('sistemareclu.view.dashboard');

    /**
     * Esquema de Reclutamiento
     */
    $group->group('/reclutamiento', function(RouteCollectorProxy $schemaGroup){
        //Modulo Vacantes
        $schemaGroup->get('/vacantes', App\Controllers\Reclutamiento\VacanteController::class . ":renderModule")->setName('sistemareclu.view.reclutamiento.vacantes');
        //Modulo Empresas
        $schemaGroup->get('/empresas', App\Controllers\Reclutamiento\EmpresaController::class . ":renderModule")->setName('sistemareclu.view.reclutamiento.empresas');
        //Modulo Sedes
        $schemaGroup->get('/sedes', App\Controllers\Reclutamiento\SedeController::class . ":renderModule")->setName('sistemareclu.view.reclutamiento.sedes');
        //Modulo Sedes
        $schemaGroup->get('/sedesvacantes', App\Controllers\Reclutamiento\VacanteSedeController::class . ":renderModule")->setName('sistemareclu.view.reclutamiento.sedevacante');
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
        $schemaGroup->get('/generos', App\Controllers\Catalogos\GeneroController::class . ":renderModule")->setName('sistemareclu.view.catalogos.generos');
        //Modulo de Escolaridades
        $schemaGroup->get('/escolaridades', App\Controllers\Catalogos\EscolaridadController::class . ":renderModule")->setName('sistemareclu.view.catalogos.escolaridades');
        //Modulo de Estados Civiles
        $schemaGroup->get('/estadosciviles', App\Controllers\Catalogos\EstadoCivilController::class . ":renderModule")->setName('sistemareclu.view.catalogos.estadosciviles');
        //Modulo de Estados Tiempo de Ultimo Trabajo
        $schemaGroup->get('/tiempoultimotrabajo', App\Controllers\Catalogos\TiempoUltimoTrabajoController::class . ":renderModule")->setName('sistemareclu.view.catalogos.tiemposultimotrabajo');
        //Modulo de Documentos
        $schemaGroup->get('/documentos', App\Controllers\Catalogos\DocumentoController::class . ":renderModule")->setName('sistemareclu.view.catalogos.documentos');
        //Modulo de Modalidades
        $schemaGroup->get('/modalidades', App\Controllers\Catalogos\ModalidadController::class . ":renderModule")->setName('sistemareclu.view.catalogos.modalidades');
        //Modulo de Tipos de Jornadas
        $schemaGroup->get('/tiposjornadas', App\Controllers\Catalogos\TipoJornadaController::class . ":renderModule")->setName('sistemareclu.view.catalogos.tiposjornadas');
        //Modulo de Tipos de Turnos
        $schemaGroup->get('/tiposturnos', App\Controllers\Catalogos\TipoTurnoController::class . ":renderModule")->setName('sistemareclu.view.catalogos.tiposturnos');
        /**
         * Modulos de Estatus
         */
        //Modulo de Condicionantes
        $schemaGroup->get('/condicionantes', App\Controllers\Catalogos\CondicionanteController::class . ":renderModule")->setName('sistemareclu.view.catalogos.condicionantes');
        //Modulo de Estatus de Citas
        $schemaGroup->get('/estatuscitas', App\Controllers\Catalogos\EstatusCitaController::class . ":renderModule")->setName('sistemareclu.view.catalogos.estatuscitas');
        //Modulo de Etapas Finales
        $schemaGroup->get('/etapasfinales', App\Controllers\Catalogos\EtapaFinalController::class . ":renderModule")->setName('sistemareclu.view.catalogos.etapasfinales');
        //Modulo de Estatus Vacantes
        $schemaGroup->get('/estatusvacantes', App\Controllers\Catalogos\EstatusVacanteController::class . ":renderModule")->setName('sistemareclu.view.catalogos.estatusvacantes');
    });
    /**
     * Esquema de Seguridad
     */
    $group->group('/seguridad', function(RouteCollectorProxy $schemaGroup){
        //Usuarios
        $schemaGroup->get('/usuarios', App\Controllers\Seguridad\UsuarioController::class . ":usuariosView")->setName('sistemareclu.view.seguridad.usuarios');
        //Menu
        $schemaGroup->get('/menu', App\Controllers\Seguridad\MenuController::class . ":renderModule")->setName('sistemareclu.view.seguridad.menu');
        //Permisos Por ROles
        $schemaGroup->get('/permisosroles', App\Controllers\Seguridad\PermisoRolController::class . ":renderModule")->setName('sistemareclu.permisosroles.seguridad.menu');
    });

});

$app->get('/postulacion/candidato', App\Controllers\Reclutamiento\VacanteController::class . ":postulacionCandidatoView")->setName('view.postulacion');

/**
 *  Modulos fuera del sistem
 */
//LOGIN
//$app->group('/login',  App\Controllers\Seguridad\AuthController::class  .  ":renderLogin")->setName('sistemareclu.view.login');
//VACANTE FORM
//$app->group('/vacante/form',  App\Controllers\Reclutamiento\VacanteController::class  .  ":renderLogin")->setName('sistemareclu.view.vacanteform');


//
$app->get('/login', App\Controllers\Seguridad\AuthController::class . ":loginView")->setName('view.login');
//$app->post('/login', AuthController::class . ":loginAuth")->setName('auth.login');
//$app->post('/logout', AuthController::class . ":logout")->setName('auth.logout');

/* Registro deshabilitado
$app->get('/registro', AuthController::class . ":registerView")->setName('view.registro');
$app->post('/registro', AuthController::class . ":registro")->setName('auth.registro');
*/
?>