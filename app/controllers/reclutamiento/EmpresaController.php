<?php
namespace App\Controllers\Reclutamiento;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Helpers\ResponseHelper;
use App\Controllers\BaseController;
use Slim\Views\Twig;
use App\Utils\Helpers;
use App\Models\Reclutamiento\EmpresasModel;
use App\Models\Reclutamiento\TiposCamposModel;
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
        return Twig::fromRequest($request)->render($response, '/modulos/reclutamiento/Empresas/Empresas.twig', $template_vars);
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
            $res['mensaje'] = "Error interno en el servidor, contacte con el admnistrador.";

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
            $res['mensaje'] = "Error interno en el servidor, contacte con el admnistrador.";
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
    public function cambiarActivo(Request $request, Response $response, $args){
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
            $res['mensaje'] = "Error interno en el servidor, contacte con el admnistrador.";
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
    public function obtenerPreguntasPersonalizadas(Request $request, Response $response, $args) {

        //Inicializa datos de response
        $code = 200;
        $detalles_campos = [];
        $res = [
            "estatus" => true,
            "mensaje" => "Operación pendiente",
            "data" => [],
            "detalles" => []
        ];

        try {
            //Obtiene los parametros del endpoint
            $parametros = $request->getQueryParams();
            //$filtros = [];
            if(!isset($parametros['id_empresa'])){
                array_push($detalles_campos, ['campo'=>'id_empresa', 'mensaje'=>'El id de la empresa es requerida.']);
            }else{
                if(!is_numeric($parametros['id_empresa'])){
                    array_push($detalles_campos, ['campo'=>'id_empresa', 'mensaje'=>'El id de la empresa es debe ser numerica.']);
                }
            }
            /** datos paginados */
            

            if(count($detalles_campos) > 0){
                $res['estatus'] = false;
                $res['mensaje'] = "Operación inválida.";
                $code = 400;
                $res['detalles'] = [
                    'detalles_campos' => $detalles_campos
                ];

            }else{
                $res['data'] = PreguntasPersonalizadasEmpresaModel::consultarPregPersoXEmpresa($parametros['id_empresa']);
                $res['mensaje'] = (count($res['data']) > 0) ? "Datos encontrados." : "Sin datos";
            }

            $res['mensaje'] = (count($res['data']) > 0) ? "Datos encontrados." : "Sin datos";
        } catch (\Throwable $e) {
            $res['estatus'] = false;
            $res['mensaje'] = "Error interno en el servidor, contacte con el admnistrador.";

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
     * Registrar Preguntas Personalizadas Por Empresa
     */
    public function registrarPreguntas(Request $request, Response $response, $args) {
        $code = 200;
        $detalles_campos = [];
        $res = [
            "estatus" => true,
            "mensaje" => "Operación pendiente",
            "data"    => [],
            "detalles" => []
        ];

        try {
            $datos = json_decode($request->getBody()->getContents(), true);

            if (!isset($datos['preguntas']) || !is_array($datos['preguntas'])) {
                throw new \Exception("El formato de los datos es incorrecto o no se enviaron preguntas.");
            }

            $preguntas  = $datos['preguntas'] ?? [];
            $id_empresa = $datos['id_empresa'] ?? 0;

            // Validaciones iniciales
            if ($id_empresa == 0 || !is_numeric($id_empresa)) {
                $detalles_campos[] = [
                    "campo" => "id_empresa",
                    "mensaje" => "El id de la empresa es inválido."
                ];
            }

            if (empty($preguntas)) {
                $detalles_campos[] = [
                    "campo" => "preguntas",
                    "mensaje" => "No se encontraron preguntas para registrar."
                ];
            }

            if (count($detalles_campos) > 0) {
                $res['estatus'] = false;
                $res['mensaje'] = "Operación inválida.";
                $code = 400;
                $res['detalles'] = ['detalles_campos' => $detalles_campos];
                return $this->jsonResponse($response, $res, $code);
            }

            // Validación por pregunta
            $datos_format = [];
            $campos_requiere_opciones = TiposCamposModel::obtenerDatos(['requiere_opciones' => true]);

            foreach ($preguntas as $preguntaIndex => $pregunta) {

                $errores_pregunta = [];

                $id_pregunta_personalizada_empresa = $pregunta['id_pregunta_personalizada_empresa'] ?? 0;
                $titulo_pregunta = trim($pregunta['titulo_pregunta'] ?? '');
                $descripcion = trim($pregunta['descripcion'] ?? '');
                $id_tipo_campo = $pregunta['id_tipo_campo'] ?? 0;
                $placeholder = trim($pregunta['placeholder'] ?? '');
                $opciones = $pregunta['opciones'] ?? [];
                $opciones_format = [];

                $respuesta_requerida = filter_var(
                    $pregunta['respuesta_requerida'] ?? null,
                    FILTER_VALIDATE_BOOLEAN,
                    FILTER_NULL_ON_FAILURE
                );

                if (!is_numeric($id_pregunta_personalizada_empresa)) {
                    $errores_pregunta[] = [
                        "campo" => "id_pregunta_personalizada_empresa",
                        "mensaje" => "El id de la pregunta debe ser numérico."
                    ];
                }

                if ($respuesta_requerida === null) {
                    $errores_pregunta[] = [
                        "campo" => "respuesta_requerida",
                        "mensaje" => "El valor debe ser true o false."
                    ];
                }

                if (empty($titulo_pregunta)) {
                    $errores_pregunta[] = [
                        "campo" => "titulo_pregunta",
                        "mensaje" => "El título de la pregunta es obligatorio."
                    ];
                }

                if (!is_numeric($id_tipo_campo)) {
                    $errores_pregunta[] = [
                        "campo" => "id_tipo_campo",
                        "mensaje" => "El id del tipo de campo debe ser numérico."
                    ];
                } elseif ($id_tipo_campo == 0) {
                    $errores_pregunta[] = [
                        "campo" => "id_tipo_campo",
                        "mensaje" => "El id del tipo de campo es obligatorio."
                    ];
                } elseif (
                    TiposCamposModel::where('id_tipo_campo', $id_tipo_campo)
                        ->where('activo', true)
                        ->doesntExist()
                ) {
                    $errores_pregunta[] = [
                        "campo" => "id_tipo_campo",
                        "mensaje" => "El tipo de campo no existe."
                    ];
                } else {
                    $requiere_opciones = collect($campos_requiere_opciones)
                        ->contains('id_tipo_campo', $id_tipo_campo);

                    if ($requiere_opciones) {
                        if (empty($opciones)) {
                            $errores_pregunta[] = [
                                "campo" => "opciones",
                                "mensaje" => "Las opciones son obligatorias para este tipo de campo."
                            ];
                        } else {
                            foreach ($opciones as $opcionIndex => $opcion) {
                                $errores_opcion = [];

                                $id_opcion_respuesta_empresa = $opcion['id_opcion_respuesta_empresa'] ?? 0;
                                $nombre_opcion = trim($opcion['nombre_opcion'] ?? '');
                                $es_valor_esperado = filter_var(
                                    $opcion['es_valor_esperado'] ?? null,
                                    FILTER_VALIDATE_BOOLEAN,
                                    FILTER_NULL_ON_FAILURE
                                );

                                if (!is_numeric($id_opcion_respuesta_empresa)) {
                                    $errores_opcion[] = [
                                        "campo" => "id_opcion_respuesta_empresa",
                                        "mensaje" => "El ID de la opción debe ser numérico."
                                    ];
                                }

                                if (empty($nombre_opcion)) {
                                    $errores_opcion[] = [
                                        "campo" => "nombre_opcion",
                                        "mensaje" => "El nombre de la opción es obligatorio."
                                    ];
                                }

                                if ($es_valor_esperado === null) {
                                    $errores_opcion[] = [
                                        "campo" => "es_valor_esperado",
                                        "mensaje" => "El valor debe ser true o false."
                                    ];
                                }

                                if (!empty($errores_opcion)) {
                                    $errores_pregunta[] = [
                                        "campo" => "opciones",
                                        "opcion" => $opcionIndex,
                                        "errores" => $errores_opcion
                                    ];
                                } else {
                                    $opciones_format[] = [
                                        "id_opcion_respuesta_empresa" => (int) $id_opcion_respuesta_empresa,
                                        "nombre_opcion" => $nombre_opcion,
                                        "es_valor_esperado" => $es_valor_esperado
                                    ];
                                }
                            }
                        }
                    }
                }

                if (!empty($errores_pregunta)) {
                    $detalles_campos[] = [
                        "pregunta" => [
                            "indice"=> $preguntaIndex,
                            "id_pregunta_personalizada_empresa" => $id_pregunta_personalizada_empresa
                        ],
                        "errores" => $errores_pregunta
                    ];
                } else {
                    $datos_format[] = [
                        "id_pregunta_personalizada_empresa" => (int) $id_pregunta_personalizada_empresa,
                        "titulo_pregunta" => $titulo_pregunta,
                        "descripcion" => $descripcion,
                        "placeholder" => $placeholder,
                        "respuesta_requerida" => $respuesta_requerida,
                        "id_tipo_campo" => $id_tipo_campo,
                        "opciones" => $opciones_format
                    ];
                }
            }

            // Si alguna pregunta tuvo errores, no se persiste nada
            if (count($detalles_campos) > 0) {
                $res['estatus'] = false;
                $res['mensaje'] = "Operación inválida.";
                $code = 400;
                $res['detalles'] = ['detalles_campos' => $detalles_campos];
                return $this->jsonResponse($response, $res, $code);
            }

            // ── Persistencia ───────────────────────────────────────────────────
            DB::beginTransaction();

            foreach ($datos_format as $pregunta_data_format) {

                $id_ppe = $pregunta_data_format['id_pregunta_personalizada_empresa'];
                $requiere_opciones = collect($campos_requiere_opciones)
                    ->contains('id_tipo_campo', $pregunta_data_format['id_tipo_campo']);

                if ($id_ppe == 0) {
                    // ── INSERT pregunta ────────────────────────────────────────
                    $insert_pregunta = PreguntasPersonalizadasEmpresaModel::create([
                        'id_empresa' => $id_empresa,
                        'titulo_pregunta' => $pregunta_data_format['titulo_pregunta'],
                        'descripcion' => $pregunta_data_format['descripcion'],
                        'placeholder' => $pregunta_data_format['placeholder'],
                        'id_tipo_campo' => $pregunta_data_format['id_tipo_campo'],
                        'respuesta_requerida' => $pregunta_data_format['respuesta_requerida']
                    ]);

                    if ($requiere_opciones) {
                        foreach ($pregunta_data_format['opciones'] as $opcion_data) {
                            // En insert siempre son opciones nuevas (id == 0)
                            OpcionesRespuestaPreguntasEmpresaModel::create([
                                'id_pregunta_personalizada_empresa' => $insert_pregunta->id_pregunta_personalizada_empresa,
                                'nombre_opcion' => $opcion_data['nombre_opcion'],
                                'es_valor_esperado' => $opcion_data['es_valor_esperado']
                            ]);
                        }
                    }

                } else {
                    // ── UPDATE pregunta ────────────────────────────────────────
                    $update_pregunta = PreguntasPersonalizadasEmpresaModel::find($id_ppe);

                    if (!$update_pregunta) {
                        DB::rollBack();
                        $res['estatus'] = false;
                        $res['mensaje'] = "Pregunta no encontrada.";
                        $code = 400;
                        $res['detalles'] = [
                            "mensaje" => "La pregunta con id {$id_ppe} no fue encontrada. Revise sus parámetros."
                        ];
                        return $this->jsonResponse($response, $res, $code);
                    }

                    // Variable correcta: $update_pregunta (no $update_data)
                    $update_pregunta->id_empresa = $id_empresa;
                    $update_pregunta->titulo_pregunta = $pregunta_data_format['titulo_pregunta'];
                    $update_pregunta->descripcion = $pregunta_data_format['descripcion'];
                    $update_pregunta->placeholder = $pregunta_data_format['placeholder'];
                    $update_pregunta->id_tipo_campo = $pregunta_data_format['id_tipo_campo'];
                    $update_pregunta->respuesta_requerida = $pregunta_data_format['respuesta_requerida'];
                    $update_pregunta->fecha_actualizacion = date('Y-m-d H:i:s');
                    $update_pregunta->save();

                    if ($requiere_opciones) {
                        foreach ($pregunta_data_format['opciones'] as $opcion_data) {
                            // Variable leída del array actual, no del scope exterior
                            $id_opcion = $opcion_data['id_opcion_respuesta_empresa'];

                            if ($id_opcion == 0) {
                                // INSERT opción nueva
                                OpcionesRespuestaPreguntasEmpresaModel::create([
                                    'id_pregunta_personalizada_empresa' => $id_ppe,
                                    'nombre_opcion' => $opcion_data['nombre_opcion'],
                                    'es_valor_esperado' => $opcion_data['es_valor_esperado']
                                ]);
                            } else {
                                // UPDATE opción existente
                                $update_opcion = OpcionesRespuestaPreguntasEmpresaModel::where('id_pregunta_personalizada_empresa', $id_ppe)
                                ->where('id_opcion_respuesta_empresa', $id_opcion)
                                ->first();

                                if ($update_opcion) {
                                    // Campos leídos de $opcion_data, no de $pregunta_data_format
                                    $update_opcion->id_pregunta_personalizada_empresa = $id_ppe;
                                    $update_opcion->nombre_opcion = $opcion_data['nombre_opcion'];
                                    $update_opcion->es_valor_esperado  = $opcion_data['es_valor_esperado'];
                                    $update_opcion->fecha_actualizacion = date('Y-m-d H:i:s');
                                    $update_opcion->save();
                                }
                            }
                        }
                    }
                }
            }

            DB::commit();
            $res['estatus'] = true;
            $res['mensaje'] = "Datos guardados correctamente.";
            $res['data'] = ['total_procesadas' => count($datos_format)];

        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            $res['estatus'] = false;
            $res['mensaje'] = 'Error interno en el servidor.';
            $res['mensajes_error'] = [
                'detalle' => $e->getMessage(),
                'linea'   => $e->getLine()
            ];
            return $this->jsonResponse($response, $res, 500);
        }

        return $this->jsonResponse($response, $res, $code);
    }
}
?>