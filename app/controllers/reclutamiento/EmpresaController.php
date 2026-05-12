<?php
namespace App\Controllers\Reclutamiento;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use Slim\Views\Twig;
use App\Utils\Helpers;
use App\Models\Reclutamiento\EmpresasModel;
use App\Models\Reclutamiento\PreguntasPersonalizadasEmpresaModel;
use App\Models\Reclutamiento\OpcionesRespuestaPreguntasEmpresaModel;
use Illuminate\Database\Capsule\Manager as DB;

class EmpresaController extends BaseController{

    public function empresasView(Request $request, Response $response, $args){
        $template_vars = [
        ];/*
        session_start();
        $usuario = $_SESSION['usuario'] ?? [];
        if(empty($usuario)){
            $template_vars['nombre_usuario'] = 'Invitado';
            //El return debe redireccionar, no renderisar
            //return Twig::fromRequest($request)->render($response, 'seguridad/login.twig', $template_vars);
        }else{
            $template_vars['nombre_usuario'] = $usuario['nombre_usuario'] ?? 'Usuario sin nombre';
        }
        session_destroy();*/
        return Twig::fromRequest($request)->render($response, '/modulos/reclutamiento/empresas.twig', $template_vars);
    }

    public function obtenerEmpresas(Request $request, Response $response, $args) {
        try{
            $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            $empresas = EmpresasModel::orderBy('id_empresa', 'ASC')->get();
            $res['data'] = $empresas;
            $res['mensaje'] = (count($empresas) > 0) ? 'Datos encontrados.' : 'Sin datos encontrados.';
            
        }catch(\Exception $e){
            $mensaje = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = 0;
            $res['mensaje'] = $mensaje;
            $res['data'] = [];

            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }

     /**
     * Realiza la busqueda de cualquier tipo de empresa(activo o inacivo)
     */
    public function obtenerEmpresa(Request $request, Response $response, $args) {
        try{
            $res = [
                'estatus' => 1,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            
            $datos = $request->getQueryParams();
            if(!isset($datos['id_empresa'])){
                array_push($res['mensajes_error'], 'Falta el id de la empresa.');
            }else{
                if(!is_numeric($datos['id_empresa'])){
                    array_push($res['mensajes_error'], 'El id de la empresa no es de tipo numérico.');
                }
            }
            if(count($res['mensajes_error']) > 0){
                $res['estatus'] = 0;
                $res['mensaje'] = 'Error en la peticion';
            }else{
                
                $empresa = EmpresasModel::where('id_empresa', $datos['id_empresa'])->first();
                $res['data'] = $empresa ?? [];
                if($res['data']){
                    $res['mensaje'] = 'Datos encontrados.';
                }else{
                    $res['mensaje'] = 'Sin datos encontrados.';
                }
                
            }
            
            
        }catch(\Exception $e){
            $mensaje = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = 0;
            $res['mensaje'] = $mensaje;
            $res['data'] = [];

            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }

    public function guardarDatos(Request $request, Response $response, $args){
        try{
            $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            $helpers = new Helpers();
            $datos = json_decode($request->getBody()->getContents(), true);
            //Datos Formato
            //Id Empresa
            $id_empresa = (isset($datos['id_empresa'])) ? trim($datos['id_empresa']) : 0;
            //Nombre empresa
            $nombre_empresa = (isset($datos['nombre_empresa'])) ? trim($datos['nombre_empresa']) : '';
            if(!is_numeric($id_empresa)){
                array_push($res['mensajes_error'], 'El id de la empresa debe ser numérico.');
            }
            if(empty($nombre_empresa)){
                array_push($res['mensajes_error'], 'El nombre de la empresa es requerido.');
            }
            //Si mensajes_error tiene indices generar estatus false
            if(count($res['mensajes_error']) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = 'Faltan datos.';
            }
            //Si el estatus es true genera la peticion a la bd
            if($res['estatus']){
                $respuesta_peticion = EmpresasModel::registrarActualizarEmpresa($id_empresa, $nombre_empresa);
                //Se genera la respuesta de acuerdo al return de la funcion en postgresql
                $res['estatus'] = $respuesta_peticion->estatus;
                $res['mensaje'] = $respuesta_peticion->mensaje;
                $res['mensajes_error'] = $helpers->parsePgArray($respuesta_peticion->errores);
            }
        }catch(\Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = false;
            $res['mensaje'] = 'Error';
            array_push($res['mensajes_error'], $message);
            $res['data'] = [];
            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }

    public function cambiarEstatus(Request $request, Response $response, $args){
        try{
            $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            $datos = json_decode($request->getBody()->getContents(), true);
            $id_empresa = (!empty($datos['id_empresa'])) ? $datos['id_empresa'] :  0;
            $cambio_estatus = strval($datos['estatus_cambio']) ?? "";
            if(!is_numeric($id_empresa)){
                array_push($res['mensajes_error'], 'El id de la empresa debe ser numérico');
            }
            if(!is_numeric($cambio_estatus)){
                array_push($res['mensajes_error'], 'El cambio de estatus debe ser numérico');
            }else{
                if($cambio_estatus != 1 && $cambio_estatus != 0){
                    array_push($res['mensajes_error'], 'El estatus no es valido, se usa formato de 1 y/o 0.');
                }
            }
            //Si mensajes_error tiene indices generar estatus false
            if(count($res['mensajes_error']) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = 'Faltan datos.';
            }
            //Si el estatus es true genera la peticion a la bd
            if($res['estatus']){
                $empresa_cambio_estatus = EmpresasModel::where('id_empresa', $id_empresa)->first();
                if(!empty($empresa_cambio_estatus)){
                    $empresa_cambio_estatus->activo = $cambio_estatus;
                    $empresa_cambio_estatus->fecha_actualizacion = date('Y-m-d H:i:s');
                    if($empresa_cambio_estatus->save()){
                        $res['estatus'] = true;
                        $res['mensaje'] = 'Se cambio el estatus exitosamente.';
                    }else{
                        $res['estatus'] = false;
                        $res['mensaje'] = 'No se realizo el cambio de estatus.';
                    }
                }
            }
        }catch(\Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = false;
            $res['mensaje'] = 'Error';
            array_push($res['mensajes_error'], $message);
            $res['data'] = [];
            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }

    public function subirLogo(Request $request, Response $response, $args){
        try{
            $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            
            $datos = $request->getParsedBody();
            $id_empresa = (isset($datos['id_empresa'])) ? $datos['id_empresa'] : 0;
            
            if(!is_numeric($id_empresa)){
                array_push($res['mensajes_error'], 'El id de la empresa debe ser numérico.');
                return $this->jsonResponse($response, $res);
            }
            
            $empresa = EmpresasModel::where('id_empresa', $id_empresa)->first();
            if(empty($empresa)){
                array_push($res['mensajes_error'], 'La empresa no fue encontrada.');
                return $this->jsonResponse($response, $res);
            }
            $nom_empresa_carpeta_format = strtolower(trim(str_replace(' ', '_', $empresa->nombre_empresa)));
            
            $archivos = $request->getUploadedFiles();
            die(json_encode($archivos));
            if (!isset($archivos['logo'])) {
                array_push($res['mensajes_error'], 'No se recibió ningún logo');
                return $this->jsonResponse($response, $res);
            }
            $logo = $archivos['logo'];
            if ($logo->getError() !== UPLOAD_ERR_OK) {
                array_push($res['mensajes_error'], 'Error al subir el archivo');
                return $this->jsonResponse($response, $res);
            }
            $tiposPermitidos = ['image/png', 'image/jpeg', 'image/webp'];

            if (!in_array($logo->getClientMediaType(), $tiposPermitidos)) {
                array_push($res['mensajes_error'], 'Formato no permitido. Usa PNG, JPG o WEBP');
                return $this->jsonResponse($response, $res);
            }

            $extension = pathinfo($logo->getClientFilename(), PATHINFO_EXTENSION);

            $nombreArchivo = 'empresa_' . $id_empresa . '_logo_' . time() . '.' . $extension;

            $rutaCarpeta = __DIR__ . '/../../../public/uploads/empresas/'.$nom_empresa_carpeta_format.'/logos/';
            die($nom_empresa_carpeta_format);
            $rutaFinal = $rutaCarpeta . $nombreArchivo;

            if (!is_dir($rutaCarpeta)) {
                mkdir($rutaCarpeta, 0775, true);
            }

            $logo->moveTo($rutaFinal);

            // Opcional: borrar logo anterior
            if (!empty($empresa->img_logo_url)) {
                $rutaAnterior = __DIR__ . '/../../../public' . $empresa->img_logo_url;

                if (file_exists($rutaAnterior)) {
                    unlink($rutaAnterior);
                }
            }

            $empresa->img_logo_url = '/uploads/empresas/logos/' . $nombreArchivo;
            $empresa->save();

            return $this->jsonResponse($response, [
                'estatus' => true,
                'mensaje' => 'Logo actualizado correctamente',
                'logo_empresa' => $empresa->logo_empresa
            ]);

            die(json_encode($datos));
        }catch(\Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = false;
            $res['mensaje'] = 'Error';
            array_push($res['mensajes_error'], $message);
            $res['data'] = [];
            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res, 500);
    }

    /*  INICIALIZACIÓN DE FUNCIÓN

    public function nombre(Request $request, Response $response, $args) {
        try{
            $res = [
                'estatus' => 1,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
        }catch(Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = false;
            $res['mensaje'] = 'Error';
            array_push($res['mensajes_error'], $message);
            $res['data'] = [];
            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }
    */
    public function obtenerPregPerso(Request $request, Response $response, $args) {
        try{
            $res = [
                'estatus' => true,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            
            $datos = $request->getQueryParams();
            if(!isset($datos['id_empresa'])){
                array_push($res['mensajes_error'], 'Falta el id de la empresa.');
            }else{
                if(!is_numeric($datos['id_empresa'])){
                    array_push($res['mensajes_error'], 'El id de la empresa no es de tipo numérico.');
                }
            }
            if(count($res['mensajes_error']) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = 'Error en la peticion';
            }else{
                $empresa = PreguntasPersonalizadasEmpresaModel::consultarPregPersoXEmpresa($datos['id_empresa']);
                $res['data'] = $empresa ?? [];
                if($res['data']){
                    $res['mensaje'] = 'Datos encontrados.';
                }else{
                    $res['mensaje'] = 'Sin datos encontrados.';
                }
            }
            
            
        }catch(\Exception $e){
            $mensaje = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = 0;
            $res['mensaje'] = $mensaje;
            $res['data'] = [];

            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }

    /*
    public function registrarPreguntas(Request $request, Response $response, $args) {
        try{
            $res = [
                'estatus' => 1,
                'mensaje' => 'Pendiente',
                'mensajes_error' => [],
                'data' => []
            ];
            $helper = new Helpers();
            $datos = json_decode($request->getBody()->getContents(), true);
            $preguntas_format = [];
            $opciones_format = [];
            $id_empresa = (isset($datos['id_empresa'])) ? $datos['id_empresa'] : 0;
            $preguntas = (isset($datos['preguntas'])) ? $datos['preguntas'] : [];

            if(empty($preguntas)){
                array_push($res['mensajes_error'], 'Las preguntas no se obtuvieron.');
            }
            if($id_empresa == 0){
                array_push($res['mensajes_error'], 'Falta el id de la empresa.');
            }else{
                if(!is_numeric($id_empresa)){
                    array_push($res['mensajes_error'], 'El id de la empresa debe ser numérico.');
                }
            }
            if(count($res['mensajes_error']) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = 'Faltan datos.';
            }

            if ($res['estatus'] == 1) {

                foreach ($preguntas as $respuesta) {

                    $opciones_format = [];

                    $titulo_pregunta = trim($respuesta['titulo_pregunta'] ?? '');
                    $descripcion = trim($respuesta['descripcion'] ?? '');
                    $placeholder = trim($respuesta['placeholder'] ?? '');
                    $condicional = trim($respuesta['condicional'] ?? 0);
                    $valor_esperado_condicional = trim($respuesta['valor_esperado_condicional'] ?? '');
                    $respuesta_requerida = $respuesta['respuesta_requerida'] ?? false;
                    $id_tipo_respuesta = $respuesta['id_tipo_respuesta'] ?? 0;
                    $opciones_respuesta = $respuesta['opciones_respuesta'] ?? [];

                    if ($titulo_pregunta === '') {
                        $res['mensajes_error'][] = 'El título de la pregunta es requerido.';
                    }

                    if (empty($id_tipo_respuesta)) {
                        $res['mensajes_error'][] = 'El tipo de pregunta es requerido.';
                        continue;
                    }

                    if (!is_numeric($id_tipo_respuesta)) {
                        $res['mensajes_error'][] = 'El tipo de respuesta debe ser numérico.';
                        continue;
                    }

                    $id_tipo_respuesta = (int) $id_tipo_respuesta;

                    if (in_array($id_tipo_respuesta, [5, 6, 7], true)) {

                        if (empty($opciones_respuesta) || !is_array($opciones_respuesta)) {
                            $res['mensajes_error'][] = 'No se encontraron opciones para respuesta.';
                            continue;
                        }

                        foreach ($opciones_respuesta as $opcion) {
                            $texto = trim($opcion['texto'] ?? '');
                            $valor = $texto !== '' ? $helper->generarValorOpcion($texto) : '';

                            if ($texto === '') {
                                $res['mensajes_error'][] = 'El texto de la opción es requerido.';
                            }

                            if ($valor === '') {
                                $res['mensajes_error'][] = 'El valor de la opción es requerido.';
                            }

                            $opciones_format[] = [
                                'texto' => $texto,
                                'valor' => $valor
                            ];
                        }
                    }

                    $preguntas_format[] = [
                        'titulo_pregunta' => $titulo_pregunta,
                        'id_tipo_respuesta' => $id_tipo_respuesta,
                        'opciones_respuesta' => $opciones_format
                    ];
                }

                if (!empty($res['mensajes_error'])) {
                    $res['estatus'] = 0;
                    $res['mensaje'] = 'Error en la validación de preguntas.';
                } else {
                    $res['mensaje'] = 'Preguntas validadas correctamente.';
                    $res['data'] = $preguntas_format;
                }
            }
        }catch(Exception $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = false;
            $res['mensaje'] = 'Error';
            array_push($res['mensajes_error'], $message);
            $res['data'] = [];
            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }*/

    public function registrarPreguntas(Request $request, Response $response, $args) {
        $res = [
            'estatus' => 1,
            'mensaje' => 'Pendiente',
            'mensajes_error' => [],
            'data' => []
        ];

        try {
            $datos = json_decode($request->getBody()->getContents(), true);
            if (!isset($datos['preguntas']) || !is_array($datos['preguntas'])) {
                throw new \Exception("El formato de los datos es incorrecto o no se enviaron preguntas.");
            }

            $preguntas = $datos['preguntas'];
            $id_empresa = $datos['id_empresa'] ?? 0;
            $datos_insertados = 0;
            $helpers = new Helpers();
            // Validamos que el ID de empresa sea válido antes de iniciar
            if ($id_empresa <= 0) {
                $res['estatus'] = 0;
                $res['mensaje'] = 'El ID de la empresa es inválido.';
                return $this->jsonResponse($response, $res, 400);
            }

            DB::beginTransaction();

            foreach ($preguntas as $index => $pregunta) {
                $indice_error = "pregunta_indice_" . $index;
                $errores_pregunta = [];
                $opciones_insertadas = 0;
                // 1. Mapeo de datos con los nombres exactos de tu SQL
                
                $id_pregunta_personalizada_empresa = isset($pregunta['id_pregunta_personalizada_empresa']) ? $pregunta['id_pregunta_personalizada_empresa'] : 0;
                $data_pregunta = [
                    'id_empresa' => $id_empresa,
                    'titulo_pregunta' => isset($pregunta['titulo_pregunta']) ? trim($pregunta['titulo_pregunta']) : '',
                    'descripcion' => isset($pregunta['descripcion']) ? trim($pregunta['descripcion']) : null,
                    'placeholder' => isset($pregunta['placeholder']) ? trim($pregunta['placeholder']) : null,
                    'id_tipo_campo' => isset($pregunta['id_tipo_campo']) ? (int)$pregunta['id_tipo_campo'] : 0,
                    'id_condicional' => isset($pregunta['id_condicional']) ? (int)$pregunta['id_condicional'] : null,
                    'valor_esperado_condicional' => isset($pregunta['valor_esperado']) ? trim($pregunta['valor_esperado']) : null,
                    'respuesta_requerida' => filter_var($pregunta['respuesta_requerida'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'activo' => 1
                ];

                // 2. Validaciones locales
                if (empty($data_pregunta['titulo_pregunta'])) {
                    $errores_pregunta[] = 'El título de la pregunta es requerido';
                }
                if ($data_pregunta['id_tipo_campo'] <= 0) {
                    $errores_pregunta[] = 'El tipo de campo es requerido o no tiene un formato válido';
                }
                if(!is_numeric($id_pregunta_personalizada_empresa)){
                    $errores_pregunta[] = 'El id de la pregunta personalizada debe ser numerico';
                }

                // Si hay errores de validación en este elemento
                if (count($errores_pregunta) > 0) {
                    $res['estatus'] = 0;
                    $res['mensajes_error'][$indice_error] = $errores_pregunta;
                    continue; // Saltamos al siguiente para acumular todos los errores
                }

                // 3. Lógica de Inserción (solo si hasta ahora todo va bien)
                if ($res['estatus'] == 1) {
                    $guardado = array(); 
                    // Solo insertamos si es nueva (id_pregunta_perso == 0)
                    if ($id_pregunta_personalizada_empresa == 0) {
                        // Obtenemos el último orden para esta empresa específica
                        $ultimo_orden_preg = PreguntasPersonalizadasEmpresaModel::where('id_empresa', $id_empresa)
                            ->orderBy('orden', 'desc')
                            ->first();
                        $ultimo_orden = $ultimo_orden_preg->orden ?? 0;

                        $data_pregunta['orden'] = $ultimo_orden ? $ultimo_orden + 1 : 1;

                        // Ejecutamos el Create
                        $guardado = PreguntasPersonalizadasEmpresaModel::create($data_pregunta);
                        
                        $datos_insertados++;
                    } else {
                        PreguntasPersonalizadasEmpresaModel::where('id_pregunta_personalizada_empresa',$id_pregunta_personalizada_empresa)
                            ->update($data_pregunta);
                        
                        $guardado = PreguntasPersonalizadasEmpresaModel::where('id_pregunta_personalizada_empresa',$id_pregunta_personalizada_empresa)
                            ->first();
                    }
                    if(!empty($guardado)){
                        
                        if(in_array($guardado['id_tipo_campo'], [5,6,7])){
                            $opciones_respuesta = (isset($pregunta['opciones_respuesta'])) ? $pregunta['opciones_respuesta'] : [];

                            if(empty($opciones_respuesta)){
                                $errores_pregunta[] = 'Las opciones para el tipo de campo se requieren';
                            }else{
                                foreach($opciones_respuesta as $index_opcion => $opcion){
                                    $id_opcion_respuesta_empresa = (isset($opcion['id_opcion_respuesta_empresa'])) ? $opcion['id_opcion_respuesta_empresa'] : 0;

                                    $opcion_data = [];
                                    $opcion_data = [
                                        'id_pregunta_personalizada_empresa' => isset($guardado['id_pregunta_personalizada_empresa']) ? $guardado['id_pregunta_personalizada_empresa'] : 0,
                                        'nombre_opcion' => (isset($opcion['texto'])) ? trim($opcion['texto']) : '',
                                        'valor' => (isset($opcion['texto'])) ? $helpers->generarValorOpcion((trim($opcion['texto']))) : ''
                                    ];
                                    
                                    if(empty($opcion_data['nombre_opcion'])){
                                        $errores_pregunta[] = 'La opcion: '.$index_opcion.' no cuenta con texto';
                                    }
                                    if(empty($opcion_data['valor'])){
                                        $errores_pregunta[] = 'La opcion: '.$index_opcion.' no cuenta con valor';
                                    }
                                    if(!is_numeric($id_opcion_respuesta_empresa)){
                                        $errores_pregunta[] = 'El id de la opción: '.$index_opcion.' debe ser numérico';
                                    }
                                    if (count($errores_pregunta) > 0) {
                                        $res['estatus'] = 0;
                                        $res['mensajes_error'][$indice_error] = $errores_pregunta;
                                        continue; // Saltamos al siguiente para acumular todos los errores
                                    }

                                    if($res['estatus'] == 1){
                                        if($id_opcion_respuesta_empresa == 0){
                                            $ultimo_orden_opcion = OpcionesRespuestaPreguntasEmpresaModel::where('id_pregunta_personalizada_empresa', $opcion_data['id_pregunta_personalizada_empresa'])
                                                ->orderBy('orden', 'desc')
                                                ->first();
                                            $ultimo_orden = $ultimo_orden_opcion->orden ?? 0;

                                            $opcion_data['orden'] = $ultimo_orden ? $ultimo_orden + 1 : 1;
                                            $opcion_guardado = OpcionesRespuestaPreguntasEmpresaModel::create($opcion_data);
                                        }else{
                                            $opcion_guardado = OpcionesRespuestaPreguntasEmpresaModel::where('id_opcion_respuesta_empresa', $id_opcion_respuesta_empresa)
                                            ->where('id_pregunta_personalizada_empresa', $id_pregunta_personalizada_empresa)
                                            ->update($opcion_data);
                                        }
                                        $opciones_insertadas++;
                                    }
                                }
                            }
                        }
                    }
                }
            }

            // 4. Verificación final de la transacción
            if ($res['estatus'] == 1) {
                DB::commit();
                $res['mensaje'] = 'Datos registrados correctamente. Total: ' . $datos_insertados. ', con '.$opciones_insertadas.' opciones insertadas';
                $res['data'] = ['total_insertados' => $datos_insertados];
            } else {
                DB::rollBack();
                $res['mensaje'] = 'Error de validación. No se guardó ningún cambio.';
            }

        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            
            $res['estatus'] = 0;
            $res['mensaje'] = 'Error interno en el servidor';
            $res['mensajes_error'] = [
                'detalle' => $e->getMessage(),
                'linea'   => $e->getLine()
            ];
            return $this->jsonResponse($response, $res, 500);
        }

        return $this->jsonResponse($response, $res);
    }
}
?>