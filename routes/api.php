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
/**
 * Controladores del Esquema de Seguridad
 */
use App\Controllers\Seguridad\UsuarioController;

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
     * Esquema de Catálogos
     */
    $apiGroup->group('/catalogos', function(RouteCollectorProxy $schemeGroup){
        /**
         * ESTADOS
         */
        $schemeGroup->group('/estados', function(RouteCollectorProxy $entityGroup){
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
        $schemeGroup->group('/generos', function(RouteCollectorProxy $entityGroup){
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
        $schemeGroup->group('/estadosciviles', function(RouteCollectorProxy $entityGroup){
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
        $schemeGroup->group('/escolaridades', function(RouteCollectorProxy $entityGroup){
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
        $schemeGroup->group('/tiemposultimotrabajo', function(RouteCollectorProxy $entityGroup){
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
        $schemeGroup->group('/documentos', function(RouteCollectorProxy $entityGroup){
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
        $schemeGroup->group('/condicionantes', function(RouteCollectorProxy $entityGroup){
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
        $schemeGroup->group('/estatuscitas', function(RouteCollectorProxy $entityGroup){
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
        $schemeGroup->group('/etapasfinales', function(RouteCollectorProxy $entityGroup){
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
        $schemeGroup->group('/modalidades', function(RouteCollectorProxy $entityGroup){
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
        $schemeGroup->group('/tiposjornada', function(RouteCollectorProxy $entityGroup){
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
        $schemeGroup->group('/tiposturno', function(RouteCollectorProxy $entityGroup){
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
        $schemeGroup->group('/estatusvacantes', function(RouteCollectorProxy $entityGroup){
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
    $apiGroup->group('/seguridad', function(RouteCollectorProxy $schemeGroup){
        /**
         * MENU
         */
        $schemeGroup->group('/menu', function(RouteCollectorProxy $entityGroup){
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