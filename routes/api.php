<?php
use Slim\Routing\RouteCollectorProxy;
use App\Middlewares\Middleware;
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
use App\Controllers\Reclutamiento\PreguntaPersonalizadaController;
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
use App\Controllers\Seguridad\AuthController;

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
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', EmpresaController::class . ':cambiarActivo')->setName('api.reclutamiento.empresas.cambiaractivo');
            //REGISTRO/ACTUALIZACION DE PREGUNTAS PERSONALIZADAS
            $entityGroup->post('/registrarpreguntas', EmpresaController::class . ':registrarPreguntas')->setName('api.reclutamiento.empresas.registrarpreguntas');
            //OBTENER
            $entityGroup->get('/obtenerpreguntaspersonalizadas', EmpresaController::class . ':obtenerPreguntasPersonalizadas')->setName('api.reclutamiento.empresas.obtenerpreguntaspersonalizadas');
        });
        /**
         * SEDES
         */
        $schemaGroup->group('/sedes', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', SedeController::class . ':obtenerDatos')->setName('api.reclutamiento.sedes.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', SedeController::class . ':guardarDatos')->setName('api.reclutamiento.sedes.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', SedeController::class . ':cambiarActivo')->setName('api.reclutamiento.sedes.cambiaractivo');
        });
        /**
         * VACANTES
         */
        $schemaGroup->group('/vacantes', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', VacanteController::class . ':obtenerDatos')->setName('api.reclutamiento.vacantes.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', VacanteController::class . ':guardarDatos')->setName('api.reclutamiento.vacantes.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', VacanteController::class . ':cambiarActivo')->setName('api.reclutamiento.vacantes.cambiaractivo');
            //CAMBIA LOS EL ESTATUS DE VACANTE
            $entityGroup->post('/cambiarestatusvacante', VacanteController::class . ':cambiarEstatusVacante')->setName('api.reclutamiento.vacantes.cambiarestatusvacante');

        });
        /**
         * VINCULACIÓN DE VACANTES CON SEDES
         */
        $schemaGroup->group('/sedesvacantes', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', VacanteSedeController::class . ':obtenerDatos')->setName('api.reclutamiento.sedesvacantes.obtenerdatos');
            //VACANTES NO ASOCIADAS CON SEDE
            $entityGroup->get('/vacantesdisponiblesporsede', VacanteSedeController::class . ':vacantesDisponiblesPorSede')->setName('api.reclutamiento.sedesvacantes.vacantesdisponiblesporsede');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', VacanteSedeController::class . ':guardarDatos')->setName('api.reclutamiento.sedesvacantes.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', VacanteSedeController::class . ':cambiarActivo')->setName('api.reclutamiento.sedesvacantes.cambiaractivo');
            //CAMBIAR EL ESTATUS DE LA VINCULACIÓN DE VACANTE SEDE
            $entityGroup->post('/cambiarestatusvacantesede', VacanteSedeController::class . ':cambiarEstatusVacanteSede')->setName('api.reclutamiento.sedesvacantes.cambiarEstatusVacanteSede');
        });
        /**
         * TIPOS DE CAMPOS
         */
        $schemaGroup->group('/tiposcampos', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', TipoCampoController::class . ':obtenerDatos')->setName('api.reclutamiento.tiposcampos.obtenerdatos');
        });
        /**
         * TIPOS DE CONDICIONALES
         * SIN USO
         */
        $schemaGroup->group('/tiposcondicionales', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', TipoCondicionalController::class . ':obtenerDatos')->setName('api.reclutamiento.tiposcondicionales.obtenerdatos');
        });
        $schemaGroup->group('/preguntaspersonalizadas', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', PreguntaPersonalizadaController::class . ':obtenerDatos')->setName('api.reclutamiento.preguntaspersonalizadas.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', PreguntaPersonalizadaController::class . ':guardarDatos')->setName('api.reclutamiento.preguntaspersonalizadas.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', PreguntaPersonalizadaController::class . ':cambiarActivo')->setName('api.reclutamiento.preguntaspersonalizadas.cambiaractivo');
            //CAMBIAR CAMPO ACTIVO - TABLA OPCIONES RESPUESTA PREGUNTAS - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivoopcionrespuesta', PreguntaPersonalizadaController::class . ':cambiarActivoOpcionRespuesta')->setName('api.reclutamiento.preguntaspersonalizadas.cambiaractivoopcionrespuesta');
        });
    })->add(Middleware::api([SUPERADMIN, ADMIN, RRHH_INTERNO]));
    
    /**
     * Esquema de Reportes
     */
    $apiGroup->group('/reportes', function(RouteCollectorProxy $schemaGroup){

    })->add(Middleware::api([SUPERADMIN, ADMIN, RRHH_INTERNO, RRHH_EXTERNO]));;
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
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', EstadoController::class . ':cambiarActivo')->setName('api.catalogos.estados.cambiaractivo');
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
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', GeneroController::class . ':cambiarActivo')->setName('api.catalogos.generos.cambiaractivo');
        });
        /**
         * ESTADOS CIVILES
         */
        $schemaGroup->group('/estadosciviles', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', EstadoCivilController::class . ':obtenerDatos')->setName('api.catalogos.estadosciviles.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', EstadoCivilController::class . ':guardarDatos')->setName('api.catalogos.estadosciviles.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', EstadoCivilController::class . ':cambiarActivo')->setName('api.catalogos.estadosciviles.cambiaractivo');
        });
        /**
         * ESCOLARIDADES
        */
        $schemaGroup->group('/escolaridades', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', EscolaridadController::class . ':obtenerDatos')->setName('api.catalogos.escolaridades.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', EscolaridadController::class . ':guardarDatos')->setName('api.catalogos.escolaridades.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', EscolaridadController::class . ':cambiarActivo')->setName('api.catalogos.escolaridades.cambiaractivo');
        });
        /**
         * TIEMPO DE ÚLTIMO TRABAJO
         */
        $schemaGroup->group('/tiemposultimotrabajo', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', TiempoUltimoTrabajoController::class . ':obtenerDatos')->setName('api.catalogos.tiemposultimotrabajo.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', TiempoUltimoTrabajoController::class . ':guardarDatos')->setName('api.catalogos.tiemposultimotrabajo.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', TiempoUltimoTrabajoController::class . ':cambiarActivo')->setName('api.catalogos.tiemposultimotrabajo.cambiaractivo');
        });
        /**
         * DOCUMENTOS
         */
        $schemaGroup->group('/documentos', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', DocumentoController::class . ':obtenerDatos')->setName('api.catalogos.documentos.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', DocumentoController::class . ':guardarDatos')->setName('api.catalogos.documentos.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', DocumentoController::class . ':cambiarActivo')->setName('api.catalogos.documentos.cambiaractivo');
        });
        /**
         * CONDICONANTES
         */
        $schemaGroup->group('/condicionantes', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', CondicionanteController::class . ':obtenerDatos')->setName('api.catalogos.condicionantes.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', CondicionanteController::class . ':guardarDatos')->setName('api.catalogos.condicionantes.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', CondicionanteController::class . ':cambiarActivo')->setName('api.catalogos.condicionantes.cambiaractivo');
        });
        /**
         * ESTATUS DE CITAS
         */
        $schemaGroup->group('/estatuscitas', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', EstatusCitaController::class . ':obtenerDatos')->setName('api.catalogos.estatuscitas.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', EstatusCitaController::class . ':guardarDatos')->setName('api.catalogos.estatuscitas.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', EstatusCitaController::class . ':cambiarActivo')->setName('api.catalogos.estatuscitas.cambiaractivo');
        });
        /**
         * ETAPA FINAL
         */
        $schemaGroup->group('/etapasfinales', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', EtapaFinalController::class . ':obtenerDatos')->setName('api.catalogos.etapasfinales.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', EtapaFinalController::class . ':guardarDatos')->setName('api.catalogos.etapasfinales.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', EtapaFinalController::class . ':cambiarActivo')->setName('api.catalogos.etapasfinales.cambiaractivo');
        });
        /**
         * MODALIDADES
         */
        $schemaGroup->group('/modalidades', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', ModalidadController::class . ':obtenerDatos')->setName('api.catalogos.modalidades.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', ModalidadController::class . ':guardarDatos')->setName('api.catalogos.modalidades.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', ModalidadController::class . ':cambiarActivo')->setName('api.catalogos.modalidades.cambiaractivo');
        });
        /**
         * TIPOS DE JORNADAS
         */
        $schemaGroup->group('/tiposjornada', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', TipoJornadaController::class . ':obtenerDatos')->setName('api.catalogos.tiposjornadas.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', TipoJornadaController::class . ':guardarDatos')->setName('api.catalogos.tiposjornadas.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', TipoJornadaController::class . ':cambiarActivo')->setName('api.catalogos.tiposjornadas.cambiaractivo');
        });
        /**
         * TIPOS DE TURNO
         */
        $schemaGroup->group('/tiposturno', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', TipoTurnoController::class . ':obtenerDatos')->setName('api.catalogos.tiposturnos.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', TipoTurnoController::class . ':guardarDatos')->setName('api.catalogos.tiposturnos.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', TipoTurnoController::class . ':cambiarActivo')->setName('api.catalogos.tiposturnos.cambiaractivo');
        });
        /**
         * DE ESTATUS DE VACANTE
         */
        $schemaGroup->group('/estatusvacantes', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', EstatusVacanteController::class . ':obtenerDatos')->setName('api.catalogos.estatusvacantes.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALIZAR REGISTRO BÁSICOS
            $entityGroup->post('/guardardatos', EstatusVacanteController::class . ':guardarDatos')->setName('api.catalogos.estatusvacantes.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', EstatusVacanteController::class . ':cambiarActivo')->setName('api.catalogos.estatusvacantes.cambiaractivo');
        });
    })->add(Middleware::api([SUPERADMIN, ADMIN]));;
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
            $entityGroup->post('/cambiaractivo', UsuarioController::class . ':cambiarActivo')->setName('api.seguridad.usuarios.cambiaractivo');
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
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', PermisoController::class . ':cambiarActivo')->setName('api.seguridad.tipospermisos.cambiaractivo');
        });
        /**
         * TIPOS USUARIOS
         */
        $schemaGroup->group('/tiposusuarios', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', TipoUsuarioController::class . ':obtenerDatos')->setName('api.seguridad.tiposusuarios.obtenerdatos');
            //GUARDAR DATOS - REGISTRO/ACTUALIZAR REGISTROS BÁSICOS
            $entityGroup->post('/guardardatos', TipoUsuarioController::class . ':guardarDatos')->setName('api.seguridad.tiposusuarios.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', TipoUsuarioController::class . ':cambiarActivo')->setName('api.seguridad.tiposusuarios.cambiaractivo');
        });
        /**
         * ROLES PARA USUARIOS
         */
        $schemaGroup->group('/roles', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', RolController::class . ':obtenerDatos')->setName('api.seguridad.roles.obtenerdatos');
            //GUARDAR DATOS - REGISTRO/ACTUALIZAR REGISTROS BÁSICOS
            $entityGroup->post('/guardardatos', RolController::class . ':guardarDatos')->setName('api.seguridad.roles.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', RolController::class . ':cambiarActivo')->setName('api.seguridad.roles.cambiaractivo');
        });
        /**
         * PERMISOS POR ROLES
         */
        $schemaGroup->group('/permisosroles', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', PermisoRolController::class . ':obtenerDatos')->setName('api.seguridad.permisosroles.obtenerdatos');
            //GUARDAR DATOS - REGISTRO/ACTUALIZAR REGISTROS BÁSICOS
            $entityGroup->post('/guardardatos', PermisoRolController::class . ':guardarDatos')->setName('api.seguridad.permisosroles.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', PermisoRolController::class . ':cambiarActivo')->setName('api.seguridad.permisosroles.cambiaractivo');
        });
        /**
         * MENU
         */
        $schemaGroup->group('/menu', function(RouteCollectorProxy $entityGroup){
            //OBTENER DATOS
            $entityGroup->get('/obtenerdatos', MenuController::class . ':obtenerDatos')->setName('api.seguridad.menu.obtenerdatos');
            //GUARDAR DATOS - NUEVO REGISTRO/ACTUALZIAR REGISTROS BASICOS
            $entityGroup->post('/guardardatos', MenuController::class . ':guardarDatos')->setName('api.seguridad.menu.guardardatos');
            //CAMBIAR CAMPO ACTIVO - ACTUALIZAR ACTIVO EN BD
            $entityGroup->post('/cambiaractivo', MenuController::class . ':cambiarActivo')->setName('api.seguridad.menu.cambiaractivo');
        });
    })->add(Middleware::api([SUPERADMIN]));;
    /**
     * Esquema para login
     */
    $apiGroup->group('/auth', function(RouteCollectorProxy $schemaGroup){

        $schemaGroup->post('/login', AuthController::class . ':loginAuth')->setName('api.auth.login');
        $schemaGroup->post('/logout', AuthController::class . ':logout')->setName('api.auth.logout');

    });
});


?>