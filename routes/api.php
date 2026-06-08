<?php
use Slim\Routing\RouteCollectorProxy;
/**
 * ORDEN DE LOS ESQUEMAS Reclutamiento - Reportes - Catálogos - 
 * Controladores del Esquema de Reclutamiento
 */
use App\Controllers\Reclutamiento\EmpresaController;
use App\Controllers\Reclutamiento\VacanteController;
use App\Controllers\Reclutamiento\TipoCampoController;
use App\Controllers\Reclutamiento\TipoCondicionalController;
use App\Controllers\Reclutamiento\SedeController;
use App\Controllers\Reclutamiento\VacanteSedeController;
/**
 * Controladores del Esquema de Catalogos
 */
use App\Controllers\Catalogos\EstadoController;
use App\Controllers\Catalogos\EscolaridadController;
use App\Controllers\Catalogos\GeneroController;
use App\Controllers\Catalogos\EstadoCivilController;
use App\Controllers\Catalogos\TiempoUltimoTrabajoController;
use App\Controllers\Catalogos\DocumentoController;
use App\Controllers\Catalogos\CondicionanteController;
use App\Controllers\Catalogos\EstatusCitaController;
use App\Controllers\Catalogos\EtapaFinalController;
use App\Controllers\Catalogos\ModalidadController;
use App\Controllers\Catalogos\TipoJornadaController;
use App\Controllers\Catalogos\TipoTurnoController;
use App\Controllers\Catalogos\EstatusVacanteController;
/**
 * Controladores del Esquema de Seguridad
 */
use App\Controllers\Seguridad\MenuController;
use App\Controllers\Seguridad\UsuarioController;
use App\Controllers\Seguridad\PermisoController;
use App\Controllers\Seguridad\TipoUsuarioController;
use App\Controllers\Seguridad\RolController;
use App\Controllers\Seguridad\PermisoRolController;

$app->group('/api', function(RouteCollectorProxy $apiGroup){
    /**
     * Esquema de Reclutamiento
     */
    $apiGroup->group('/reclutamiento', function(RouteCollectorProxy $schemaGroup){
        /**
         * EMPRESAS
         */
        $schemaGroup->group('/empresas', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', EmpresaController::class . ':obtenerDatos')->setName('api.reclutamiento.empresas.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', EmpresaController::class . ':guardarDatos')->setName('api.reclutamiento.empresas.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', EmpresaController::class . ':cambiarEstatus')->setName('api.reclutamiento.empresas.cambiarestatus');
        });
        /**
         * SEDES
         */
        $schemaGroup->group('/sedes', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', SedeController::class . ':obtenerDatos')->setName('api.reclutamiento.sedes.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', SedeController::class . ':guardarDatos')->setName('api.reclutamiento.sedes.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', SedeController::class . ':cambiarEstatus')->setName('api.reclutamiento.sedes.cambiarestatus');
        });
        /**
         * VACANTES
         */
        $schemaGroup->group('/vacantes', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', VacanteController::class . ':obtenerDatos')->setName('api.reclutamiento.vacantes.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', VacanteController::class . ':guardarDatos')->setName('api.reclutamiento.vacantes.guardardatos');
            //CAMBIA LOS EL ESTATUS DE VACANTE
            $entityGroup->post('/cambiarestatusvacante', VacanteController::class . ':cambiarEstatusVacante')->setName('api.reclutamiento.vacantes.cambiarestatusvacante');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', VacanteController::class . ':cambiarEstatus')->setName('api.reclutamiento.vacantes.cambiarestatus');
        });
        /**
         * VINCULACIÓN DE VACANTES CON SEDES
         */
        $schemaGroup->group('/sedesvacantes', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', VacanteSedeController::class . ':obtenerDatos')->setName('api.reclutamiento.sedesvacantes.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', VacanteSedeController::class . ':guardarDatos')->setName('api.reclutamiento.sedesvacantes.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', VacanteSedeController::class . ':cambiarEstatus')->setName('api.reclutamiento.sedesvacantes.cambiarestatus');
        });
    });
    
    /**
     * Esquema de Reportes
     */
    $apiGroup->group('/reportes', function(RouteCollectorProxy $schemaGroup){

    });
    /**
     * Esquema de Catálogos
     */
    $apiGroup->group('/catalogos', function(RouteCollectorProxy $schemaGroup){
        /**
         * ESTADOS
         */
        $schemaGroup->group('/estados', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', EstadoController::class . ':obtenerDatos')->setName('api.catalogos.estados.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', EstadoController::class . ':guardarDatos')->setName('api.catalogos.estados.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', EstadoController::class . ':cambiarEstatus')->setName('api.catalogos.estados.cambiarestatus');
        });
        /**
         * LOCALIDADES
         */

        /**
         * GÉNEROS
         */
        $schemaGroup->group('/generos', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', GeneroController::class . ':obtenerDatos')->setName('api.catalogos.generos.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', GeneroController::class . ':guardarDatos')->setName('api.catalogos.generos.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', GeneroController::class . ':cambiarEstatus')->setName('api.catalogos.generos.cambiarestatus');
        });
        /**
         * ESTADOS CIVILES
         */
        $schemaGroup->group('/estadosciviles', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', EstadoCivilController::class . ':obtenerDatos')->setName('api.catalogos.estadosciviles.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', EstadoCivilController::class . ':guardarDatos')->setName('api.catalogos.estadosciviles.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', EstadoCivilController::class . ':cambiarEstatus')->setName('api.catalogos.estadosciviles.cambiarestatus');
        });
        /**
         * ESCOLARIDADES
        */
        $schemaGroup->group('/escolaridades', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', EscolaridadController::class . ':obtenerDatos')->setName('api.catalogos.escolaridades.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', EscolaridadController::class . ':guardarDatos')->setName('api.catalogos.escolaridades.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', EscolaridadController::class . ':cambiarEstatus')->setName('api.catalogos.escolaridades.cambiarestatus');
        });
        /**
         * TIEMPO DE ÚLTIMO TRABAJO
         */
        $schemaGroup->group('/tiemposultimotrabajo', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', TiempoUltimoTrabajoController::class . ':obtenerDatos')->setName('api.catalogos.tiemposultimotrabajo.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', TiempoUltimoTrabajoController::class . ':guardarDatos')->setName('api.catalogos.tiemposultimotrabajo.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', TiempoUltimoTrabajoController::class . ':cambiarEstatus')->setName('api.catalogos.tiemposultimotrabajo.cambiarestatus');
        });
        /**
         * DOCUMENTOS
         */
        $schemaGroup->group('/documentos', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', DocumentoController::class . ':obtenerDatos')->setName('api.catalogos.documentos.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', DocumentoController::class . ':guardarDatos')->setName('api.catalogos.documentos.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', DocumentoController::class . ':cambiarEstatus')->setName('api.catalogos.documentos.cambiarestatus');
        });
        /**
         * CONDICONANTES
         */
        $schemaGroup->group('/condicionantes', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', CondicionanteController::class . ':obtenerDatos')->setName('api.catalogos.condicionantes.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', CondicionanteController::class . ':guardarDatos')->setName('api.catalogos.condicionantes.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', CondicionanteController::class . ':cambiarEstatus')->setName('api.catalogos.condicionantes.cambiarestatus');
        });
        /**
         * ESTATUS DE CITAS
         */
        $schemaGroup->group('/estatuscitas', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', EstatusCitaController::class . ':obtenerDatos')->setName('api.catalogos.estatuscitas.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', EstatusCitaController::class . ':guardarDatos')->setName('api.catalogos.estatuscitas.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', EstatusCitaController::class . ':cambiarEstatus')->setName('api.catalogos.estatuscitas.cambiarestatus');
        });
        /**
         * ETAPA FINAL
         */
        $schemaGroup->group('/etapasfinales', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', EtapaFinalController::class . ':obtenerDatos')->setName('api.catalogos.etapasfinales.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', EtapaFinalController::class . ':guardarDatos')->setName('api.catalogos.etapasfinales.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', EtapaFinalController::class . ':cambiarEstatus')->setName('api.catalogos.etapasfinales.cambiarestatus');
        });
        /**
         * MODALIDADES
         */
        $schemaGroup->group('/modalidades', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', ModalidadController::class . ':obtenerDatos')->setName('api.catalogos.modalidades.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', ModalidadController::class . ':guardarDatos')->setName('api.catalogos.modalidades.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', ModalidadController::class . ':cambiarEstatus')->setName('api.catalogos.modalidades.cambiarestatus');
        });
        /**
         * TIPOS DE JORNADAS
         */
        $schemaGroup->group('/tiposjornada', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', TipoJornadaController::class . ':obtenerDatos')->setName('api.catalogos.tiposjornadas.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', TipoJornadaController::class . ':guardarDatos')->setName('api.catalogos.tiposjornadas.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', TipoJornadaController::class . ':cambiarEstatus')->setName('api.catalogos.tiposjornadas.cambiarestatus');
        });
        /**
         * TIPOS DE TURNO
         */
        $schemaGroup->group('/tiposturno', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', TipoTurnoController::class . ':obtenerDatos')->setName('api.catalogos.tiposturnos.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', TipoTurnoController::class . ':guardarDatos')->setName('api.catalogos.tiposturnos.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', TipoTurnoController::class . ':cambiarEstatus')->setName('api.catalogos.tiposturnos.cambiarestatus');
        });
        /**
         * DE ESTATUS DE VACANTE
         */
        $schemaGroup->group('/estatusvacantes', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', EstatusVacanteController::class . ':obtenerDatos')->setName('api.catalogos.estatusvacantes.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', EstatusVacanteController::class . ':guardarDatos')->setName('api.catalogos.estatusvacantes.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', EstatusVacanteController::class . ':cambiarEstatus')->setName('api.catalogos.estatusvacantes.cambiarestatus');
        });
    });
    /**
     * Esquema de Seguridad
     */
    $apiGroup->group('/seguridad', function(RouteCollectorProxy $schemaGroup){
        /**
         * USUARIOS
         */
        $schemaGroup->group('/usuarios', function(RouteCollectorProxy $entityGroup){
            $entityGroup->get('/obtenerdatos', UsuarioController::class . ':obtenerDatos')->setName('api.seguridad.usuarios.obtenerdatos');
            $entityGroup->post('/guardardatos', UsuarioController::class . ':guardarDatos')->setName('api.seguridad.usuarios.guardardatos');
            $entityGroup->post('/cambiarestatus', UsuarioController::class . ':cambiarEstatus')->setName('api.seguridad.usuarios.cambiarestatus');
            $entityGroup->post('/reestablecerclave', UsuarioController::class . ':reestablecerClave')->setName('api.seguridad.usuarios.reestablecerclave');
        });
        /**
         * TIPOS DE PERMISOS
         */
        $schemaGroup->group('/permisos', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', PermisoController::class . ':obtenerDatos')->setName('api.seguridad.tipospermisos.obtenerdatos');
            //GUARDAR DATOS - REGISTRO/ACTUALIZAR REGISTROS BÁSICOS
            $entityGroup->post('/guardardatos', PermisoController::class . ':guardarDatos')->setName('api.seguridad.tipospermisos.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', PermisoController::class . ':cambiarEstatus')->setName('api.seguridad.tipospermisos.cambiarestatus');
        });
        /**
         * TIPOS USUARIOS
         */
        $schemaGroup->group('/tiposusuarios', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', TipoUsuarioController::class . ':obtenerDatos')->setName('api.seguridad.tiposusuarios.obtenerdatos');
            //GUARDAR DATOS - REGISTRO/ACTUALIZAR REGISTROS BÁSICOS
            $entityGroup->post('/guardardatos', TipoUsuarioController::class . ':guardarDatos')->setName('api.seguridad.tiposusuarios.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', TipoUsuarioController::class . ':cambiarEstatus')->setName('api.seguridad.tiposusuarios.cambiarestatus');
        });
        /**
         * ROLES PARA USUARIOS
         */
        $schemaGroup->group('/roles', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', RolController::class . ':obtenerDatos')->setName('api.seguridad.roles.obtenerdatos');
            //GUARDAR DATOS - REGISTRO/ACTUALIZAR REGISTROS BÁSICOS
            $entityGroup->post('/guardardatos', RolController::class . ':guardarDatos')->setName('api.seguridad.roles.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', RolController::class . ':cambiarEstatus')->setName('api.seguridad.roles.cambiarestatus');
        });
        /**
         * PERMISOS POR ROLES
         */
        $schemaGroup->group('/permisosroles', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', PermisoRolController::class . ':obtenerDatos')->setName('api.seguridad.permisosroles.obtenerdatos');
            //GUARDAR DATOS - REGISTRO/ACTUALIZAR REGISTROS BÁSICOS
            $entityGroup->post('/guardardatos', PermisoRolController::class . ':guardarDatos')->setName('api.seguridad.permisosroles.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', PermisoRolController::class . ':cambiarEstatus')->setName('api.seguridad.permisosroles.cambiarestatus');
        });
        /**
         * MENU
         */
        $schemaGroup->group('/menu', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', MenuController::class . ':obtenerDatos')->setName('api.seguridad.menu.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALZIAR REGISTROS BASICOS
            $entityGroup->post('/guardardatos', MenuController::class . ':guardarDatos')->setName('api.seguridad.menu.guardardatos');
            //CAMBIAR ESTATUS - ACTUALIZAR EL ESTATUS
            $entityGroup->post('/cambiarestatus', MenuController::class . ':cambiarEstatus')->setName('api.seguridad.menu.cambiarestatus');
        });
    });
});


?>