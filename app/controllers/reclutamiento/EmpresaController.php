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

    public function renderModule(Request $request, Response $response, $args){
        $template_vars = [
            "titulo" => "Empresas",
            "titulo_tabla" => "Registros de Empresas",
            "esquema" => "Reclutamiento",
            "entidad" => "Empresas"
        ];
        /*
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

    /**
     * Obtiene Datos de la Entidad(Filtros opcionales)
     */ 
    public function obtenerDatos(Request $request, Response $response, $args)
    {
        //Inicializa datos de response
        $code = 200;
        $res = [
            "estatus" => true,
            "mensaje" => "Operación pendiente",
            "data" => [],
            "detalles" => []
        ];

        try {
            //Obtiene los parametros del endpoint
            $parametros = $request->getQueryParams();
            $filtros = [];
            if(isset($parametros['buscador'])){
                $filtros['buscador']=$parametros['buscador'];
            }
            if(isset($parametros['activo'])){
                $filtros['activo']=$parametros['activo'];
            }
            /** datos paginados */
            $res['data'] = EmpresasModel::obtenerDatos($filtros);

            $res['mensaje'] = (count($res['data']) > 0) ? "Datos encontrados." : "Sin datos";
        } catch (\Throwable $e) {
            $res['estatus'] = false;
            $res['mensaje'] = IS_PRODUC
                ? "Error interno en el servidor, contacte con el administrador."
                : $e->getMessage();

            $code = 500;

            $res['detalles'] = IS_PRODUC
                ? new \stdClass()
                : [
                    "error" => [
                        "mensaje_error" => $e->getMessage(),
                        "archivo" => $e->getFile(),
                        "linea" => $e->getLine()
                    ]
                ];
        }

        return $this->jsonResponse($response, $res, $code);
    }
    /**
     * Registrar/actualiza datos de la entidad
     */
    public function guardarDatos(Request $request, Response $response, $args){
        $code = 200;
        $detalles_campos = [];
        $res =  [
            "estatus" => true,
            "mensaje" => "Operación pendiente",
            "data" => [],
            "detalles" => []
        ];
        try{
            $helpers = new Helpers();
            $datos = json_decode($request->getBody()->getContents(), true);
            //Datos Formato
            //Id Empresa
            $id_empresa = (isset($datos['id_empresa'])) ? $datos['id_empresa'] : 0;
            //Nombre empresa
            $nombre_empresa = (isset($datos['nombre_empresa'])) ? trim($datos['nombre_empresa']) : '';
            if(empty($nombre_empresa)){
                array_push($detalles_campos, [
                        "campo" => "nombre_empresa",
                        "mensaje" => "El nombre de la empresa es requerido."
                    ]);
            }
            if(!is_numeric($id_empresa)){
                array_push($detalles_campos, [
                        "campo" => "id_empresa",
                        "mensaje" => "El id de la empresa debe ser numérico."
                    ]);
            }
            //Si mensajes_error tiene indices generar estatus false
            if(count($detalles_campos) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = "Operación inválida.";
                $code = 400;
                $res['detalles'] = [
                    'detalles_campos' => $detalles_campos
                ];
            }
            //Si el estatus es true genera la peticion a la bd
            if($res['estatus']){
                //Si id_empresa es 0 se realiza INSERT
                if($id_empresa == 0){
                    //Validacion de duplicidad
                    $registro_existente = EmpresasModel::whereRaw('LOWER(nombre_empresa) = ? ',[mb_strtolower(trim($nombre_empresa))])->first();
                    //Si existe se reasignan los datos de respuesta
                    if($registro_existente){
                        $res['estatus'] = false;
                        $res['mensaje'] = "Empresa ya registrada";
                        $code = 409;
                        $res['detalles'] = [
                            "mensaje" => "La empresa con el nombre introducido ya esta registrado y no paso filtro de duplicidad, verifique con los siguientes datos.",
                            "registro_existente" => $registro_existente
                        ];
                    //Si no, genera el insert y se reasignan los datos de respuesta
                    }else{
                        $insert = EmpresasModel::create([
                            'nombre_empresa' => $nombre_empresa
                        ]);
                        $res['estatus'] = true;
                        $res['mensaje'] = "Datos guardados correctamente.";
                        $res['data'] = $insert;
                    }
                }
                //Si el id_empresa es distinto a 0, ejecuta la actualizacion
                if($id_empresa <> 0){
                    //Validacion de duplicidad que no sea igual al id obtenido
                    $registro_existente = EmpresasModel::whereRaw('LOWER(nombre_empresa) = ? AND id_empresa <> ?',[mb_strtolower(trim($nombre_empresa)), $id_empresa])->first();
                    //Si existe se reasignan los datos  de respuesta
                    if($registro_existente){
                        $res['estatus'] = false;
                        $res['mensaje'] = "Genero ya registrado";
                        $code = 409;
                        $res['detalles'] = [
                            "mensaje" => "La empresa con el nombre introducido ya esta registrado y no paso filtro de duplicidad, verifique con los siguientes datos.",
                            "registro_existente" => $registro_existente
                        ];
                    //Si no existe, se ejecuta la actualizacion
                    }else{
                        $update_data = EmpresasModel::find($id_empresa);
                        if($update_data){
                            $update_data->nombre_empresa = $nombre_empresa;
                            $update_data->fecha_actualizacion = date('Y-m-d H:i:s');
                            $update_data->save();
                            $res['estatus'] = true;
                            $res['mensaje'] = "Datos guardados correctamente.";
                            $res['data'] = $update_data;
                        }else{
                            $res['estatus'] = false;
                            $res['mensaje'] = "Empresa no encontrada";
                            $code = 400;
                            $res['detalles'] = [
                                "mensaje" => "La empresa no fue encontrada, revice sus parametros."
                            ];
                        }
                    }
                }
            }
        }catch(\Throwable $e){
            $res['estatus'] = false;
            $res['mensaje'] = IS_PRODUC ? "Error interno en el servidor, contacte con el admnistrador." : $e->getMessage();
            $code = 500; 
            $res['detalles'] = IS_PRODUC ? new \stdClass() : [
                "error" =>  [
                    "mensaje_error" => $e->getMessage(),
                    "archivo" => $e->getFile(),
                    "linea" => $e->getLine()
                ]
            ];
        }
        return $this->jsonResponse($response, $res);
    }
    /**
     * Cambiar Estatus de la Entidad
     */
    public function cambiarEstatus(Request $request, Response $response, $args){
        $code = 200;
        $detalles_campos = [];
        $res =  [
            "estatus" => true,
            "mensaje" => "Operación pendiente",
            "data" => [],
            "detalles" => []
        ];
        try{
            $datos_obtenidos = json_decode($request->getBody()->getContents(), true);
            //Asignacion de valores
            $id_empresa = (isset($datos_obtenidos['id_empresa'])) ? $datos_obtenidos['id_empresa'] : 0;
            $activo = filter_var($datos_obtenidos['activo'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            //die(json_encode($activo));
            //El id de la empresa debe ser numerico
            if($id_empresa == 0){
                array_push($detalles_campos, [
                        "campo" => "id_empresa",
                        "mensaje" => "El id de la empresa es obligatoria."
                    ]);
            }else{
                if(!is_numeric($id_empresa)){
                    array_push($detalles_campos, [
                        "campo" => "id_empresa",
                        "mensaje" => "El id de la empresa debe ser numerica."
                    ]);
                }
            }
            if($activo === null){
                array_push($detalles_campos, [
                        "campo" => "activo",
                        "mensaje" => "El parametro activo es obligatorio."
                    ]);
            }else{
                if(!is_bool($activo)){
                    array_push($detalles_campos, [
                        "campo" => "activo",
                        "mensaje" => "El parametro activo debe ser de tipo booleano."
                    ]);
                }
            }
            //Si hay errores, reasignar valores de la repuesta
            if(count($detalles_campos) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = "Operación inválida.";
                $code = 400;
                $res['detalles'] = [
                    'detalles_campos' => $detalles_campos
                ];
            }
            if($res['estatus']){
                $buscar_registro = EmpresasModel::where('id_empresa', $id_empresa)->first();
                if($buscar_registro){
                    $buscar_registro->activo = $activo;
                    $buscar_registro->fecha_actualizacion = date('Y-m-d H:i:s');
                    $buscar_registro->save();
                    $res['estatus'] = true;
                    $res['mensaje'] = "Datos guardados correctamente.";
                    $res['data'] = $buscar_registro;
                }else{
                    $res['estatus'] = false;
                    $res['mensaje'] = "Empresas no encontrada";
                    $code = 400;
                    $res['detalles'] = [
                        "mensaje" => "La empresa no fue encontrada, revice sus parametros."
                    ];
                }
            }
        }catch(\Throwable $e){
            $res['estatus'] = false;
            $res['mensaje'] = IS_PRODUC ? "Error interno en el servidor, contacte con el admnistrador." : $e->getMessage();
            $code = 500; 
            $res['detalles'] = IS_PRODUC ? new \stdClass() : [
                "error" =>  [
                    "mensaje_error" => $e->getMessage(),
                    "archivo" => $e->getFile(),
                    "linea" => $e->getLine()
                ]
            ];
        }
        return $this->jsonResponse($response, $res, $code);
    }
    /**
     * Registrar Logo de la Empresa
     */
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
        }catch(\Throwable $e){
            $message = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = false;
            $res['mensaje'] = 'Error';
            array_push($res['mensajes_error'], $message);
            $res['data'] = [];
            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res, 500);
    }
    /**
     * Obtener preguntas personalizadas por empresa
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
            
            
        }catch(\Throwable $e){
            $mensaje = 'Error en línea: ' . $e->getLine(). ' '. $e->getMessage();
            $res['estatus'] = 0;
            $res['mensaje'] = $mensaje;
            $res['data'] = [];

            return $this->jsonResponse($response, $res, 500);
        }
        return $this->jsonResponse($response, $res);
    }
    /**
     * Registrar Preguntas Personalizadas Por Empresa
     */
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