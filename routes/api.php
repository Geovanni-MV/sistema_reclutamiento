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
         * ESTATUS DE POSTULACION
         */
        /**
         * TIPOS DE MODALIDADES
         */
        /**
         * TIPOS DE JORNADA
         */
        /**
         * DE ESTATUS DE VACANTE
         */
    });
});


?>